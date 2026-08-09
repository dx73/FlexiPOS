<aside class="w-20 bg-gray-900 text-white flex flex-col items-center py-6 gap-8 shadow-xl z-20 hidden md:flex no-print">
    <div class="mb-4">
        <a href="/pos/pos"
           class="text-{{ request()->is('pos/pos') ? 'amber-500' : 'gray-400' }} flex flex-col items-center gap-1 hover:text-amber-500 transition-colors">
            <i class="fa-solid fa-cart-plus text-3xl"></i>
            <span class="text-[10px] font-medium">POS</span>
        </a>
    </div>
    <nav class="flex flex-col gap-6 w-full">

        <a href="/pos/kategori"
           class="flex flex-col items-center gap-1 {{ request()->is('pos/kategori*') ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500' }} transition-colors group">
            <i class="fa-solid fa-archive text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Master Kategori</span>
        </a>

        <a href="/pos/produk"
           class="flex flex-col items-center gap-1 {{ request()->is('pos/produk*') ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500' }} transition-colors group">
            <i class="fa-solid fa-barcode text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Master Produk</span>
        </a>

        <a href="/pos/pembelian"
           class="flex flex-col items-center gap-1 {{ request()->is('pos/pembelian*') ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500' }} transition-colors group">
            <i class="fa-solid fa-credit-card text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Pembelian</span>
        </a>

        <a href="/pos/penjualan"
           class="flex flex-col items-center gap-1 {{ request()->is('pos/penjualan*') ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500' }} transition-colors group">
            <i class="fa-solid fa-ticket text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Penjualan</span>
        </a>

        <a href="/pos/report"
           class="flex flex-col items-center gap-1 {{ request()->is('pos/report*') ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500' }} transition-colors group">
            <i class="fa-solid fa-file-text text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Laporan</span>
        </a>

    </nav>
    <div class="mt-auto">

        <a href="/pos/setting"
           class="flex flex-col items-center gap-1 {{ request()->is('pos/setting*') ? 'text-amber-500' : 'text-gray-400 hover:text-amber-500' }} transition-colors group">
            <i class="fa-solid fa-cog text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Setting</span>
        </a>

        <a href="/logout"
           class="flex flex-col items-center gap-1 text-red-400 hover:text-red-300 transition-colors group">
            <i class="fa-solid fa-right-from-bracket text-xl group-hover:scale-110 transition-transform"></i>
            <span class="text-[10px] font-medium">Logout</span>
        </a>

    </div>
</aside>
