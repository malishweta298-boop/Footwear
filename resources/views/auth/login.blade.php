<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAPCODEX Footwear | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --charcoal: #252525;
            --gold: #D6A84F;
            --background: #F5F3EE;
            --white: #FFFFFF;
            --text: #292929;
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

        .login-card {
            width: 100%;
            max-width: 430px;
            background: var(--white);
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
            min-height: 48px;
            border-color: var(--border);
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 .2rem rgba(214,168,79,.15);
        }

        .btn-login {
            min-height: 48px;
            background: var(--charcoal);
            color: var(--gold);
            font-weight: 700;
            border: none;
        }

        .btn-login:hover {
            background: #3a3a3a;
            color: #fff;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="text-center mb-4">
        <div class="brand-icon">
            <i class="fas fa-shoe-prints"></i>
        </div>

        <h3 class="brand-title mb-1">ZAPCODEX</h3>
        <p class="text-muted mb-0">Footwear Management System</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Company Code</label>
            <input type="text"
                   name="company_code"
                   class="form-control text-uppercase"
                   placeholder="Enter company code"
                   value="{{ old('company_code') }}"
                   autocomplete="organization"
                   maxlength="50"
                   required
                   autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Enter your email"
                   value="{{ old('email') }}"
                   autocomplete="username"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter your password"
                   autocomplete="current-password"
                   required>
        </div>

        <button type="submit" class="btn btn-login w-100">
            <i class="fas fa-sign-in-alt me-2"></i>
            Login to Dashboard
        </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
        Authorized staff access only
    </p>

</div>

</body>
</html>
