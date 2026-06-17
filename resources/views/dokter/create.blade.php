<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Dokter</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background-color: #f8f9fa; padding: 3rem; }
        .card { max-width: 500px; margin: 0 auto; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden; }
        .card-header { background: #198754; color: white; padding: 1rem 1.5rem; margin: 0; }
        .card-body { padding: 1.5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333; }
        .form-control, .form-select { width: 100%; padding: 0.375rem 0.75rem; font-size: 1rem; border: 1px solid #ced4da; border-radius: 4px; box-sizing: border-box; }
        .d-flex { display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem; }
        .btn { padding: 0.375rem 0.75rem; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 1rem; cursor: pointer; }
        .btn-secondary { background: #6c757d; color: white; border: none; }
        .btn-success { background: #198754; color: white; border: none; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header"><h4>Tambah Data Dokter</h4></div>
        <div class="card-body">
            <form action="{{ url('/simpan') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Dokter</label>
                    <input type="text" name="nama_dokter" class="form-control" value="{{ old('nama_dokter') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">No Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bidang Spesialis (Relasi)</label>
                    <select name="id_spesialis" class="form-select" required>
                        <option value="">-- Pilih Spesialis --</option>
                        @foreach($spesialis as $s)
                            <option value="{{ $s->id_spesialis }}">{{ $s->nama_spesialis }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex">
                    <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
