<aside class="sidebar">
    <div class="brand">
        <div class="brand-title">SI Perkantoran</div>
        <div class="brand-sub">BPS Kota Lubuk Linggau</div>
    </div>
    @php
        $kegiatanOpen = request()->routeIs('activities.*') || request()->routeIs('agenda.*') || request()->routeIs('tasks.*');
        $persuratanOpen = request()->routeIs('persuratan.*');
    @endphp
    <nav class="nav-list">
        <div>
            <button type="button" class="nav-group-btn" onclick="toggleSubmenu('kegiatan-submenu', 'kegiatan-arrow')">
                <span>Kegiatan</span>
                <span id="kegiatan-arrow" style="font-size:11px;">{{ $kegiatanOpen ? '▾' : '▸' }}</span>
            </button>
            <div id="kegiatan-submenu" class="nav-submenu" style="display:{{ $kegiatanOpen ? 'flex' : 'none' }};">
                <a href="{{ route('activities.index') }}" class="nav-subitem {{ request()->routeIs('activities.*') ? 'active' : '' }}">
                    Daftar Kegiatan
                </a>
                <a href="{{ route('agenda.index') }}" class="nav-subitem {{ request()->routeIs('agenda.*') ? 'active' : '' }}">
                    Agenda Saya
                </a>
                <a href="{{ route('tasks.my') }}" class="nav-subitem {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                    Tugas Saya
                </a>
            </div>
        </div>

        <a href="{{ route('workload.index') }}" class="nav-item {{ request()->routeIs('workload.*') ? 'active' : '' }}">
            <span>Beban Kerja</span>
        </a>

        <div>
            <button type="button" class="nav-group-btn" onclick="toggleSubmenu('persuratan-submenu', 'persuratan-arrow')">
                <span>Administrasi &amp; Keuangan</span>
                <span id="persuratan-arrow" style="font-size:11px;">{{ $persuratanOpen ? '▾' : '▸' }}</span>
            </button>
            <div id="persuratan-submenu" class="nav-submenu" style="display:{{ $persuratanOpen ? 'flex' : 'none' }};">
                <a href="{{ route('persuratan.dashboard') }}" class="nav-subitem {{ request()->routeIs('persuratan.dashboard') || request()->routeIs('persuratan.register.*') ? 'active' : '' }}">
                    Dashboard &amp; Register
                </a>
                <a href="{{ route('persuratan.surat-masuk.index') }}" class="nav-subitem {{ request()->routeIs('persuratan.surat-masuk.*') ? 'active' : '' }}">
                    Surat Masuk
                </a>
                <a href="{{ route('persuratan.surat-keluar.index') }}" class="nav-subitem {{ request()->routeIs('persuratan.surat-keluar.*') ? 'active' : '' }}">
                    Surat Keluar
                </a>
                <a href="{{ route('persuratan.surat-tugas.index') }}" class="nav-subitem {{ request()->routeIs('persuratan.surat-tugas.*') ? 'active' : '' }}">
                    Surat Tugas &amp; SPD
                </a>
                <a href="{{ route('persuratan.tautan.index') }}" class="nav-subitem {{ request()->routeIs('persuratan.tautan.*') ? 'active' : '' }}">
                    Portal Tautan &amp; Dokumen
                </a>
                <a href="{{ route('persuratan.kode-arsip.index') }}" class="nav-subitem {{ request()->routeIs('persuratan.kode-arsip.*') || request()->routeIs('persuratan.pengaturan.*') ? 'active' : '' }}">
                    {{ auth()->user()->isAdmin() ? 'Kode Arsip & Pengaturan' : 'Kode Arsip' }}
                </a>
            </div>
        </div>

        @if(auth()->user()->isAdmin())
            <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <span>Kelola User</span>
            </a>
        @endif
        <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span>Profil Saya</span>
        </a>
    </nav>
    <div class="user-box">
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">
                Role: {{ strtoupper(auth()->user()->role) }}
                @if(auth()->user()->jabatan)
                    · {{ auth()->user()->jabatan }}
                @endif
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout / Ganti Akun</button>
        </form>
    </div>
</aside>
