<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-gray-100 text-gray-800 flex min-h-screen">
    <!-- Sidebar -->
    <aside class="bg-white w-64 shadow-xl flex flex-col fixed top-0 left-0 bottom-0 z-40">
        <!-- Header -->
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold flex items-center">
                <i class="bi bi-building-fill text-blue-600 mr-2"></i>
                <span>Desa Kersamenak</span>
            </h1>
        </div>

        <!-- Navigasi -->
        <nav class="flex-1 p-4 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center px-4 py-2 rounded-lg transition 
                       {{ request()->routeIs('admin.dashboard') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="bi bi-speedometer2 mr-3 text-lg"></i>
                Dashboard
            </a>

            <!-- Keuangan -->
            <a href="{{ url('admin/keuangan') }}"
                class="flex items-center px-4 py-2 rounded-lg transition 
                       {{ request()->is('admin/keuangan*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="bi bi-cash-coin mr-3 text-lg"></i>
                Keuangan
            </a>

            <!-- Unit Usaha -->
            <a href="{{ url('admin/unitusaha') }}"
                class="flex items-center px-4 py-2 rounded-lg transition 
                       {{ request()->is('admin/unitusaha*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="bi bi-shop mr-3 text-lg"></i>
                Unit Usaha
            </a>

            <!-- Arsip -->
            <a href="{{ url('admin/arsip') }}"
                class="flex items-center px-4 py-2 rounded-lg transition 
                       {{ request()->is('admin/arsip*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="bi bi-folder2-open mr-3 text-lg"></i>
                Arsip
            </a>

            <!-- Laporan -->
            <a href="{{ url('admin/laporan') }}"
                class="flex items-center px-4 py-2 rounded-lg transition 
                       {{ request()->is('admin/laporan*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                <i class="bi bi-bar-chart-line mr-3 text-lg"></i>
                Laporan
            </a>
        </nav>

        <!-- Tombol Logout -->
        <div class="p-4 border-t">
            <form action="{{ route('admin.logout') }}" method="POST" class="inline w-full">
                @csrf
                <button
                    class="w-full bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition flex items-center justify-center">
                    <i class="bi bi-box-arrow-right mr-2"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten -->
    <main class="flex-1 ml-64 p-6 animate-fadeIn">
        @yield('content')
    </main>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
    <script>
        feather.replace();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('
            success ') }}',
            showConfirmButton: false,
            timer: 2000
        });
    </script>
    @endif

    @if (session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('
            error ') }}',
        });
    </script>
    @endif

    @if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal!',
            html: `{!! implode('<br>', $errors->all()) !!}`,
        });
    </script>
    @endif


</body>

</html>