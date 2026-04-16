<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: system-ui, sans-serif; font-size: 12px; color: #18181b; margin: 24px; }
        h1 { font-size: 18px; margin: 0 0 8px; }
        p { margin: 0 0 16px; color: #52525b; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { border: 1px solid #e4e4e7; padding: 6px 8px; text-align: left; }
        th { background: #fafafa; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: #71717a; }
        @media print { body { margin: 12px; } a { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <h1>Laporan Peminjaman Alat</h1>
    <p>Periode: {{ $dari }} — {{ $sampai }} &nbsp;|&nbsp; Total denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>

    <h2 style="font-size:14px;margin:16px 0 8px;">Peminjaman (dicatat)</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Tanggal</th><th>Peminjam</th><th>Alat</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach ($peminjamans as $p)
                <tr>
                    <td>#{{ $p->id }}</td>
                    <td>{{ $p->created_at->format('d/m/Y') }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->alat->nama }}</td>
                    <td>{{ $p->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 style="font-size:14px;margin:16px 0 8px;">Pengembalian</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Tgl kembali</th><th>Peminjam</th><th>Alat</th><th>Denda</th></tr>
        </thead>
        <tbody>
            @foreach ($pengembalians as $pg)
                <tr>
                    <td>#{{ $pg->id }}</td>
                    <td>{{ $pg->tanggal_kembali->format('d/m/Y') }}</td>
                    <td>{{ $pg->peminjaman->user->name }}</td>
                    <td>{{ $pg->peminjaman->alat->nama }}</td>
                    <td>Rp {{ number_format($pg->denda, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
