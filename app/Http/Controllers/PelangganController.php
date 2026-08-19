<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $pelanggan = Pelanggan::where(function ($query) use ($q) {
            $query->where('nama_lengkap', 'like', '%' . $q . '%')
                  ->orWhere('alamat_email', 'like', '%' . $q . '%');
        })->paginate(15);

        return view('pelanggan.list', compact('pelanggan', 'q'));
    }

    public function create()
    {
        return view('pelanggan.form');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.form', compact('pelanggan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'   => 'required',
            'jenis_kelamin'  => 'required',
            'nomor_hp'       => 'required',
            'alamat_email'   => 'required|email',
            'foto_pelanggan' => 'nullable|image|mimes:jpg,jpeg,png|max:8192',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_pelanggan')) {
            $path = $request->file('foto_pelanggan')->store('pelanggan', 'public');
            $data['foto_pelanggan'] = $path;
        }

        Pelanggan::create($data);

        return redirect('/pelanggan')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'nama_lengkap'   => 'required',
            'jenis_kelamin'  => 'required',
            'nomor_hp'       => 'required',
            'alamat_email'   => 'required|email',
            'foto_pelanggan' => 'nullable|image|mimes:jpg,jpeg,png|max:8192',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_pelanggan')) {
            $path = $request->file('foto_pelanggan')->store('pelanggan', 'public');
            $data['foto_pelanggan'] = $path;
        }

        $pelanggan->update($data);

        return redirect('/pelanggan')->with('success', 'Pelanggan berhasil diubah');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $pelanggan->delete();

        return redirect('/pelanggan')->with('success', 'Pelanggan berhasil dihapus');
    }
}