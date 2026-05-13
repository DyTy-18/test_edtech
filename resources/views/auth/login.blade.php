<x-guest-layout>

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white">Iniciar sesión</h2>
        <p class="text-gray-500 text-sm mt-1">Accede a tu panel de control</p>
    </div>

    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-5 bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-sm px-4 py-3 rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">
                Correo electrónico
            </label>
            <input id="email" name="email" type="email"
                   value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full bg-gray-800/80 border text-white rounded-lg px-4 py-3 text-sm placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition {{ $errors->has('email') ? 'border-red-500' : 'border-gray-700' }}"
                   placeholder="tu@correo.com">
            @error('email')
                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Contraseña --}}
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-gray-300">
                    Contraseña
                </label>
                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                       class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
            <input id="password" name="password" type="password"
                   required autocomplete="current-password"
                   class="w-full bg-gray-800/80 border text-white rounded-lg px-4 py-3 text-sm placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition {{ $errors->has('password') ? 'border-red-500' : 'border-gray-700' }}"
                   placeholder="••••••••">
            @error('password')
                <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- Recordarme --}}
        <div class="flex items-center gap-2.5">
            <input id="remember_me" name="remember" type="checkbox"
                   class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-gray-900">
            <label for="remember_me" class="text-sm text-gray-400 select-none cursor-pointer">
                Mantener sesión iniciada
            </label>
        </div>

        {{-- Botón --}}
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-semibold py-3 rounded-lg transition-colors duration-150 text-sm mt-2">
            Iniciar sesión
        </button>

    </form>

</x-guest-layout>
