@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($pelanggan) ? 'Edit Pelanggan' : 'Tambah Pelanggan' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4" style="max-width: 600px;">
    <h3>{{ isset($pelanggan) ? 'Ubah' : 'Tambah' }} Pelanggan</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($pelanggan) ? url('/pelanggan/' . $pelanggan->id) : url('/pelanggan') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($pelanggan))
            @method('PUT')
        @endif

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Nama Lengkap</label>
            <div class="col-sm-9">
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap" value="{{ old('nama_lengkap', $pelanggan->nama_lengkap ?? '') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-9">
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">- Pilih Jenis Kelamin -</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $pelanggan->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $pelanggan->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">No HP</label>
            <div class="col-sm-9">
                <input type="text" name="nomor_hp" class="form-control" placeholder="No HP" value="{{ old('nomor_hp', $pelanggan->nomor_hp ?? '') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Email</label>
            <div class="col-sm-9">
                <input type="email" name="alamat_email" class="form-control" placeholder="Email" value="{{ old('alamat_email', $pelanggan->alamat_email ?? '') }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Foto Pelanggan</label>
            <div class="col-sm-9">
                <input type="file" name="foto_pelanggan" class="form-control" accept="image/*">
                @if(isset($pelanggan) && !empty($pelanggan->foto_pelanggan))
                    <small class="text-muted d-block mt-2">Foto saat ini:</small>
                    <img src="{{ Storage::url($pelanggan->foto_pelanggan) }}" width="100" class="mt-2">
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-sm-9 offset-sm-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('pelanggan') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
</div>

</body>
</html>