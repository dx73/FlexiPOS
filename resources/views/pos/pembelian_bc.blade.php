@extends('pos.layout.page')

@section('content')

<div class="main-panel">
    <div class="content-wrapper">

        <div class="row mb-3">
            <div class="col-md-6">
                <h3 class="font-weight-bold">
                    Data Pembelian
                </h3>
            </div>

            <div class="col-md-6 text-right">

                <button
                    class="btn btn-primary"
                    data-toggle="modal"
                    data-target="#modalTambah">

                    <i class="icon-plus"></i>
                    Tambah Pembelian

                </button>

            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="thead-dark">

                            <tr>
                                <th width="50">No</th>
                                <th>Kode Transaksi</th>
                                <th>Supplier</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Tanggal</th>
                                <th width="220">Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($beli as $row)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $row->kode_transaksi }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $row->nama_supplier }}
                                </td>

                                <td>

                                    Rp
                                    {{ number_format($row->total,0,',','.') }}

                                </td>

                                <td>

                                    @if($row->metode=='Cash')

                                        <span class="badge badge-success">
                                            Cash
                                        </span>

                                    @else

                                        <span class="badge badge-info">
                                            {{ $row->metode }}
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ date('d-m-Y H:i', strtotime($row->tanggal)) }}
                                </td>

                                <td>

                                    <button
                                        class="btn btn-warning btn-sm"
                                        data-toggle="modal"
                                        data-target="#edit{{ $row->id }}">

                                        Edit

                                    </button>

                                    <button
                                        class="btn btn-info btn-sm"
                                        data-toggle="modal"
                                        data-target="#detail{{ $row->id }}">

                                        Detail

                                    </button>

                                    <a href="/pos/pembelian/delete/{{ $row->kode_transaksi }}"
                                        class="btn btn-danger btn-sm delete-confirm">

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                            @php
                                $details = $detail[$row->kode_transaksi] ?? collect();
                            @endphp

                            <!-- MODAL EDIT -->
                            <!-- MODAL TAMBAH PEMBELIAN -->

<div class="modal fade"
    id="modalTambah"
    tabindex="-1">

    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <form action="/pos/pembelian/store"
                method="POST">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Pembelian
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">

                        <span>&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Nama Supplier
                                </label>

                                <input type="text"
                                    name="nama_supplier"
                                    class="form-control"
                                    required>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="form-group">

                                <label>
                                    Metode Pembayaran
                                </label>

                                <select
                                    name="metode"
                                    class="form-control">

                                    <option value="Cash">
                                        Cash
                                    </option>

                                    <option value="Transfer">
                                        Transfer
                                    </option>

                                    <option value="QRIS">
                                        QRIS
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="table-responsive">

                        <table
                            class="table table-bordered"
                            id="detailTable">

                            <thead>

                                <tr>

                                    <th width="30%">
                                        Produk
                                    </th>

                                    <th width="20%">
                                        Harga
                                    </th>

                                    <th width="15%">
                                        Qty
                                    </th>

                                    <th width="20%">
                                        Subtotal
                                    </th>

                                    <th width="15%">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td>

                                        <select
                                            name="produk[]"
                                            class="form-control">

                                            @foreach($produk as $p)

                                            <option value="{{ $p->nama }}">

                                                {{ $p->nama }}

                                            </option>

                                            @endforeach

                                        </select>

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="harga[]"
                                            class="form-control harga"
                                            value="0">

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            name="qty[]"
                                            class="form-control qty"
                                            value="1">

                                    </td>

                                    <td>

                                        <input
                                            type="number"
                                            class="form-control subtotal"
                                            value="0"
                                            readonly>

                                    </td>

                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-success addRow">

                                            +

                                        </button>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <div class="row">

                        <div class="col-md-8"></div>

                        <div class="col-md-4">

                            <div class="form-group">

                                <label>
                                    Total Pembelian
                                </label>

                                <input
                                    type="text"
                                    id="grandTotal"
                                    class="form-control font-weight-bold"
                                    value="0"
                                    readonly>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Simpan Pembelian

                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<!-- MODAL EDIT PEMBELIAN -->

