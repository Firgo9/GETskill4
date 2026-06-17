<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Dokter</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-warning"><h4>Edit Data Dokter</h4></div>
            <div class="card-body">
                <form action="{{ url('/update/'.$dokter->id_dokter) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Dokter</label>
                        <input type="text" name="nama_dokter" class="form-control" value="{{ $dokter->nama_dokter }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Telepon</label>
                        <input type="text" name="telepon" class="form-control" value="{{ $dokter->telepon }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bidang Spesialis (Relasi)</label>
                        <select name="id_spesialis" class="form-select" required>
                            @foreach($spesialis as $s)
                                <option value="{{ $s->id_spesialis }}" {{ $dokter->id_spesialis == $s->id_spesialis ? 'selected' : '' }}>
                                    {{ $s->nama_spesialis }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
