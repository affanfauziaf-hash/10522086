<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>{{ isset($kategori) ? 'Ubah' : 'Tambah' }} Kategori</h2>

    <form action="{{ isset($kategori) ? url('/kategori/' . $kategori->id) : url('/kategori') }}" method="POST">
        @csrf
        @if(isset($kategori))
            @method('PUT')
        @endif
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ url('kategori') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>