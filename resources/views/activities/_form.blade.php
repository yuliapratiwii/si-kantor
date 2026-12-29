@php
    $existingMembers = old('members', isset($activity)
        ? $activity->members->map(fn ($m) => [
            'user_id' => $m->id,
            'peran' => $m->pivot->peran,
            'catatan_tugas' => $m->pivot->catatan_tugas,
        ])->values()->toArray()
        : [
            ['user_id' => auth()->id(), 'peran' => 'Ketua Tim', 'catatan_tugas' => ''],
        ]);
@endphp

<div class="card">
    <h3 class="card-title">Rincian Kegiatan</h3>
    <div class="form-row-2">
        <div class="form-group">
            <label for="nama_kegiatan">Nama Kegiatan *</label>
            <input id="nama_kegiatan" name="nama_kegiatan" class="form-control" style="text-transform:capitalize;" required
                placeholder="Contoh: Kegiatan PES"
                value="{{ old('nama_kegiatan', $activity->nama_kegiatan ?? '') }}">
        </div>
        <div class="form-group">
            <label for="tim_kerja">Tim Kerja</label>
            <input id="tim_kerja" name="tim_kerja" class="form-control" style="text-transform:capitalize;"
                placeholder="Contoh: Tim Statistik Sosial"
                value="{{ old('tim_kerja', $activity->tim_kerja ?? '') }}">
        </div>
    </div>

    <div class="form-row-2">
        <div class="form-group">
            <label for="ketua_tim_id">Ketua Tim Penanggung Jawab</label>
            <select id="ketua_tim_id" name="ketua_tim_id" class="form-control">
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected(old('ketua_tim_id', $activity->ketua_tim_id ?? auth()->id()) == $u->id)>
                        {{ $u->name }} ({{ strtoupper($u->role) }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="status">Status Kegiatan *</label>
            <select id="status" name="status" class="form-control" required>
                <option value="berjalan" @selected(old('status', ($activity->status ?? 'berjalan') === 'persiapan' ? 'berjalan' : ($activity->status ?? 'berjalan')) === 'berjalan')>Berjalan</option>
                <option value="selesai" @selected(old('status', $activity->status ?? '') === 'selesai')>Selesai</option>
            </select>
            <span class="text-muted">Jika tanggal mulai belum tiba, status otomatis menjadi Persiapan dan aktif Berjalan saat tanggal mulai.</span>
        </div>
    </div>

    <div class="form-row-2">
        <div class="form-group">
            <label for="tanggal_mulai">Tanggal Mulai *</label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date" class="form-control" required
                value="{{ old('tanggal_mulai', isset($activity) ? $activity->tanggal_mulai->format('Y-m-d') : date('Y-m-d')) }}">
        </div>
        <div class="form-group">
            <label for="tanggal_selesai">Tanggal Selesai *</label>
            <input id="tanggal_selesai" name="tanggal_selesai" type="date" class="form-control" required
                value="{{ old('tanggal_selesai', isset($activity) ? $activity->tanggal_selesai->format('Y-m-d') : date('Y-m-d', strtotime('+14 days'))) }}">
        </div>
    </div>

    <div class="form-group">
        <label for="rincian_kegiatan">Rincian / Deskripsi Kegiatan</label>
        <textarea id="rincian_kegiatan" name="rincian_kegiatan" rows="3" class="form-control"
            placeholder="Jelaskan ruang lingkup, target, dan catatan pelaksanaan kegiatan...">{{ old('rincian_kegiatan', $activity->rincian_kegiatan ?? '') }}</textarea>
    </div>
</div>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <div>
            <h3 class="card-title">Anggota yang Terlibat</h3>
            <p class="text-muted">Tambahkan pegawai yang terlibat (misal: Dila, Bila, Rizky). Setiap keterlibatan otomatis menambah beban kerja mereka.</p>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addMemberRow()">+ Tambah Anggota</button>
    </div>

    <div id="members-container" style="display:flex;flex-direction:column;gap:10px;">
        @foreach($existingMembers as $idx => $m)
            <div class="member-row" style="display:grid;grid-template-columns:1.3fr 1fr 1.4fr auto;gap:10px;align-items:end;background:#f8fafc;padding:10px;border-radius:8px;border:1px solid #e2e8f0;">
                <div class="form-group">
                    <label>Pegawai</label>
                    <select name="members[{{ $idx }}][user_id]" class="form-control" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(($m['user_id'] ?? '') == $u->id)>
                                {{ $u->name }} {{ $u->jabatan ? '· ' . $u->jabatan : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Peran</label>
                    <input name="members[{{ $idx }}][peran]" class="form-control" placeholder="Pencacah / Pemeriksa / Ketua Tim" value="{{ $m['peran'] ?? 'Anggota' }}">
                </div>
                <div class="form-group">
                    <label>Tugas Awal (Masuk ke Tugas Aktif)</label>
                    <input name="members[{{ $idx }}][catatan_tugas]" class="form-control" placeholder="Opsional (misal: Pencacahan 48 ruta)" value="{{ $m['catatan_tugas'] ?? '' }}">
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.member-row').remove()">Hapus</button>
            </div>
        @endforeach
    </div>
</div>

<template id="member-row-template">
    <div class="member-row" style="display:grid;grid-template-columns:1.3fr 1fr 1.4fr auto;gap:10px;align-items:end;background:#f8fafc;padding:10px;border-radius:8px;border:1px solid #e2e8f0;">
        <div class="form-group">
            <label>Pegawai</label>
            <select name="members[__INDEX__][user_id]" class="form-control" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}">{{ $u->name }} {{ $u->jabatan ? '· ' . $u->jabatan : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Peran</label>
            <input name="members[__INDEX__][peran]" class="form-control" placeholder="Pencacah / Pemeriksa" value="Anggota">
        </div>
        <div class="form-group">
            <label>Tugas Awal (Masuk ke Tugas Aktif)</label>
            <input name="members[__INDEX__][catatan_tugas]" class="form-control" placeholder="Opsional (misal: Pencacahan 48 ruta)">
        </div>
        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.member-row').remove()">Hapus</button>
    </div>
</template>

<script>
    let memberIndex = {{ count($existingMembers) }};

    function refreshMemberSelectOptions() {
        const selects = Array.from(document.querySelectorAll('#members-container select[name*="[user_id]"]'));
        const selectedValues = selects.map((s) => s.value).filter((v) => v !== '');

        selects.forEach((select) => {
            const currentVal = select.value;
            Array.from(select.options).forEach((opt) => {
                if (!opt.value) return;
                opt.disabled = opt.value !== currentVal && selectedValues.includes(opt.value);
            });
        });
    }

    function addMemberRow(userId = '', peran = 'Anggota') {
        const tpl = document.getElementById('member-row-template').innerHTML;
        const html = tpl.replaceAll('__INDEX__', memberIndex++);
        const container = document.getElementById('members-container');
        container.insertAdjacentHTML('beforeend', html);
        const newRow = container.lastElementChild;
        if (userId) {
            newRow.querySelector('select[name*="[user_id]"]').value = userId;
        }
        if (peran) {
            newRow.querySelector('input[name*="[peran]"]').value = peran;
        }
        refreshMemberSelectOptions();
    }

    function syncKetuaTimToMembers() {
        const ketuaSelect = document.getElementById('ketua_tim_id');
        if (!ketuaSelect) return;
        const ketuaId = ketuaSelect.value;
        if (!ketuaId) return;

        const rows = Array.from(document.querySelectorAll('#members-container .member-row'));
        let ketuaRow = rows.find((row) => {
            const peranInput = row.querySelector('input[name*="[peran]"]');
            return peranInput && peranInput.value.trim().toLowerCase() === 'ketua tim';
        });

        const existingSameUserRow = rows.find((row) => {
            const sel = row.querySelector('select[name*="[user_id]"]');
            return sel && sel.value === ketuaId && row !== ketuaRow;
        });

        if (ketuaRow) {
            if (existingSameUserRow) {
                existingSameUserRow.remove();
            }
            const userSelect = ketuaRow.querySelector('select[name*="[user_id]"]');
            if (userSelect) userSelect.value = ketuaId;
        } else if (existingSameUserRow) {
            const peranInput = existingSameUserRow.querySelector('input[name*="[peran]"]');
            if (peranInput) peranInput.value = 'Ketua Tim';
        } else {
            addMemberRow(ketuaId, 'Ketua Tim');
        }

        refreshMemberSelectOptions();
    }

    document.getElementById('ketua_tim_id')?.addEventListener('change', syncKetuaTimToMembers);
    document.getElementById('members-container')?.addEventListener('change', (e) => {
        if (e.target.matches('select[name*="[user_id]"]')) {
            refreshMemberSelectOptions();
        }
    });
    document.getElementById('members-container')?.addEventListener('click', (e) => {
        if (e.target.closest('button')) {
            setTimeout(refreshMemberSelectOptions, 0);
        }
    });
    refreshMemberSelectOptions();
</script>
