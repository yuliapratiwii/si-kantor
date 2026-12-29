<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pengaturan;
use App\Models\RegisterSurat;
use App\Models\SuratKeluar;
use App\Models\SuratMasuk;
use App\Models\SuratTugas;
use App\Models\SuratTugasPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tahunAktif = (int) Pengaturan::getValue('tahun_aktif', (string) now()->year);

        $stats = [
            'tahun_aktif' => $tahunAktif,
            'surat_masuk' => SuratMasuk::count(),
            'surat_keluar' => SuratKeluar::count(),
            'surat_void' => SuratKeluar::where('status', SuratKeluar::STATUS_VOID)->count(),
            'surat_tugas' => SuratTugas::count(),
            'spd_terbit' => SuratTugasPeserta::whereNotNull('nomor_spd')->where('nomor_spd', '!=', '')->count(),
            'masuk_bulan_ini' => SuratMasuk::whereYear('tanggal_diterima', now()->year)->whereMonth('tanggal_diterima', now()->month)->count(),
            'keluar_bulan_ini' => SuratKeluar::whereYear('tanggal_surat', now()->year)->whereMonth('tanggal_surat', now()->month)->count(),
        ];

        $regQuery = RegisterSurat::query()->orderByDesc('tanggal_surat')->orderByDesc('sumber_id');

        if ($request->filled('arah')) {
            $regQuery->where('arah', $request->string('arah'));
        }
        if ($request->filled('tahun')) {
            $regQuery->where('tahun', (int) $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $regQuery->whereMonth('tanggal_surat', (int) $request->input('bulan'));
        }
        if ($request->filled('kode_arsip')) {
            $regQuery->where('kode_arsip', 'like', '%' . $request->string('kode_arsip') . '%');
        }
        if ($request->filled('status')) {
            $regQuery->where('status', $request->string('status'));
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $regQuery->where(function ($q) use ($s) {
                $q->where('nomor_utama', 'like', "%{$s}%")
                    ->orWhere('nomor_pengirim', 'like', "%{$s}%")
                    ->orWhere('perihal', 'like', "%{$s}%")
                    ->orWhere('pihak_terkait', 'like', "%{$s}%");
            });
        }

        $registers = $regQuery->paginate(15, ['*'], 'reg_page')->withQueryString();

        $pendingScanCount = SuratKeluar::where('penyusun_id', Auth::id())
            ->whereNull('file_scan')
            ->where('status', '!=', SuratKeluar::STATUS_VOID)
            ->where('jenis', '!=', 'Surat Tugas')
            ->count();

        $isAdmin = (bool) Auth::user()?->isAdmin();
        $logs = null;
        $aksiList = collect();
        $entitasList = collect();

        if ($isAdmin) {
            $logQuery = AuditLog::with('user')->orderByDesc('created_at')->orderByDesc('id');

            if ($request->filled('aksi')) {
                $logQuery->where('aksi', $request->string('aksi'));
            }
            if ($request->filled('entitas')) {
                $logQuery->where('entitas', $request->string('entitas'));
            }
            if ($request->filled('log_search')) {
                $ls = $request->string('log_search');
                $logQuery->where(function ($q) use ($ls) {
                    $q->where('aksi', 'like', "%{$ls}%")
                        ->orWhere('entitas', 'like', "%{$ls}%")
                        ->orWhere('detail', 'like', "%{$ls}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$ls}%"));
                });
            }

            $logs = $logQuery->paginate(10, ['*'], 'log_page')->withQueryString();
            $aksiList = AuditLog::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');
            $entitasList = AuditLog::select('entitas')->distinct()->orderBy('entitas')->pluck('entitas');
        }

        return view('persuratan.dashboard', compact(
            'stats',
            'registers',
            'pendingScanCount',
            'isAdmin',
            'logs',
            'aksiList',
            'entitasList'
        ));
    }
}
