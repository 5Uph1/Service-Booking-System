@extends('layouts.app')

@section('title', 'Celestia Portrait')

@section('content')

    <script>
        window.__bookedTimes = @json($bookedTimes ?? []);
    </script>

    <div x-data="{
                                                            modalOpen: false,
                                                            selectedPackage: '',
                                                            selectedTime: '',
                                                            selectedDate: '',
                                                            showSuccessToast: {{ session('success') ? 'true' : 'false' }},
                                                            bookedTimes: window.__bookedTimes,
                                                            timeSlots: ['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00'],

                                                            openModal(packageName) {
                                                                this.selectedPackage = packageName;
                                                                this.selectedTime = '';
                                                                this.selectedDate = '';
                                                                this.bookedTimes = window.__bookedTimes;
                                                                this.modalOpen = true;
                                                                document.body.style.overflow = 'hidden';
                                                            },
                                                            closeModal() {
                                                                this.modalOpen = false;
                                                                document.body.style.overflow = '';
                                                            },
                                                            async fetchBookedTimes() {
                                                                if (!this.selectedDate) return;
                                                                this.selectedTime = '';
                                                                try {
                                                                    const res = await fetch(`/bookings/booked-times?date=${this.selectedDate}`);
                                                                    const data = await res.json();
                                                                    this.bookedTimes = data.booked_times;
                                                                } catch (e) {
                                                                    this.bookedTimes = [];
                                                                }
                                                            }
                                                        }">

        <!-- POP-UP NOTIFIKASI SUKSES -->
        @if(session('success'))
            <template x-if="showSuccessToast">
                <div x-init="setTimeout(() => showSuccessToast = false, 100000)"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="fixed bottom-4 right-4 left-4 md:bottom-10 md:right-10 md:left-auto z-[110] max-w-md w-auto md:w-full bg-secondary text-on-secondary p-6 md:p-8 shadow-[0_20px_50px_rgba(0,0,0,0.3)] border border-white/20 backdrop-blur-sm">

                    <div class="flex items-start gap-4 md:gap-5">
                        <div class="bg-white/20 p-2 md:p-3 rounded-full flex-shrink-0">
                            <span class="material-symbols-outlined text-white text-[22px] md:text-[28px]">verified</span>
                        </div>

                        <div class="flex-grow">
                            <p class="font-label text-[11px] uppercase tracking-[0.3em] text-white/70 mb-2">Reservation
                                Confirmed</p>
                            <p class="font-display text-h4 mb-4 leading-tight">Terima Kasih,
                                {{ explode(' ', auth()->user()->name ?? 'Pelanggan')[0] }}!
                            </p>

                            <div class="bg-black/10 border border-white/10 p-3 md:p-4 mb-4">
                                <p class="font-label text-[9px] uppercase tracking-widest opacity-60 mb-1">Kode Booking Anda:
                                </p>
                                <p class="font-mono text-h3 font-bold tracking-tighter text-white">
                                    {{ session('booking_code') }}
                                </p>
                            </div>

                            <p class="font-body-sm text-white/80 leading-relaxed mb-6">
                                {{ session('success') }}
                            </p>

                            <button @click="showSuccessToast = false"
                                class="w-full bg-white text-secondary py-3 font-label text-[11px] uppercase tracking-widest hover:bg-secondary-container hover:text-on-secondary-container transition-all duration-300 cursor-pointer">
                                Saya Mengerti
                            </button>
                        </div>

                        <button @click="showSuccessToast = false"
                            class="opacity-50 hover:opacity-100 transition-all flex-shrink-0">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>
                </div>
            </template>
        @endif

        <!-- Hero Section -->
        <header class="relative w-full h-[600px] md:h-[921px] flex items-center overflow-hidden" id="home">
            <div class="absolute inset-0 z-0">
                <img class="w-full h-full object-cover"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhPBTCT89SBo515Ho5qt6iFWZXb-Tvz5HyHfbINkIPq4mMGkqYGOO7_TXpb7AmU_sKZqAaL4zmGjHpEsEkD8cu6CPU2G8cvuzOlTTIUFK7SBRyFZU9WVoaaS0BvJD17Ru5099GNKFAQedcWT3zmxIkYO2XuMdKCDYeXZfsQO0jAEDI64FyGqbQQaJq8HhfvCjMzENHD93nOwCzCFua772my77lfgfqFd61OzgYYHxbriMkX8xu2zYujzquI08XV7DCMHKIqrnS20c" />
                <div class="absolute inset-0 bg-primary/20 backdrop-brightness-90"></div>
            </div>
            <div class="relative z-10 w-full max-w-container-max mx-auto px-4 md:px-margin">
                <div class="max-w-2xl bg-surface/40 backdrop-blur-md p-6 md:p-12 border border-white/20">
                    <h1 class="font-display text-3xl md:text-display text-on-surface mb-4 md:mb-6">Mengabadikan Setiap Momen Dengan Estetik</h1>
                    <p class="font-body-lg text-sm md:text-body-lg text-on-surface-variant mb-6 md:mb-10 leading-relaxed">
                        Kami menghadirkan ruang kreatif dengan pencahayaan alami dan palet warna hangat yang minimalis.
                        Sempurna untuk menangkap esensi diri Anda dalam bentuk karya seni abadi.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-element-gap">
                        <button @click="openModal('Self Photo')"
                            class="bg-primary text-on-primary px-8 md:px-10 py-3 md:py-4 font-label text-label uppercase tracking-widest hover:bg-secondary transition-all cursor-pointer text-center">
                            Mulai Reservasi
                        </button>
                        <a href="#portofolio">
                            <button
                                class="w-full sm:w-auto border border-outline text-on-surface px-8 md:px-10 py-3 md:py-4 font-label text-label uppercase tracking-widest hover:bg-surface-container transition-all cursor-pointer">
                                Lihat Galeri
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Studio Preview / Gallery -->
        <section class="py-12 md:py-section-gap w-full max-w-container-max mx-auto px-4 md:px-margin" id="portofolio">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 md:mb-16 gap-4 md:gap-gutter">
                <div class="max-w-xl">
                    <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-4 block">Our
                        Portfolio</span>
                    <h2 class="font-h1 text-2xl md:text-h1 text-on-surface">Elegansi dalam Setiap Frame</h2>
                </div>
                <p class="font-body-md text-on-surface-variant max-w-sm md:mb-2">
                    Eksplorasi hasil karya kami yang memadukan teknik lighting profesional dengan keaslian ekspresi.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 md:gap-gutter">
                <div class="md:col-span-8">
                    <div class="matted-image mb-3 md:mb-gutter">
                        <img class="w-full aspect-[16/9] object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAOWfXMkGIA7rCJQWLDvrXmWICVk7Hs1v3i--iy99Td3H4gQRMEciQhmyfKqtltb0PhqMMJJpx2jMmW7f3NP0LeubmfBU3zqgbxIlXd1D7ibtz2Uv8LeaQp0rWDigU_h9e1KGmJWuaLQHNxyJk0heG_uQ6EGxRpxvbykXkRuk16VwQdCmQCbAeyIAYjywt_eaCG570cE_94ni6CetDh-x7Ql9sveR0Tx4NlRV5miMLsAMMBG3kMKSY14G-ksVylj3ZSaLqMyfPH2IE" />
                    </div>
                    <div class="grid grid-cols-2 gap-3 md:gap-gutter">
                        <div class="matted-image">
                            <img class="w-full aspect-square object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuiie599jx2GW8TuHnwSfHCgsIm3JZHGHqRmkhru5LL1tbl_f7Lo-TIvE1gB0gr5jWGUsbFwpTm-q1nmv8bhyHTefCPGf6zyy9gxppgaaSx3NQRiC60tZADPlwaBL-FbCPY7sz6kiTdQE_JdJUHiYntbZ8JDIURSqEcYvX-sMUv0VfNqLfrK_Ud5-G5ExLVJr_GokGVsBb25cyrj5v5Rk16aUD5Q6tr4E5lrJul8rFcr2wmB_kcC53lQ8fYYtcW00l7HOBoVJwCIA" />
                        </div>
                        <div class="matted-image">
                            <img class="w-full aspect-square object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1Q0YleTqKb_iOZubGgQLVkZ_f6KFLYpOcTVcxOHdL2CjRpc9kcDeeCkMMR5bMaFyqkf8g9vq08yZEfVgm51hONbxWloOeF773Gz8Pe4Ey2WZKFQURlevv8FdRTJXadD-bgYXNhxf8XlPsTrq7g2TXqMY5GpovnSLarcdEmFA7M592w92IEQ1L5ybSNGIOjM3bbNO7iKRH4PblwOvL_9i9CWKQLoLuQvkF1lcsSupnBWHZFI11unQe2VM8l1O3tHLKMXEmBJ0AZ3A" />
                        </div>
                    </div>
                </div>
                <div class="md:col-span-4 min-h-[250px] md:min-h-0">
                    <div class="matted-image h-full">
                        <img class="w-full h-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGFdveCf_ILJliQzNvG1eAh_I9lX9QTbP56h4JrGbFZz4_ZLyBFtzvQp_qv8SIlaur4pObPM8MLwxvgfyc6CIbyZa1m8Zfo-NsWN9gh54kvFkGuIJCq1myiy1Er3ikEm_8LEz8ECqizcrC4O6aclL5MVNbJLv4cwS_WY_hMnRl16SnYlcyN_kXb_zLK8Cn_zumfP1TgOFNGZfJIAx8dKock8bpOgDDS9ZoMVyonqaCjqjuUnPNi90uSmUp-6-QA-oy8u-P3i75XT0" />
                    </div>
                </div>
            </div>
        </section>

        <!-- Booking Process Section -->
        <section class="py-12 md:py-section-gap bg-surface-container-low overflow-hidden" id="booking">
            <div class="max-w-container-max mx-auto px-4 md:px-margin">
                <div class="text-center mb-10 md:mb-16">
                    <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-4 block">How it
                        works</span>
                    <h2 class="font-h2 text-2xl md:text-h2 text-on-surface">Proses Booking Mudah</h2>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-gutter relative">
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-4 md:mb-6 z-10">
                            <span class="material-symbols-outlined text-secondary text-[20px] md:text-[24px]">calendar_month</span>
                        </div>
                        <h3 class="font-h3 text-base md:text-h3 mb-2">1. Pilih Tanggal</h3>
                        <p class="font-body-sm text-xs md:text-on-surface-variant text-on-surface-variant">Tentukan jadwal yang sesuai dengan ketersediaan
                            Anda.</p>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-4 md:mb-6 z-10">
                            <span class="material-symbols-outlined text-secondary text-[20px] md:text-[24px]">photo_camera</span>
                        </div>
                        <h3 class="font-h3 text-base md:text-h3 mb-2">2. Pilih Sesi</h3>
                        <p class="font-body-sm text-xs md:text-on-surface-variant text-on-surface-variant">Pilih paket sesi foto yang paling sesuai dengan
                            kebutuhan Anda.</p>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-4 md:mb-6 z-10">
                            <span class="material-symbols-outlined text-secondary text-[20px] md:text-[24px]">door_front</span>
                        </div>
                        <h3 class="font-h3 text-base md:text-h3 mb-2">3. Datang ke Studio</h3>
                        <p class="font-body-sm text-xs md:text-on-surface-variant text-on-surface-variant">Hadir tepat waktu di lokasi studio kami yang nyaman.
                        </p>
                    </div>
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-12 h-12 md:w-16 md:h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-4 md:mb-6 z-10">
                            <span class="material-symbols-outlined text-secondary text-[20px] md:text-[24px]">auto_awesome</span>
                        </div>
                        <h3 class="font-h3 text-base md:text-h3 mb-2">4. Terima Foto</h3>
                        <p class="font-body-sm text-xs md:text-on-surface-variant text-on-surface-variant">Dapatkan hasil foto terbaik Anda dalam waktu
                            singkat.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Available Packages -->
        <section class="py-12 md:py-section-gap w-full max-w-container-max mx-auto px-4 md:px-margin" id="packages">
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 md:mb-16 gap-3">
                <h2 class="font-h2 text-2xl md:text-h2 text-on-surface text-center md:text-left">Paket Studio Kami</h2>
                <div class="h-[1px] bg-outline-variant flex-grow mx-8 hidden md:block"></div>
                <p class="font-body-md text-on-surface-variant italic text-center md:text-left">Harga transparan tanpa biaya tersembunyi.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-gutter">

                <!-- Package 1: Self Photo -->
                <div
                    class="bg-surface border border-outline-variant/30 p-7 md:p-10 flex flex-col hover:shadow-xl transition-all duration-500 group">
                    <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-5 md:mb-6">Individual</span>
                    <h3 class="font-h2 text-2xl md:text-h2 mb-4">Self Photo</h3>
                    <div class="flex items-baseline gap-2 mb-6 md:mb-8">
                        <span class="text-h3 font-h3">Rp 50 rb</span>
                        <span class="text-body-sm text-on-surface-variant">/ 1 jam</span>
                    </div>
                    <ul class="space-y-3 md:space-y-4 mb-8 md:mb-10 flex-grow">
                        <li class="flex items-center gap-2 font-body-sm"><span
                                class="material-symbols-outlined text-[18px] text-secondary">check</span> Unlimited shots
                        </li>
                        <li class="flex items-center gap-2 font-body-sm"><span
                                class="material-symbols-outlined text-[18px] text-secondary">check</span> Digital copies
                            included</li>
                        <li class="flex items-center gap-2 font-body-sm"><span
                                class="material-symbols-outlined text-[18px] text-secondary">check</span> Professional
                            lighting</li>
                    </ul>
                    <button @click="openModal('Self Photo')"
                        class="w-full py-3 md:py-4 border border-primary text-secondary font-label text-label uppercase tracking-widest group-hover:bg-surface-container-highest group-hover:text-primary transition-all cursor-pointer">
                        Pilih Paket
                    </button>
                </div>

                <!-- Package 2: Couple Session -->
                <div
                    class="bg-primary-container text-primary-fixed p-7 md:p-10 flex flex-col shadow-2xl relative rounded-xl overflow-hidden group">
                    <div
                        class="absolute top-0 right-0 bg-secondary text-on-secondary px-4 py-1 font-label text-[10px] uppercase tracking-widest">
                        Populer
                    </div>
                    <span
                        class="font-label text-label text-on-primary-container uppercase tracking-[0.2em] mb-5 md:mb-6">Couple</span>
                    <h3 class="font-h2 text-2xl md:text-h2 text-primary-fixed mb-4">Couple Session</h3>
                    <div class="flex items-baseline gap-2 mb-6 md:mb-8">
                        <span class="text-h3 font-h3 text-primary-fixed-dim">Rp 80 rb</span>
                        <span class="text-body-sm text-on-primary-container">/ 1 jam</span>
                    </div>
                    <ul class="space-y-3 md:space-y-4 mb-8 md:mb-10 flex-grow">
                        <li class="flex items-center gap-2 font-body-sm text-primary-fixed">
                            <span class="material-symbols-outlined text-secondary-fixed-dim text-[18px]">check</span>
                            Romantic lighting setup
                        </li>
                        <li class="flex items-center gap-2 font-body-sm text-primary-fixed">
                            <span class="material-symbols-outlined text-secondary-fixed-dim text-[18px]">check</span> 2
                            high-res edits
                        </li>
                        <li class="flex items-center gap-2 font-body-sm text-primary-fixed">
                            <span class="material-symbols-outlined text-secondary-fixed-dim text-[18px]">check</span> All
                            raw files
                        </li>
                    </ul>
                    <button @click="openModal('Couple Session')"
                        class="w-full py-3 md:py-4 bg-tertiary-fixed text-tertiary font-label text-label uppercase tracking-widest hover:bg-secondary hover:text-on-secondary transition-all rounded-lg cursor-pointer">
                        Pilih Paket
                    </button>
                </div>

                <!-- Package 3: Graduation -->
                <div
                    class="bg-surface border border-outline-variant/30 p-7 md:p-10 flex flex-col hover:shadow-xl transition-all duration-500 group">
                    <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-5 md:mb-6">Celebration</span>
                    <h3 class="font-h2 text-2xl md:text-h2 mb-4">Graduation</h3>
                    <div class="flex items-baseline gap-2 mb-6 md:mb-8">
                        <span class="text-h3 font-h3">Rp 100 rb</span>
                        <span class="text-body-sm text-on-surface-variant">/ 1 jam</span>
                    </div>
                    <ul class="space-y-3 md:space-y-4 mb-8 md:mb-10 flex-grow">
                        <li class="flex items-center gap-2 font-body-sm"><span
                                class="material-symbols-outlined text-[18px] text-secondary">check</span> Family included
                            (max 5)</li>
                        <li class="flex items-center gap-2 font-body-sm"><span
                                class="material-symbols-outlined text-[18px] text-secondary">check</span> Professional props
                        </li>
                        <li class="flex items-center gap-2 font-body-sm"><span
                                class="material-symbols-outlined text-[18px] text-secondary">check</span> 5 high-res edits
                        </li>
                    </ul>
                    <button @click="openModal('Graduation')"
                        class="w-full py-3 md:py-4 border border-primary text-primary font-label text-label uppercase tracking-widest group-hover:bg-surface-container-highest group-hover:text-primary transition-all cursor-pointer">
                        Pilih Paket
                    </button>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-12 md:py-section-gap relative overflow-hidden bg-primary-container">
            <div class="absolute inset-0 opacity-30 pointer-events-none">
                <img class="w-full h-full object-cover" alt="Minimalist photography studio background"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0Rxn5J8i5TE2LMl_IvRmfP7XkH917Z_pHGwF_OsNj3tkrlzw6bkcvX7k1Hey_Sjn4cS5yF0EqXZMLJMaoSluy4aCyUsYMqIJFGZjhiPw06URLn1fT45gRwZk9o5LymJmX_GFfKrBxHgKszR_AK1PxuPkRoLoa0M71UTKApz2WdEs0GOY9iI_Qj6i2Tago-RD3uwWz0hFJayEzkKD1AhHH-SGaW3o4qi1sf8tcQ_KAfaYvVST6AVAUW4I4ppNK0NjO9_yRtlr24rg" />
                <div class="absolute inset-0 bg-primary-container/60"></div>
            </div>
            <div class="relative z-10 max-w-container-max mx-auto px-4 md:px-margin text-center">
                <h2 class="font-display text-2xl md:text-h1 text-primary-fixed mb-6 md:mb-8">Siap Untuk Sesi Anda?</h2>
                <p class="font-body-lg text-sm md:text-base text-primary-fixed-dim max-w-xl mx-auto mb-8 md:mb-12">
                    Jangan lewatkan kesempatan untuk memiliki portofolio diri yang estetik dan berkualitas tinggi.
                </p>
                <button @click="openModal('Self Photo')"
                    class="bg-tertiary-fixed text-on-tertiary-fixed px-10 md:px-16 py-4 md:py-5 font-label text-label uppercase tracking-widest hover:bg-secondary hover:text-on-secondary transition-all rounded-lg shadow-xl cursor-pointer">
                    Reservasi Sekarang
                </button>
            </div>
        </section>

        <!-- ===================== BOOKING MODAL ===================== -->
        <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center sm:px-4" style="display: none;">
            {{-- Overlay --}}
            <div class="absolute inset-0 bg-inverse-surface/60 backdrop-blur-sm" @click="closeModal()"></div>

            {{-- Modal Panel --}}
            <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                class="relative w-full sm:max-w-lg bg-surface border border-outline-variant/30 shadow-2xl z-10 max-h-[95vh] overflow-y-auto rounded-t-2xl sm:rounded-none">
                {{-- Header Modal --}}
                <div class="flex items-start justify-between p-5 md:p-8 border-b border-outline-variant/20 sticky top-0 bg-surface z-10">
                    <div>
                        <p class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-1">Reservasi Sesi</p>
                        <h2 class="font-h3 text-h3 text-on-surface" x-text="selectedPackage"></h2>
                    </div>
                    <button @click="closeModal()"
                        class="text-on-surface-variant hover:text-on-surface transition-all cursor-pointer mt-1">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                {{-- Form Body --}}
                <form action="{{ route('bookings.store') }}" method="POST" class="p-5 md:p-8 space-y-5 md:space-y-6">
                    @csrf

                    <input type="hidden" name="package" :value="selectedPackage">

                    {{-- Customer Name --}}
                    <div>
                        <label class="block font-label text-label text-on-surface-variant uppercase tracking-widest mb-2">
                            Nama Lengkap
                        </label>
                        <input type="text" name="customer_name" required placeholder="Masukkan nama Anda"
                            class="w-full bg-surface-container-low border border-outline-variant text-on-surface font-body-sm text-body-sm px-4 py-3 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-all placeholder:text-on-surface-variant/40">
                    </div>

                    {{-- Phone Number --}}
                    <div>
                        <label class="block font-label text-label text-on-surface-variant uppercase tracking-widest mb-2">
                            Nomor WhatsApp
                        </label>
                        <input type="tel" name="phone_number" required placeholder="08xxxxxxxxxx"
                            class="w-full bg-surface-container-low border border-outline-variant text-on-surface font-body-sm text-body-sm px-4 py-3 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-all placeholder:text-on-surface-variant/40">
                    </div>

                    {{-- Booking Date & Time --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-element-gap">
                        <div>
                            <label
                                class="block font-label text-label text-on-surface-variant uppercase tracking-widest mb-2">
                                Tanggal
                            </label>
                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" x-model="selectedDate"
                                @change="fetchBookedTimes()"
                                class="w-full bg-surface-container-low border border-outline-variant text-on-surface font-body-sm text-body-sm px-4 py-3 focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary transition-all">
                        </div>
                        <div>
                            <label
                                class="block font-label text-label text-on-surface-variant uppercase tracking-widest mb-2">
                                Jam Sesi
                            </label>
                            <input type="hidden" name="booking_time" :value="selectedTime">
                            <p x-show="!selectedDate"
                                class="font-body-sm text-body-sm text-on-surface-variant/50 italic pt-1">
                                Pilih tanggal dulu
                            </p>
                            <div x-show="selectedDate" class="grid grid-cols-4 gap-1.5 md:gap-2">
                                <template x-for="slot in timeSlots" :key="slot">
                                    <button type="button" :disabled="bookedTimes.includes(slot)"
                                        @click="!bookedTimes.includes(slot) && (selectedTime = slot)" :class="{
                                                                            'bg-primary-container text-primary-fixed border-primary-container': selectedTime === slot,
                                                                            'bg-surface-container-low border-outline-variant text-on-surface hover:border-secondary hover:text-secondary': selectedTime !== slot && !bookedTimes.includes(slot),
                                                                            'bg-surface-container border-outline-variant/30 text-on-surface-variant/30 cursor-not-allowed line-through': bookedTimes.includes(slot)
                                                                        }"
                                        class="py-2 px-1 border font-label text-[10px] md:text-[11px] text-center transition-all duration-200"
                                        x-text="slot">
                                    </button>
                                </template>
                            </div>
                            <p x-show="selectedDate && !selectedTime"
                                class="font-label text-[10px] text-error uppercase tracking-widest mt-2">
                                Pilih jam sesi
                            </p>
                        </div>
                    </div>

                    {{-- Paket terpilih --}}
                    <div
                        class="bg-surface-container-low border border-outline-variant/50 px-4 py-3 flex items-center justify-between">
                        <div>
                            <p
                                class="font-label text-label text-on-surface-variant uppercase tracking-widest text-[10px] mb-0.5">
                                Paket Dipilih</p>
                            <p class="font-body-sm text-body-sm text-on-surface font-medium" x-text="selectedPackage"></p>
                        </div>
                        <span class="material-symbols-outlined text-secondary">photo_camera</span>
                    </div>

                    {{-- Footer Tombol --}}
                    <div class="flex gap-3 md:gap-element-gap pt-2 pb-2">
                        <button type="button" @click="closeModal()"
                            class="flex-1 py-3 md:py-3.5 border border-outline text-on-surface-variant font-label text-label uppercase tracking-widest hover:bg-surface-container transition-all cursor-pointer text-sm md:text-base">
                            Batal
                        </button>
                        <button type="submit" x-data="{ loading: false }" @click="loading = true"
                            :class="loading ? 'opacity-50' : ''" :disabled="!selectedTime || !selectedDate"
                            :class="(!selectedTime || !selectedDate) ? 'opacity-40 cursor-not-allowed' : 'hover:bg-secondary hover:text-on-secondary cursor-pointer'"
                            class="flex-1 py-3 md:py-3.5 bg-primary-container text-primary-fixed font-label text-label uppercase tracking-widest transition-all text-sm md:text-base">
                            <span x-show="!loading">Konfirmasi</span>
                            <span x-show="loading">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        {{-- =================== END MODAL =================== --}}

    </div>

@endsection