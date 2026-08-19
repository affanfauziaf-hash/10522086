<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h3>Daftar Produk</h3>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="row">
        <div class="col-lg-4 mb-2">
           <form action="" method="GET" role="search">
               <div class="input-group">
                   <input type="text" class="form-control" name="q" placeholder="Cari" value="{{ @$q }}">
               </div>
           </form>
        </div>
        <div class="col-lg-8 text-end mb-2">
          <a href="{{ url('produk/create') }}" class="btn btn-primary">Tambah</a>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto Produk</th>
                <th>Kategori Produk</th>
                <th>Nama Produk</th>
                <th>Stok</th>
                <th>Harga Produk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produk as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if($item->foto_produk)
                        <img src="{{ Storage::url('produk/' . $item->foto_produk) }}" alt="Foto" width="60">
                    @else
                        <span class="text-muted">Tidak ada foto</span>
                    @endif
                </td>

                <td>{{ $item->kategori_produk }}</td>
                <td>{{ $item->nama_produk }}</td>
                <td>{{ $item->stok }}</td>
                <td>Rp {{ number_format($item->harga_produk, 0, ',', '.') }}</td>

                <td>
                    <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $produk->links('pagination::bootstrap-5') }}
</div>

<script src="https://code.jquery.com/jquery-3.6.4.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(() => {
        $("body").on("click", ".formDelete", (el) => {
            el.preventDefault();

            Swal.fire({
                title: 'Perhatian',
                text: "Apakah anda yakin ingin menghapus data ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) $(el.currentTarget).submit();
            })
        })
    })
</script>
</body>
</html>