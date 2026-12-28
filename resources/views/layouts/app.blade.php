<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Universitas Negeri Nusantara</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-700 min-h-screen flex flex-col">
<header class="sticky top-0 z-10 bg-blue-950 text-white shadow" x-data="{ open: false }">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
        <a href="/" class="flex items-center gap-2 font-bold">
            <span class="grid place-items-center size-9 rounded-full bg-amber-400 text-blue-950">UN</span>
            Universitas Negeri Nusantara
        </a>
        <button class="md:hidden border border-white/30 rounded px-3 py-1" @click="open = !open">Menu</button>
        <nav class="w-full md:w-auto md:flex md:items-center gap-6 text-sm" :class="open ? 'flex flex-col' : 'hidden'">
            <a href="/" class="hover:text-amber-300">Beranda</a>
            <a href="/#berita" class="hover:text-amber-300">Berita</a>
            <a href="/#prodi" class="hover:text-amber-300">Program Studi</a>
            <a href="/kalender-akademik" class="hover:text-amber-300">Kalender Akademik</a>
            @auth
                <a href="/admin/academic_events" class="hover:text-amber-300">Admin</a>
                <form method="post" action="/logout">@csrf<button class="hover:text-amber-300">Keluar</button></form>
            @else
                <a href="/login" class="rounded-full bg-amber-400 px-4 py-1.5 font-semibold text-blue-950">Login</a>
            @endauth
        </nav>
    </div>
</header>
<main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8 space-y-14">
    @if (session('ok'))<p class="bg-green-100 p-3 rounded-lg">{{ session('ok') }}</p>@endif
    @if ($errors->any())<p class="bg-red-100 p-3 rounded-lg">{{ $errors->first() }}</p>@endif
    @yield('content')
</main>
<footer class="bg-blue-950 text-blue-200 text-center text-sm px-4 py-8">© {{ date('Y') }} Universitas Negeri Nusantara (fiktif)</footer>
</body>
</html>
