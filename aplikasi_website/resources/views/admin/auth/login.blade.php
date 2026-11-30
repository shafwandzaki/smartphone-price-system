<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-ink-950 px-6">
    <div class="w-full max-w-sm">
        <p class="text-center text-2xl font-bold tracking-tight text-white">Re<span class="text-accent-400">sale</span> <span class="text-sm font-medium text-slate-500">Admin</span></p>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-8 rounded-2xl border border-white/5 bg-ink-800/80 p-7">
            @csrf
            <h1 class="text-lg font-semibold text-white">Masuk ke panel admin</h1>

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <label class="mt-5 block text-xs font-medium text-slate-300" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="mt-2 w-full rounded-lg border border-white/10 bg-ink-900 px-4 py-3 text-sm text-white focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400 bg-amber-700">

            <label class="mt-4 block text-xs font-medium text-slate-300" for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="mt-2 w-full rounded-lg border border-white/10 bg-ink-900 px-4 py-3 text-sm text-white focus:border-accent-400 focus:outline-none focus:ring-1 focus:ring-accent-400 bg-amber-700">

            <label class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                <input type="checkbox" name="remember" class="size-4 rounded border-white/20 bg-ink-900"> Ingat saya
            </label>

            <button type="submit" class="mt-6 w-full rounded-full bg-linear-to-b from-accent-400 to-accent-500 px-6 py-3 text-sm font-semibold text-ink-950 shadow-lg shadow-accent-500/25 transition hover:brightness-110">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500"><a href="{{ url('/') }}" class="hover:text-slate-300">&larr; Kembali ke situs</a></p>
    </div>
</body>
</html>