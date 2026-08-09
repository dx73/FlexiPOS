<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .header p { margin: 5px 0 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; font-weight: bold; text-transform: uppercase; font-size: 11px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #f9fafb; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $title }}</h2>
        <p>Periode: {{ $data['period'] }}</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    @if($type == 'produk')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th class="text-right">Eceran</th>
                    <th class="text-right">Grosir</th>
                    <th class="text-right">Partai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['products'] as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nama_kategori ?? '-' }}</td>
                    <td class="text-center">{{ $item->stok }}</td>
                    <td class="text-right">Rp {{ number_format($item->eceran, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->grosir, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->partai, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    @elseif($type == 'pembelian' || $type == 'penjualan')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>{{ $type == 'pembelian' ? 'Supplier' : 'Pelanggan' }}</th>
                    <th>Metode</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($data['reports'] as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item->kode_transaksi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y H:i') }}</td>
                    <td>{{ $type == 'pembelian' ? $item->nama_supplier : $item->nama_pelanggan }}</td>
                    <td>{{ ucfirst($item->metode) }}</td>
                    <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="text-right">TOTAL KESELURUHAN</td>
                    <td class="text-right">Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

    @elseif($type == 'laba_rugi')
        <table>
            <tbody>
                <tr>
                    <td width="60%"><strong>Total Pendapatan Penjualan</strong></td>
                    <td class="text-right">Rp {{ number_format($data['total_penjualan'], 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td><strong>Total Beban Pembelian</strong></td>
                    <td class="text-right">Rp {{ number_format($data['total_pembelian'], 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row" style="background-color: #e0f2fe;">
                    <td><strong>ESTIMASI LABA BERSIH</strong></td>
                    <td class="text-right" style="color: {{ $data['laba_bersih'] >= 0 ? 'green' : 'red' }}">
                        Rp {{ number_format($data['laba_bersih'], 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>
        <p style="margin-top: 20px; font-size: 11px; color: #666;">
            *Catatan: Perhitungan laba rugi ini adalah estimasi kasar (Total Penjualan - Total Pembelian).
            Untuk akurasi penuh, diperlukan perhitungan HPP (Harga Pokok Penjualan) per item.
        </p>

    @elseif($type == 'point')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th class="text-center">Jumlah Transaksi</th>
                    <th class="text-right">Total Poin Diperoleh</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['reports'] as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_pelanggan }}</td>
                    <td class="text-center">{{ $item->jumlah_transaksi }}x</td>
                    <td class="text-right"><strong>{{ number_format($item->total_point, 0, ',', '.') }} Poin</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        <p>Dokumen ini dibuat secara otomatis oleh sistem FlexiPOS.</p>
    </div>
</body>
</html>
