<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="yatika-light" id="login-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — Yatika DMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .login-bg {
            background:
                radial-gradient(ellipse 80% 60% at 20% -10%, oklch(52% 0.22 270 / 0.15) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 110%, oklch(62% 0.18 300 / 0.12) 0%, transparent 60%),
                var(--color-base-200);
        }
        .login-card {
            background: color-mix(in oklch, var(--color-base-100) 90%, transparent);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        .input-group-icon { position: relative; }
        .input-group-icon .input { padding-left: 2.75rem; }
        .input-group-icon .icon {
            position: absolute; left: 0.875rem; top: 50%;
            transform: translateY(-50%);
            color: var(--color-base-content);
            opacity: 0.35;
            pointer-events: none;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33%       { transform: translateY(-8px) rotate(1deg); }
            66%       { transform: translateY(-4px) rotate(-1deg); }
        }
        .float-anim { animation: float 6s ease-in-out infinite; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.5s ease forwards; }
        .fade-up-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .fade-up-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .fade-up-delay-3 { animation-delay: 0.3s; opacity: 0; }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">

{{-- Decorative blobs --}}
<div class="fixed inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-primary/5 blur-3xl float-anim"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-secondary/5 blur-3xl float-anim" style="animation-delay:-3s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 rounded-full bg-accent/3 blur-3xl"></div>
</div>

<div class="relative w-full max-w-md">

    {{-- Brand mark --}}
    <div class="text-center mb-8 fade-up">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-secondary shadow-lg shadow-primary/30 mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-base-content tracking-tight">Yatika DMS</h1>
        <p class="text-sm text-base-content/50 mt-1">Document Management System</p>
    </div>

    {{-- Login card --}}
    <div class="login-card rounded-2xl border border-base-200 shadow-2xl shadow-base-content/5 p-8 fade-up fade-up-delay-1">

        <div class="mb-6">
            <h2 class="text-lg font-bold text-base-content">Welcome back</h2>
            <p class="text-sm text-base-content/50 mt-1">Sign in to your account to continue</p>
        </div>

        {{-- Alerts --}}
        <div id="login-error-alert" class="hidden mb-4">
            <div role="alert" class="alert alert-error py-2.5 text-sm rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span id="login-error-message"></span>
            </div>
        </div>
        <div id="login-throttle-alert" class="hidden mb-4">
            <div role="alert" class="alert alert-warning py-2.5 text-sm rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span id="login-throttle-message"></span>
            </div>
        </div>

        <form id="login-form" novalidate class="space-y-4">
            @csrf

            {{-- Email --}}
            <div class="form-control">
                <label class="label pb-1.5" for="email">
                    <span class="label-text text-sm font-medium text-base-content">Email address</span>
                </label>
                <div class="input-group-icon">
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                    </span>
                    <input type="email" id="email" name="email"
                        class="input input-bordered w-full text-sm"
                        placeholder="you@company.com"
                        autocomplete="email" required />
                </div>
                <p id="email-error" class="text-error text-xs mt-1.5 hidden"></p>
            </div>

            {{-- Password --}}
            <div class="form-control">
                <label class="label pb-1.5" for="password">
                    <span class="label-text text-sm font-medium text-base-content">Password</span>
                </label>
                <div class="input-group-icon">
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input type="password" id="password" name="password"
                        class="input input-bordered w-full text-sm"
                        placeholder="••••••••"
                        autocomplete="current-password" required />
                </div>
                <p id="password-error" class="text-error text-xs mt-1.5 hidden"></p>
            </div>

            {{-- Submit --}}
            <button type="submit" id="btn-login"
                class="btn btn-primary w-full mt-2 shadow-sm shadow-primary/30 hover:shadow-md hover:shadow-primary/40 transition-shadow">
                Sign In
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </form>

    </div>

    {{-- Footer --}}
    <p class="text-center text-xs text-base-content/30 mt-6 fade-up fade-up-delay-2">
        © {{ date('Y') }} PT Yatika Corporindo Tama · All rights reserved
    </p>

</div>

<script>
$(function () {
    $('#login-form').on('submit', function (e) {
        e.preventDefault();
        $('#login-error-alert, #login-throttle-alert').addClass('hidden');
        $('#email-error, #password-error').addClass('hidden').text('');

        var email = $('#email').val().trim(), password = $('#password').val();
        var ok = true;
        if (!email)    { $('#email-error').text('Email is required.').removeClass('hidden');       ok = false; }
        if (!password) { $('#password-error').text('Password is required.').removeClass('hidden'); ok = false; }
        if (!ok) return;

        var $btn = $('#btn-login');
        $btn.addClass('btn-disabled').html('<span class="loading loading-spinner loading-sm"></span> Signing in…');

        $.ajax({
            url: '{{ route('auth.login') }}',
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', email: email, password: password },
            success: function () {
                $btn.html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Success!');
                setTimeout(function () { window.location.href = '{{ route('dashboard') }}'; }, 600);
            },
            error: function (xhr) {
                $btn.removeClass('btn-disabled').html('Sign In <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>');
                if (xhr.status === 429) {
                    $('#login-throttle-message').text(xhr.responseJSON?.message || 'Too many attempts. Try again later.');
                    $('#login-throttle-alert').removeClass('hidden');
                } else if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    var e = xhr.responseJSON.errors;
                    if (e.email)    $('#email-error').text(e.email[0]).removeClass('hidden');
                    if (e.password) $('#password-error').text(e.password[0]).removeClass('hidden');
                } else {
                    $('#login-error-message').text(xhr.responseJSON?.message || 'Invalid credentials. Please try again.');
                    $('#login-error-alert').removeClass('hidden');
                }
            }
        });
    });
    $('#email, #password').on('keydown', function (e) {
        if (e.key === 'Enter') $('#login-form').trigger('submit');
    });
});
</script>
</body>
</html>
