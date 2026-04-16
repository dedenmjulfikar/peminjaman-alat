@php
    $map = [
        'menunggu' => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-800'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'bg-emerald-100 text-emerald-800'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-800'],
        'selesai' => ['label' => 'Selesai', 'class' => 'bg-green-100 text-green-800'],
    ];
    $row = $map[$status] ?? ['label' => $status, 'class' => 'bg-zinc-100 text-zinc-700'];
@endphp
<span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $row['class'] }}">{{ $row['label'] }}</span>
