<?php

namespace App\Http\Controllers\Persuratan;

use App\Exports\DaftarSuratExport;
use App\Http\Controllers\Controller;
use App\Models\RegisterSurat;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RegisterSuratController extends Controller
{
    public function index(Request $request): View
    {
        $query = RegisterSurat::query()->orderByDesc('tanggal_surat')->orderByDesc('sumber_id');

        if ($request->filled('arah')) {
            $query->where('arah', $request->string('arah'));
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', (int) $request->input('tahun'));
        }
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_surat', (int) $request->input('bulan'));
        }
        if ($request->filled('kode_arsip')) {
            $query->where('kode_arsip', 'like', '%' . $request->string('kode_arsip') . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('nomor_utama', 'like', "%{$s}%")
                    ->orWhere('nomor_pengirim', 'like', "%{$s}%")
                    ->orWhere('perihal', 'like', "%{$s}%")
                    ->orWhere('pihak_terkait', 'like', "%{$s}%");
            });
        }

        $registers = $query->paginate(20)->withQueryString();

        return view('persuratan.register.index', compact('registers'));
    }

    public function export(Request $request): BinaryFileResponse
    {
        return Excel::download(new DaftarSuratExport(
            arah: $request->filled('arah') ? $request->string('arah')->toString() : null,
            bulan: $request->filled('bulan') ? (int) $request->input('bulan') : null,
            tahun: $request->filled('tahun') ? (int) $request->input('tahun') : null,
            kodeArsip: $request->filled('kode_arsip') ? $request->string('kode_arsip')->toString() : null,
            search: $request->filled('search') ? $request->string('search')->toString() : null,
            status: $request->filled('status') ? $request->string('status')->toString() : null,
        ), 'register-surat-' . date('Y-m-d') . '.xlsx');
    }
}
