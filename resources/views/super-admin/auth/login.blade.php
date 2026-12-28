<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $platformSettings = \App\Models\PlatformSetting::pluck('setting_value', 'setting_key');
        $platformName     = $platformSettings['platform_name'] ?? 'ZAPCODEX';
        $platformLogo     = $platformSettings['platform_logo'] ?? null;
        $platformLogoUrl  = $platformLogo ? asset('storage/' . $platformLogo) : null;
    @endphp

    <title>Super Admin Login | {{ $platformName }}</title>
    <link rel="icon" href="{{ $platformLogoUrl ?? asset('favicon.ico') }}">

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        /* Colours taken from the Super Admin sidebar */
        :root {
            --side: #255267;
            --side-dark: #1C4152;
            --pill: #CFE6F4;
            --soft: #EEF6FB;
            --text: #16374F;
            --muted: #5B7586;
            --line: #DBE8F0;
            --bad: #B5423F;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #F4F7FB;
            color: var(--text);
            font-family: 'DM Sans', system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2 { font-family: 'Outfit', system-ui, sans-serif; }

        .shell {
            width: 100%;
            max-width: 940px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 30px 60px -35px rgba(28, 65, 82, .45);
        }

        /* Brand panel */
        .panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 36px;
            padding: 40px;
            background: var(--side);
            color: #fff;
        }

        .brand { display: flex; align-items: center; gap: 14px; }

        .brand-logo {
            width: 52px;
            height: 52px;
            flex: none;
            display: grid;
            place-items: center;
            border-radius: 14px;
            object-fit: cover;
            background: var(--pill);
            color: var(--side);
            font: 800 23px 'Outfit', sans-serif;
        }

        .brand strong { display: block; font: 800 20px 'Outfit', sans-serif; overflow-wrap: anywhere; }
        .brand span { display: block; margin-top: 2px; font-size: 12.5px; color: var(--pill); }

        .panel h1 { font-size: 30px; font-weight: 700; line-height: 1.2; }
        .panel h1 + p { margin-top: 10px; color: var(--pill); font-size: 14px; line-height: 1.6; }

        .points { list-style: none; display: grid; gap: 12px; margin-top: 26px; }
        .points li { display: flex; align-items: center; gap: 12px; font-size: 13.5px; }

        .points i {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, .12);
            color: var(--pill);
        }

        .panel footer { font-size: 12px; color: var(--pill); }

        /* Form */
        .form-side { display: flex; flex-direction: column; justify-content: center; padding: 52px 44px; }
        .form-side h2 { font-size: 25px; font-weight: 700; }
        .form-side h2 + p { margin: 6px 0 26px; color: var(--muted); font-size: 14px; }

        .alert {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #FBEAE9;
            color: var(--bad);
            font-size: 13px;
            font-weight: 600;
        }

        .alert.success { background: #E4F3EC; color: #247352; }

        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 7px; font-size: 13px; font-weight: 700; }
        .control { position: relative; }

        .control > i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 14px;
            pointer-events: none;
        }

        .control input {
            width: 100%;
            height: 48px;
            padding: 0 46px 0 42px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            color: var(--text);
            font: 400 14px 'DM Sans', sans-serif;
        }

        .control input:focus {
            outline: none;
            border-color: var(--side);
            box-shadow: 0 0 0 3px var(--pill);
        }

        .control input[aria-invalid="true"] { border-color: var(--bad); }

        .toggle {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 8px;
            background: none;
            color: var(--muted);
            cursor: pointer;
        }

        .toggle:hover { background: var(--soft); }

        .hint { display: none; margin-top: 6px; color: #8A5D0C; font-size: 12px; font-weight: 600; }
        .hint.show { display: block; }

        .remember { display: inline-flex; align-items: center; gap: 9px; margin-bottom: 22px; font-size: 13px; color: var(--muted); cursor: pointer; }
        .remember input { width: 16px; height: 16px; accent-color: var(--side); }

        .submit {
            width: 100%;
            height: 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 10px;
            background: var(--side);
            color: #fff;
            font: 700 15px 'DM Sans', sans-serif;
            cursor: pointer;
        }

        .submit:hover { background: var(--side-dark); }
        .submit:disabled { opacity: .7; cursor: wait; }

        .toggle:focus-visible,
        .remember input:focus-visible,
        .submit:focus-visible { outline: 2px solid #3F73AD; outline-offset: 2px; }

        @media (max-width: 800px) {
            .shell { max-width: 440px; grid-template-columns: 1fr; }
            .panel { padding: 24px; }
            .panel-middle, .panel footer { display: none; }
            .form-side { padding: 30px 24px; }
        }
    </style>
</head>

<body>

<main class="shell">

    <aside class="panel">
        <div class="brand">
            @if($platformLogoUrl)
                <img src="{{ $platformLogoUrl }}" alt="" class="brand-logo">
            @else
                <div class="brand-logo">{{ mb_strtoupper(mb_substr($platformName, 0, 1)) }}</div>
            @endif
            <div>
                <strong>{{ $platformName }}</strong>
                <span>{{ $platformSettings['platform_tagline'] ?? 'Footwear Management System' }}</span>
            </div>
        </div>

        <div class="panel-middle">
            <h1>Central Control Panel</h1>
            <p>Run your whole platform from one secure place.</p>

            <ul class="points">
                <li><i class="fas fa-building"></i> Company management</li>
                <li><i class="fas fa-file-contract"></i> Subscriptions and payments</li>
                <li><i class="fas fa-database"></i> Backups and audit logs</li>
            </ul>
        </div>

        <footer>&copy; {{ date('Y') }} {{ $platformName }}. All rights reserved.</footer>
    </aside>

    <section class="form-side">
        <h2>Super Admin Login</h2>
        <p>Sign in to manage your platform.</p>

        @if(session('status'))
            <div class="alert success" role="status">
                <i class="fas fa-circle-check"></i> {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert" role="alert">
                <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('super-admin.login.submit') }}" id="loginForm">
            @csrf

            <div class="field">
                <label for="email">Email Address</label>
                <div class="control">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="Enter your email" autocomplete="username"
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                           required {{ old('email') ? '' : 'autofocus' }}>
                </div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="control">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" autocomplete="current-password"
                           aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                           required {{ old('email') ? 'autofocus' : '' }}>
                    <button type="button" class="toggle" id="togglePassword"
                            aria-label="Show password" aria-pressed="false">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="hint" id="capsHint">Caps Lock is on.</div>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Remember me
            </label>

            <button type="submit" class="submit" id="submitButton">
                <span>Sign In</span> <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </section>

</main>

<script>
(function () {
    const form     = document.getElementById('loginForm');
    const password = document.getElementById('password');
    const toggle   = document.getElementById('togglePassword');
    const capsHint = document.getElementById('capsHint');
    const button   = document.getElementById('submitButton');
    const label    = button.innerHTML;

    toggle.addEventListener('click', function () {
        const show = password.type === 'password';

        password.type = show ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(show));
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.innerHTML = '<i class="fas ' + (show ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
    });

    ['keydown', 'keyup'].forEach(function (type) {
        password.addEventListener(type, function (event) {
            if (event.getModifierState) {
                capsHint.classList.toggle('show', event.getModifierState('CapsLock'));
            }
        });
    });

    /* Stop double submits */
    form.addEventListener('submit', function () {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
    });

    /* Restore the button after using the browser Back button */
    window.addEventListener('pageshow', function () {
        button.disabled = false;
        button.innerHTML = label;
    });
})();
</script>

</body>
</html>