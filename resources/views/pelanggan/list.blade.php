<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
</head>

<body>

    <div class="container mt-4">

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table" id="table-pelanggan">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto Pelanggan</th>
                    <th>Nama Lengkap</th>
                    <th>Jenis Kelamin</th>
                    <th>Nomor HP</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($result as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($item->foto_pelanggan)
                                <img src="{{ $item->foto_pelanggan }}" alt="Foto Pelanggan" width="100" onerror="this.outerHTML='<div style=\'width: 100px; height: 100px; background-color: #d1d5db; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 14px;\'>Pelanggan</div>'">
                            @else
                                <div style="width: 100px; height: 100px; background-color: #d1d5db; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 14px;">
                                    Pelanggan
                                </div>
                            @endif
                        </td>

                        <td>{{ $item->nama_lengkap }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->nomor_hp }}</td>
                        <td>{{ $item->alamat_email }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('pelanggan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('pelanggan.destroy', $item->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#table-pelanggan').DataTable({
                "pageLength": 15,
                "dom": '<"d-flex justify-content-between align-items-center mb-3"f<"#tambah-btn">>rtip',
                "language": {
                    "search": "",
                    "searchPlaceholder": "Cari"
                }
            });
            $('#tambah-btn').html('<a href="{{ route('pelanggan.create') }}" class="btn btn-primary">Tambah</a>');
            $('.dataTables_filter input').addClass('form-control');
        });
    </script>

</body>

</html>
