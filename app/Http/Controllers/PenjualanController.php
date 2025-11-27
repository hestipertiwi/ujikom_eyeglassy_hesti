<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with('user','pelanggan', 'produk' )->get();
        return view('home.penjualan.index', compact('penjualan'));
    }
    
    public function create()
    {
        return view('home.penjualan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_user' => 'required',
            'id_produk' => 'required',
            'total_sebelum_diskon' => 'required|integer',
            'diskon' => 'required|integer|min:0|max:99',
            'total_setelah_diskon' => 'required|integer',

        ]);

        // Hitung otomatis total setelah diskon
        $totalSebelum = $request->total_sebelum_diskon;
        $diskon = $request->diskon;
        $totalSetelah = $totalSebelum - ($totalSebelum * ($diskon / 100));

        Penjualan::create([
            'tanggal_penjualan' => $request->tanggal_penjualan,
            'id_pelanggan' => $request->id_pelanggan,
            'id_user' => $request->id_user,
            'id_produk' => $request->id_produk,
            'total_sebelum_diskon' => $totalSebelum,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelah,

        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        return view('home.penjualan.edit', compact('penjualan'));
    }

    public function show($id)
{
    // Mengambil data penjualan beserta relasi user, pelanggan, produk
    $penjualan = Penjualan::with(['user', 'pelanggan', 'produk'])->findOrFail($id);

    return view('home.penjualan.show', compact('penjualan'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_user' => 'required',
            'id_produk' => 'required',
            'total_sebelum_diskon' => 'required|integer',
            'diskon' => 'required|integer|min:0|max:99',
            'total_setelah_diskon' => 'required|integer',

        ]);

        $penjualan = Penjualan::findOrFail($id);

        $totalSebelum = $request->total_sebelum_diskon;
        $diskon = $request->diskon;
        $totalSetelah = $totalSebelum - ($totalSebelum * ($diskon / 100));

        $penjualan->update([
            'id_pelanggan' => $request->id_pelanggan,
            'id_user' => $request->id_user,
            'id_produk' => $request->id_produk,
            'total_sebelum_diskon' => $totalSebelum,
            'diskon' => $diskon,
            'total_setelah_diskon' => $totalSetelah,

        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus');
    }

    public function cetakStruk($id)
    {
        $penjualan = Penjualan::with('detailPenjualan.')->findOrFail($id);

        return view('cetakstruk', compact('penjualan'));

    }
}
