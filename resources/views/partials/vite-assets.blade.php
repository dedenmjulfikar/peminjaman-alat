@if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    {{-- Tanpa build Vite / dev server: gunakan Tailwind CDN agar halaman tidak error --}}
    <script src="https://cdn.tailwindcss.com"></script>
@endif
