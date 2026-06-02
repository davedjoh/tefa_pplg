<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Lab TEFA PPLG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #f3e6d6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .wrap {
            display: flex;
            gap: 0;
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(47,42,36,.10);
            width: 100%;
            max-width: 840px;
        }

        /* Left panel */
        .left {
            width: 340px;
            flex-shrink: 0;
            background: #2f2a24;
            padding: 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .brand-mark {
            width: 36px; height: 36px;
            background: #ff6b4a;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .brand-mark i { color: #fff; font-size: 15px; }
        .brand-name { color: #f0e8df; font-size: 13.5px; font-weight: 600; }
        .brand-sub  { color: rgba(255,255,255,.3); font-size: 11px; }

        .left-body { flex: 1; display: flex; flex-direction: column; justify-content: center; padding: 40px 0; }

        .left-body h2 {
            color: #f0e8df;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 14px;
        }

        .left-body h2 em { color: #ff6b4a; font-style: normal; }

        .left-body p {
            color: rgba(255,255,255,.35);
            font-size: 13px;
            line-height: 1.6;
        }

        .left-feats { margin-top: 30px; display: flex; flex-direction: column; gap: 11px; }

        .feat {
            display: flex; align-items: center; gap: 10px;
            color: rgba(255,255,255,.45);
            font-size: 12.5px;
        }

        .feat i {
            width: 18px; text-align: center;
            color: #ff6b4a; opacity: .75;
            font-size: 12px;
        }

        .left-foot { color: rgba(255,255,255,.18); font-size: 11px; }

        /* Right panel — form */
        .right { flex: 1; padding: 44px 40px; display: flex; align-items: center; }

        .form-box { width: 100%; }

        .form-box h1 {
            font-size: 19px;
            font-weight: 700;
            color: #2f2a24;
            margin-bottom: 5px;
        }

        .form-box .sub {
            font-size: 13px;
            color: #7a6c5d;
            margin-bottom: 28px;
        }

        .err-box {
            background: #fdf2f2;
            border: 1px solid #f5c2c0;
            border-radius: 8px;
            padding: 11px 14px;
            margin-bottom: 18px;
        }

        .err-box p {
            font-size: 12.5px;
            color: #8b2a28;
            display: flex; align-items: center; gap: 7px;
            margin-bottom: 3px;
        }

        .err-box p:last-child { margin-bottom: 0; }

        .fg { margin-bottom: 15px; }

        label {
            display: block;
            font-size: 12.5px; font-weight: 500;
            color: #2f2a24;
            margin-bottom: 6px;
        }

        .iw { position: relative; }

        .iw input {
            width: 100%;
            padding: 10px 13px 10px 36px;
            border: 1px solid #e2d9cf;
            border-radius: 8px;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            color: #2f2a24;
            background: #fff;
            outline: none;
            transition: border-color .15s;
        }

        .iw input:focus { border-color: #ff6b4a; }
        .iw input::placeholder { color: #b3a898; }

        .iw i {
            position: absolute;
            left: 12px; top: 50%;
            transform: translateY(-50%);
            color: #b3a898; font-size: 12px;
            pointer-events: none;
        }

        .rem {
            display: flex; align-items: center; gap: 7px;
            margin-bottom: 20px;
        }

        .rem input { accent-color: #ff6b4a; width: 14px; height: 14px; cursor: pointer; }
        .rem label { font-size: 12.5px; color: #7a6c5d; font-weight: 400; cursor: pointer; margin: 0; }

        .btn-login {
            width: 100%;
            background: #ff6b4a;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-size: 13.5px; font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 7px;
            transition: background .15s;
        }

        .btn-login:hover { background: #c65d3a; }

        .demo {
            margin-top: 20px;
            padding: 13px 14px;
            background: #faf7f4;
            border: 1px solid #e2d9cf;
            border-radius: 8px;
        }

        .demo-title {
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .8px;
            color: #b3a898;
            margin-bottom: 9px;
        }

        .demo-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 7px;
        }

        .demo-row:last-child { margin-bottom: 0; }

        .demo-tag {
            font-size: 10px; font-weight: 700;
            padding: 2px 7px; border-radius: 3px;
            background: #ff6b4a; color: #fff;
        }

        .demo-tag.user { background: #7a6c5d; }

        .demo-cred { font-size: 11.5px; color: #7a6c5d; }

        .demo-fill {
            background: none; border: 1px solid #e2d9cf;
            border-radius: 5px; padding: 3px 9px;
            font-size: 11px; color: #7a6c5d;
            cursor: pointer; font-family: 'Inter', sans-serif;
            transition: all .13s;
        }

        .demo-fill:hover { background: #ff6b4a; border-color: #ff6b4a; color: #fff; }

        @media (max-width: 640px) {
            .left { display: none; }
            .right { padding: 36px 28px; }
        }
    </style>
</head>
<body>

<div class="wrap">
    <!-- Left -->
    <div class="left">
        <div class="brand">
            <div class="brand-mark"><i class="fa-solid fa-laptop-code"></i></div>
            <div>
                <div class="brand-name">Lab TEFA PPLG</div>
                <div class="brand-sub">Sistem Peminjaman Peralatan</div>
            </div>
        </div>

        <div class="left-body">
            <h2>Kelola peminjaman<br>dengan <em>mudah.</em></h2>
            <p>Platform pencatatan peminjaman peralatan Lab TEFA PPLG untuk mendukung kegiatan pembelajaran.</p>

            <div class="left-feats">
                <div class="feat"><i class="fa-solid fa-shield-halved"></i> Login Admin & User</div>
                <div class="feat"><i class="fa-solid fa-clipboard-list"></i> Riwayat peminjaman tercatat</div>
                <div class="feat"><i class="fa-solid fa-gauge"></i> Dashboard statistik</div>
                <div class="feat"><i class="fa-solid fa-box"></i> Manajemen inventaris</div>
            </div>
        </div>

        <div class="left-foot">© {{ date('Y') }} SMK Lab TEFA PPLG</div>
    </div>

    <!-- Right -->
    <div class="right">
        <div class="form-box">
            <h1>Selamat datang</h1>
            <p class="sub">Masuk ke akun Anda untuk melanjutkan</p>

            @if($errors->any())
                <div class="err-box">
                    @foreach($errors->all() as $e)
                        <p><i class="fa-solid fa-triangle-exclamation" style="font-size:11px;"></i> {{ $e }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="fg">
                    <label for="email">Email</label>
                    <div class="iw">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="email@tefa.sch.id" required autocomplete="email">
                    </div>
                </div>

                <div class="fg">
                    <label for="password">Password</label>
                    <div class="iw">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" id="password" name="password"
                            placeholder="••••••••" required autocomplete="current-password">
                    </div>
                </div>

                <div class="rem">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function fill(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
</script>

</body>
</html>
