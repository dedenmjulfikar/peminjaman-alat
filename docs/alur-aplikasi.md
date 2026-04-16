# Analisis Codebase dan Flowchart Aplikasi

## Ringkasan

Aplikasi ini adalah sistem peminjaman alat berbasis Laravel dengan 3 peran utama:

- `admin`
- `petugas`
- `peminjam`

Arsitektur utamanya memakai pola standar Laravel:

- `routes/web.php` sebagai pintu masuk alur HTTP
- `app/Http/Controllers/*` untuk logika per role
- `app/Models/*` untuk relasi data domain
- `app/Services/PeminjamanFlowService.php` untuk logika bisnis inti peminjaman dan pengembalian
- `app/Services/ActivityLogger.php` untuk pencatatan aktivitas pengguna
- `resources/views/*` untuk tampilan Blade

## Modul Utama

### 1. Autentikasi dan Otorisasi

- Login dan logout ditangani oleh `App\Http\Controllers\Auth\LoginController`
- Setelah login, user diarahkan ke dashboard berdasarkan `role`
- Middleware `EnsureRole` membatasi akses route per role

### 2. Master Data

Dikelola oleh `admin`:

- `UserController` untuk kelola pengguna
- `KategoriController` untuk kelola kategori alat
- `AlatController` untuk kelola data alat

### 3. Peminjaman

Dipakai oleh semua role dengan hak akses berbeda:

- `peminjam` mengajukan peminjaman
- `admin` dan `petugas` dapat membuat, mengubah, menghapus, menyetujui, atau menolak
- perubahan status penting dipusatkan di `PeminjamanFlowService`

Status utama peminjaman:

- `menunggu`
- `disetujui`
- `ditolak`
- `selesai`

### 4. Pengembalian

- Bisa dicatat oleh `peminjam`, `admin`, atau `petugas`
- Hanya peminjaman dengan status `disetujui` yang bisa dikembalikan
- Saat pengembalian dicatat:
  - sistem menghitung denda
  - stok alat dikembalikan
  - status peminjaman diubah menjadi `selesai`

### 5. Laporan dan Audit

- `petugas` memiliki modul laporan
- `admin` memiliki akses ke log aktivitas
- semua aksi penting dicatat di tabel `activity_logs`

## Relasi Data Inti

- `User` memiliki banyak `Peminjaman`
- `Kategori` memiliki banyak `Alat`
- `Alat` memiliki banyak `Peminjaman`
- `Peminjaman` milik satu `User`
- `Peminjaman` milik satu `Alat`
- `Peminjaman` memiliki satu `Pengembalian`
- `Pengembalian` milik satu `Peminjaman`
- `ActivityLog` opsional terkait ke `User`

## Catatan Implementasi Penting

- Persetujuan peminjaman memakai transaksi database dan `lockForUpdate()`
- Stok alat hanya dikurangi saat peminjaman benar-benar `disetujui`
- Penolakan tidak mengubah stok
- Pengembalian mengembalikan stok dan menghitung denda dari `config/peminjaman.php`
- `admin` dan `petugas` punya alur operasional yang hampir sama untuk peminjaman dan pengembalian
- `peminjam` hanya mengakses data miliknya sendiri

## Flowchart Umum Aplikasi

```mermaid
flowchart TD
    A[Pengguna membuka aplikasi] --> B{Sudah login?}
    B -- Tidak --> C[Halaman landing]
    C --> D[Halaman login]
    D --> E{Kredensial valid?}
    E -- Tidak --> D
    E -- Ya --> F[Session dibuat]
    B -- Ya --> F

    F --> G{Role user}
    G -- Admin --> H[Dashboard Admin]
    G -- Petugas --> I[Dashboard Petugas]
    G -- Peminjam --> J[Dashboard Peminjam]

    H --> H1[Kelola pengguna]
    H --> H2[Kelola kategori]
    H --> H3[Kelola alat]
    H --> H4[Kelola peminjaman]
    H --> H5[Kelola pengembalian]
    H --> H6[Lihat activity log]

    I --> I1[Kelola peminjaman]
    I --> I2[Kelola pengembalian]
    I --> I3[Lihat laporan]

    J --> J1[Lihat daftar alat]
    J --> J2[Ajukan peminjaman]
    J --> J3[Lihat riwayat peminjaman]
    J --> J4[Ajukan pengembalian]

    H1 --> Z[Activity log dicatat]
    H2 --> Z
    H3 --> Z
    H4 --> Z
    H5 --> Z
    I1 --> Z
    I2 --> Z
    J2 --> Z
    J4 --> Z
```

