<?php

namespace App\Http\Controllers;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
{
     $barangs = \App\Models\Barang::all();
    return view('barangs.index', compact('barangs'));

}

    public function create()
    {
        return view('barangs.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'kategori' => 'required|string|max:100',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = $request->only(['nama', 'kategori', 'harga', 'stok']);

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('gambar_barangs', 'public');
    }

    Barang::create($data);

    return redirect()->route('barangs.index')->with('success', 'Barang berhasil ditambahkan.');
}


    public function edit(Barang $barang)
{
    return view('barangs.edit', compact('barang'));
}

public function update(Request $request, Barang $barang)
{
    $request->validate([
        'nama' => 'required',
        'kategori' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = $request->only(['nama', 'kategori', 'harga', 'stok']);

    if ($request->hasFile('gambar')) {
        // Ganti gambar
        $data['gambar'] = $request->file('gambar')->store('gambar_barangs', 'public');
    }

    $barang->update($data);

    return redirect()->route('barangs.index')->with('success', 'Barang berhasil diperbarui');
}

public function destroy(Barang $barang)
{
    // Optional: hapus gambar dari storage
    if ($barang->gambar && \Storage::disk('public')->exists($barang->gambar)) {
        \Storage::disk('public')->delete($barang->gambar);
    }

    $barang->delete();

    return redirect()->route('barangs.index')->with('success', 'Barang berhasil dihapus');
}
}