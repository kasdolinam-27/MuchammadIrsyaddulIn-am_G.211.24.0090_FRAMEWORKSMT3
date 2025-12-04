@extends('layouts.app')

@section('content')

<h2> Tambah Data Pinjam</h2>

{{-- Tampilkan Error --}}
@if ($errors->any())
    <div style="color:red; margin-bottom: 15px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>⚠️ {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('pinjam/save') }}" method="POST">
    @csrf

    {{-- Dropdown Anggota --}}
    <label>Nama Anggota:</label>
    <select name="ID_Anggota" required>
        <option value="">-- Pilih Anggota --</option>
        @foreach ($list_anggota as $id => $nama)
            <option value="{{ $id }}">{{ $nama }}</option>
        @endforeach
    </select>
    <br><br>

    {{-- Dropdown Buku --}}
    <label>Judul Buku:</label>
    <select name="ID_Buku" required>
        <option value="">-- Pilih Buku --</option>
        @foreach ($list_buku as $b)
            <option value="{{ $b->ID_Buku }}">{{ $b->Judul }}</option>
        @endforeach
    </select>
    <br><br>

    {{-- Tanggal Pinjam --}}
    <label>Tanggal Pinjam:</label>
    <input type="date" name="tgl_pinjam" required>
    <br><br>

    {{-- Tanggal Pinjam --}}
    <label>Tanggal Kembali</label>
    <input type="date" name="tgl_kembali" required>
    <br><br>


    <button type="submit">💾 Simpan</button>
    <a href="{{ url('/pinjam') }}">⬅ Kembali</a>

</form>

@endsection