## Flowchart Alur Peminjaman

```mermaid
flowchart TD
    A[Peminjam memilih alat] --> B[Isi form peminjaman]
    B --> C[Validasi input]
    C --> D{Stok cukup saat pengajuan?}
    D -- Tidak --> E[Pengajuan ditolak di form]
    D -- Ya --> F[Buat data peminjaman]
    F --> G[Status = menunggu]
    G --> H[Catat activity log]
    H --> I[Menunggu review admin/petugas]

    I --> J{Diproses admin/petugas}
    J -- Tolak --> K[Status = ditolak]
    K --> L[Catat activity log]

    J -- Setujui --> M[Lock data peminjaman dan alat]
    M --> N{Stok masih cukup?}
    N -- Tidak --> O[Gagal approve]
    N -- Ya --> P[Kurangi stok alat]
    P --> Q[Status = disetujui]
    Q --> R[Simpan diproses_oleh dan disetujui_at]
    R --> S[Catat activity log]
```

## Flowchart Alur Pengembalian

```mermaid
flowchart TD
    A[User/Admin/Petugas membuka form pengembalian] --> B[Pilih peminjaman]
    B --> C[Isi tanggal kembali dan kondisi alat]
    C --> D[Validasi input]
    D --> E[Load peminjaman dengan lock]
    E --> F{Status peminjaman = disetujui?}
    F -- Tidak --> G[Pengembalian ditolak]
    F -- Ya --> H{Sudah ada pengembalian?}
    H -- Ya --> G
    H -- Tidak --> I[Hitung denda]
    I --> J[Buat data pengembalian]
    J --> K[Tambah stok alat]
    K --> L[Ubah status peminjaman = selesai]
    L --> M[Catat activity log]
```

## Flowchart Status Peminjaman

```mermaid
stateDiagram-v2
    [*] --> menunggu
    menunggu --> disetujui: approve
    menunggu --> ditolak: reject
    disetujui --> selesai: recordPengembalian
    selesai --> disetujui: hapus pengembalian
```

## Flowchart Relasi Role dan Hak Akses

```mermaid
flowchart LR
    A[Role User] --> B[Admin]
    A --> C[Petugas]
    A --> D[Peminjam]

    B --> B1[Kelola pengguna]
    B --> B2[Kelola kategori]
    B --> B3[Kelola alat]
    B --> B4[Kelola peminjaman]
    B --> B5[Kelola pengembalian]
    B --> B6[Lihat log aktivitas]

    C --> C1[Kelola peminjaman]
    C --> C2[Kelola pengembalian]
    C --> C3[Lihat dan cetak laporan]

    D --> D1[Lihat alat]
    D --> D2[Ajukan peminjaman]
    D --> D3[Lihat peminjaman sendiri]
    D --> D4[Ajukan pengembalian sendiri]
```

## Alur Teknis Back-end

```mermaid
flowchart TD
    A[HTTP Request] --> B[Route web.php]
    B --> C[Middleware auth]
    C --> D[Middleware role]
    D --> E[Controller sesuai role]
    E --> F{Butuh logika bisnis inti?}
    F -- Ya --> G[PeminjamanFlowService]
    F -- Tidak --> H[Eloquent Model]
    G --> H
    H --> I[Database MySQL]
    E --> J[ActivityLogger]
    J --> I
    E --> K[Blade View Response]
```

## Ringkasan Alur Bisnis

1. User login lalu diarahkan ke dashboard sesuai role.
2. Peminjam melihat alat dan membuat pengajuan peminjaman.
3. Admin atau petugas meninjau pengajuan lalu menyetujui atau menolak.
4. Jika disetujui, stok alat berkurang.
5. Saat alat dikembalikan, sistem menghitung denda, menambah stok, dan menandai peminjaman selesai.
6. Aktivitas penting dicatat untuk audit.

## File Referensi Utama

- `routes/web.php`
- `app/Http/Middleware/EnsureRole.php`
- `app/Http/Controllers/Auth/LoginController.php`
- `app/Http/Controllers/Admin/*`
- `app/Http/Controllers/Petugas/*`
- `app/Http/Controllers/Peminjam/*`
- `app/Services/PeminjamanFlowService.php`
- `app/Services/ActivityLogger.php`
- `app/Support/DendaCalculator.php`
- `app/Models/*`
- `database/migrations/2026_04_13_100001_create_peminjaman_domain_tables.php`

