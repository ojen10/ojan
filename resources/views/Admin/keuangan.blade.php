@extends('admin.layout')

@section('title', 'Manajemen Keuangan')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-7xl mx-auto">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Manajemen Keuangan</h1>
        <p class="text-gray-500 mb-8">Kelola transaksi dan laporan keuangan BUMDes</p>
        @if (session('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif


        <!-- Ringkasan Keuangan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white shadow rounded-xl p-5 border-l-4 border-green-500">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-gray-600 font-medium">Total Pemasukan</h3>
                    <i class="fa-solid fa-arrow-trend-up text-green-500"></i>
                </div>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-400">Keseluruhan</p>
            </div>

            <div class="bg-white shadow rounded-xl p-5 border-l-4 border-red-500">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-gray-600 font-medium">Total Pengeluaran</h3>
                    <i class="fa-solid fa-arrow-trend-down text-red-500"></i>
                </div>
                <p class="text-2xl font-bold text-red-500">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-400">Keseluruhan</p>
            </div>

            <div class="bg-white shadow rounded-xl p-5 border-l-4 border-blue-500">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-gray-600 font-medium">Saldo Bersih</h3>
                    <i class="fa-solid fa-wallet text-blue-500"></i>
                </div>
                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
                <p class="text-sm text-gray-400">Total sekarang</p>
            </div>
        </div>


        <!-- Form Tambah Transaksi -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center">
                <i class="fa-solid fa-plus mr-2 text-blue-600"></i> Tambah Transaksi Baru
            </h3>

            <form action="{{ route('admin.keuangan.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-gray-700 font-medium">Tipe Transaksi</label>
                        <select name="tipe" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
                            <option value="pemasukan">Pemasukan</option>
                            <option value="pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <!-- <div>
                        <label class="text-gray-700 font-medium">Unit Usaha</label>
                        <input name="unit_usaha" type="text" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Contoh: Tahu">
                    </div> -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit Usaha</label>
                        <select name="unit_usaha_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-200 focus:border-blue-500">
                            <option value="">-- Pilih Unit Usaha --</option>
                            @foreach ($unitUsaha as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-gray-700 font-medium">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
                    </div>
                    <div>
                        <label class="text-gray-700 font-medium">Jumlah (Rp)</label>
                        <input type="number" name="jumlah" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="0">
                    </div>
                </div>

                <div>
                    <label class="text-gray-700 font-medium">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Deskripsi transaksi..."></textarea>
                </div>

                <div class="flex justify-between items-center pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg flex items-center">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Transaksi Terbaru -->
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Transaksi Terbaru</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full border-t border-gray-100">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700">
                            <th class="text-left py-3 px-4">Tanggal</th>
                            <th class="text-left py-3 px-4">Tipe</th>
                            <th class="text-left py-3 px-4">Unit Usaha</th>
                            <th class="text-left py-3 px-4">Keterangan</th>
                            <th class="text-right py-3 px-4">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @foreach ($transaksi as $t)
                        <tr class="border-b">
                            <td class="py-3 px-4">{{ date('d M Y', strtotime($t->tanggal)) }}</td>
                            <td class="py-3 px-4">
                                @if ($t->tipe === 'pemasukan')
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-sm">Pemasukan</span>
                                @else
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded-md text-sm">Pengeluaran</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">{{ $t->unit_usaha }}</td>
                            <td class="py-3 px-4">{{ $t->keterangan }}</td>
                            <td class="py-3 px-4 text-right font-medium">
                                Rp {{ number_format($t->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>
@endsection