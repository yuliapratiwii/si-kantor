<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login · SI Perkantoran BPS Kota Lubuklinggau</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f3f6fa; color: #0f172a; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 24px;
        }
        .card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 14px;
            padding: 32px; box-shadow: 0 6px 24px rgba(15,23,42,0.06);
            max-width: 440px; width: 100%;
            display: flex; flex-direction: column; gap: 18px;
        }
        .brand-pill {
            display: inline-block; background: #0a3a6b; color: #fff;
            font-size: 12px; font-weight: 600; padding: 5px 12px; border-radius: 999px; width: fit-content;
        }
        h1 { font-size: 22px; font-weight: 700; }
        .sub { font-size: 13px; color: #475569; line-height: 1.5; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        label { font-size: 12px; font-weight: 600; color: #475569; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13.5px;
        }
        input:focus { outline: 2px solid rgba(11, 92, 173, 0.2); border-color: #0b5cad; }
        .remember { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #475569; }
        .btn-primary {
            background: #0b5cad; color: #fff; border: none; padding: 11px 16px;
            border-radius: 8px; font-size: 13.5px; font-weight: 600; cursor: pointer; width: 100%;
        }
        .btn-primary:hover { background: #08488a; }
        .err { background: #fee2e2; color: #b91c1c; padding: 10px 12px; border-radius: 8px; font-size: 12.5px; }
    </style>
</head>
<body>
<div class="card">
    <span class="brand-pill">SI Perkantoran · BPS Kota Lubuklinggau</span>
    <div>
        <h1>Masuk ke Sistem</h1>
        <p class="sub">Gunakan email resmi BPS Kota Lubuklinggau untuk mengakses modul kegiatan dan beban kerja pegawai.</p>
    </div>

    @if($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" style="display:flex;flex-direction:column;gap:14px;">
        @csrf
        <div class="form-group">
            <label for="email">Email Pegawai</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@bps16740.go.id" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" required>
        </div>
        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            <span>Ingat sesi login saya</span>
        </label>
        <button type="submit" class="btn-primary">Masuk</button>
    </form>
</div>
</body>
</html>
