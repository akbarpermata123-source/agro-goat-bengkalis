@extends('admin.layouts.app')

@section('title', 'Tambah Kambing')
@section('page-title', 'Tambah Data Kambing')

@section('content')

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 max-w-2xl">

        @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-lg px-4 py-3 mb-5">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Nama Kambing</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kambing Etawa Super"
                    class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Kategori/Jenis</label>
                <select name="category" required
                    class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="Kambing Pedaging" {{ old('category') == 'Kambing Pedaging' ? 'selected' : '' }}>Kambing Pedaging</option>
                    <option value="Kambing Perah" {{ old('category') == 'Kambing Perah' ? 'selected' : '' }}>Kambing Perah</option>
                    <option value="Bibit Ternak" {{ old('category') == 'Bibit Ternak' ? 'selected' : '' }}>Bibit Ternak</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Bobot (Kg)</label>
                    <input type="number" name="weight" step="0.1" value="{{ old('weight') }}" required
                        class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Umur (Bulan)</label>
                    <input type="number" name="age" value="{{ old('age') }}" required
                        class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price') }}" required
                        class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Stok (Ekor)</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" required
                        class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Deskripsi / Kondisi Kesehatan</label>
                <textarea name="description" rows="3" required placeholder="Contoh: Sudah vaksin lengkap..."
                    class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('description') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow transition">
                    Simpan Data
                </button>
                <a href="{{ route('admin.products.index') }}"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                    Kembali
                </a>
            </div>
        </form>
    </div>

@endsection
