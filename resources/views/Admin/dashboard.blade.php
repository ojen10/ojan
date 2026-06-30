@extends('admin.layout')

@section('title', 'Dashboard Utama')

@section('content')
<div class="bg-gray-50 min-h-screen p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Utama</h1>
        <p class="text-gray-500 mb-8">Profil Desa Kersamenak</p>

        <!-- Statistik Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <!-- Unit Usaha -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-gray-500 font-medium mb-1">Unit Usaha Aktif</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $unitAktif ?? 0 }}</p>
                <p class="text-gray-400 text-sm">dari {{ $totalUnit ?? 0 }} unit terdaftar</p>
            </div>

            <!-- Total Pendapatan -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-gray-500 font-medium mb-1">Total Pendapatan</h3>
                <p class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-gray-400 text-sm">{{ $bulanSekarang ?? '' }}</p>
            </div>

            <!-- Pemasukan Bulan Ini -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-gray-500 font-medium mb-1">Pemasukan Bulan Ini</h3>
                <p class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($pemasukanBulanIni ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-gray-400 text-sm">+{{ $persentaseKenaikan ?? 0 }}% dari bulan lalu</p>
            </div>

            <!-- Saldo Kas -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-gray-500 font-medium mb-1">Saldo Kas</h3>
                <p class="text-2xl font-bold text-yellow-600">
                    Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}
                </p>
                <p class="text-gray-400 text-sm">Saldo per hari ini</p>
            </div>
        </div>

        <!-- Grafik & Status -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Grafik Pendapatan vs Pengeluaran -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow p-5">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Pendapatan vs Pengeluaran</h3>
                <canvas id="grafikPendapatan" height="120"></canvas>
            </div>

            <!-- Status Unit Usaha -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Status Unit Usaha</h3>
                <ul class="space-y-3 text-gray-700">
                    @forelse ($unitUsaha as $unit)
                    <li class="flex justify-between">
                        <span>{{ $unit->nama_unit }}</span>
                        <span class="text-green-600 font-semibold">
                            Rp {{ number_format($unit->pendapatan_bulan ?? 0, 0, ',', '.') }}
                        </span>
                    </li>
                    @empty
                    <li class="text-gray-500">Belum ada unit usaha.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Tren Pendapatan -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow p-5">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Tren Pendapatan 6 Bulan Terakhir</h3>
                <canvas id="chartTrenPendapatan"></canvas>
            </div>

            <!-- Aktivitas -->
            <div class="bg-white rounded-xl shadow p-5">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Aktivitas Terbaru</h3>
                <ul class="space-y-3">
                    @forelse ($aktivitas as $a)
                    <li class="flex justify-between items-center text-gray-700">
                        <span>{{ ucfirst($a->tipe) }} - {{ $a->unit_usaha }}:
                            Rp {{ number_format($a->jumlah, 0, ',', '.') }}</span>
                        <span class="text-gray-400 text-sm">{{ $a->created_at->diffForHumans() }}</span>
                    </li>
                    @empty
                    <li class="text-gray-500">Belum ada aktivitas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Ambil data dari PHP ke JS
    const pendapatanData = (@json($grafikPendapatan ?? [])).map(Number);
    const pengeluaranData = (@json($grafikPengeluaran ?? [])).map(Number);
    const bulanLabels = @json($bulanLabels ?? []);

    // ===== GRAFIK 1: Pendapatan vs Pengeluaran =====
    const ctx = document.getElementById('grafikPendapatan').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: bulanLabels,
            datasets: [{
                    label: 'Pendapatan',
                    data: pendapatanData,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Pengeluaran',
                    data: pengeluaranData,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Pendapatan vs Pengeluaran (6 Bulan Terakhir)'
                },
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // ===== GRAFIK 2: Tren Pendapatan 6 Bulan Terakhir =====
    const ctx2 = document.getElementById('chartTrenPendapatan').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: bulanLabels,
            datasets: [{
                label: 'Pendapatan',
                data: pendapatanData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Tren Pendapatan 6 Bulan Terakhir'
                },
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>


@endsection