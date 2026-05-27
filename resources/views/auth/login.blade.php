<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Yatika Corp DMS</title>
    @vite(['resources/css/app.css'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-sm">
        <div class="text-center mb-6">
            <h1 class="text-xl font-bold text-gray-900">Yatika Corp DMS</h1>
            <p class="text-sm text-gray-500 mt-1">Sistem Manajemen Dokumen</p>
        </div>

        <form id="login-form" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="login-email" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required autofocus>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="login-password" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
            </div>
            <button type="submit" id="login-btn" class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                Login
            </button>
        </form>
    </div>

    <script>
    $(document).ready(function() {
        $('#login-form').on('submit', function(e) {
            e.preventDefault();
            $('#login-btn').prop('disabled', true).text('Logging in...');

            $.ajax({
                url: '{{ route("auth.login") }}',
                method: 'POST',
                data: { email: $('#login-email').val(), password: $('#login-password').val() },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    window.location.href = '/';
                },
                error: function(xhr) {
                    $('#login-btn').prop('disabled', false).text('Login');
                    let msg = 'Login gagal.';
                    if (xhr.status === 429) msg = xhr.responseJSON?.message || 'Terlalu banyak percobaan. Coba lagi nanti.';
                    else if (xhr.status === 401) msg = 'Email atau password salah.';
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 5000 });
                }
            });
        });
    });
    </script>
</body>
</html>
