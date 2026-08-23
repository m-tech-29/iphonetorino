@extends('layouts.app')

@php
$breadcrumbs = [
    ['name' => 'Home', 'url' => route('home')],
    ['name' => 'Contatti', 'url' => route('contact')],
];
@endphp

@section('content')
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="section-title">Contattaci</h1>
            <p class="section-subtitle">Siamo qui per aiutarti. Scrivi, chiama o vieni direttamente da noi a Torino.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8 mb-12">
            <a href="tel:+393515022219" class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100 hover:shadow-xl hover:border-blue-200 transition-all">
                <div class="text-5xl mb-4">📞</div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Chiamaci</h2>
                <p class="text-gray-600 mb-4">Risposta immediata durante l'orario di lavoro</p>
                <div class="text-blue-700 font-bold text-2xl">351 502 2219</div>
                <div class="text-gray-500 text-sm mt-2">Lun-Ven 9-19 | Sab 9-17</div>
            </a>
            <a href="https://wa.me/393515022219?text=Ciao,%20ho%20bisogno%20di%20assistenza%20per%20il%20mio%20iPhone" target="_blank" rel="noopener"
               class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100 hover:shadow-xl hover:border-green-200 transition-all">
                <div class="text-5xl mb-4">💬</div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">WhatsApp</h2>
                <p class="text-gray-600 mb-4">Scrivici un messaggio, rispondiamo subito</p>
                <div class="text-green-600 font-bold text-2xl">351 502 2219</div>
                <div class="text-gray-500 text-sm mt-2">Risposta in pochi minuti</div>
            </a>
            <div class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100">
                <div class="text-5xl mb-4">📍</div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Vieni da Noi</h2>
                <p class="text-gray-600 mb-4">Senza appuntamento, ti aspettiamo</p>
                <div class="text-gray-800 font-semibold">Via Roma 1, Torino</div>
                <div class="text-gray-500 text-sm mt-2">TO 10100</div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 items-start">
            <div>
                <div class="bg-gray-100 rounded-xl overflow-hidden h-72 mb-6">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2817.5!2d7.6869!3d45.0703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDXCsDA0JzEzLjEiTiA3wrA0MSc3Mi44IkU!5e0!3m2!1sit!2sit!4v1234567890"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="bg-white rounded-xl p-6 border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-4 text-lg">Informazioni Utili</h3>
                    <div class="space-y-3 text-gray-600">
                        <div class="flex gap-3">
                            <span class="text-blue-700 text-xl shrink-0">📍</span>
                            <div>
                                <div class="font-semibold text-gray-800">Indirizzo</div>
                                <div>Via Roma 1, Torino, TO 10100</div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="text-blue-700 text-xl shrink-0">🕐</span>
                            <div>
                                <div class="font-semibold text-gray-800">Orari</div>
                                <div>Lun-Ven: 9:00 - 19:00</div>
                                <div>Sabato: 9:00 - 17:00</div>
                                <div class="text-gray-400">Domenica: Chiuso</div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="text-blue-700 text-xl shrink-0">🚌</span>
                            <div>
                                <div class="font-semibold text-gray-800">Come Arrivare</div>
                                <div>Metro: Fermata Porta Nuova (5 min a piedi)</div>
                                <div>Bus: Linee 13, 15, 55, 68</div>
                                <div>Auto: ZTL zona, parcheggio in Piazza Carlo Felice</div>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <span class="text-blue-700 text-xl shrink-0">📧</span>
                            <div>
                                <div class="font-semibold text-gray-800">Email</div>
                                <a href="mailto:info@iphonetorino.com" class="hover:text-blue-700">info@iphonetorino.com</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('components.contact-form', ['services' => $services, 'title' => 'Invia un Messaggio'])
        </div>
    </div>
</section>
@endsection
