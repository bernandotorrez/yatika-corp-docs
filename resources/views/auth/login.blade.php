<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Yatika Corp DMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --brand-navy: #002f63;
            --brand-deep: #002954;
            --brand-blue: #0754bd;
            --ink: #101b35;
            --muted: #5c6c8a;
            --line: #c9d3e2;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: #f7f8fb;
        }

        button,
        input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .login-page {
            min-height: 100vh;
            height: 100vh;
            display: grid;
            grid-template-columns: minmax(720px, 51.25vw) minmax(0, 1fr);
            overflow: auto;
            background: #f8f9fc;
        }

        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden;
            padding: 58px 56px 32px 60px;
            color: #ffffff;
            background:
                radial-gradient(circle at 71% 47%, rgba(20, 104, 210, 0.34), transparent 33%),
                radial-gradient(circle at 23% 27%, rgba(8, 75, 158, 0.36), transparent 35%),
                linear-gradient(132deg, #002852 0%, #003a73 48%, #013163 100%);
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(255,255,255,0.024) 1px, transparent 1px),
                linear-gradient(0deg, rgba(255,255,255,0.024) 1px, transparent 1px);
            background-size: 72px 72px;
            opacity: 0.38;
            transform: perspective(900px) rotateX(62deg) translateY(455px) translateX(110px);
            transform-origin: bottom center;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0, 34, 73, 0) 0%, rgba(0, 31, 67, 0.3) 88%);
            pointer-events: none;
        }

        .brand-corner-lines {
            position: absolute;
            top: -56px;
            right: -28px;
            width: 360px;
            height: 270px;
            opacity: 0.52;
            z-index: 1;
        }

        .dot-matrix {
            position: absolute;
            left: 10px;
            bottom: 48px;
            width: 172px;
            height: 94px;
            z-index: 1;
            opacity: 0.36;
            background-image: radial-gradient(circle, rgba(36, 138, 255, 0.72) 2.6px, transparent 2.8px);
            background-size: 26px 26px;
        }

        .brand-content {
            position: relative;
            z-index: 3;
            max-width: 610px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .brand-mark {
            width: 66px;
            height: 74px;
            flex: 0 0 auto;
        }

        .brand-wordmark {
            display: grid;
            gap: 6px;
        }

        .brand-name {
            margin: 0;
            color: #ffffff;
            font-size: 34px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-subtitle {
            margin: 0;
            color: rgba(255, 255, 255, 0.86);
            font-size: 15px;
            line-height: 1.2;
            font-weight: 500;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .brand-copy {
            margin-top: 64px;
        }

        .brand-copy h1 {
            margin: 0;
            color: #ffffff;
            font-size: clamp(38px, 2.75vw, 50px);
            line-height: 1.16;
            font-weight: 800;
            letter-spacing: 0;
        }

        .brand-copy p {
            max-width: 520px;
            margin: 16px 0 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            line-height: 1.5;
            font-weight: 400;
        }

        .feature-list {
            display: grid;
            gap: 16px;
            margin-top: 20px;
            max-width: 620px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 12px;
            color: #ffffff;
            border: 1px solid rgba(114, 179, 255, 0.32);
            background: linear-gradient(145deg, rgba(37, 121, 219, 0.56), rgba(9, 73, 151, 0.58));
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14), 0 12px 30px rgba(0, 20, 57, 0.16);
        }

        .feature-icon svg {
            width: 29px;
            height: 29px;
            stroke-width: 2.15;
        }

        .feature-text h2 {
            margin: 0;
            color: #ffffff;
            font-size: 15px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: 0;
        }

        .feature-text p {
            margin: 4px 0 0;
            color: rgba(255, 255, 255, 0.88);
            font-size: 13px;
            line-height: 1.45;
            font-weight: 500;
        }

        .document-illustration {
            position: absolute;
            right: -138px;
            top: 252px;
            width: 438px;
            height: 494px;
            z-index: 2;
            opacity: 0.68;
            filter: drop-shadow(0 34px 42px rgba(0, 22, 66, 0.35));
        }

        .auth-panel {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 22px 46px 18px;
            background:
                radial-gradient(circle at 50% 40%, rgba(235, 241, 250, 0.7), transparent 32%),
                linear-gradient(90deg, #fbfbfc 0%, #f8f9fb 100%);
        }

        .auth-stack {
            width: min(604px, 100%);
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .mobile-brand {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-bottom: 26px;
            color: #0d1b38;
        }

        .mobile-brand .brand-mark {
            width: 52px;
            height: 58px;
        }

        .mobile-brand strong {
            display: block;
            font-size: 21px;
            line-height: 1;
            font-weight: 800;
        }

        .mobile-brand span {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .login-card {
            width: 100%;
            border: 1px solid #d9e0ea;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 28px 56px rgba(16, 34, 63, 0.15);
            padding: 22px 44px 20px;
        }

        .lock-emblem {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 10px;
            border-radius: 999px;
            color: #0452ba;
            background: #eaf2ff;
        }

        .lock-emblem svg {
            width: 32px;
            height: 32px;
            stroke-width: 1.95;
        }

        .login-heading {
            max-width: 390px;
            margin: 0 auto 18px;
            text-align: center;
        }

        .login-heading h1 {
            margin: 0;
            color: #0f1c39;
            font-size: 25px;
            line-height: 1.18;
            font-weight: 800;
            letter-spacing: 0;
        }

        .login-heading p {
            margin: 8px 0 0;
            color: #5f6f8d;
            font-size: 13px;
            line-height: 1.42;
            font-weight: 500;
        }

        .login-form {
            display: grid;
            gap: 13px;
        }

        .field-label {
            display: block;
            margin-bottom: 6px;
            color: #0f1930;
            font-size: 14px;
            line-height: 1.2;
            font-weight: 800;
        }

        .field-shell {
            position: relative;
        }

        .field-shell > svg {
            position: absolute;
            left: 18px;
            top: 50%;
            width: 22px;
            height: 22px;
            transform: translateY(-50%);
            color: #70809c;
            pointer-events: none;
        }

        .input-field {
            width: 100%;
            height: 44px;
            appearance: none;
            border: 1.5px solid var(--line);
            border-radius: 8px;
            background: #ffffff;
            color: #15223c;
            outline: none;
            padding: 0 18px 0 52px;
            font-size: 14px;
            line-height: 44px;
            font-weight: 500;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }

        .input-field::placeholder {
            color: #9aa6bb;
            opacity: 1;
        }

        .input-field:focus {
            border-color: #1d64c8;
            box-shadow: 0 0 0 4px rgba(29, 100, 200, 0.1);
        }

        .password-field {
            padding-right: 52px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            padding: 0;
            transform: translateY(-50%);
            border: 0;
            color: #657590;
            background: transparent;
        }

        .toggle-password svg {
            width: 23px;
            height: 23px;
        }

        .toggle-password:hover {
            color: #184f9f;
        }

        .hidden {
            display: none !important;
        }

        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: -3px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #17243e;
            font-size: 14px;
            line-height: 1.2;
            font-weight: 600;
            white-space: nowrap;
        }

        .remember-label input {
            width: 22px;
            height: 22px;
            margin: 0;
            accent-color: #0754bd;
        }

        .forgot-link {
            color: #0055c8;
            font-size: 14px;
            line-height: 1.2;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .forgot-link:hover {
            color: #003f98;
        }

        .btn-primary {
            width: 100%;
            height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            color: #ffffff;
            background: linear-gradient(180deg, #0761d3 0%, #004eb8 100%);
            box-shadow: 0 8px 18px rgba(0, 82, 190, 0.24);
            font-size: 16px;
            line-height: 1;
            font-weight: 800;
            transition: transform 0.16s ease, box-shadow 0.16s ease, opacity 0.16s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(0, 82, 190, 0.28);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            cursor: not-allowed;
            opacity: 0.72;
            transform: none;
        }

        .btn-loading {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .spinner {
            width: 18px;
            height: 18px;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .help-divider {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 15px;
            margin: 12px 0 10px;
            color: #8a98b0;
            font-size: 14px;
            line-height: 1;
            font-weight: 500;
        }

        .help-divider::before,
        .help-divider::after {
            content: '';
            height: 1px;
            background: #dce2eb;
        }

        .btn-helpdesk {
            width: 100%;
            height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: 1.5px solid #1b70dc;
            border-radius: 8px;
            color: #0052bb;
            background: #ffffff;
            font-size: 14px;
            line-height: 1;
            font-weight: 800;
            transition: border-color 0.16s ease, background 0.16s ease, color 0.16s ease;
        }

        .btn-helpdesk svg {
            width: 26px;
            height: 26px;
            stroke-width: 2.15;
        }

        .btn-helpdesk:hover {
            color: #003f99;
            border-color: #004fb8;
            background: #f8fbff;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 18px;
            min-height: 54px;
            margin-top: 10px;
            padding: 10px 22px;
            border: 1px solid #e2e7ef;
            border-radius: 10px;
            background: #f4f6f9;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }

        .security-icon {
            width: 32px;
            height: 36px;
            flex: 0 0 auto;
            color: #0ab85a;
        }

        .security-badge strong {
            display: block;
            color: #1c2d4d;
            font-size: 14px;
            line-height: 1.25;
            font-weight: 800;
        }

        .security-badge span {
            display: block;
            margin-top: 3px;
            color: #65728c;
            font-size: 12px;
            line-height: 1.25;
            font-weight: 500;
        }

        .page-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-top: 10px;
            padding: 0 14px;
            color: #60708d;
            font-size: 14px;
            line-height: 1.2;
            font-weight: 500;
        }

        @media (max-width: 1320px) {
            .login-page {
                grid-template-columns: minmax(620px, 50vw) minmax(0, 1fr);
            }

            .brand-panel {
                padding-left: 42px;
                padding-right: 42px;
            }

            .brand-name {
                font-size: 32px;
            }

            .brand-subtitle {
                font-size: 14px;
            }

            .document-illustration {
                right: -120px;
                opacity: 0.52;
            }
        }

        @media (max-width: 1023px) {
            .login-page {
                display: block;
                min-height: 100vh;
                height: auto;
                overflow: visible;
            }

            .brand-panel {
                display: none;
            }

            .auth-panel {
                min-height: 100vh;
                padding: 34px 20px;
            }

            .mobile-brand {
                display: flex;
            }

            .login-card {
                padding: 32px 24px 28px;
                border-radius: 16px;
            }

            .login-heading h1 {
                font-size: 28px;
            }

            .page-footer {
                flex-direction: column;
                gap: 8px;
                margin-top: 24px;
                text-align: center;
            }
        }

        @media (max-width: 520px) {
            .auth-panel {
                padding: 24px 14px;
            }

            .login-card {
                padding: 28px 18px 24px;
            }

            .lock-emblem {
                width: 78px;
                height: 78px;
            }

            .login-heading {
                margin-bottom: 26px;
            }

            .login-heading h1 {
                font-size: 25px;
            }

            .login-heading p,
            .input-field,
            .btn-helpdesk,
            .security-badge strong {
                font-size: 13px;
            }

            .form-meta {
                align-items: flex-start;
                flex-direction: column;
            }

            .security-badge {
                align-items: flex-start;
                padding: 14px 16px;
            }
        }
    </style>
</head>
<body>
    <main class="login-page">
        <section class="brand-panel" aria-label="Yatika Corp Sistem Manajemen Dokumen">
            <svg class="brand-corner-lines" viewBox="0 0 360 270" fill="none" aria-hidden="true">
                <path d="M120 0v112l154 82 86-45" stroke="#1771d5" stroke-width="1.5" opacity=".8"/>
                <path d="M64 0v150l211 112 85-45" stroke="#1771d5" stroke-width="1.5" opacity=".65"/>
                <path d="M0 0v220l276 145" stroke="#1771d5" stroke-width="1.5" opacity=".42"/>
            </svg>

            <div class="dot-matrix" aria-hidden="true"></div>

            <div class="brand-content">
                <div class="brand-logo">
                    <svg class="brand-mark" viewBox="0 0 84 92" fill="none" aria-hidden="true">
                        <path d="M42 4 78 25v42L42 88 6 67V25L42 4Z" stroke="currentColor" stroke-width="5.5" stroke-linejoin="round"/>
                        <path d="M57 15 21 36v22l21 12 22-13" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M72 33 36 54l16 9 20-12" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M47 25 21 40" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
                    </svg>
                    <div class="brand-wordmark">
                        <h2 class="brand-name">YATIKA CORP</h2>
                        <p class="brand-subtitle">Sistem Manajemen Dokumen</p>
                    </div>
                </div>

                <div class="brand-copy">
                    <h1>Sistem Manajemen<br>Dokumen</h1>
                    <p>Kelola, simpan, dan temukan dokumen perusahaan dengan mudah, aman, dan terstruktur.</p>
                </div>

                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.75h7.25L19 8.5v11.75H7V3.75Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v5h5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 13h6M10 16h6M10 19h3.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 6.25v15h11"/>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h2>Penomoran Otomatis</h2>
                            <p>Penomoran dokumen terstandar sesuai format perusahaan.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <circle cx="10.7" cy="10.7" r="6.6"/>
                                <path stroke-linecap="round" d="m15.6 15.6 5.1 5.1"/>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h2>Pencarian Cepat</h2>
                            <p>Temukan dokumen yang Anda butuhkan dalam hitungan detik.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5 19 6.4v5.4c0 4.45-2.83 7.68-7 8.95-4.17-1.27-7-4.5-7-8.95V6.4l7-2.9Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.7 12 2.1 2.1 4.6-4.8"/>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h2>Approval Dokumen</h2>
                            <p>Proses persetujuan dokumen lebih cepat dan transparan.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.75 6.75A3.75 3.75 0 0 1 8.5 3h7a3.75 3.75 0 0 1 3.75 3.75v5.5A3.75 3.75 0 0 1 15.5 16H12l-4.75 4v-4A3.75 3.75 0 0 1 3.5 12.25v-5.5h1.25Z"/>
                                <path stroke-linecap="round" d="M8 8.5h8M8 11.5h5.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.4 18.2.6 1.3 1.3.6-1.3.6-.6 1.3-.6-1.3-1.3-.6 1.3-.6.6-1.3Z"/>
                            </svg>
                        </div>
                        <div class="feature-text">
                            <h2>AI Chatbot</h2>
                            <p>Pencarian dokumen lebih mudah pakai AI Chatbot.</p>
                        </div>
                    </div>
                </div>
            </div>

            <svg class="document-illustration" viewBox="0 0 520 590" fill="none" aria-hidden="true">
                <path d="M14 366 292 205l221 91-285 170L14 366Z" stroke="#1b72d2" stroke-width="1.3" opacity=".34"/>
                <path d="M49 395 326 235l164 68-282 169L49 395Z" stroke="#1b72d2" stroke-width="1.1" opacity=".24"/>
                <rect x="106" y="61" width="238" height="166" rx="14" fill="#0d5cbd" fill-opacity=".24" stroke="#3b8aff" stroke-opacity=".8" stroke-width="1.5" transform="rotate(-10 106 61)"/>
                <rect x="127" y="86" width="120" height="10" rx="5" fill="#3e8bea" fill-opacity=".55" transform="rotate(-10 127 86)"/>
                <circle cx="116" cy="108" r="7" fill="#2a75dc" fill-opacity=".55"/>
                <circle cx="135" cy="104" r="7" fill="#7aaef3" fill-opacity=".48"/>

                <rect x="152" y="150" width="238" height="190" rx="14" fill="#0b4da1" fill-opacity=".42" stroke="#327ee4" stroke-opacity=".65" stroke-width="1.5"/>
                <rect x="172" y="177" width="188" height="16" rx="8" fill="#2d7cda" fill-opacity=".44"/>
                <rect x="172" y="211" width="110" height="10" rx="5" fill="#4694ee" fill-opacity=".4"/>
                <rect x="172" y="234" width="84" height="10" rx="5" fill="#4694ee" fill-opacity=".34"/>
                <rect x="172" y="268" width="145" height="12" rx="6" fill="#4694ee" fill-opacity=".3"/>

                <path d="M95 300h89c13 0 17 12 23 24h131c15 0 27 12 27 27v148c0 15-12 27-27 27H95c-15 0-27-12-27-27V327c0-15 12-27 27-27Z" fill="#0d63c8" fill-opacity=".48" stroke="#3283e8" stroke-opacity=".75" stroke-width="1.5"/>
                <path d="M111 338h75c14 0 20 11 27 25h126c10 0 18 8 18 18v117c0 10-8 18-18 18H111c-10 0-18-8-18-18V356c0-10 8-18 18-18Z" fill="#166fd4" fill-opacity=".34"/>

                <path d="M260 358h76c12 0 16 11 22 21h95c14 0 25 11 25 25v111c0 14-11 25-25 25H260c-14 0-25-11-25-25V383c0-14 11-25 25-25Z" fill="#0b4a9d" fill-opacity=".64" stroke="#3185ed" stroke-opacity=".82" stroke-width="1.5"/>
                <path d="M275 391h63c13 0 18 10 25 22h88c8 0 15 7 15 15v81c0 8-7 15-15 15H275c-8 0-15-7-15-15V406c0-8 7-15 15-15Z" fill="#267bdd" fill-opacity=".38"/>

                <rect x="304" y="191" width="175" height="233" rx="16" fill="#073575" fill-opacity=".58" stroke="#3d8dff" stroke-opacity=".85" stroke-width="1.7"/>
                <circle cx="342" cy="240" r="21" fill="#1f70d0" fill-opacity=".34" stroke="#7bb1ff" stroke-opacity=".65" stroke-width="3"/>
                <path d="m331 240 8 8 15-17" stroke="#91bdff" stroke-opacity=".86" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="374" y="228" width="76" height="8" rx="4" fill="#70aaf4" fill-opacity=".54"/>
                <rect x="374" y="245" width="41" height="7" rx="3.5" fill="#4d8ee2" fill-opacity=".38"/>

                <circle cx="342" cy="304" r="21" fill="#1f70d0" fill-opacity=".34" stroke="#7bb1ff" stroke-opacity=".65" stroke-width="3"/>
                <path d="m331 304 8 8 15-17" stroke="#91bdff" stroke-opacity=".86" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="374" y="292" width="76" height="8" rx="4" fill="#70aaf4" fill-opacity=".5"/>
                <rect x="374" y="309" width="50" height="7" rx="3.5" fill="#4d8ee2" fill-opacity=".36"/>

                <circle cx="342" cy="368" r="21" fill="#1f70d0" fill-opacity=".34" stroke="#7bb1ff" stroke-opacity=".65" stroke-width="3"/>
                <path d="m331 368 8 8 15-17" stroke="#91bdff" stroke-opacity=".86" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="374" y="356" width="75" height="8" rx="4" fill="#70aaf4" fill-opacity=".48"/>
                <rect x="374" y="373" width="34" height="7" rx="3.5" fill="#4d8ee2" fill-opacity=".35"/>
            </svg>
        </section>

        <section class="auth-panel" aria-label="Form login">
            <div class="auth-stack">
                <div class="mobile-brand">
                    <svg class="brand-mark" viewBox="0 0 84 92" fill="none" aria-hidden="true">
                        <path d="M42 4 78 25v42L42 88 6 67V25L42 4Z" stroke="#003f86" stroke-width="5.5" stroke-linejoin="round"/>
                        <path d="M57 15 21 36v22l21 12 22-13" stroke="#003f86" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M72 33 36 54l16 9 20-12" stroke="#003f86" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M47 25 21 40" stroke="#003f86" stroke-width="5.5" stroke-linecap="round"/>
                    </svg>
                    <div>
                        <strong>YATIKA CORP</strong>
                        <span>Sistem Manajemen Dokumen</span>
                    </div>
                </div>

                <div class="login-card">
                    <div class="lock-emblem" aria-hidden="true">
                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor">
                            <rect x="12" y="21" width="24" height="18" rx="3.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 21v-5.5a7.5 7.5 0 0 1 15 0V21"/>
                        </svg>
                    </div>

                    <header class="login-heading">
                        <h1>Masuk ke Sistem</h1>
                        <p>Silakan masuk untuk melanjutkan ke sistem manajemen dokumen perusahaan.</p>
                    </header>

                    <form id="login-form" class="login-form">
                        @csrf
                        <div>
                            <label for="login-email" class="field-label">Email atau Username</label>
                            <div class="field-shell">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 7.25a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.75 20.25a7.25 7.25 0 0 1 14.5 0"/>
                                </svg>
                                <input
                                    type="text"
                                    name="email"
                                    id="login-email"
                                    placeholder="Masukkan email atau username Anda"
                                    class="input-field"
                                    required
                                >
                            </div>
                        </div>

                        <div>
                            <label for="login-password" class="field-label">Password</label>
                            <div class="field-shell">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="5" y="10" width="14" height="10" rx="2"/>
                                    <path stroke-linecap="round" d="M8 10V7.75a4 4 0 0 1 8 0V10"/>
                                </svg>
                                <input
                                    type="password"
                                    name="password"
                                    id="login-password"
                                    placeholder="Masukkan password Anda"
                                    class="input-field password-field"
                                    required
                                >
                                <button type="button" id="toggle-password" class="toggle-password" aria-label="Tampilkan password">
                                    <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.6 12s3.4-5.5 9.4-5.5 9.4 5.5 9.4 5.5-3.4 5.5-9.4 5.5S2.6 12 2.6 12Z"/>
                                        <circle cx="12" cy="12" r="2.6"/>
                                    </svg>
                                    <svg id="eye-off-icon" class="hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.5 10.7a2.6 2.6 0 0 0 2.8 2.8M7.2 7.5C4.2 9 2.6 12 2.6 12s3.4 5.5 9.4 5.5c1.5 0 2.8-.34 3.95-.86M19.2 15.2c1.45-1.35 2.2-3.2 2.2-3.2S18 6.5 12 6.5c-.58 0-1.13.05-1.66.14"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-meta">
                            <label class="remember-label">
                                <input type="checkbox" name="remember" value="1">
                                <span>Ingat saya</span>
                            </label>
                            <a href="#" class="forgot-link">Lupa password?</a>
                        </div>

                        <button type="submit" id="login-btn" class="btn-primary">
                            <span id="btn-text">Masuk</span>
                            <span id="btn-loading" class="btn-loading hidden">
                                <svg class="spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle opacity=".28" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="4"></circle>
                                    <path d="M21 12a9 9 0 0 0-9-9" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                                </svg>
                                Memproses...
                            </span>
                        </button>
                    </form>

                    <div class="help-divider">Butuh bantuan?</div>

                    <button type="button" class="btn-helpdesk">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12.5a7 7 0 0 1 14 0"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12.5v3.1a2 2 0 0 0 2 2h1v-6H7a2 2 0 0 0-2 2ZM19 12.5v3.1a2 2 0 0 1-2 2h-1v-6h1a2 2 0 0 1 2 2Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 20h-2.2a2.4 2.4 0 0 1-2.4-2.4"/>
                        </svg>
                        Hubungi Helpdesk / Admin Sistem
                    </button>

                    <div class="security-badge">
                        <svg class="security-icon" viewBox="0 0 32 36" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M16 2.5 28 7.3v8.95c0 7.05-4.85 13.3-12 16.75C8.85 29.55 4 23.3 4 16.25V7.3L16 2.5Z" fill="#e5fff0" stroke-width="2.6" stroke-linejoin="round"/>
                            <path d="m10.8 17.4 3.5 3.55 7-8.1" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div>
                            <strong>Akses aman untuk dokumen perusahaan.</strong>
                            <span>Seluruh data dilindungi dengan enkripsi end-to-end.</span>
                        </div>
                    </div>
                </div>

                <footer class="page-footer">
                    <span>&copy; 2025 PT Yatika Corporindo Tama. All Rights Reserved.</span>
                    <span>v1.0.0</span>
                </footer>
            </div>
        </section>
    </main>

    <script>
    $(document).ready(function() {
        $('#toggle-password').on('click', function() {
            const input = $('#login-password');
            const isPassword = input.attr('type') === 'password';

            input.attr('type', isPassword ? 'text' : 'password');
            $('#eye-icon').toggleClass('hidden', isPassword);
            $('#eye-off-icon').toggleClass('hidden', !isPassword);
            $(this).attr('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
        });

        $('#login-form').on('submit', function(e) {
            e.preventDefault();
            $('#login-btn').prop('disabled', true);
            $('#btn-text').addClass('hidden');
            $('#btn-loading').removeClass('hidden');

            $.ajax({
                url: '{{ route("auth.login") }}',
                method: 'POST',
                data: {
                    email: $('#login-email').val(),
                    password: $('#login-password').val(),
                    remember: $('input[name="remember"]').is(':checked') ? 1 : 0
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    window.location.href = '/';
                },
                error: function(xhr) {
                    $('#login-btn').prop('disabled', false);
                    $('#btn-text').removeClass('hidden');
                    $('#btn-loading').addClass('hidden');

                    let msg = 'Login gagal. Silakan coba lagi.';
                    if (xhr.status === 429) {
                        msg = xhr.responseJSON?.message || 'Terlalu banyak percobaan. Coba lagi dalam 60 detik.';
                    } else if (xhr.status === 401) {
                        msg = 'Email atau password salah.';
                    }

                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: msg,
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true,
                    });
                }
            });
        });
    });
    </script>
</body>
</html>
