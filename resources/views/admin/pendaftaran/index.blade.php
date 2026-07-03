@extends('layouts.admin')

@section('title', 'Riwayat Pendaftaran | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Riwayat Pendaftaran</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Rekapitulasi seluruh mahasiswa yang telah mendaftar</p>
        </div>
        <div class="flex items-center justify-center md:justify-start gap-3">
            <a href="{{ route('admin.pendaftaran.pdf') }}" target="_blank" class="bg-white border border-gray-100 text-gray-500 px-6 py-3 rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 transition-all flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-pdf text-red-400"></i> Export PDF
            </a>
            <a href="{{ route('admin.pendaftaran.excel') }}" class="bg-white border border-gray-100 text-gray-500 px-6 py-3 rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 transition-all flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-excel text-green-500"></i> Export Excel
            </a>
        </div>
    </div>

{{-- Search & Filter Bar --}}
<div class="mb-6 flex flex-col md:flex-row gap-4">
    <div class="relative flex-1 group">
        <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 text-xs group-focus-within:text-ombu-blue transition-colors"></i>
        <input type="text" id="pendaftaranSearch" placeholder="Cari nama mahasiswa atau universitas..." 
               class="w-full bg-white border border-slate-100 rounded-2xl py-4 pl-12 pr-6 text-xs font-medium focus:outline-none focus:border-ombu-blue transition-all">
    </div>
</div>

{{-- Main Table Section --}}
<div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden mb-12">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse" id="pendaftaranTable">
            <thead>
                <tr class="bg-slate-50/50 border-b border-slate-50">
                    <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center w-16">No</th>
                    <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Mahasiswa & Institusi</th>
                    <th class="px-6 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Periode</th>
                    <th class="px-6 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Status Akhir</th>
                    <th class="px-8 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($pendaftaran as $p)
                <tr class="hover:bg-slate-50/50 transition-all group table-row-item">
                    <td class="px-4 md:px-8 py-4 md:py-6 text-center">
                        <span class="text-[11px] font-bold text-slate-400 group-hover:text-ombu-blue transition-colors">{{ $loop->iteration }}</span>
                    </td>
                    <td class="px-4 md:px-8 py-4 md:py-6">
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-4 group cursor-pointer" onclick="window.location='{{ route('admin.pendaftaran.detail', $p->id) }}'">
                                @if($p->pengguna?->profil?->foto)
                                    <img src="{{ asset($p->pengguna->profil->foto) }}" alt="{{ $p->pengguna?->nama ?? 'Pengguna' }}" class="w-10 h-10 object-cover rounded-xl border border-slate-100 group-hover:border-ombu-blue transition-colors shadow-sm">
                                @else
                                    <div class="w-10 h-10 bg-slate-50 flex items-center justify-center text-ombu-blue rounded-xl border border-slate-100">
                                        <i class="fa-solid fa-user text-xs"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-800 mb-0.5 student-name">{{ $p->pengguna?->nama ?? 'Pengguna Dihapus' }}</p>
                                <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest student-campus leading-none">
                                    {{ $p->pengguna?->profil?->kampus ?? 'Umum' }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                        <p class="text-[11px] font-bold text-slate-600 leading-none mb-1 text-period">{{ $p->periode?->nama_periode ?? 'Periode Dihapus' }}</p>
                        <p class="text-[8px] text-slate-300 font-black uppercase tracking-widest">Batch Aktif</p>
                    </td>
                    <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                        @php
                            $statusStyle = [
                                'diterima' => 'bg-green-50 text-green-600 border-green-100',
                                'ditolak' => 'bg-red-50 text-red-500 border-red-100',
                                'diproses' => 'bg-blue-50 text-blue-600 border-blue-100',
                                'menunggu_verifikasi' => 'bg-amber-50 text-amber-600 border-amber-100',
                            ][$p->status] ?? 'bg-slate-50 text-slate-400 border-slate-100';
                            
                            $statusLabel = [
                                'diterima' => 'Diterima',
                                'ditolak' => 'Ditolak',
                                'diproses' => 'Diproses',
                                'menunggu_verifikasi' => 'Antrean',
                            ][$p->status] ?? $p->status;
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border {{ $statusStyle }}">
                            <span class="w-1 h-1 rounded-full bg-current"></span>
                            {{ $statusLabel }}
                        </span>
                    </td>
                    <td class="px-4 md:px-8 py-4 md:py-6 text-right">
                        <div class="flex items-center justify-end gap-2 transition-all duration-300">
                            <a href="{{ route('admin.pendaftaran.detail', $p->id) }}" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-ombu-blue hover:bg-white hover:shadow-lg hover:shadow-blue-100/50 transition-all" title="Detail / Verifikasi">
                                <i class="fa-solid fa-eye text-[10px]"></i>
                            </a>
                            @if(auth()->user()->role == 'super_admin')
                            <button onclick="confirmDelete('{{ route('admin.pendaftaran.hapus', $p->id) }}', '{{ addslashes($p->pengguna?->nama ?? 'Data') }}')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-red-500 hover:bg-white hover:shadow-lg hover:shadow-red-100/50 transition-all" title="Hapus Pendaftaran">
                                <i class="fa-solid fa-trash-alt text-[10px]"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-200 mx-auto mb-4">
                            <i class="fa-solid fa-folder-open text-2xl"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase">Belum ada data</h3>
                        <p class="text-[10px] text-slate-400 font-medium mt-1 uppercase tracking-widest">Data pendaftaran akan muncul di sini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination Links --}}
    <div class="mt-8 px-4 mb-10">
        {{ $pendaftaran->links() }}
    </div>
</div>

{{-- No Results Placeholder (JS) --}}
<div id="noResults" class="hidden bg-white rounded-[2rem] border border-slate-100 p-20 text-center mb-12">
    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-200 mx-auto mb-4">
        <i class="fa-solid fa-magnifying-glass text-2xl"></i>
    </div>
    <h3 class="text-sm font-bold text-slate-800 uppercase">Tidak Ditemukan</h3>
    <p class="text-[10px] text-slate-400 font-medium mt-1 uppercase tracking-widest">Kata kunci tidak cocok dengan data pendaftaran manapun.</p>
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
                <h3 class="text-xl font-black text-slate-900 tracking-tight mb-2">Hapus Pendaftaran?</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Anda akan menghapus data pendaftaran milik <span id="deleteTargetName" class="font-black text-slate-900"></span>. <br>Tindakan ini tidak dapat dibatalkan.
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

    // Search Logic
    document.getElementById('pendaftaranSearch').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('.table-row-item');
        let noResults = document.getElementById('noResults');
        let tableContainer = document.getElementById('pendaftaranTable').parentElement.parentElement;
        let foundCount = 0;

        tableRows.forEach(row => {
            let name = row.querySelector('.student-name').innerText.toLowerCase();
            let campus = row.querySelector('.student-campus').innerText.toLowerCase();
            
            if (name.includes(searchValue) || campus.includes(searchValue)) {
                row.style.display = '';
                foundCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (foundCount === 0 && searchValue !== '') {
            tableContainer.style.display = 'none';
            noResults.classList.remove('hidden');
        } else {
            tableContainer.style.display = '';
            noResults.classList.add('hidden');
        }
    });

    // Modal Delete Logic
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

</div>
@endsection
