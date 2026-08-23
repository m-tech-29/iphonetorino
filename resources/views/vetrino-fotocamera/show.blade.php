@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Vetrino Fotocamera iPhone', 'url' => route('vetrino-fotocamera.index')],
    ['name' => $model->name, 'url' => route('vetrino-fotocamera.show', $model->slug)],
];
$whatsappText = rawurlencode("Vetrino fotocamera {$model->name} — 60€");
@endphp

@section('content')
<section class="bg-gradient-to-r from-blue-800 to-blue-700 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl">
            <div class="text-5xl mb-4">📸</div>
            <h1 class="text-3xl md:text-4xl font-extrabold mb-4">Sostituzione Vetrino Fotocamera {{ $model->name }} a Torino</h1>
            <p class="text-xl text-blue-100 mb-6">
                Vetro fotocamera {{ $model->name }} rotto o crepato? Lo sostituiamo in 30 minuti
                nel nostro laboratorio in Corso Allamano 17. Garanzia 12 mesi, diagnosi gratuita.
            </p>

            {{-- Box prezzo above the fold: la risposta a "quanto costa" senza scroll --}}
            <div class="bg-white text-gray-900 rounded-xl p-6 mb-6 shadow-lg">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Prezzo unico, tutto incluso</div>
                        <div class="text-4xl font-extrabold text-blue-700">{{ number_format((float) $model->price, 0, ',', '.') }}€</div>
                        <div class="text-sm text-gray-500 mt-1">Ricambio + manodopera + garanzia 12 mesi · 30 minuti</div>
                    </div>
                    <a href="https://wa.me/393330000000?text={{ $whatsappText }}" target="_blank"
                       class="bg-green-500 hover:bg-green-400 text-white font-bold px-6 py-4 rounded-lg transition-colors text-lg">
                        💬 Prenota su WhatsApp
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="tel:+390110000000" class="btn-primary">📞 Chiama Ora</a>
                <a href="{{ route('quote') }}" class="btn-primary bg-white/20 hover:bg-white/30">Modulo Prenotazione</a>
            </div>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 py-12">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">

            {{-- Quanto costa (H2-1): risposta esplicita --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">💰 Quanto costa cambiare il vetrino della fotocamera di {{ $model->name }}</h2>
                <p class="text-gray-600 mb-4">
                    <strong class="text-blue-700">60€</strong>, prezzo unico per {{ $model->name }} come per tutti i modelli iPhone.
                    Il prezzo include ricambio di qualità, manodopera e garanzia 12 mesi: nessun costo nascosto.
                </p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-blue-50 text-blue-700">
                                <th class="text-left py-3 px-4 rounded-l-lg font-semibold">Intervento</th>
                                <th class="text-center py-3 px-4 font-semibold">Tempo</th>
                                <th class="text-right py-3 px-4 rounded-r-lg font-semibold">Prezzo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="bg-white border-b border-gray-100">
                                <td class="py-3 px-4 font-medium text-gray-800">Sostituzione vetrino fotocamera {{ $model->name }}</td>
                                <td class="py-3 px-4 text-center text-gray-500">30 min</td>
                                <td class="py-3 px-4 text-right font-bold text-blue-700">{{ number_format((float) $model->price, 0, ',', '.') }}€</td>
                            </tr>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <td class="py-3 px-4 font-medium text-gray-800">Vetrino + fotocamera (se danneggiata)</td>
                                <td class="py-3 px-4 text-center text-gray-500">60-90 min</td>
                                <td class="py-3 px-4 text-right text-gray-500">dopo diagnosi gratuita</td>
                            </tr>
                            <tr class="bg-white border-b border-gray-100">
                                <td class="py-3 px-4 font-medium text-gray-800">Diagnosi in laboratorio</td>
                                <td class="py-3 px-4 text-center text-gray-500">10 min</td>
                                <td class="py-3 px-4 text-right font-bold text-green-600">Gratuita</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Note tecniche specifiche del modello (anti-duplicazione) --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h2 class="text-lg font-bold text-blue-900 mb-2">ℹ️ Come capire se è rotto solo il vetrino di {{ $model->name }}</h2>
                <p class="text-blue-800 mb-3"><strong>Modulo fotocamera {{ $model->name }}:</strong> {{ $model->repair_notes }}.</p>
                <p class="text-blue-800">
                    Se le foto sono nitide ma vedi crepe o scheggiature sul vetro esterno, quasi certamente è rotto solo il vetrino:
                    intervento da 30 minuti a 60€. Se invece le foto sono sfocate, con macchie o aloni anche a vetrino pulito,
                    potrebbe essere danneggiato anche l'obiettivo interno: in quel caso facciamo prima una diagnosi gratuita
                    e ti diciamo il prezzo esatto prima di intervenire.
                </p>
            </div>

            {{-- Come avviene la riparazione (H2-3) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">🔧 Come avviene la riparazione di {{ $model->name }} (tempi e garanzia)</h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    @foreach([
                        ['icon' => '1️⃣', 'title' => 'Diagnosi gratuita', 'desc' => 'Verifichiamo che il danno riguardi solo il vetrino e non l\'obiettivo interno'],
                        ['icon' => '2️⃣', 'title' => 'Rimozione vetro rotto', 'desc' => 'Togliamo i frammenti senza graffiare l\'obiettivo e puliamo il modulo dalla polvere'],
                        ['icon' => '3️⃣', 'title' => 'Nuovo vetrino', 'desc' => 'Applichiamo il vetrino di ricambio con adesivo specifico, in 30 minuti totali'],
                        ['icon' => '4️⃣', 'title' => 'Test e garanzia', 'desc' => 'Testiamo tutte le fotocamere e attiviamo la garanzia di 12 mesi'],
                    ] as $item)
                    <div class="flex gap-3">
                        <span class="text-2xl">{{ $item['icon'] }}</span>
                        <div>
                            <div class="font-semibold text-gray-900">{{ $item['title'] }}</div>
                            <div class="text-sm text-gray-600">{{ $item['desc'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Dove siamo (H2-4) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">📍 Dove riparare il vetrino fotocamera di {{ $model->name }} a Torino</h2>
                <p class="text-gray-600 mb-4">
                    Il nostro laboratorio è in <strong>Corso Allamano 17, Torino</strong>.
                    Puoi venire senza appuntamento: la sostituzione del vetrino di {{ $model->name }} richiede 30 minuti.
                </p>
                <div class="grid sm:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Lun - Ven</span><strong>9:00 - 19:00</strong></div>
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Sabato</span><strong>9:00 - 17:00</strong></div>
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Domenica</span><span class="text-gray-400">Chiuso</span></div>
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>WhatsApp</span><a href="https://wa.me/393330000000?text={{ $whatsappText }}" target="_blank" class="font-semibold text-blue-700">Scrivici ora</a></div>
                </div>
            </div>

            {{-- FAQ modello (H2-5, schema FAQPage via $seo['schema']) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">❓ Domande frequenti su {{ $model->name }}</h2>
                <div class="space-y-4">
                    @foreach($faqs as $faq)
                    <details class="border border-gray-200 rounded-lg p-4 group">
                        <summary class="font-semibold text-gray-900 cursor-pointer group-open:text-blue-700">{{ $faq[0] }}</summary>
                        <p class="text-gray-600 mt-2">{{ $faq[1] }}</p>
                    </details>
                    @endforeach
                </div>
            </div>

            {{-- Link interni: hub + precedente/successivo --}}
            <div class="flex flex-col sm:flex-row justify-between gap-3">
                @if($prev)
                <a href="{{ route('vetrino-fotocamera.show', $prev->slug) }}"
                   class="bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg p-3 text-sm font-medium text-gray-700 hover:text-blue-700 transition-all">
                    ← {{ $prev->name }}
                </a>
                @endif
                <a href="{{ route('vetrino-fotocamera.index') }}"
                   class="bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg p-3 text-sm font-medium text-gray-700 hover:text-blue-700 transition-all text-center">
                    📋 Tutti i modelli e prezzi
                </a>
                @if($next)
                <a href="{{ route('vetrino-fotocamera.show', $next->slug) }}"
                   class="bg-gray-50 hover:bg-blue-50 border border-gray-200 hover:border-blue-300 rounded-lg p-3 text-sm font-medium text-gray-700 hover:text-blue-700 transition-all text-right">
                    {{ $next->name }} →
                </a>
                @endif
            </div>
        </div>

        <aside class="space-y-6">
            {{-- Box prenotazione laterale --}}
            <div class="bg-blue-700 text-white rounded-xl p-6">
                <h3 class="text-lg font-bold mb-4">Prenota per {{ $model->name }}</h3>
                <p class="text-blue-100 text-sm mb-4">Vetrino fotocamera: 60€ tutto incluso, 30 minuti, garanzia 12 mesi.</p>
                <div class="space-y-3">
                    <a href="tel:+390110000000" class="flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        📞 011 000 0000
                    </a>
                    <a href="https://wa.me/393330000000?text={{ $whatsappText }}" target="_blank" class="flex items-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        💬 WhatsApp
                    </a>
                    <a href="{{ route('quote') }}" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 text-white font-semibold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        Preventivo Gratuito
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">🕐 Orari di Apertura</h3>
                <div class="space-y-2 text-sm text-gray-600">
                    <div class="flex justify-between"><span>Lun - Ven</span><strong>9:00 - 19:00</strong></div>
                    <div class="flex justify-between"><span>Sabato</span><strong>9:00 - 17:00</strong></div>
                    <div class="flex justify-between"><span>Domenica</span><span class="text-gray-400">Chiuso</span></div>
                </div>
            </div>
        </aside>
    </div>
</div>

<section class="py-12 bg-blue-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-4">Vetrino fotocamera {{ $model->name }} rotto? Lo cambiamo oggi a 60€</h2>
        <p class="text-blue-100 mb-6">Diagnosi gratuita, 30 minuti in laboratorio, garanzia 12 mesi. Corso Allamano 17, Torino.</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="tel:+390110000000" class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-6 py-3 rounded-lg transition-colors">📞 Chiama Ora</a>
            <a href="https://wa.me/393330000000?text={{ $whatsappText }}" target="_blank" class="bg-green-500 hover:bg-green-400 text-white font-bold px-6 py-3 rounded-lg transition-colors">💬 WhatsApp</a>
            <a href="{{ route('quote') }}" class="bg-white/20 hover:bg-white/30 text-white font-semibold px-6 py-3 rounded-lg transition-colors">Modulo Prenotazione</a>
        </div>
    </div>
</section>
@endsection
