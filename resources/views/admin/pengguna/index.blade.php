@extends('layouts.admin')

@section('title', 'Manajemen Petugas | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Manajemen Pengguna Sistem</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Kelola hak akses petugas dan administrator</p>
        </div>
        
        <button onclick="openAddModal()" class="bg-ombu-dark text-white px-8 py-3.5 rounded-2xl text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg shadow-gray-200 hover:bg-black transition-all flex items-center justify-center gap-3 group">
            <i class="fa-solid fa-user-plus text-ombu-orange group-hover:scale-110 transition-transform"></i>
            Tambah Petugas
        </button>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-50">
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center w-16">No</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Nama Petugas</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Hak Akses / Role</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($pengguna as $p)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-4 md:px-8 py-4 md:py-6 text-center">
                            <span class="text-[11px] font-bold text-slate-400 group-hover:text-ombu-blue transition-colors">{{ $loop->iteration }}</span>
                        </td>
                        <td class="px-4 md:px-8 py-4 md:py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 {{ $p->role == 'super_admin' ? 'bg-orange-50 text-ombu-orange' : 'bg-blue-50 text-ombu-blue' }} rounded-xl flex items-center justify-center border border-white shadow-sm transition-all duration-500">
                                    <i class="fa-solid {{ $p->role == 'super_admin' ? 'fa-shield-halved' : 'fa-user-tie' }} text-xs"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-slate-900 mb-0.5">{{ $p->nama }}</p>
                                    <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest leading-none">{{ $p->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            <span class="px-3 py-1 rounded-lg text-[8px] font-black uppercase tracking-widest {{ $p->role == 'super_admin' ? 'bg-orange-50 text-ombu-orange' : 'bg-blue-50 text-ombu-blue' }}">
                                {{ str_replace('_', ' ', $p->role) }}
                            </span>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            @if($p->status_aktif)
                                <span class="w-2 h-2 bg-green-500 rounded-full inline-block" title="Aktif"></span>
                            @else
                                <span class="w-2 h-2 bg-slate-200 rounded-full inline-block" title="Nonaktif"></span>
                            @endif
                        </td>
                        <td class="px-4 md:px-8 py-4 md:py-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button onclick="openResetModal('{{ route('admin.mahasiswa.reset-password', $p->id) }}', '{{ $p->nama }}')" title="Reset Password" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-ombu-orange hover:bg-white hover:shadow-lg hover:shadow-orange-100/50 transition-all">
                                    <i class="fa-solid fa-key text-[10px]"></i>
                                </button>
                                @if($p->id !== auth()->id())
                                <button onclick="confirmDelete('{{ route('admin.pengguna.hapus', $p->id) }}', '{{ $loop->iteration }}')" title="Hapus Akses" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-red-500 hover:bg-white hover:shadow-lg hover:shadow-red-100/50 transition-all">
                                    <i class="fa-solid fa-trash-alt text-[10px]"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-20 text-center">
                            <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Belum ada petugas tambahan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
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

{{-- Modal Add Petugas (Center Style) --}}
<div id="modalAdd" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal('modalAdd')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <form action="{{ route('admin.pengguna.simpan') }}" method="POST">
                @csrf
                <div class="p-10 text-center">
                    <div class="w-20 h-20 bg-blue-50 text-ombu-blue rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fa-solid fa-user-shield text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Tambah Petugas</h3>
                    <p class="text-xs text-slate-500 font-medium leading-relaxed px-4">Dafrarkan akun admin baru untuk mengelola sistem.</p>
                </div>

                <div class="px-10 pb-10 space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Nama Lengkap</label>
                        <input type="text" name="nama" required placeholder="Nama Petugas" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Alamat Email</label>
                        <input type="email" name="email" required placeholder="email@ombudsman.go.id" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Role / Hak Akses</label>
                            <select name="role" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none appearance-none">
                                <option value="admin">Admin Seleksi</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Password Awal</label>
                            <input type="password" name="password" required placeholder="••••••••" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none">
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-ombu-dark text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-slate-200 hover:bg-black transition-all">
                            Simpan Akun Petugas
                        </button>
                        <button type="button" onclick="closeModal('modalAdd')" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">
                            Batalkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Reset Password (Center Style) --}}
<div id="modalReset" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal('modalReset')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <form id="formReset" action="" method="POST">
                @csrf
                <div class="p-10 text-center">
                    <div class="w-20 h-20 bg-orange-50 text-ombu-orange rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                        <i class="fa-solid fa-key text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Reset Password Petugas</h3>
                    <p id="resetTargetName" class="text-xs text-slate-500 font-medium leading-relaxed px-4">Nama Petugas</p>
                </div>

                <div class="px-10 pb-10 space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Password Baru</label>
                        <input type="text" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none">
                    </div>

                    <div class="pt-4 flex flex-col gap-3">
                        <button type="submit" class="w-full bg-ombu-dark text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-slate-200 hover:bg-black transition-all">
                            Update Password
                        </button>
                        <button type="button" onclick="closeModal('modalReset')" class="w-full py-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] hover:text-slate-900 transition-all">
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
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeModal('modalDelete')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <div class="p-10 text-center">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <i class="fa-solid fa-user-minus text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Hapus Akses Petugas?</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">Anda akan menghapus <span id="deleteTargetName" class="font-black text-slate-900"></span>. <br>Tindakan ini tidak dapat dibatalkan.</p>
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

    @if(session('success')) showToast("{{ session('success') }}", 'success'); @endif

    function openAddModal() {
        document.getElementById('modalAdd').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function openResetModal(url, name) {
        document.getElementById('formReset').action = url;
        document.getElementById('resetTargetName').innerText = name;
        document.getElementById('modalReset').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function confirmDelete(url, number) {
        document.getElementById('formDelete').action = url;
        document.getElementById('deleteTargetName').innerText = "Petugas Nomor " + number;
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
</style>

@endsection
