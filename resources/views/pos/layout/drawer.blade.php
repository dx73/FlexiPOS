<div id="mobileMenuDrawer" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden no-print" onclick="toggleMobileMenu()">
    <div class="absolute left-0 top-0 bottom-0 w-64 bg-gray-900 text-white p-6" onclick="event.stopPropagation()">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-xl font-bold">Menu</h2>
            <button onclick="toggleMobileMenu()" class="text-gray-400 hover:text-white"><i class="fa-solid fa-xmark text-2xl"></i></button>
        </div>
        {{-- <nav class="flex flex-col gap-4">
            <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-amber-500"><i class="fa-solid fa-cart-plus text-xl"></i><span>POS</span></a>
            <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-amber-500"><i class="fa-solid fa-barcode text-xl"></i><span>Master Produk</span></a>
            <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-amber-500"><i class="fa-solid fa-archive text-xl"></i><span>Master Kategori</span></a>
            <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-amber-500"><i class="fa-solid fa-credit-card text-xl"></i><span>Pembelian</span></a>
            <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-amber-500"><i class="fa-solid fa-ticket text-xl"></i><span>Penjualan</span></a>
            <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-amber-500"><i class="fa-solid fa-cog text-xl"></i><span>Setting</span></a>
            <a href="#" class="flex items-center gap-3 text-red-400 hover:text-red-300 mt-auto"><i class="fa-solid fa-right-from-bracket text-xl"></i><span>Logout</span></a>
        </nav> --}}
        <nav class="flex flex-col gap-2 flex-1">
            <!-- POS -->
            <a href="/pos/pos" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/pos') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-cart-plus text-xl w-6 text-center"></i>
                <span>POS</span>
            </a>

            <!-- Master Produk -->
            <a href="/pos/produk" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/produk*') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-barcode text-xl w-6 text-center"></i>
                <span>Master Produk</span>
            </a>

            <!-- Master Kategori -->
            <a href="/pos/kategori" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/kategori*') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-archive text-xl w-6 text-center"></i>
                <span>Master Kategori</span>
            </a>

            <!-- Pembelian -->
            <a href="/pos/pembelian" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/pembelian*') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-credit-card text-xl w-6 text-center"></i>
                <span>Pembelian</span>
            </a>

            <!-- Penjualan -->
            <a href="/pos/penjualan" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/penjualan*') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-ticket text-xl w-6 text-center"></i>
                <span>Penjualan</span>
            </a>

            <!-- Report -->
            <a href="/pos/report" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/reoprt*') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-file-text text-xl w-6 text-center"></i>
                <span>Laporan</span>
            </a>

            <!-- Setting -->
            <a href="/pos/setting" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200
            {{ request()->is('pos/setting*') ? 'bg-amber-500/10 text-amber-500 font-semibold border-r-4 border-amber-500' : 'text-gray-300 hover:text-amber-500 hover:bg-gray-800/50' }}">
                <i class="fa-solid fa-cog text-xl w-6 text-center"></i>
                <span>Setting</span>
            </a>

            <!-- Logout (Best Practice: Menggunakan POST Form untuk mencegah CSRF) -->
            <form action="/logout" method="POST" class="mt-auto pt-4 border-t border-gray-700">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-all duration-200 text-left">
                    <i class="fa-solid fa-right-from-bracket text-xl w-6 text-center"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </div>
</div>
