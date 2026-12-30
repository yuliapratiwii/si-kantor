<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\TautanAdministrasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TautanController extends Controller
{
    public function index(Request $request): View
    {
        $isAdmin = Auth::user()->isAdmin();

        $query = TautanAdministrasi::query()
            ->when(! $isAdmin, fn ($q) => $q->where('is_active', true))
            ->orderBy('urutan')
            ->orderBy('judul');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori'));
        }

        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(function ($q) use ($s) {
                $q->where('judul', 'like', "%{$s}%")
                    ->orWhere('kategori', 'like', "%{$s}%")
                    ->orWhere('deskripsi', 'like', "%{$s}%");
            });
        }

        $tautans = $query->get();
        $kategoris = TautanAdministrasi::query()
            ->when(! $isAdmin, fn ($q) => $q->where('is_active', true))
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('persuratan.tautan.index', compact('tautans', 'kategoris', 'isAdmin'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ]);

        $tautan = TautanAdministrasi::create([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'url' => $validated['url'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_active' => true,
            'created_by' => Auth::id(),
        ]);

        AuditLog::record('TAMBAH_TAUTAN', 'tautan_administrasi', $tautan->id, [
            'judul' => $tautan->judul,
            'url' => $tautan->url,
        ]);

        return back()->with('success', "Tautan \"{$tautan->judul}\" berhasil ditambahkan.");
    }

    public function update(Request $request, TautanAdministrasi $tautan): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:80'],
            'url' => ['required', 'url', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $tautan->update([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'url' => $validated['url'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record('UBAH_TAUTAN', 'tautan_administrasi', $tautan->id, [
            'judul' => $tautan->judul,
        ]);

        return back()->with('success', "Tautan \"{$tautan->judul}\" berhasil diperbarui.");
    }

    public function destroy(TautanAdministrasi $tautan): RedirectResponse
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $judul = $tautan->judul;
        $id = $tautan->id;
        $tautan->delete();

        AuditLog::record('HAPUS_TAUTAN', 'tautan_administrasi', $id, ['judul' => $judul]);

        return back()->with('success', "Tautan \"{$judul}\" berhasil dihapus.");
    }
}
