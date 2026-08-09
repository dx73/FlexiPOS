@extends('pos.layout.page')
@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Pembelian</h2>
                <p class="text-xs text-gray-500">Total: {{ $pembelian->count() }} transaksi</p>
            </div>
            <button onclick="openModalTambah()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-plus"></i> Tambah Pembelian
            </button>
        </div>

        <!-- ================= MOBILE CARD VIEW ================= -->
        <div class="md:hidden">
            @forelse($pembelian as $p)
                <div class="bg-white border-b border-gray-100 p-4 last:border-0">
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
                            <i class="fa-solid fa-store text-gray-400 text-xs"></i>
                            <span class="truncate max-w-[120px]">{{ $p->nama_supplier }}</span>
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
                        <div class="flex gap-2">
                            <button onclick="showDetail('{{ $p->kode_transaksi }}')" class="flex items-center gap-1 bg-amber-50 hover:bg-amber-100 active:bg-amber-200 text-amber-700 px-3 py-2 rounded-lg text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-eye"></i> Detail
                            </button>
                            <button onclick="deletePembelian('{{ $p->kode_transaksi }}', '{{ $p->nama_supplier }}')" class="flex items-center gap-1 bg-red-50 hover:bg-red-100 active:bg-red-200 text-red-700 px-3 py-2 rounded-lg text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-16 text-center text-gray-400">
                    <i class="fa-solid fa-receipt text-5xl mb-3 opacity-20"></i>
                    <p class="font-medium">Belum ada data pembelian</p>
                    <p class="text-xs mt-1">Klik tombol "Tambah Pembelian" untuk memulai</p>
                </div>
            @endforelse
        </div>

        <!-- ================= DESKTOP TABLE VIEW ================= -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Supplier</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Metode</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pembelian as $p)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm font-mono font-medium text-gray-800">{{ $p->kode_transaksi }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $p->nama_supplier }}</td>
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
                            <button onclick="showDetail('{{ $p->kode_transaksi }}')" class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 p-2 rounded-lg transition-colors mx-1" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                            <button onclick="deletePembelian('{{ $p->kode_transaksi }}', '{{ $p->nama_supplier }}')" class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-colors mx-1" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-solid fa-receipt text-4xl mb-2 opacity-30"></i>
                            <p>Belum ada data pembelian</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL ================= -->
<div id="detailModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden">
        <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-lg text-gray-800">Detail Pembelian</h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <div class="p-6">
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
                    <p class="text-gray-500">Supplier</p>
                    <p class="font-bold text-gray-800" id="det_supplier"></p>
                </div>
                <div>
                    <p class="text-gray-500">Metode Pembayaran</p>
                    <p class="font-bold text-gray-800" id="det_metode"></p>
                </div>
            </div>

            <div class="border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-3 py-2 text-left">Produk</th>
                            <th class="px-3 py-2 text-center">Qty</th>
                            <th class="px-3 py-2 text-right">Harga</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="det_items_body" class="divide-y divide-gray-200"></tbody>
                    <tfoot class="bg-gray-50 font-bold">
                        <tr>
                            <td colspan="3" class="px-3 py-3 text-right">TOTAL</td>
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

