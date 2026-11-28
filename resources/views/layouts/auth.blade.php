<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Invesoft - Autenticación')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --accent: #FF6B00;
            --accent-10: rgba(255, 107, 0, 0.1);
            --text-main: #FFFFFF;
            --text-muted: #8A92A6;
            --border-color: #3E3E3A;
            --border-radius-sm: 8px;
            --border-radius-md: 12px;
            --border-radius-lg: 20px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: 'Instrument Sans', 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255, 107, 0, 0.14), transparent 28%),
                radial-gradient(circle at bottom right, rgba(255, 107, 0, 0.08), transparent 24%),
                linear-gradient(180deg, #0d0d0d 0%, #121212 100%);
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
            padding: 32px 0;
            animation: fadeIn 0.6s ease-in-out;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
            background-size: 22px 22px;
            opacity: 0.45;
            z-index: 1;
        }

        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 50% 20%, rgba(255, 255, 255, 0.03), transparent 32%),
                radial-gradient(circle at 50% 80%, rgba(255, 107, 0, 0.04), transparent 28%);
            pointer-events: none;
            z-index: 1;
        }

        .auth-container {
            width: 100%;
            max-width: 1080px;
            position: relative;
            z-index: 2;
            padding: 20px;
            animation: slideUp 0.6s ease-in-out;
        }

        .auth-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .auth-back-link i {
            color: #ffffff;
        }

        .auth-back-link:hover {
            color: var(--text-main);
            background: transparent;
            transform: translateX(-2px);
        }

        .auth-card {
            max-width: 760px;
            margin: 0 auto;
            background: linear-gradient(180deg, rgba(18, 18, 18, 0.96) 0%, rgba(12, 12, 12, 0.96) 100%);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 107, 0, 0.18);
            border-radius: 24px;
            padding: 48px 36px;
            box-shadow: 
                0 24px 72px rgba(0, 0, 0, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .auth-card-topbar {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 18px;
            position: relative;
            z-index: 1;
        }

        .auth-card::after {
            content: '';
            position: absolute;
            inset: auto -20% -60% auto;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 107, 0, 0.15) 0%, rgba(255, 107, 0, 0) 70%);
            pointer-events: none;
        }

        .auth-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: -18px;
            margin-bottom: 28px;
            text-align: center;
            line-height: 1.6;
        }

        .section-card {
            padding: 18px;
            border: 1px solid rgba(62, 62, 58, 0.55);
            border-radius: var(--border-radius-sm);
            background: rgba(255, 255, 255, 0.02);
            margin-bottom: 18px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin: 0;
        }

        .section-step {
            font-size: 12px;
            font-weight: 700;
            color: var(--accent);
            background: rgba(255, 107, 0, 0.1);
            border: 1px solid rgba(255, 107, 0, 0.2);
            padding: 6px 10px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-grid .form-group {
            margin-bottom: 0;
        }

        .form-grid .form-group.full-width {
            grid-column: 1 / -1;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 0, 0.3), transparent);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 40px;
            animation: slideDown 0.6s ease-in-out 0.1s both;
        }

        .auth-header-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .auth-header-logo span {
            color: var(--text-main);
        }

        .auth-header-logo i,
        .auth-header-logo svg {
            color: #ffffff;
            stroke: #ffffff;
        }

        .auth-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-main);
            margin: 0 0 8px 0;
        }

        .auth-header p {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
            animation: slideUp 0.6s ease-in-out;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 13px 16px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(62, 62, 58, 0.95);
            border-radius: 14px;
            color: #fff !important;
            -webkit-text-fill-color: #fff;
            font-size: 14px;
            transition: all 0.25s ease;
            font-family: inherit;
            caret-color: #fff;
        }

        .form-control::placeholder {
            color: rgba(138, 146, 166, 0.6);
        }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-text-fill-color: #fff;
            caret-color: #fff;
            box-shadow: 0 0 0px 1000px rgba(26, 22, 21, 0.95) inset;
            -webkit-box-shadow: 0 0 0px 1000px rgba(26, 22, 21, 0.95) inset;
            transition: background-color 9999s ease-in-out 0s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.12);
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--accent);
        }

        .form-check label {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
            cursor: pointer;
            font-weight: 400;
        }

        .btn-primary {
            width: 100%;
            padding: 13px 24px;
            background: linear-gradient(135deg, var(--accent) 0%, #FF8533 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 10px 20px rgba(255, 107, 0, 0.25);
            text-transform: uppercase;
            margin-top: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(255, 107, 0, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid rgba(62, 62, 58, 0.45);
        }

        .auth-footer p {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
        }

        .auth-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .auth-footer a:hover {
            color: #FF8533;
            text-decoration: underline;
        }

        .alert {
            border-radius: 14px;
            border: 1px solid;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 14px;
            animation: slideDown 0.4s ease-in-out;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.15);
            border-color: rgba(220, 53, 69, 0.3);
            color: #ffb2bc;
        }

        .alert-success {
            background: rgba(46, 204, 113, 0.15);
            border-color: rgba(46, 204, 113, 0.3);
            color: #94f3bf;
        }

        .error-message {
            font-size: 12px;
            color: #ffb2bc;
            margin-top: 6px;
            display: block;
        }

        .form-control.is-invalid {
            border-color: #ffb2bc;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
        }

        @media (max-width: 480px) {
            body {
                padding: 18px 0;
            }

            .auth-container {
                padding: 16px;
            }

            .auth-card {
                padding: 26px 18px;
                border-radius: 20px;
            }

            .auth-header h1 {
                font-size: 24px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-card-topbar">
                <a href="{{ route('welcome') }}" class="auth-back-link" aria-label="Volver a la página de inicio">
                    <i data-lucide="arrow-left" width="16" height="16"></i>
                    Volver al inicio
                </a>
            </div>
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
