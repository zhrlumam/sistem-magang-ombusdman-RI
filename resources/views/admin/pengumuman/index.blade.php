@extends('layouts.admin')

@section('title', 'Manajemen Pengumuman | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Manajemen Pengumuman</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Kelola informasi publik yang muncul di beranda</p>
        </div>
        
        <button onclick="openAddModal()" class="bg-ombu-dark text-white px-8 py-3.5 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg shadow-gray-200 hover:bg-black transition-all flex items-center justify-center gap-3 group">
            <i class="fa-solid fa-bullhorn text-ombu-orange group-hover:scale-110 transition-transform"></i>
            Tulis Pengumuman
        </button>
    </div>

    {{-- Grid Content --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($pengumuman as $p)
        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden group hover:border-ombu-blue transition-all animate-fadeIn">
            <div class="relative h-48 bg-slate-100 overflow-hidden">
                @if($p->gambar)
                    <img src="{{ asset($p->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                        <i class="fa-solid fa-image text-4xl opacity-20"></i>
                    </div>
                @endif
                <div class="absolute top-4 right-4">
                    <span class="px-3 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest {{ $p->status_aktif ? 'bg-green-500 text-white' : 'bg-slate-400 text-white' }} shadow-lg">
                        {{ $p->status_aktif ? 'Publish' : 'Draft' }}
                    </span>
                </div>
            </div>
            
            <div class="p-8">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-[8px] font-black text-ombu-blue uppercase tracking-widest bg-blue-50 px-2 py-1 rounded">{{ $p->kategori }}</span>
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-tighter">{{ \Carbon\Carbon::parse($p->created_at)->translatedFormat('d M Y') }}</span>
                </div>
                <h3 class="text-sm font-black text-slate-900 leading-snug mb-4 line-clamp-2">{{ $p->judul }}</h3>
                <p class="text-[10px] text-slate-500 leading-relaxed line-clamp-3 mb-6 font-medium">{{ strip_tags($p->isi) }}</p>
                
                <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                    <div class="flex items-center gap-2">
                        <button onclick="openEditModal({{ json_encode($p) }})" class="w-8 h-8 rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-ombu-blue hover:bg-white hover:shadow-lg transition-all flex items-center justify-center">
                            <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                        </button>
                        <button onclick="confirmDelete('{{ route('admin.pengumuman.hapus', $p->id) }}', '{{ $loop->iteration }}')" class="w-8 h-8 rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-red-500 hover:bg-white hover:shadow-lg transition-all flex items-center justify-center">
                            <i class="fa-solid fa-trash-alt text-[10px]"></i>
                        </button>
                    </div>
                    @if($p->slug)
                        <a href="{{ route('pengumuman.detail', $p->slug) }}" target="_blank" class="text-[9px] font-black text-ombu-blue uppercase tracking-widest hover:underline">Lihat Detail</a>
                    @else
                        <span class="text-[8px] font-bold text-slate-300 uppercase italic">Slug Belum Ada</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center bg-white rounded-[2.5rem] border border-slate-100">
            <i class="fa-solid fa-newspaper text-slate-100 text-6xl mb-6"></i>
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em]">Belum Ada Pengumuman Terbit</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Modal Add --}}
<div id="modalAdd" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal('modalAdd')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-xl sm:w-full animate-modalEntry">
            <form action="{{ route('admin.pengumuman.simpan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-10 text-center border-b border-slate-50">
                    <div class="w-20 h-20 bg-blue-50 text-ombu-blue rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fa-solid fa-newspaper text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Tulis Pengumuman Baru</h3>
                    <p class="text-xs text-slate-500 font-medium px-4">Informasi ini akan langsung tampil di halaman depan pendaftaran.</p>
                </div>

                <div class="p-10 space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Judul Pengumuman</label>
                        <input type="text" name="judul" required placeholder="Contoh: Pembukaan Batch 1 2026" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Kategori</label>
                            <select name="kategori" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none appearance-none">
                                <option value="INFO">Informasi Umum</option>
                                <option value="SELEKSI">Hasil Seleksi</option>
                                <option value="PENTING">Berita Penting</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Gambar Sampul</label>
                            <input type="file" name="gambar" class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-2xl text-[10px] font-bold text-slate-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Isi Pengumuman</label>
                        <textarea name="isi" rows="6" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 resize-none"></textarea>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-ombu-dark text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-slate-200 hover:bg-black transition-all">Publikasikan Sekarang</button>
                        <button type="button" onclick="closeModal('modalAdd')" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">Simpan Draft</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit (Simplified) --}}
<div id="modalEdit" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal('modalEdit')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-xl sm:w-full animate-modalEntry">
            <form id="formEdit" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="p-10 text-center border-b border-slate-50">
                    <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Edit Pengumuman</h3>
                </div>

                <div class="p-10 space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Judul</label>
                        <input type="text" name="judul" id="edit_judul" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Status Publikasi</label>
                        <select name="status_aktif" id="edit_status" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none">
                            <option value="1">Aktif (Tampil)</option>
                            <option value="0">Draft (Sembunyikan)</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Isi Berita</label>
                        <textarea name="isi" id="edit_isi" rows="6" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none resize-none"></textarea>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-ombu-blue text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-blue-100 hover:bg-blue-800 transition-all">Simpan Perubahan</button>
                        <button type="button" onclick="closeModal('modalEdit')" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Delete --}}
