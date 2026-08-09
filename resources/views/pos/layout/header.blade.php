<div class="md:hidden fixed top-0 left-0 right-0 bg-gray-900 text-white z-30 px-4 py-3 flex items-center justify-between shadow-lg no-print">
    <button onclick="toggleMobileMenu()" class="p-2"><i class="fa-solid fa-bars text-xl"></i></button>
    <div class="flex items-center gap-2">
        <i class="fa-solid fa-cart-plus text-amber-500 text-xl"></i>
        <span class="font-bold">{{ $setting->nama_toko ?? 'FlexiPOS' }}</span>
    </div>
    <button onclick="toggleMobileCart()" class="p-2 relative">
        <i class="fa-solid fa-cart-shopping text-xl"></i>
        <span id="mobileCartBadge" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
    </button>
</div>
