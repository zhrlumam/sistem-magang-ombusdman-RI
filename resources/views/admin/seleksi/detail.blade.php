@extends('layouts.admin')

@section('title', 'Detail Pendaftar | Admin Ombudsman')

@section('content')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-0">
    {{-- Back Link & Header --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <a href="{{ route('admin.seleksi') }}" class="inline-flex items-center gap-2 text-[10px] font-bold text-slate-400 hover:text-ombu-blue transition-all uppercase tracking-widest mb-3">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Antrean
            </a>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Verifikasi Mahasiswa</h1>
        </div>
        <div class="px-4 py-2 bg-white border border-slate-100 rounded-xl text-[10px] font-bold text-slate-400 uppercase tracking-widest">
            ID: <span class="text-slate-900">#{{ $p->id }}</span>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-8 p-4 bg-green-50 border border-green-100 rounded-2xl flex items-center gap-3 animate-fadeIn">
        <i class="fa-solid fa-circle-check text-green-500 text-sm"></i>
        <p class="text-xs font-bold text-green-800">{{ session('success') }}</p>
    </div>
    @endif

    <div class="grid lg:grid-cols-12 gap-8 items-start">
        
        {{-- Profile Sidebar --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="h-2 bg-ombu-blue"></div>
                <div class="p-8">
                    @php
                        $namaLengkap = $p->pengguna?->nama ?? 'Pengguna Dihapus';
                        $initials = collect(explode(' ', $namaLengkap))->map(fn($v) => substr($v, 0, 1))->take(2)->join('');
                    @endphp
                    @if($p->pengguna?->profil?->foto)
                        <div class="w-full h-full p-2">
                            <img src="{{ asset($p->pengguna->profil->foto) }}" alt="{{ $namaLengkap }}" class="w-full h-full object-cover rounded-2xl border border-slate-100">
                        </div>
                    @else
                        <div class="w-20 h-20 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-2xl font-bold text-ombu-blue mx-auto mb-6">
                            {{ strtoupper($initials) }}
                        </div>
                    @endif
                    
                    <div class="flex-1 text-center mb-8">
                        <h2 class="text-lg font-bold text-slate-900 leading-tight">{{ $p->pengguna?->nama ?? 'Pengguna Dihapus' }}</h2>
                        <a href="mailto:{{ $p->pengguna?->email ?? '#' }}" class="text-[10px] text-slate-400 font-bold uppercase mt-1 hover:text-ombu-blue transition-colors">{{ $p->pengguna?->email ?? '-' }}</a>
                    </div>

                    <div class="space-y-5">
                        <div class="p-4 bg-slate-50 rounded-xl border border-slate-50">
                            <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Pendaftaran</p>
                            @php
                                $statusColor = [
                                    'menunggu_verifikasi' => 'text-amber-500',
                                    'diproses' => 'text-blue-500',
                                    'diterima' => 'text-green-500',
                                    'ditolak' => 'text-red-400'
                                ][$p->status] ?? 'text-slate-400';
                            @endphp
                            <p class="text-[10px] font-bold uppercase tracking-widest {{ $statusColor }} flex items-center gap-1.5">
                                <span class="w-1 h-1 rounded-full bg-current"></span>
                                {{ str_replace('_', ' ', $p->status) }}
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Perguruan Tinggi</p>
                                <p class="text-[11px] font-bold text-slate-700 leading-snug">{{ $p->pengguna?->profil?->kampus ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Program Studi</p>
                                <p class="text-[11px] font-bold text-slate-700 leading-snug">{{ $p->pengguna?->profil?->prodi ?? '-' }}</p>
                            </div>
                            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-50">
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Semester</p>
                                    <p class="text-[11px] font-bold text-slate-700">{{ $p->pengguna?->profil?->semester ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">No. WhatsApp</p>
                                    @if($p->pengguna?->profil?->no_hp)
                                        @php
                                            $phone = $p->pengguna->profil->no_hp;
                                            $wa_phone = preg_replace('/[^0-9]/', '', $phone);
                                            if (strpos($wa_phone, '0') === 0) {
                                                $wa_phone = '62' . substr($wa_phone, 1);
                                            }
                                        @endphp
                                        <a href="https://wa.me/{{ $wa_phone }}" target="_blank" class="text-[11px] font-bold text-ombu-blue hover:underline flex items-center gap-1">
                                            {{ $phone }} <i class="fa-brands fa-whatsapp text-[10px]"></i>
                                        </a>
                                    @else
                                        <p class="text-[11px] font-bold text-slate-700">-</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Placement Info --}}
            <div class="bg-blue-50 border border-blue-100 p-6 rounded-2xl text-ombu-dark">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Pilihan Periode</p>
                <h4 class="text-base font-bold mb-4 tracking-tight leading-tight">{{ $p->periode?->nama_periode ?? 'Periode Dihapus' }}</h4>
                <div class="space-y-4 text-slate-600">
                    <p class="text-[10px] font-medium"><i class="fa-solid fa-clock text-[8px] mr-2"></i> {{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Content Area --}}
        <div class="lg:col-span-8 space-y-6">
            
            {{-- Quick SOP Checklist --}}
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/30 flex items-center gap-3">
                    <i class="fa-solid fa-list-check text-ombu-blue text-xs"></i>
                    <h3 class="text-[10px] font-bold text-slate-800 uppercase tracking-widest">Langkah Verifikasi (SOP)</h3>
                </div>
                <div class="p-6 grid md:grid-cols-2 gap-3">
                    @foreach([
                        'Cek keaslian Surat Pengantar Kampus',
                        'Pastikan IPK/KHS memenuhi standar',
                        'Verifikasi relevansi jurusan',
                        'Cek ketersediaan kuota periode'
                    ] as $step)
                    <label class="flex items-center gap-3 p-3 bg-slate-50/50 rounded-xl cursor-pointer hover:bg-slate-100 transition-colors group border border-transparent hover:border-slate-200">
                        <input type="checkbox" class="w-3.5 h-3.5 rounded border-slate-300 text-ombu-blue focus:ring-0">
                        <span class="text-[11px] text-slate-600 group-hover:text-slate-900 transition-colors font-medium">{{ $step }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Document Section --}}
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-folder-open text-slate-400 text-xs"></i>
                        <h3 class="text-[10px] font-bold text-slate-800 uppercase tracking-widest">Berkas Pendaftaran</h3>
                    </div>
                    <span class="text-[9px] text-slate-400 font-bold uppercase">Format: PDF</span>
                </div>
                <div class="p-6 grid md:grid-cols-2 gap-3">
                    @foreach([
                        ['key' => 'surat_pengantar', 'label' => 'Surat Pengantar', 'icon' => 'fa-file-contract'],
                        ['key' => 'proposal_magang', 'label' => 'Proposal Magang', 'icon' => 'fa-file-lines'],
                        ['key' => 'cv', 'label' => 'Curriculum Vitae', 'icon' => 'fa-id-card'],
                        ['key' => 'khs_terakhir', 'label' => 'KHS Terakhir', 'icon' => 'fa-graduation-cap'],
                    ] as $doc)
                    <div class="group border border-slate-100 rounded-xl p-4 transition-all {{ $p->{$doc['key']} ? 'hover:bg-slate-50 hover:border-slate-200' : 'opacity-40 bg-slate-50/50' }}">
                        @if($p->{$doc['key']})
                            <a href="{{ asset('storage/' . $p->{$doc['key']}) }}" target="_blank" class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white border border-slate-100 text-slate-400 group-hover:text-ombu-blue rounded-lg flex items-center justify-center transition-colors">
                                    <i class="fa-solid {{ $doc['icon'] }}"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-[11px] font-bold text-slate-700 leading-tight">{{ $doc['label'] }}</p>
                                    <span class="text-[9px] text-ombu-blue font-bold uppercase tracking-tighter group-hover:underline">Buka Berkas</span>
                                </div>
                            </a>
                        @else
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-100 text-slate-300 rounded-lg flex items-center justify-center border border-slate-100">
                                    <i class="fa-solid {{ $doc['icon'] }}"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold text-slate-400">{{ $doc['label'] }}</p>
                                    <span class="text-[9px] text-slate-300 font-bold uppercase">Tidak tersedia</span>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Decision Section --}}
            @if(in_array($p->status, ['menunggu_verifikasi', 'diproses']))
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/30 flex items-center gap-3">
                    <i class="fa-solid fa-gavel text-slate-400 text-xs"></i>
                    <h3 class="text-[10px] font-bold text-slate-800 uppercase tracking-widest">Ambil Keputusan</h3>
                </div>
                
                <form action="{{ route('admin.seleksi.proses', $p->id) }}" method="POST" id="decisionForm" class="p-6">
                    @csrf
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-3">
                            <label class="block text-[9px] font-bold text-slate-400 uppercase tracking-widest">Catatan Verifikasi (Opsional)</label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="setTemplate('Berkas Anda lengkap dan sesuai. Silakan menunggu instruksi selanjutnya melalui dasbor.')" class="text-[9px] font-bold text-ombu-blue hover:bg-blue-100 bg-blue-50/50 px-3 py-1.5 rounded-lg border border-blue-100 transition-colors uppercase tracking-tight">#Lengkap</button>
                                <button type="button" onclick="setTemplate('Mohon maaf, kuota untuk periode ini sudah terpenuhi.')" class="text-[9px] font-bold text-red-500 hover:bg-red-100 bg-red-50/50 px-3 py-1.5 rounded-lg border border-red-100 transition-colors uppercase tracking-tight">#KuotaPenuh</button>
                                <button type="button" onclick="setTemplate('Latar belakang pendidikan atau jurusan Anda belum sesuai dengan kriteria yang dibutuhkan pada periode ini.')" class="text-[9px] font-bold text-amber-600 hover:bg-amber-100 bg-amber-50/50 px-3 py-1.5 rounded-lg border border-amber-100 transition-colors uppercase tracking-tight">#Jurusan</button>
                            </div>
                        </div>
                        <textarea name="catatan" id="catatanArea" rows="4" 
                                  class="w-full bg-slate-50 border border-slate-100 rounded-xl p-4 text-xs font-medium focus:outline-none focus:border-ombu-blue transition-all" 
                                  placeholder="Tambahkan catatan khusus untuk mahasiswa..."></textarea>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">
                        <button type="button" onclick="showConfirmModal('diterima')" 
                                class="bg-green-600 text-white px-6 py-3.5 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-green-700 transition-all hover:scale-[1.02] active:scale-[0.98]">
                            Terima
                        </button>
                        
                        <button type="button" onclick="showConfirmModal('ditolak')" 
                                class="bg-white border border-red-200 text-red-500 px-6 py-3.5 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-red-50 transition-all hover:scale-[1.02] active:scale-[0.98]">
                            Tolak
                        </button>

                        {{-- Tombol "Diproses" menggunakan form terpisah agar tidak konflik dengan hidden input status --}}
                        <button type="button" onclick="submitDiproses()" 
                                class="bg-white border border-slate-200 text-slate-500 px-6 py-3.5 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-slate-50 transition-all col-span-2 lg:col-span-1">
                            Tandai Diproses
                        </button>
                    </div>
                    {{-- Satu input hidden untuk status (diterima / ditolak) --}}
                    <input type="hidden" name="status" id="finalStatus">
                </form>
                <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-50 text-center">
                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest italic opacity-60">Catatan verifikasi akan tampil di dashboard mahasiswa.</p>
                </div>
            </div>
            @else
            <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center">
                <div class="w-16 h-16 {{ $p->status == 'diterima' ? 'bg-green-50 text-green-500' : 'bg-red-50 text-red-500' }} rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid {{ $p->status == 'diterima' ? 'fa-check' : 'fa-xmark' }}"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900 uppercase">Keputusan: {{ strtoupper($p->status) }}</h3>
                <p class="text-xs text-slate-400 mt-2">Pendaftaran ini telah selesai diverifikasi.</p>
            </div>
            @endif

        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.4s ease-out forwards; }
</style>

    {{-- Custom Confirmation Modal --}}
    <div id="confirmModal" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeConfirmModal()"></div>
        <div class="relative w-full max-w-[340px] animate-slideUp">
            <div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-2xl shadow-slate-900/10">
                <div id="modalHeader" class="h-2 w-full"></div>
                <div class="p-10 text-center">
                    <div id="modalIcon" class="w-20 h-20 rounded-3xl flex items-center justify-center text-3xl mx-auto mb-6 transition-transform duration-500 scale-110"></div>
                    <h3 id="modalTitle" class="text-lg font-extrabold text-slate-900 mb-3 tracking-tight"></h3>
                    <p id="modalDesc" class="text-[11px] text-slate-500 leading-relaxed mb-10 px-2 font-medium"></p>
                    
                    <div class="space-y-3">
                        <button onclick="submitFinalDecision()" id="modalConfirmBtn" class="w-full px-6 py-4 text-[10px] font-bold text-white uppercase tracking-[0.1em] rounded-2xl transition-all hover:scale-[1.02] active:scale-[0.98]"></button>
                        <button onclick="closeConfirmModal()" class="w-full px-6 py-4 bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-[0.1em] rounded-2xl hover:bg-slate-100 transition-colors">Batalkan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    let currentStatus = '';

    function setTemplate(text) {
        document.getElementById('catatanArea').value = text;
    }

    function showConfirmModal(status) {
        currentStatus = status;
        const modal = document.getElementById('confirmModal');
        const header = document.getElementById('modalHeader');
        const icon = document.getElementById('modalIcon');
        const title = document.getElementById('modalTitle');
        const desc = document.getElementById('modalDesc');
        const confirmBtn = document.getElementById('modalConfirmBtn');

        if (status === 'diterima') {
            header.className = 'h-1.5 w-full bg-green-500';
            icon.className = 'w-16 h-16 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-6';
            icon.innerHTML = '<i class="fa-solid fa-check-double"></i>';
            title.innerText = 'Terima Pendaftaran?';
            desc.innerText = 'Mahasiswa akan dinyatakan LULUS seleksi dan kuota periode akan otomatis terpotong.';
            confirmBtn.className = 'flex-1 px-6 py-3 bg-green-600 text-white text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-green-700 transition-colors';
            confirmBtn.innerText = 'Ya, Terima';
        } else {
            header.className = 'h-1.5 w-full bg-red-500';
            icon.className = 'w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-6';
            icon.innerHTML = '<i class="fa-solid fa-xmark"></i>';
            title.innerText = 'Tolak Pendaftaran?';
            desc.innerText = 'Mahasiswa akan dinyatakan TIDAK LULUS. Pastikan Anda telah memberikan alasan yang jelas.';
            confirmBtn.className = 'flex-1 px-6 py-3 bg-red-600 text-white text-[10px] font-bold uppercase tracking-widest rounded-xl hover:bg-red-700 transition-colors';
            confirmBtn.innerText = 'Ya, Tolak';
        }

        modal.classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.add('hidden');
    }

    function submitFinalDecision() {
        document.getElementById('finalStatus').value = currentStatus;
        document.getElementById('decisionForm').submit();
    }

    function submitDiproses() {
        document.getElementById('finalStatus').value = 'diproses';
        document.getElementById('decisionForm').submit();
    }
</script>
<style>
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-slideUp {
        animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .animate-spin-slow {
        animation: spin 3s linear infinite;
    }
</style>
@endpush
