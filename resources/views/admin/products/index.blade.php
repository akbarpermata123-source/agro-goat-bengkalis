@extends('admin.layouts.app')

@section('title', 'Data Produk')
@section('page-title', 'Kelola Ternak Kambing')

@section('content')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">Daftar Ternak Kambing</h3>
                <p class="text-xs text-gray-400 mt-1">Total stok kambing aktif di kandang Bengkalis</p>
            </div>
            <a href="{{ route('admin.products.create') }}"
                class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow transition">
                <i class="fa-solid fa-plus mr-1"></i> Tambah Kambing Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 text-xs uppercase font-semibold tracking-wider border-b border-gray-100">
                        <th class="px-6 py-3">Nama Kambing</th>
                        <th class="px-6 py-3">Jenis</th>
                        <th class="px-6 py-3">Bobot</th>
                        <th class="px-6 py-3">Umur</th>
                        <th class="px-6 py-3">Harga</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-600 divide-y divide-gray-50">
                    @forelse($goats as $goat)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $goat->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">{{ $goat->category }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $goat->weight }} Kg</td>
                        <td class="px-6 py-4">{{ $goat->age }} Bulan</td>
                        <td class="px-6 py-4 font-bold text-emerald-700">Rp {{ number_format($goat->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $goat->stock }} Ekor</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.products.edit', $goat->id) }}"
                                class="inline-block px-3 py-1.5 text-xs font-semibold rounded-lg border border-amber-300 text-amber-700 hover:bg-amber-50 transition mr-1">
                                <i class="fa-solid fa-pen mr-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.products.destroy', $goat->id) }}" method="POST" class="inline"
                                onsubmit="return confirm('Hapus data kambing ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-rose-300 text-rose-600 hover:bg-rose-50 transition">
                                    <i class="fa-solid fa-trash mr-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-gray-400 py-8">Belum ada data kambing terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
