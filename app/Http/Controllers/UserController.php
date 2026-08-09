<?php

namespace App\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $setting = DB::table('setting')->first();

        return view('pos.index', compact('setting'));
    }

    public function pos()
    {
        $categories = DB::table('kategori')->get();
        $menus = DB::table('produk')
                ->select('id', 'nama', 'kategori as kategori_id', 'eceran', 'grosir', 'partai', 'foto')
                ->get();

        // Ambil data setting, default 0 jika tabel kosong
        $setting = DB::table('setting')->first() ?? (object)['pajak' => 0, 'nama_toko' => 'FlexiPOS', 'alamat' => '', 'hp' => '', 'cetak_struk' => 1, 'harga_grosir' => 1];

        return view('pos.store', compact('categories', 'menus', 'setting'));
    }

    public function posStore(Request $request)
    {
        $validated = $request->validate([
            'kode_transaksi' => 'required|string|unique:transaksi,kode_transaksi',
            'nama_pelanggan' => 'nullable|string|max:100',
            'total' => 'required|numeric',
            'subtotal' => 'required|numeric', // Tambahan
            'pajak' => 'required|numeric',    // Tambahan (Nominal)
            'bayar' => 'required|numeric',
            'kembalian' => 'required|numeric',
            'metode' => 'required|string|max:50',
            'details' => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $point = floor($validated['total'] / 10000);

            $trxId = DB::table('transaksi')->insertGetId([
                'kode_transaksi' => $validated['kode_transaksi'],
                'nama_pelanggan' => $validated['nama_pelanggan'] ?: 'Umum',
                'subtotal' => $validated['subtotal'], // Simpan subtotal
                'pajak' => $validated['pajak'],       // Simpan nominal pajak
                'total' => $validated['total'],
                'bayar' => $validated['bayar'],
                'kembalian' => $validated['kembalian'],
                'metode' => $validated['metode'],
                'tanggal' => now(),
                'point' => $point
            ]);

            $details = json_decode($validated['details'], true);
            foreach ($details as $item) {
                DB::table('transaksi_detail')->insert([
                    'kode_transaksi' => $validated['kode_transaksi'],
                    'id_produk' => $item['id_produk'],
                    'id_kategori' => $item['id_kategori'],
                    'jenis_harga' => $item['jenis_harga'],
                    'harga' => $item['harga'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal']
                ]);

                DB::table('produk')->where('id', $item['id_produk'])->decrement('stok', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan.',
                'kode_transaksi' => $validated['kode_transaksi']
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function cetakPdfPos($kode)
    {
        $trx = DB::table('transaksi')->where('kode_transaksi', $kode)->first();

        if (!$trx) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        $details = DB::table('transaksi_detail')
            ->leftJoin('produk', 'transaksi_detail.id_produk', '=', 'produk.id')
            ->where('transaksi_detail.kode_transaksi', $kode)
            ->select('transaksi_detail.*', 'produk.nama as nama_produk')
            ->get();

        $setting = DB::table('setting')->first();

        $data = [
            'trx' => $trx,
            'details' => $details,
            'setting' => $setting,
            'date' => now()->format('d/m/Y H:i:s')
        ];

        // Load view PDF khusus struk
        $pdf = Pdf::loadView('pos.reports.struk_pos', $data);
        $pdf->setPaper('80mm', 'auto'); // Ukuran kertas struk thermal

        return $pdf->download('Struk_' . $kode . '.pdf');
    }

    public function setting()
    {
        $setting = DB::table('setting')
                    ->first();

        return view('pos.setting', compact('setting'));
    }

    public function settingstore(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required',
            'name'      => 'required|string|max:255',
            'password'  => 'nullable|confirmed|min:5',
            'cetak_struk' => 'nullable|in:0,1',
            'harga_grosir' => 'nullable|in:0,1',
        ]);

        DB::table('setting')
            ->where('id', 1)
            ->update([
                'nama_toko' => $request->nama_toko,
                'alamat'    => $request->alamat,
                'telp'      => $request->telp,
                'pajak'     => $request->pajak,
                'cetak_struk' => $request->cetak_struk ?? 0,
                'harga_grosir' => $request->harga_grosir ?? 0,
            ]);

        $user = User::find(Auth::id());

        $user->name = $request->name;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function kategori()
    {
        $kategori = DB::table('kategori')->get();

        return view('pos.kategori', compact('kategori'));
    }

    public function kategoristore(Request $request)
    {
        $request->validate([
            'kategori' => 'required|max:10'
        ]);

        try {
            // Cek apakah sudah ada
            $cek = DB::table('kategori')
                ->where('kategori', $request->kategori)
                ->exists();

            if ($cek) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nama kategori sudah ada.'
                ], 422);
            }

            DB::table('kategori')->insert([
                'kategori'   => $request->kategori
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil disimpan.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function kategoriupdate(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'kategori' => 'required|max:10'
        ]);

        try {
            DB::table('kategori')
                ->where('id', $request->id)
                ->update([
                    'kategori'   => $request->kategori
                ]);
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diubah.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function kategoridelete(Request $request)
    {
        try {
            DB::table('kategori')
                ->where('id', $request->id)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function produk()
    {
        $kategori = DB::table('kategori')->get();
        $produk = DB::table('produk')
                ->join('kategori', 'produk.kategori', '=', 'kategori.id')
                ->select(
                    'produk.*',
                    'kategori.kategori as nama_kategori'
                )
                ->orderBy('produk.nama')
                ->get();

        return view('pos.produk', compact('produk', 'kategori'));
    }

    public function produkstore(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:50',
            'kategori' => 'required|integer',
            'stok' => 'required|integer',
            'eceran' => 'required|integer',
            'grosir' => 'required|integer',
            'partai' => 'required|integer',
            'barcode' => 'nullable|string|max:30',
            'ket' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            if ($request->hasFile('foto')) {
                $fileName = time() . '_' . $request->file('foto')->getClientOriginalName();
                $request->file('foto')->move(public_path('produk'), $fileName);
                $validated['foto'] = $fileName;
            }

            $validated['created_dt'] = now();
            $validated['updated_dt'] = now();

            DB::table('produk')->insert($validated);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil disimpan.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function produkedit(Request $request)
    {
        $produk = DB::table('produk')->where('id', $request->id)->first();

        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $produk
        ]);
    }

    public function produkupdate(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'nama' => 'required|string|max:50',
            'kategori' => 'required|integer',
            'stok' => 'required|integer',
            'eceran' => 'required|integer',
            'grosir' => 'required|integer',
            'partai' => 'required|integer',
            'barcode' => 'nullable|string|max:30',
            'ket' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        try {
            $produk = DB::table('produk')->where('id', $request->id)->first();

            if ($request->hasFile('foto')) {
                // Hapus foto lama jika ada
                if ($produk->foto && File::exists(public_path('produk/' . $produk->foto))) {
                    File::delete(public_path('produk/' . $produk->foto));
                }
                $fileName = time() . '_' . $request->file('foto')->getClientOriginalName();
                $request->file('foto')->move(public_path('produk'), $fileName);
                $validated['foto'] = $fileName;
            }

            $validated['updated_dt'] = now();

            // Hapus field id dari validated agar tidak ikut diupdate
            unset($validated['id']);

            DB::table('produk')->where('id', $request->id)->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil diubah.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function produkdelete(Request $request)
    {
        try {
            $produk = DB::table('produk')->where('id', $request->id)->first();

            if ($produk) {
                // Hapus file foto dari server
                if ($produk->foto && File::exists(public_path('produk/' . $produk->foto))) {
                    File::delete(public_path('produk/' . $produk->foto));
                }

                DB::table('produk')->where('id', $request->id)->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function pembelian()
    {
        // Ambil data header pembelian, urutkan dari yang terbaru
        $pembelian = DB::table('beli')
            ->orderBy('tanggal', 'desc')
            ->get();

        // Ambil daftar produk untuk dropdown di modal tambah
        $produk = DB::table('produk')->select('id', 'nama', 'eceran')->get();

        return view('pos.pembelian', compact('pembelian', 'produk'));
    }

    public function pembelianStore(Request $request)
    {
        $validated = $request->validate([
            'kode_transaksi' => 'required|string|max:50|unique:beli,kode_transaksi',
            'nama_supplier' => 'required|string|max:100',
            'total' => 'required|numeric',
            'metode' => 'required|string|max:50',
            'tanggal' => 'required|date',
            'details' => 'required|string' // Akan di-decode dari JSON
        ]);

        try {
            DB::beginTransaction();

            // 1. Simpan Header
            $headerId = DB::table('beli')->insertGetId([
                'kode_transaksi' => $validated['kode_transaksi'],
                'nama_supplier' => $validated['nama_supplier'],
                'total' => $validated['total'],
                'metode' => $validated['metode'],
                'tanggal' => $validated['tanggal']
            ]);

            // 2. Simpan Detail
            $details = json_decode($validated['details'], true);
            foreach ($details as $item) {
                DB::table('beli_detail')->insert([
                    'kode_transaksi' => $validated['kode_transaksi'],
                    'id_produk' => $item['id_produk'],
                    'harga' => $item['harga'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal']
                ]);

                // Opsional: Update stok produk jika diperlukan
                // DB::table('produk')->where('id', $item['id_produk'])->increment('stok', $item['qty']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data pembelian berhasil disimpan.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function pembelianDetail($kode_transaksi)
    {
        $header = DB::table('beli')->where('kode_transaksi', $kode_transaksi)->first();

        if (!$header) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $details = DB::table('beli_detail')
            ->leftJoin('produk', 'beli_detail.id_produk', '=', 'produk.id')
            ->where('beli_detail.kode_transaksi', $kode_transaksi)
            ->select(
                'beli_detail.*',
                'produk.nama as nama_produk'
            )
            ->get();

        return response()->json([
            'success' => true,
            'header' => $header,
            'details' => $details
        ]);
    }

    public function pembelianDelete(Request $request)
    {
        try {
            DB::beginTransaction();

            $kode = $request->kode_transaksi;

            // Hapus detail dulu (karena foreign key constraint, atau agar rapi)
            DB::table('beli_detail')->where('kode_transaksi', $kode)->delete();

            // Hapus header
            DB::table('beli')->where('kode_transaksi', $kode)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data pembelian berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function penjualan()
    {
        // Ambil data header pembelian, urutkan dari yang terbaru
        $penjualan = DB::table('transaksi')
            ->orderBy('tanggal', 'desc')
            ->get();

        // Ambil daftar produk untuk dropdown di modal tambah
        $produk = DB::table('produk')->select('id', 'nama', 'eceran')->get();

        return view('pos.penjualan', compact('penjualan', 'produk'));
    }

    public function penjualanDetail($kode_transaksi)
    {
        $header = DB::table('transaksi')->where('kode_transaksi', $kode_transaksi)->first();

        if (!$header) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        }

        $details = DB::table('transaksi_detail')
            ->leftJoin('produk', 'transaksi_detail.id_produk', '=', 'produk.id')
            ->where('transaksi_detail.kode_transaksi', $kode_transaksi)
            ->select(
                'transaksi_detail.*',
                'produk.nama as nama_produk'
            )
            ->get();

        return response()->json([
            'success' => true,
            'header' => $header,
            'details' => $details
        ]);
    }

    public function report()
    {
        // Set default tanggal: Awal bulan ini sampai hari ini
        $start_date = now()->startOfMonth()->format('Y-m-d');
        $end_date = now()->format('Y-m-d');

        // Ambil kategori untuk filter laporan produk
        $categories = \Illuminate\Support\Facades\DB::table('kategori')->get();

        return view('pos.laporan', compact('start_date', 'end_date', 'categories'));
    }

    public function reportProduk(Request $request)
    {
        $query = DB::table('produk')
            ->leftJoin('kategori', 'produk.kategori', '=', 'kategori.id')
            ->select('produk.*', 'kategori.kategori as nama_kategori');

        if ($request->filled('kategori_id')) {
            $query->where('produk.kategori', $request->kategori_id);
        }

        $produk = $query->orderBy('produk.nama', 'asc')->get();
        $kategoriFilter = $request->kategori_id ? DB::table('kategori')->find($request->kategori_id)->kategori : 'Semua Kategori';

        return view('pos.reports.produk', compact('produk', 'kategoriFilter'));
    }

    public function reportPembelian(Request $request)
    {
        $startDate = $request->start_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?: Carbon::now()->format('Y-m-d');

        $pembelian = DB::table('beli')
            ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPembelian = $pembelian->sum('total');

        return view('pos.reports.pembelian', compact('pembelian', 'startDate', 'endDate', 'totalPembelian'));
    }

    public function reportPenjualan(Request $request)
    {
        $startDate = $request->start_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?: Carbon::now()->format('Y-m-d');

        $query = DB::table('transaksi')
            ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($request->filled('metode')) {
            $query->where('metode', $request->metode);
        }

        $penjualan = $query->orderBy('tanggal', 'desc')->get();

        $totalPenjualan = $penjualan->sum('total');
        $totalBayar = $penjualan->sum('bayar');
        $metodeFilter = $request->metode ?: 'Semua Metode';

        return view('pos.reports.penjualan', compact('penjualan', 'startDate', 'endDate', 'totalPenjualan', 'totalBayar', 'metodeFilter'));
    }

    public function reportLabaRugi(Request $request)
    {
        $startDate = $request->start_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?: Carbon::now()->format('Y-m-d');

        // Total Pendapatan (Penjualan)
        $totalPenjualan = DB::table('transaksi')
            ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total');

        // Total Beban/HPP (Pembelian)
        $totalPembelian = DB::table('beli')
            ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('total');

        $labaKotor = $totalPenjualan - $totalPembelian;

        return view('pos.reports.labarugi', compact('startDate', 'endDate', 'totalPenjualan', 'totalPembelian', 'labaKotor'));
    }

    public function reportPoint(Request $request)
    {
        $startDate = $request->start_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?: Carbon::now()->format('Y-m-d');

        // Group by pelanggan yang bukan 'Umum' dan punya point
        $pelanggan = DB::table('transaksi')
            ->select('nama_pelanggan', DB::raw('SUM(point) as total_point'))
            ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereNotNull('nama_pelanggan')
            ->where('nama_pelanggan', '!=', 'Umum')
            ->groupBy('nama_pelanggan')
            ->orderByDesc('total_point')
            ->get();

        return view('pos.reports.point', compact('pelanggan', 'startDate', 'endDate'));
    }
}
