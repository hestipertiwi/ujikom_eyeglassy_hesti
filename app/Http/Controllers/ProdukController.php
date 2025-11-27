<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('penjualan')->get();
        return view('home.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('home.produk.create');

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');

    }

    public function store(Request $request)
    {
    $request->validate([
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'nama_produk' => 'required',
        'jenis_frame' => 'required',
        'jenis_lensa' => 'required',
        'harga' => 'required|integer',
        'stok' => 'required|integer',
    ]);

    $data = $request->except('gambar');

    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('image'), $filename);

        $data['gambar'] = $filename;
    }

    Produk::create($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('home.produk.edit', compact('produk'));

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');

    }

    public function update(Request $request, $id)
    {
    $produk = Produk::findOrFail($id);

    $data = $request->except('gambar');

    if ($request->hasFile('gambar')) {
        // Hapus gambar lama
        if ($produk->gambar && file_exists(public_path('image/' . $produk->gambar))) {
            unlink(public_path('image/' . $produk->gambar));
        }

        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('image'), $filename);

        $data['gambar'] = $filename;
    }

    $produk->update($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
    }


    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
