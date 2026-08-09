<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Laba Rugi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; max-width: 600px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .report-box { border: 1px solid #ddd; padding: 20px; border-radius: 8px; }
        .row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #ccc; }
        .row.total { font-size: 18px; font-weight: bold; border-bottom: none; border-top: 2px solid #333; margin-top: 10px; padding-top: 15px; }
        .laba { color: #059669; }
        .rugi { color: #dc2626; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #7c3aed; color: white; border: none; border-radius: 4px; cursor: pointer;">🖨️ Cetak Laporan</button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #6b7280; color: white; border: none; border-radius: 4px; cursor: pointer;">Tutup</button>
    </div>

    <div class="header">
        <h2>LAPORAN LABA RUGI</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <div class="report-box">
        <div class="row">
            <span>Total Pendapatan (Penjualan)</span>
            <span>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span>Total Beban (Pembelian/HPP)</span>
            <span>(Rp {{ number_format($totalPembelian, 0, ',', '.') }})</span>
        </div>
        <div class="row total">
            <span>LABA / (RUGI) BERSIH</span>
            <span class="{{ $labaKotor >= 0 ? 'laba' : 'rugi' }}">
                Rp {{ number_format($labaKotor, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <p style="text-align: center; margin-top: 30px; font-size: 11px; color: #666;">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
    </p>
</body>
</html>
