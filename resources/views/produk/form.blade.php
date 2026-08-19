@php use Illuminate\Support\Facades\Storage; @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>{{ isset($produk) ? 'Ubah' : 'Tambah' }} Produk</h3>
    <div class="row">
        <div class="col-lg-12">
            <form action="{{ isset($produk) ? url('/produk/' . $produk->id) : url('/produk') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3 row">
                    <label for="kategori_produk" class="col-sm-2 col-form-label">Kategori Produk</label>
                    <div class="col-sm-5">
                        <select name="kategori_produk" id="kategori_produk" class="form-control" required>
                            <option value="">- Pilih Kategori Produk -</option>
                            <option value="Sepatu" {{ old('kategori_produk', $produk->kategori_produk ?? '') == 'Sepatu' ? 'selected' : '' }}>Sepatu</option>
                            <option value="Baju" {{ old('kategori_produk', $produk->kategori_produk ?? '') == 'Baju' ? 'selected' : '' }}>Baju</option>
                            <option value="Celana" {{ old('kategori_produk', $produk->kategori_produk ?? '') == 'Celana' ? 'selected' : '' }}>Celana</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="nama_produk" class="col-sm-2 col-form-label">Nama Produk</label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control" name="nama_produk" id="nama_produk" placeholder="Nama Produk" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="stok" class="col-sm-2 col-form-label">Stok</label>
                    <div class="col-sm-5">
                        <input type="number" class="form-control" name="stok" id="stok" placeholder="Stok" value="{{ old('stok', $produk->stok ?? '') }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="harga_produk" class="col-sm-2 col-form-label">Harga Produk</label>
                    <div class="col-sm-5">
                        <input type="number" class="form-control" name="harga_produk" id="harga_produk" placeholder="Harga Produk" value="{{ old('harga_produk', $produk->harga_produk ?? '') }}" required>
                    </div>
                </div>

                <div class="mb-3 row">
                    <label for="foto_produk" class="col-sm-2 col-form-label">Foto Produk</label>
                    <div class="col-sm-5">
                        <input type="file" class="form-control" name="foto_produk" id="foto_produk" accept="image/*">
                        @if(isset($produk) && !empty($produk->foto_produk))
                            <small class="text-muted d-block mt-2">Foto saat ini: {{ $produk->foto_produk }}</small>
                            <img src="{{ Storage::url('produk/' . $produk->foto_produk) }}" width="140" class="mt-2" alt="Foto Produk">
                        @endif
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-sm-5 offset-sm-2">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ url('produk') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
                @if(isset($produk))
                    @method('PUT')
                @endif
            </form>
        </div>
    </div>
</div>
</body>
</html>