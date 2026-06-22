<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex">
    <!-- Bagian Kiri - Banner Ungu -->
    <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-primary-600 to-primary-800 text-white flex-col justify-center items-center p-12">
        <div class="mb-8">
            <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold mt-4">SI-OBE</h2>
        </div>
        
        <!-- Preview Mockup -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-2xl max-w-md">
            <div class="flex items-center gap-2 mb-4 text-white/80 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M3 6h18M3 18h18"/>
                </svg>
                <span>Login Page - SI-OBE</span>
            </div>
            <div class="bg-gradient-to-r from-primary-600 to-primary-800 rounded-xl p-6 border border-white/20">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-semibold text-white">SI-OBE</div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="w-full h-2 bg-white/30 rounded-full mb-2"></div>
                        <div class="w-2/3 h-2 bg-white/20 rounded-full"></div>
                    </div>
                    <div class="bg-white/10 rounded-lg p-4">
                        <div class="w-full h-2 bg-white/30 rounded-full mb-2"></div>
                        <div class="w-2/3 h-2 bg-white/20 rounded-full"></div>
                    </div>
                </div>
                <div class="mt-4 bg-primary-700 rounded-lg py-2 px-4 text-center text-sm font-medium text-white">
                    Masuk ke Akun
                </div>
            </div>
        </div>
        
        <!-- Text Dibawah -->
        <div class="mt-8 text-center max-w-md">
            <h3 class="text-2xl font-bold mb-2">Modernizing Education</h3>
            <p class="text-primary-100 text-sm leading-relaxed">Streamlining student outcomes and curriculum management with precision-engineered data tools.</p>
        </div>
        
        <!-- Indicator Dots -->
        <div class="flex gap-2 mt-8">
            <div class="w-2 h-2 bg-white rounded-full"></div>
            <div class="w-2 h-2 bg-white/50 rounded-full"></div>
            <div class="w-2 h-2 bg-white/50 rounded-full"></div>
        </div>
    </div>

    <!-- Bagian Kanan - Form Login -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Selamat Datang di SI-OBE</h2>
                <p class="text-gray-500 text-sm">Sistem Informasi Outcome Based Education</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form wire:submit="login" class="space-y-6">
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 font-medium"/>
                    <div class="mt-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <x-text-input 
                            wire:model="form.email" 
                            id="email" 
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-primary-500 focus:ring-primary-500 transition-all" 
                            type="email" 
                            name="email" 
                            placeholder="name@university.ac.id"
                            required 
                            autofocus 
                            autocomplete="username" 
                        />
                    </div>
                    <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <div class="flex justify-between items-center mb-2">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium"/>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" wire:navigate class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <div class="mt-2 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <x-text-input 
                            wire:model="form.password" 
                            id="password" 
                            class="block w-full pl-10 pr-10 py-3 border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-primary-500 focus:ring-primary-500 transition-all"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required 
                            autocomplete="current-password" 
                        />
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <svg class="h-5 w-5 text-gray-400 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500" name="remember">
                    <label for="remember" class="ms-2 text-sm text-gray-600">{{ __('Ingat saya di perangkat ini') }}</label>
                </div>

                <!-- Tombol Login -->
                <div>
                    <x-primary-button class="w-full justify-center py-3 bg-primary-600 hover:bg-primary-700 rounded-xl text-white font-medium transition-all shadow-lg shadow-primary-500/30">
                        {{ __('Masuk ke Akun') }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </x-primary-button>
                </div>
            </form>
            
            <!-- Atau Login SSO -->
            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-400">ATAU</span>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button class="w-full flex items-center justify-center gap-2 py-3 border border-gray-200 rounded-xl bg-white hover:bg-gray-50 text-gray-700 font-medium transition-all">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.6 11.66c0-.63-.05-1.25-.14-1.84H12v3.5h4.34a3.7 3.7 0 01-1.6 2.44v2.03h2.6a6.03 6.03 0 003.56-5.63z" fill="#4285F4"/>
                            <path d="M12 20c2.09 0 3.84-.69 5.14-1.87l-2.6-2.03c-.7.47-1.6.74-2.54.74-1.95 0-3.6-1.32-4.19-3.09H5.15v2.1A9.99 9.99 0 0012 20z" fill="#34A853"/>
                            <path d="M7.81 13.75a4.5 4.5 0 010-3.5V8.15H5.15a9.99 9.99 0 000 7.7l2.66-2.1z" fill="#FBBC05"/>
                            <path d="M12 7.34c1.1 0 2.09.38 2.86 1.12l2.14-2.14C15.84 4.99 14.09 4 12 4 7.75 4 4.17 6.48 2.81 10l2.66 2.1c.6-1.77 2.24-3.09 4.2-3.09z" fill="#EA4335"/>
                        </svg>
                        Lanjutkan dengan SSO Kampus
                    </button>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-400">COPYRIGHT © 2024 SI-OBE. ALL RIGHTS RESERVED.</p>
            </div>
        </div>
    </div>
</div>
