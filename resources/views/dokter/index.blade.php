<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Rumah Sakit</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        @if(session('sukses'))
            <div class="alert alert-success">{{ session('sukses') }}</div>
        @endif
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Manajemen Data Dokter (Berelasi)</h4>
                <a href="{{ url('/tambah') }}" class="btn btn-light btn-sm fw-bold">+ Tambah Dokter</a>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Dokter</th>
                            <th>No Telepon</th>
                            <th>Spesialis (Relasi)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokter as $d)
                            <tr>
                                <td>{{ $d->id_dokter }}</td>
                                <td>{{ $d->nama_dokter }}</td>
                                <td>{{ $d->telepon }}</td>
                                <td><span class="badge bg-info text-dark">{{ $d->spesialis->nama_spesialis }}</span></td>
                                <td>
                                    <a href="{{ url('/edit/'.$d->id_dokter) }}" class="btn btn-warning btn-sm fw-bold">Edit</a>
                                    <form action="{{ url('/hapus/'.$d->id_dokter) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data dokter ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data dokter terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
