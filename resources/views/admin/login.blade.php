<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — NexusGrow Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-login-body">
    <div class="login-card">
        <div class="login-logo">
            <span class="logo-mark">N</span>
            <span>NexusGrow <em>Admin</em></span>
        </div>
        <h2>Sign In</h2>

        @if(session('error'))
            <div class="admin-alert admin-alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="admin-alert admin-alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@nexusgrow.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••••">
            </div>
            <button type="submit" class="btn-login">Sign In <i class="fas fa-arrow-right"></i></button>
        </form>
        <p class="login-back"><a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Back to website</a></p>
    </div>
</body>
</html>
