<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Produk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 18px; }
        .info { margin-bottom: 15px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f3f4f6; font-weight: bold; }
        .text-right { text-align: right; }
        .low-stock { background-color: #fee2e2; }
        .in-stock { background-color: #dcfce7; }

        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #d97706; color: white; border: none; border-radius: 4px; cursor: pointer;">
            🖨️ Cetak / Simpan PDF
        </button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #6b7280; color: white; border: none; border-radius: 4px; cursor: pointer;">
            Tutup
        </button>
    </div>

    <div class="header">
        <h2>LAPORAN STOK PRODUK</h2>
        <p>Filter Kategori: {{ $kategoriFilter }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th class="text-right">Stok</th>
                <th class="text-right">Harga Eceran</th>
                <th class="text-right">Harga Grosir</th>
                <th class="text-right">Harga Partai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produk as $p)
            <tr class="{{ $p->stok < 5 ? 'low-stock' : 'in-stock' }}">
                <td>{{ $p->id }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->nama_kategori }}</td>
                <td class="text-right font-bold {{ $p->stok < 5 ? 'text-red-600' : 'text-green-700' }}">
                    {{ $p->stok }}
                </td>
                <td class="text-right">Rp {{ number_format($p->eceran, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($p->grosir, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($p->partai, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada produk yang sesuai dengan filter.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: right; font-size: 12px; color: #666;">
        <p>*) Stok berwarna merah menunjukkan stok kritis (kurang dari 5 unit)</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
