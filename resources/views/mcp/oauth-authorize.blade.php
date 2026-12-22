<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otorisasi Koneksi MCP | Panca Jaya Equipment</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            color: #0f172a;
        }
        .oauth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            padding: 1.75rem;
        }
        .oauth-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #eff6ff;
            color: #0084ff;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            margin-bottom: 0.85rem;
        }
        h1 {
            margin: 0 0 0.35rem;
            font-size: 1.2rem;
            font-weight: 700;
        }
        p.sub {
            margin: 0 0 1.25rem;
            font-size: 0.82rem;
            color: #64748b;
            line-height: 1.5;
        }
        .fld { margin-bottom: 0.95rem; }
        .fld label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.35rem;
        }
        .fld input {
            width: 100%;
            padding: 0.68rem 0.85rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.86rem;
            background: #f8fafc;
        }
        .fld input:focus {
            outline: none;
            background: #ffffff;
            border-color: #0084ff;
            box-shadow: 0 0 0 3px rgba(0, 132, 255, 0.12);
        }
        .err {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 0.7rem 0.9rem;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .btn-auth {
            width: 100%;
            padding: 0.78rem 1rem;
            border: none;
            border-radius: 12px;
            background: #0084ff;
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(0, 132, 255, 0.25);
        }
        .btn-auth:hover { background: #0070d9; }
    </style>
</head>
<body>
    @php
        $pjeLogo = \App\Models\Setting::get('logo');
        $pjeName = \App\Models\Setting::get('company_name', 'Panca Jaya Equipment');
    @endphp
    <div class="oauth-card">
        @if($pjeLogo && file_exists(public_path('storage/' . ltrim($pjeLogo, '/'))))
            <div style="margin-bottom:0.85rem;">
                <img src="{{ asset('storage/' . ltrim($pjeLogo, '/')) }}" alt="{{ $pjeName }}" style="max-height:42px;width:auto;object-fit:contain;">
            </div>
        @endif
        <span class="oauth-badge">MCP OAuth 2.0 &bull; {{ $pjeName }}</span>
        <h1>Hubungkan Gemini / Claude</h1>
        <p class="sub">Masuk dengan akun Admin {{ $pjeName }} untuk mengizinkan akses data &amp; analitik via MCP.</p>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ url('/oauth/authorize') }}">
            @csrf
            <input type="hidden" name="client_id" value="{{ $clientId }}">
            <input type="hidden" name="redirect_uri" value="{{ $redirectUri }}">
            <input type="hidden" name="state" value="{{ $state }}">
            <input type="hidden" name="code_challenge" value="{{ $codeChallenge }}">
            <input type="hidden" name="code_challenge_method" value="{{ $codeChallengeMethod }}">
            <input type="hidden" name="scope" value="{{ $scope }}">

            <div class="fld">
                <label for="email">Email Admin</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@pancajayaequipment.com">
            </div>

            <div class="fld">
                <label for="password">Password Admin</label>
                <input id="password" type="password" name="password" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-auth">Login &amp; Izinkan Koneksi MCP</button>
        </form>
    </div>
</body>
</html>
