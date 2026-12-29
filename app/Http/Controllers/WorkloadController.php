<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkloadController extends Controller
{
    public function index(Request $request): View
    {
        Activity::syncExpiredStatuses();

        $query = User::query()
            ->with(['activities' => fn ($q) => $q->orderBy('tanggal_mulai')])
            ->withCount([
                'activities as active_activities_count' => fn ($q) => $q->where('status', 'berjalan'),
                'activities as persiapan_count' => fn ($q) => $q->where('status', 'persiapan'),
                'activities as selesai_count' => fn ($q) => $q->where('status', 'selesai'),
                'tasks as active_tasks_count' => fn ($q) => $q->where('status', 'berjalan')->whereHas('activity', fn ($aq) => $aq->where('status', 'berjalan')),
                'tasks as completed_tasks_count' => fn ($q) => $q->where('status', 'selesai'),
            ])
            ->orderByDesc('active_activities_count')
            ->orderByDesc('active_tasks_count')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%");
            });
        }

        $allUsers = $query->get();

        $maxWorkload = max(1, (int) ($allUsers->max('active_activities_count') ?? 1));
        $avgWorkload = $allUsers->count() > 0 ? round($allUsers->avg('active_activities_count'), 1) : 0;
        $highCount = $allUsers->filter(fn (User $u) => $u->active_activities_count >= 4)->count();

        $statusFilter = strtolower((string) $request->string('status'));
        $users = match ($statusFilter) {
            'tinggi' => $allUsers->filter(fn (User $u) => $u->active_activities_count >= 4)->values(),
            'sedang' => $allUsers->filter(fn (User $u) => $u->active_activities_count >= 2 && $u->active_activities_count <= 3)->values(),
            'normal' => $allUsers->filter(fn (User $u) => $u->active_activities_count <= 1)->values(),
            default => $allUsers,
        };

        return view('workload.index', compact('users', 'maxWorkload', 'avgWorkload', 'highCount'));
    }

    public function show(User $user): View
    {
        Activity::syncExpiredStatuses();

        $user->load([
            'activities' => fn ($q) => $q->with('ketuaTim')->orderBy('tanggal_mulai'),
            'chairedActivities',
            'tasks' => fn ($q) => $q->with('activity')->latest(),
        ]);

        $activeActivities = $user->activities->where('status', 'berjalan');
        $historyActivities = $user->activities->where('status', '!=', 'berjalan');
        $activeTasks = $user->tasks->filter(fn ($t) => $t->status === 'berjalan' && $t->activity?->status === 'berjalan');

        return view('workload.show', compact('user', 'activeActivities', 'historyActivities', 'activeTasks'));
    }
}
