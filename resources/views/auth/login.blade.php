<x-guest-layout>
    <div class="min-h-screen bg-background flex items-center justify-center px-margin">
        <div class="w-full max-w-[440px]">
            
            <!-- Branding Section -->
            <div class="mb-12 text-center">
                <span class="font-label text-label text-secondary uppercase tracking-[0.3em] mb-3 block">Portal Admin</span>
                <h1 class="font-display text-h2 text-on-surface uppercase tracking-tight">
                    Celestia <span class="italic font-light text-on-surface-variant">Studio</span>
                </h1>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant/30 p-8 md:p-10 shadow-sm relative overflow-hidden">
                <!-- Decorative Element -->
                <div class="absolute top-0 right-0 w-1 h-full bg-secondary"></div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-6 font-body-sm" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-8">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-3 block">
                            Email Address
                        </label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-0 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-secondary transition-colors text-[20px]">person</span>
                            <input id="email" 
                                class="w-full bg-transparent border-b border-outline-variant/50 focus:border-secondary py-3 pl-8 font-body-sm text-on-surface outline-none transition-all placeholder:text-on-surface-variant/30" 
                                type="email" name="email" :value="old('email')" required autofocus placeholder="admin@celestia.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-[11px] uppercase tracking-wider" />
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <label for="password" class="font-label text-[10px] uppercase tracking-widest text-on-surface-variant block">
                                Password
                            </label>
                        </div>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-0 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-secondary transition-colors text-[20px]">lock</span>
                            <input id="password" 
                                class="w-full bg-transparent border-b border-outline-variant/50 focus:border-secondary py-3 pl-8 font-body-sm text-on-surface outline-none transition-all placeholder:text-on-surface-variant/30"
                                type="password" name="password" required placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-[11px] uppercase tracking-wider" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <label for="remember_me" class="flex items-center cursor-pointer group">
                            <div class="relative flex items-center">
                                <input id="remember_me" type="checkbox" name="remember" class="peer hidden">
                                <div class="w-4 h-4 border border-outline-variant group-hover:border-secondary peer-checked:bg-secondary peer-checked:border-secondary transition-all"></div>
                                <span class="material-symbols-outlined absolute text-on-secondary text-[14px] scale-0 peer-checked:scale-100 transition-transform">check</span>
                            </div>
                            <span class="ms-3 font-label text-[11px] text-on-surface-variant uppercase tracking-widest">Remember device</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                        class="w-full bg-secondary text-on-secondary py-4 font-label text-[12px] uppercase tracking-[0.3em] hover:bg-secondary/90 transition-all active:scale-[0.99] flex items-center justify-center gap-3">
                        Authorize Access
                        <span class="material-symbols-outlined text-[18px]">arrow_right_alt</span>
                    </button>
                </form>
            </div>

            <!-- Bottom Branding -->
            <div class="mt-12 flex justify-between items-center opacity-40">
                <p class="font-label text-[10px] text-on-surface-variant uppercase tracking-widest leading-loose">
                    &copy; {{ date('Y') }} Celestia Portrait<br>Management System v1.0
                </p>
                <span class="material-symbols-outlined text-on-surface-variant">verified_user</span>
            </div>
        </div>
    </div>
</x-guest-layout>