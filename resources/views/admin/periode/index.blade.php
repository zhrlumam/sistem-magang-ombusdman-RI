@extends('layouts.admin')

@section('title', 'Manajemen Batch | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Manajemen Batch Magang</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Definisikan rentang waktu pendaftaran sistem</p>
        </div>
        
        <button onclick="openCreateModal()" class="bg-ombu-dark text-white px-8 py-3.5 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg shadow-gray-200 hover:bg-black transition-all flex items-center justify-center gap-3 group">
            <i class="fa-solid fa-plus-circle text-ombu-orange group-hover:scale-110 transition-transform"></i>
            Buat Batch Baru
        </button>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
            <div>
                <h3 class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em]">Daftar Periode Tersedia</h3>
                <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-tight italic">Total {{ count($periode) }} Batch Ditemukan</p>
            </div>
            <div class="flex gap-2">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-50">
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center w-16">No</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Informasi Batch</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Durasi Pelaksanaan</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Kuota</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Status Sistem</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($periode as $p)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-4 md:px-8 py-4 md:py-6 text-center">
                            <span class="text-[11px] font-bold text-slate-400 group-hover:text-ombu-blue transition-colors">{{ $loop->iteration }}</span>
                        </td>
                        <td class="px-4 md:px-8 py-4 md:py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-100 group-hover:bg-ombu-blue group-hover:text-white transition-all duration-500">
                                    <i class="fa-solid fa-calendar-check text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-slate-900 mb-0.5">{{ $p->nama_periode }}</p>
                                    <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest leading-none">Siklus Reguler</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <div class="inline-flex flex-col items-center">
                                <p class="text-[11px] font-bold text-slate-600 leading-none mb-1">
                                    {{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }}
                                </p>
                                <span class="text-[8px] text-slate-300 font-black uppercase tracking-widest">
                                    {{ \Carbon\Carbon::parse($p->tanggal_mulai)->diffInDays($p->tanggal_selesai) }} Hari Kalender
                                </span>
                            </div>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            <div class="inline-flex flex-col items-center">
                                <p class="text-[11px] font-bold text-slate-700 leading-none mb-1">
                                    {{ $p->kuota_terisi }} / {{ $p->total_kuota }}
                                </p>
                                <span class="text-[8px] text-slate-300 font-black uppercase tracking-widest">
                                    Terisi / Total
                                </span>
                            </div>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            @if($p->status_aktif)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 text-green-600 rounded-full text-[9px] font-black uppercase tracking-widest border border-green-100">
                                    <span class="w-1 h-1 bg-green-500 rounded-full animate-pulse"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 text-slate-400 rounded-full text-[9px] font-black uppercase tracking-widest border border-slate-100">
                                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                    Non-Aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 md:px-8 py-4 md:py-6 text-right">
                            <div class="flex items-center justify-end gap-2 transition-all duration-300">
                                <button onclick="openEditModal({{ json_encode($p) }})" title="Edit Periode" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-ombu-blue hover:bg-white hover:shadow-lg hover:shadow-blue-100/50 transition-all">
                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                </button>
                                <button onclick="confirmDelete('{{ route('admin.periode.hapus', $p->id) }}', '{{ $p->nama_periode }}')" title="Hapus Periode" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-red-500 hover:bg-white hover:shadow-lg hover:shadow-red-100/50 transition-all">
                                    <i class="fa-solid fa-trash-alt text-[10px]"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-4">
                                    <i class="fa-solid fa-calendar-xmark text-slate-200 text-2xl"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-800 uppercase">Belum Ada Data</h3>
                                <p class="text-[10px] text-slate-400 font-medium mt-1 uppercase tracking-widest">Data periode magang akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-8 bg-slate-50/50 flex items-center justify-center border-t border-slate-50">
            <p class="text-[9px] text-slate-400 font-black uppercase tracking-[0.4em] opacity-30 italic leading-none">Database Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim - Ombudsman RI</p>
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

{{-- Modal Batch (Simplified Style) --}}
<div id="modalBatch" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <form id="formBatch" action="" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                
                <div class="p-10 text-center">
                    <div class="w-20 h-20 bg-blue-50 text-ombu-blue rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i id="modalIcon" class="fa-solid fa-calendar-plus text-2xl"></i>
                    </div>
                    <h3 id="modalTitle" class="text-xl font-black text-slate-900 tracking-tight mb-2">Detail Batch</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed px-4">
                        Lengkapi informasi periode pendaftaran magang di bawah ini.
                    </p>
                </div>

                <div class="px-10 pb-10 space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Nama Periode</label>
                        <input type="text" name="nama_periode" id="nama_periode" required placeholder="Contoh: Batch I - 2026" 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" required 
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" required 
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Total Kuota Batch</label>
                        <input type="number" name="total_kuota" id="total_kuota" required min="0" placeholder="Contoh: 10" 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                    </div>

                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-power-off text-ombu-blue text-xs"></i>
                            <span class="text-[10px] font-black text-slate-900 uppercase tracking-widest">Aktivasi Batch</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="status_aktif" id="status_aktif" value="1" class="sr-only peer">
                            <div class="w-10 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-ombu-blue"></div>
                        </label>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-ombu-dark text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-slate-200 hover:bg-black transition-all">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="closeModal()" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">
                            Batalkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Delete Confirmation --}}
<div id="modalDelete" class="fixed inset-0 z-[70] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeDeleteModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <div class="p-10 text-center">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <i class="fa-solid fa-trash-can text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Hapus Periode?</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Anda akan menghapus <span id="deleteTargetName" class="font-black text-slate-900"></span>. <br>Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="px-10 py-8 bg-slate-50 border-t border-slate-100 flex flex-col gap-3">
                <form id="formDelete" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-red-100 hover:bg-red-600 transition-all">
                        Ya, Hapus Permanen
                    </button>
                </form>
                <button onclick="closeDeleteModal()" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">
                    Batal
                </button>
            </div>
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

    function openCreateModal() {
        document.getElementById('modalTitle').innerText = 'Buat Batch Baru';
        document.getElementById('modalIcon').className = 'fa-solid fa-calendar-plus text-2xl';
        document.getElementById('formBatch').action = "{{ route('admin.periode.simpan') }}";
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('nama_periode').value = '';
        document.getElementById('tanggal_mulai').value = '';
        document.getElementById('tanggal_selesai').value = '';
        document.getElementById('total_kuota').value = '';
        document.getElementById('status_aktif').checked = false;
        document.getElementById('modalBatch').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = 'Edit Detail Batch';
        document.getElementById('modalIcon').className = 'fa-solid fa-calendar-day text-2xl';
        document.getElementById('formBatch').action = "{{ url('admin/periode') }}/" + data.id;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('nama_periode').value = data.nama_periode;
        document.getElementById('tanggal_mulai').value = data.tanggal_mulai;
        document.getElementById('tanggal_selesai').value = data.tanggal_selesai;
        document.getElementById('total_kuota').value = data.total_kuota;
        document.getElementById('status_aktif').checked = data.status_aktif == 1;
        document.getElementById('modalBatch').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        document.getElementById('modalBatch').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function confirmDelete(url, name) {
        document.getElementById('formDelete').action = url;
        document.getElementById('deleteTargetName').innerText = name;
        document.getElementById('modalDelete').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.add('hidden');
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
</style>

@endsection
