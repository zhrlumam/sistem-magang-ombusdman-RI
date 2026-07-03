@extends('layouts.dashboard')

@section('title', 'Status Pendaftaran | Ombudsman RI Jawa Timur')

@section('content')

<div class="max-w-5xl mx-auto">
    @if(!$pendaftaran)
    <div class="min-h-[50vh] flex flex-col items-center justify-center text-center p-8 bg-white rounded-[2rem] border border-slate-100 dash-reveal">
        <h2 class="text-xl font-black text-slate-800 mb-2">Belum Ada Pendaftaran</h2>
        <p class="text-slate-500 text-xs max-w-xs mb-8 leading-relaxed font-medium">Anda belum mengirimkan pengajuan magang untuk periode ini.</p>
        <a href="{{ route('pendaftaran.index') }}" class="bg-ombu-blue text-white px-8 py-3 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-blue-700 transition-all">
            Daftar Sekarang
        </a>
    </div>
    @else
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px] dash-reveal">
        <div>
            <h1 class="text-xl md:text-2xl font-semibold text-ombu-dark tracking-tight">Status Pendaftaran Magang</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Lacak kemajuan seleksi administrasi Anda</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        {{-- Timeline Column --}}
        <div class="lg:col-span-7 space-y-6">
            
            <div class="bg-white p-6 md:p-10 rounded-[2rem] border border-slate-100 dash-reveal">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-10">Jejak Progress Seleksi</h3>

                @php
                    $status = $pendaftaran->status;
                    $steps = [
                        (object)[
                            'nama' => 'Pendaftaran Akun', 
                            'desc' => 'Berkas pendaftaran masuk.', 
                            'status' => 'done', 
                            'time' => $pendaftaran->created_at->translatedFormat('d M, H:i')
                        ],
                        (object)[
                            'nama' => 'Verifikasi Utama', 
                            'desc' => 'Pengecekan dokumen oleh Admin.', 
                            'status' => in_array($status, ['menunggu_verifikasi', 'diproses']) ? 'active' : ($status == 'diterima' || $status == 'ditolak' ? 'done' : 'upcoming'), 
                            'time' => in_array($status, ['menunggu_verifikasi', 'diproses']) ? 'Sedang Berjalan' : ($status == 'diterima' || $status == 'ditolak' ? 'Selesai' : 'Antrean')
                        ],
                        (object)[
                            'nama' => 'Hasil Pengumuman', 
                            'desc' => 'Keputusan akhir seleksi.', 
                            'status' => in_array($status, ['diterima', 'ditolak']) ? 'done' : 'upcoming', 
                            'time' => in_array($status, ['diterima', 'ditolak']) ? 'Diterbitkan' : 'Menunggu'
                        ],
                    ];
                @endphp

                <div class="relative pl-8">
                    <div class="absolute left-3 top-2 bottom-2 w-px bg-slate-100"></div>
                    
                    <div class="space-y-12">
                        @foreach($steps as $s)
                        <div class="relative">
                            <div class="absolute -left-[24px] w-4 h-4 rounded-full border-4 border-white ring-1 ring-slate-100 {{ $s->status == 'done' ? 'bg-green-500' : ($s->status == 'active' ? 'bg-ombu-blue' : 'bg-slate-200') }}">
                            </div>
                            
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                                <div>
                                    <h4 class="text-[11px] font-black uppercase tracking-tight {{ $s->status == 'upcoming' ? 'text-slate-400' : 'text-slate-800' }}">{{ $s->nama }}</h4>
                                    <p class="text-[9px] text-slate-500 mt-1 font-medium">{{ $s->desc }}</p>
                                </div>
                                <div class="bg-slate-50 px-3 py-1 rounded-lg">
                                    <span class="text-[8px] font-bold uppercase tracking-widest {{ $s->status == 'active' ? 'text-ombu-blue' : 'text-slate-400' }}">
                                        {{ $s->time }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                @if($status == 'menunggu_verifikasi')
                <div class="mt-8 pt-6 border-t border-slate-100">
                    <form id="cancelForm" action="{{ route('pendaftaran.tarik', $pendaftaran->id) }}" method="POST" onsubmit="confirmCancel(event)">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2.5 rounded-xl border border-red-100 text-red-500 text-[9px] font-bold uppercase tracking-widest hover:bg-red-50 transition-all">
                            Tarik / Batalkan Pengajuan
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>

        {{-- Status Badge Card (Right) --}}
        <div class="lg:col-span-5 space-y-4">
            
            <div class="bg-white p-8 rounded-[2rem] border border-slate-100 text-center dash-reveal">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6 leading-none">Keputusan Seleksi</p>
                
                <div class="py-4">
                    @if($status == 'menunggu_verifikasi')
                        <div class="inline-flex items-center gap-2 bg-slate-50 text-slate-600 px-6 py-2.5 rounded-2xl text-[10px] font-black border border-slate-100 uppercase tracking-[0.15em]">
                            Verifikasi Berkas
                        </div>
                    @elseif($status == 'diproses')
                        <div class="inline-flex items-center gap-2 bg-blue-50 text-ombu-blue px-6 py-2.5 rounded-2xl text-[10px] font-black border border-blue-100 uppercase tracking-[0.15em]">
                            Sedang Ditinjau
                        </div>
                    @elseif($status == 'diterima')
                        <div class="inline-flex items-center gap-2 bg-green-50 text-green-700 px-6 py-2.5 rounded-2xl text-[10px] font-black border border-green-100 uppercase tracking-[0.15em]">
                            Hasil: Diterima
                        </div>
                    @elseif($status == 'ditolak')
                        <div class="inline-flex items-center gap-2 bg-red-50 text-red-700 px-6 py-2.5 rounded-2xl text-[10px] font-black border border-red-100 uppercase tracking-[0.15em]">
                            Hasil: Ditolak
                        </div>
                    @endif
                </div>

                <p class="text-[10px] text-slate-400 font-medium mt-6 leading-relaxed italic max-w-[220px] mx-auto">
                    Keputusan pendaftaran diterima atau ditolak maksimal 14 hari setelah dokumen Anda dinyatakan lengkap.
                </p>
            </div>

            <div class="bg-gradient-to-br from-ombu-blue to-blue-700 p-8 rounded-[2rem] text-white relative overflow-hidden group dash-reveal">
                <div class="relative z-10">
                    <h3 class="text-[9px] font-black text-white/40 uppercase tracking-[0.2em] mb-6">Detail Penempatan</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-calendar-check text-[10px]"></i>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-white/50 uppercase tracking-[0.2em] mb-1">Gelombang Pendaftaran</p>
                                <p class="text-xs font-black text-white leading-tight">{{ $pendaftaran->periode?->nama_periode ?? 'Periode Dihapus' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-calendar-alt text-[10px]"></i>
                            </div>
                            <div>
                                <p class="text-[8px] text-white/50 font-bold uppercase tracking-widest mb-1">Rencana Durasi</p>
                                <p class="text-[10px] font-black text-white">
                                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_mulai)->translatedFormat('d M') }} — 
                                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_selesai)->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($pendaftaran->catatan)
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 relative overflow-hidden">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center flex-shrink-0 text-ombu-blue">
                        <i class="fa-solid fa-comment-dots text-sm"></i>
                    </div>
                    <div>
                        <h3 class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Catatan Verifikasi</h3>
                        <p class="text-[11px] text-slate-600 leading-relaxed font-medium italic">
                            "{{ $pendaftaran->catatan }}"
                        </p>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
    @endif
</div>

<script>
    function confirmCancel(event) {
        event.preventDefault();
        const form = document.getElementById('cancelForm');
        
        Swal.fire({
            title: 'Batalkan Pengajuan?',
            text: "Aksi ini akan menarik berkas Anda dari antrean seleksi.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#94A3B8',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak, Kembali',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-6 py-3',
                cancelButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-6 py-3'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endsection
