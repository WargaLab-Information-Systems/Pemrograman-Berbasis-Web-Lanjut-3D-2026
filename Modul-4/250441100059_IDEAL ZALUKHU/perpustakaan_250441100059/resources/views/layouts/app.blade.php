<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Perpustakaan Digital')</title>

    @vite('resources/css/app.css')

    
<style>
    /* Border untuk tabel */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th,
    table td {
        border: 1px solid #cbd5e1;
        padding: 10px;
        text-align: left;
    }

    /* Warna judul kolom */
    table th {
        background-color: #e8eef8;
        color: #1e3a5f;
    }

    /* Warna baris selang-seling */
    table tbody tr:nth-child(even) {
        background-color: #f8fafc;
    }

    /* Efek saat kursor diarahkan ke baris */
    table tbody tr:hover {
        background-color: #eef4ff;
    }

    .btn-ubah {
        background-color: #16a34a;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 5px;
    }

    .btn-ubah:hover {
        background-color: #15803d;
    }

    /* Tombol Hapus berwarna merah */
    .btn-hapus {
        background-color: #dc2626;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 5px;
        cursor: pointer;
    }

    .btn-hapus:hover {
        background-color: #b91c1c;
    }

    /* Garis pemisah pada form */
    #form-tambah-buku {
        border: 1px solid #cbd5e1;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        background-color: white;
    }

    #form-tambah-buku div {
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    #form-tambah-buku label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
    }

    #form-tambah-buku input {
        width: 100%;
        box-sizing: border-box;
        padding: 9px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
    }

    #form-tambah-buku button {
        padding: 9px 14px;
        border-radius: 5px;
        cursor: pointer;
    }
</style>

</head>

<body>

    <header>
        <div class="header-content">
            <img src="{{ asset('images/logo_perpus.webp') }}" alt="Logo perpustakaan">
        
            <div>
                <h1>Perpustakaan Digital</h1>
            <p>Sistem Informasi Buku</p>
            </div>
            
        </div>

    </header>

    <nav>
        <a href="{{ route('home') }}">Beranda</a> 
        <a href="{{ route('buku.index') }}">Daftar Buku</a>
    </nav>

    <hr>

    <main>
        @yield('content')
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 Perpustakaan Digital</p>
    </footer>

</body>
</html>