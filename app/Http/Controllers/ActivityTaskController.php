<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivityTaskController extends Controller
{
    public function myTasks(Request $request): View
    {
        Activity::syncExpiredStatuses();

        $user = Auth::user();

        $myActivities = Activity::where(function ($q) use ($user) {
            $q->whereHas('members', fn ($mq) => $mq->where('users.id', $user->id))
                ->orWhere('ketua_tim_id', $user->id);
        })
            ->where('status', '!=', 'selesai')
            ->orderBy('tanggal_mulai')
            ->get();

        $query = ActivityTask::with(['activity.ketuaTim', 'creator'])
            ->where('user_id', $user->id)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $tasks = $query->get();

        $activeTasksCount = ActivityTask::where('user_id', $user->id)
            ->where('status', 'berjalan')
            ->whereHas('activity', fn ($q) => $q->where('status', 'berjalan'))
            ->count();

        $completedTasksCount = ActivityTask::where('user_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        return view('tasks.my', compact(
            'user',
            'tasks',
            'myActivities',
            'activeTasksCount',
            'completedTasksCount'
        ));
    }

    public function store(Request $request, Activity $activity): RedirectResponse
    {
        $user = Auth::user();
        $isManager = $user->isAdmin() || $activity->ketua_tim_id === $user->id;
        $isMember = $activity->members()->where('users.id', $user->id)->exists();

        if (! $isManager && ! $isMember) {
            abort(403, 'Hanya Ketua Tim, Admin, atau anggota yang terlibat yang dapat menambahkan tugas.');
        }

        $validated = $request->validate([
            'user_id' => [$isManager ? 'required' : 'nullable', 'exists:users,id'],
            'judul_tugas' => ['required', 'string', 'max:255'],
            'target' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'tenggat' => ['nullable', 'date'],
        ]);

        $assigneeId = $isManager ? (int) $validated['user_id'] : $user->id;

        if ($isManager && ! $activity->members()->where('users.id', $assigneeId)->exists() && $activity->ketua_tim_id !== $assigneeId) {
            return back()->withErrors(['user_id' => 'Tugas hanya dapat diberikan kepada anggota yang terlibat dalam kegiatan ini.']);
        }

        $task = $activity->tasks()->create([
            'user_id' => $assigneeId,
            'judul_tugas' => $validated['judul_tugas'],
            'target' => $validated['target'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
            'tenggat' => $validated['tenggat'] ?? null,
            'progres' => 0,
            'status' => 'berjalan',
            'created_by' => $user->id,
        ]);

        $task->load('assignee');
        $activity->recordLog(
            $user->id,
            'Tugas Ditambahkan',
            "{$user->name} menambahkan tugas '{$task->judul_tugas}' untuk {$task->assignee->name}."
        );

        return back()->with('success', "Tugas '{$task->judul_tugas}' berhasil ditambahkan.");
    }

    public function update(Request $request, Activity $activity, ActivityTask $task): RedirectResponse
    {
        if ($task->activity_id !== $activity->id) {
            abort(404);
        }

        $user = Auth::user();
        $isManager = $user->isAdmin() || $activity->ketua_tim_id === $user->id;
        $isOwner = $task->user_id === $user->id;

        if (! $isManager && ! $isOwner) {
            abort(403, 'Anda tidak memiliki izin mengubah tugas ini.');
        }

        $validated = $request->validate([
            'judul_tugas' => ['sometimes', 'required', 'string', 'max:255'],
            'target' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string'],
            'progres' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:berjalan,selesai'],
        ]);

        $progres = (int) $validated['progres'];
        $status = $validated['status'];

        if ($status === 'selesai') {
            $progres = 100;
        } elseif ($progres === 100) {
            $status = 'selesai';
        }

        $task->update([
            'judul_tugas' => $validated['judul_tugas'] ?? $task->judul_tugas,
            'target' => array_key_exists('target', $validated) ? $validated['target'] : $task->target,
            'catatan' => array_key_exists('catatan', $validated) ? $validated['catatan'] : $task->catatan,
            'progres' => $progres,
            'status' => $status,
        ]);

        $activity->recordLog(
            $user->id,
            'Progres Tugas Diperbarui',
            "{$user->name} memperbarui tugas '{$task->judul_tugas}' ({$progres}% · {$status})."
        );

        return back()->with('success', "Tugas '{$task->judul_tugas}' berhasil diperbarui.");
    }

    public function destroy(Activity $activity, ActivityTask $task): RedirectResponse
    {
        if ($task->activity_id !== $activity->id) {
            abort(404);
        }

        $user = Auth::user();
        $isManager = $user->isAdmin() || $activity->ketua_tim_id === $user->id;
        $isSelfCreated = $task->user_id === $user->id && $task->created_by === $user->id;

        if (! $isManager && ! $isSelfCreated) {
            abort(403, 'Anda tidak memiliki izin menghapus tugas ini.');
        }

        $title = $task->judul_tugas;
        $task->delete();

        $activity->recordLog(
            $user->id,
            'Tugas Dihapus',
            "{$user->name} menghapus tugas '{$title}'."
        );

        return back()->with('success', "Tugas '{$title}' berhasil dihapus.");
    }
}