@foreach($beli as $row)

<div class="modal fade"
    id="edit{{ $row->id }}"
    tabindex="-1">

    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <form action="/pos/pembelian/update"
                method="POST">

                @csrf

                <input type="hidden"
                    name="kode_transaksi"
                    value="{{ $row->kode_transaksi }}">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Pembelian
                    </h5>

                    <button type="button"
                        class="close"
                        data-dismiss="modal">
                        <span>&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6">

                            <label>Nama Supplier</label>

                            <input type="text"
                                name="nama_supplier"
                                value="{{ $row->nama_supplier }}"
                                class="form-control">

                        </div>

                        <div class="col-md-6">

                            <label>Metode</label>

                            <select name="metode"
                                class="form-control">

                                <option value="Cash"
                                    {{ $row->metode=='Cash'?'selected':'' }}>
                                    Cash
                                </option>

                                <option value="Transfer"
                                    {{ $row->metode=='Transfer'?'selected':'' }}>
                                    Transfer
                                </option>

                                <option value="QRIS"
                                    {{ $row->metode=='QRIS'?'selected':'' }}>
                                    QRIS
                                </option>

                            </select>

                        </div>

                    </div>

                    <hr>

                    @php
                        $items = $detail[$row->kode_transaksi] ?? collect();
                    @endphp

                    <table class="table table-bordered editTable{{ $row->id }}">

                        <thead>

                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($items as $item)

                            <tr>

                                <td>

                                    <select name="produk[]" class="form-control">

                                        @foreach($produk as $p)

                                        <option value="{{ $p->nama }}"
                                            {{ $item->nama_produk==$p->nama ? 'selected' : '' }}>

                                            {{ $p->nama }}

                                        </option>

                                        @endforeach

                                    </select>

                                </td>

                                <td>
                                    <input type="number"
                                        name="harga[]"
                                        value="{{ $item->harga }}"
                                        class="form-control hargaEdit">
                                </td>

                                <td>
                                    <input type="number"
                                        name="qty[]"
                                        value="{{ $item->qty }}"
                                        class="form-control qtyEdit">
                                </td>

                                <td>
                                    <input type="number"
                                        value="{{ $item->subtotal }}"
                                        class="form-control"
                                        readonly>
                                </td>

                                <td>
                                    <button type="button"
                                        class="btn btn-danger removeRow">
                                        -
                                    </button>
                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <button type="button"
                        class="btn btn-success addEditRow"
                        data-id="{{ $row->id }}">

                        + Tambah Item

                    </button>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                        class="btn btn-primary">

                        Update

                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<!-- MODAL DETAIL PEMBELIAN -->

@foreach($beli as $row)

@php
    $items = $detail[$row->kode_transaksi] ?? collect();
@endphp

<div class="modal fade"
    id="detail{{ $row->id }}"
    tabindex="-1">

    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Detail Pembelian
                </h5>

                <button type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="modal-body">

                <!-- HEADER INFO -->

                <div class="row mb-3">

                    <div class="col-md-6">

                        <table class="table table-sm">

                            <tr>
                                <th>Kode</th>
                                <td>{{ $row->kode_transaksi }}</td>
                            </tr>

                            <tr>
                                <th>Supplier</th>
                                <td>{{ $row->nama_supplier }}</td>
                            </tr>

                            <tr>
                                <th>Metode</th>
                                <td>{{ $row->metode }}</td>
                            </tr>

                            <tr>
                                <th>Tanggal</th>
                                <td>
                                    {{ date('d-m-Y H:i', strtotime($row->tanggal)) }}
                                </td>
                            </tr>

                        </table>

                    </div>

                    <div class="col-md-6 text-right">

                        <h4>Total</h4>

                        <h3 class="text-primary">
                            Rp {{ number_format($row->total,0,',','.') }}
                        </h3>

                    </div>

                </div>

                <hr>

                <!-- DETAIL ITEM -->

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead class="thead-dark">

                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($items as $i => $item)

                            <tr>

                                <td>{{ $i+1 }}</td>

                                <td>{{ $item->nama_produk }}</td>

                                <td>
                                    Rp {{ number_format($item->harga,0,',','.') }}
                                </td>

                                <td>{{ $item->qty }}</td>

                                <td>
                                    Rp {{ number_format($item->subtotal,0,',','.') }}
                                </td>

                            </tr>

                            @empty

                            <tr>
                                <td colspan="5" class="text-center">
                                    Tidak ada detail
                                </td>
                            </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- SUMMARY -->

                <div class="row mt-3">

                    <div class="col-md-12 text-right">

                        <table class="table table-sm" style="width:300px; float:right;">

                            <tr>
                                <th>Total Item</th>
                                <td>{{ $items->count() }}</td>
                            </tr>

                            <tr>
                                <th>Total Belanja</th>
                                <td>
                                    <b>
                                        Rp {{ number_format($row->total,0,',','.') }}
                                    </b>
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>

            </div>

        </div>
    </div>

