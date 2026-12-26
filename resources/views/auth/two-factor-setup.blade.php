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

    .zap-ui a { text-decoration:none; }

    .zap-ui .zap-hero {
        position:relative; overflow:hidden; display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:16px; padding:1.4rem 1.8rem; margin-bottom:1.3rem; border-radius:28px;
        background:linear-gradient(135deg,#DCE8F4 0%,#A9C5E6 100%);
    }

    .zap-ui .zap-hero::before {
        content:""; position:absolute; right:-70px; top:-120px; width:320px; height:320px; border-radius:50%;
        background:radial-gradient(circle at 30% 30%,rgba(255,255,255,.85),rgba(255,255,255,.2));
    }

    .zap-ui .zap-hero::after {
        content:""; position:absolute; left:42%; bottom:-130px; width:210px; height:210px; border-radius:50%;
        background:rgba(255,255,255,.3);
    }

    .zap-ui .zap-hero > * { position:relative; z-index:1; }

    .zap-ui .zap-hero-main { display:flex; align-items:center; gap:16px; }

    .zap-ui .zap-hero-ico {
        width:60px; height:60px; flex:none; display:grid; place-items:center; border-radius:20px;
        background:#fff; color:var(--blue); font-size:1.5rem; box-shadow:0 12px 22px -14px rgba(18,41,74,.6);
    }

    .zap-ui .zap-crumb {
        margin:0 0 4px; font-size:11px; font-weight:700; letter-spacing:.18em;
        text-transform:uppercase; color:var(--royal);
    }

    .zap-ui .zap-page-title {
        margin:0 0 3px; font-family:var(--f-head); font-weight:700;
        letter-spacing:-.02em; font-size:clamp(1.4rem,2.3vw,1.9rem);
        color:var(--navy); line-height:1.1;
    }

    .zap-ui .zap-page-sub { margin:0; font-size:13.5px; color:#34527A; }

    .zap-ui .zap-btn {
        display:inline-flex; align-items:center; justify-content:center; gap:8px;
        padding:10px 22px; border:0; border-radius:999px;
        font:700 13.5px var(--f-body); cursor:pointer; white-space:nowrap;
        transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .zap-ui .zap-btn:hover { transform:translateY(-2px); }

    .zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }

    .zap-ui .zap-btn.is-primary {
        background:linear-gradient(145deg,var(--blue),var(--royal));
        color:#fff; box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
    }

    .zap-ui .zap-btn.is-primary:hover { color:#fff; box-shadow:0 16px 26px -14px rgba(36,80,127,1); }

    .zap-ui .zap-btn.is-danger { background:var(--bad-soft); color:var(--bad); }

    .zap-ui .zap-btn.is-danger:hover { background:var(--bad); color:#fff; }

    .zap-ui .alert {
        border:0; border-radius:16px; font-weight:600;
        display:flex; align-items:flex-start; gap:10px;
    }

    .zap-ui .alert i { margin-top:3px; }

    .zap-ui .alert-success { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .alert-danger { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .alert-danger ul { font-weight:500; padding-left:1.2rem; margin:0; }
    .zap-ui .alert-info { background:var(--sky-lt); color:var(--royal); }
    .zap-ui .alert-warning { background:var(--warn-soft); color:var(--warn); }

    .zap-ui .alert .close {
        margin-left:auto; background:none; border:0; font-size:1.3rem;
        line-height:1; color:inherit; opacity:.7; cursor:pointer;
    }

    .zap-ui .card {
        border:0; border-radius:26px; background:#fff !important; overflow:hidden;
        margin-bottom:1.3rem;
        box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .card-header {
        padding:18px 24px; background:#fff !important;
        border-bottom:1px solid var(--line);
    }

    .zap-ui .card-title {
        margin:0; font-family:var(--f-head); font-size:1.12rem;
        font-weight:700; color:var(--navy);
        display:flex; align-items:center; gap:10px;
    }

    .zap-ui .zap-title-ico {
        width:34px; height:34px; display:inline-grid; place-items:center;
        border-radius:11px; background:var(--sky-lt); color:var(--blue); font-size:.9rem;
    }

    .zap-ui .zap-title-sub {
        display:block; margin-top:2px; font-family:var(--f-body);
        font-size:12px; font-weight:500; color:var(--muted);
    }

    .zap-ui .card-body { padding:24px; background:#fff !important; }

    .zap-ui .zap-toolbar {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px;
    }

    .zap-ui .zap-layout {
        display:grid; grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);
        gap:1.3rem; align-items:start;
    }

    .zap-ui .zap-badge {
        display:inline-flex; align-items:center; gap:6px; padding:5px 14px;
        border-radius:999px; font-size:12px; font-weight:700; white-space:nowrap;
    }

    .zap-ui .zap-badge.has-dot::before {
        content:""; width:6px; height:6px; border-radius:50%; background:currentColor;
    }

    .zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
    .zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
    .zap-ui .zap-badge.is-warn { background:var(--warn-soft); color:var(--warn); }

    .zap-ui .form-label {
        display:block; font-size:12.5px; font-weight:700;
        color:var(--navy-2); margin-bottom:6px;
    }

    .zap-ui .form-control {
        width:100%; padding:10px 14px; border:1px solid var(--line);
        border-radius:12px; background-color:var(--mist) !important;
        color:var(--navy-2) !important; font-size:14px;
    }

    .zap-ui .form-control::placeholder { color:#8FA3BA; }

    .zap-ui .form-control:focus {
        outline:none; border-color:var(--blue); background-color:#fff !important;
        box-shadow:0 0 0 .2rem rgba(63,115,173,.18);
    }

    .zap-ui .form-group { margin-bottom:18px; }

    .zap-ui .zap-pass { position:relative; }
    .zap-ui .zap-pass .form-control { padding-right:44px; }

    .zap-ui .zap-eye {
        position:absolute; right:6px; top:50%; transform:translateY(-50%);
        width:34px; height:34px; border:0; border-radius:10px;
        background:transparent; color:var(--muted); cursor:pointer;
        display:grid; place-items:center;
    }

    .zap-ui .zap-eye:hover { background:var(--sky-lt); color:var(--royal); }

    .zap-ui .zap-code-input {
        text-align:center; font-family:var(--f-head); font-size:24px;
        font-weight:700; letter-spacing:.5em; padding:12px 14px 12px calc(14px + .5em);
    }

    .zap-ui .zap-code-wrap { max-width:300px; }

    .zap-ui .zap-section-title {
        margin:0 0 6px; font-family:var(--f-head);
        font-size:1rem; font-weight:700; color:var(--navy);
    }

    .zap-ui .zap-text { margin:0 0 16px; font-size:13.5px; color:var(--muted); }

    .zap-ui .zap-status {
        display:flex; align-items:center; gap:14px; padding:16px 18px;
        border-radius:20px; margin-bottom:20px;
    }

    .zap-ui .zap-status .ico {
        width:48px; height:48px; flex:none; display:grid; place-items:center;
        border-radius:16px; color:#fff; font-size:1.15rem;
    }

    .zap-ui .zap-status strong {
        display:block; font-family:var(--f-head);
        font-size:1.02rem; color:var(--navy);
    }

    .zap-ui .zap-status span { font-size:12.5px; color:var(--muted); }

    .zap-ui .zap-status.is-on { background:var(--ok-soft); }

    .zap-ui .zap-status.is-on .ico {
        background:linear-gradient(145deg,#3FAE82,var(--ok));
    }

    .zap-ui .zap-status.is-off { background:var(--warn-soft); }

    .zap-ui .zap-status.is-off .ico {
        background:linear-gradient(145deg,#E7B04B,#B98216);
    }

    .zap-ui .zap-status.is-setup { background:var(--sky-lt); }

    .zap-ui .zap-status.is-setup .ico {
        background:linear-gradient(145deg,var(--blue),var(--royal));
    }

    .zap-ui .zap-qr { text-align:center; margin:6px 0 22px; }

    .zap-ui .qr-container {
        display:inline-block; padding:16px; background:#fff;
        border:1px solid var(--line); border-radius:22px;
        box-shadow:0 14px 34px -24px rgba(18,41,74,.55);
    }

    .zap-ui .qr-container img { display:block; width:220px; height:220px; }

    .zap-ui .zap-tips { list-style:none; margin:0; padding:0; }

    .zap-ui .zap-tips li {
        display:flex; gap:12px; padding:12px 0;
        border-bottom:1px solid var(--line); font-size:13.5px; color:var(--navy-2);
    }

    .zap-ui .zap-tips li:last-child { border-bottom:0; padding-bottom:0; }
    .zap-ui .zap-tips li:first-child { padding-top:0; }

    .zap-ui .zap-tips b {
        width:26px; height:26px; flex:none; display:grid; place-items:center;
        border-radius:50%; background:var(--sky-lt); color:var(--blue); font-size:12px;
    }

    .zap-ui .zap-tips strong { display:block; color:var(--navy); }
    .zap-ui .zap-tips small { color:var(--muted); font-size:12px; }

    @media (max-width:991.98px) {
        .zap-ui .zap-layout { grid-template-columns:1fr; }
    }

    @media (max-width:575.98px) {
        .zap-ui .zap-hero { padding:1.2rem; }
        .zap-ui .card-body { padding:18px; }
    }

    @media (prefers-reduced-motion:reduce) {
        .zap-ui .zap-btn { transition:none; }
        .zap-ui .zap-btn:hover { transform:none; }
    }
</style>

<div class="container-fluid zap-ui">

    {{-- PAGE HEADER --}}
    <div class="zap-hero">

        <div class="zap-hero-main">
            <div class="zap-hero-ico">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div>
                <p class="zap-crumb">Settings / Security</p>
                <h3 class="zap-page-title">Account Security</h3>
                <p class="zap-page-sub">Manage two-factor authentication for your account.</p>
            </div>
        </div>

        @if($twoFactorEnabled)
            <span class="zap-badge has-dot is-active">
                <i class="fas fa-check-circle"></i> 2FA Enabled
            </span>
        @else
            <span class="zap-badge has-dot is-inactive">
                <i class="fas fa-times-circle"></i> 2FA Disabled
            </span>
        @endif

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>

            <div>
                <strong>Please check the following:</strong>
                <ul class="mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="zap-layout">

        {{-- MAIN CARD --}}
        <div class="card">

            <div class="card-header">
                <div class="zap-toolbar">

                    <h5 class="card-title mb-0">
                        <span class="zap-title-ico">
                            <i class="fas fa-mobile-screen-button"></i>
                        </span>

                        <span>
                            Two-Factor Authentication (2FA)
                            <span class="zap-title-sub">
                                Add an extra verification step when signing in.
                            </span>
                        </span>
                    </h5>

                    @if($twoFactorEnabled)
                        <span class="zap-badge has-dot is-active">Enabled</span>
                    @elseif($state === 'setup')
                        <span class="zap-badge has-dot is-warn">Setup in progress</span>
                    @else
                        <span class="zap-badge has-dot is-inactive">Disabled</span>
                    @endif

                </div>
            </div>

            <div class="card-body">

                {{-- RE-ENROLLMENT: PASSWORD FORM --}}
                @if($reenrollmentPasswordForm)

                    <div class="zap-status is-setup">
                        <div class="ico">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <div>
                            <strong>Re-enroll Authenticator</strong>
                            <span>Enter your account password to generate a fresh QR code.</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('two-factor.reenroll.start') }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label" for="reenrollment_password">
                                Current Password
                            </label>

                            <input
                                type="password"
                                id="reenrollment_password"
                                name="password"
                                class="form-control"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-qrcode"></i>
                            Generate Fresh QR Code
                        </button>
                    </form>

                {{-- RE-ENROLLMENT: NEW QR CODE --}}
                @elseif($isReenrollment && !empty($qrCodeUrl))

                    <div class="zap-status is-setup">
                        <div class="ico">
                            <i class="fas fa-qrcode"></i>
                        </div>

                        <div>
                            <strong>Scan Your New QR Code</strong>
                            <span>Scan it in your authenticator app, then verify the six-digit code.</span>
                        </div>
                    </div>

                    <div class="zap-qr">
                        <div class="qr-container">
                            <img src="{{ $qrCodeUrl }}" alt="New authenticator QR Code">
                        </div>
                    </div>

                    <form method="POST" action="{{ route('two-factor.reenroll.confirm') }}">
                        @csrf

                        <div class="form-group zap-code-wrap">
                            <label class="form-label" for="reenrollment_code">
                                Authenticator Code
                            </label>

                            <input
                                type="text"
                                id="reenrollment_code"
                                name="code"
                                class="form-control zap-code-input"
                                inputmode="numeric"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                placeholder="000000"
                                autocomplete="one-time-code"
                                required
                            >
                        </div>

                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-check"></i>
                            Verify and Activate New Authenticator
                        </button>
                    </form>

                {{-- EXISTING ENABLED 2FA --}}
                @elseif($twoFactorEnabled)

                    <div class="zap-status is-on">
                        <div class="ico">
                            <i class="fas fa-lock"></i>
                        </div>

                        <div>
                            <strong>Your account is protected</strong>
                            <span>You will need an authenticator code when signing in.</span>
                        </div>
                    </div>

                    <h6 class="zap-section-title">Disable 2FA</h6>

                    <p class="zap-text">
                        To disable this feature, confirm your account password and enter the current code from your authenticator app.
                    </p>

                    <form method="POST" action="{{ route('settings.security.disable') }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label" for="password">
                                Current Password
                            </label>

                            <div class="zap-pass">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="zap-eye"
                                    data-target="password"
                                    aria-label="Show or hide password"
                                >
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group zap-code-wrap">
                            <label class="form-label" for="code">
                                Authenticator Code
                            </label>

                            <input
                                type="text"
                                id="code"
                                name="code"
                                class="form-control zap-code-input"
                                inputmode="numeric"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                placeholder="000000"
                                autocomplete="one-time-code"
                                required
                            >
                        </div>

                        <button type="submit" class="zap-btn is-danger">
                            <i class="fas fa-unlock"></i>
                            Disable Two-Factor Authentication
                        </button>
                    </form>

                {{-- EXISTING INITIAL SETUP QR --}}
                @elseif(!empty($qrCodeUrl))

                    <div class="zap-status is-setup">
                        <div class="ico">
                            <i class="fas fa-qrcode"></i>
                        </div>

                        <div>
                            <strong>Finish setting up 2FA</strong>
                            <span>Scan the QR code, then enter the 6-digit code to activate.</span>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <span>
                            Scan this QR code using Google Authenticator, Microsoft Authenticator, or another compatible app.
                        </span>
                    </div>

                    <div class="zap-qr">
                        <div class="qr-container">
                            <img src="{{ $qrCodeUrl }}" alt="Authenticator QR Code">
                        </div>
                    </div>

                    <form method="POST" action="{{ route('two-factor.confirm') }}">
                        @csrf

                        <div class="form-group zap-code-wrap">
                            <label class="form-label" for="code">
                                Enter the 6-digit authenticator code
                            </label>

                            <input
                                type="text"
                                id="code"
                                name="code"
                                class="form-control zap-code-input"
                                inputmode="numeric"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                placeholder="000000"
                                autocomplete="one-time-code"
                                required
                            >
                        </div>

                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-check"></i>
                            Verify and Activate 2FA
                        </button>
                    </form>

                {{-- 2FA DISABLED --}}
                @else

                    <div class="zap-status is-off">
                        <div class="ico">
                            <i class="fas fa-exclamation"></i>
                        </div>

                        <div>
                            <strong>Two-factor authentication is off</strong>
                            <span>Your account uses normal password login.</span>
                        </div>
                    </div>

                    <p class="zap-text">
                        Enable 2FA to require an additional authenticator code whenever you sign in.
                    </p>

                    <form method="POST" action="{{ route('settings.security.enable') }}">
                        @csrf

                        <button type="submit" class="zap-btn is-primary">
                            <i class="fas fa-shield-alt"></i>
                            Enable Two-Factor Authentication
                        </button>
                    </form>

                @endif

            </div>
        </div>

        {{-- SIDE CARD --}}
        <div class="card">

            <div class="card-header">
                <h5 class="card-title">
                    <span class="zap-title-ico">
                        <i class="fas fa-circle-info"></i>
                    </span>
                    How it works
                </h5>
            </div>

            <div class="card-body">

                <ul class="zap-tips">

                    <li>
                        <b>1</b>
                        <div>
                            <strong>Install an app</strong>
                            <small>Google or Microsoft Authenticator work well.</small>
                        </div>
                    </li>

                    <li>
                        <b>2</b>
                        <div>
                            <strong>Scan the QR code</strong>
                            <small>This links the app to your account.</small>
                        </div>
                    </li>

                    <li>
                        <b>3</b>
                        <div>
                            <strong>Enter the 6-digit code</strong>
                            <small>Codes refresh every 30 seconds.</small>
                        </div>
                    </li>

                    <li>
                        <b>4</b>
                        <div>
                            <strong>Sign in securely</strong>
                            <small>You will be asked for a code each time you log in.</small>
                        </div>
                    </li>

                </ul>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.zap-eye').forEach(function (btn) {

        btn.addEventListener('click', function () {

            var input = document.getElementById(btn.dataset.target);
            var icon = btn.querySelector('i');

            var show = input.type === 'password';

            input.type = show ? 'text' : 'password';

            icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';

        });

    });

    document.querySelectorAll('.zap-code-input').forEach(function (el) {

        el.addEventListener('input', function () {

            el.value = el.value.replace(/\D/g, '').slice(0, 6);

        });

    });

});
</script>

@endsection
