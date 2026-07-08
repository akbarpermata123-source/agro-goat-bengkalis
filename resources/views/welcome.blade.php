<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Agro Goat Bengkalis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">

        <aside class="w-64 bg-emerald-800 text-white flex flex-col justify-between hidden md:flex">
            <div>
                <div class="p-5 text-xl font-bold tracking-wider border-b border-emerald-700 flex items-center gap-2">
                    <i class="fa-solid fa-seedling text-amber-400"></i>
                    <span>Agro Goat <span class="text-amber-400">Bgl</span></span>
                </div>

                <nav class="p-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition {{ Request::is('admin/dashboard') ? 'bg-emerald-900 text-amber-400' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie w-5"></i> Dashboard
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ Request::is('admin/products*') ? 'bg-emerald-900 text-amber-400' : 'text-emerald-100 hover:bg-emerald-700 hover:text-white' }}">
                        <i class="fa-solid fa-box w-5"></i> Data Produk
                    </a>

                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-700 hover:text-white rounded-lg transition opacity-60">
                        <i class="fa-solid fa-truck-ramp-box w-5"></i> Data Distributor <span class="text-[10px] bg-emerald-900 px-1.5 py-0.5 rounded text-amber-300">N/A</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-700 hover:text-white rounded-lg transition opacity-60">
                        <i class="fa-solid fa-history w-5"></i> Riwayat Transaksi <span class="text-[10px] bg-emerald-900 px-1.5 py-0.5 rounded text-amber-300">N/A</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-emerald-100 hover:bg-emerald-700 hover:text-white rounded-lg transition opacity-60">
                        <i class="fa-solid fa-users w-5"></i> Manajemen User <span class="text-[10px] bg-emerald-900 px-1.5 py-0.5 rounded text-amber-300">N/A</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-emerald-700 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-amber-400 text-emerald-900 flex items-center justify-center font-bold uppercase">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="text-xs">
                        <p class="font-semibold text-white truncate max-w-[120px]">{{ Auth::user()->name ?? 'Administrator' }}</p>
                        <p class="text-emerald-300 truncate max-w-[120px]">{{ Auth::user()->email ?? 'admin@agrogoat.com' }}</p>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-emerald-300 hover:text-rose-400 transition p-1.5 rounded hover:bg-emerald-700/50" title="Logout">
                        <i class="fa-solid fa-right-from-bracket text-lg"></i>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 flex flex-col overflow-y-auto">

            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <button class="text-gray-600 md:hidden block">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-bold text-gray-800">Sistem Informasi Agro Goat Bengkalis</h1>
                </div>
                <div class="text-sm text-gray-500 font-medium">
                    <i class="fa-regular fa-calendar-days mr-1"></i> {{ date('d M Y') }}
                </div>
            </header>

            <div class="p-6 space-y-6">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Produk</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">24</h3>
                        </div>
                        <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center text-emerald-600 text-xl">
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Distributor</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">8</h3>
                        </div>
                        <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600 text-xl">
                            <i class="fa-solid fa-truck-moving"></i>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Transaksi Baru</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">142</h3>
                        </div>
                        <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 text-xl">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total User</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">512</h3>
                        </div>
                        <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <div class="lg:col-span-2 bg-gradient-to-r from-emerald-800 to-emerald-700 text-white p-6 rounded-xl shadow-sm flex flex-col justify-between">
                        <div>
                            <h2 class="text-2xl font-bold mb-2">Selamat Datang Kembali, {{ Auth::user()->name ?? 'Admin' }}!</h2>
                            <p class="text-emerald-100 text-sm leading-relaxed max-w-md">
                                Melalui panel kendali Agro Goat Bengkalis ini, Anda dapat memantau distribusi produk peternakan kambing, mengelola stok, serta memverifikasi data transaksi masuk dengan cepat.
                            </p>
                        </div>
                        <div class="mt-4 flex gap-3">
                            <a href="{{ route('admin.products.index') }}" class="bg-amber-400 hover:bg-amber-500 text-emerald-950 px-4 py-2 rounded-lg text-sm font-semibold shadow transition">
                                Kelola Produk <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                        <h4 class="font-bold text-gray-700 mb-3"><i class="fa-solid fa-bullhorn text-amber-500 mr-1"></i> Pengumuman Internal</h4>
                        <div class="space-y-3 text-xs text-gray-600">
                            <div class="p-3 bg-gray-50 rounded-lg border-l-4 border-amber-500">
                                <p class="font-semibold text-gray-700">Restock Pakan</p>
                                <p class="mt-1">Distributor dari Mandau dijadwalkan mengirim pasokan pakan konsentrat esok hari jam 09:00 WIB.</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg border-l-4 border-emerald-600">
                                <p class="font-semibold text-gray-700">Pembaruan Sistem</p>
                                <p class="mt-1">Modul cetak struk PDF transaksi selesai diperbarui. Fitur import excel sudah aktif.</p>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-bold text-gray-800">Aktivitas Transaksi Terbaru</h3>
                        <a href="#" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-100">
                                    <th class="px-6 py-3">ID Transaksi</th>
                                    <th class="px-6 py-3">Nama Pelanggan</th>
                                    <th class="px-6 py-3">Produk</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-gray-600 divide-y divide-gray-50">
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-emerald-800">#AG-9081</td>
                                    <td class="px-6 py-4">Budi Setiawan</td>
                                    <td class="px-6 py-4">Susu Kambing Etawa (1L)</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs font-medium bg-emerald-100 text-emerald-800 rounded-full">Selesai</span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-medium text-gray-800">Rp 45.000</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-emerald-800">#AG-9082</td>
                                    <td class="px-6 py-4">Siti Aminah</td>
                                    <td class="px-6 py-4">Kambing Peranakan Etawa (Bibit)</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 text-xs font-medium bg-amber-100 text-amber-800 rounded-full">Diproses</span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-medium text-gray-800">Rp 2.500.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>

</html>