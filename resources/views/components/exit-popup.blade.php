<div
    x-data="{
        show: false,
        dismissed: false,
        init() {
            if (sessionStorage.getItem('exitPopupDismissed')) return;
            document.addEventListener('mouseleave', (e) => {
                if (e.clientY < 10 && !this.dismissed) {
                    this.show = true;
                }
            });
        },
        dismiss() {
            this.show = false;
            this.dismissed = true;
            sessionStorage.setItem('exitPopupDismissed', '1');
        }
    }"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    @keydown.escape="dismiss()">

    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/60" @click="dismiss()"></div>

    {{-- Modal --}}
    <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 text-center">
        <button @click="dismiss()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="text-5xl mb-4">📱</div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Aspetta!</h2>
        <p class="text-gray-600 mb-6">Hai bisogno di riparare il tuo iPhone? Contattaci ora e ricevi un <strong>preventivo gratuito in 5 minuti</strong>!</p>

        <div class="flex flex-col gap-3">
            <a href="tel:+390110000000" @click="dismiss()" class="btn-primary justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                Chiama Ora: 011 000 0000
            </a>
            <a href="https://wa.me/393330000000?text=Ciao,%20vorrei%20un%20preventivo%20gratuito%20per%20il%20mio%20iPhone" target="_blank" @click="dismiss()" class="btn-whatsapp justify-center">
                💬 Scrivi su WhatsApp
            </a>
        </div>

        <button @click="dismiss()" class="mt-4 text-sm text-gray-400 hover:text-gray-600">No grazie, non ho bisogno</button>
    </div>
</div>
