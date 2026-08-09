@extends('pos.layout.page')
@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Riwayat Penjualan</h2>
                <p class="text-xs text-gray-500">Total: {{ $penjualan->count() }} transaksi</p>
            </div>
        </div>

        @forelse($penjualan as $p)
            <!-- ================= MOBILE CARD VIEW (Hanya tampil di layar kecil) ================= -->
            <div class="md:hidden bg-white border-b border-gray-100 p-4 last:border-0">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Kode Transaksi</p>
                        <p class="font-mono font-bold text-gray-800 text-sm">{{ $p->kode_transaksi }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold">Total</p>
                        <p class="font-bold text-amber-600 text-base">Rp {{ number_format($p->total, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-user text-gray-400 text-xs"></i>
                        <span class="truncate max-w-[120px]">{{ $p->nama_pelanggan }}</span>
                    </div>
                    <div class="flex items-center gap-1 text-xs text-gray-500">
                        <i class="fa-regular fa-clock"></i>
                        <span>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y H:i') }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                    <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold border border-blue-100">
                        {{ ucfirst($p->metode) }}
                    </span>
                    <button onclick="showDetail('{{ $p->kode_transaksi }}')" class="flex items-center gap-2 bg-amber-50 hover:bg-amber-100 active:bg-amber-200 text-amber-700 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        <i class="fa-solid fa-eye"></i> Detail
                    </button>
                </div>
            </div>
        @empty
            <!-- Empty State (Tampil di semua ukuran layar) -->
            <div class="px-4 py-16 text-center text-gray-400">
                <i class="fa-solid fa-receipt text-5xl mb-3 opacity-20"></i>
                <p class="font-medium">Belum ada data penjualan</p>
                <p class="text-xs mt-1">Transaksi yang berhasil akan muncul di sini</p>
            </div>
        @endforelse

        <!-- ================= DESKTOP TABLE VIEW (Hanya tampil di layar medium ke atas) ================= -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelanggan</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Metode</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($penjualan as $p)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-mono font-medium text-gray-800">{{ $p->kode_transaksi }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $p->nama_pelanggan }}</td>
                        <td class="px-4 py-3 text-center text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-bold text-gray-800">
                            Rp {{ number_format($p->total, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ ucfirst($p->metode) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="showDetail('{{ $p->kode_transaksi }}')" class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 p-2 rounded-lg transition-colors" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- ================= MODAL DETAIL PENJUALAN ================= -->
<div id="detailModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden">
        <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-lg text-gray-800">Detail Penjualan</h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <div class="p-6">
            <!-- Header Info -->
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <p class="text-gray-500">Kode Transaksi</p>
                    <p class="font-bold text-gray-800" id="det_kode"></p>
                </div>
                <div>
                    <p class="text-gray-500">Tanggal</p>
                    <p class="font-bold text-gray-800" id="det_tanggal"></p>
                </div>
                <div>
                    <p class="text-gray-500">Pelanggan</p>
                    <p class="font-bold text-gray-800" id="det_pelanggan"></p> <!-- DIPERBAIKI: det_pelanggan -->
                </div>
                <div>
                    <p class="text-gray-500">Metode Pembayaran</p>
                    <p class="font-bold text-gray-800" id="det_metode"></p>
                </div>
                <div>
                    <p class="text-gray-500">Point</p>
                    <p class="font-bold text-gray-800" id="det_point"></p>
                </div>
            </div>

            <!-- Detail Items Table -->
            <div class="border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-center">Qty</th>
                            <th class="px-3 py-2 text-right">Jenis Harga</th>
                            <th class="px-3 py-2 text-right">Harga</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="det_items_body" class="divide-y divide-gray-200">
                        <!-- Diisi via JS -->
                    </tbody>
                    <tfoot class="bg-gray-50 font-bold">
                        <tr>
                            <td colspan="4" class="px-3 py-3 text-right">TOTAL</td>
                            <td class="px-3 py-3 text-right text-amber-700" id="det_total"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="border-t bg-gray-50 p-4 flex justify-end">
            <button onclick="closeDetailModal()" class="px-6 py-2.5 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    // ================= MODAL DETAIL =================
    function showDetail(kode) {
        fetch(`/pos/penjualan/detail/${kode}`)
            .then(r => r.json())
            .then(res => {
                if (!res.success) {
                    Swal.fire('Error', res.message, 'error');
                    return;
                }

                const h = res.header;
                document.getElementById('det_kode').innerText = h.kode_transaksi;
                document.getElementById('det_tanggal').innerText = new Date(h.tanggal).toLocaleString('id-ID');

                // DIPERBAIKI: Menggunakan det_pelanggan, bukan det_supplier
                document.getElementById('det_pelanggan').innerText = h.nama_pelanggan;
                document.getElementById('det_point').innerText = Number(h.point).toLocaleString('id-ID');
                document.getElementById('det_metode').innerText = h.metode.toUpperCase();
                document.getElementById('det_total').innerText = 'Rp ' + Number(h.total).toLocaleString('id-ID');

                const tbody = document.getElementById('det_items_body');
                tbody.innerHTML = '';

                res.details.forEach(item => {
                    // Format jenis_harga agar lebih rapi (kapitalisasi huruf pertama)
                    const jenisHarga = item.jenis_harga ? item.jenis_harga.charAt(0).toUpperCase() + item.jenis_harga.slice(1) : '-';

                    const row = `
                        <tr>
                            <td class="px-3 py-2 font-medium">${item.nama_produk || 'Produk Dihapus'}</td>
                            <td class="px-3 py-2 text-center">${item.qty}</td>
                            <td class="px-3 py-2 text-right text-xs uppercase text-gray-500">${jenisHarga}</td>
                            <td class="px-3 py-2 text-right">Rp ${Number(item.harga).toLocaleString('id-ID')}</td>
                            <td class="px-3 py-2 text-right font-medium">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });

                document.getElementById('detailModal').classList.remove('hidden');
                document.getElementById('detailModal').classList.add('flex');
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Gagal memuat detail transaksi', 'error');
            });
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
        document.getElementById('detailModal').classList.remove('flex');
    }
</script>
@endpush
