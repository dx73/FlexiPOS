@extends('pos.layout.page')
@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="max-w-4xl mx-auto space-y-4">

        @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-green-500 text-xl"></i>
            <p class="text-green-800 font-medium">{{ session('success') }}</p>
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg flex items-center gap-3">
            <i class="fa-solid fa-circle-xmark text-red-500 text-xl"></i>
            <p class="text-red-800 font-medium">{{ session('error') }}</p>
        </div>
        @endif

        <form method="POST" action="/pos/setting" class="space-y-4">
            @csrf

            <!-- Profil Toko -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-store text-amber-600"></i> Profil Toko
                    </h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Toko</label>
                        <input type="text" name="nama_toko" value="{{ $setting->nama_toko ?? '' }}" required
                            class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">{{ $setting->alamat ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Telepon</label>
                        <input type="text" name="telp" value="{{ $setting->telp ?? '' }}" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">
                    </div>
                </div>
            </div>

            <!-- Pajak -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-percent text-amber-600"></i> Pajak & Pembayaran
                    </h3>
                </div>
                <div class="p-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pajak (%)</label>
                        <input type="number" name="pajak" value="{{ $setting->pajak ?? '' }}" min="0" max="100" step="0.01"
                            class="w-full md:w-1/3 px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1">Persentase pajak yang dikenakan pada setiap transaksi</p>
                    </div>
                </div>
            </div>

            <!-- Struk -->
            {{-- <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-receipt text-amber-600"></i> Struk
                    </h3>
                </div>
                <div class="p-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Footer Struk</label>
                        <textarea name="footer_struk" rows="3" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">{{ $settings['footer_struk'] ?? 'Terima kasih atas kunjungan Anda!' }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Pesan yang tampil di bagian bawah struk</p>
                    </div>
                </div>
            </div> --}}

            <!-- Pengaturan Kasir & Struk -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-cash-register text-amber-600"></i> Pengaturan Kasir & Struk
                    </h3>
                </div>
                <div class="p-5 space-y-4">
                    <!-- Checkbox Cetak Struk -->
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-center h-5">
                            <input type="hidden" name="cetak_struk" value="0">
                            <input type="checkbox" name="cetak_struk" value="1"
                                {{ ($setting->cetak_struk ?? 1) == 1 ? 'checked' : '' }}
                                class="w-5 h-5 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
                        </div>
                        <div>
                            <label class="font-semibold text-gray-800">Cetak Langsung ke Printer</label>
                            <p class="text-xs text-gray-500 mt-1">
                                Jika dicentang, struk akan langsung membuka dialog print browser.
                                Jika tidak dicentang, struk akan otomatis di-download sebagai file PDF.
                            </p>
                        </div>
                    </div>

                    <!-- Checkbox Harga Grosir -->
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="flex items-center h-5">
                            <input type="hidden" name="harga_grosir" value="0">
                            <input type="checkbox" name="harga_grosir" value="1"
                                {{ ($setting->harga_grosir ?? 1) == 1 ? 'checked' : '' }}
                                class="w-5 h-5 text-amber-600 border-gray-300 rounded focus:ring-amber-500">
                        </div>
                        <div>
                            <label class="font-semibold text-gray-800">Aktifkan Pilihan Harga (Eceran / Grosir / Partai)</label>
                            <p class="text-xs text-gray-500 mt-1">
                                Jika dicentang, kasir akan muncul modal pilihan harga saat produk diklik.
                                Jika tidak dicentang, produk akan langsung masuk keranjang menggunakan Harga Eceran.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Akun Login -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-user-gear text-amber-600"></i> Akun Login
                    </h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Nama Pengguna
                        </label>
                        <input type="text"
                            name="name"
                            value="{{ auth()->user()->name }}"
                            class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Password Baru
                        </label>
                        <input type="password"
                            name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti password"
                            class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Konfirmasi Password
                        </label>
                        <input type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                            class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 outline-none">
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-sm text-yellow-800">
                        <i class="fa-solid fa-circle-info mr-1"></i>
                        Password hanya akan diubah jika kolom Password Baru diisi.
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                {{-- <button type="reset" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2.5 px-6 rounded-lg">Reset</button> --}}
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2.5 px-6 rounded-lg flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
