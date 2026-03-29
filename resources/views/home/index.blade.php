@extends('layouts.app')

@section('content')
{{-- Hero Section --}}
<section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
    </div>
    <div class="container mx-auto px-4 py-16 md:py-24 relative">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center gap-2 bg-blue-600/50 rounded-full px-4 py-2 text-sm mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Aperto oggi 9:00 - 19:00
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Riparazione iPhone<br>
                    <span class="text-amber-400">Torino</span>
                </h1>
                <p class="text-xl text-blue-100 mb-8 leading-relaxed">
                    Assistenza rapida e professionale per tutti i modelli iPhone. Schermo, batteria, fotocamera e molto altro. <strong class="text-white">Intervento in 30 minuti.</strong> Garanzia 12 mesi su ogni riparazione.
                </p>
                <div class="flex flex-wrap gap-4 mb-8">
                    <a href="tel:+390110000000" class="btn-primary text-lg px-8 py-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Chiama Ora
                    </a>
                    <a href="https://wa.me/393330000000?text=Ciao,%20ho%20bisogno%20di%20riparare%20il%20mio%20iPhone" target="_blank" class="btn-whatsapp text-lg px-8 py-4">
                        💬 WhatsApp
                    </a>
                    <a href="{{ route('quote') }}" class="btn-outline text-lg px-8 py-4 border-white text-white hover:bg-white hover:text-blue-800">
                        Preventivo Gratuito
                    </a>
                </div>
                <div class="flex flex-wrap gap-4 text-sm text-blue-200">
                    <span class="flex items-center gap-1">✅ Diagnosi Gratuita</span>
                    <span class="flex items-center gap-1">✅ Nessun Appuntamento</span>
                    <span class="flex items-center gap-1">✅ Dati Sempre al Sicuro</span>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="bg-white/10 rounded-2xl p-8 backdrop-blur-sm border border-white/20">
                    <h3 class="text-xl font-bold mb-6 text-center">Richiedi Preventivo Rapido</h3>
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="text" name="name" placeholder="Il tuo nome" required
                               class="w-full px-4 py-3 rounded-lg bg-white/20 border border-white/30 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <input type="tel" name="phone" placeholder="Numero di telefono" required
                               class="w-full px-4 py-3 rounded-lg bg-white/20 border border-white/30 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-amber-400">
                        <textarea name="message" placeholder="Descrivi il problema (es. schermo rotto iPhone 14)" rows="3"
                                  class="w-full px-4 py-3 rounded-lg bg-white/20 border border-white/30 text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none"></textarea>
                        <input type="hidden" name="privacy" value="1">
                        <button type="submit" class="w-full bg-amber-400 hover:bg-amber-500 text-blue-900 font-bold py-3 rounded-lg transition-colors">
                            Invia Preventivo Gratuito →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Trust signals --}}
<section class="bg-blue-700 text-white py-4">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="flex flex-col items-center">
                <span class="text-2xl font-bold text-amber-300">10+</span>
                <span class="text-sm text-blue-100">Anni di Esperienza</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="text-2xl font-bold text-amber-300">5.000+</span>
                <span class="text-sm text-blue-100">iPhone Riparati</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="text-2xl font-bold text-amber-300">⭐ 4.9/5</span>
                <span class="text-sm text-blue-100">247 Recensioni</span>
            </div>
            <div class="flex flex-col items-center">
                <span class="text-2xl font-bold text-amber-300">12 Mesi</span>
                <span class="text-sm text-blue-100">Garanzia Inclusa</span>
            </div>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title">I Nostri Servizi di Riparazione iPhone a Torino</h2>
            <p class="section-subtitle">Interventi rapidi e professionali con garanzia su ogni riparazione</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
            <a href="{{ route('services.show', $service['slug']) }}" class="service-card group cursor-pointer block">
                <div class="text-4xl mb-4">{{ $service['icon'] }}</div>
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-700 transition-colors">{{ $service['title'] }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $service['short_description'] }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-blue-700 font-semibold text-sm">da {{ $service['price_from'] }}€</span>
                    <span class="text-blue-600 group-hover:translate-x-1 transition-transform inline-flex items-center text-sm font-medium">
                        Scopri →
                    </span>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('services.index') }}" class="btn-outline">Tutti i Servizi</a>
        </div>
    </div>
