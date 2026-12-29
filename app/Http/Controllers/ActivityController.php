<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        Activity::syncExpiredStatuses();

        $query = Activity::with(['ketuaTim', 'creator', 'members'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('tim_kerja', 'like', "%{$search}%");
            });
        }

        $activities = $query->get();

        $totalActivities = Activity::count();
        $runningActivities = Activity::where('status', 'berjalan')->count();
        $totalEmployees = User::where('role', 'PEGAWAI')->count();
        $highWorkloadCount = User::withCount([
            'activities as active_activities_count' => fn ($q) => $q->where('status', 'berjalan'),
        ])
            ->get()
            ->filter(fn (User $u) => $u->active_activities_count >= 4)
            ->count();

        return view('activities.index', compact(
            'activities',
            'totalActivities',
            'runningActivities',
            'totalEmployees',
            'highWorkloadCount'
        ));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('activities.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateActivity($request);

        $activity = DB::transaction(function () use ($validated) {
            $ketuaTimId = $validated['ketua_tim_id'] ?? Auth::id();
            $effectiveStatus = $this->resolveStatusByDates($validated['status'], $validated['tanggal_mulai'], $validated['tanggal_selesai']);

            $activity = Activity::create([
                'nama_kegiatan' => Str::title(trim($validated['nama_kegiatan'])),
                'tim_kerja' => ! empty($validated['tim_kerja']) ? Str::title(trim($validated['tim_kerja'])) : null,
                'rincian_kegiatan' => $validated['rincian_kegiatan'] ?? null,
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'status' => $effectiveStatus,
                'ketua_tim_id' => $ketuaTimId,
                'created_by' => Auth::id(),
            ]);

            $syncData = $this->formatMembersSync($validated['members'] ?? [], (int) $ketuaTimId);
            $activity->members()->sync($syncData);
            $this->syncInitialTasksFromMembers($activity, $syncData);

            $memberCount = count($syncData);
            $activity->recordLog(
                Auth::id(),
                'Kegiatan Dibuat',
                "Kegiatan '{$activity->nama_kegiatan}' dibuat dengan status '{$activity->status}' dan {$memberCount} anggota terlibat."
            );

            return $activity;
        });

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Kegiatan dan anggota yang terlibat berhasil disimpan.');
    }

    public function show(Activity $activity): View
    {
        Activity::syncExpiredStatuses();
        $activity->refresh();

        $activity->load([
            'ketuaTim',
            'creator',
            'logs.user',
            'tasks.assignee',
            'tasks.creator',
            'members' => fn ($q) => $q->withCount([
                'activities as active_activities_count' => fn ($sq) => $sq->where('status', 'berjalan'),
                'tasks as active_tasks_count' => fn ($tq) => $tq->where('status', 'berjalan')->whereHas('activity', fn ($aq) => $aq->where('status', 'berjalan')),
            ])->orderBy('name'),
        ]);

        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        $this->authorizeModify($activity);

        $activity->load('members');
        $users = User::orderBy('name')->get();

        return view('activities.edit', compact('activity', 'users'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $this->authorizeModify($activity);

        $validated = $this->validateActivity($request);

        DB::transaction(function () use ($activity, $validated) {
            $oldStatus = $activity->status;

            $ketuaTimId = $validated['ketua_tim_id'] ?? $activity->ketua_tim_id;
            $effectiveStatus = $this->resolveStatusByDates($validated['status'], $validated['tanggal_mulai'], $validated['tanggal_selesai']);

            $activity->update([
                'nama_kegiatan' => Str::title(trim($validated['nama_kegiatan'])),
                'tim_kerja' => ! empty($validated['tim_kerja']) ? Str::title(trim($validated['tim_kerja'])) : null,
                'rincian_kegiatan' => $validated['rincian_kegiatan'] ?? null,
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'status' => $effectiveStatus,
                'ketua_tim_id' => $ketuaTimId,
            ]);

            $syncData = $this->formatMembersSync($validated['members'] ?? [], (int) $ketuaTimId);
            $activity->members()->sync($syncData);
            $this->syncInitialTasksFromMembers($activity, $syncData);

            $statusNote = $oldStatus !== $activity->status
                ? " Status berubah dari '{$oldStatus}' ke '{$activity->status}'."
                : '';

            $activity->recordLog(
                Auth::id(),
                'Kegiatan Diperbarui',
                "Ketua Tim memperbarui rincian kegiatan dan daftar " . count($syncData) . " anggota terlibat.{$statusNote}"
            );
        });

        return redirect()
            ->route('activities.show', $activity)
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $this->authorizeModify($activity);

        $activity->delete();

        return redirect()
            ->route('activities.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validateActivity(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'tim_kerja' => ['nullable', 'string', 'max:255'],
            'rincian_kegiatan' => ['nullable', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['required', 'in:berjalan,selesai'],
            'ketua_tim_id' => ['nullable', 'exists:users,id'],
            'members' => ['nullable', 'array'],
            'members.*.user_id' => ['required', 'exists:users,id', 'distinct'],
            'members.*.peran' => ['nullable', 'string', 'max:100'],
            'members.*.catatan_tugas' => ['nullable', 'string', 'max:255'],
        ], [
            'members.*.user_id.distinct' => 'Pegawai yang terlibat dalam satu kegiatan tidak boleh duplikat.',
        ]);
    }

    private function resolveStatusByDates(string $requestedStatus, string $startDate, string $endDate): string
    {
        if ($requestedStatus === 'selesai' || Carbon::parse($endDate)->lt(Carbon::today())) {
            return 'selesai';
        }

        if (Carbon::parse($startDate)->gt(Carbon::today())) {
            return 'persiapan';
        }

        return 'berjalan';
    }

    private function formatMembersSync(array $members, ?int $ketuaTimId = null): array
    {
        $syncData = [];
        foreach ($members as $member) {
            if (empty($member['user_id'])) {
                continue;
            }
            $syncData[(int) $member['user_id']] = [
                'peran' => ! empty($member['peran']) ? $member['peran'] : 'Anggota',
                'catatan_tugas' => $member['catatan_tugas'] ?? null,
            ];
        }

        if ($ketuaTimId && ! isset($syncData[$ketuaTimId])) {
            $syncData[$ketuaTimId] = [
                'peran' => 'Ketua Tim',
                'catatan_tugas' => null,
            ];
        }

        return $syncData;
    }

    private function syncInitialTasksFromMembers(Activity $activity, array $syncData): void
    {
        foreach ($syncData as $userId => $pivot) {
            $taskTitle = trim((string) ($pivot['catatan_tugas'] ?? ''));
            if ($taskTitle === '') {
                continue;
            }

            $activity->tasks()->firstOrCreate(
                [
                    'user_id' => (int) $userId,
                    'judul_tugas' => $taskTitle,
                ],
                [
                    'progres' => 0,
                    'tenggat' => $activity->tanggal_selesai,
                    'status' => 'berjalan',
                    'created_by' => Auth::id(),
                ]
            );
        }
    }

    private function authorizeModify(Activity $activity): void
    {
        $user = Auth::user();
        if ($user?->isAdmin() || $activity->ketua_tim_id === $user?->id) {
            return;
        }

        abort(403, 'Hanya Ketua Tim kegiatan ini atau Admin yang dapat mengubah atau menghapus kegiatan.');
    }
}
