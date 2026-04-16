<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @include('partials.vite-assets')
</head>
<body class="min-h-full bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.12),_transparent_35%),linear-gradient(180deg,_#f8fafc_0%,_#eef4ff_100%)] font-sans text-zinc-900 antialiased">
    @include('partials.nav')
    <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] border border-white/70 bg-white/80 p-4 shadow-[0_24px_80px_-32px_rgba(15,23,42,0.28)] backdrop-blur sm:p-6 lg:p-8">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>
</body>
</html>
