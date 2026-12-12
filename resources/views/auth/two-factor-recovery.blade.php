
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAPCODEX | Recovery Codes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #F5F3EE;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .recovery-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border: 1px solid #E8E3D9;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 12px 35px rgba(0,0,0,.07);
        }

        .brand-title {
            color: #252525;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .recovery-code {
            background: #F5F3EE;
            border: 1px solid #E8E3D9;
            border-radius: 7px;
            padding: 10px;
            text-align: center;
            font-family: monospace;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .btn-security {
            min-height: 48px;
            background: #252525;
            color: #D6A84F;
            font-weight: 700;
            border: none;
        }

        .btn-security:hover {
            background: #3a3a3a;
            color: #fff;
        }

        @media print {
            body {
                background: #fff;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="recovery-card">

    <div class="text-center mb-4">
        <h3 class="brand-title">ZAPCODEX</h3>
        <p class="text-muted">Account Recovery Codes</p>
    </div>

    <div class="alert alert-warning">
        <strong>Important:</strong> Save these codes somewhere secure.
        Each code can be used only once if you cannot access your authenticator app.
        They will not be shown again.
    </div>

    <div class="row g-2 mb-4">
        @foreach($recoveryCodes as $code)
            <div class="col-6">
                <div class="recovery-code">{{ $code }}</div>
            </div>
        @endforeach
    </div>

    <button onclick="window.print()" class="btn btn-outline-secondary w-100 mb-2 no-print">
        Print Recovery Codes
    </button>

    <button onclick="copyRecoveryCodes()" class="btn btn-outline-secondary w-100 mb-3 no-print">
        Copy Recovery Codes
    </button>

    <a href="{{ route('dashboard') }}" class="btn btn-security w-100 no-print">
        Continue to Dashboard
    </a>

</div>

<script>
    function copyRecoveryCodes() {
        const codes = @json($recoveryCodes);

        navigator.clipboard.writeText(codes.join('\n'))
            .then(() => alert('Recovery codes copied successfully.'))
            .catch(() => alert('Unable to copy. Please print or save the codes manually.'));
    }
</script>

</body>
</html>
