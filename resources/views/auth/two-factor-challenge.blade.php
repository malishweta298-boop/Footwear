<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAPCODEX | Verify Security Code</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --charcoal: #252525;
            --gold: #D6A84F;
            --background: #F5F3EE;
            --border: #E8E3D9;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .security-card {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 38px;
            box-shadow: 0 12px 35px rgba(0,0,0,.07);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: var(--charcoal);
            color: var(--gold);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin: 0 auto 18px;
        }

        .brand-title {
            color: var(--charcoal);
            font-weight: 800;
            letter-spacing: 1px;
        }

        .form-control {
            min-height: 52px;
            border-color: var(--border);
            text-align: center;
            letter-spacing: 8px;
            font-size: 23px;
            font-weight: 700;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .2rem rgba(214,168,79,.15);
        }

        .btn-security {
            min-height: 48px;
            background: var(--charcoal);
            color: var(--gold);
            font-weight: 700;
            border: none;
        }

        .btn-security:hover {
            background: #3a3a3a;
            color: #fff;
        }
    </style>
</head>

<body>

<div class="security-card">

    <div class="text-center mb-4">

        <div class="brand-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <h3 class="brand-title mb-1">ZAPCODEX</h3>

        <p class="text-muted mb-0">
            Two-Factor Authentication
        </p>

    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <h5 class="text-center fw-bold">Verify Your Identity</h5>

    <p class="text-muted text-center small mb-4">
        Open your authenticator app and enter the six-digit security code.
        You can also use an unused recovery code.
    </p>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div class="mb-4">
            <input
                type="text"
                name="code"
                class="form-control"
                placeholder="000000"
                maxlength="20"
                autocomplete="one-time-code"
                autofocus
                required
            >
        </div>

        <button type="submit" class="btn btn-security w-100">
            <i class="fas fa-lock me-2"></i>
            Verify & Continue
        </button>


<div class="text-center mt-4">
    <a href="{{ route('two-factor.reenroll') }}">
        Can't access your authenticator? Scan a fresh QR code
    </a>
</div>

    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Your account is protected by two-factor authentication.
    </p>

</div>

</body>
</html>
