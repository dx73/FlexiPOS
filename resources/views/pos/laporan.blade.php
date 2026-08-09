@extends('pos.layout.page')
@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="max-w-6xl mx-auto">

        <!-- Header Halaman -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pusat Laporan</h2>
            <p class="text-sm text-gray-500">Pilih jenis laporan dan tentukan periode waktu untuk dicetak atau diekspor.</p>
        </div>

        @if(session('success'))
        <div class="mb-4 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
            <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
        @endif

        <!-- Grid Laporan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- 1. Laporan Produk (Stok) -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-amber-600"></i> Laporan Stok Produk
                    </h3>
                </div>
                <form action="/pos/report/produk" method="GET" target="_blank" class="p-5 space-y-4 flex-1 flex flex-col">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Filter Kategori (Opsional)</label>
                        <select name="kategori_id" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-auto pt-4">
                        <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-print"></i> Cetak Laporan Stok
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. Laporan Pembelian -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-cart-flatbed text-blue-600"></i> Laporan Pembelian
                    </h3>
                </div>
                <form action="/pos/report/pembelian" method="GET" target="_blank" class="p-5 space-y-4 flex-1 flex flex-col">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ $start_date }}" required class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ $end_date }}" required class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                        </div>
                    </div>
                    <div class="mt-auto pt-4">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-print"></i> Cetak Laporan Pembelian
                        </button>
                    </div>
                </form>
            </div>

            <!-- 3. Laporan Penjualan -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-cash-register text-green-600"></i> Laporan Penjualan
                    </h3>
                </div>
                <form action="/pos/report/penjualan" method="GET" target="_blank" class="p-5 space-y-4 flex-1 flex flex-col">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ $start_date }}" required class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ $end_date }}" required class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Metode Pembayaran (Opsional)</label>
                        <select name="metode" class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                            <option value="">Semua Metode</option>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                    <div class="mt-auto pt-4">
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-print"></i> Cetak Laporan Penjualan
                        </button>
                    </div>
                </form>
            </div>

            <!-- 4. Laporan Laba Rugi -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-purple-600"></i> Laporan Laba Rugi
                    </h3>
                </div>
                <form action="/pos/report/labarugi" method="GET" target="_blank" class="p-5 space-y-4 flex-1 flex flex-col">
                    <div class="bg-purple-50 p-3 rounded-lg border border-purple-100 mb-2">
                        <p class="text-xs text-purple-700">
                            <i class="fa-solid fa-circle-info mr-1"></i>
                            Menghitung selisih antara Total Penjualan dan Total Pembelian pada periode yang dipilih.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ $start_date }}" required class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                            <input type="date" name="end_date" value="{{ $end_date }}" required class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                        </div>
                    </div>
                    <div class="mt-auto pt-4">
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-print"></i> Cetak Laba Rugi
                        </button>
                    </div>
                </form>
            </div>

            <!-- 5. Laporan Point Pelanggan -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col md:col-span-2">
                <div class="p-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-star text-yellow-500"></i> Laporan Point Pelanggan
                    </h3>
                </div>
                <form action="/pos/report/point" method="GET" target="_blank" class="p-5 space-y-4 flex-1 flex flex-col md:flex-row md:items-end gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $start_date }}" required class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ $end_date }}" required class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none text-sm">
                    </div>
                    <div class="flex-1">
                        <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-print"></i> Cetak Rekap Point
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
