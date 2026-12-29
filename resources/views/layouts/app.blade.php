<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI Perkantoran · BPS Kota Lubuklinggau')</title>
    <style>
        :root {
            --bg-canvas: #f3f6fa;
            --bg-surface: #ffffff;
            --bg-sidebar: #0a3a6b;
            --brand-primary: #0b5cad;
            --brand-hover: #08488a;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --track: #e8eef6;
            --success: #15803d;
            --success-bg: #dcfce7;
            --warning: #b45309;
            --warning-bg: #fef3c7;
            --warning-bar: #c45e0c;
            --info: #1d4ed8;
            --info-bg: #dbeafe;
            --danger: #b91c1c;
            --danger-bg: #fee2e2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-canvas);
            color: var(--text-primary);
            line-height: 1.45;
        }
        .app-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 244px; flex-shrink: 0; background: var(--bg-sidebar); color: #fff;
            display: flex; flex-direction: column; padding: 24px 14px 18px; gap: 20px;
            position: sticky; top: 0; height: 100vh;
        }
        .brand { padding: 0 10px; }
        .brand-title { font-size: 16px; font-weight: 700; color: #fff; }
        .brand-sub { font-size: 12px; color: #cfe0f5; margin-top: 2px; }
        .nav-list { display: flex; flex-direction: column; gap: 4px; flex: 1; }
        .nav-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 12px; border-radius: 8px; text-decoration: none;
            color: #d9e8fa; font-size: 13.5px; font-weight: 500;
        }
        .nav-item:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-item.active { background: #fff; color: var(--text-primary); font-weight: 600; }
        .nav-group-btn {
            width: 100%; display: flex; align-items: center; justify-content: space-between;
            padding: 10px 12px; border-radius: 8px; border: none; background: transparent;
            color: #d9e8fa; font-size: 13.5px; font-weight: 600; cursor: pointer; font-family: inherit;
        }
        .nav-group-btn:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-submenu {
            display: flex; flex-direction: column; gap: 3px;
            padding-left: 14px; margin-top: 2px; margin-bottom: 4px;
            border-left: 1px solid rgba(255,255,255,0.18); margin-left: 12px;
        }
        .nav-subitem {
            display: flex; align-items: center; padding: 8px 12px; border-radius: 8px;
            text-decoration: none; color: #cfe0f5; font-size: 13px; font-weight: 500;
        }
        .nav-subitem:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .nav-subitem.active { background: rgba(255,255,255,0.16); color: #fff; font-weight: 600; }
        .user-box {
            background: rgba(255,255,255,0.12); border-radius: 10px; padding: 12px;
            display: flex; flex-direction: column; gap: 8px;
        }
        .user-name { font-size: 13px; font-weight: 600; color: #fff; }
        .user-role { font-size: 11px; color: #cfe0f5; }
        .main-content { flex: 1; min-width: 0; padding: 24px 28px 48px; max-width: 1280px; display: flex; flex-direction: column; gap: 20px; }
        .page-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; }
        .page-title { font-size: 24px; font-weight: 700; }
        .page-subtitle { font-size: 13px; color: var(--text-secondary); margin-top: 2px; }
        .card {
            background: var(--bg-surface); border: 1px solid var(--border); border-radius: 12px;
            padding: 20px; box-shadow: 0 1px 3px rgba(15,23,42,0.05);
            display: flex; flex-direction: column; gap: 14px; min-width: 0; max-width: 100%;
        }
        .card-title { font-size: 16px; font-weight: 700; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .font-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
        .pagination-wrap nav { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; }
        .pagination-wrap nav svg { width: 16px; height: 16px; }
        .pagination-wrap nav a, .pagination-wrap nav span[aria-current="page"] span {
            display: inline-flex; align-items: center; justify-content: center; min-width: 32px; height: 32px;
            padding: 0 10px; border-radius: 6px; border: 1px solid var(--border); text-decoration: none; color: var(--text-primary); background: #fff;
        }
        .pagination-wrap nav span[aria-current="page"] span { background: var(--brand-primary); color: #fff; border-color: var(--brand-primary); font-weight: 600; }
        .kpi-card { gap: 6px; padding: 18px; }
        a.kpi-card {
            text-decoration: none; color: inherit; cursor: pointer;
            transition: transform 150ms ease, box-shadow 150ms ease, border-color 150ms ease;
        }
        a.kpi-card:hover {
            border-color: var(--brand-primary);
            box-shadow: 0 6px 18px rgba(11, 92, 173, 0.12);
            transform: translateY(-2px);
        }
        a.kpi-card:active { transform: translateY(0); }
        .kpi-label { font-size: 12px; font-weight: 500; color: var(--text-secondary); }
        .kpi-val { font-size: 26px; font-weight: 700; }
        .kpi-sub { font-size: 11.5px; color: var(--text-muted); }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 15px; border-radius: 8px; font-size: 13px; font-weight: 600;
            cursor: pointer; border: 1px solid transparent; text-decoration: none;
            transition: background-color 150ms ease, border-color 150ms ease, transform 80ms ease;
            user-select: none;
        }
        .btn:active { transform: translateY(1px); }
        .btn-sm { padding: 6px 11px; font-size: 12px; }
        .btn-primary { background: var(--brand-primary); color: #fff; }
        .btn-primary:hover { background: var(--brand-hover); }
        .btn-secondary { background: #fff; color: var(--text-primary); border-color: var(--border); }
        .btn-secondary:hover { background: #f8fafc; }
        .btn-danger { background: #fff; color: var(--danger); border-color: #fecaca; }
        .btn-logout {
            width: 100%; padding: 7px 10px; border-radius: 6px; font-size: 12px; font-weight: 600;
            background: rgba(255,255,255,0.14); color: #fff; border: 1px solid rgba(255,255,255,0.25); cursor: pointer;
        }
        .badge {
            display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px;
            font-size: 12px; font-weight: 600; white-space: nowrap;
        }
        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-warning { background: var(--warning-bg); color: var(--warning); }
        .badge-info { background: var(--info-bg); color: var(--info); }
        .badge-danger { background: var(--danger-bg); color: var(--danger); }
        .badge-neutral { background: #f1f5f9; color: var(--text-secondary); }
        table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
        th {
            text-align: left; font-size: 12px; font-weight: 600; color: var(--text-secondary);
            background: var(--bg-canvas); padding: 8px 8px;
        }
        td { padding: 9px 8px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        .progress-track { width: 100%; height: 8px; background: var(--track); border-radius: 999px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 999px; background: var(--brand-primary); }
        .progress-fill.warning { background: var(--warning-bar); }
        .alert-success {
            background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0;
            padding: 12px 16px; border-radius: 10px; font-size: 13px; font-weight: 500;
        }
        .alert-error {
            background: var(--danger-bg); color: var(--danger); border: 1px solid #fecaca;
            padding: 12px 16px; border-radius: 10px; font-size: 13px;
        }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 12px; font-weight: 600; color: var(--text-secondary); }
        .form-control {
            width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px;
            font-size: 13px; font-family: inherit; background: #fff; color: var(--text-primary);
        }
        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .text-muted { color: var(--text-muted); font-size: 12px; }
        .chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .chip { background: var(--bg-canvas); border: 1px solid var(--border); border-radius: 999px; padding: 3px 9px; font-size: 11.5px; }
        .dropdown { position: relative; display: inline-block; }
        .dropdown-menu {
            display: none; position: fixed; min-width: 185px; background: #fff;
            border: 1px solid var(--border); border-radius: 10px; padding: 6px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12); z-index: 9999; text-align: left;
        }
        .dropdown-menu.open { display: flex; flex-direction: column; gap: 2px; }
        .dropdown-item {
            display: block; padding: 7px 10px; border-radius: 6px; font-size: 12.5px;
            font-weight: 500; color: var(--text-primary); text-decoration: none; white-space: nowrap;
        }
        .dropdown-item:hover { background: var(--bg-canvas); color: var(--brand-primary); }
        .dropdown-divider { height: 1px; background: var(--border); margin: 4px 0; }
        .dropdown-label { font-size: 10.5px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; padding: 4px 10px 2px; }
        .toast-container {
            position: fixed; top: 20px; right: 20px; z-index: 10000;
            display: flex; flex-direction: column; gap: 10px; max-width: 380px; width: calc(100vw - 40px);
            pointer-events: none;
        }
        .toast {
            pointer-events: auto; display: flex; align-items: flex-start; gap: 10px;
            padding: 13px 15px; border-radius: 12px; background: #fff;
            border: 1px solid var(--border); box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
            font-size: 13px; color: var(--text-primary);
            animation: toastIn 220ms cubic-bezier(0.16, 1, 0.3, 1);
            transition: opacity 200ms ease, transform 200ms ease;
        }
        .toast.hiding { opacity: 0; transform: translateX(18px); }
        .toast-accent { width: 4px; align-self: stretch; border-radius: 999px; flex-shrink: 0; }
        .toast-success .toast-accent { background: var(--success); }
        .toast-warning .toast-accent { background: var(--warning); }
        .toast-error .toast-accent { background: var(--danger); }
        .toast-info .toast-accent { background: var(--brand-primary); }
        .toast-body { flex: 1; line-height: 1.4; }
        .toast-title { font-weight: 700; font-size: 13px; margin-bottom: 2px; }
        .toast-close {
            background: none; border: none; color: var(--text-muted); cursor: pointer;
            font-size: 16px; line-height: 1; padding: 0 2px;
        }
        .toast-close:hover { color: var(--text-primary); }
        @keyframes toastIn {
            from { opacity: 0; transform: translateY(-10px) translateX(12px); }
            to { opacity: 1; transform: translateY(0) translateX(0); }
        }
        @media (max-width: 900px) {
            .app-shell { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; }
            .grid-4, .grid-3, .grid-2, .form-row-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="app-shell">
    @include('layouts.partials.sidebar')
    <main class="main-content">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">
                <ul style="padding-left:18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</div>
<div id="toast-container" class="toast-container"></div>
<script>
    function showToast(message, type = 'success', title = null) {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const defaultTitles = {
            success: 'Berhasil',
            warning: 'Perhatian',
            error: 'Gagal',
            info: 'Informasi'
        };
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-accent"></div>
            <div class="toast-body">
                <div class="toast-title">${title || defaultTitles[type] || 'Info'}</div>
                <div>${message}</div>
            </div>
            <button type="button" class="toast-close" aria-label="Tutup" onclick="dismissToast(this.parentElement)">×</button>
        `;
        container.appendChild(toast);
        setTimeout(() => dismissToast(toast), 4500);
    }
    function dismissToast(toast) {
        if (!toast || toast.classList.contains('hiding')) return;
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 220);
    }
    @if(session('success'))
        document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));
    @endif
    function toggleSubmenu(subId, arrowId) {
        const sub = document.getElementById(subId);
        const arrow = document.getElementById(arrowId);
        const isHidden = sub.style.display === 'none';
        sub.style.display = isHidden ? 'flex' : 'none';
        arrow.textContent = isHidden ? '▾' : '▸';
    }
    function toggleKegiatanMenu() {
        toggleSubmenu('kegiatan-submenu', 'kegiatan-arrow');
    }
    function toggleDropdown(btn, e) {
        e.stopPropagation();
        const menu = btn.nextElementSibling;
        const wasOpen = menu.classList.contains('open');
        document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'));
        if (!wasOpen) {
            menu.classList.add('open');
            const rect = btn.getBoundingClientRect();
            const menuW = menu.offsetWidth || 185;
            const left = Math.min(window.innerWidth - menuW - 12, Math.max(12, rect.right - menuW));
            const spaceBelow = window.innerHeight - rect.bottom;
            const menuH = menu.offsetHeight || 160;
            const top = spaceBelow >= menuH + 8 ? rect.bottom + 4 : Math.max(8, rect.top - menuH - 4);
            menu.style.left = left + 'px';
            menu.style.top = top + 'px';
        }
    }
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'));
    });
</script>
</body>
</html>
