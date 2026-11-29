<x-guest-layout>
    <link rel="stylesheet" href="{{ asset('css/mystyles.css') }}">

    <x-authentication-card>
        <x-slot name="logo">
            <div style="max-width: 280px; margin: 0 auto 1.25rem auto; display: flex; justify-content: center; align-items: center; text-align: center;">
                <!-- Inclusión directa del SVG del sistema respaldado por VENJAV TECH -->
                <img src="{{ asset('/vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}" alt="Restaurant System by VENJAV TECH"
                    style="width: 100%; max-width: 280px; height: auto; display: block; margin: 0 auto;">
            </div>
            <div class="text-center">
                <h1 class="auth-title">Bienvenido</h1>
                <p class="auth-subtitle">Ingresa tus credenciales corporativas</p>
            </div>
        </x-slot>

        {{-- General Error Alert (Prevents User Enumeration) --}}
        @if ($errors->any())
            <div class="security-alert" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>Las credenciales ingresadas no coinciden con nuestros registros.</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" id="secureLoginForm" novalidate autocomplete="off">
            @csrf

            {{-- Honeypot Anti-Bot --}}
            <input type="text" name="website_hp" id="website_hp" style="display:none !important;" tabindex="-1"
                autocomplete="off">

            {{-- Email Field --}}
            <div class="form-group mt-4">
                <x-label for="email" value="{{ __('Correo electrónico') }}" class="form-label" />
                <div class="input-icon-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 12a4 4 0 11-8 0 4 4 0 018 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                    <x-input id="email" type="email" name="email"
                        class="form-control-custom block mt-1 w-full @error('email') is-invalid @enderror"
                        placeholder="usuario@restaurante.com" :value="old('email')" required
                        autofocus autocomplete="username" spellcheck="false" autocorrect="off" autocapitalize="off" />
                </div>
            </div>

            {{-- Password Field --}}
            <div class="form-group mt-4">
                <x-label for="password" value="{{ __('Contraseña') }}" class="form-label" />
                <div class="input-icon-wrapper password-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <x-input id="password" type="password" name="password"
                        class="form-control-custom block mt-1 w-full @error('password') is-invalid @enderror" placeholder="••••••••"
                        required autocomplete="current-password" spellcheck="false" />
                    <button type="button" class="toggle-password" id="togglePassword"
                        aria-label="Mostrar contraseña">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="auth-actions mt-4 flex items-center justify-between">
                <div class="block">
                    <label for="remember_me" class="flex items-center">
                        <x-checkbox id="remember_me" name="remember" />
                        <span class="ms-2 text-sm text-gray-600">Recordar sesión</span>
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-password-link">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>

            {{-- Submit Button --}}
            <div class="mt-6">
                <button type="submit" class="btn-submit-custom w-full justify-center" id="btnSubmit">
                    <span>Ingresar al Sistema</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </div>
        </form>
    </x-authentication-card>

    <script src="{{ asset('js/MyScripts.js') }}"></script>
</x-guest-layout>