<!-- ================= MODAL TAMBAH ================= -->
<div id="tambahModal" class="fixed inset-0 bg-black/60 hidden items-start md:items-center justify-center z-50 p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl my-4 md:my-auto max-h-[90vh] overflow-y-auto">
        <div class="p-4 bg-gray-50 border-b flex justify-between items-center sticky top-0 z-10">
            <h3 class="font-bold text-lg text-gray-800">Tambah Pembelian</h3>
            <button onclick="closeTambahModal()" class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <form id="formPembelian" enctype="multipart/form-data">
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold mb-1">Kode Transaksi</label>
                    <!-- Diubah menjadi readonly dan bg-gray-50 agar terlihat disabled tapi tetap terkirim -->
                    <input type="text" name="kode_transaksi" id="kode_transaksi" readonly class="w-full border-2 border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-600 cursor-not-allowed" placeholder="Auto-generated">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Tanggal <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="tanggal" id="tanggal" required class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-amber-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Metode <span class="text-red-500">*</span></label>
                    <select name="metode" id="metode" required class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-amber-500 outline-none">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                        <option value="tempo">Tempo</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold mb-1">Nama Supplier <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_supplier" id="nama_supplier" required class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-amber-500 outline-none" placeholder="Nama Supplier">
                </div>
            </div>

            <!-- Dynamic Items Table -->
            <div class="px-6 pb-6">
                <div class="flex justify-between items-center mb-2">
                    <label class="text-sm font-bold text-gray-700">Item Pembelian</label>
                    <button type="button" onclick="addRow()" class="text-xs bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg flex items-center gap-1">
                        <i class="fa-solid fa-plus"></i> Tambah Baris
                    </button>
                </div>
                <div class="border rounded-lg overflow-hidden overflow-x-auto">
                    <table class="w-full text-sm min-w-[600px]" id="tabelItem">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left w-5/12">Produk</th>
                                <th class="px-3 py-2 text-right w-2/12">Harga</th>
                                <th class="px-3 py-2 text-center w-2/12">Qty</th>
                                <th class="px-3 py-2 text-right w-2/12">Subtotal</th>
                                <th class="px-3 py-2 text-center w-1/12">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="itemBody"></tbody>
                    </table>
                </div>
                <div class="flex justify-end mt-3 text-lg font-bold text-gray-800">
                    Total: <span class="ml-2 text-amber-600" id="grandTotal">Rp 0</span>
                </div>
                <input type="hidden" name="total" id="inputGrandTotal" value="0">
            </div>

            <div class="border-t bg-gray-50 p-4 flex justify-end gap-3 sticky bottom-0">
                <button type="button" onclick="closeTambahModal()" class="px-6 py-2.5 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-semibold">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const dataProduk = @json($produk);

    // ================= GENERATE KODE TRANSAKSI =================
    function generateKodeTransaksi() {
        const now = new Date();
        const yyyy = now.getFullYear();
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const dd = String(now.getDate()).padStart(2, '0');
        const random = Math.floor(1000 + Math.random() * 9000); // 4 digit acak
        return `PB-${yyyy}${mm}${dd}-${random}`;
    }

    // ================= MODAL DETAIL =================
    function showDetail(kode) {
        fetch(`/pos/pembelian/detail/${kode}`)
            .then(r => r.json())
            .then(res => {
                if (!res.success) {
                    Swal.fire('Error', res.message, 'error');
                    return;
                }

                const h = res.header;
                document.getElementById('det_kode').innerText = h.kode_transaksi;
                document.getElementById('det_tanggal').innerText = new Date(h.tanggal).toLocaleString('id-ID');
                document.getElementById('det_supplier').innerText = h.nama_supplier;
                document.getElementById('det_metode').innerText = h.metode.toUpperCase();
                document.getElementById('det_total').innerText = 'Rp ' + Number(h.total).toLocaleString('id-ID');

                const tbody = document.getElementById('det_items_body');
                tbody.innerHTML = '';

                res.details.forEach(item => {
                    const row = `
                        <tr>
                            <td class="px-3 py-2">${item.nama_produk || 'Produk Dihapus'}</td>
                            <td class="px-3 py-2 text-center">${item.qty}</td>
                            <td class="px-3 py-2 text-right">Rp ${Number(item.harga).toLocaleString('id-ID')}</td>
                            <td class="px-3 py-2 text-right font-medium">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                        </tr>
                    `;
                    tbody.innerHTML += row;
                });

                document.getElementById('detailModal').classList.remove('hidden');
                document.getElementById('detailModal').classList.add('flex');
            });
    }

    function closeDetailModal() {
        document.getElementById('detailModal').classList.add('hidden');
        document.getElementById('detailModal').classList.remove('flex');
    }

    // ================= MODAL TAMBAH & DYNAMIC ROW =================
    function openModalTambah() {
        document.getElementById('formPembelian').reset();
        document.getElementById('itemBody').innerHTML = '';
        document.getElementById('grandTotal').innerText = 'Rp 0';
        document.getElementById('inputGrandTotal').value = 0;

        // 1. Set Kode Transaksi Otomatis
        document.getElementById('kode_transaksi').value = generateKodeTransaksi();

        // 2. Set default datetime to now
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        document.getElementById('tanggal').value = now.toISOString().slice(0, 16);

        addRow(); // Tambah 1 baris kosong default
        document.getElementById('tambahModal').classList.remove('hidden');
        document.getElementById('tambahModal').classList.add('flex');
    }

    function closeTambahModal() {
        document.getElementById('tambahModal').classList.add('hidden');
        document.getElementById('tambahModal').classList.remove('flex');
    }

    function addRow() {
        const tbody = document.getElementById('itemBody');
        const rowId = Date.now();

        let productOptions = '<option value="">Pilih Produk</option>';
        dataProduk.forEach(p => {
            productOptions += `<option value="${p.id}" data-harga="${p.eceran}">${p.nama}</option>`;
        });

        const row = `
            <tr class="border-t" id="row_${rowId}">
                <td class="px-3 py-2">
                    <select name="produk[]" class="produk-select w-full border rounded px-2 py-1.5 text-xs" onchange="updateHarga(this)" required>
                        ${productOptions}
                    </select>
                </td>
                <td class="px-3 py-2">
                    <input type="number" name="harga[]" class="harga-input w-full border rounded px-2 py-1.5 text-xs text-right" value="0" min="0" oninput="hitungSubtotal('${rowId}')" required>
                </td>
                <td class="px-3 py-2">
                    <input type="number" name="qty[]" class="qty-input w-full border rounded px-2 py-1.5 text-xs text-center" value="1" min="1" oninput="hitungSubtotal('${rowId}')" required>
                </td>
                <td class="px-3 py-2 text-right font-medium text-gray-700">
                    <span class="subtotal-display">0</span>
                    <input type="hidden" name="subtotal[]" class="subtotal-input" value="0">
                </td>
                <td class="px-3 py-2 text-center">
                    <button type="button" onclick="removeRow('${rowId}')" class="text-red-500 hover:text-red-700">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', row);
    }

    function removeRow(rowId) {
        const row = document.getElementById(`row_${rowId}`);
        if (document.querySelectorAll('#itemBody tr').length > 1) {
            row.remove();
            hitungGrandTotal();
        } else {
            Swal.fire('Peringatan', 'Minimal harus ada 1 item.', 'warning');
        }
    }

    function updateHarga(selectElem) {
        const row = selectElem.closest('tr');
        const harga = selectElem.options[selectElem.selectedIndex].getAttribute('data-harga') || 0;
        row.querySelector('.harga-input').value = harga;
        hitungSubtotal(row.id.replace('row_', ''));
    }

    function hitungSubtotal(rowId) {
        const row = document.getElementById(`row_${rowId}`);
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const subtotal = harga * qty;

        row.querySelector('.subtotal-display').innerText = Number(subtotal).toLocaleString('id-ID');
        row.querySelector('.subtotal-input').value = subtotal;

        hitungGrandTotal();
    }

    function hitungGrandTotal() {
        let total = 0;
        document.querySelectorAll('.subtotal-input').forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById('grandTotal').innerText = 'Rp ' + Number(total).toLocaleString('id-ID');
        document.getElementById('inputGrandTotal').value = total;
    }

    // ================= SUBMIT FORM =================
    document.getElementById('formPembelian').addEventListener('submit', function (e) {
        e.preventDefault();

        const details = [];
        let isValid = true;

        document.querySelectorAll('#itemBody tr').forEach(row => {
            const id_produk = row.querySelector('.produk-select').value;
            const harga = row.querySelector('.harga-input').value;
            const qty = row.querySelector('.qty-input').value;
            const subtotal = row.querySelector('.subtotal-input').value;

            if (!id_produk) isValid = false;

            details.push({
                id_produk: id_produk,
                harga: parseFloat(harga),
                qty: parseInt(qty),
                subtotal: parseFloat(subtotal)
            });
        });

        if (!isValid) {
            Swal.fire('Peringatan', 'Mohon pilih produk untuk semua baris.', 'warning');
            return;
        }

        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('kode_transaksi', document.getElementById('kode_transaksi').value);
        formData.append('nama_supplier', document.getElementById('nama_supplier').value);
        formData.append('tanggal', document.getElementById('tanggal').value);
        formData.append('metode', document.getElementById('metode').value);
        formData.append('total', document.getElementById('inputGrandTotal').value);
        formData.append('details', JSON.stringify(details));

        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Menyimpan...';
        submitBtn.disabled = true;

        fetch('/pos/pembelian/store', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: formData
        })
        .then(response => response.json())
        .then(res => {
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;

            if (res.success) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false })
                .then(() => {
                    closeTambahModal();
                    location.reload();
                });
            } else {
                Swal.fire('Gagal', res.message, 'error');
            }
        })
        .catch(err => {
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
            console.error(err);
        });
    });

    // ================= HAPUS DATA =================
    function deletePembelian(kode, supplier) {
        Swal.fire({
            title: 'Hapus Pembelian?',
            text: `Transaksi "${kode}" dari ${supplier} akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/pos/pembelian/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ kode_transaksi: kode })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                });
            }
        });
    }
</script>
@endpush
