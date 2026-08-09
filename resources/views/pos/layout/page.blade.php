
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- icon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🛒</text></svg>">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body { font-family: 'Inter', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none;  scrollbar-width: none; }

        .menu-card { transition: all 0.2s ease; }
        .menu-card:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast { animation: slideIn 0.3s ease-out forwards; }

        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .bottom-sheet { animation: slideUp 0.3s ease-out forwards; }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .fade-in { animation: fadeIn 0.3s ease-out forwards; }

        /* Hide number input spinners */
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none; margin: 0;
        }
        input[type=number] { -moz-appearance: textfield; }

        /* PRINT STYLES: Hanya cetak struk, sembunyikan UI lainnya */
        @media print {
            body * { visibility: hidden; }
            #printableReceipt, #printableReceipt * { visibility: visible; }
            #printableReceipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 80mm; /* Standar lebar printer struk thermal */
                padding: 10px;
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
            }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 h-screen flex overflow-hidden">

    <!-- 1. SIDEBAR KIRI (Icon Menu) - Hidden on mobile -->
    @include('pos.layout.sidebar')

    <!-- Mobile Header -->
    @include('pos.layout.header')

    <!-- Mobile Menu Drawer -->
    @include('pos.layout.drawer')

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col h-screen pt-14 md:pt-0">

        @include('pos.layout.headerContent')

        <main class="flex-1 flex overflow-hidden">
            @yield('content')
        </main>
    </div>

    @yield('cart')

    <!-- AREA CETAK STRUK (Hidden di layar, muncul saat print) -->
    @yield('struk')

    <!-- JAVASCRIPT LOGIC -->
    @include('pos.layout.script')
</body>
</html>
