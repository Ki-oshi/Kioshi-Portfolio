<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — Kioshi Portfolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --black: #080808;
            --black2: #101010;
            --black3: #1a1a1a;
            --red: #c0392b;
            --red-dim: #7f1d1d;
            --gold: #d4af37;
            --white: #f5f5f5;
            --muted: #6b6b6b;
            --border: #242424;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--black);
            color: var(--white);
            overflow: hidden;
        }

        .scene {
            position: fixed;
            inset: 0;
            display: flex;
        }

        /* Left side — branding */
        .panel-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(192, 57, 43, 0.18) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 20%, rgba(212, 175, 55, 0.06) 0%, transparent 50%);
            pointer-events: none;
        }

        /* Grid lines decoration */
        .grid-lines {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(4rem, 8vw, 7rem);
            line-height: 0.9;
            letter-spacing: 6px;
            color: var(--white);
        }

        .brand-logo span {
            color: var(--red);
        }

        .brand-line {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--red), var(--gold));
            margin: 20px 0;
        }

        .brand-sub {
            font-size: 0.75rem;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .brand-desc {
            margin-top: 28px;
            font-size: 0.9rem;
            color: #555;
            max-width: 340px;
            line-height: 1.7;
        }

        .brand-desc strong {
            color: var(--gold);
            font-weight: 500;
        }

        /* Bottom tag */
        .panel-left-footer {
            position: absolute;
            bottom: 30px;
            left: 60px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            color: #333;
            letter-spacing: 2px;
        }

        /* Right side — form */
        .panel-right {
            width: 460px;
            background: var(--black2);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 48px;
            flex-shrink: 0;
        }

        .form-header {
            margin-bottom: 36px;
        }

        .form-header h1 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.2rem;
            letter-spacing: 3px;
            color: var(--white);
        }

        .form-header p {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 6px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #444;
            font-size: 0.85rem;
            pointer-events: none;
            transition: color .2s;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px 12px 40px;
            background: var(--black3);
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(192, 57, 43, 0.12);
        }

        .form-control:focus+.input-icon,
        .input-wrap:focus-within .input-icon {
            color: var(--red);
        }

        .form-control::placeholder {
            color: #3a3a3a;
        }

        /* Error */
        .field-error {
            font-size: 0.75rem;
            color: #f87171;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Remember + forgot row */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            color: var(--muted);
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            accent-color: var(--red);
            width: 15px;
            height: 15px;
        }

        /* Submit */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--red);
            color: #fff;
            border: none;
            border-radius: 7px;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.1rem;
            letter-spacing: 4px;
            cursor: pointer;
            transition: background .2s, transform .1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: #a93226;
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        /* Alert */
        .alert {
            padding: 11px 14px;
            border-radius: 6px;
            font-size: 0.8rem;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .alert-success {
            background: rgba(22, 101, 52, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }

        .alert-danger {
            background: rgba(127, 29, 29, 0.3);
            border: 1px solid rgba(192, 57, 43, 0.4);
            color: #fca5a5;
        }

        /* Divider */
        .form-divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 28px 0;
        }

        .back-link {
            text-align: center;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .back-link a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 500;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        /* Fade in animation */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .panel-right {
            animation: fadeUp .5s ease forwards;
        }

        /* Mobile */
        @media (max-width: 768px) {
            .panel-left {
                display: none;
            }

            .panel-right {
                width: 100%;
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>
    <div class="scene">

        {{-- LEFT PANEL --}}
        <div class="panel-left">
            <div class="grid-lines"></div>

            <div class="brand">
                <div class="brand-logo">K<span>ii</span>oshi</div>
                <div class="brand-line"></div>
                <div class="brand-sub">Personal Portfolio</div>
                <p class="brand-desc">
                    Crafted by <strong>Lean Aclan</strong> — 3rd Year BSIT at
                    Our Lady of Fatima University.<br>
                    Full-stack developer & UI designer.
                </p>
            </div>

            <div class="panel-left-footer">KIOSHI © {{ date('Y') }} — ADMIN PANEL</div>
        </div>

        {{-- RIGHT PANEL --}}
        <div class="panel-right">
            <div class="form-header">
                <h1>Admin Login</h1>
                <p>Restricted access. Authorized personnel only.</p>
            </div>

            {{-- Status alerts --}}
            @if(session('status'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('status') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-xmark"></i>
                {{ session('error') }}
            </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-wrap">
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-control"
                            placeholder="Enter your username"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            autofocus>
                        <i class="fa-solid fa-user input-icon"></i>
                    </div>
                    @error('username')
                    <div class="field-error">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="••••••••"
                            autocomplete="current-password">
                        <i class="fa-solid fa-lock input-icon"></i>
                    </div>
                    @error('password')
                    <div class="field-error">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-row">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Keep me signed in
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-shield-halved"></i>
                    Enter Dashboard
                </button>
            </form>

            <hr class="form-divider">

            <div class="back-link">
                <a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Return to Portfolio</a>
            </div>
        </div>

    </div>
</body>

</html>