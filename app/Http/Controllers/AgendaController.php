<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        Activity::syncExpiredStatuses();

        $user = Auth::user();

        $allMyActivities = Activity::with('ketuaTim')
            ->where(function ($q) use ($user) {
                $q->whereHas('members', fn ($mq) => $mq->where('users.id', $user->id))
                    ->orWhere('ketua_tim_id', $user->id);
            })
            ->with(['members' => fn ($mq) => $mq->where('users.id', $user->id)])
            ->orderBy('tanggal_mulai')
            ->get();

        // Determine month to display
        if ($request->filled('month') && preg_match('/^\d{4}-\d{2}$/', (string) $request->string('month'))) {
            $currentMonth = Carbon::createFromFormat('Y-m', (string) $request->string('month'))->startOfMonth();
        } else {
            $todayMonth = Carbon::today()->startOfMonth();
            $hasThisMonth = $allMyActivities->contains(function (Activity $a) use ($todayMonth) {
                $endOfMonth = $todayMonth->copy()->endOfMonth();

                return $a->tanggal_mulai->lte($endOfMonth) && $a->tanggal_selesai->gte($todayMonth);
            });

            if ($hasThisMonth || $allMyActivities->isEmpty()) {
                $currentMonth = $todayMonth;
            } else {
                $firstUpcoming = $allMyActivities->first(fn (Activity $a) => $a->tanggal_selesai->gte(Carbon::today()))
                    ?? $allMyActivities->first();
                $currentMonth = $firstUpcoming->tanggal_mulai->copy()->startOfMonth();
            }
        }

        $prevMonth = $currentMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');

        $gridStart = $currentMonth->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $currentMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $palette = [
            ['bg' => '#dbeafe', 'border' => '#2563eb', 'text' => '#1e40af'],
            ['bg' => '#dcfce7', 'border' => '#16a34a', 'text' => '#166534'],
            ['bg' => '#fef3c7', 'border' => '#d97706', 'text' => '#92400e'],
            ['bg' => '#f3e8ff', 'border' => '#9333ea', 'text' => '#6b21a8'],
            ['bg' => '#ccfbf1', 'border' => '#0d9488', 'text' => '#115e59'],
        ];

        $monthActivities = $allMyActivities->filter(function (Activity $a) use ($gridStart, $gridEnd) {
            return $a->tanggal_mulai->lte($gridEnd) && $a->tanggal_selesai->gte($gridStart);
        })->values();

        $days = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $dayEvents = collect();

            foreach ($monthActivities as $a) {
                $isStart = $cursor->isSameDay($a->tanggal_mulai);
                $isEnd = $cursor->isSameDay($a->tanggal_selesai);

                if (! $isStart && ! $isEnd) {
                    continue;
                }

                $color = $a->status === 'selesai'
                    ? ['bg' => '#f1f5f9', 'border' => '#94a3b8', 'text' => '#475569']
                    : $palette[$a->id % count($palette)];

                $marker = ($isStart && $isEnd)
                    ? 'Mulai & Selesai'
                    : ($isStart ? 'Mulai' : 'Selesai');

                $dayEvents->push([
                    'activity' => $a,
                    'color' => $color,
                    'marker' => $marker,
                ]);
            }

            $days[] = [
                'date' => $cursor->copy(),
                'isCurrentMonth' => $cursor->month === $currentMonth->month,
                'isToday' => $cursor->isToday(),
                'events' => $dayEvents,
            ];
            $cursor->addDay();
        }

        $weeks = array_chunk($days, 7);

        return view('agenda.index', compact(
            'user',
            'currentMonth',
            'prevMonth',
            'nextMonth',
            'weeks',
            'monthActivities'
        ));
    }
}
