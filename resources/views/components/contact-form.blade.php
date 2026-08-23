@props(['services' => [], 'title' => 'Invia un Messaggio', 'compact' => false])

<div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
    <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $title }}</h3>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-4">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div class="{{ $compact ? 'grid grid-cols-1' : 'grid grid-cols-1 sm:grid-cols-2' }} gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome *</label>
                <input type="text" name="name" id="name" required
                       value="{{ old('name') }}"
                       placeholder="Il tuo nome"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('name') border-red-400 @enderror">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telefono *</label>
                <input type="tel" name="phone" id="phone" required
                       value="{{ old('phone') }}"
                       placeholder="+39 351 502 2219"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('phone') border-red-400 @enderror">
                @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        @if(!$compact)
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" id="email"
                   value="{{ old('email') }}"
                   placeholder="tua@email.com"
                   class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
        </div>
        @endif

        @if(count($services) > 0)
        <div>
            <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Servizio</label>
            <select name="service" id="service" class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                <option value="">Seleziona il servizio...</option>
                @foreach($services as $service)
                    <option value="{{ $service['slug'] }}" {{ old('service') === $service['slug'] ? 'selected' : '' }}>
                        {{ $service['title'] }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif

        <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Messaggio *</label>
            <textarea name="message" id="message" rows="{{ $compact ? 3 : 4 }}" required
                      placeholder="Descrivi il problema del tuo iPhone..."
                      class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none @error('message') border-red-400 @enderror">{{ old('message') }}</textarea>
            @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-start gap-2">
            <input type="checkbox" name="privacy" id="privacy" required class="mt-1 rounded border-gray-300">
            <label for="privacy" class="text-sm text-gray-600">
                Accetto la <a href="#" class="text-blue-700 hover:underline">Privacy Policy</a> e autorizzo il trattamento dei dati personali. *
            </label>
        </div>

        <button type="submit" class="btn-primary w-full justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
            Invia Messaggio
        </button>
    </form>
</div>
