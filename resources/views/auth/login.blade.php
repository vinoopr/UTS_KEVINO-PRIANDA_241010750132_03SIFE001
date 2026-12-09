<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    <title>Login administrator · Viznoe Music</title>
</head>
<body class="login">
<main class="panel">
    <a class="wordmark" href="{{ route('home') }}">Viznoe Music</a>
    <h1 class="h3 my-4">Login administrator</h1>
    @if ($errors->any()) <p class="alert alert-danger" role="alert">{{ $errors->first() }}</p> @endif
    <form method="post" action="{{ route('login.store') }}">@csrf
        <label for="email" class="form-label">Email</label>
        <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label for="password" class="form-label">Kata sandi</label>
        <input class="form-control mb-4" id="password" type="password" name="password" autocomplete="current-password" required>
        <button class="btn btn-earth w-100">Masuk</button>
    </form>
</main>
</body>
</html>
