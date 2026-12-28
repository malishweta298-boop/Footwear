<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        /* Platform branding (falls back to defaults if the table is unavailable) */
        try {
            $platformSettings = \App\Models\PlatformSetting::pluck('setting_value', 'setting_key');
        } catch (\Throwable $e) {
            $platformSettings = collect();
        }

        $platformName    = $platformSettings['platform_name'] ?? 'ZAPCODEX';
        $platformLogo    = $platformSettings['platform_logo'] ?? null;
        $platformLogoUrl = $platformLogo ? asset('storage/' . $platformLogo) : null;

        $hour     = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    @endphp

    <title>{{ $platformName }} Footwear | Login</title>

    @if($platformLogoUrl)
        <link rel="icon" type="image/png" sizes="32x32" href="{{ $platformLogoUrl }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
            --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
            --line:rgba(141,178,218,.35);
            --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
            --warn:#9A6A12; --warn-soft:#FFF1D6;
            --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:24px;
            font-family:var(--f-body);
            color:var(--navy-2);
            background:linear-gradient(135deg,#DCE8F4 0%,#EEF4FB 55%,#CFE0F2 100%);
            -webkit-font-smoothing:antialiased;
        }

        a { text-decoration:none; }

        /* ---------- Shell ---------- */
        .lg-shell {
            width:100%;
            max-width:1020px;
            display:grid;
            grid-template-columns:1.05fr 1fr;
            border-radius:32px;
            overflow:hidden;
            background:#fff;
            box-shadow:0 1px 0 rgba(18,41,74,.06), 0 40px 70px -40px rgba(18,41,74,.65);
        }

        /* ---------- Left brand panel ---------- */
        .lg-side {
            position:relative;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            gap:34px;
            padding:44px 40px;
            color:#fff;
            background:linear-gradient(160deg,var(--navy) 0%,var(--navy-2) 60%,var(--royal) 100%);
            overflow:hidden;
        }

        .lg-side::before,
        .lg-side::after {
            content:"";
            position:absolute;
            border-radius:50%;
            pointer-events:none;
        }

        .lg-side::before { top:-110px; right:-110px; width:300px; height:300px; background:radial-gradient(circle,rgba(141,178,218,.28),transparent 68%); }
        .lg-side::after  { bottom:-130px; left:-90px; width:300px; height:300px; background:radial-gradient(circle,rgba(63,115,173,.35),transparent 68%); }

        .lg-side > * { position:relative; z-index:1; }

        .lg-brand { display:flex; align-items:center; gap:14px; }

        .lg-logo {
            width:52px; height:52px; flex:none; border-radius:17px; object-fit:cover;
            display:grid; place-items:center;
            background:linear-gradient(145deg,var(--blue),var(--royal));
            font-family:var(--f-head); font-size:22px; font-weight:800; color:#fff;
            box-shadow:0 12px 22px -12px rgba(0,0,0,.6);
        }

        .lg-brand-name { font-family:var(--f-head); font-size:1.3rem; font-weight:800; letter-spacing:-.01em; line-height:1.1; overflow-wrap:anywhere; }
        .lg-brand small { display:block; margin-top:5px; color:var(--sky-md); font-size:10px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }

        .lg-hero h2 { font-family:var(--f-head); font-size:clamp(1.6rem,2.6vw,2.15rem); font-weight:700; letter-spacing:-.02em; line-height:1.18; }
        .lg-hero p { margin-top:12px; max-width:380px; font-size:14px; line-height:1.65; color:var(--sky-lt); }

        .lg-points { list-style:none; display:flex; flex-direction:column; gap:12px; }

        .lg-points li {
            display:flex; align-items:center; gap:13px;
            padding:11px 14px; border-radius:16px;
            background:rgba(255,255,255,.08); font-size:13.5px; font-weight:500; color:#fff;
        }

        .lg-points i {
            width:34px; height:34px; flex:none; display:grid; place-items:center;
            border-radius:11px; background:rgba(255,255,255,.14); font-size:13px; color:var(--sky-lt);
        }

        .lg-side-foot { font-size:12px; color:var(--sky-md); }

        /* ---------- Right form panel ---------- */
        .lg-main { display:flex; flex-direction:column; justify-content:center; padding:48px 44px; }

        .lg-badge {
            display:inline-flex; align-items:center; gap:8px; align-self:flex-start;
            padding:6px 14px; border-radius:999px; background:var(--sky-lt); color:var(--royal);
            font-size:11.5px; font-weight:700;
        }

        .lg-title { margin:14px 0 4px; font-family:var(--f-head); font-size:1.75rem; font-weight:700; letter-spacing:-.02em; color:var(--navy); }
        .lg-sub { margin-bottom:22px; font-size:13.5px; color:var(--muted); }

        /* alerts */
        .lg-alert {
            display:flex; align-items:flex-start; gap:11px;
            margin-bottom:16px; padding:12px 14px; border-radius:16px; font-size:13px; line-height:1.5;
        }
        .lg-alert i { margin-top:2px; }
        .lg-alert.is-ok  { background:var(--ok-soft); color:var(--ok); }
        .lg-alert.is-bad { background:var(--bad-soft); color:var(--bad); }

        /* fields */
        .lg-field { margin-bottom:16px; }

        .lg-label { display:block; margin-bottom:7px; font-size:12.5px; font-weight:700; color:var(--navy-2); }

        .lg-input-wrap { position:relative; }

        .lg-input-wrap > i.lead {
            position:absolute; left:16px; top:50%; transform:translateY(-50%);
            font-size:14px; color:var(--blue); pointer-events:none;
        }

        .lg-input {
            width:100%; min-height:50px; padding:12px 16px 12px 44px;
            border:1.5px solid transparent; border-radius:16px;
            background:var(--mist); color:var(--navy); font:500 14px var(--f-body);
            outline:none; transition:border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .lg-input::placeholder { color:#8BA0B8; font-weight:400; }
        .lg-input:focus { background:#fff; border-color:var(--blue); box-shadow:0 0 0 4px rgba(63,115,173,.14); }
        .lg-input.is-invalid { border-color:var(--bad); background:#fff; }
        .lg-input.is-invalid:focus { box-shadow:0 0 0 4px rgba(192,82,79,.14); }
        .lg-input.text-upper { text-transform:uppercase; letter-spacing:.06em; }
        .lg-input.text-upper::placeholder { text-transform:none; letter-spacing:0; }
        .lg-input.has-toggle { padding-right:50px; }

        .lg-toggle {
            position:absolute; right:8px; top:50%; transform:translateY(-50%);
            width:36px; height:36px; display:grid; place-items:center;
            border:0; border-radius:12px; background:transparent; color:var(--muted); font-size:14px; cursor:pointer;
            transition:background .2s ease, color .2s ease;
        }
        .lg-toggle:hover { background:var(--sky-lt); color:var(--royal); }
        .lg-toggle:focus-visible { outline:2px solid var(--royal); outline-offset:1px; }

        .lg-error { display:none; margin-top:6px; font-size:12px; font-weight:500; color:var(--bad); }
        .lg-error.show, .lg-error.server { display:block; }

        .lg-caps { display:none; align-items:center; gap:8px; margin-top:7px; font-size:12px; font-weight:600; color:var(--warn); }
        .lg-caps.show { display:flex; }

        /* button */
        .lg-btn {
            width:100%; min-height:52px; margin-top:6px;
            display:flex; align-items:center; justify-content:center; gap:10px;
            border:0; border-radius:999px; cursor:pointer;
            background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff;
            font:700 14.5px var(--f-body);
            box-shadow:0 16px 26px -16px rgba(36,80,127,.95);
            transition:transform .2s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .lg-btn:hover { transform:translateY(-2px); box-shadow:0 20px 30px -16px rgba(36,80,127,1); }
        .lg-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
        .lg-btn:disabled { opacity:.75; cursor:progress; transform:none; }

        .lg-spinner {
            display:none; width:17px; height:17px; border-radius:50%;
            border:2.5px solid rgba(255,255,255,.4); border-top-color:#fff;
            animation:lg-spin .7s linear infinite;
        }
        .lg-btn.is-loading .lg-spinner { display:inline-block; }
        .lg-btn.is-loading .lg-btn-icon { display:none; }

        @keyframes lg-spin { to { transform:rotate(360deg); } }

        .lg-foot { margin-top:22px; padding-top:18px; border-top:1px solid var(--line); text-align:center; font-size:12px; color:var(--muted); }
        .lg-foot i { margin-right:6px; color:var(--blue); }

        /* ---------- Responsive ---------- */
        @media (max-width:880px) {
            .lg-shell { grid-template-columns:1fr; max-width:480px; }
            .lg-side { display:none; }
            .lg-main { padding:38px 28px; }
        }

        @media (max-width:420px) {
            body { padding:14px; }
            .lg-main { padding:30px 20px; }
        }

        @media (prefers-reduced-motion:reduce) {
            .lg-btn, .lg-input, .lg-toggle { transition:none; }
            .lg-btn:hover { transform:none; }
            .lg-spinner { animation-duration:1.6s; }
        }
    </style>
</head>

<body>

<div class="lg-shell">

    {{-- ===================== BRAND PANEL ===================== --}}
    <aside class="lg-side" aria-hidden="false">

        <div class="lg-brand">
            @if($platformLogoUrl)
                <img src="{{ $platformLogoUrl }}" alt="{{ $platformName }} logo" class="lg-logo">
            @else
                <div class="lg-logo"><i class="fas fa-shoe-prints"></i></div>
            @endif

            <div>
                <div class="lg-brand-name">{{ $platformName }}</div>
                <small>Footwear Management System</small>
            </div>
        </div>

        <div class="lg-hero">
            <h2>Run every branch from one place.</h2>
            <p>Billing, stock, purchases and reports for your footwear business, kept in sync across all your stores.</p>
        </div>

        <ul class="lg-points">
            <li><i class="fas fa-cash-register"></i> Fast POS billing and invoices</li>
            <li><i class="fas fa-boxes-stacked"></i> Live stock and transfers across branches</li>
            <li><i class="fas fa-chart-pie"></i> Branch-wise sales and expense reports</li>
        </ul>

        <div class="lg-side-foot">© {{ date('Y') }} {{ $platformName }}. All rights reserved.</div>

    </aside>

    {{-- ===================== LOGIN FORM ===================== --}}
    <main class="lg-main">

        <span class="lg-badge"><i class="fas fa-lock"></i> Secure staff login</span>

        <h1 class="lg-title">{{ $greeting }}!</h1>
        <p class="lg-sub">Sign in with your company code to open your dashboard.</p>

        @if(session('success'))
            <div class="lg-alert is-ok" role="status">
                <i class="fas fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="lg-alert is-bad" role="alert">
                <i class="fas fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="loginForm" novalidate>
            @csrf

            {{-- Company code --}}
            <div class="lg-field">
                <label class="lg-label" for="company_code">Company Code</label>

                <div class="lg-input-wrap">
                    <i class="fas fa-building lead"></i>

                    <input type="text"
                           id="company_code"
                           name="company_code"
                           class="lg-input text-upper @error('company_code') is-invalid @enderror"
                           placeholder="Enter company code"
                           value="{{ old('company_code') }}"
                           autocomplete="organization"
                           autocapitalize="characters"
                           spellcheck="false"
                           maxlength="50"
                           required
                           autofocus>
                </div>

                @error('company_code')
                    <span class="lg-error server">{{ $message }}</span>
                @enderror
                <span class="lg-error" data-error-for="company_code"></span>
            </div>

            {{-- Email --}}
            <div class="lg-field">
                <label class="lg-label" for="email">Email Address</label>

                <div class="lg-input-wrap">
                    <i class="fas fa-envelope lead"></i>

                    <input type="email"
                           id="email"
                           name="email"
                           class="lg-input @error('email') is-invalid @enderror"
                           placeholder="Enter your email"
                           value="{{ old('email') }}"
                           autocomplete="username"
                           inputmode="email"
                           required>
                </div>

                @error('email')
                    <span class="lg-error server">{{ $message }}</span>
                @enderror
                <span class="lg-error" data-error-for="email"></span>
            </div>

            {{-- Password --}}
            <div class="lg-field">
                <label class="lg-label" for="password">Password</label>

                <div class="lg-input-wrap">
                    <i class="fas fa-key lead"></i>

                    <input type="password"
                           id="password"
                           name="password"
                           class="lg-input has-toggle @error('password') is-invalid @enderror"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required>

                    <button type="button" class="lg-toggle" id="togglePassword" aria-label="Show password" aria-pressed="false">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                @error('password')
                    <span class="lg-error server">{{ $message }}</span>
                @enderror
                <span class="lg-error" data-error-for="password"></span>

                <div class="lg-caps" id="capsWarning" role="status">
                    <i class="fas fa-triangle-exclamation"></i> Caps Lock is on
                </div>
            </div>

            <button type="submit" class="lg-btn" id="loginButton">
                <i class="fas fa-right-to-bracket lg-btn-icon"></i>
                <span class="lg-spinner" aria-hidden="true"></span>
                <span id="loginButtonText">Login to Dashboard</span>
            </button>
        </form>

        <p class="lg-foot">
            <i class="fas fa-shield-halved"></i> Authorized staff access only
        </p>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form       = document.getElementById('loginForm');
    const company    = document.getElementById('company_code');
    const email      = document.getElementById('email');
    const password   = document.getElementById('password');
    const toggle     = document.getElementById('togglePassword');
    const caps       = document.getElementById('capsWarning');
    const button     = document.getElementById('loginButton');
    const buttonText = document.getElementById('loginButtonText');

    const STORAGE_KEY = 'zap.login.company_code';

    /* ---------- Remember last company code (light per-browser convenience) ---------- */
    try {
        const saved = localStorage.getItem(STORAGE_KEY);

        if (saved && !company.value) {
            company.value = saved;
            email.focus();
        }
    } catch (error) { /* storage unavailable, ignore */ }

    /* ---------- Company code: uppercase and strip spaces as you type ---------- */
    company.addEventListener('input', function () {
        const start = company.selectionStart;

        company.value = company.value.toUpperCase().replace(/\s+/g, '');

        try { company.setSelectionRange(start, start); } catch (error) {}
    });

    /* ---------- Show / hide password ---------- */
    toggle.addEventListener('click', function () {
        const reveal = password.type === 'password';

        password.type = reveal ? 'text' : 'password';

        toggle.setAttribute('aria-pressed', reveal ? 'true' : 'false');
        toggle.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
        toggle.querySelector('i').className = reveal ? 'fas fa-eye-slash' : 'fas fa-eye';

        password.focus();
    });

    /* ---------- Caps Lock warning ---------- */
    function checkCaps(event) {
        if (!event.getModifierState) return;

        caps.classList.toggle('show', event.getModifierState('CapsLock'));
    }

    password.addEventListener('keyup', checkCaps);
    password.addEventListener('keydown', checkCaps);
    password.addEventListener('blur', function () { caps.classList.remove('show'); });

    /* ---------- Inline validation ---------- */
    const rules = {
        company_code: function (value) {
            if (!value) return 'Please enter your company code.';
            if (!/^[A-Za-z0-9_-]+$/.test(value)) return 'Use letters, numbers, dash or underscore only.';
            return '';
        },
        email: function (value) {
            if (!value) return 'Please enter your email address.';
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) return 'Enter a valid email address.';
            return '';
        },
        password: function (value) {
            return value ? '' : 'Please enter your password.';
        }
    };

    const fields = { company_code: company, email: email, password: password };

    function showError(name, message) {
        const input = fields[name];
        const box   = form.querySelector('[data-error-for="' + name + '"]');
        const wrap  = input.closest('.lg-field');
        const server = wrap.querySelector('.lg-error.server');

        if (message && server) server.style.display = 'none';

        input.classList.toggle('is-invalid', !!message);

        box.textContent = message;
        box.classList.toggle('show', !!message);
    }

    function validate(name) {
        const value = fields[name].value.trim();
        const message = rules[name](name === 'password' ? fields[name].value : value);

        showError(name, message);

        return !message;
    }

    Object.keys(fields).forEach(function (name) {
        fields[name].addEventListener('blur', function () { validate(name); });

        fields[name].addEventListener('input', function () {
            if (fields[name].classList.contains('is-invalid')) validate(name);
        });
    });

    /* ---------- Submit: validate, then show loading state ---------- */
    form.addEventListener('submit', function (event) {

        let firstInvalid = null;

        Object.keys(fields).forEach(function (name) {
            if (!validate(name) && !firstInvalid) firstInvalid = fields[name];
        });

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
            return;
        }

        try { localStorage.setItem(STORAGE_KEY, company.value.trim()); } catch (error) {}

        button.disabled = true;
        button.classList.add('is-loading');
        buttonText.textContent = 'Signing in...';
    });

    /* Restore the button if the page comes back from the browser cache */
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            button.disabled = false;
            button.classList.remove('is-loading');
            buttonText.textContent = 'Login to Dashboard';
        }
    });
});
</script>

</body>
</html>