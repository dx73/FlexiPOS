@php
    use Carbon\Carbon;
    Carbon::setLocale('id');

    $initials = collect(explode(' ', auth()->user()->name))
        ->map(fn($word) => strtoupper(substr($word,0,1)))
        ->join('');
@endphp

<!-- 2. HEADER ATAS (Nama User & Tanggal) -->
<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 shadow-sm z-10 hidden md:flex no-print">
    <div>
        <h1 class="text-xl font-bold text-gray-800">{{ $setting->nama_toko ?? 'FlexiPOS' }}</h1>
        <p class="text-xs text-gray-500">Sistem Point of Sale</p>
    </div>
    <div class="flex items-center gap-4">
        <div class="text-right">
            <p class="text-sm font-semibold text-gray-800">Halo, {{ Auth::user()->name }}</p>
            <p class="text-xs text-amber-600 font-medium" id="currentDate">{{ Carbon::now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="h-10 w-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 font-bold border-2 border-amber-200">{{ $initials }}</div>
    </div>
</header>
