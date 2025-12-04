<!DOCTYPE html>
<html>
<head><title>{{ $is_update ? 'Edit Anggota' : 'Tambah Anggota' }}</title></head>
<body>

<h1>{{ $is_update ? 'Edit Anggota' : 'Tambah Anggota Baru' }}</h1>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ url('anggota/save') }}" method="POST">
@csrf

    <input type="hidden" name="is_update" value="{{ $is_update }}" />

    @if($is_update)
        <input type="hidden" name="id" value="{{ $query->ID_Anggota }}">
    @endif

    NIM:
    <input 
        type="text" 
        name="nim"
        value="{{ $is_update ? $query->nim : old('nim') }}"
        required
    >
    <br><br>

    Nama:
    <input 
        type="text" 
        name="nama"
        value="{{ $is_update ? $query->nama : old('nama') }}"
        required
    >
    <br><br>

    Program Studi:
    <select name="progdi" required>
        @foreach ($optprogdi as $key => $value)
            <option 
                value="{{ $key }}"
                @if($is_update)
                    {{ $query->progdi == $key ? 'selected' : '' }}
                @else
                    {{ old('progdi') == $key ? 'selected' : '' }}
                @endif
            >
                {{ $value }}
            </option>
        @endforeach
    </select>

    <br><br>

    <button type="submit">{{ $is_update ? 'Update Anggota' : 'Simpan Anggota' }}</button>
</form>

<br>
<a href="{{ url('anggota') }}">Kembali ke Daftar</a>

</body>
</html>
