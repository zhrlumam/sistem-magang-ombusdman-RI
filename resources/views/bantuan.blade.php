@extends('layouts.main')

@section('title', 'Panduan Magang | Ombudsman RI Jawa Timur')

@section('content')

{{-- Header --}}
<section class="bg-ombu-blue py-12 md:py-16 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/5 to-transparent pointer-events-none"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <h1 class="text-3xl md:text-4xl font-semibold text-white mb-2 leading-tight">Panduan Magang</h1>
    </div>
</section>

{{-- Accordion Section --}}
<section class="py-12 md:py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">
        
        <div class="space-y-4">
            @foreach($panduan as $index => $p)
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden reveal">
                <button onclick="toggleAccordion({{ $index }})" 
                        class="w-full px-6 py-5 flex items-center justify-between hover:bg-gray-50 transition-colors text-left group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-50 text-ombu-blue rounded-lg flex items-center justify-center text-lg group-hover:bg-ombu-blue group-hover:text-white transition-all">
                            <i class="fa-solid {{ $p->icon }}"></i>
                        </div>
                        <h3 class="font-bold text-gray-900">{{ $p->judul }}</h3>
                    </div>
                    <i id="icon-{{ $index }}" class="fa-solid fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i>
                </button>
                
                <div id="content-{{ $index }}" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-6 pt-2 border-t border-gray-50">
                        <ul class="space-y-3">
                            @foreach($p->konten as $point)
                            <li class="flex items-start gap-3">
                                <div class="w-1.5 h-1.5 bg-ombu-orange rounded-full mt-1.5 flex-shrink-0"></div>
                                <span class="text-xs md:text-sm text-gray-600 leading-relaxed">{{ $point }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Section Title: FAQ --}}
        <div id="faq-section" class="mt-20 mb-10 text-center reveal">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Frequently Asked Questions</h2>
            <p class="text-xs text-gray-500">Pertanyaan yang sering diajukan oleh calon peserta.</p>
        </div>

        <div class="space-y-3">
            @foreach($faqs as $findex => $f)
            @php $uniqueId = 'faq-' . $findex; @endphp
            <div class="bg-white rounded-xl border border-gray-100 reveal transition-all hover:border-ombu-blue/30">
                <button onclick="toggleFaq('{{ $uniqueId }}')" 
                        class="w-full px-6 py-4 flex items-center justify-between text-left group">
                    <h3 class="font-bold text-gray-700 text-sm group-hover:text-ombu-blue transition-colors">{{ $f->pertanyaan }}</h3>
                    <div class="w-6 h-6 rounded-full bg-gray-50 flex items-center justify-center group-hover:bg-blue-50 transition-all">
                        <i id="icon-{{ $uniqueId }}" class="fa-solid fa-plus text-[10px] text-gray-400 group-hover:text-ombu-blue transition-transform duration-300"></i>
                    </div>
                </button>
                
                <div id="content-{{ $uniqueId }}" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-5 pt-1 text-xs md:text-sm text-gray-500 leading-relaxed border-t border-gray-50/50">
                        {{ $f->jawaban }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Footer Callout --}}
        <div class="mt-12 p-8 bg-white border border-gray-100 rounded-2xl text-center reveal shadow-sm">
            <h4 class="font-bold text-gray-900 mb-2">Masih memiliki pertanyaan?</h4>
            <p class="text-xs text-gray-500 mb-6 leading-relaxed">Jika informasi di atas belum menjawab kebutuhan Anda, silakan hubungi tim kami.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="https://wa.me/08111263737" target="_blank" class="flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-green-700 transition-all">
                    <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp Admin
                </a>
                <a href="mailto:jatim@ombudsman.go.id" class="flex items-center gap-2 bg-slate-100 text-gray-700 px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition-all">
                    <i class="fa-solid fa-envelope text-sm"></i> Email Resmi
                </a>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
    function toggleAccordion(id) {
        const content = document.getElementById(`content-${id}`);
        const icon = document.getElementById(`icon-${id}`);
        
        const isFaq = id.toString().includes('faq');
        const prefix = isFaq ? 'faq-' : '';
        
        // Close others in the same group
        document.querySelectorAll(`[id^="content-${prefix}"]`).forEach((el) => {
            const currentId = el.id.replace('content-', '');
            if (currentId !== id.toString()) {
                el.style.maxHeight = null;
                const otherIcon = document.getElementById(`icon-${currentId}`);
                if(otherIcon) {
                    otherIcon.classList.remove('rotate-180', 'rotate-45');
                }
            }
        });

        // Toggle current
        if (content.style.maxHeight) {
            content.style.maxHeight = null;
            icon.classList.remove(isFaq ? 'rotate-45' : 'rotate-180');
        } else {
            content.style.maxHeight = content.scrollHeight + "px";
            icon.classList.add(isFaq ? 'rotate-45' : 'rotate-180');
        }
    }

    // Proxy for FAQ calls
    function toggleFaq(id) {
        toggleAccordion(id);
    }
    
    // Auto-open first item of Panduan
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => toggleAccordion(0), 500);
    });
</script>
@endpush

@endsection
