<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $produk = Produk::where(function ($query) use ($q) {
            $query->whereAny(['nama_produk', 'stok', 'harga_produk'], 'like', '%' . $q . '%')
                  ->orWhereHas('kategori', function ($query) use ($q) {
                      $query->where('nama_kategori', 'like', '%' . $q . '%');
                  });
        })->paginate(15);

        return view('produk.list', compact('produk', 'q'));
    }

    public function create()
    {
        return view('produk.form');
    }

    public function edit(Produk $produk)
    {
        return view('produk.form', compact('produk'));
    }

    public function store(Request $request)
    {
        $rules = [
            'kategori_produk' => 'required',
            'nama_produk' => 'required',
            'stok' => 'required|numeric|min:1',
            'harga_produk' => 'required|numeric|min:1000',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        $request->validate($rules);

        $input = $request->all();

        if ($request->hasFile('foto_produk')) {
            $file = $request->file('foto_produk');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('produk', $filename, 'public');
            $input['foto_produk'] = $filename;
        }

        Produk::create($input);

        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, Produk $produk)
    {
        $rules = [
            'kategori_produk' => 'required',
            'nama_produk' => 'required',
            'stok' => 'required|numeric|min:1',
            'harga_produk' => 'required|numeric|min:1000',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        $request->validate($rules);

        $input = $request->all();

        if ($request->hasFile('foto_produk')) {
            if (!empty($produk->foto_produk) && Storage::disk('public')->exists('produk/' . $produk->foto_produk)) {
                Storage::disk('public')->delete('produk/' . $produk->foto_produk);
            }

            $file = $request->file('foto_produk');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('produk', $filename, 'public');
            $input['foto_produk'] = $filename;
        }

        $produk->update($input);

        return redirect('/produk')->with('success', 'Produk berhasil diubah');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus');
    }
}