@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Vetrino Fotocamera iPhone', 'url' => route('vetrino-fotocamera.index')],
];
@endphp

@section('content')
<section class="bg-gradient-to-r from-blue-800 to-blue-700 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl">
            <div class="text-5xl mb-4">📸</div>
            <h1 class="text-3xl md:text-4xl font-extrabold mb-4">Sostituzione Vetrino Fotocamera iPhone a Torino</h1>
            <p class="text-xl text-blue-100 mb-6">
                Prezzo unico <strong>60€</strong> per tutti i modelli, tutto incluso. Riparazione in 30 minuti,
                garanzia 12 mesi, diagnosi gratuita. Laboratorio in Corso Allamano 17, Torino.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="tel:+393515022219" class="btn-primary">📞 Chiama Ora</a>
                <a href="https://wa.me/393515022219?text={{ rawurlencode('Vetrino fotocamera iPhone — 60€') }}" target="_blank" class="btn-whatsapp">💬 WhatsApp</a>
                <a href="{{ route('quote') }}" class="btn-primary bg-white/20 hover:bg-white/30">Prenota la Riparazione</a>
            </div>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 py-12">
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">

            {{-- Tabella prezzi: 34 modelli, prezzo unico 60€ --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">💰 Quanto costa cambiare il vetrino della fotocamera di un iPhone</h2>
                <p class="text-gray-600 mb-6">
                    Risposta semplice: <strong class="text-blue-700">60€ per tutti i modelli</strong>, ricambio e manodopera inclusi.
                    Nessun preventivo a sorpresa: il prezzo che vedi è il prezzo che paghi.
                </p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-blue-50 text-blue-700">
                                <th class="text-left py-3 px-4 rounded-l-lg font-semibold">Modello iPhone</th>
                                <th class="text-center py-3 px-4 font-semibold">Tempo</th>
                                <th class="text-right py-3 px-4 rounded-r-lg font-semibold">Prezzo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($models as $i => $model)
                            <tr class="{{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50' }} border-b border-gray-100">
                                <td class="py-3 px-4">
                                    <a href="{{ route('vetrino-fotocamera.show', $model->slug) }}" class="font-medium text-blue-700 hover:underline">
                                        Vetrino fotocamera {{ $model->name }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-center text-gray-500">30 min</td>
                                <td class="py-3 px-4 text-right font-bold text-blue-700">{{ number_format((float) $model->price, 0, ',', '.') }}€</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="text-sm text-gray-500 mt-4">* Prezzo unico tutto incluso. Diagnosi sempre gratuita prima di ogni intervento.</p>
            </div>

            {{-- Distinzione critica: solo vetrino vs fotocamera danneggiata --}}
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h2 class="text-lg font-bold text-blue-900 mb-2">ℹ️ È rotto solo il vetrino o anche la fotocamera?</h2>
                <ul class="text-blue-800 space-y-2 list-disc list-inside">
                    <li><strong>Solo vetrino rotto</strong> (vetro protettivo esterno): sostituzione rapida, 60€ tutto incluso. È il caso più frequente.</li>
                    <li><strong>Vetrino + fotocamera danneggiata</strong>: servono 60-90 minuti e un ricambio fotocamera; prezzo comunicato dopo diagnosi gratuita.</li>
                    <li><strong>Danno al modulo completo</strong>: casi rari, preventivo dopo diagnosi gratuita in laboratorio.</li>
                </ul>
            </div>

            {{-- FAQ hub (schema FAQPage iniettato via $seo['schema']) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">❓ Domande Frequenti</h2>
                <div class="space-y-4">
                    @foreach($faqs as $faq)
                    <details class="border border-gray-200 rounded-lg p-4 group">
                        <summary class="font-semibold text-gray-900 cursor-pointer group-open:text-blue-700">{{ $faq[0] }}</summary>
                        <p class="text-gray-600 mt-2">{{ $faq[1] }}</p>
                    </details>
                    @endforeach
                </div>
            </div>

            {{-- Dove siamo --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">📍 Dove riparare il vetrino fotocamera a Torino</h2>
                <p class="text-gray-600 mb-4">
                    Il nostro laboratorio è in <strong>Corso Allamano 17, Torino</strong>.
                    Puoi venire direttamente senza appuntamento: la sostituzione del vetrino richiede 30 minuti.
                </p>
                <div class="grid sm:grid-cols-2 gap-4 text-sm text-gray-600">
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Lun - Ven</span><strong>9:00 - 19:00</strong></div>
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Sabato</span><strong>9:00 - 17:00</strong></div>
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Domenica</span><span class="text-gray-400">Chiuso</span></div>
                    <div class="flex justify-between border-b border-gray-100 py-2"><span>Telefono</span><a href="tel:+393515022219" class="font-semibold text-blue-700">351 502 2219</a></div>
                </div>
            </div>
        </div>

        <aside class="space-y-6">
            {{-- Box prenotazione --}}
            <div class="bg-blue-700 text-white rounded-xl p-6">
                <h3 class="text-lg font-bold mb-4">Prenota la Riparazione</h3>
                <p class="text-blue-100 text-sm mb-4">Vetrino fotocamera: 60€ tutto incluso, 30 minuti, garanzia 12 mesi.</p>
                <div class="space-y-3">
                    <a href="tel:+393515022219" class="flex items-center gap-2 bg-white text-blue-700 hover:bg-blue-50 font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
                        📞 351 502 2219
                    </a>
                    <a href="https://wa.me/393515022219?text={{ rawurlencode('Vetrino fotocamera iPhone — 60€') }}" target="_blank" class="flex items-center gap-2 bg-green-500 hover:bg-green-400 text-white font-bold px-4 py-3 rounded-lg transition-colors w-full justify-center">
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

            <div class="bg-white rounded-xl p-6 border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4">📱 Pagine per Modello</h3>
                <div class="max-h-96 overflow-y-auto">
                    @foreach($models as $model)
                    <a href="{{ route('vetrino-fotocamera.show', $model->slug) }}"
                       class="flex items-center gap-2 py-2 text-sm text-gray-600 hover:text-blue-700 border-b border-gray-100 last:border-0 transition-colors">
                        <span>📸</span>
                        <span>{{ $model->name }} — 60€</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>

<section class="py-12 bg-blue-700 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-4">Vetrino rotto? Lo sostituiamo oggi stesso a 60€</h2>
        <p class="text-blue-100 mb-6">Diagnosi gratuita, 30 minuti in laboratorio, garanzia 12 mesi. Corso Allamano 17, Torino.</p>
        <div class="flex gap-4 justify-center flex-wrap">
            <a href="tel:+393515022219" class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-6 py-3 rounded-lg transition-colors">📞 Chiama Ora</a>
            <a href="https://wa.me/393515022219?text={{ rawurlencode('Vetrino fotocamera iPhone — 60€') }}" target="_blank" class="bg-green-500 hover:bg-green-400 text-white font-bold px-6 py-3 rounded-lg transition-colors">💬 WhatsApp</a>
        </div>
    </div>
</section>
@endsection
