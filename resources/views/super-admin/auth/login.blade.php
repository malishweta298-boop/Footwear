
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Login | ZAPCODEX</title>

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, #EEF4FB, #DCE8F4);
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: #12294A;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand h1 {
            color: #12294A;
            font-family: 'Outfit', sans-serif;
            font-size: 27px;
            font-weight: 800;
        }

        .brand p {
            margin-top: 5px;
            color: #64748b;
            font-size: 13px;
        }

        .login-card {
            padding: 36px;
            border: 1px solid #ffffff;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 18px 50px rgba(18, 41, 74, 0.10);
        }

        .login-heading {
            margin-bottom: 26px;
        }

        .login-heading h2 {
            color: #12294A;
            font-family: 'Outfit', sans-serif;
            font-size: 23px;
            font-weight: 700;
        }

        .login-heading p {
            margin-top: 7px;
            color: #718096;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #243B5A;
            font-size: 13px;
            font-weight: 700;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #DCE8F4;
            border-radius: 10px;
            outline: none;
            color: #12294A;
            font-size: 14px;
            transition: .2s;
        }

        input:focus {
            border-color: #3F73AD;
            box-shadow: 0 0 0 3px rgba(63, 115, 173, .12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 22px;
            color: #64748b;
            font-size: 13px;
        }

        .remember input {
            accent-color: #17375C;
        }

        .login-button {
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 10px;
            background: #17375C;
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: #24507F;
        }

        .error-message {
            margin-bottom: 18px;
            padding: 11px 13px;
            border: 1px solid #fecaca;
            border-radius: 9px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 13px;
        }

        .footer {
            margin-top: 23px;
            text-align: center;
            color: #8492a6;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 26px 21px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand">
        <div class="brand-logo">Z</div>
        <h1>ZAPCODEX</h1>
        <p>Footwear Management System</p>
    </div>

    <div class="login-card">

        <div class="login-heading">
            <h2>Super Admin Login</h2>
            <p>Sign in to manage your platform.</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('super-admin.login.submit') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Enter your email"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit" class="login-button">
                Sign In to Super Admin
            </button>
        </form>

    </div>

    <div class="footer">
        © {{ date('Y') }} ZAPCODEX. All rights reserved.
    </div>

</div>

</body>
</html>
