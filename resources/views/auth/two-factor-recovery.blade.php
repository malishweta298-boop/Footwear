<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZAPCODEX | Recovery Codes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #12294A;
            --navy-dark: #17375C;
            --blue: #24507F;
            --blue-light: #3F73AD;
            --blue-soft: #8DB2DA;
            --border: #DCE8F4;
            --background: #EEF4FB;
            --text: #12294A;
            --muted: #647B96;
            --white: #FFFFFF;
            --warning-bg: #FFF8E8;
            --warning-border: #F1DCA8;
            --warning-text: #80601D;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--background);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .recovery-card {
            width: 100%;
            max-width: 510px;
            padding: 36px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 16px 45px rgba(18, 41, 74, 0.09);
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border-radius: 17px;
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            font-weight: 800;
            box-shadow: 0 7px 18px rgba(18, 41, 74, 0.18);
        }

        .brand-title {
            margin: 0;
            color: var(--navy);
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .page-subtitle {
            margin-top: 5px;
            color: var(--muted);
            font-size: 14px;
        }

        .section-divider {
            height: 1px;
            margin: 25px 0;
            background: var(--border);
        }

        .security-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            color: var(--navy);
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            font-weight: 700;
        }

        .security-icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: #DCE8F4;
            color: var(--blue);
            font-size: 17px;
        }

        .security-alert {
            padding: 15px 16px;
            background: var(--warning-bg);
            border: 1px solid var(--warning-border);
            border-radius: 12px;
            color: var(--warning-text);
            font-size: 13px;
            line-height: 1.7;
        }

        .security-alert strong {
            display: block;
            margin-bottom: 3px;
            font-size: 14px;
        }

        .codes-heading {
            margin-bottom: 13px;
            color: var(--navy);
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            font-weight: 700;
        }

        .recovery-code {
            padding: 12px 8px;
            background: #F5F8FC;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--navy);
            text-align: center;
            font-family: Consolas, monospace;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: all .2s ease;
        }

        .recovery-code:hover {
            background: #EAF2FB;
            border-color: var(--blue-soft);
        }

        .code-note {
            margin-top: 12px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .btn-security {
            min-height: 47px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            transition: all .2s ease;
        }

        .btn-primary-security {
            background: var(--navy);
            border: 1px solid var(--navy);
            color: white;
        }

        .btn-primary-security:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        .btn-outline-security {
            background: white;
            border: 1px solid var(--border);
            color: var(--navy);
        }

        .btn-outline-security:hover {
            background: #EEF4FB;
            border-color: var(--blue-soft);
            color: var(--navy);
        }

        .footer-note {
            margin-top: 20px;
            color: var(--muted);
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 576px) {
            body {
                padding: 14px;
            }

            .recovery-card {
                padding: 25px 19px;
                border-radius: 16px;
            }

            .brand-title {
                font-size: 23px;
            }

            .recovery-code {
                font-size: 13px;
                padding: 11px 5px;
            }
        }

        @media print {
            body {
                min-height: auto;
                padding: 0;
                background: white;
            }

            .recovery-card {
                max-width: 100%;
                padding: 20px;
                border: none;
                border-radius: 0;
                box-shadow: none;
            }

            .no-print {
                display: none !important;
            }

            .recovery-code {
                background: white;
                border: 1px solid #cccccc;
                color: #000;
            }

            .security-alert {
                background: white;
                border: 1px solid #cccccc;
                color: #333;
            }
        }
    </style>
</head>

<body>

<div class="recovery-card">

    <div class="text-center">
        <div class="brand-icon">Z</div>

        <h3 class="brand-title">ZAPCODEX</h3>
        <p class="page-subtitle">Account Recovery Codes</p>
    </div>

    <div class="section-divider"></div>

    <div class="security-heading">
        <span class="security-icon">🔐</span>
        <span>Keep Your Account Secure</span>
    </div>

    <div class="security-alert mb-4">
        <strong>Important Security Notice</strong>
        Save these recovery codes somewhere secure. Each code can be used only once if you cannot access your authenticator app. These codes will not be shown again.
    </div>

    <div class="codes-heading">
        Your Recovery Codes
    </div>

    <div class="row g-2 mb-3">
        @foreach($recoveryCodes as $code)
            <div class="col-6">
                <div class="recovery-code">{{ $code }}</div>
            </div>
        @endforeach
    </div>

    <p class="code-note">
        Store these codes in a safe and private location.
    </p>

    <div class="section-divider"></div>

    <div class="no-print">

        <button type="button"
                onclick="window.print()"
                class="btn btn-security btn-outline-security w-100 mb-2">
            <span>🖨</span> Print Recovery Codes
        </button>

        <button type="button"
                onclick="copyRecoveryCodes()"
                class="btn btn-security btn-outline-security w-100 mb-3">
            <span>📋</span> Copy Recovery Codes
        </button>

        <a href="{{ route('dashboard') }}"
           class="btn btn-security btn-primary-security w-100">
            Continue to Dashboard
            <span>→</span>
        </a>

    </div>

    <div class="footer-note">
        ZAPCODEX Footwear Management System
        <br>
        Protect your recovery codes. Never share them with anyone.
    </div>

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
