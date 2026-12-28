@extends('layouts.admin')

@section('page-title', 'Security Settings')

@section('content')

@php
    $user = auth()->user();

    $isReenrollment = $isReenrollment ?? false;
    $reenrollmentPasswordForm = $reenrollmentPasswordForm ?? false;

    $twoFactorEnabled = !is_null($user->two_factor_confirmed_at);

    $state = $twoFactorEnabled
        ? 'enabled'
        : (!empty($qrCodeUrl) ? 'setup' : 'disabled');

    /* When 2FA was activated */
    $confirmedText = $twoFactorEnabled
        ? \Illuminate\Support\Carbon::parse($user->two_factor_confirmed_at)->format('d M Y, h:i A')
        : '—';

    /* Which step of "How it works" the user is on (0 = not started, 5 = all done) */
    $currentStep = 0;

    if ($reenrollmentPasswordForm) {
        $currentStep = 1;
    } elseif ($isReenrollment && !empty($qrCodeUrl)) {
        $currentStep = 3;
    } elseif ($twoFactorEnabled) {
        $currentStep = 5;
    } elseif (!empty($qrCodeUrl)) {
        $currentStep = 3;
    }

    $steps = [
        ['Install an app',          'Google or Microsoft Authenticator work well.'],
        ['Scan the QR code',        'This links the app to your account.'],
        ['Enter the 6-digit code',  'Codes refresh every 30 seconds.'],
        ['Sign in securely',        'You will be asked for a code each time you log in.'],
    ];
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    .zap-ui {
        --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
        --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
        --line:rgba(141,178,218,.35);
        --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
        --warn:#9A6A12; --warn-soft:#FFF1D6;
        --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
        color:var(--navy-2); font-family:var(--f-body);
    }
    .zap-ui *, .zap-ui *::before, .zap-ui *::after { box-sizing:border-box; }
    .zap-ui a { text-decoration:none; }

    /* ---------- Plain header ---------- */
    .zap-ui .zs-head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; margin-bottom:1.3rem; }
    .zap-ui .zs-head-main { display:flex; align-items:center; gap:14px; }
    .zap-ui .zs-head-ico {
        width:52px; height:52px; flex:none; display:grid; place-items:center; border-radius:18px;
        background:#fff; color:var(--blue); font-size:1.3rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }
    .zap-ui .zs-crumb { margin:0 0 3px; font-size:11px; font-weight:700; letter-spacing:.18em; text-transform:uppercase; color:var(--royal); }
    .zap-ui .zs-title { margin:0 0 2px; font-family:var(--f-head); font-weight:700; letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.8rem); color:var(--navy); line-height:1.1; }
    .zap-ui .zs-sub { margin:0; font-size:13.5px; color:var(--muted); }

    /* ---------- Badges ---------- */
    .zap-ui .zs-badge { display:inline-flex; align-items:center; gap:7px; padding:6px 15px; border-radius:999px; font-size:12px; font-weight:700; white-space:nowrap; }
    .zap-ui .zs-badge::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
    .zap-ui .zs-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zs-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zs-badge.is-warn { background:var(--warn-soft); color:var(--warn); }

    /* ---------- Summary tiles ---------- */
    .zap-ui .zs-tiles { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; margin-bottom:1.3rem; }
    .zap-ui .zs-tile { display:flex; align-items:center; gap:14px; padding:16px 18px; border-radius:20px; background:#fff; border:1px solid var(--line); min-width:0; }
    .zap-ui .zs-tile-ico { width:46px; height:46px; flex:none; display:grid; place-items:center; border-radius:14px; background:var(--sky-lt); color:var(--royal); font-size:17px; }
    .zap-ui .zs-tile.is-ok .zs-tile-ico { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zs-tile.is-warn .zs-tile-ico { background:var(--warn-soft); color:var(--warn); }
    .zap-ui .zs-tile.is-bad .zs-tile-ico { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zs-tile small { display:block; font-size:10.5px; font-weight:700; letter-spacing:.07em; text-transform:uppercase; color:var(--muted); }
    .zap-ui .zs-tile strong { display:block; margin-top:3px; font-family:var(--f-head); font-size:1.02rem; font-weight:700; color:var(--navy); overflow-wrap:anywhere; }

    /* ---------- Alerts ---------- */
    .zap-ui .zs-alert { display:flex; align-items:flex-start; gap:11px; margin-bottom:1.1rem; padding:13px 16px; border-radius:16px; font-size:13.5px; font-weight:600; line-height:1.5; }
    .zap-ui .zs-alert i { margin-top:3px; }
    .zap-ui .zs-alert.is-ok { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zs-alert.is-bad { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zs-alert.is-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zs-alert ul { margin:6px 0 0; padding-left:1.2rem; font-weight:500; }
    .zap-ui .zs-alert-close { margin-left:auto; background:none; border:0; font-size:1.3rem; line-height:1; color:inherit; opacity:.7; cursor:pointer; }
    .zap-ui .zs-alert-close:hover { opacity:1; }

    /* ---------- Layout / cards ---------- */
    .zap-ui .zs-layout { display:grid; grid-template-columns:minmax(0,1.6fr) minmax(0,1fr); gap:1.3rem; align-items:start; }

    .zap-ui .zs-card {
        border-radius:26px; background:#fff; overflow:hidden;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }
    .zap-ui .zs-card-head { padding:18px 24px; border-bottom:1px solid var(--line); }
    .zap-ui .zs-card-title { margin:0; display:flex; align-items:center; gap:10px; font-family:var(--f-head); font-size:1.1rem; font-weight:700; color:var(--navy); }
    .zap-ui .zs-title-ico { width:34px; height:34px; flex:none; display:inline-grid; place-items:center; border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem; }
    .zap-ui .zs-title-sub { display:block; margin-top:2px; font-family:var(--f-body); font-size:12px; font-weight:500; color:var(--muted); }
    .zap-ui .zs-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
    .zap-ui .zs-card-body { padding:24px; }

    /* ---------- Status panel ---------- */
    .zap-ui .zs-status { display:flex; align-items:center; gap:14px; padding:16px 18px; margin-bottom:20px; border-radius:20px; }
    .zap-ui .zs-status .ico { width:48px; height:48px; flex:none; display:grid; place-items:center; border-radius:16px; color:#fff; font-size:1.15rem; }
    .zap-ui .zs-status strong { display:block; font-family:var(--f-head); font-size:1.02rem; color:var(--navy); }
    .zap-ui .zs-status span { font-size:12.5px; color:var(--muted); }
    .zap-ui .zs-status.is-on { background:var(--ok-soft); }
    .zap-ui .zs-status.is-on .ico { background:linear-gradient(145deg,#3FAE82,var(--ok)); }
    .zap-ui .zs-status.is-off { background:var(--warn-soft); }
    .zap-ui .zs-status.is-off .ico { background:linear-gradient(145deg,#E7B04B,#B98216); }
    .zap-ui .zs-status.is-setup { background:var(--sky-lt); }
    .zap-ui .zs-status.is-setup .ico { background:linear-gradient(145deg,var(--blue),var(--royal)); }

    .zap-ui .zs-section-title { margin:0 0 6px; font-family:var(--f-head); font-size:1rem; font-weight:700; color:var(--navy); }
    .zap-ui .zs-text { margin:0 0 16px; font-size:13.5px; color:var(--muted); }

    /* ---------- Forms ---------- */
    .zap-ui .zs-group { margin-bottom:18px; }
    .zap-ui .zs-label { display:block; margin-bottom:6px; font-size:12.5px; font-weight:700; color:var(--navy-2); }

    .zap-ui .zs-input {
        width:100%; padding:11px 15px; border:1.5px solid transparent; border-radius:14px;
        background:var(--mist); color:var(--navy-2); font:500 14px var(--f-body); outline:none;
        transition:border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }
    .zap-ui .zs-input::placeholder { color:#8FA3BA; font-weight:400; }
    .zap-ui .zs-input:focus { border-color:var(--blue); background:#fff; box-shadow:0 0 0 4px rgba(63,115,173,.14); }

    .zap-ui .zs-pass { position:relative; }
    .zap-ui .zs-pass .zs-input { padding-right:48px; }
    .zap-ui .zs-eye {
        position:absolute; right:7px; top:50%; transform:translateY(-50%); width:34px; height:34px;
        display:grid; place-items:center; border:0; border-radius:10px; background:transparent; color:var(--muted); cursor:pointer;
    }
    .zap-ui .zs-eye:hover { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .zs-eye:focus-visible { outline:2px solid var(--royal); outline-offset:1px; }

    .zap-ui .zs-code-wrap { max-width:300px; }
    .zap-ui .zs-code { text-align:center; font-family:var(--f-head); font-size:24px; font-weight:700; letter-spacing:.5em; padding:12px 14px 12px calc(14px + .5em); }

    /* 30-second refresh bar under code boxes */
    .zap-ui .zs-timer { margin-top:9px; }
    .zap-ui .zs-timer-top { display:flex; align-items:center; justify-content:space-between; font-size:11.5px; color:var(--muted); }
    .zap-ui .zs-timer-top b { color:var(--royal); }
    .zap-ui .zs-timer-bar { height:5px; margin-top:5px; border-radius:999px; background:var(--sky-lt); overflow:hidden; }
    .zap-ui .zs-timer-bar span { display:block; height:100%; width:100%; border-radius:999px; background:linear-gradient(90deg,var(--royal),var(--sky)); transition:width .25s linear; }
    .zap-ui .zs-timer.is-low .zs-timer-bar span { background:linear-gradient(90deg,var(--bad),#E39B99); }
    .zap-ui .zs-timer.is-low .zs-timer-top b { color:var(--bad); }

    /* ---------- Buttons ---------- */
    .zap-ui .zs-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:11px 24px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease, opacity .2s ease;
    }
    .zap-ui .zs-btn:hover { transform:translateY(-2px); }
    .zap-ui .zs-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }
    .zap-ui .zs-btn:disabled { opacity:.7; cursor:progress; transform:none; }
    .zap-ui .zs-btn.is-primary { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9); }
    .zap-ui .zs-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }
    .zap-ui .zs-btn.is-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zs-btn.is-danger:hover { background:var(--bad); color:#fff; }
    .zap-ui .zs-spin { display:none; width:15px; height:15px; border-radius:50%; border:2.5px solid rgba(255,255,255,.4); border-top-color:#fff; animation:zs-spin .7s linear infinite; }
    .zap-ui .zs-btn.is-danger .zs-spin { border-color:rgba(192,82,79,.3); border-top-color:var(--bad); }
    .zap-ui .zs-btn.is-loading .zs-spin { display:inline-block; }
    .zap-ui .zs-btn.is-loading i { display:none; }
    @keyframes zs-spin { to { transform:rotate(360deg); } }

    /* ---------- QR ---------- */
    .zap-ui .zs-qr { margin:6px 0 22px; text-align:center; }
    .zap-ui .zs-qr-box { display:inline-block; padding:16px; border-radius:22px; background:#fff; border:1px solid var(--line); box-shadow:0 14px 34px -24px rgba(18,41,74,.55); }
    .zap-ui .zs-qr-box img { display:block; width:220px; max-width:100%; height:auto; aspect-ratio:1; }

    /* ---------- Steps ---------- */
    .zap-ui .zs-steps { list-style:none; margin:0; padding:0; }
    .zap-ui .zs-steps li { position:relative; display:flex; gap:14px; padding-bottom:20px; }
    .zap-ui .zs-steps li:last-child { padding-bottom:0; }
    .zap-ui .zs-steps li:not(:last-child)::before { content:""; position:absolute; left:14px; top:30px; bottom:2px; width:2px; background:var(--sky-lt); }
    .zap-ui .zs-steps li.is-done:not(:last-child)::before { background:var(--ok); }
    .zap-ui .zs-step-no { width:30px; height:30px; flex:none; display:grid; place-items:center; border-radius:50%; background:var(--sky-lt); color:var(--blue); font-size:12px; font-weight:700; position:relative; z-index:1; }
    .zap-ui .zs-steps li.is-done .zs-step-no { background:var(--ok); color:#fff; }
    .zap-ui .zs-steps li.is-current .zs-step-no { background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff; box-shadow:0 0 0 4px rgba(63,115,173,.18); }
    .zap-ui .zs-steps strong { display:block; font-size:13.5px; color:var(--navy); }
    .zap-ui .zs-steps small { display:block; margin-top:2px; font-size:12px; color:var(--muted); }
    .zap-ui .zs-steps li.is-current strong { color:var(--royal); }

    .zap-ui .zs-tip { margin-top:20px; padding:13px 15px; border-radius:16px; background:var(--mist); font-size:12.5px; line-height:1.55; color:var(--muted); }
    .zap-ui .zs-tip i { margin-right:6px; color:var(--blue); }

    @media (max-width:991.98px) {
        .zap-ui .zs-layout { grid-template-columns:1fr; }
    }
    @media (max-width:767.98px) {
        .zap-ui .zs-tiles { grid-template-columns:1fr; }
    }
    @media (max-width:575.98px) {
        .zap-ui .zs-card-body { padding:18px; }
        .zap-ui .zs-card-head { padding:16px 18px; }
    }
    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zs-btn, .zap-ui .zs-input, .zap-ui .zs-timer-bar span { transition:none; }
        .zap-ui .zs-btn:hover { transform:none; }
        .zap-ui .zs-spin { animation-duration:1.6s; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- ===================== HEADER ===================== --}}
    <header class="zs-head">

        <div class="zs-head-main">
            <div class="zs-head-ico"><i class="fas fa-shield-alt"></i></div>

            <div>
                <p class="zs-crumb">Settings / Security</p>
                <h3 class="zs-title">Account Security</h3>
                <p class="zs-sub">Manage two-factor authentication for your account.</p>
            </div>
        </div>

        @if($twoFactorEnabled)
            <span class="zs-badge is-active"><i class="fas fa-check-circle"></i> 2FA Enabled</span>
        @elseif($state === 'setup')
            <span class="zs-badge is-warn"><i class="fas fa-hourglass-half"></i> Setup in progress</span>
        @else
            <span class="zs-badge is-inactive"><i class="fas fa-times-circle"></i> 2FA Disabled</span>
        @endif

    </header>

    {{-- ===================== SUMMARY TILES ===================== --}}
    <section class="zs-tiles">

        <div class="zs-tile {{ $twoFactorEnabled ? 'is-ok' : ($state === 'setup' ? 'is-warn' : 'is-bad') }}">
            <span class="zs-tile-ico">
                <i class="fas {{ $twoFactorEnabled ? 'fa-lock' : ($state === 'setup' ? 'fa-qrcode' : 'fa-lock-open') }}"></i>
            </span>
            <div>
                <small>Protection status</small>
                <strong>{{ $twoFactorEnabled ? 'Protected' : ($state === 'setup' ? 'Setup in progress' : 'Not protected') }}</strong>
            </div>
        </div>

        <div class="zs-tile">
            <span class="zs-tile-ico"><i class="fas fa-right-to-bracket"></i></span>
            <div>
                <small>Sign-in method</small>
                <strong>{{ $twoFactorEnabled ? 'Password + authenticator code' : 'Password only' }}</strong>
            </div>
        </div>

        <div class="zs-tile">
            <span class="zs-tile-ico"><i class="fas fa-calendar-check"></i></span>
            <div>
                <small>2FA activated on</small>
                <strong>{{ $confirmedText }}</strong>
            </div>
        </div>

    </section>

    {{-- ===================== MESSAGES ===================== --}}
    @if(session('success'))
        <div class="zs-alert is-ok" role="status">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="zs-alert-close" aria-label="Close">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="zs-alert is-bad" role="alert">
            <i class="fas fa-exclamation-circle"></i>

            <div>
                <strong>Please check the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="zs-layout">

        {{-- ===================== MAIN CARD ===================== --}}
        <div class="zs-card">

            <div class="zs-card-head">
                <div class="zs-toolbar">

                    <h5 class="zs-card-title">
                        <span class="zs-title-ico"><i class="fas fa-mobile-screen-button"></i></span>

                        <span>
                            Two-Factor Authentication (2FA)
                            <span class="zs-title-sub">Add an extra verification step when signing in.</span>
                        </span>
                    </h5>

                    @if($twoFactorEnabled)
                        <span class="zs-badge is-active">Enabled</span>
                    @elseif($state === 'setup')
                        <span class="zs-badge is-warn">Setup in progress</span>
                    @else
                        <span class="zs-badge is-inactive">Disabled</span>
                    @endif

                </div>
            </div>

            <div class="zs-card-body">

                {{-- RE-ENROLLMENT: PASSWORD FORM --}}
                @if($reenrollmentPasswordForm)

                    <div class="zs-status is-setup">
                        <div class="ico"><i class="fas fa-shield-alt"></i></div>

                        <div>
                            <strong>Re-enroll Authenticator</strong>
                            <span>Enter your account password to generate a fresh QR code.</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('two-factor.reenroll.start') }}" data-loading-form>
                        @csrf

                        <div class="zs-group">
                            <label class="zs-label" for="reenrollment_password">Current Password</label>

                            <div class="zs-pass">
                                <input type="password"
                                       id="reenrollment_password"
                                       name="password"
                                       class="zs-input"
                                       autocomplete="current-password"
                                       required>

                                <button type="button" class="zs-eye" data-target="reenrollment_password" aria-label="Show or hide password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="zs-btn is-primary">
                            <i class="fas fa-qrcode"></i><span class="zs-spin"></span>
                            Generate Fresh QR Code
                        </button>
                    </form>

                {{-- RE-ENROLLMENT: NEW QR CODE --}}
                @elseif($isReenrollment && !empty($qrCodeUrl))

                    <div class="zs-status is-setup">
                        <div class="ico"><i class="fas fa-qrcode"></i></div>

                        <div>
                            <strong>Scan Your New QR Code</strong>
                            <span>Scan it in your authenticator app, then verify the six-digit code.</span>
                        </div>
                    </div>

                    <div class="zs-qr">
                        <div class="zs-qr-box">
                            <img src="{{ $qrCodeUrl }}" alt="New authenticator QR Code">
                        </div>
                    </div>

                    <form method="POST" action="{{ route('two-factor.reenroll.confirm') }}" data-loading-form>
                        @csrf

                        <div class="zs-group zs-code-wrap">
                            <label class="zs-label" for="reenrollment_code">Authenticator Code</label>

                            <input type="text"
                                   id="reenrollment_code"
                                   name="code"
                                   class="zs-input zs-code"
                                   inputmode="numeric"
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   placeholder="000000"
                                   autocomplete="one-time-code"
                                   required>

                            <div class="zs-timer" data-timer>
                                <div class="zs-timer-top"><span>Code refreshes in</span><b data-timer-text>30s</b></div>
                                <div class="zs-timer-bar"><span data-timer-bar></span></div>
                            </div>
                        </div>

                        <button type="submit" class="zs-btn is-primary">
                            <i class="fas fa-check"></i><span class="zs-spin"></span>
                            Verify and Activate New Authenticator
                        </button>
                    </form>

                {{-- EXISTING ENABLED 2FA --}}
                @elseif($twoFactorEnabled)

                    <div class="zs-status is-on">
                        <div class="ico"><i class="fas fa-lock"></i></div>

                        <div>
                            <strong>Your account is protected</strong>
                            <span>You will need an authenticator code when signing in.</span>
                        </div>
                    </div>

                    <h6 class="zs-section-title">Disable 2FA</h6>

                    <p class="zs-text">
                        To disable this feature, confirm your account password and enter the current code from your authenticator app.
                    </p>

                    <form method="POST" action="{{ route('settings.security.disable') }}" data-loading-form>
                        @csrf

                        <div class="zs-group">
                            <label class="zs-label" for="password">Current Password</label>

                            <div class="zs-pass">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="zs-input"
                                       autocomplete="current-password"
                                       required>

                                <button type="button" class="zs-eye" data-target="password" aria-label="Show or hide password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="zs-group zs-code-wrap">
                            <label class="zs-label" for="code">Authenticator Code</label>

                            <input type="text"
                                   id="code"
                                   name="code"
                                   class="zs-input zs-code"
                                   inputmode="numeric"
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   placeholder="000000"
                                   autocomplete="one-time-code"
                                   required>

                            <div class="zs-timer" data-timer>
                                <div class="zs-timer-top"><span>Code refreshes in</span><b data-timer-text>30s</b></div>
                                <div class="zs-timer-bar"><span data-timer-bar></span></div>
                            </div>
                        </div>

                        <button type="submit" class="zs-btn is-danger">
                            <i class="fas fa-unlock"></i><span class="zs-spin"></span>
                            Disable Two-Factor Authentication
                        </button>
                    </form>

                {{-- EXISTING INITIAL SETUP QR --}}
                @elseif(!empty($qrCodeUrl))

                    <div class="zs-status is-setup">
                        <div class="ico"><i class="fas fa-qrcode"></i></div>

                        <div>
                            <strong>Finish setting up 2FA</strong>
                            <span>Scan the QR code, then enter the 6-digit code to activate.</span>
                        </div>
                    </div>

                    <div class="zs-alert is-info">
                        <i class="fas fa-info-circle"></i>
                        <span>
                            Scan this QR code using Google Authenticator, Microsoft Authenticator, or another compatible app.
                        </span>
                    </div>

                    <div class="zs-qr">
                        <div class="zs-qr-box">
                            <img src="{{ $qrCodeUrl }}" alt="Authenticator QR Code">
                        </div>
                    </div>

                    <form method="POST" action="{{ route('two-factor.confirm') }}" data-loading-form>
                        @csrf

                        <div class="zs-group zs-code-wrap">
                            <label class="zs-label" for="code">Enter the 6-digit authenticator code</label>

                            <input type="text"
                                   id="code"
                                   name="code"
                                   class="zs-input zs-code"
                                   inputmode="numeric"
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   placeholder="000000"
                                   autocomplete="one-time-code"
                                   required>

                            <div class="zs-timer" data-timer>
                                <div class="zs-timer-top"><span>Code refreshes in</span><b data-timer-text>30s</b></div>
                                <div class="zs-timer-bar"><span data-timer-bar></span></div>
                            </div>
                        </div>

                        <button type="submit" class="zs-btn is-primary">
                            <i class="fas fa-check"></i><span class="zs-spin"></span>
                            Verify and Activate 2FA
                        </button>
                    </form>

                {{-- 2FA DISABLED --}}
                @else

                    <div class="zs-status is-off">
                        <div class="ico"><i class="fas fa-exclamation"></i></div>

                        <div>
                            <strong>Two-factor authentication is off</strong>
                            <span>Your account uses normal password login.</span>
                        </div>
                    </div>

                    <p class="zs-text">
                        Enable 2FA to require an additional authenticator code whenever you sign in.
                    </p>

                    <form method="POST" action="{{ route('settings.security.enable') }}" data-loading-form>
                        @csrf

                        <button type="submit" class="zs-btn is-primary">
                            <i class="fas fa-shield-alt"></i><span class="zs-spin"></span>
                            Enable Two-Factor Authentication
                        </button>
                    </form>

                @endif

            </div>
        </div>

        {{-- ===================== SIDE CARD ===================== --}}
        <div class="zs-card">

            <div class="zs-card-head">
                <h5 class="zs-card-title">
                    <span class="zs-title-ico"><i class="fas fa-circle-info"></i></span>
                    How it works
                </h5>
            </div>

            <div class="zs-card-body">

                <ol class="zs-steps">
                    @foreach($steps as $index => $step)
                        @php
                            $number = $index + 1;

                            /* Steps 1-2 are done once the QR stage is reached; 3 is current while entering the code */
                            $stepClass = $currentStep >= 5
                                ? 'is-done'
                                : ($number < $currentStep ? 'is-done' : ($number === $currentStep ? 'is-current' : ''));
                        @endphp

                        <li class="{{ $stepClass }}">
                            <b class="zs-step-no">
                                @if($stepClass === 'is-done')
                                    <i class="fas fa-check"></i>
                                @else
                                    {{ $number }}
                                @endif
                            </b>

                            <div>
                                <strong>{{ $step[0] }}</strong>
                                <small>{{ $step[1] }}</small>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <div class="zs-tip">
                    <i class="fas fa-lightbulb"></i>
                    Keep your phone's date and time on automatic. A wrong clock makes the 6-digit code fail.
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Dismiss alerts ---------- */
    document.querySelectorAll('.zs-alert-close').forEach(function (button) {
        button.addEventListener('click', function () {
            const alert = button.closest('.zs-alert');

            if (alert) alert.remove();
        });
    });

    /* ---------- Show / hide password ---------- */
    document.querySelectorAll('.zs-eye').forEach(function (button) {

        button.addEventListener('click', function () {

            const input = document.getElementById(button.dataset.target);
            const icon  = button.querySelector('i');

            if (!input) return;

            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });

    /* ---------- Digits only, max 6 ---------- */
    document.querySelectorAll('.zs-code').forEach(function (input) {
        input.addEventListener('input', function () {
            input.value = input.value.replace(/\D/g, '').slice(0, 6);
        });
    });

    /* ---------- 30-second code refresh countdown ---------- */
    const timers = document.querySelectorAll('[data-timer]');

    function tick() {
        const secondsLeft = 30 - (Math.floor(Date.now() / 1000) % 30);

        timers.forEach(function (timer) {
            const text = timer.querySelector('[data-timer-text]');
            const bar  = timer.querySelector('[data-timer-bar]');

            text.textContent = secondsLeft + 's';
            bar.style.width  = (secondsLeft / 30 * 100) + '%';

            timer.classList.toggle('is-low', secondsLeft <= 5);
        });
    }

    if (timers.length) {
        tick();
        setInterval(tick, 1000);
    }

    /* ---------- Loading state on submit ---------- */
    document.querySelectorAll('form[data-loading-form]').forEach(function (form) {

        form.addEventListener('submit', function () {
            const button = form.querySelector('button[type="submit"]');

            if (!button) return;

            /* Let the browser submit first, then lock the button to stop double clicks */
            setTimeout(function () {
                button.disabled = true;
                button.classList.add('is-loading');
            }, 0);
        });
    });

    /* Restore buttons if the page comes back from the browser cache */
    window.addEventListener('pageshow', function (event) {
        if (!event.persisted) return;

        document.querySelectorAll('form[data-loading-form] button[type="submit"]').forEach(function (button) {
            button.disabled = false;
            button.classList.remove('is-loading');
        });
    });
});
</script>

@endsection