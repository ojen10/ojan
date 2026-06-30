@extends('admin.layout')

@section('title', 'Manajemen Unit Usaha')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Manajemen Unit Usaha</h1>
                <p class="text-gray-500">Kelola dan pantau seluruh unit usaha BUMDes</p>
            </div>

            <!-- Tombol Tambah -->
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg flex items-center shadow transition-all">
                <i data-feather="plus" class="w-5 h-5 mr-2"></i> Tambah Unit Usaha
            </button>
        </div>
        <!-- Modal Tambah Unit Usaha -->
        <div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-6 relative">
                <h2 class="text-2xl font-bold mb-4 text-gray-800">Tambah Unit Usaha</h2>
                <form action="{{ route('admin.unitusaha.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-gray-600 font-medium mb-1">Nama Unit Usaha</label>
                        <input type="text" name="nama_unit" class="w-full border border-gray-300 rounded-lg p-2" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-600 font-medium mb-1">Kategori</label>
                        <input type="text" name="kategori" class="w-full border border-gray-300 rounded-lg p-2" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-600 font-medium mb-1">Pimpinan</label>
                        <input type="text" name="pimpinan" class="w-full border border-gray-300 rounded-lg p-2" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-600 font-medium mb-1">Status</label>
                        <select name="status" class="w-full border border-gray-300 rounded-lg p-2" required>
                            <option value="aktif">Aktif</option>
                            <option value="tidak aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-600 font-medium mb-1">Pendapatan (opsional)</label>
                        <input type="number" name="pendapatan_bulan" class="w-full border border-gray-300 rounded-lg p-2">
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
                    </div>
                </form>

                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                    <i data-feather="x" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Notifikasi -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-blue-500">
                <h3 class="text-gray-600 font-medium mb-2">Total Unit Usaha</h3>
                <p class="text-3xl font-bold text-gray-800">{{ $totalUnit }}</p>
                <p class="text-sm text-gray-400">Unit terdaftar</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-green-500">
                <h3 class="text-gray-600 font-medium mb-2">Unit Aktif</h3>
                <p class="text-3xl font-bold text-green-600">{{ $unitAktif }}</p>
                <p class="text-sm text-gray-400">Sedang beroperasi</p>
            </div>
            <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-gray-400">
                <h3 class="text-gray-600 font-medium mb-2">Unit Tidak Aktif</h3>
                <p class="text-3xl font-bold text-gray-600">{{ $unitNonaktif }}</p>
                <p class="text-sm text-gray-400">Belum beroperasi</p>
            </div>
        </div>

        <!-- Tabel Daftar Unit Usaha -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-semibold text-gray-700">Daftar Unit Usaha</h3>

                <!-- 🔍 Search Form -->
                <form method="GET" action="{{ route('admin.unitusaha') }}" class="relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari unit usaha..."
                        class="border border-gray-300 rounded-lg pl-10 pr-3 py-2 focus:ring focus:ring-blue-200 focus:outline-none">
                    <i data-feather="search" class="absolute left-3 top-2.5 text-gray-400 w-4 h-4"></i>
                </form>
            </div>


            <div class="overflow-x-auto">
                <table class="min-w-full border-t border-gray-100">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-left">
                            <th class="py-3 px-4">Nama Unit</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Pimpinan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Pendapatan/Bulan</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @forelse ($unitUsaha as $unit)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-3 px-4 font-medium">{{ $unit->nama_unit }}</td>
                            <td class="py-3 px-4">{{ $unit->kategori }}</td>
                            <td class="py-3 px-4">{{ $unit->pimpinan }}</td>
                            <td class="py-3 px-4">
                                @if ($unit->status == 'aktif')
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">Aktif</span>
                                @else
                                <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right font-medium">
                                Rp {{ number_format($unit->pendapatan_bulan ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center flex justify-center gap-2">
                                <!-- Tombol Edit -->
                                <button
                                    onclick="openEditModal(
                                    '{{ $unit->id }}', 
                                    '{{ $unit->nama_unit }}', 
                                    '{{ $unit->kategori }}', 
                                    '{{ $unit->pimpinan }}', 
                                    '{{ $unit->status }}', 
                                    '{{ $unit->pendapatan_bulan }}'
                                )"
                                    class="text-blue-600 hover:text-blue-800 transition">
                                    Edit
                                </button>


                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.unitusaha.destroy', $unit->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus unit ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition">
                                        <i data-feather='trash-2' class="w-5 h-5"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-gray-500 py-6">
                                Belum ada data unit usaha.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Unit Usaha -->
<div id="modalEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-6 relative">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Edit Unit Usaha</h2>
        <form id="formEdit" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="block text-gray-600 font-medium mb-1">Nama Unit Usaha</label>
                <input type="text" name="nama_unit" id="edit_nama_unit" class="w-full border border-gray-300 rounded-lg p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-gray-600 font-medium mb-1">Kategori</label>
                <input type="text" name="kategori" id="edit_kategori" class="w-full border border-gray-300 rounded-lg p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-gray-600 font-medium mb-1">Pimpinan</label>
                <input type="text" name="pimpinan" id="edit_pimpinan" class="w-full border border-gray-300 rounded-lg p-2" required>
            </div>
            <div class="mb-3">
                <label class="block text-gray-600 font-medium mb-1">Status</label>
                <select name="status" id="edit_status" class="w-full border border-gray-300 rounded-lg p-2" required>
                    <option value="aktif">Aktif</option>
                    <option value="tidak aktif">Tidak Aktif</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block text-gray-600 font-medium mb-1">Pendapatan (opsional)</label>
                <input type="number" name="pendapatan_bulan" id="edit_pendapatan_bulan" class="w-full border border-gray-300 rounded-lg p-2">
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>

        <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
            <i data-feather="x" class="w-5 h-5"></i>
        </button>
    </div>
</div>

<script>
    function openEditModal(id, nama, kategori, pimpinan, status, pendapatan) {
        document.getElementById('modalEdit').classList.remove('hidden');
        document.getElementById('edit_nama_unit').value = nama;
        document.getElementById('edit_kategori').value = kategori;
        document.getElementById('edit_pimpinan').value = pimpinan;
        document.getElementById('edit_status').value = status;
        document.getElementById('edit_pendapatan_bulan').value = pendapatan;
        document.getElementById('formEdit').action = '/admin/unitusaha/update/' + id;
    }

    // 🔍 Live Search tanpa tekan Enter
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        const rows = document.querySelectorAll('tbody tr');

        searchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();

            rows.forEach(row => {
                const namaUnit = row.querySelector('td:nth-child(1)')?.textContent.toLowerCase();
                if (namaUnit && namaUnit.includes(keyword)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            // kalau kosong, semua tampil lagi
            if (keyword === '') {
                rows.forEach(row => row.style.display = '');
            }
        });
    });
</script>
@endsection