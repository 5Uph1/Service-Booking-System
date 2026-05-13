<nav class="docked full-width top-0 sticky z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30">
    <div class="relative flex items-center px-4 md:px-margin py-4 md:py-5 w-full max-w-container-max mx-auto">

        <!-- Logo (kiri) -->
        <div class="font-h3 text-lg md:text-h3 font-medium text-on-surface tracking-tight flex-shrink-0">
            Celestia Portrait
        </div>

        <!-- Desktop Menu Links — absolute center -->
        <div x-data="{
                activeSection: 'home',
                init() {
                    window.addEventListener('scroll', () => {
                        const sections = ['home', 'portofolio', 'booking'];
                        const scrollPos = window.scrollY + 200;
                        sections.forEach(id => {
                            const el = document.getElementById(id);
                            if (el && scrollPos >= el.offsetTop && scrollPos < (el.offsetTop + el.offsetHeight)) {
                                this.activeSection = id;
                            }
                        });
                    });
                }
             }"
            class="hidden md:flex absolute left-1/2 -translate-x-1/2 gap-gutter items-center">
            <a href="#home"
                :class="activeSection === 'home' ? 'text-secondary border-b-2 border-secondary font-semibold' : 'text-on-surface-variant/80 font-medium'"
                class="font-label text-[13px] tracking-widest pb-1 transition-all duration-300">
                HOME
            </a>
            <a href="#portofolio"
                :class="activeSection === 'portofolio' ? 'text-secondary border-b-2 border-secondary font-semibold' : 'text-on-surface-variant/80 font-medium'"
                class="font-label text-[13px] tracking-widest pb-1 hover:text-secondary hover:border-b-2 hover:border-secondary/50 transition-all duration-300">
                PORTOFOLIO
            </a>
            <a href="#booking"
                :class="activeSection === 'booking' ? 'text-secondary border-b-2 border-secondary font-semibold' : 'text-on-surface-variant/80 font-medium'"
                class="font-label text-[13px] tracking-widest pb-1 hover:text-secondary hover:border-b-2 hover:border-secondary/50 transition-all duration-300">
                HOW TO BOOK
            </a>
        </div>

        <!-- Kanan: Book Now + Hamburger -->
        <div x-data="{ mobileOpen: false }" class="flex items-center gap-3 ml-auto flex-shrink-0">

            <!-- Book Now Button -->
            <a href="#packages">
                <button
                    class="bg-primary-container text-primary-fixed px-5 md:px-8 py-2.5 md:py-3 font-label text-[10px] md:text-[11px] uppercase tracking-[0.2em] hover:bg-secondary hover:text-on-secondary transition-all rounded-lg shadow-sm cursor-pointer">
                    Book Now
                </button>
            </a>

            <!-- Hamburger Icon (mobile only) -->
            <button @click="mobileOpen = !mobileOpen"
                class="md:hidden p-2 text-on-surface-variant hover:text-on-surface transition-all cursor-pointer">
                <span class="material-symbols-outlined" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
            </button>

            <!-- Mobile Dropdown Menu -->
            <div x-show="mobileOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2"
                @click.outside="mobileOpen = false"
                class="absolute top-full left-0 right-0 bg-surface/95 backdrop-blur-md border-b border-outline-variant/30 shadow-lg md:hidden"
                style="display: none;">
                <div class="flex flex-col px-4 py-4 gap-1 max-w-container-max mx-auto">
                    <a href="#home" @click="mobileOpen = false"
                        class="font-label text-[13px] tracking-widest py-3 px-2 text-on-surface-variant/80 hover:text-secondary border-b border-outline-variant/20">
                        HOME
                    </a>
                    <a href="#portofolio" @click="mobileOpen = false"
                        class="font-label text-[13px] tracking-widest py-3 px-2 text-on-surface-variant/80 hover:text-secondary border-b border-outline-variant/20">
                        PORTOFOLIO
                    </a>
                    <a href="#booking" @click="mobileOpen = false"
                        class="font-label text-[13px] tracking-widest py-3 px-2 text-on-surface-variant/80 hover:text-secondary">
                        HOW TO BOOK
                    </a>
                </div>
            </div>
        </div>

    </div>
</nav>