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
    @endphp

    <title>{{ $platformName }} | Verify Security Code</title>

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

        /* ---------- Card ---------- */
        .tf-card {
            width:100%;
            max-width:460px;
            padding:40px 38px 32px;
            border-radius:32px;
            background:#fff;
            box-shadow:0 1px 0 rgba(18,41,74,.06), 0 40px 70px -40px rgba(18,41,74,.65);
        }

        .tf-brand { display:flex; flex-direction:column; align-items:center; text-align:center; }

        .tf-logo {
            width:62px; height:62px; border-radius:20px; object-fit:cover;
            display:grid; place-items:center;
            background:linear-gradient(145deg,var(--blue),var(--royal));
            color:#fff; font-size:25px;
            box-shadow:0 14px 24px -14px rgba(36,80,127,.9);
        }

        .tf-brand-name { margin-top:14px; font-family:var(--f-head); font-size:1.25rem; font-weight:800; letter-spacing:-.01em; color:var(--navy); }
        .tf-brand small { display:block; margin-top:4px; font-size:10.5px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; color:var(--blue); }

        .tf-divider { height:1px; margin:24px 0; background:var(--line); }

        .tf-title { text-align:center; font-family:var(--f-head); font-size:1.5rem; font-weight:700; letter-spacing:-.02em; color:var(--navy); }
        .tf-sub { margin:8px 0 20px; text-align:center; font-size:13.5px; line-height:1.6; color:var(--muted); }

        /* alert */
        .tf-alert {
            display:flex; align-items:flex-start; gap:11px; margin-bottom:16px; padding:12px 14px;
            border-radius:16px; background:var(--bad-soft); color:var(--bad); font-size:13px; line-height:1.5;
        }
        .tf-alert i { margin-top:2px; }

        /* mode tabs */
        .tf-tabs { display:flex; gap:4px; margin-bottom:18px; padding:5px; border-radius:999px; background:var(--mist); border:1px solid var(--line); }

        .tf-tab {
            flex:1; display:flex; align-items:center; justify-content:center; gap:8px; padding:9px 12px;
            border:0; border-radius:999px; background:transparent; color:var(--royal);
            font:700 12.5px var(--f-body); cursor:pointer; transition:background .2s ease, color .2s ease;
        }
        .tf-tab:hover { background:#fff; }
        .tf-tab.active { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 10px 18px -12px rgba(36,80,127,.9); }
        .tf-tab:focus-visible { outline:2px solid var(--royal); outline-offset:2px; }

        /* input */
        .tf-label { display:block; margin-bottom:7px; font-size:12.5px; font-weight:700; color:var(--navy-2); }

        .tf-input {
            width:100%; min-height:58px; padding:12px 16px;
            border:1.5px solid transparent; border-radius:18px; background:var(--mist); color:var(--navy);
            text-align:center; font-family:var(--f-head); font-size:25px; font-weight:700; letter-spacing:.45em; padding-left:calc(16px + .45em);
            outline:none; transition:border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }
        .tf-input::placeholder { color:#B4C4D6; font-weight:500; }
        .tf-input:focus { background:#fff; border-color:var(--blue); box-shadow:0 0 0 4px rgba(63,115,173,.14); }
        .tf-input.is-invalid { border-color:var(--bad); background:#fff; }
        .tf-input.is-invalid:focus { box-shadow:0 0 0 4px rgba(192,82,79,.14); }

        /* recovery mode: smaller, tighter type for longer codes */
        .tf-input.is-recovery { font-size:17px; letter-spacing:.12em; padding-left:16px; }

        .tf-hint { margin-top:8px; text-align:center; font-size:12px; color:var(--muted); }
        .tf-error { display:none; margin-top:7px; text-align:center; font-size:12px; font-weight:500; color:var(--bad); }
        .tf-error.show { display:block; }

        /* 30s timer */
        .tf-timer { margin-top:14px; }
        .tf-timer-top { display:flex; align-items:center; justify-content:space-between; font-size:11.5px; color:var(--muted); }
        .tf-timer-top b { color:var(--royal); }
        .tf-timer-bar { height:5px; margin-top:6px; border-radius:999px; background:var(--sky-lt); overflow:hidden; }
        .tf-timer-bar span { display:block; width:100%; height:100%; border-radius:999px; background:linear-gradient(90deg,var(--royal),var(--sky)); transition:width .25s linear; }
        .tf-timer.is-low .tf-timer-bar span { background:linear-gradient(90deg,var(--bad),#E39B99); }
        .tf-timer.is-low .tf-timer-top b { color:var(--bad); }
        .tf-timer[hidden] { display:none; }

        /* button */
        .tf-btn {
            width:100%; min-height:52px; margin-top:20px;
            display:flex; align-items:center; justify-content:center; gap:10px;
            border:0; border-radius:999px; cursor:pointer;
            background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; font:700 14.5px var(--f-body);
            box-shadow:0 16px 26px -16px rgba(36,80,127,.95);
            transition:transform .2s ease, box-shadow .2s ease, opacity .2s ease;
        }
        .tf-btn:hover { transform:translateY(-2px); box-shadow:0 20px 30px -16px rgba(36,80,127,1); }
        .tf-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
        .tf-btn:disabled { opacity:.75; cursor:progress; transform:none; }

        .tf-spinner { display:none; width:17px; height:17px; border-radius:50%; border:2.5px solid rgba(255,255,255,.4); border-top-color:#fff; animation:tf-spin .7s linear infinite; }
        .tf-btn.is-loading .tf-spinner { display:inline-block; }
        .tf-btn.is-loading .tf-btn-icon { display:none; }
        @keyframes tf-spin { to { transform:rotate(360deg); } }

        /* fallback link */
        .tf-help { margin-top:20px; padding:14px 16px; border-radius:18px; background:var(--mist); text-align:center; font-size:12.5px; line-height:1.55; color:var(--muted); }
        .tf-help a { display:inline-flex; align-items:center; gap:7px; margin-top:4px; font-weight:700; color:var(--royal); }
        .tf-help a:hover { color:var(--blue); }

        .tf-foot { margin-top:20px; text-align:center; font-size:12px; color:var(--muted); }
        .tf-foot i { margin-right:6px; color:var(--ok); }

        @media (max-width:480px) {
            body { padding:14px; }
            .tf-card { padding:32px 22px 26px; border-radius:26px; }
            .tf-input { font-size:22px; }
        }

        @media (prefers-reduced-motion:reduce) {
            .tf-btn, .tf-input, .tf-tab, .tf-timer-bar span { transition:none; }
            .tf-btn:hover { transform:none; }
            .tf-spinner { animation-duration:1.6s; }
        }
    </style>
</head>

<body>

<div class="tf-card">

    {{-- ===================== BRAND ===================== --}}
    <div class="tf-brand">
        @if($platformLogoUrl)
            <img src="{{ $platformLogoUrl }}" alt="{{ $platformName }} logo" class="tf-logo">
        @else
            <div class="tf-logo"><i class="fas fa-shield-alt"></i></div>
        @endif

        <div class="tf-brand-name">{{ $platformName }}</div>
        <small>Two-Factor Authentication</small>
    </div>

    <div class="tf-divider"></div>

    {{-- ===================== VERIFY ===================== --}}
    <h1 class="tf-title">Verify Your Identity</h1>

    <p class="tf-sub" id="tfSub">
        Open your authenticator app and enter the six-digit security code.
    </p>

    @if($errors->any())
        <div class="tf-alert" role="alert">
            <i class="fas fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('two-factor.verify') }}" id="verifyForm" novalidate>
        @csrf

        {{-- Code type switch (both send the same "code" field) --}}
        <div class="tf-tabs" role="tablist" aria-label="Code type">
            <button type="button" class="tf-tab active" role="tab" aria-selected="true" data-mode="app">
                <i class="fas fa-mobile-screen-button"></i> Authenticator
            </button>

            <button type="button" class="tf-tab" role="tab" aria-selected="false" data-mode="recovery">
                <i class="fas fa-key"></i> Recovery code
            </button>
        </div>

        <label class="tf-label" for="code" id="codeLabel" style="text-align:center">Authenticator code</label>

        <input
            type="text"
            id="code"
            name="code"
            class="tf-input @error('code') is-invalid @enderror"
            placeholder="000000"
            maxlength="20"
            autocomplete="one-time-code"
            inputmode="numeric"
            spellcheck="false"
            autofocus
            required
        >

        <div class="tf-error" id="codeError" role="alert"></div>

        <div class="tf-hint" id="codeHint">Enter the 6 digits shown in your app.</div>

        <div class="tf-timer" id="tfTimer">
            <div class="tf-timer-top"><span>Code refreshes in</span><b id="tfTimerText">30s</b></div>
            <div class="tf-timer-bar"><span id="tfTimerBar"></span></div>
        </div>

        <button type="submit" class="tf-btn" id="verifyButton">
            <i class="fas fa-lock tf-btn-icon"></i>
            <span class="tf-spinner" aria-hidden="true"></span>
            <span id="verifyButtonText">Verify &amp; Continue</span>
        </button>

        <div class="tf-help">
            Can't access your authenticator?<br>
            <a href="{{ route('two-factor.reenroll') }}">
                <i class="fas fa-qrcode"></i> Scan a fresh QR code
            </a>
        </div>
    </form>

    <p class="tf-foot">
        <i class="fas fa-shield-halved"></i> Your account is protected by two-factor authentication.
    </p>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form       = document.getElementById('verifyForm');
    const input      = document.getElementById('code');
    const tabs       = Array.from(document.querySelectorAll('.tf-tab'));
    const label      = document.getElementById('codeLabel');
    const hint       = document.getElementById('codeHint');
    const sub        = document.getElementById('tfSub');
    const errorBox   = document.getElementById('codeError');
    const timer      = document.getElementById('tfTimer');
    const timerText  = document.getElementById('tfTimerText');
    const timerBar   = document.getElementById('tfTimerBar');
    const button     = document.getElementById('verifyButton');
    const buttonText = document.getElementById('verifyButtonText');

    let mode = 'app';

    /* ---------- Authenticator / recovery mode ---------- */
    function setMode(next, focus) {
        mode = next;

        const recovery = mode === 'recovery';

        tabs.forEach(function (tab) {
            const active = tab.dataset.mode === mode;

            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        input.value = '';
        input.classList.remove('is-invalid');
        input.classList.toggle('is-recovery', recovery);
        input.maxLength = recovery ? 20 : 6;
        input.placeholder = recovery ? 'Enter recovery code' : '000000';
        input.inputMode = recovery ? 'text' : 'numeric';
        input.autocomplete = recovery ? 'off' : 'one-time-code';

        label.textContent = recovery ? 'Recovery code' : 'Authenticator code';

        hint.textContent = recovery
            ? 'Use one of your unused recovery codes. Each code works only once.'
            : 'Enter the 6 digits shown in your app.';

        sub.textContent = recovery
            ? 'Enter one of the recovery codes you saved when you turned on two-factor authentication.'
            : 'Open your authenticator app and enter the six-digit security code.';

        timer.hidden = recovery;

        hideError();

        if (focus) input.focus();
    }

    tabs.forEach(function (tab, index) {

        tab.addEventListener('click', function () {
            setMode(tab.dataset.mode, true);
        });

        tab.addEventListener('keydown', function (event) {
            if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;

            event.preventDefault();

            const next = tabs[(index + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];

            next.focus();
            setMode(next.dataset.mode, false);
        });
    });

    /* ---------- Input cleaning ---------- */
    input.addEventListener('input', function () {
        if (mode === 'app') {
            input.value = input.value.replace(/\D/g, '').slice(0, 6);
        } else {
            input.value = input.value.replace(/\s+/g, '').slice(0, 20);
        }

        if (input.classList.contains('is-invalid')) hideError();
    });

    /* ---------- Inline validation ---------- */
    function showError(message) {
        input.classList.add('is-invalid');
        errorBox.textContent = message;
        errorBox.classList.add('show');
    }

    function hideError() {
        input.classList.remove('is-invalid');
        errorBox.textContent = '';
        errorBox.classList.remove('show');
    }

    form.addEventListener('submit', function (event) {

        const value = input.value.trim();

        if (mode === 'app' && !/^\d{6}$/.test(value)) {
            event.preventDefault();
            showError(value ? 'The authenticator code must be exactly 6 digits.' : 'Please enter your 6-digit code.');
            input.focus();
            return;
        }

        if (mode === 'recovery' && value.length < 6) {
            event.preventDefault();
            showError(value ? 'That recovery code looks too short.' : 'Please enter a recovery code.');
            input.focus();
            return;
        }

        /* Submit first, then lock the button to stop double clicks */
        setTimeout(function () {
            button.disabled = true;
            button.classList.add('is-loading');
            buttonText.textContent = 'Verifying...';
        }, 0);
    });

    /* ---------- 30-second refresh countdown ---------- */
    function tick() {
        const secondsLeft = 30 - (Math.floor(Date.now() / 1000) % 30);

        timerText.textContent = secondsLeft + 's';
        timerBar.style.width  = (secondsLeft / 30 * 100) + '%';

        timer.classList.toggle('is-low', secondsLeft <= 5);
    }

    tick();
    setInterval(tick, 1000);

    /* Restore the button if the page comes back from the browser cache */
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            button.disabled = false;
            button.classList.remove('is-loading');
            buttonText.textContent = 'Verify & Continue';
        }
    });
});
</script>

</body>
</html>