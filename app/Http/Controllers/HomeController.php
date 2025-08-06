<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Transaksi;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahBarang = Barang::count();
    $jumlahTransaksi = Transaksi::count();
    $barangs = Barang::orderBy('id', 'desc')->limit(5)->get();
    $transaksis = Transaksi::orderBy('tanggal', 'desc')->limit(5)->get();


    return view('home', compact('jumlahBarang', 'jumlahTransaksi', 'barangs', 'transaksis'));
}}