</section>

{{-- How it works --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title">Come Funziona</h2>
            <p class="section-subtitle">Riparare il tuo iPhone non è mai stato così semplice</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">📱</span>
                </div>
                <div class="w-8 h-8 bg-blue-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold">1</div>
                <h3 class="text-lg font-bold mb-2">Porta il tuo iPhone</h3>
                <p class="text-gray-600">Vieni nel nostro centro a Torino senza appuntamento, oppure chiamaci o scrivici su WhatsApp per una valutazione preventiva gratuita.</p>
            </div>
            <div class="text-center relative">
                <div class="hidden md:block absolute top-8 -left-4 w-8 h-0.5 bg-blue-200"></div>
                <div class="hidden md:block absolute top-8 -right-4 w-8 h-0.5 bg-blue-200"></div>
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">🔍</span>
                </div>
                <div class="w-8 h-8 bg-blue-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold">2</div>
                <h3 class="text-lg font-bold mb-2">Diagnosi Gratuita</h3>
                <p class="text-gray-600">I nostri tecnici effettuano una diagnosi completa gratuita e ti forniscono un preventivo chiaro e trasparente prima di procedere.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">✅</span>
                </div>
                <div class="w-8 h-8 bg-blue-700 text-white rounded-full flex items-center justify-center mx-auto mb-4 font-bold">3</div>
                <h3 class="text-lg font-bold mb-2">Ritira Riparato</h3>
                <p class="text-gray-600">La maggior parte delle riparazioni viene completata in 30-60 minuti. Ritiri il tuo iPhone come nuovo con garanzia 12 mesi inclusa.</p>
            </div>
        </div>
    </div>
</section>

{{-- Reviews --}}
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title">Cosa Dicono i Nostri Clienti</h2>
            <div class="flex items-center justify-center gap-2 mb-4">
                <div class="flex text-amber-400 text-xl">★★★★★</div>
                <span class="text-gray-700 font-semibold">4.9/5 su Google Reviews</span>
            </div>
            <p class="text-gray-500">Basato su 247 recensioni verificate</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($reviews as $review)
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                <div class="flex text-amber-400 mb-3">
                    @for($i = 0; $i < $review['rating']; $i++)★@endfor
                </div>
                <p class="text-gray-700 mb-4 italic">"{{ $review['text'] }}"</p>
                <div class="flex items-center justify-between text-sm">
                    <span class="font-semibold text-gray-900">{{ $review['name'] }}</span>
                    <span class="text-gray-400">{{ $review['date'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <a href="https://g.page/r/XXXXX" target="_blank" rel="noopener" class="btn-outline">
                Leggi tutte le Recensioni su Google
            </a>
        </div>
    </div>
</section>

{{-- Models --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title">Ripariamo Tutti i Modelli iPhone</h2>
            <p class="section-subtitle">Dal vecchio iPhone X al nuovissimo iPhone 16 Pro Max</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-4">
            @foreach($models as $model)
            <a href="{{ route('models.show', $model['slug']) }}"
               class="bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-xl p-4 text-center transition-all group">
                <div class="text-2xl mb-2">📱</div>
                <div class="font-semibold text-gray-800 group-hover:text-blue-700 text-sm">{{ $model['title'] }}</div>
                <div class="text-xs text-gray-500 mt-1">{{ $model['year'] }}</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA Banner --}}
<section class="py-16 bg-blue-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Hai il tuo iPhone rotto?</h2>
        <p class="text-xl text-blue-100 mb-8">Siamo a Torino e siamo pronti ad aiutarti. Contattaci ora per un preventivo gratuito.</p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="tel:+390110000000" class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-8 py-4 rounded-lg transition-colors inline-flex items-center gap-2 text-lg">
                📞 011 000 0000
            </a>
            <a href="https://wa.me/393330000000?text=Ciao,%20ho%20bisogno%20di%20un%20preventivo" target="_blank" class="bg-green-500 hover:bg-green-400 text-white font-bold px-8 py-4 rounded-lg transition-colors inline-flex items-center gap-2 text-lg">
                💬 WhatsApp
            </a>
        </div>
        <p class="text-blue-200 mt-4 text-sm">Lun-Ven 9:00-19:00 | Sabato 9:00-17:00 | Via Roma 1, Torino</p>
    </div>
</section>

{{-- FAQ --}}
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="text-center mb-12">
            <h2 class="section-title">Domande Frequenti</h2>
        </div>
        <div class="space-y-4" x-data="{open: null}">
            @php
            $faqs = [
                ['q' => 'Quanto tempo ci vuole per riparare uno schermo iPhone?', 'a' => 'La maggior parte delle sostituzioni dello schermo iPhone vengono completate in 30-45 minuti. Siamo uno dei centri di riparazione più veloci di Torino.'],
                ['q' => 'Offrite garanzia sulle riparazioni?', 'a' => 'Sì, offriamo una garanzia di 12 mesi su tutti i ricambi installati. Se riscontri problemi legati alla nostra riparazione entro questo periodo, lo risolveremo gratuitamente.'],
                ['q' => 'Devo fare un appuntamento?', 'a' => 'No! Puoi venire direttamente nel nostro centro a Torino senza appuntamento. Tuttavia, se hai fretta, ti consigliamo di chiamarci prima per verificare i tempi di attesa.'],
                ['q' => 'I miei dati sono al sicuro durante la riparazione?', 'a' => 'Assolutamente sì. La maggior parte delle riparazioni hardware (schermo, batteria, connettore) non richiede l\'accesso ai dati del dispositivo. I tuoi dati rimangono completamente al sicuro.'],
                ['q' => 'Riparate solo iPhone o anche altri dispositivi Apple?', 'a' => 'Siamo specializzati esclusivamente nella riparazione iPhone per garantire il massimo livello di qualità e competenza. Non ripariamo iPad, Mac o altri dispositivi.'],
                ['q' => 'Quanto costa in media la riparazione di un iPhone?', 'a' => 'I prezzi variano in base al modello e al tipo di riparazione. La sostituzione dello schermo parte da 69€, la batteria da 49€. Offriamo sempre una diagnosi gratuita e un preventivo prima di procedere.'],
            ];
            @endphp
            @foreach($faqs as $i => $faq)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                        class="w-full text-left px-6 py-4 flex items-center justify-between font-semibold text-gray-900 hover:bg-gray-50 transition-colors">
                    <span>{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open === {{ $i }}" x-cloak class="px-6 pb-4 text-gray-600 border-t border-gray-100 pt-4">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Map + Contact --}}
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-8 items-start">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Dove Siamo a Torino</h2>
                <div class="bg-gray-100 rounded-xl overflow-hidden h-72 mb-6">
                    {{-- Google Maps Embed placeholder --}}
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2817.5!2d7.6869!3d45.0703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDXCsDA0JzEzLjEiTiA3wrA0MSc3Mi44IkU!5e0!3m2!1sit!2sit!4v1234567890"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <div class="space-y-3 text-gray-700">
                    <div class="flex items-center gap-3">
                        <span class="text-blue-700 text-xl">📍</span>
                        <span><strong>Via Roma 1</strong>, Torino, TO 10100</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-blue-700 text-xl">📞</span>
                        <a href="tel:+390110000000" class="hover:text-blue-700"><strong>011 000 0000</strong></a>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-green-500 text-xl">💬</span>
                        <a href="https://wa.me/393330000000" target="_blank" class="hover:text-green-600"><strong>333 000 0000</strong> (WhatsApp)</a>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-blue-700 text-xl">🕐</span>
                        <div>
                            <div>Lunedì - Venerdì: <strong>9:00 - 19:00</strong></div>
                            <div>Sabato: <strong>9:00 - 17:00</strong></div>
                            <div class="text-gray-500">Domenica: Chiuso</div>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                @include('components.contact-form', ['services' => $services, 'title' => 'Scrivici un Messaggio'])
            </div>
        </div>
    </div>
</section>
@endsection
