<!DOCTYPE html>

<html>
<head><title>Daftar Buku</title></head>
<body>
<h1>Daftar Buku</h1>
<a href="{{ url('buku/add') }}">Tambah Buku</a>





<table border='1'>
<thead>
<tr>
<th>No</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Kategori</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
@forelse ($query as $no => $row)
<tr>
<td>{{ $no + 1 }}</td>
<td>{{ $row->Judul }}</td>
<td>{{ $row->Pengarang }}</td>
{{-- Pastikan Kategori ini memiliki key yang valid, jika tidak, bisa error --}}
<td>{{ $optkategori[$row->Kategori] ?? $row->Kategori }}</td>
<td>
<a href="{{ url('buku/edit/'.$row->ID_Buku) }}">Edit</a>
<a href="{{ url('buku/delete/'.$row->ID_Buku) }}"
onclick="return confirm('Yakin?')">Delete</a>
</td>
</tr>
@empty
<tr>
<td colspan="5">Belum ada data.</td>
</tr>
@endforelse
</tbody>
</table>
<p>{{ $query->links() }} </p>
</body>
</html>