</div>

@endforeach

@push('myscript')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session("success") }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

<script>
$(document).on('click', '.delete-confirm', function (e) {

    e.preventDefault();

    let url = $(this).attr('href');

    Swal.fire({
        title: 'Hapus Data?',
        text: "Data pembelian akan ikut terhapus",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = url;
        }

    });

});
</script>

<script>
function hitungRow(row)
{
    let harga = parseFloat($(row).find('.harga').val()) || 0;
    let qty = parseFloat($(row).find('.qty').val()) || 0;

    let subtotal = harga * qty;

    $(row).find('.subtotal').val(subtotal);

    hitungGrandTotal();
}

function hitungGrandTotal()
{
    let total = 0;

    $('#detailTable tbody tr').each(function () {

        let harga = parseFloat($(this).find('.harga').val()) || 0;
        let qty = parseFloat($(this).find('.qty').val()) || 0;

        total += harga * qty;

    });

    $('#grandTotal').val(total);
}

// event input realtime
$(document).on('keyup change', '.harga, .qty', function () {

    let row = $(this).closest('tr');

    hitungRow(row);

});
</script>

<script>
$(document).on('click', '.addRow', function () {

    let newRow = `
    <tr>

        <td>
            <select name="produk[]" class="form-control">
                @foreach($produk as $p)
                    <option value="{{ $p->nama }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="number" name="harga[]" class="form-control harga" value="0">
        </td>

        <td>
            <input type="number" name="qty[]" class="form-control qty" value="1">
        </td>

        <td>
            <input type="number" class="form-control subtotal" value="0" readonly>
        </td>

        <td>
            <button type="button" class="btn btn-danger removeRow">-</button>
        </td>

    </tr>`;

    $('#detailTable tbody').append(newRow);

});
</script>

<script>
$(document).on('click', '.removeRow', function () {

    $(this).closest('tr').remove();

    hitungGrandTotal();

});
</script>

<script>
$(document).ready(function () {

    $('#detailTable tbody tr').each(function () {
        hitungRow(this);
    });

});
</script>

<script>

$(document).on('click', '.addEditRow', function () {

    let id = $(this).data('id');

    $('.editTable' + id + ' tbody').append(`
        <tr>

            <td>
                <select name="produk[]" class="form-control">

                    @foreach($produk as $p)
                    <option value="{{ $p->nama }}">
                        {{ $p->nama }}
                    </option>
                    @endforeach

                </select>
            </td>

            <td>
                <input type="number"
                    name="harga[]"
                    class="form-control hargaEdit"
                    value="0">
            </td>

            <td>
                <input type="number"
                    name="qty[]"
                    class="form-control qtyEdit"
                    value="1">
            </td>

            <td>
                <input type="number"
                    class="form-control"
                    value="0"
                    readonly>
            </td>

            <td>
                <button type="button"
                    class="btn btn-danger removeRow">
                    -
                </button>
            </td>

        </tr>
    `);

});

$(document).on('click', '.removeRow', function () {
    $(this).closest('tr').remove();
});

</script>

@endpush
