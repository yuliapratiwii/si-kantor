<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\SuratTugas;
use App\Models\SuratTugasPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        if (! Auth::user()?->isAdmin()) {
            abort(403, 'Hanya Admin yang dapat mengakses Log & Statistik Persuratan.');
        }

        $stats = [
            'surat_masuk' => SuratMasuk::count(),
            'surat_keluar' => SuratKeluar::count(),
            'surat_void' => SuratKeluar::where('status', SuratKeluar::STATUS_VOID)->count(),
            'surat_tugas' => SuratTugas::count(),
            'spd_terbit' => SuratTugasPeserta::whereNotNull('nomor_spd')->where('nomor_spd', '!=', '')->count(),
            'total_logs' => AuditLog::count(),
        ];

        $query = AuditLog::with('user')->orderByDesc('created_at')->orderByDesc('id');

        if ($request->filled('aksi')) {
            $query->where('aksi', $request->string('aksi'));
        }
        if ($request->filled('entitas')) {
            $query->where('entitas', $request->string('entitas'));
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('aksi', 'like', "%{$s}%")
                    ->orWhere('entitas', 'like', "%{$s}%")
                    ->orWhere('detail', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$s}%"));
            });
        }

        $logs = $query->paginate(20)->withQueryString();
        $aksiList = AuditLog::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');
        $entitasList = AuditLog::select('entitas')->distinct()->orderBy('entitas')->pluck('entitas');

        return view('persuratan.audit-log.index', compact('stats', 'logs', 'aksiList', 'entitasList'));
    }
}
