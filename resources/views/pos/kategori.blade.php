@extends('pos.layout.page')
@section('content')
<div class="flex-1 overflow-y-auto p-4 md:p-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Daftar Kategori</h2>
                <p class="text-xs text-gray-500">Total: {{ $kategori->count() }} kategori</p>
            </div>
            <button onclick="openModal()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm flex items-center gap-2 transition-colors">
                <i class="fa-solid fa-plus"></i> Tambah Kategori
            </button>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Kategori</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Jumlah Produk</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="tableBody">
                    @forelse($kategori as $k)
                    <tr class="hover:bg-gray-50 transition-colors" id="row-{{ $k->id }}">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $k->id }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                                    <i class="fa-solid fa-tag text-amber-600 text-sm"></i>
                                </div>
                                <span class="font-medium text-gray-800">{{ $k->kategori }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full">
                                {{ DB::table('produk')->where('kategori', $k->kategori)->count() }} produk
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button
                                onclick="editKategori('{{ $k->id }}','{{ $k->kategori }}')"
                                class="text-blue-600 hover:text-blue-800 mx-1"
                                title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button onclick="deleteKategori({{ $k->id }}, '{{ $k->kategori }}')" class="text-red-600 hover:text-red-800 mx-1" title="Hapus">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-gray-400">
                            <i class="fa-solid fa-folder-open text-4xl mb-2 opacity-30"></i>
                            <p>Belum ada kategori</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form -->
<div id="formModal" class="fixed inset-0 bg-black bg-opacity-60 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-lg text-gray-800" id="modalTitle">Tambah Kategori</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-xmark text-xl"></i></button>
        </div>
        <form id="kategoriForm" class="p-6 space-y-4">
            <input type="hidden" id="kategoriId">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori (max 10 karakter)</label>
                <input type="text" id="kategori" maxlength="10" required
                    class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none"
                    placeholder="Contoh: Kopi">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2.5 rounded-lg">Batal</button>
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2.5 rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function openModal(){

        document.getElementById('modalTitle').innerHTML='Tambah Kategori';

        document.getElementById('kategoriId').value='';
        document.getElementById('kategori').value='';

        document.getElementById('formModal').classList.remove('hidden');
        document.getElementById('formModal').classList.add('flex');

    }

    function closeModal() {
        document.getElementById('formModal').classList.add('hidden');
        document.getElementById('formModal').classList.remove('flex');
    }

    function editKategori(id, kategori)
    {
        document.getElementById('modalTitle').innerHTML='Edit Kategori';

        document.getElementById('kategoriId').value=id;
        document.getElementById('kategori').value=kategori;

        document.getElementById('formModal').classList.remove('hidden');
        document.getElementById('formModal').classList.add('flex');
    }

    function deleteKategori(id,nama)
    {

    Swal.fire({
        title:'Hapus Kategori?',
        text:'Kategori "'+nama+'" akan dihapus.',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#d33',
        cancelButtonColor:'#6b7280',
        confirmButtonText:'Ya, Hapus',
        cancelButtonText:'Batal'
    }).then((result)=>{

        if(result.isConfirmed){

            fetch('/pos/kategori/delete',{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':csrfToken,
                    'Accept':'application/json'
                },
                body:JSON.stringify({
                    id:id
                })
            })
            .then(r=>r.json())
            .then(res=>{

                Swal.fire({
                    icon:'success',
                    title:'Berhasil',
                    text:res.message,
                    timer:1500,
                    showConfirmButton:false
                }).then(()=>{
                    location.reload();
                });

            });

        }

    });

    }

    document.getElementById('kategoriForm').addEventListener('submit', function (e) {

        e.preventDefault();

        const id = document.getElementById('kategoriId').value;
        const kategori = document.getElementById('kategori').value;

        const url = id === ''
            ? '/pos/kategori/store'
            : '/pos/kategori/update';

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                id: id,
                kategori: kategori
            })
        })
        .then(response => response.json())   // <-- Ubah menjadi JSON
        .then(res => {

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

                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: res.message
                });

            }

        })
        .catch(err => {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Terjadi kesalahan pada server.'
            });

            console.error(err);

        });

    });
</script>
@endpush
