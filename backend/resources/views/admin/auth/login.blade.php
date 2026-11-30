<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <title>Login Admin — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-eco-900 via-eco-700 to-eco-500 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
        <div class="mb-6">
            <img src="{{ asset('images/logo-circle.png') }}" alt="EcoCycle" class="mb-3 h-14 w-14">
            <h1 class="text-2xl font-bold text-slate-900">EcoCycle Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola konten dan memantau analisis.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-eco-500 focus:ring-2 focus:ring-eco-100">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-eco-500 focus:ring-2 focus:ring-eco-100">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                Ingat saya
            </label>
            <button type="submit" class="w-full rounded-lg bg-eco-600 px-4 py-2.5 font-semibold text-white transition hover:bg-eco-700">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
