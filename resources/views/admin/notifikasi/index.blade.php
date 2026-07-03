@extends('layouts.admin')

@section('title', 'Manajemen Notifikasi | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Manajemen Notifikasi</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Kirimkan pengumuman atau pesan khusus kepada mahasiswa</p>
        </div>
        
        <div class="flex items-center justify-center md:justify-start gap-3">
            <div class="bg-white px-5 py-2.5 rounded-2xl border border-gray-100 flex items-center gap-3 shadow-sm">
                <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">Pusat Komunikasi Aktif</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        {{-- Form Section --}}
        <div class="lg:col-span-4">
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm sticky top-24">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-blue-50 text-ombu-blue rounded-2xl flex items-center justify-center">
                        <i class="fa-solid fa-paper-plane text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Buat Pesan</h3>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">Kirim Pengumuman</p>
                    </div>
                </div>

                <form action="{{ route('admin.notifikasi.simpan') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Target Penerima</label>
                        <select name="target" required class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all appearance-none">
                            <option value="all">Seluruh Mahasiswa</option>
                            <optgroup label="Berdasarkan Batch">
                                @foreach($periode as $p)
                                    <option value="batch_{{ $p->id }}">{{ $p->nama_periode }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Berdasarkan Status">
                                <option value="diajukan">Hanya: Diajukan</option>
                                <option value="menunggu_verifikasi">Hanya: Menunggu Verifikasi</option>
                                <option value="diterima">Hanya: Diterima</option>
                                <option value="ditolak">Hanya: Ditolak</option>
                            </optgroup>
                        </select>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Judul Pengumuman</label>
                        <input type="text" name="judul" required placeholder="Misal: Info Seleksi Berkas" 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all">
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block ml-1">Isi Pesan</label>
                        <textarea name="pesan" rows="4" required placeholder="Tuliskan isi pengumuman..." 
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-900 focus:outline-none focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue transition-all resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-ombu-dark text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-lg shadow-slate-200 hover:bg-black transition-all flex items-center justify-center gap-3">
                        Kirim Sekarang
                        <i class="fa-solid fa-chevron-right text-[8px] opacity-30"></i>
                    </button>
                </form>
            </div>
        </div>

        {{-- Log Section --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex items-center justify-between">
                    <div>
                        <h3 class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em]">Riwayat Notifikasi</h3>
                        <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-tight italic">50 Aktivitas Terakhir</p>
                    </div>
                    <i class="fa-solid fa-clock-rotate-left text-slate-200"></i>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-white border-b border-slate-50">
                                <th class="px-8 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Penerima</th>
                                <th class="px-6 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest">Informasi Pesan</th>
                                <th class="px-6 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                                <th class="px-8 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Waktu</th>
                                <th class="px-6 py-5 text-[9px] font-black text-slate-400 uppercase tracking-widest text-right">Opsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($logs as $log)
                            <tr class="hover:bg-slate-50/50 transition-all group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 group-hover:bg-ombu-blue group-hover:text-white transition-all">
                                            <i class="fa-solid fa-user text-[10px]"></i>
                                        </div>
                                        <div>
                                            <p class="text-[11px] font-bold text-slate-900 leading-none">{{ $log->pengguna->nama ?? 'Belum Ada' }}</p>
                                            <p class="text-[8px] text-slate-400 font-black uppercase tracking-widest mt-1">Mahasiswa</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <p class="text-[11px] font-bold text-slate-700 mb-0.5">{{ $log->judul }}</p>
                                    <p class="text-[9px] text-slate-400 line-clamp-1 italic">"{{ $log->pesan }}"</p>
                                </td>
                                <td class="px-6 py-6 text-center">
                                    @if($log->sudah_dibaca)
                                        <span class="text-[8px] font-black text-green-500 uppercase tracking-widest bg-green-50 px-2 py-1 rounded-md">Terbaca</span>
                                    @else
                                        <span class="text-[8px] font-black text-slate-300 uppercase tracking-widest bg-slate-50 px-2 py-1 rounded-md">Terkirim</span>
                                    @endif
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <span class="text-[9px] font-bold text-slate-400">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</span>
                                </td>
                                <td class="px-6 py-6 text-right">
                                    <button onclick="confirmDelete('{{ route('admin.notifikasi.hapus', $log->id) }}', '{{ addslashes($log->judul) }}')" class="w-8 h-8 flex items-center justify-center rounded-xl bg-slate-50 border border-slate-100 text-slate-400 hover:text-red-500 hover:bg-white hover:shadow-lg hover:shadow-red-100/50 transition-all inline-flex" title="Hapus Notifikasi">
                                        <i class="fa-solid fa-trash-alt text-[10px]"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fa-solid fa-comment-slash text-slate-100 text-5xl mb-4"></i>
                                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Belum ada riwayat pengiriman</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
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

{{-- Modal Delete Confirmation --}}
<div id="modalDelete" class="fixed inset-0 z-[70] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/90 backdrop-blur-lg" onclick="closeDeleteModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full animate-modalEntry">
            <div class="p-10 text-center">
                <div class="w-20 h-20 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <i class="fa-solid fa-trash-alt text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 tracking-tight mb-2">Hapus Notifikasi?</h3>
                <p class="text-xs text-slate-500 font-medium leading-relaxed">
                    Anda akan menghapus notifikasi <span id="deleteTargetName" class="font-bold text-slate-900"></span>. <br>Tindakan ini tidak dapat dibatalkan.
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

    function confirmDelete(url, title) {
        document.getElementById('formDelete').action = url;
        document.getElementById('deleteTargetName').innerText = '"' + title + '"';
        document.getElementById('modalDelete').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('modalDelete').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endpush

@endsection
