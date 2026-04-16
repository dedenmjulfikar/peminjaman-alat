@auth
    @php
        $role = auth()->user()->role;
        $roleLabel = match ($role) {
            'admin' => 'Admin',
            'petugas' => 'Petugas',
            default => 'Peminjam',
        };

        $links = match ($role) {
            'admin' => [
                ['label' => 'Dasbor', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
                ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ['label' => 'Kategori', 'route' => 'admin.kategoris.index', 'active' => 'admin.kategoris.*'],
                ['label' => 'Alat', 'route' => 'admin.alats.index', 'active' => 'admin.alats.*'],
                ['label' => 'Peminjaman', 'route' => 'admin.peminjamans.index', 'active' => 'admin.peminjamans.*'],
                ['label' => 'Pengembalian', 'route' => 'admin.pengembalians.index', 'active' => 'admin.pengembalians.*'],
                ['label' => 'Log Aktivitas', 'route' => 'admin.activity-logs.index', 'active' => 'admin.activity-logs.*'],
            ],
            'petugas' => [
                ['label' => 'Dasbor', 'route' => 'petugas.dashboard', 'active' => 'petugas.dashboard'],
                ['label' => 'Peminjaman', 'route' => 'petugas.peminjamans.index', 'active' => 'petugas.peminjamans.*'],
                ['label' => 'Pengembalian', 'route' => 'petugas.pengembalians.index', 'active' => 'petugas.pengembalians.*'],
                ['label' => 'Laporan', 'route' => 'petugas.laporan.index', 'active' => 'petugas.laporan.*'],
            ],
            default => [
                ['label' => 'Dasbor', 'route' => 'peminjam.dashboard', 'active' => 'peminjam.dashboard'],
                ['label' => 'Daftar Alat', 'route' => 'peminjam.alats.index', 'active' => 'peminjam.alats.*'],
                ['label' => 'Peminjaman Saya', 'route' => 'peminjam.peminjamans.index', 'active' => 'peminjam.peminjamans.*'],
                ['label' => 'Pengembalian', 'route' => 'peminjam.pengembalians.create', 'active' => 'peminjam.pengembalians.*'],
            ],
        };
    @endphp

    <header class="sticky top-0 z-40 border-b border-white/70 bg-white/70 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sky-600 text-sm font-semibold tracking-tight text-white shadow-lg shadow-sky-200">
                        PA
                    </a>
                    <div>
                        <a href="{{ route('dashboard') }}" class="text-base font-semibold tracking-tight text-zinc-950">
                            {{ config('app.name') }}
                        </a>
                        <p class="text-xs text-zinc-500">Sistem peminjaman alat yang lebih rapi dan mudah dipakai.</p>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 rounded-2xl border border-zinc-200/80 bg-white/80 px-4 py-3 shadow-sm">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-[0.2em] text-sky-700">{{ $roleLabel }}</p>
                        <p class="text-sm font-semibold text-zinc-900">{{ auth()->user()->name }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-zinc-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <nav class="flex gap-2 overflow-x-auto pb-1 text-sm">
                @foreach($links as $link)
                    @php($active = request()->routeIs($link['active']))
                    <a
                        href="{{ route($link['route']) }}"
                        @class([
                            'whitespace-nowrap rounded-xl px-4 py-2.5 font-medium transition',
                            'bg-sky-600 text-white shadow-lg shadow-sky-200' => $active,
                            'border border-zinc-200/80 bg-white/85 text-zinc-600 hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700' => ! $active,
                        ])
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>
@endauth
