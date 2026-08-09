<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk {{ $trx->kode_transaksi }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; font-size: 12px; color: #000; margin: 0; padding: 10px; width: 80mm; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .dashed { border-top: 1px dashed #000; margin: 8px 0; }
        .flex { display: flex; justify-content: space-between; }
        .mb-1 { margin-bottom: 4px; }
        .mt-1 { margin-top: 4px; }
    </style>
</head>
<body>
    <div class="center">
        <h2 class="bold" style="margin: 0; font-size: 16px;">{{ $setting->nama_toko ?? 'FlexiPOS' }}</h2>
        <p style="margin: 2px 0;">{{ $setting->alamat ?? 'Alamat Toko' }}</p>
        <p style="margin: 2px 0;">Telp: {{ $setting->telp ?? '-' }}</p>
    </div>

    <div class="dashed"></div>

    <div class="flex mb-1">
        <span>No: {{ $trx->kode_transaksi }}</span>
        <span>{{ $date }}</span>
    </div>
    <div class="flex mb-1">
        <span>Kasir: {{ Auth::user()->name ?? 'Admin' }}</span>
    </div>
    <div class="flex mb-1">
        <span>Pelanggan: {{ $trx->nama_pelanggan }}</span>
    </div>

    <div class="dashed"></div>

    @foreach($details as $item)
    <div class="mb-1">
        <div>{{ $item->qty }} x {{ $item->nama_produk ?? 'Produk Dihapus' }}</div>
        <div class="flex">
            <span>@ {{ number_format($item->harga, 0, ',', '.') }}</span>
            <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="dashed"></div>

    <div class="flex mb-1">
        <span>Subtotal</span>
        <span>{{ number_format($trx->subtotal, 0, ',', '.') }}</span>
    </div>
    <div class="flex mb-1">
        <span>Pajak</span>
        <span>{{ number_format($trx->pajak, 0, ',', '.') }}</span>
    </div>
    <div class="flex bold" style="font-size: 14px;">
        <span>TOTAL</span>
        <span>{{ number_format($trx->total, 0, ',', '.') }}</span>
    </div>

    <div class="dashed"></div>

    <div class="flex mb-1">
        <span>{{ ucfirst($trx->metode) }}</span>
        <span>{{ number_format($trx->bayar, 0, ',', '.') }}</span>
    </div>
    <div class="flex mb-1">
        <span>Kembali</span>
        <span>{{ number_format($trx->kembalian, 0, ',', '.') }}</span>
    </div>

    <div class="dashed"></div>
    <div class="center mt-1">
        <p>Terima kasih atas kunjungan Anda!</p>
        <p>Barang yang dibeli tidak dapat ditukar/dikembalikan</p>
    </div>
</body>
</html>
