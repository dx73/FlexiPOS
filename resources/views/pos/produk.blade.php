@extends('pos.layout.page')
@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Produk</h2>
                <p class="text-xs text-gray-500">Total: {{ $produk->count() }} produk</p>
            </div>
            <button onclick="openModal()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-plus"></i> Tambah Produk
            </button>
        </div>

        <!-- ================= MOBILE CARD VIEW ================= -->
        <div class="md:hidden">
            @forelse($produk as $p)
                <div class="bg-white border-b border-gray-100 p-4 last:border-0">
                    <div class="flex gap-3 mb-3">
                        <img src="{{ asset('produk/'.$p->foto) }}"
                            onerror="this.src='{{ asset('produk/noimage.jpg') }}'"
                            class="w-16 h-16 rounded-lg object-cover border border-gray-200 flex-shrink-0">

                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-800 text-sm mb-1 truncate">{{ $p->nama }}</h3>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-semibold">
                                    {{ $p->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full {{ $p->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} text-[10px] font-semibold">
                                    Stok: {{ $p->stok }}
                                </span>
                            </div>
                            <p class="text-amber-600 font-bold text-sm">Rp {{ number_format($p->eceran,0,',','.') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 mb-3 text-xs">
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-gray-500 text-[10px] uppercase">Grosir</p>
                            <p class="font-semibold text-gray-700">Rp {{ number_format($p->grosir,0,',','.') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-2">
                            <p class="text-gray-500 text-[10px] uppercase">Partai</p>
                            <p class="font-semibold text-gray-700">Rp {{ number_format($p->partai,0,',','.') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        @if($p->barcode)
                            <div class="flex items-center gap-1 text-xs text-gray-500">
                                <i class="fa-solid fa-barcode"></i>
                                <span class="font-mono">{{ $p->barcode }}</span>
                            </div>
                        @else
                            <div></div>
                        @endif

                        <div class="flex gap-2">
                            <button onclick="editProduk('{{ $p->id }}')" class="flex items-center gap-1 bg-blue-50 hover:bg-blue-100 active:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>
                            <button onclick="deleteProduk({{ $p->id }}, '{{ $p->nama }}')" class="flex items-center gap-1 bg-red-50 hover:bg-red-100 active:bg-red-200 text-red-700 px-3 py-2 rounded-lg text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-16 text-center text-gray-400">
                    <i class="fa-solid fa-folder-open text-5xl mb-3 opacity-20"></i>
                    <p class="font-medium">Belum ada produk</p>
                    <p class="text-xs mt-1">Klik tombol "Tambah Produk" untuk memulai</p>
                </div>
            @endforelse
        </div>

        <!-- ================= DESKTOP TABLE VIEW ================= -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Produk</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Stok</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Eceran</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Grosir</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Partai</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Barcode</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Foto</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="tableBody">
                    @forelse($produk as $p)
                    <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $p->id }}">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $p->id }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                                    <i class="fa-solid fa-box text-amber-600 text-sm"></i>
                                </div>
                                <span class="font-medium text-gray-800">{{ $p->nama }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ $p->nama_kategori ?? 'Tanpa Kategori' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 rounded-full {{ $p->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} font-semibold">
                                {{ $p->stok }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($p->eceran,0,',','.') }}</td>
                        <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($p->grosir,0,',','.') }}</td>
                        <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($p->partai,0,',','.') }}</td>
                        <td class="px-4 py-3 text-center text-sm font-mono">{{ $p->barcode }}</td>
                        <td class="px-4 py-3 text-center">
                            <img src="{{ asset('produk/'.$p->foto) }}"
                                onerror="this.src='{{ asset('produk/noimage.jpg') }}'"
                                class="w-12 h-12 rounded-lg object-cover border mx-auto">
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="editProduk('{{ $p->id }}')" class="text-blue-600 hover:text-blue-800 hover:bg-blue-50 p-2 rounded-lg transition-colors mx-1" title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button onclick="deleteProduk({{ $p->id }}, '{{ $p->nama }}')" class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-colors mx-1" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-solid fa-folder-open text-4xl mb-2 opacity-30"></i>
                            <p>Belum ada produk</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Modal Form (STRUKTUR DIPERBAIKI) -->
<div id="formModal" class="fixed inset-0 bg-black/60 hidden items-start md:items-center justify-center z-50 p-4 overflow-y-auto">
    <!-- Tambahkan flex flex-col max-h-[90vh] agar scroll bekerja sempurna -->
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden flex flex-col max-h-[90vh]">

        <!-- Header (Tidak di-scroll) -->
        <div class="p-4 bg-gray-50 border-b flex justify-between items-center flex-shrink-0">
            <h3 class="font-bold text-lg text-gray-800" id="modalTitle">Tambah Produk</h3>
            <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-red-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Form Wrapper (Area yang di-scroll, DAN membungkus footer) -->
        <form id="produkForm" enctype="multipart/form-data" class="flex-1 overflow-y-auto">
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                <input type="hidden" id="id" name="id">

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" maxlength="50" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-amber-500 outline-none" placeholder="Nama Produk">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select id="kategori" name="kategori" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 focus:border-amber-500 outline-none">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Stok -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Stok <span class="text-red-500">*</span></label>
                    <input type="number" id="stok" name="stok" value="0" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5">
                </div>

                <!-- Barcode -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Barcode</label>
                    <input type="text" id="barcode" name="barcode" maxlength="30" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5" placeholder="Opsional">
                </div>

                <!-- Harga Eceran -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Harga Eceran <span class="text-red-500">*</span></label>
                    <input type="number" id="eceran" name="eceran" value="0" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5">
                </div>

                <!-- Harga Grosir -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Harga Grosir <span class="text-red-500">*</span></label>
                    <input type="number" id="grosir" name="grosir" value="0" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5">
                </div>

                <!-- Harga Partai -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Harga Partai <span class="text-red-500">*</span></label>
                    <input type="number" id="partai" name="partai" value="0" required class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5">
                </div>

                <!-- Upload Foto -->
                <div>
                    <label class="block text-sm font-semibold mb-2">Foto Produk</label>
                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/jpg" class="w-full border-2 border-gray-200 rounded-lg p-2 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    <img id="previewFoto" src="" class="hidden mt-3 w-28 h-28 rounded-lg border object-cover">
                </div>

                <!-- Keterangan -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">Keterangan</label>
                    <textarea id="ket" name="ket" rows="3" class="w-full border-2 border-gray-200 rounded-lg px-4 py-2.5 resize-none" placeholder="Keterangan tambahan..."></textarea>
                </div>
            </div>

            <!-- Footer (DIPINDAHKAN KE DALAM FORM, dan dibuat sticky) -->
            <div class="border-t bg-gray-50 p-4 flex justify-end gap-3 sticky bottom-0 z-10">
                <button type="button" onclick="closeModal()" class="px-6 py-2.5 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-700 font-semibold">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-semibold">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // 1. Preview Foto saat file dipilih
    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('previewFoto');
                img.src = e.target.result;
                img.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    function openModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Produk';
        document.getElementById('produkForm').reset();
        document.getElementById('id').value = '';

        const img = document.getElementById('previewFoto');
        img.src = '';
        img.classList.add('hidden');

        document.getElementById('formModal').classList.remove('hidden');
        document.getElementById('formModal').classList.add('flex');
    }

    function closeModal() {
        document.getElementById('formModal').classList.add('hidden');
        document.getElementById('formModal').classList.remove('flex');
    }

    function editProduk(id) {
        fetch('/pos/produk/edit?id=' + id)
            .then(r => r.json())
            .then(res => {
                if (!res.success) {
                    Swal.fire('Error', res.message, 'error');
                    return;
                }

                const p = res.data;
                document.getElementById('modalTitle').innerText = 'Edit Produk';
                document.getElementById('id').value = p.id;
                document.getElementById('nama').value = p.nama;
                document.getElementById('kategori').value = p.kategori;
                document.getElementById('stok').value = p.stok;
                document.getElementById('eceran').value = p.eceran;
                document.getElementById('grosir').value = p.grosir;
                document.getElementById('partai').value = p.partai;
                document.getElementById('barcode').value = p.barcode || '';
                document.getElementById('ket').value = p.ket || '';

                const img = document.getElementById('previewFoto');
                if (p.foto) {
                    img.src = '/produk/' + p.foto;
                    img.classList.remove('hidden');
                } else {
                    img.src = '';
                    img.classList.add('hidden');
                }

                document.getElementById('formModal').classList.remove('hidden');
                document.getElementById('formModal').classList.add('flex');
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Gagal memuat data produk', 'error');
            });
    }

    function deleteProduk(id, nama) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: 'Produk "' + nama + '" akan dihapus secara permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('/pos/produk/delete', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Gagal', res.message, 'error');
                    }
                })
                .catch(err => {
                    Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
                });
            }
        });
    }

    // 2. Handle Submit Form
    document.getElementById('produkForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const id = document.getElementById('id').value;
        const url = id === '' ? '/pos/produk/store' : '/pos/produk/update';

        // Gunakan FormData karena ada input type="file"
        const formData = new FormData(this);
        formData.append('_token', csrfToken);

        const submitBtn = this.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Menyimpan...';
        submitBtn.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(res => {
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;

            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    closeModal();
                    location.reload();
                });
            } else {
                Swal.fire('Peringatan', res.message || 'Terjadi kesalahan validasi', 'warning');
            }
        })
        .catch(err => {
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
            Swal.fire('Error', 'Terjadi kesalahan pada server.', 'error');
            console.error(err);
        });
    });
</script>
@endpush
