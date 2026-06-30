<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\UnitUsaha;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // pastikan sudah install dompdf
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Total unit usaha
        $totalUnit = UnitUsaha::count();
        $unitAktif = UnitUsaha::where('status', 'aktif')->count();
        $unitNonaktif = UnitUsaha::where('status', 'nonaktif')->count(); // ✅ Tambahan ini

        // Data keuangan
        $bulanSekarang = now()->translatedFormat('F Y');
        $pemasukanBulanIni = Transaksi::where('tipe', 'pemasukan')
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');
        $pengeluaranBulanIni = Transaksi::where('tipe', 'pengeluaran')
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');
        $totalPendapatan = Transaksi::where('tipe', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Transaksi::where('tipe', 'pengeluaran')->sum('jumlah');
        $saldoKas = $totalPendapatan - $totalPengeluaran;

        // Persentase kenaikan pemasukan
        $pemasukanBulanLalu = Transaksi::where('tipe', 'pemasukan')
            ->whereMonth('tanggal', now()->subMonth()->month)
            ->sum('jumlah');
        $persentaseKenaikan = $pemasukanBulanLalu > 0
            ? round((($pemasukanBulanIni - $pemasukanBulanLalu) / $pemasukanBulanLalu) * 100, 1)
            : 0;

        // Data 6 bulan terakhir
        $bulanLabels = collect(range(0, 5))->map(fn($i) => now()->subMonths(5 - $i)->translatedFormat('M'));

        $grafikPendapatan = collect(range(0, 5))->map(function ($i) {
            return Transaksi::where('tipe', 'pemasukan')
                ->whereMonth('tanggal', now()->subMonths(5 - $i)->month)
                ->sum('jumlah');
        });

        $grafikPengeluaran = collect(range(0, 5))->map(function ($i) {
            return Transaksi::where('tipe', 'pengeluaran')
                ->whereMonth('tanggal', now()->subMonths(5 - $i)->month)
                ->sum('jumlah');
        });

        // Status tiap unit usaha
        $unitUsaha = UnitUsaha::all()->map(function ($unit) {
            $unit->pendapatan_bulan = Transaksi::where('unit_usaha', $unit->nama_unit)
                ->where('tipe', 'pemasukan')
                ->whereMonth('tanggal', now()->month)
                ->sum('jumlah');
            return $unit;
        });

        // Aktivitas terbaru
        $aktivitas = Transaksi::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'unitAktif',
            'unitNonaktif', // ✅ dikirim ke view
            'totalUnit',
            'totalPendapatan',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'persentaseKenaikan',
            'saldoKas',
            'bulanSekarang',
            'grafikPendapatan',
            'grafikPengeluaran',
            'bulanLabels',
            'unitUsaha',
            'aktivitas'
        ));
    }

    public function keuangan()
    {
        $pemasukan = DB::table('transaksi')->where('tipe', 'pemasukan')->sum('jumlah');
        $pengeluaran = DB::table('transaksi')->where('tipe', 'pengeluaran')->sum('jumlah');
        $transaksi = DB::table('transaksi')->orderBy('created_at', 'desc')->limit(10)->get();

        // Hitung saldo bersih
        $saldo = $pemasukan - $pengeluaran;

        // Ambil data unit usaha untuk dropdown
        $unitUsaha = UnitUsaha::all();

        return view('admin.keuangan', compact('pemasukan', 'pengeluaran', 'saldo', 'transaksi', 'unitUsaha'));
    }


    public function storeTransaksi(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:pemasukan,pengeluaran',
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        // Ambil nama unit usaha berdasarkan ID
        $unitUsaha = \App\Models\UnitUsaha::find($request->unit_usaha_id);

        // Simpan ke tabel transaksi (pakai kolom unit_usaha, bukan unit_usaha_id)
        \App\Models\Transaksi::create([
            'tipe' => $request->tipe,
            'unit_usaha' => $unitUsaha->nama_unit, // disimpan dalam bentuk teks
            'tanggal' => $request->tanggal,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.keuangan')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function unitUsaha(Request $request)
    {
        // Ambil kata kunci dari input pencarian
        $search = $request->input('search');

        // Query dasar
        $query = UnitUsaha::query();

        // Jika ada pencarian, tambahkan kondisi LIKE
        if ($search) {
            $query->where('nama_unit', 'like', "%{$search}%")
                ->orWhere('kategori', 'like', "%{$search}%")
                ->orWhere('pimpinan', 'like', "%{$search}%");
        }

        // Ambil data unit usaha (bisa tambahkan paginate kalau mau)
        $unitUsaha = $query->orderBy('created_at', 'desc')->get();

        // Hitung total, aktif, dan tidak aktif
        $totalUnit = UnitUsaha::count();
        $unitAktif = UnitUsaha::where('status', 'aktif')->count();
        $unitNonaktif = UnitUsaha::where('status', 'tidak aktif')->count();

        // Kirim ke view
        return view('admin.unitusaha', compact(
            'unitUsaha',
            'totalUnit',
            'unitAktif',
            'unitNonaktif'
        ));
    }


    public function storeUnitUsaha(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'pimpinan' => 'required|string|max:255',
            'status' => 'required|in:aktif,tidak aktif',
            'pendapatan_bulan' => 'nullable|numeric',
        ]);

        UnitUsaha::create([
            'nama_unit' => $request->nama_unit,
            'kategori' => $request->kategori,
            'pimpinan' => $request->pimpinan,
            'status' => $request->status,
            'pendapatan_bulan' => $request->pendapatan_bulan ?? 0,
        ]);

        return redirect()->route('admin.unitusaha')->with('success', 'Unit usaha berhasil ditambahkan!');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'pimpinan' => 'required|string|max:255',
            'status' => 'required|string',
            'pendapatan_bulan' => 'required|numeric',
        ]);

        $unit = UnitUsaha::findOrFail($id);

        $unit->update([
            'nama_unit' => $request->nama_unit,
            'kategori' => $request->kategori,
            'pimpinan' => $request->pimpinan,
            'status' => $request->status,
            'pendapatan_bulan' => $request->pendapatan_bulan,
        ]);

        return redirect()->route('admin.unitusaha')->with('success', 'Data unit usaha berhasil diperbarui.');
    }


    public function destroyUnitUsaha($id)
    {
        $unit = UnitUsaha::findOrFail($id);
        $unit->delete();

        return redirect()->route('admin.unitusaha')->with('success', 'Unit usaha berhasil dihapus!');
    }



    // ===================== ARSIP & DOKUMEN =====================
    public function arsip()
    {
        $dokumen = Dokumen::latest()->get();

        // Statistik
        $total = $dokumen->count();
        $laporan = Dokumen::where('tipe', 'Laporan')->count();
        $foto = Dokumen::where('tipe', 'Foto')->count();
        $surat = Dokumen::whereIn('tipe', ['Surat', 'MoU'])->count();

        return view('admin.arsip', compact('dokumen', 'total', 'laporan', 'foto', 'surat'));
    }

    public function uploadDokumen(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Maks 10MB
            'tipe' => 'required|string'
        ]);

        $file = $request->file('file');
        $path = $file->store('dokumen', 'public');

        Dokumen::create([
            'nama_file' => $file->getClientOriginalName(),
            'tipe' => $request->tipe,
            'path' => $path,
            'ukuran' => round($file->getSize() / 1024 / 1024, 2) . ' MB',
        ]);

        return back()->with('success', 'Dokumen berhasil diupload!');
    }

    public function downloadDokumen($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        return Storage::disk('public')->download($dokumen->path, $dokumen->nama_file);
    }

    public function deleteDokumen($id)
    {
        $dokumen = Dokumen::findOrFail($id);
        Storage::disk('public')->delete($dokumen->path);
        $dokumen->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
    public function searchDokumen(Request $request)
    {
        $keyword = $request->get('q');

        $dokumen = Dokumen::where('nama_file', 'like', "%{$keyword}%")
            ->orWhere('tipe', 'like', "%{$keyword}%")
            ->latest()
            ->get();

        // Kembalikan HTML tabel baris agar langsung bisa ditampilkan ulang
        $html = '';
        if ($dokumen->count() > 0) {
            foreach ($dokumen as $index => $dok) {
                $html .= '
                <tr class="hover:bg-gray-50">
                    <td class="p-3">' . ($index + 1) . '</td>
                    <td class="p-3">' . $dok->nama_file . '</td>
                    <td class="p-3">' . $dok->tipe . '</td>
                    <td class="p-3">' . $dok->ukuran . '</td>
                    <td class="p-3">' . date('d M Y', strtotime($dok->created_at)) . '</td>
                    <td class="p-3 text-center">
                        <a href="' . route('admin.arsip.download', $dok->id) . '" class="text-blue-600 hover:text-blue-800 font-semibold">
                            <i class="fa fa-download mr-1"></i> Unduh
                        </a>
                        <form action="' . route('admin.arsip.delete', $dok->id) . '" method="POST" class="inline">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" onclick="return confirm(\'Yakin hapus dokumen ini?\')" class="text-red-600 hover:text-red-800 font-semibold ml-3">
                                <i class="fa fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>';
            }
        } else {
            $html .= '<tr><td colspan="6" class="text-center p-4 text-gray-500">Tidak ada dokumen ditemukan</td></tr>';
        }

        return response()->json(['html' => $html]);
    }


    public function laporan(Request $request)
    {
        $periode = $request->get('periode', 'bulan');
        $now = now();

        // Filter tanggal berdasarkan periode
        $queryPemasukan = Transaksi::where('tipe', 'pemasukan');
        $queryPengeluaran = Transaksi::where('tipe', 'pengeluaran');

        if ($periode === 'minggu') {
            $queryPemasukan->whereBetween('tanggal', [$now->startOfWeek(), $now->endOfWeek()]);
            $queryPengeluaran->whereBetween('tanggal', [$now->startOfWeek(), $now->endOfWeek()]);
        } elseif ($periode === 'tahun') {
            $queryPemasukan->whereYear('tanggal', $now->year);
            $queryPengeluaran->whereYear('tanggal', $now->year);
        } else {
            // default bulan ini
            $queryPemasukan->whereMonth('tanggal', $now->month);
            $queryPengeluaran->whereMonth('tanggal', $now->month);
        }

        $totalPendapatan = $queryPemasukan->sum('jumlah');
        $totalPengeluaran = $queryPengeluaran->sum('jumlah');
        $labaBersih = $totalPendapatan - $totalPengeluaran;

        // --- Pertumbuhan ---
        $pemasukanBulanLalu = Transaksi::where('tipe', 'pemasukan')
            ->whereMonth('tanggal', $now->copy()->subMonth()->month)
            ->sum('jumlah');
        $persentaseKenaikan = $pemasukanBulanLalu > 0
            ? round((($totalPendapatan - $pemasukanBulanLalu) / $pemasukanBulanLalu) * 100, 1)
            : 0;

        // --- Perbandingan antar unit usaha (sinkron database) ---
        $unitUsaha = UnitUsaha::pluck('nama_unit');
        $dataUnit = [];

        foreach ($unitUsaha as $unit) {
            $pendapatan = Transaksi::where('unit_usaha', $unit)
                ->where('tipe', 'pemasukan')
                ->whereMonth('tanggal', $now->month)
                ->sum('jumlah');

            $pengeluaran = Transaksi::where('unit_usaha', $unit)
                ->where('tipe', 'pengeluaran')
                ->whereMonth('tanggal', $now->month)
                ->sum('jumlah');

            $dataUnit[] = [
                'nama' => $unit,
                'pendapatan' => $pendapatan,
                'pengeluaran' => $pengeluaran,
            ];
        }

        // --- Tren Pendapatan 6 Bulan Terakhir ---
        $bulanLabels = collect(range(0, 5))->map(fn($i) => now()->subMonths(5 - $i)->translatedFormat('M'));
        $trendPendapatan = collect(range(0, 5))->map(function ($i) {
            return Transaksi::where('tipe', 'pemasukan')
                ->whereMonth('tanggal', now()->subMonths(5 - $i)->month)
                ->sum('jumlah');
        });

        // --- Ringkasan Harian ---
        $tanggalHariIni = now()->format('Y-m-d');
        $pemasukanHarian = Transaksi::where('tipe', 'pemasukan')->whereDate('tanggal', $tanggalHariIni)->sum('jumlah');
        $pengeluaranHarian = Transaksi::where('tipe', 'pengeluaran')->whereDate('tanggal', $tanggalHariIni)->sum('jumlah');
        $saldoHarian = $pemasukanHarian - $pengeluaranHarian;

        // --- Ringkasan Bulanan ---
        $pemasukanBulanan = Transaksi::where('tipe', 'pemasukan')->whereMonth('tanggal', now()->month)->sum('jumlah');
        $pengeluaranBulanan = Transaksi::where('tipe', 'pengeluaran')->whereMonth('tanggal', now()->month)->sum('jumlah');
        $labaBulanan = $pemasukanBulanan - $pengeluaranBulanan;

        return view('admin.laporan', [
            'periode' => $periode,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaBersih' => $labaBersih,
            'persentaseKenaikan' => $persentaseKenaikan,
            'dataUnit' => $dataUnit,
            'bulanLabels' => $bulanLabels,
            'trendPendapatan' => $trendPendapatan,
            'tanggalHariIni' => $tanggalHariIni,
            'pemasukanHarian' => $pemasukanHarian,
            'pengeluaranHarian' => $pengeluaranHarian,
            'saldoHarian' => $saldoHarian,
            'pemasukanBulanan' => $pemasukanBulanan,
            'pengeluaranBulanan' => $pengeluaranBulanan,
            'labaBulanan' => $labaBulanan,
        ]);
    }
    public function exportLaporan(Request $request)
    {
        $periode = $request->get('periode', 'bulan');
        $now = Carbon::now();
        $tanggalHariIni = $now->translatedFormat('d F Y');

        $totalPendapatan = Transaksi::where('tipe', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Transaksi::where('tipe', 'pengeluaran')->sum('jumlah');
        $labaBersih = $totalPendapatan - $totalPengeluaran;

        // 🔹 Ambil semua unit usaha dan hitung pendapatan/pengeluaran manual
        $unitUsaha = UnitUsaha::all();
        $dataUnit = [];

        foreach ($unitUsaha as $unit) {
            $pendapatan = Transaksi::where('unit_usaha', $unit->nama_unit)
                ->where('tipe', 'pemasukan')
                ->sum('jumlah');
            $pengeluaran = Transaksi::where('unit_usaha', $unit->nama_unit)
                ->where('tipe', 'pengeluaran')
                ->sum('jumlah');

            $dataUnit[] = [
                'nama' => $unit->nama_unit,
                'kategori' => $unit->kategori,
                'pimpinan' => $unit->pimpinan,
                'pendapatan' => $pendapatan,
                'pengeluaran' => $pengeluaran,
            ];
        }

        $pdf = Pdf::loadView('admin.laporan_pdf', [
            'tanggalHariIni' => $tanggalHariIni,
            'periode' => ucfirst($periode),
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaBersih' => $labaBersih,
            'dataUnit' => $dataUnit
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Keuangan_' . $periode . '.pdf');
    }
}
