<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibe Vamp | Login</title>
    <link rel="icon" href="{{ asset('admin/vv/logo-mark.png') }}">
    <link href="{{ asset('admin/assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/vv/admin.css') }}?v=5" rel="stylesheet">
</head>
<body class="vv-login">
    <div class="vv-card">
        <img src="{{ asset('admin/vv/logo-mark.png') }}" alt="Vibe Vamp">
        <h1>Sign in to Vibe Vamp</h1>

        @if(session('error_message'))
            <div class="alert alert-danger">Wrong email or password.</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('log') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" autocomplete="username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Sign in</button>
        </form>
    </div>
</body>
</html>
