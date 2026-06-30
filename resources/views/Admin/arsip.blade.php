@extends('admin.layout')

@section('title', 'Arsip & Dokumen')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Arsip & Dokumen</h1>
                <p class="text-gray-500">Kelola dan unduh seluruh dokumen penting</p>
            </div>
            <button onclick="document.getElementById('uploadModal').classList.remove('hidden')"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow">
                <i class="fa fa-upload mr-2"></i> Upload Dokumen
            </button>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-4 gap-4 mb-6">
            <div class="bg-white shadow p-4 rounded-lg text-center">
                <h2 class="text-gray-500">Total Dokumen</h2>
                <p class="text-2xl font-bold text-blue-600">{{ $total }}</p>
            </div>
            <div class="bg-white shadow p-4 rounded-lg text-center">
                <h2 class="text-gray-500">Laporan</h2>
                <p class="text-2xl font-bold text-green-600">{{ $laporan }}</p>
            </div>
            <div class="bg-white shadow p-4 rounded-lg text-center">
                <h2 class="text-gray-500">Foto</h2>
                <p class="text-2xl font-bold text-yellow-600">{{ $foto }}</p>
            </div>
            <div class="bg-white shadow p-4 rounded-lg text-center">
                <h2 class="text-gray-500">Surat / MoU</h2>
                <p class="text-2xl font-bold text-red-600">{{ $surat }}</p>
            </div>
        </div>

        <!-- Tambahkan di atas tabel -->
        <div class="flex justify-between items-center mb-4">
            <input type="text" id="searchInput" placeholder="Cari dokumen..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-1/3 focus:ring focus:ring-blue-200 focus:outline-none">
        </div>

        <!-- Tabel Dokumen -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full border-collapse">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-left">No</th>
                        <th class="p-3 text-left">Nama File</th>
                        <th class="p-3 text-left">Tipe</th>
                        <th class="p-3 text-left">Ukuran</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="dokumenTable" class="divide-y">
                    @forelse ($dokumen as $dok)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $dok->nama_file }}</td>
                        <td class="p-3">{{ $dok->tipe }}</td>
                        <td class="p-3">{{ $dok->ukuran }}</td>
                        <td class="p-3">{{ $dok->created_at->format('d M Y') }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('admin.arsip.download', $dok->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                <i class="fa fa-download mr-1"></i> Unduh
                            </a>
                            <form action="{{ route('admin.arsip.delete', $dok->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus dokumen ini?')"
                                    class="text-red-600 hover:text-red-800 font-semibold ml-3">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center p-4 text-gray-500">Belum ada dokumen tersimpan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- JavaScript real-time search -->
        <script>
            document.getElementById('searchInput').addEventListener('keyup', function() {
                const query = this.value;

                fetch(`{{ route('admin.arsip.search') }}?q=${query}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('dokumenTable').innerHTML = data.html;
                    });
            });
        </script>

    </div>
</div>

<!-- Modal Upload -->
<div id="uploadModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-xl w-96 shadow-lg">
        <h2 class="text-lg font-bold mb-3">Upload Dokumen</h2>
        <form action="{{ route('admin.arsip.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" required class="border w-full p-2 rounded mb-3">
            <select name="tipe" class="border w-full p-2 rounded mb-3">
                <option value="Laporan">Laporan</option>
                <option value="Surat">Surat</option>
                <option value="MoU">MoU</option>
                <option value="Foto">Foto</option>
            </select>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('uploadModal').classList.add('hidden')" class="bg-gray-300 px-3 py-2 rounded">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded">Upload</button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
<script>
    alert("{{ session('success') }}");
</script>
@endif
@endsection