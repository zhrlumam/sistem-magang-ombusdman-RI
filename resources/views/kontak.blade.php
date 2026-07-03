@extends('layouts.main')

@section('title', 'Hubungi Kami | Ombudsman RI Jawa Timur')

@section('content')

{{-- Header --}}
<section class="bg-ombu-blue py-12 md:py-16 relative overflow-hidden">
    {{-- Decorative Elements --}}
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/5 to-transparent pointer-events-none"></div>
    
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <h1 class="text-3xl md:text-4xl font-semibold text-white mb-2 leading-tight">Hubungi Kami</h1>
    </div>
</section>

{{-- Contact Content --}}
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        
        {{-- Contact Methods Grid --}}
        <div class="grid md:grid-cols-3 gap-8 mb-16 reveal">
            {{-- Alamat --}}
            <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100 text-center group hover:bg-white hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500">
                <div class="w-12 h-12 bg-blue-50 text-ombu-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-ombu-blue group-hover:text-white transition-all">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-sm mb-3">Kantor Perwakilan</h4>
                <p class="text-xs text-gray-500 leading-relaxed">
                    Jl. Indragiri No. 62, Sawunggaling,<br>
                    Wonokromo, Surabaya 60241
                </p>
            </div>

            {{-- WhatsApp --}}
            <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100 text-center group hover:bg-white hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-green-600 group-hover:text-white transition-all">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-sm mb-3">WhatsApp Admin</h4>
                <p class="text-xs text-gray-500 leading-relaxed mb-4">08111263737 (Pesan Saja)</p>
                <a href="https://wa.me/08111263737" target="_blank" class="text-[10px] font-bold text-ombu-blue uppercase tracking-widest hover:underline">Chat Sekarang</a>
            </div>

            {{-- Email --}}
            <div class="p-8 bg-slate-50 rounded-3xl border border-slate-100 text-center group hover:bg-white hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500">
                <div class="w-12 h-12 bg-orange-50 text-ombu-orange rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-ombu-orange group-hover:text-white transition-all">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-sm mb-3">Email Resmi</h4>
                <p class="text-xs text-gray-500 leading-relaxed mb-4">jatim@ombudsman.go.id</p>
                <a href="mailto:jatim@ombudsman.go.id" class="text-[10px] font-bold text-ombu-blue uppercase tracking-widest hover:underline">Kirim Email</a>
            </div>
        </div>

        {{-- Form & Map --}}
        <div class="grid lg:grid-cols-2 gap-8 items-stretch reveal">
            {{-- Simplified Form --}}
            <div class="bg-white rounded-[32px] p-8 md:p-12 border border-gray-100 shadow-sm">
                <h3 class="text-xl font-bold text-gray-900 mb-8">Kirim Pesan</h3>
                <form action="#" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Nama</label>
                            <input type="text" class="w-full px-5 py-3.5 rounded-xl border border-gray-100 bg-gray-50/50 focus:bg-white focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue text-sm transition-all" placeholder="Nama Anda">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Email</label>
                            <input type="email" class="w-full px-5 py-3.5 rounded-xl border border-gray-100 bg-gray-50/50 focus:bg-white focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue text-sm transition-all" placeholder="email@contoh.com">
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Pesan</label>
                        <textarea rows="4" class="w-full px-5 py-3.5 rounded-xl border border-gray-100 bg-gray-50/50 focus:bg-white focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue text-sm transition-all resize-none" placeholder="Apa yang ingin Anda tanyakan?"></textarea>
                    </div>
                    <button type="button" class="w-full bg-ombu-blue text-white py-4 rounded-xl text-xs font-bold uppercase tracking-widest shadow-lg shadow-blue-900/10 hover:bg-ombu-blue-d transition-all">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- Simplified Map --}}
            <div class="rounded-[32px] overflow-hidden border border-gray-100 relative min-h-[300px]">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.6033373752697!2d112.729124!3d-7.285871!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7f95088c42289%3A0xe6f0e4b304c4f0b!2sJl.%20Indragiri%20No.62%2C%20Darmo%2C%20Kec.%20Wonokromo%2C%20Surabaya%2C%20Jawa%20Timur%2060241!5e0!3m2!1sen!2sid!4v1712820000000!5m2!1sen!2sid" 
                        class="absolute inset-0 w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-1000" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</section>

@endsection
