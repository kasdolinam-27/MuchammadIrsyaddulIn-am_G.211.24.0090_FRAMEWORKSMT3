<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    {{-- Sedikit CSS untuk meningkatkan tampilan --}}
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: inline-block; width: 100px; font-weight: bold; }
        .form-group input[type="text"], .form-group select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 300px; }
        .error-container { color: #a94442; background-color: #f2dede; border: 1px solid #ebccd1; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        .error-container ul { margin: 0; padding-left: 20px; }
        .btn-simpan { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-simpan:hover { background-color: #0056b3; }
        .kembali { display: block; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Tambah Buku</h1>

    {{-- Menampilkan Error Validasi --}}
    @if ($errors->any())
        <div class="error-container">
            <h3>Terdapat Kesalahan Input:</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('buku/save') }}" method="post" accept-charset="utf-8">
        @csrf

        {{-- Hidden fields: Gunakan nama variabel yang jelas dan konsisten (misalnya $buku->id jika ada) --}}
        <input type="hidden" name="id" value="{{ $buku->id ?? '' }}" /> 
        <input type="hidden" name="is_update" value="{{ $is_update ?? 0 }}" /> 

        {{-- Input Judul --}}
        <div class="form-group">
            <label for="judul">Judul:</label> 
            <input type="text" id="judul" name="Judul" value="{{ old('Judul', $buku->Judul ?? '') }}" size="50" maxlength="100" />
        </div>

        {{-- Input Pengarang --}}
        <div class="form-group">
            <label for="pengarang">Pengarang:</label> 
            <input type="text" id="pengarang" name="Pengarang" value="{{ old('Pengarang', $buku->Pengarang ?? '') }}" size="50" maxlength="150" />
        </div>

        {{-- Select Kategori --}}
        <div class="form-group">
            <label for="kategori">Kategori:</label> 
            <select id="kategori" name="Kategori">
                <option value="" disabled selected>-- Pilih Kategori --</option>
                @foreach ($optkategori as $key => $value)
                    <option value="{{ $key }}" {{ old('Kategori') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tombol Simpan --}}
        <div class="form-group">
            <input type="submit" name="btn_simpan" value="Simpan" class="btn-simpan" />
        </div>
    </form>

    <a href="{{ url('buku') }}" class="kembali">Kembali</a>
</body>
</html>