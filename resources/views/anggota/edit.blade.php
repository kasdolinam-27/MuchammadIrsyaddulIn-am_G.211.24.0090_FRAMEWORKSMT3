<!DOCTYPE html>
<html>
<head><title>Edit Anggota</title></head>
<body>
<h1>Edit Anggota</h1>
<form action="{{ url('anggota/save') }}" method="post" accept-charset="utf-8">
@csrf
    {{-- ID_Anggota harus ada untuk mode update --}}
    <input type="hidden" name="id" value="{{ $query->ID_Anggota }}" /> 
    <input type="hidden" name="is_update" value="{{ $is_update }}" />

    NIM : <input type="text" name="nim" value="{{ $query->nim }}" size='15' maxlength='13' required/>
    <br/><br/>
    Nama : <input type="text" name="nama" value="{{ $query->nama }}" size='40' maxlength='30' required/>
    <br/><br/>

    Program Studi :
    <select name="progdi" required>
        @foreach ($optprogdi as $key => $value)
            {{-- Logika untuk memilih opsi berdasarkan data $query yang ada --}}
            <option value="{{ $key }}" {{ $query->progdi == $key ? 'selected' : '' }}>
                {{ $value }}
            </option>
        @endforeach
    </select>

    <br/><br/><input type="submit" name="btn_simpan" value="Simpan Perubahan" />
</form>
<br><br><a href="{{ url('anggota') }}">Kembali ke Daftar Anggota</a>
</body>
</html>