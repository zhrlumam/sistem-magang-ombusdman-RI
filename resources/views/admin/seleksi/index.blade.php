@extends('layouts.admin')

@section('title', 'Seleksi Berkas | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Proses Seleksi</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Verifikasi berkas dan administrasi calon pendaftar</p>
        </div>
        <div class="relative w-full md:w-auto">
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" id="tableSearch" placeholder="Cari kandidat..." 
                   class="w-full md:w-80 bg-white border border-gray-100 rounded-2xl py-4 pl-12 pr-6 text-xs font-medium focus:outline-none focus:border-ombu-blue transition-all shadow-sm">
        </div>
    </div>

    {{-- Quick SOP / Panduan --}}
    <div class="mb-8 bg-gradient-to-r from-blue-50 to-white border border-blue-100 rounded-2xl p-6 text-slate-900 flex flex-col md:flex-row items-center justify-between gap-6 overflow-hidden relative">
        <div class="flex items-center gap-5 relative z-10">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-xl text-ombu-blue shadow-sm border border-blue-50">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
            <div>
                <h2 class="text-sm font-bold tracking-tight text-ombu-dark">Panduan Cepat Seleksi</h2>
                <p class="text-[10px] text-slate-500 mt-1">Verifikasi berkas > Tentukan kelayakan > Berikan keputusan.</p>
            </div>
        </div>
        <div class="flex gap-4 relative z-10 w-full md:w-auto">
            <div class="flex-1 md:flex-none px-4 py-3 bg-white rounded-xl border border-blue-50 shadow-sm">
                <p class="text-[8px] font-bold text-ombu-blue uppercase tracking-widest mb-1">Syarat Utama</p>
                <p class="text-[10px] font-medium text-slate-700">Surat Kampus & CV PDF</p>
            </div>
            <div class="flex-1 md:flex-none px-4 py-3 bg-white rounded-xl border border-blue-50 shadow-sm">
                <p class="text-[8px] font-bold text-ombu-blue uppercase tracking-widest mb-1">Aksi Akhir</p>
                <p class="text-[10px] font-medium text-slate-700">Terima/Tolak di Detail</p>
            </div>
        </div>
        <i class="fa-solid fa-shield-halved absolute -right-4 -bottom-4 text-6xl text-blue-100/50 -rotate-12"></i>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="bg-yellow-200 p-5 rounded-2xl border border-slate-100 flex items-center gap-4">
            <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-sm">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Antrean</p>
                <h3 class="text-lg font-bold text-slate-900 leading-none mt-0.5">{{ $pendaftar->where('status', 'menunggu_verifikasi')->count() }}</h3>
            </div>
        </div>

        <div class="bg-blue-200 p-5 rounded-2xl border border-slate-100 flex items-center gap-4">
            <div class="w-10 h-10 bg-blue-50 text-ombu-blue rounded-xl flex items-center justify-center text-sm">
                <i class="fa-solid fa-spinner"></i>
            </div>
            <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Diproses</p>
                <h3 class="text-lg font-bold text-slate-900 leading-none mt-0.5">{{ $pendaftar->where('status', 'diproses')->count() }}</h3>
            </div>
        </div>

        <div class="bg-green-200 p-5 rounded-2xl border border-slate-100 flex items-center gap-4 col-span-2 lg:col-span-1">
            <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center text-sm">
                <i class="fa-solid fa-folder-tree"></i>
            </div>
            <div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Total Berkas</p>
                <h3 class="text-lg font-bold text-slate-900 leading-none mt-0.5">{{ $pendaftar->count() }}</h3>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500 text-sm"></i>
        <p class="text-xs font-bold text-green-800">{{ session('success') }}</p>
    </div>
    @endif

    {{-- Selection Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden mb-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left" id="pendaftaranTable">
                <thead class="bg-slate-50/50 border-b border-slate-100">
                    <tr>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-bold text-slate-400 uppercase tracking-widest">Identitas</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-bold text-slate-400 uppercase tracking-widest">Periode</th>
                        <th class="px-4 md:px-6 py-4 md:py-5 text-[9px] font-bold text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-4 md:px-8 py-4 md:py-5 text-[9px] font-bold text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50" id="tableBody">
                    @forelse($pendaftar as $p)
                    <tr class="hover:bg-slate-50/20 transition-colors searchable-row group">
                        <td class="px-4 md:px-8 py-4 md:py-6">
                            <p class="text-xs font-bold text-slate-800">{{ $p->pengguna?->nama ?? 'Pengguna Dihapus' }}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5 uppercase tracking-tighter">{{ $p->pengguna?->profil?->kampus ?? 'Umum' }}</p>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6">
                            <p class="text-[10px] font-bold text-slate-700">{{ $p->periode?->nama_periode ?? 'Periode Dihapus' }}</p>
                        </td>
                        <td class="px-4 md:px-6 py-4 md:py-6 text-center">
                            @php
                                $statusColor = [
                                    'menunggu_verifikasi' => 'text-amber-500',
                                    'diproses' => 'text-blue-500'
                                ][$p->status] ?? 'text-slate-400';
                                
                                $statusLabel = [
                                    'menunggu_verifikasi' => 'Antrean',
                                    'diproses' => 'Review'
                                ][$p->status] ?? $p->status;
                            @endphp
                            <span class="text-[9px] font-bold uppercase tracking-widest {{ $statusColor }} flex items-center justify-center gap-1.5">
                                <span class="w-1 h-1 rounded-full bg-current"></span>
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <a href="{{ route('admin.seleksi.detail', $p->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-50 text-[10px] font-bold text-ombu-blue hover:bg-ombu-blue hover:text-white rounded-lg transition-all uppercase tracking-widest">
                                Periksa <i class="fa-solid fa-arrow-right text-[8px]"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyState">
                        <td colspan="4" class="px-8 py-20 text-center text-[10px] font-bold text-slate-300 italic uppercase tracking-widest">Tidak ada berkas yang menunggu</td>
                    </tr>
                    @endforelse
                    
                    {{-- Search Result Empty State (Hidden by default) --}}
                    <tr id="noResults" class="hidden">
                        <td colspan="4" class="px-8 py-20 text-center text-[10px] font-bold text-slate-400 italic uppercase tracking-widest bg-slate-50/10">
                            <i class="fa-solid fa-magnifying-glass block text-lg mb-3 opacity-20"></i>
                            Kandidat tidak ditemukan
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Info Guide --}}
    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex items-start gap-4">
        <i class="fa-solid fa-circle-info text-ombu-blue text-sm mt-0.5"></i>
        <div>
            <p class="text-[10px] font-bold text-slate-900 uppercase tracking-widest mb-1">Catatan Penting</p>
            <p class="text-[11px] text-slate-500 leading-relaxed">
                Tombol <span class="font-bold">Terima</span> akan otomatis memotong kuota pada periode terkait. Pastikan Anda telah memeriksa kelengkapan berkas melalui tautan <span class="text-ombu-blue font-bold">Periksa</span> sebelum memberikan keputusan final.
            </p>
        </div>
    </div>

@push('scripts')
<script>
    document.getElementById('tableSearch').addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.searchable-row');
        const noResultsRow = document.getElementById('noResults');
        const emptyStateRow = document.getElementById('emptyState');
        let hasVisibleRows = false;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const isMatch = text.includes(query);
            row.style.display = isMatch ? '' : 'none';
            if (isMatch) hasVisibleRows = true;
        });

        // Toggle "No results" message
        if (query.length > 0) {
            if (noResultsRow) noResultsRow.classList.toggle('hidden', hasVisibleRows);
            if (emptyStateRow) emptyStateRow.style.display = 'none';
        } else {
            if (noResultsRow) noResultsRow.classList.add('hidden');
            if (emptyStateRow) emptyStateRow.style.display = '';
        }
    });
</script>
<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
</style>
@endpush

</div>
@endsection
