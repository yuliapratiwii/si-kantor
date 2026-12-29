<div class="card">
    <h3 class="card-title">Informasi Akun & Pegawai</h3>
    <div class="form-row-2">
        <div class="form-group">
            <label for="name">Nama Lengkap *</label>
            <input id="name" name="name" class="form-control" required value="{{ old('name', $user->name ?? '') }}">
        </div>
        <div class="form-group">
            <label for="email">Email *</label>
            <input id="email" name="email" type="email" class="form-control" required value="{{ old('email', $user->email ?? '') }}">
        </div>
    </div>

    <div class="form-row-2">
        <div class="form-group">
            <label for="nip">NIP</label>
            <input id="nip" name="nip" class="form-control" placeholder="18 digit NIP" value="{{ old('nip', $user->nip ?? '') }}">
        </div>
        <div class="form-group">
            <label for="jabatan">Jabatan</label>
            <input id="jabatan" name="jabatan" class="form-control" placeholder="Contoh: Statistisi Ahli Muda" value="{{ old('jabatan', $user->jabatan ?? '') }}">
        </div>
    </div>

    <div class="form-row-2">
        <div class="form-group">
            <label for="golongan">Golongan</label>
            <input id="golongan" name="golongan" class="form-control" placeholder="Contoh: III/d" value="{{ old('golongan', $user->golongan ?? '') }}">
        </div>
        <div class="form-group">
            <label for="role">Role *</label>
            <select id="role" name="role" class="form-control" required>
                <option value="PEGAWAI" @selected(old('role', $user->role ?? 'PEGAWAI') === 'PEGAWAI')>PEGAWAI</option>
                <option value="ADMIN_TU" @selected(old('role', $user->role ?? '') === 'ADMIN_TU')>ADMIN_TU</option>
                <option value="KEPALA" @selected(old('role', $user->role ?? '') === 'KEPALA')>KEPALA</option>
                <option value="ADMIN" @selected(old('role', $user->role ?? '') === 'ADMIN')>ADMIN</option>
            </select>
        </div>
    </div>

    <div class="form-row-2">
        <div class="form-group">
            <label for="status">Status *</label>
            <select id="status" name="status" class="form-control" required>
                <option value="Aktif" @selected(old('status', $user->status ?? 'Aktif') === 'Aktif')>Aktif</option>
                <option value="Nonaktif" @selected(old('status', $user->status ?? '') === 'Nonaktif')>Nonaktif</option>
            </select>
        </div>
        <div class="form-group">
            <label for="password">Kata Sandi {{ isset($user) ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
            <input id="password" name="password" type="password" class="form-control" {{ isset($user) ? '' : 'required' }} placeholder="Minimal 6 karakter">
        </div>
    </div>
</div>
