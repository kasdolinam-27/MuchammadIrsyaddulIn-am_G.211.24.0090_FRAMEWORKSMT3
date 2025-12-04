<h2> Daftar Transaksi Pinjam</h2>
<a href="{{ url('pinjam/add') }}">Tambah Transaksi</a>

@if (session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<table border="1" cellpadding="7">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($data as $row)
            <tr>
                <td>{{ $row->ID_Pinjam }}</td>
                <td>{{ $row->NamaAnggota }}</td>
                <td>{{ $row->JudulBuku }}</td>
                <td>{{ $row->tgl_pinjam }}</td>
                <td>
                    <a href="{{ url('/pinjam/edit/' . $row->ID_Pinjam) }}">Edit</a> |
                    <a href="{{ url('/pinjam/delete/' . $row->ID_Pinjam) }}" onclick="return confirm('Hapus data?')">Hapus</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Tidak ada data</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div>
    {{ $data->links() }}
</div>
