@extends('layouts.admin')

@section('title', 'Database Mahasiswa | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Database Mahasiswa</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Daftar seluruh mahasiswa yang telah mendaftar</p>
        </div>
        
        <div class="flex items-center justify-center md:justify-start gap-3">
            <div class="bg-white px-5 py-2.5 rounded-2xl border border-gray-100 flex items-center gap-3 shadow-sm">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Total: {{ count($mahasiswa) }} Mahasiswa</span>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-gray-50">
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-16">No</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Data Mahasiswa</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Akademik</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Kontak</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($mahasiswa as $m)
                    <tr class="hover:bg-gray-50/50 transition-all group">
                        <td class="px-8 py-6 text-center">
                            <span class="text-[11px] font-bold text-gray-400 group-hover:text-ombu-blue transition-colors">{{ $loop->iteration }}</span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-gray-50 rounded-xl overflow-hidden border border-gray-100 group-hover:border-ombu-blue/30 transition-colors">
                                    @if($m->profil?->foto)
                                        <img src="{{ asset($m->profil->foto) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <i class="fa-solid fa-user-graduate text-xs"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-gray-900 mb-0.5">{{ $m->nama }}</p>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest leading-none">{{ $m->profil?->nim ?? 'NIM -' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            <p class="text-[11px] font-bold text-gray-700 leading-none mb-1">{{ $m->profil?->kampus ?? '-' }}</p>
                            <span class="text-[9px] text-gray-300 font-bold uppercase tracking-widest italic">{{ $m->profil?->prodi ?? '-' }}</span>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            <p class="text-[11px] font-bold text-ombu-blue leading-none mb-1">{{ $m->email }}</p>
                            <p class="text-[9px] text-gray-300 font-bold uppercase tracking-widest italic">{{ $m->profil?->no_hp ?? '-' }}</p>
                        </td>
                        <td class="px-4 md:px-8 py-4 md:py-6 text-right">
                            <div class="flex items-center justify-end gap-3 transition-all duration-300">
                                <button onclick="openResetModal('{{ route('admin.mahasiswa.reset-password', $m->id) }}', '{{ $m->nama }}')" 
                                        title="Reset Password" 
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-50 hover:bg-amber-500 hover:text-white border border-amber-100/60 text-amber-700 transition-all duration-300 text-[10px] font-bold uppercase tracking-wider shadow-sm hover:shadow-md hover:shadow-amber-100/80 hover:-translate-y-0.5">
                                    <i class="fa-solid fa-key text-[10px]"></i>
                                    <span>Reset Sandi</span>
                                </button>
                                <button onclick="confirmDelete('{{ route('admin.mahasiswa.hapus', $m->id) }}', '{{ $loop->iteration }}')" 
                                        title="Hapus Akun" 
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-500 hover:text-white border border-red-100/60 text-red-600 transition-all duration-300 text-[10px] font-bold uppercase tracking-wider shadow-sm hover:shadow-md hover:shadow-red-100/80 hover:-translate-y-0.5">
                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-4 text-slate-200">
                                    <i class="fa-solid fa-user-slash text-2xl"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-800 uppercase">Tidak Ada Data</h3>
                                <p class="text-[10px] text-slate-400 font-medium mt-1 uppercase tracking-widest italic">Belum ada mahasiswa yang mendaftar.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-8 bg-gray-50/50 flex items-center justify-center border-t border-gray-50">
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-[0.4em] opacity-30 italic leading-none">Management System - Ombudsman RI Jatim</p>
        </div>
    </div>

    {{-- Pagination Links --}}
    <div class="mt-8 px-4">
        {{ $mahasiswa->links() }}
    </div>
</div>

{{-- Toast Notification --}}
<div id="toast" class="fixed top-8 right-8 z-[100] transform translate-x-full transition-all duration-500 ease-out pointer-events-none opacity-0">
    <div class="bg-white rounded-[1.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] border border-gray-50 p-5 flex items-center gap-4 min-w-[300px]">
        <div id="toastIconBox" class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0 shadow-lg">
            <i id="toastIcon" class="fa-solid"></i>
        </div>
        <div>
            <p id="toastTitle" class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-0.5">Sistem</p>
            <p id="toastMessage" class="text-[11px] font-bold text-gray-700"></p>
        </div>
    </div>
</div>

{{-- Modal Reset Password (Center Style) --}}
<div id="modalReset" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeResetModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <form id="formReset" action="" method="POST">
                @csrf
                <div class="p-10 text-center">
                    <div class="w-20 h-20 bg-orange-50 text-ombu-orange rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fa-solid fa-shield-keyhole text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 tracking-tight mb-2">Ganti Kata Sandi</h3>
                    <p id="resetTargetName" class="text-xs text-gray-500 font-medium leading-relaxed px-4">Mahasiswa</p>
                </div>

                <div class="px-10 pb-10 space-y-6">
                    <div>
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2 block ml-1">Kata Sandi Baru</label>
                        <input type="text" name="password" required minlength="6" placeholder="Minimal 6 karakter" 
                            class="w-full px-5 py-4 bg-gray-50 border border-gray-100 rounded-2xl text-xs font-bold text-gray-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                        <p class="text-[9px] text-gray-400 font-bold mt-3 italic text-center px-4 leading-relaxed">
                            * Berikan kata sandi baru ini kepada mahasiswa agar mereka bisa login kembali.
                        </p>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-ombu-dark text-white py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg shadow-gray-200 hover:bg-black transition-all">
                            Perbarui Kata Sandi
                        </button>
                        <button type="button" onclick="closeResetModal()" class="w-full py-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] hover:text-gray-900 transition-all">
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
                    <i class="fa-solid fa-user-minus text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 tracking-tight mb-2">Hapus Akun?</h3>
                <p class="text-xs text-gray-500 font-medium leading-relaxed">
                    Anda akan menghapus <span id="deleteTargetName" class="font-bold text-gray-900"></span>. <br>Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="px-10 py-8 bg-gray-50 border-t border-gray-100 flex flex-col gap-3">
                <form id="formDelete" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 text-white py-4 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg shadow-red-100 hover:bg-red-600 transition-all">
                        Ya, Hapus Permanen
                    </button>
                </form>
                <button onclick="closeDeleteModal()" class="w-full py-4 text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] hover:text-gray-900 transition-all">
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

    function openResetModal(url, name) {
        document.getElementById('formReset').action = url;
        document.getElementById('resetTargetName').innerText = name;
        document.getElementById('modalReset').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeResetModal() {
        document.getElementById('modalReset').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    function confirmDelete(url, number) {
        document.getElementById('formDelete').action = url;
        document.getElementById('deleteTargetName').innerText = "Mahasiswa Nomor " + number;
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
