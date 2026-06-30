<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;

class KeuanganController extends Controller
{
    public function index()
    {
        // Total per bulan ini
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $pemasukan = Transaksi::where('tipe', 'pemasukan')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        $pengeluaran = Transaksi::where('tipe', 'pengeluaran')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('jumlah');

        $saldo = $pemasukan - $pengeluaran;

        // Ambil transaksi terbaru
        $transaksi = Transaksi::latest()->take(5)->get();

        return view('admin.keuangan.index', compact('pemasukan', 'pengeluaran', 'saldo', 'transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'unit_usaha' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        Transaksi::create($request->all());

        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan!');
    }
}
