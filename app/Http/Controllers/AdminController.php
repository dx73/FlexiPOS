<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        return view('pos.admin');
    }

    public function kategori()
    {
        $kategori = DB::table('kategori')
            ->orderBy('id','desc')
            ->get();

        return view('pos.kategori', compact('kategori'));
    }

    public function kategoristore(Request $request)
    {
        DB::table('kategori')->insert([
            'kategori' => $request->kategori
        ]);

        return redirect()->back()->with('success','Data berhasil ditambahkan');
    }

    public function kategoriupdate(Request $request)
    {
        DB::table('kategori')
            ->where('id',$request->id)
            ->update([
                'kategori' => $request->kategori
            ]);

        return redirect()->back()->with('success','Data berhasil diubah');
    }

    public function kategoridelete($id)
    {
        DB::table('kategori')
            ->where('id',$id)
            ->delete();

        return redirect()->back()->with('success','Data berhasil dihapus');
    }

    public function produk()
    {
        $produk = DB::table('produk')
            ->leftJoin('kategori','produk.kategori','=','kategori.id')
            ->select(
                'produk.*',
                'kategori.kategori as nama_kategori'
            )
            ->orderBy('produk.id','desc')
            ->get();

        $kategori = DB::table('kategori')
            ->orderBy('kategori')
            ->get();

        return view('pos.produk', compact(
            'produk',
            'kategori'
        ));
    }

    public function produkstore(Request $request)
    {
        $filename = null;

        if($request->hasFile('image'))
        {
            $file = $request->file('image');

            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('produk'),
                $filename
            );
        }

        DB::table('produk')->insert([
            'nama'       => $request->nama,
            'kategori'   => $request->kategori,
            'text'       => $request->text,
            'harga'      => $request->harga,
            'image'      => $filename,
            'created_dt' => now(),
            'updated_dt' => now()
        ]);

        return redirect('/pos/produk')
            ->with('success','Data berhasil disimpan');
    }

    public function produkupdate(Request $request)
    {
        $data = [
            'nama'       => $request->nama,
            'kategori'   => $request->kategori,
            'text'       => $request->text,
            'harga'      => $request->harga,
            'updated_dt' => now()
        ];

        if($request->hasFile('image'))
        {
            $produk = DB::table('produk')
                ->where('id',$request->id)
                ->first();

            if($produk->image != '')
            {
                @unlink(public_path(
                    'produk/'.$produk->image
                ));
            }

            $file = $request->file('image');

            $filename = time().'_'.
                $file->getClientOriginalName();

            $file->move(
                public_path('produk'),
                $filename
            );

            $data['image'] = $filename;
        }

        DB::table('produk')
            ->where('id',$request->id)
            ->update($data);

        return redirect('/pos/produk')
            ->with('success','Data berhasil diubah');
    }

    public function produkdelete($id)
    {
        $produk = DB::table('produk')
            ->where('id',$id)
            ->first();

        if($produk->image != '')
        {
            @unlink(
                public_path(
                    'produk/'.$produk->image
                )
            );
        }

        DB::table('produk')
            ->where('id',$id)
            ->delete();

        return redirect('/pos/produk')
            ->with('success','Data berhasil dihapus');
    }

    public function pembelian()
    {
        $beli = DB::table('beli')
            ->orderBy('tanggal','desc')
            ->get();

        $produk = DB::table('produk')
            ->orderBy('nama')
            ->get();

        $detail = DB::table('beli_detail')
            ->get()
            ->groupBy('kode_transaksi');

        return view('pos.pembelian', compact(
            'beli',
            'produk',
            'detail'
        ));
    }

    public function pembelianstore(Request $request)
    {
        $kode = 'BL'.date('YmdHis');

        $total = 0;

        foreach($request->produk as $i => $produk)
        {
            $harga = $request->harga[$i];
            $qty = $request->qty[$i];

            $subtotal = $harga * $qty;

            $total += $subtotal;

            DB::table('beli_detail')->insert([
                'kode_transaksi' => $kode,
                'nama_produk' => $produk,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => $subtotal
            ]);
        }

        DB::table('beli')->insert([
            'kode_transaksi' => $kode,
            'nama_supplier' => $request->nama_supplier,
            'total' => $total,
            'metode' => $request->metode,
            'tanggal' => now()
        ]);

        return redirect('/pos/pembelian')
            ->with('success','Pembelian berhasil disimpan');
    }

    public function pembelianupdate(Request $request)
    {
        $kode = $request->kode_transaksi;

        DB::table('beli_detail')
            ->where('kode_transaksi', $kode)
            ->delete();

        $total = 0;

        foreach($request->produk as $key => $produk)
        {
            $harga = $request->harga[$key];
            $qty = $request->qty[$key];
            $subtotal = $harga * $qty;

            $total += $subtotal;

            DB::table('beli_detail')->insert([
                'kode_transaksi' => $kode,
                'nama_produk' => $produk,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => $subtotal
            ]);
        }

        DB::table('beli')
            ->where('kode_transaksi', $kode)
            ->update([
                'nama_supplier' => $request->nama_supplier,
                'metode' => $request->metode,
                'total' => $total
            ]);

        return redirect('/pos/pembelian')
            ->with('success','Data berhasil diupdate');
    }

    public function pembeliandelete($kode)
    {
        DB::table('beli')
            ->where('kode_transaksi',$kode)
            ->delete();

        DB::table('beli_detail')
            ->where('kode_transaksi',$kode)
            ->delete();

        return redirect('/pos/pembelian')
            ->with('success','Data berhasil dihapus');
    }

    public function penjualan()
    {
        $transaksi = DB::table('transaksi')
            ->orderBy('tanggal','desc')
            ->get();

        $produk = DB::table('produk')
            ->orderBy('nama')
            ->get();

        $detail = DB::table('transaksi_detail')
            ->get()
            ->groupBy('kode_transaksi');

        return view('pos.penjualan', compact(
            'transaksi',
            'produk',
            'detail'
        ));
    }

    public function penjualanstore(Request $request)
    {
        $kode = 'JL'.date('YmdHis');

        $total = 0;

        foreach($request->produk as $i => $produk)
        {
            $harga = $request->harga[$i];
            $qty = $request->qty[$i];

            $subtotal = $harga * $qty;

            $total += $subtotal;

            DB::table('transaksi_detail')->insert([
                'kode_transaksi' => $kode,
                'nama_produk' => $produk,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => $subtotal
            ]);
        }

        DB::table('transaksi')->insert([
            'kode_transaksi' => $kode,
            'nama_supplier' => $request->nama_supplier,
            'total' => $total,
            'metode' => $request->metode,
            'tanggal' => now()
        ]);

        return redirect('/pos/penjualan')
            ->with('success','Penjualan berhasil disimpan');
    }

    public function penjualanupdate(Request $request)
    {
        $kode = $request->kode_transaksi;

        DB::table('transaksi_detail')
            ->where('kode_transaksi', $kode)
            ->delete();

        $total = 0;

        foreach($request->produk as $key => $produk)
        {
            $harga = $request->harga[$key];
            $qty = $request->qty[$key];
            $subtotal = $harga * $qty;

            $total += $subtotal;

            DB::table('transaksi_detail')->insert([
                'kode_transaksi' => $kode,
                'nama_produk' => $produk,
                'harga' => $harga,
                'qty' => $qty,
                'subtotal' => $subtotal
            ]);
        }

        DB::table('transaksi')
            ->where('kode_transaksi', $kode)
            ->update([
                'nama_supplier' => $request->nama_supplier,
                'metode' => $request->metode,
                'total' => $total
            ]);

        return redirect('/pos/penjualan')
            ->with('success','Data berhasil diupdate');
    }

    public function penjualandelete($kode)
    {
        DB::table('transaksi')
            ->where('kode_transaksi',$kode)
            ->delete();

        DB::table('transaksi_detail')
            ->where('kode_transaksi',$kode)
            ->delete();

        return redirect('/pos/penjualan')
            ->with('success','Data berhasil dihapus');
    }
}
