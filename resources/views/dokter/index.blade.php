<h1>Data Dokter</h1>

<a href="/dokter/create">Tambah Dokter</a>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama Dokter</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    @foreach ($dokter as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->nama_dokter }}</td>
        <td>{{ $item->foto }}</td>
        <td>
            <a href="/dokter/{{ $item->id }}/edit">Edit</a>

            <form action="/dokter/{{ $item->id }}" method="POST">
                @csrf
                @method('DELETE')

                <button type="submit">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>