<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Pelanggan</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <main style="margin-top: 70px">
        <div class="container">
            <h3 class="mb-4 text-center border-bottom fw-bold">Detail Pelanggan</h3>
            <table class="table table-striped">
                <tr>
                    <th style="width: 250px">Nama Lengkap</th>
                    <td>{{ $pelanggan->nama_lengkap }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $pelanggan->jenis_kelamin }}</td>
                </tr>
                <tr>
                    <th>Nomor HP</th>
                    <td>{{ $pelanggan->nomor_hp }}</td>
                </tr>
                <tr>
                    <th>Alamat Email</th>
                    <td>{{ $pelanggan->alamat_email }}</td>
                </tr>
                <tr>
                    <th>Foto</th>
                    <td>
                        @if ($pelanggan->foto_pelanggan)
                            <img src="{{ $pelanggan->foto_pelanggan }}" alt="Foto Pelanggan" width="100"
                                onerror="this.outerHTML='<span>Tidak ada foto</span>'">
                        @else
                            <span>Tidak ada foto</span>
                        @endif
                    </td>
                </tr>
            </table>

            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary mt-3">
                ← Kembali
            </a>

        </div>
    </main>

</body>

</html>
