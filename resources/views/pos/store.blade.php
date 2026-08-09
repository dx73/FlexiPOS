@extends('pos.layout.page')
@section('content')
    <!-- 3. AREA MENU -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- CATEGORY -->
        <div class="px-4 md:px-6 py-3 md:py-4 bg-gray-50 border-b border-gray-200 no-print">
            <div class="flex gap-2 md:gap-3 overflow-x-auto no-scrollbar" id="categoryTabs">
                <button onclick="setCategory('all', this)" class="flex items-center gap-2 px-3 md:px-4 py-2 rounded-full text-xs md:text-sm font-medium whitespace-nowrap transition-all bg-amber-600 text-white shadow-md">
                    <span>All</span>
                </button>
                @foreach($categories as $cat)
                    <button onclick="setCategory('{{ $cat->id }}', this)" class="flex items-center gap-2 px-3 md:px-4 py-2 rounded-full text-xs md:text-sm font-medium whitespace-nowrap transition-all bg-white text-gray-600 border border-gray-200 hover:bg-amber-600 hover:text-white hover:border-amber-600">
                        <span>{{ $cat->kategori }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- MENU GRID -->
        <div class="flex-1 overflow-y-auto p-4 md:p-6 pb-24 md:pb-6">
            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-4">
                @foreach($menus as $menu)
                    <div class="menu-card bg-white rounded-xl border border-gray-200 overflow-hidden cursor-pointer group active:scale-95 transition-transform"
                        data-id="{{ $menu->id }}"
                        data-name="{{ $menu->nama }}"
                        data-kategori="{{ $menu->kategori_id }}"
                        data-eceran="{{ $menu->eceran }}"
                        data-grosir="{{ $menu->grosir }}"
                        data-partai="{{ $menu->partai }}"
                        data-image="{{ $menu->foto }}"
                        onclick="handleProductClick(this)"> <!-- DIPERBAIKI DI SINI -->

                        <div class="h-28 md:h-32 overflow-hidden relative">
                            <img src="{{ $menu->foto ? asset('produk/'.$menu->foto) : asset('produk/noimage.jpg') }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="p-3">
                            <h3 class="font-semibold text-gray-800 text-xs md:text-sm mb-1 line-clamp-2">{{ $menu->nama }}</h3>
                            <div class="flex items-center justify-between">
                                <span class="text-amber-600 font-bold text-xs md:text-sm">
                                    Mulai Rp {{ number_format($menu->eceran,0,',','.') }}
                                </span>
                                <button class="w-7 h-7 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 4. KERANJANG (Samping Kanan) -->
    <div class="w-80 lg:w-96 bg-white border-l border-gray-200 flex flex-col shadow-lg z-10 hidden md:flex no-print">
        <div class="p-4 border-b border-gray-200 bg-gray-50">
            <h2 class="font-bold text-gray-800 flex items-center gap-2"><i class="fa-solid fa-cart-shopping text-amber-600"></i> Pesanan</h2>
            <p class="text-xs text-gray-500 mt-1">Order #<span id="orderNumber">{{ date('Ymd') }}-{{ rand(100,999) }}</span></p>
        </div>
        <div class="flex-1 overflow-y-auto p-4 space-y-3" id="cartItems">
            <div class="text-center text-gray-400 mt-10">
                <i class="fa-solid fa-basket-shopping text-4xl mb-2 opacity-30"></i>
                <p class="text-sm">Keranjang masih kosong</p>
            </div>
        </div>
        <input type="hidden" id="taxRate" value="{{ $setting->pajak ?? 0 }}">
        <div class="p-4 border-t border-gray-200 bg-gray-50">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span id="subtotal">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Pajak (<span id="taxRateLabel">{{ $setting->pajak ?? 0 }}</span>%)</span>
                    <span id="taxDisplay">Rp 0</span>
                </div>
                <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t border-gray-300">
                    <span>Total</span>
                    <span id="total" class="text-amber-600">Rp 0</span>
                </div>
            </div>
            <button onclick="openPaymentModal()" id="checkoutBtn" disabled class="w-full bg-amber-600 hover:bg-amber-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-3 px-4 rounded-lg shadow-md transition-all flex items-center justify-center gap-2">
                <span>Checkout</span>
                <i class="fa-solid fa-cash-register"></i>
            </button>
        </div>
    </div>
@endsection

@section('cart')
    <!-- Mobile Cart Button -->
    <div id="mobileCartButton" class="md:hidden fixed bottom-4 left-4 right-4 z-30 hidden no-print">
        <button onclick="toggleMobileCart()" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-4 px-6 rounded-xl shadow-2xl flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-white bg-opacity-20 rounded-lg px-3 py-1"><span id="mobileCartCount">0</span> item</div>
                <span>Lihat Keranjang</span>
            </div>
            <span id="mobileCartTotal" class="text-lg">Rp 0</span>
        </button>
    </div>

    <!-- Mobile Cart Bottom Sheet -->
    <div id="mobileCartDrawer" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden md:hidden no-print" onclick="toggleMobileCart()">
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl max-h-[85vh] flex flex-col" onclick="event.stopPropagation()">
            <div class="w-full flex justify-center pt-3 pb-2"><div class="w-12 h-1.5 bg-gray-300 rounded-full"></div></div>
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div><h2 class="font-bold text-lg text-gray-800">Pesanan Saya</h2></div>
                <button onclick="toggleMobileCart()" class="p-2 text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <div class="flex-1 overflow-y-auto p-4 space-y-3" id="mobileCartItems"></div>
            <div class="p-4 border-t border-gray-200 bg-gray-50 rounded-b-3xl">
                <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t border-gray-300 mb-4"><span>Total</span><span id="mobileTotal" class="text-amber-600">Rp 0</span></div>
                <button onclick="openPaymentModal()" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition-all">Checkout</button>
            </div>
        </div>
    </div>

    <!-- MODAL PILIHAN HARGA (BARU) -->
    <div id="priceModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 no-print">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden fade-in">
            <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800">Pilih Tipe Harga</h3>
                <button onclick="closePriceModal()" class="text-gray-400 hover:text-red-500"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <div class="p-6 text-center">
                <img id="priceModalImg" src="" class="w-24 h-24 rounded-xl object-cover mx-auto mb-3 border">
                <h4 id="priceModalName" class="font-bold text-gray-800 mb-4">Nama Produk</h4>

                <div class="space-y-3">
                    <button onclick="confirmAddToCart('eceran')" class="w-full flex justify-between items-center p-3 rounded-lg border-2 border-amber-100 hover:border-amber-500 hover:bg-amber-50 transition-all group">
                        <span class="font-semibold text-gray-700 group-hover:text-amber-700">Eceran</span>
                        <span class="font-bold text-amber-600" id="btnPriceEceran">Rp 0</span>
                    </button>
                    <button onclick="confirmAddToCart('grosir')" class="w-full flex justify-between items-center p-3 rounded-lg border-2 border-blue-100 hover:border-blue-500 hover:bg-blue-50 transition-all group">
                        <span class="font-semibold text-gray-700 group-hover:text-blue-700">Grosir</span>
                        <span class="font-bold text-blue-600" id="btnPriceGrosir">Rp 0</span>
                    </button>
                    <button onclick="confirmAddToCart('partai')" class="w-full flex justify-between items-center p-3 rounded-lg border-2 border-green-100 hover:border-green-500 hover:bg-green-50 transition-all group">
                        <span class="font-semibold text-gray-700 group-hover:text-green-700">Partai</span>
                        <span class="font-bold text-green-600" id="btnPricePartai">Rp 0</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PEMBAYARAN -->
    <div id="paymentModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center z-50 p-4 no-print">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden fade-in">
            <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800">Proses Pembayaran</h3>
                <button onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
            </div>
            <div class="p-6 space-y-4">
                <div class="text-center p-3 bg-amber-50 rounded-lg border border-amber-100">
                    <p class="text-gray-600 text-sm font-medium">Total Tagihan</p>
                    <p class="text-3xl font-bold text-amber-600" id="payTotalDisplay">Rp 0</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Pelanggan <span class="text-gray-400 font-normal">(Opsional)</span></label>
                        <input type="text" id="customerName" class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-amber-500 outline-none" placeholder="Kosongkan untuk Umum">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Metode</label>
                        <select id="paymentMethod" class="w-full border-2 border-gray-200 rounded-lg px-3 py-2 text-sm focus:border-amber-500 outline-none">
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                </div>

                <div id="cashSection">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Uang Diterima</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 font-bold">Rp</span>
                        <input type="number" id="cashInput" class="w-full text-right text-xl font-bold p-3 pl-10 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-amber-500 outline-none" placeholder="0" oninput="calculateChange()">
                    </div>

                    <!-- Shortcut Pecahan Uang -->
                    <div class="grid grid-cols-4 gap-2 mt-3" id="denominationGrid">
                        <!-- Di-generate otomatis oleh JS -->
                    </div>
                </div>

                <div class="text-right p-3 bg-green-50 rounded-lg border border-green-100">
                    <p class="text-sm text-gray-600">Kembalian</p>
                    <p class="text-2xl font-bold text-green-600" id="changeDisplay">Rp 0</p>
                </div>

                <button onclick="confirmPayment()" id="confirmPayBtn" disabled class="w-full bg-gray-900 hover:bg-gray-800 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-bold py-3.5 rounded-lg shadow-md transition-all flex items-center justify-center gap-2 mt-2">
                    <span>Konfirmasi & Cetak</span>
                    <i class="fa-solid fa-print"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI YA/TIDAK -->
    <div id="confirmModal" class="fixed inset-0 bg-black/70 hidden items-center justify-center z-[60] p-4 no-print">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center fade-in">
            <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-file-invoice-dollar text-3xl text-amber-600"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Transaksi</h3>
            <p class="text-gray-600 mb-6">Simpan ke database dan cetak struk?</p>
            <div class="flex gap-3">
                <button onclick="closeConfirmModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-lg">Batal</button>
                <button onclick="executeSaveAndPrint()" id="btnSavePrint" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 rounded-lg flex items-center justify-center gap-2">
                    <span>Ya, Simpan & Cetak</span>
                </button>
            </div>
        </div>
    </div>

    <!-- STRUK (Hidden, khusus print) -->
    <div id="printableReceipt" class="hidden print:block fixed inset-0 bg-white z-[100] p-4" style="width: 80mm; margin: 0 auto; font-family: monospace;">
        <div class="text-center mb-4">
            <h2 class="font-bold text-lg">{{ $setting->nama_toko ?? 'FlexiPOS' }}</h2>
            <p class="text-xs">{{ $setting->alamat ?? 'Central Java, Indonesia' }}</p>
            <p class="text-xs">Telp: {{ $setting->hp ?? '' }}</p>
        </div>
        <div class="border-b border-dashed border-black my-2"></div>
        <div class="flex justify-between text-xs mb-1">
            <span id="receiptDate"></span>
            <span id="receiptOrderNum"></span>
        </div>
        <div class="text-xs mb-3">
            <p>Kasir: {{ Auth::user()->name ?? 'Admin' }}</p>
            <!-- ID receiptCustomer akan diisi JS -->
            <p>Pelanggan: <span id="receiptCustomer">Umum</span></p>
            <!-- ID receiptMethod akan diisi JS -->
            <p>Metode: <span id="receiptMethod">Tunai</span></p>
        </div>
        <div class="border-b border-dashed border-black my-2"></div>

        <!-- Item akan di-inject di sini oleh JS -->
        <div id="receiptItems" class="space-y-1 text-xs mb-2"></div>
        <div class="border-b border-dashed border-black my-2"></div>

        <div class="flex justify-between text-xs mt-1">
            <span>Subtotal</span>
            <span id="receiptSubtotal">Rp 0</span>
        </div>
        <div class="flex justify-between text-xs mt-1">
            <span>Pajak</span>
            <span id="receiptTax">Rp 0</span>
        </div>

        <div class="border-b border-dashed border-black my-2"></div>
        <div class="flex justify-between text-xs font-bold">
            <span>Total</span>
            <span id="receiptTotal">Rp 0</span>
        </div>
        <div class="flex justify-between text-xs mt-1">
            <!-- Label ini akan dinamis (Tunai / Transfer / QRIS) -->
            <span id="labelBayar">Tunai</span>
            <span id="receiptCash">Rp 0</span>
        </div>
        <div class="flex justify-between text-xs mt-1">
            <span>Kembali</span>
            <span id="receiptChange">Rp 0</span>
        </div>
        <div class="border-b border-dashed border-black my-3"></div>
        <div class="text-center text-xs mt-4">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
        </div>
    </div>
@endsection

@push('myscript')
<script>
    // 1. AMBIL PENGATURAN DARI DATABASE
    const useGrosirPrice = {{ $setting->harga_grosir ?? 1 }};
    const cetakLangsung = {{ $setting->cetak_struk ?? 1 }};

    let cart = [];
    let activeCategory = 'all';
    let currentTotal = 0;
    let selectedProduct = null;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // 2. FUNGSI BARU: Menangani klik produk berdasarkan setting
    function handleProductClick(el) {
        if (useGrosirPrice == 1) {
            openPriceModal(el); // Tampilkan modal pilihan harga
        } else {
            addToCartDirect(el); // Langsung masuk keranjang pakai harga eceran
        }
    }

    // 3. FUNGSI BARU: Tambah langsung tanpa modal
    function addToCartDirect(el) {
        const id = parseInt(el.dataset.id);
        const name = el.dataset.name;
        const kategori = el.dataset.kategori;
        const price = parseInt(el.dataset.eceran); // Selalu pakai eceran
        const image = el.dataset.image;

        const existingItem = cart.find(item => item.id == id);

        if (existingItem) {
            existingItem.qty++;
        } else {
            cart.push({
                id: id,
                name: name,
                kategori: kategori,
                price: price,
                priceType: 'eceran', // Tandai sebagai eceran
                image: image,
                qty: 1
            });
        }
        renderCart();
        showToast(name + " (Eceran) ditambahkan");
    }

    // --- LOGIC MODAL HARGA (Tetap ada, dipanggil jika useGrosirPrice == 1) ---
    function openPriceModal(el) {
        selectedProduct = {
            id: el.dataset.id,
            name: el.dataset.name,
            kategori: el.dataset.kategori,
            eceran: parseInt(el.dataset.eceran),
            grosir: parseInt(el.dataset.grosir),
            partai: parseInt(el.dataset.partai),
            image: el.dataset.image
        };

        document.getElementById('priceModalName').innerText = selectedProduct.name;
        document.getElementById('priceModalImg').src = selectedProduct.image ? `/produk/${selectedProduct.image}` : '/produk/noimage.jpg';
        document.getElementById('btnPriceEceran').innerText = formatRupiah(selectedProduct.eceran);
        document.getElementById('btnPriceGrosir').innerText = formatRupiah(selectedProduct.grosir);
        document.getElementById('btnPricePartai').innerText = formatRupiah(selectedProduct.partai);

        document.getElementById('priceModal').classList.remove('hidden');
        document.getElementById('priceModal').classList.add('flex');
    }

    function closePriceModal() {
        document.getElementById('priceModal').classList.add('hidden');
        document.getElementById('priceModal').classList.remove('flex');
        selectedProduct = null;
    }

    function confirmAddToCart(priceType) {
        if (!selectedProduct) return;

        let price = 0;
        if (priceType === 'eceran') price = selectedProduct.eceran;
        else if (priceType === 'grosir') price = selectedProduct.grosir;
        else if (priceType === 'partai') price = selectedProduct.partai;

        const existingItem = cart.find(item => item.id == selectedProduct.id && item.priceType === priceType);

        if (existingItem) {
            existingItem.qty++;
        } else {
            cart.push({
                id: selectedProduct.id,
                name: selectedProduct.name,
                kategori: selectedProduct.kategori,
                price: price,
                priceType: priceType,
                image: selectedProduct.image,
                qty: 1
            });
        }

        closePriceModal();
        renderCart();
        showToast(`${selectedProduct.name} (${priceType}) ditambahkan`);
    }

    // --- LOGIC KERANJANG ---
    function renderCart() {
        const container = document.getElementById('cartItems');
        const mobileContainer = document.getElementById('mobileCartItems');
        const checkoutBtns = document.querySelectorAll('#checkoutBtn');

        if (cart.length === 0) {
            const emptyHTML = `<div class="text-center text-gray-400 mt-10"><i class="fa-solid fa-basket-shopping text-4xl mb-2 opacity-30"></i><p class="text-sm">Keranjang masih kosong</p></div>`;
            container.innerHTML = emptyHTML;
            if(mobileContainer) mobileContainer.innerHTML = emptyHTML;
            checkoutBtns.forEach(btn => btn.disabled = true);
            document.getElementById('mobileCartButton').classList.add('hidden');
            currentTotal = 0;
            updateTotals();
            return;
        }

        checkoutBtns.forEach(btn => btn.disabled = false);
        document.getElementById('mobileCartButton').classList.remove('hidden');

        const cartHTML = cart.map((item, index) => `
            <div class="flex items-center gap-3 bg-white p-2 rounded-lg border border-gray-100 shadow-sm">
                <img src="${item.image ? '/produk/'+item.image : '/produk/noimage.jpg'}" class="w-12 h-12 rounded-md object-cover">
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-semibold text-gray-800 truncate">${item.name}</h4>
                    <p class="text-[10px] text-gray-500 uppercase">${item.priceType}</p>
                    <p class="text-xs text-amber-600 font-medium">${formatRupiah(item.price)}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="updateQty(${index}, -1)" class="w-6 h-6 rounded bg-gray-100 text-gray-600 hover:bg-gray-200 flex items-center justify-center text-xs"><i class="fa-solid fa-minus"></i></button>
                    <span class="text-sm font-semibold w-4 text-center">${item.qty}</span>
                    <button onclick="updateQty(${index}, 1)" class="w-6 h-6 rounded bg-amber-100 text-amber-700 hover:bg-amber-200 flex items-center justify-center text-xs"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>
        `).join('');

        container.innerHTML = cartHTML;
        if(mobileContainer) mobileContainer.innerHTML = cartHTML;
        updateTotals();
    }

    function updateQty(index, change) {
        cart[index].qty += change;
        if (cart[index].qty <= 0) cart.splice(index, 1);
        renderCart();
    }

    function updateTotals() {
        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);

        // Ambil persentase pajak dari hidden input
        const taxRate = parseFloat(document.getElementById('taxRate').value) || 0;

        // Hitung nominal pajak
        const taxAmount = subtotal * (taxRate / 100);

        // Total akhir
        currentTotal = subtotal + taxAmount;

        // Update tampilan Desktop
        document.getElementById('subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('taxDisplay').textContent = formatRupiah(taxAmount);
        document.getElementById('total').textContent = formatRupiah(currentTotal);

        // Update tampilan Mobile (jika ada)
        const mobileSubtotal = document.getElementById('mobileSubtotal');
        if(mobileSubtotal) mobileSubtotal.textContent = formatRupiah(subtotal);

        const mobileTotal = document.getElementById('mobileTotal');
        if(mobileTotal) mobileTotal.textContent = formatRupiah(currentTotal);

        const mobileCartCount = document.getElementById('mobileCartCount');
        if(mobileCartCount) mobileCartCount.textContent = cart.reduce((sum, item) => sum + item.qty, 0);
    }

    function setCategory(id, btn) {
        const targetId = String(id).trim();
        document.querySelectorAll('#categoryTabs button').forEach(b => {
            b.classList.remove('bg-amber-600', 'text-white', 'shadow-md');
            b.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        });
        btn.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        btn.classList.add('bg-amber-600', 'text-white', 'shadow-md');

        document.querySelectorAll('.menu-card').forEach(card => {
            const cardKategori = String(card.dataset.kategori || '').trim();
            if (targetId === 'all' || cardKategori === targetId) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function toggleMobileCart() {
        const drawer = document.getElementById('mobileCartDrawer');
        if (drawer) {
            drawer.classList.toggle('hidden');
            drawer.classList.toggle('flex');
        }
    }

    // --- LOGIC PEMBAYARAN & SHORTCUT ---
    function openPaymentModal() {
        if (cart.length === 0) return;
        document.getElementById('payTotalDisplay').textContent = formatRupiah(currentTotal);
        document.getElementById('cashInput').value = '';
        document.getElementById('changeDisplay').textContent = 'Rp 0';
        document.getElementById('confirmPayBtn').disabled = true;

        // Generate shortcut pecahan
        generateDenominations(currentTotal);

        // Event listener metode pembayaran
        document.getElementById('paymentMethod').onchange = function() {
            const cashSection = document.getElementById('cashSection');
            if(this.value !== 'Tunai') {
                cashSection.style.display = 'none';
                // Untuk non-tunai, anggap bayar pas
                document.getElementById('cashInput').value = currentTotal;
                calculateChange();
            } else {
                cashSection.style.display = 'block';
                document.getElementById('cashInput').value = '';
                document.getElementById('changeDisplay').textContent = 'Rp 0';
                document.getElementById('confirmPayBtn').disabled = true;
            }
        };

        document.getElementById('paymentModal').classList.remove('hidden');
        document.getElementById('paymentModal').classList.add('flex');

        const mobileCartDrawer = document.getElementById('mobileCartDrawer');
        if(mobileCartDrawer) {
            mobileCartDrawer.classList.add('hidden');
            mobileCartDrawer.classList.remove('flex');
        }
    }

    function generateDenominations(total) {
        const grid = document.getElementById('denominationGrid');
        // Pecahan umum, Uang Pas, dan Reset
        const denoms = [20000, 50000, 100000, 'exact', 'reset'];

        grid.innerHTML = denoms.map(d => {
            if (d === 'exact') {
                return `<button type="button" onclick="setCash('exact')" class="bg-blue-100 text-blue-700 hover:bg-blue-200 py-2 rounded-lg text-xs font-bold transition-colors">Uang Pas</button>`;
            }
            if (d === 'reset') {
                return `<button type="button" onclick="setCash('reset')" class="bg-red-100 text-red-700 hover:bg-red-200 py-2 rounded-lg text-xs font-bold transition-colors">Reset</button>`;
            }
            return `<button type="button" onclick="addCash(${d})" class="bg-gray-100 text-gray-700 hover:bg-gray-200 py-2 rounded-lg text-xs font-bold transition-colors">${formatRupiah(d)}</button>`;
        }).join('');
    }

    function setCash(type) {
        const input = document.getElementById('cashInput');
        if (type === 'exact') {
            input.value = currentTotal;
        } else if (type === 'reset') {
            input.value = '';
        }
        calculateChange();
    }

    function addCash(amount) {
        const input = document.getElementById('cashInput');
        let current = parseInt(input.value) || 0;
        input.value = current + amount;
        calculateChange();
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
        document.getElementById('paymentModal').classList.remove('flex');
    }

    function calculateChange() {
        const cash = parseInt(document.getElementById('cashInput').value) || 0;
        const change = cash - currentTotal;
        const changeDisplay = document.getElementById('changeDisplay');
        const confirmBtn = document.getElementById('confirmPayBtn');

        if (change >= 0) {
            changeDisplay.textContent = formatRupiah(change);
            changeDisplay.classList.remove('text-red-600');
            changeDisplay.classList.add('text-green-600');
            confirmBtn.disabled = false;
        } else {
            changeDisplay.textContent = 'Kurang ' + formatRupiah(Math.abs(change));
            changeDisplay.classList.remove('text-green-600');
            changeDisplay.classList.add('text-red-600');
            confirmBtn.disabled = true;
        }
    }

    function confirmPayment() {
        closePaymentModal();
        document.getElementById('confirmModal').classList.remove('hidden');
        document.getElementById('confirmModal').classList.add('flex');
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
        document.getElementById('confirmModal').classList.remove('flex');
        openPaymentModal();
    }

    // 4. PERBAIKAN LOGIKA CETAK DI executeSaveAndPrint
    async function executeSaveAndPrint() {
        const btn = document.getElementById('btnSavePrint');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
        btn.disabled = true;

        const kodeTrx = document.getElementById('orderNumber').innerText;
        const customer = document.getElementById('customerName').value.trim() || 'Umum';
        const method = document.getElementById('paymentMethod').value;
        const cash = parseInt(document.getElementById('cashInput').value) || currentTotal;
        const change = cash - currentTotal;

        const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const taxRate = parseFloat(document.getElementById('taxRate').value) || 0;
        const taxAmount = subtotal * (taxRate / 100);

        const payload = {
            _token: document.querySelector('meta[name="csrf-token"]').content,
            kode_transaksi: kodeTrx,
            nama_pelanggan: customer,
            subtotal: subtotal,
            pajak: taxAmount,
            total: currentTotal,
            bayar: cash,
            kembalian: change,
            metode: method,
            details: JSON.stringify(cart.map(item => ({
                id_produk: item.id,
                id_kategori: item.kategori,
                jenis_harga: item.priceType,
                harga: item.price,
                qty: item.qty,
                subtotal: item.price * item.qty
            })))
        };

        try {
            const response = await fetch('/pos/pos/store', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (result.success) {
                document.getElementById('receiptDate').textContent = new Date().toLocaleString('id-ID');
                document.getElementById('receiptOrderNum').textContent = '#' + result.kode_transaksi;
                document.getElementById('receiptCustomer').textContent = customer;
                document.getElementById('receiptMethod').textContent = method;
                document.getElementById('labelBayar').textContent = (method === 'Tunai') ? 'Tunai' : 'Bayar';

                document.getElementById('receiptItems').innerHTML = cart.map(item => `
                    <div class="flex justify-between">
                        <span>${item.qty}x ${item.name} <small class="text-gray-500">(${item.priceType})</small></span>
                        <span>${formatRupiah(item.price * item.qty)}</span>
                    </div>
                `).join('');

                document.getElementById('receiptSubtotal').textContent = formatRupiah(subtotal);
                document.getElementById('receiptTax').textContent = formatRupiah(taxAmount);
                document.getElementById('receiptTotal').textContent = formatRupiah(currentTotal);
                document.getElementById('receiptCash').textContent = formatRupiah(cash);
                document.getElementById('receiptChange').textContent = formatRupiah(change);

                document.getElementById('confirmModal').classList.add('hidden');
                document.getElementById('confirmModal').classList.remove('flex');

                setTimeout(() => {
                    // LOGIKA CABANG BERDASARKAN SETTING
                    if (cetakLangsung == 1) {
                        window.print(); // Cetak langsung via browser
                    } else {
                        // Download PDF via route baru
                        window.open('/pos/pos/cetak-pdf/' + result.kode_transaksi, '_blank');
                    }

                    // Reset
                    cart = [];
                    renderCart();
                    document.getElementById('orderNumber').innerText = new Date().getFullYear().toString() + String(Math.floor(Math.random() * 900) + 100);
                    showToast("Transaksi berhasil disimpan!");
                }, 500);

            } else {
                Swal.fire('Gagal', result.message, 'error');
            }
        } catch (error) {
            console.error(error);
            Swal.fire('Error', 'Terjadi kesalahan jaringan atau server.', 'error');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'fixed top-20 right-4 bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-3 fade-in no-print';
        toast.innerHTML = `<i class="fa-solid fa-circle-check text-green-400"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    renderCart();
</script>
@endpush
