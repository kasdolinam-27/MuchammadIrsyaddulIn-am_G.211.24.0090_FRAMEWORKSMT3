@extends('layouts.app')

@section('content')

<h2>✏ Edit Transaksi Pinjam</h2>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>❗ Terjadi kesalahan</strong>
        <ul>
            @foreach ($errors->all() as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form action="{{ url('pinjam/update/' . $data->ID_Pinjam) }}" method="POST">
    @csrf

    {{-- ANGGOTA --}}
    <div class="form-group mt-3">
        <label>Nama Anggota</label>
        <select name="ID_Anggota" class="form-control">
            <option value="">-- Pilih Anggota --</option>

            @foreach ($list_anggota as $id => $nama)
                <option value="{{ $id }}"
                    {{ old('ID_Anggota', $data->ID_Anggota) == $id ? 'selected' : '' }}>
                    {{ $nama }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- BUKU --}}
    <div class="form-group mt-3">
        <label>Judul Buku</label>
        <select name="ID_Buku" class="form-control">
            <option value="">-- Pilih Buku --</option>

            @foreach ($list_buku as $item)
                <option value="{{ $item->ID_Buku }}"
                    {{ old('ID_Buku', $data->ID_Buku) == $item->ID_Buku ? 'selected' : '' }}>
                    {{ $item->Judul }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- TANGGAL PINJAM --}}
    <div class="form-group mt-3">
        <label>Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" class="form-control"
               value="{{ old('tgl_pinjam', $data->tgl_pinjam) }}">
    </div>

    {{-- TANGGAL KEMBALI --}}
    <div class="form-group mt-3">
        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" class="form-control"
               value="{{ old('tgl_kembali', $data->tgl_kembali) }}">
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">💾 Update</button>
        <a href="{{ url('pinjam') }}" class="btn btn-secondary">⬅ Kembali</a>
    </div>

</form>

@endsection
