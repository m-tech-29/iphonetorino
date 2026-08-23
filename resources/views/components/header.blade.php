<header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileOpen: false }">
    {{-- Top bar --}}
    <div class="bg-blue-700 text-white text-sm py-2">
        <div class="container mx-auto px-4 flex flex-wrap justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <a href="tel:+393515022219" class="flex items-center gap-1 hover:text-blue-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span class="hidden sm:inline">351 502 2219</span>
                    <span class="sm:hidden">Chiama</span>
                </a>
                <a href="https://wa.me/393515022219?text=Ciao,%20ho%20bisogno%20di%20riparare%20il%20mio%20iPhone" target="_blank" rel="noopener" class="flex items-center gap-1 hover:text-green-200 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    <span class="hidden sm:inline">WhatsApp</span>
                </a>
            </div>
            <div class="hidden sm:flex items-center gap-1 text-blue-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Lun-Ven 9-19 | Sab 9-17</span>
            </div>
        </div>
    </div>

    {{-- Main nav --}}
    <nav class="container mx-auto px-4 py-3">
        <div class="flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-700 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-bold text-blue-700 text-lg leading-tight">iPhone Torino</div>
                    <div class="text-xs text-gray-500 leading-tight">Centro Riparazione</div>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden lg:flex items-center gap-6">
                <a href="{{ route('services.index') }}" class="text-gray-700 hover:text-blue-700 font-medium transition-colors">Servizi</a>
                <a href="{{ route('models.index') }}" class="text-gray-700 hover:text-blue-700 font-medium transition-colors">Modelli</a>
                <a href="{{ route('pricing') }}" class="text-gray-700 hover:text-blue-700 font-medium transition-colors">Prezzi</a>
                <a href="{{ route('vetrino-fotocamera.index') }}" class="text-blue-700 hover:text-blue-900 font-semibold transition-colors">Vetrino Fotocamera 60€</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-700 font-medium transition-colors">Chi Siamo</a>
                <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-blue-700 font-medium transition-colors">Blog</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-700 font-medium transition-colors">Contatti</a>
                <a href="tel:+393515022219" class="btn-primary text-sm py-2 px-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    Chiama Ora
                </a>
            </div>

            {{-- Mobile menu button --}}
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden p-2 rounded-lg hover:bg-gray-100" aria-label="Menu">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-cloak class="lg:hidden mt-4 pb-4 border-t border-gray-100 pt-4">
            <div class="flex flex-col gap-3">
                <a href="{{ route('services.index') }}" class="text-gray-700 hover:text-blue-700 font-medium py-2">Servizi</a>
                <a href="{{ route('models.index') }}" class="text-gray-700 hover:text-blue-700 font-medium py-2">Modelli iPhone</a>
                <a href="{{ route('pricing') }}" class="text-gray-700 hover:text-blue-700 font-medium py-2">Prezzi</a>
                <a href="{{ route('vetrino-fotocamera.index') }}" class="text-blue-700 hover:text-blue-900 font-semibold py-2">Vetrino Fotocamera 60€</a>
                <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-700 font-medium py-2">Chi Siamo</a>
                <a href="{{ route('blog.index') }}" class="text-gray-700 hover:text-blue-700 font-medium py-2">Blog</a>
                <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-700 font-medium py-2">Contatti</a>
                <div class="flex gap-3 mt-2">
                    <a href="tel:+393515022219" class="btn-primary flex-1 justify-center text-sm py-2">📞 Chiama</a>
                    <a href="https://wa.me/393515022219" target="_blank" class="btn-whatsapp flex-1 justify-center text-sm py-2">💬 WhatsApp</a>
                </div>
            </div>
        </div>
    </nav>
</header>
