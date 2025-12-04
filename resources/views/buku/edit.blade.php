<!DOCTYPE html>

<html>
<head><title>Edit Buku</title></head>
<body>
<h1>Edit Buku</h1>
<form action="{{ url('/buku/save') }}" method="post" accept-charset="utf-8">
@csrf

<input type="hidden" name="id" value="{{ $query->ID_Buku }}" />
<input type="hidden" name="is_update" value="{{ $is_update }}" />

Judul : <input type="text" name="Judul" value="{{ old('Judul', $query->Judul) }}" size='50' maxlength='100' />
<br/><br/>
Pengarang : <input type="text" name="Pengarang" value="{{ old('Pengarang', $query->Pengarang) }}" size='50' maxlength='150' />

<br/><br/>
Kategori : <select name="Kategori">
{{-- Variabel diubah menjadi $optkategori (huruf kecil) --}}
@foreach ($optkategori as $key => $value) 
    @php
        // Tentukan kategori yang saat ini terpilih
        $selected_category = old('Kategori', $query->Kategori);
    @endphp
    <option value="{{ $key }}" {{ $selected_category == $key ? 'selected' : '' }}>
        {{ $value }}
    </option>
@endforeach
</select>
<br/><br/>

<input type="submit" name="btn_simpan" value="Simpan" />


</form>




<a href="{{ url('buku') }}">Kembali</a>
</body>
</html>