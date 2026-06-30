@extends('admin.layout')

@section('title', 'Laporan & Analisis')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Laporan & Analisis</h1>
                <p class="text-gray-500">Analisis performa unit usaha dan ringkasan keuangan</p>
            </div>
            <a href="{{ route('admin.laporan.export', ['periode' => $periode]) }}"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg shadow">
                <i class="fa fa-file-export mr-2"></i> Ekspor Laporan
            </a>

        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <!-- Periode -->
            <div class="bg-white rounded-xl shadow p-5">
                <form method="GET" action="{{ route('admin.laporan') }}">
                    <label class="block text-gray-600 font-medium mb-2">Periode Laporan</label>
                    <select name="periode" onchange="this.form.submit()"
                        class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-blue-400 outline-none">
                        <option value="minggu" {{ $periode === 'minggu' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="bulan" {{ $periode === 'bulan' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="tahun" {{ $periode === 'tahun' ? 'selected' : '' }}>Tahun Ini</option>
                    </select>
                </form>
            </div>

            <!-- Total Pendapatan -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-gray-500 font-medium">Total Pendapatan</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                <p class="text-gray-400 text-sm">Periode: {{ ucfirst($periode) }}</p>
            </div>

            <!-- Pertumbuhan -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-gray-500 font-medium">Pertumbuhan</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $persentaseKenaikan }}%</p>
                <p class="text-gray-400 text-sm">Dibanding bulan lalu</p>
            </div>
        </div>

        <!-- Grafik Perbandingan Antar Unit Usaha -->
        <div class="bg-white shadow rounded-xl p-5 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-700">Perbandingan Antar Unit Usaha</h3>
                <input type="text" id="searchUnit" placeholder="Cari unit usaha..."
                    class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 outline-none w-60 text-sm">
            </div>
            <canvas id="unitUsahaChart" height="100"></canvas>
        </div>

        <!-- Tren Pendapatan -->
        <div class="bg-white shadow rounded-xl p-5 mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Tren Pendapatan 6 Bulan Terakhir</h3>
            <canvas id="trendPendapatanChart" height="100"></canvas>
        </div>

        <!-- Ringkasan Harian & Bulanan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Ringkasan Harian</h3>
                <div class="space-y-2 text-gray-700">
                    <p><span class="font-medium text-gray-500">Tanggal:</span> {{ $tanggalHariIni }}</p>
                    <p><span class="font-medium text-gray-500">Pemasukan:</span>
                        <span class="text-green-600 font-semibold">Rp {{ number_format($pemasukanHarian, 0, ',', '.') }}</span>
                    </p>
                    <p><span class="font-medium text-gray-500">Pengeluaran:</span>
                        <span class="text-red-600 font-semibold">Rp {{ number_format($pengeluaranHarian, 0, ',', '.') }}</span>
                    </p>
                    <hr>
                    <p><span class="font-medium text-gray-500">Saldo Hari Ini:</span>
                        <span class="text-blue-600 font-bold">Rp {{ number_format($saldoHarian, 0, ',', '.') }}</span>
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Ringkasan Bulanan</h3>
                <div class="space-y-2 text-gray-700">
                    <p><span class="font-medium text-gray-500">Periode:</span> {{ now()->translatedFormat('F Y') }}</p>
                    <p><span class="font-medium text-gray-500">Pemasukan:</span>
                        <span class="text-green-600 font-semibold">Rp {{ number_format($pemasukanBulanan, 0, ',', '.') }}</span>
                    </p>
                    <p><span class="font-medium text-gray-500">Pengeluaran:</span>
                        <span class="text-red-600 font-semibold">Rp {{ number_format($pengeluaranBulanan, 0, ',', '.') }}</span>
                    </p>
                    <hr>
                    <p><span class="font-medium text-gray-500">Laba Bersih:</span>
                        <span class="text-blue-600 font-bold">Rp {{ number_format($labaBulanan, 0, ',', '.') }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const dataUnit = @json($dataUnit);
    const bulanLabels = @json($bulanLabels);
    const trendPendapatan = @json($trendPendapatan);

    const unitLabels = dataUnit.map(u => u.nama);
    const pendapatanData = dataUnit.map(u => u.pendapatan);
    const pengeluaranData = dataUnit.map(u => u.pengeluaran);

    const ctx1 = document.getElementById('unitUsahaChart').getContext('2d');
    const unitChart = new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: unitLabels,
            datasets: [{
                    label: 'Pendapatan',
                    data: pendapatanData,
                    backgroundColor: '#16a34a'
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaranData,
                    backgroundColor: '#ef4444'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // 🔍 Pencarian realtime
    document.getElementById('searchUnit').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        const filtered = dataUnit.filter(u => u.nama.toLowerCase().includes(keyword));
        unitChart.data.labels = filtered.map(u => u.nama);
        unitChart.data.datasets[0].data = filtered.map(u => u.pendapatan);
        unitChart.data.datasets[1].data = filtered.map(u => u.pengeluaran);
        unitChart.update();
    });

    // 📈 Tren Pendapatan 6 Bulan Terakhir
    const ctx2 = document.getElementById('trendPendapatanChart').getContext('2d');
    new Chart(ctx2, {
        type: 'line',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Total Pendapatan',
                data: trendPendapatan,
                borderColor: '#2563eb',
                tension: 0.4,
                fill: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endsection