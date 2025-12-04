<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Perpustakaan</title>
</head>
<body>
    <h2>Aplikasi Perpustakaan FTIK USM</h2>
    <p>Pilihan menu :</p>
    <ul>
        <li><a href="{{ url('buku') }}">Kelola data buku</a></li>
        <li><a href="{{ url('anggota') }}">Kelola data anggota</a></li>
        <li><a href="{{ url('pinjam') }}">Kelola Transaksi Pinjam</a></li>
    </ul>

    {{-- Tombol Logout --}}
    <a href="{{ url('logout') }}">Logout</a>
</body>
</html>