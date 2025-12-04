<!DOCTYPE html>
<html>
<head>
    <title>Daftar Anggota</title>
</head>
<body>

    <a href="{{ url('anggota/add') }}">Tambah Anggota</a>

    <table border="1" cellpadding="5">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Program Studi</th>
            <th>Aksi</th>
        </tr>

        @php $no = 1; @endphp

        @foreach($query as $row)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $row->nim }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $optprogdi[$row->progdi] ?? $row->progdi }}</td>
            <td>
                <a href="{{ url('anggota/edit/'.$row->ID_Anggota) }}">Edit</a>
                <a href="{{ url('anggota/delete/'.$row->ID_Anggota) }}"
                   onclick="return confirm('Hapus {{ $row->nama }} ?')">Delete</a>
            </td>
        </tr>
        @endforeach
    </table>

    <br>
    {{ $query->links() }}

</body>
</html>
    