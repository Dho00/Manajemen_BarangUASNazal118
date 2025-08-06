<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Barang;

class TransaksiController extends Controller
{
    public function index()
{
    // Ambil semua transaksi terbaru berdasarkan kolom tanggal
    $transaksis = Transaksi::with('barang')->orderBy('tanggal', 'desc')->get();

    return view('transaksis.index', compact('transaksis'));
}

    public function create()
    {
        $barangs = Barang::all();
        return view('transaksis.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total = $barang->harga * $request->jumlah;

        Transaksi::create([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'total' => $total,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        $barangs = Barang::all();
        return view('transaksis.edit', compact('transaksi', 'barangs'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $total = $barang->harga * $request->jumlah;

        $transaksi->update([
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'total' => $total,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