<div id="modalDelete" class="fixed inset-0 z-[70] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal('modalDelete')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <div class="p-10 text-center">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <i class="fa-solid fa-trash-can text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Hapus Pengumuman?</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Anda akan menghapus pengumuman <span id="deleteTargetName" class="font-black text-slate-900"></span>.</p>
            </div>
            <div class="px-10 py-8 bg-slate-50 border-t border-slate-100 flex flex-col gap-3">
                <form id="formDelete" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-red-100 hover:bg-red-600 transition-all">Ya, Hapus Permanen</button>
                </form>
                <button onclick="closeModal('modalDelete')" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">Batal</button>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast" class="fixed top-8 right-8 z-[100] transform translate-x-full transition-all duration-500 ease-out pointer-events-none opacity-0">
    <div class="bg-white rounded-[1.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-slate-50 p-5 flex items-center gap-4 min-w-[300px]">
        <div id="toastIconBox" class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg">
            <i id="toastIcon" class="fa-solid"></i>
        </div>
        <div>
            <p id="toastTitle" class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Sistem</p>
            <p id="toastMessage" class="text-[11px] font-bold text-slate-700"></p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showToast(message, type = 'success') {
        const toast = document.getElementById('toast');
        const iconBox = document.getElementById('toastIconBox');
        const icon = document.getElementById('toastIcon');
        const title = document.getElementById('toastTitle');
        const msg = document.getElementById('toastMessage');

        if (type === 'success') {
            iconBox.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg bg-green-500 shadow-green-100';
            icon.className = 'fa-solid fa-check text-sm';
            title.innerText = 'Berhasil';
        } else {
            iconBox.className = 'w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg bg-red-500 shadow-red-100';
            icon.className = 'fa-solid fa-exclamation-triangle text-sm';
            title.innerText = 'Peringatan';
        }

        msg.innerText = message;
        toast.classList.remove('translate-x-full', 'opacity-0');
        toast.classList.add('translate-x-0', 'opacity-100');

        setTimeout(() => {
            toast.classList.add('translate-x-full', 'opacity-0');
            toast.classList.remove('translate-x-0', 'opacity-100');
        }, 5000);
    }

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif

    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif

    @if($errors->any())
        showToast("{{ $errors->first() }}", 'error');
    @endif

    function openAddModal() {
        document.getElementById('modalAdd').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function openEditModal(data) {
        document.getElementById('formEdit').action = "{{ url('admin/pengumuman') }}/" + data.id;
        document.getElementById('edit_judul').value = data.judul;
        document.getElementById('edit_isi').value = data.isi;
        document.getElementById('edit_status').value = data.status_aktif;
        document.getElementById('modalEdit').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function confirmDelete(url, number) {
        document.getElementById('formDelete').action = url;
        document.getElementById('deleteTargetName').innerText = "Nomor " + number;
        document.getElementById('modalDelete').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endpush

<style>
    @keyframes modalEntry {
        from { opacity: 0; transform: scale(0.95) translateY(20px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .animate-modalEntry { animation: modalEntry 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
</style>

@endsection
