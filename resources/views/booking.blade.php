<!DOCTYPE html>

<html class="light" lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-secondary-container": "#586755",
                        "primary-fixed-dim": "#c9c6c1",
                        "primary-container": "#2b2a27",
                        "surface-tint": "#605e5a",
                        "on-primary-container": "#94918d",
                        "tertiary-fixed-dim": "#d3c4b8",
                        "surface-container-low": "#f7f3f1",
                        "surface-container-high": "#ebe7e6",
                        "on-surface-variant": "#484740",
                        "inverse-surface": "#313030",
                        "secondary-fixed": "#d7e7d1",
                        "surface-container": "#f1edec",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed": "#111f11",
                        "on-primary": "#ffffff",
                        "error-container": "#ffdad6",
                        "tertiary": "#1c150d",
                        "on-primary-fixed": "#1c1c19",
                        "inverse-primary": "#c9c6c1",
                        "background": "#fdf8f7",
                        "surface-dim": "#ddd9d8",
                        "secondary": "#536251",
                        "outline-variant": "#cac6bd",
                        "on-error": "#ffffff",
                        "secondary-fixed-dim": "#bbcbb6",
                        "outline": "#79776f",
                        "surface-bright": "#fdf8f7",
                        "surface-container-highest": "#e5e2e0",
                        "on-tertiary-fixed-variant": "#4f453c",
                        "tertiary-container": "#312921",
                        "on-tertiary-fixed": "#221a13",
                        "surface-container-lowest": "#ffffff",
                        "on-error-container": "#93000a",
                        "tertiary-fixed": "#f0e0d3",
                        "secondary-container": "#d4e4ce",
                        "on-secondary-fixed-variant": "#3c4b3a",
                        "error": "#ba1a1a",
                        "on-surface": "#1c1b1b",
                        "primary-fixed": "#e6e2dd",
                        "surface": "#fdf8f7",
                        "inverse-on-surface": "#f4f0ef",
                        "on-tertiary": "#ffffff",
                        "on-background": "#1c1b1b"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "element-gap": "16px",
                        "section-gap": "80px",
                        "margin": "32px",
                        "unit": "8px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "h3": ["Noto Serif"],
                        "body-lg": ["Plus Jakarta Sans"],
                        "h2": ["Noto Serif"],
                        "body-sm": ["Plus Jakarta Sans"],
                        "display": ["Noto Serif"],
                        "label": ["Plus Jakarta Sans"],
                        "h1": ["Noto Serif"],
                        "body-md": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "h3": ["1.5rem", { "lineHeight": "1.4", "fontWeight": "500" }],
                        "body-lg": ["1.125rem", { "lineHeight": "1.7", "fontWeight": "400" }],
                        "h2": ["2.25rem", { "lineHeight": "1.3", "fontWeight": "400" }],
                        "body-sm": ["0.875rem", { "lineHeight": "1.5", "fontWeight": "400" }],
                        "display": ["4rem", { "lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "400" }],
                        "label": ["0.75rem", { "lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "h1": ["3rem", { "lineHeight": "1.2", "letterSpacing": "-0.01em", "fontWeight": "400" }],
                        "body-md": ["1rem", { "lineHeight": "1.6", "fontWeight": "400" }]
                    }
                },
            },
        }
    </script>
    <style>
        .glass-card {
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .matted-image {
            padding: 24px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md overflow-x-hidden">
    <!-- TopAppBar Navigation -->
    <nav class="docked full-width top-0 sticky z-50 bg-surface/90 backdrop-blur-md border-b border-outline-variant/30">
        <div class="flex justify-between items-center px-margin py-5 w-full max-w-container-max mx-auto">
            <div class="font-h3 text-h3 font-medium text-on-surface tracking-tight">
                Lumina Studio
            </div>

            <!-- Menu Links -->
            <div class="hidden md:flex gap-gutter items-center">
                <a class="font-label text-[13px] font-semibold tracking-widest text-secondary border-b-2 border-secondary pb-1 transition-all duration-300"
                    href="#">HOME</a>
                <a class="font-label text-[13px] font-medium tracking-widest text-on-surface-variant/80 pb-1 hover:text-secondary hover:border-b-2 hover:border-secondary/50 transition-all duration-300"
                    href="#packages">PACKAGES</a>

                <a class="font-label text-[13px] font-medium tracking-widest text-on-surface-variant/80 pb-1 hover:text-secondary hover:border-b-2 hover:border-secondary/50 transition-all duration-300"
                    href="#booking">BOOK NOW</a>

                <a class="font-label text-[13px] font-medium tracking-widest text-on-surface-variant/80 pb-1 hover:text-secondary hover:border-b-2 hover:border-secondary/50 transition-all duration-300"
                    href="#admin">ADMIN</a>
            </div>
            <button
                class="bg-primary-container text-primary-fixed px-8 py-3 font-label text-[11px] uppercase tracking-[0.2em] hover:bg-secondary hover:text-on-secondary transition-all rounded-lg shadow-sm">
                Book Now
            </button>
        </div>
    </nav>
    <!-- Hero Section -->
    <header class="relative w-full h-[921px] flex items-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover"
                data-alt="A warm and inviting professional photography studio interior bathed in soft, natural golden hour sunlight streaming through large industrial windows. The space features minimalist decor with cream-colored walls, organic wood textures, and high-end camera equipment on sleek tripods. The overall mood is serene and luxurious, highlighting a gallery-minimalist aesthetic with a palette of soft sands and rich charcoals."
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhPBTCT89SBo515Ho5qt6iFWZXb-Tvz5HyHfbINkIPq4mMGkqYGOO7_TXpb7AmU_sKZqAaL4zmGjHpEsEkD8cu6CPU2G8cvuzOlTTIUFK7SBRyFZU9WVoaaS0BvJD17Ru5099GNKFAQedcWT3zmxIkYO2XuMdKCDYeXZfsQO0jAEDI64FyGqbQQaJq8HhfvCjMzENHD93nOwCzCFua772my77lfgfqFd61OzgYYHxbriMkX8xu2zYujzquI08XV7DCMHKIqrnS20c" />
            <div class="absolute inset-0 bg-primary/20 backdrop-brightness-90"></div>
        </div>
        <div class="relative z-10 w-full max-w-container-max mx-auto px-margin">
            <div class="max-w-2xl bg-surface/40 backdrop-blur-md p-12 border border-white/20">
                <h1 class="font-display text-display text-on-surface mb-6">Mengabadikan Setiap Momen Dengan Estetik</h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 leading-relaxed">
                    Kami menghadirkan ruang kreatif dengan pencahayaan alami dan palet warna hangat yang minimalis.
                    Sempurna untuk menangkap esensi diri Anda dalam bentuk karya seni abadi.
                </p>
                <div class="flex gap-element-gap">
                    <button
                        class="bg-primary text-on-primary px-10 py-4 font-label text-label uppercase tracking-widest hover:bg-secondary transition-all">
                        Mulai Reservasi
                    </button>
                    <button
                        class="border border-outline text-on-surface px-10 py-4 font-label text-label uppercase tracking-widest hover:bg-surface-container transition-all">
                        Lihat Galeri
                    </button>
                </div>
            </div>
        </div>
    </header>
    <!-- Studio Preview / Gallery -->
    <section class="py-section-gap w-full max-w-container-max mx-auto px-margin">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-gutter">
            <div class="max-w-xl">
                <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-4 block">Our
                    Portfolio</span>
                <h2 class="font-h1 text-h1 text-on-surface">Elegansi dalam Setiap Frame</h2>
            </div>
            <p class="font-body-md text-on-surface-variant max-w-sm mb-2">
                Eksplorasi hasil karya kami yang memadukan teknik lighting profesional dengan keaslian ekspresi.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <div class="md:col-span-8">
                <div class="matted-image mb-gutter">
                    <img class="w-full aspect-[16/9] object-cover"
                        data-alt="A stunning high-end editorial portrait of a woman with a calm expression, posed in a minimalist studio setting with soft side-lighting. The color palette consists of warm beige tones and soft shadows, emphasizing a sophisticated and quiet luxury atmosphere. The composition is clean, with generous whitespace around the subject, echoing a gallery-style presentation."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAOWfXMkGIA7rCJQWLDvrXmWICVk7Hs1v3i--iy99Td3H4gQRMEciQhmyfKqtltb0PhqMMJJpx2jMmW7f3NP0LeubmfBU3zqgbxIlXd1D7ibtz2Uv8LeaQp0rWDigU_h9e1KGmJWuaLQHNxyJk0heG_uQ6EGxRpxvbykXkRuk16VwQdCmQCbAeyIAYjywt_eaCG570cE_94ni6CetDh-x7Ql9sveR0Tx4NlRV5miMLsAMMBG3kMKSY14G-ksVylj3ZSaLqMyfPH2IE" />
                </div>
                <div class="grid grid-cols-2 gap-gutter">
                    <div class="matted-image">
                        <img class="w-full aspect-square object-cover"
                            data-alt="A candid and artistic photograph of a happy couple sharing a quiet moment in a sun-drenched minimalist room. The lighting is natural and airy, with soft lens flares and warm highlights that create a romantic and timeless feeling. The aesthetic is modern and clean, focusing on genuine emotion and curated excellence in a studio environment."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAuiie599jx2GW8TuHnwSfHCgsIm3JZHGHqRmkhru5LL1tbl_f7Lo-TIvE1gB0gr5jWGUsbFwpTm-q1nmv8bhyHTefCPGf6zyy9gxppgaaSx3NQRiC60tZADPlwaBL-FbCPY7sz6kiTdQE_JdJUHiYntbZ8JDIURSqEcYvX-sMUv0VfNqLfrK_Ud5-G5ExLVJr_GokGVsBb25cyrj5v5Rk16aUD5Q6tr4E5lrJul8rFcr2wmB_kcC53lQ8fYYtcW00l7HOBoVJwCIA" />
                    </div>
                    <div class="matted-image">
                        <img class="w-full aspect-square object-cover"
                            data-alt="A professional graduation portrait featuring a student in academic regalia, captured against a clean, textured sand-colored backdrop. The lighting is soft and flattering, highlighting the graduate's proud expression. The overall style is minimalist and professional, utilizing a quiet luxury aesthetic that focuses on the subject's milestone achievement."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1Q0YleTqKb_iOZubGgQLVkZ_f6KFLYpOcTVcxOHdL2CjRpc9kcDeeCkMMR5bMaFyqkf8g9vq08yZEfVgm51hONbxWloOeF773Gz8Pe4Ey2WZKFQURlevv8FdRTJXadD-bgYXNhxf8XlPsTrq7g2TXqMY5GpovnSLarcdEmFA7M592w92IEQ1L5ybSNGIOjM3bbNO7iKRH4PblwOvL_9i9CWKQLoLuQvkF1lcsSupnBWHZFI11unQe2VM8l1O3tHLKMXEmBJ0AZ3A" />
                    </div>
                </div>
            </div>
            <div class="md:col-span-4">
                <div class="matted-image h-full">
                    <img class="w-full h-full object-cover"
                        data-alt="A high-angle artistic shot of a photography studio floor featuring professional gear, minimalist furniture, and long shadows cast by afternoon sun. The aesthetic is industrial yet warm, with a focus on geometric compositions and a sophisticated color palette of charcoal, clay, and cream. The mood is creative and professional, inviting the viewer into a curated space of light and legacy."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGFdveCf_ILJliQzNvG1eAh_I9lX9QTbP56h4JrGbFZz4_ZLyBFtzvQp_qv8SIlaur4pObPM8MLwxvgfyc6CIbyZa1m8Zfo-NsWN9gh54kvFkGuIJCq1myiy1Er3ikEm_8LEz8ECqizcrC4O6aclL5MVNbJLv4cwS_WY_hMnRl16SnYlcyN_kXb_zLK8Cn_zumfP1TgOFNGZfJIAx8dKock8bpOgDDS9ZoMVyonqaCjqjuUnPNi90uSmUp-6-QA-oy8u-P3i75XT0" />
                </div>
            </div>
        </div>
    </section>
    <!-- Booking Process Section -->
    <section class="py-section-gap bg-surface-container-low overflow-hidden" id="booking">
        <div class="max-w-container-max mx-auto px-margin">
            <div class="text-center mb-16">
                <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-4 block">How it
                    works</span>
                <h2 class="font-h2 text-h2 text-on-surface">Proses Booking Mudah</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter relative">
                <!-- Step 1 -->
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-6 z-10">
                        <span class="material-symbols-outlined text-secondary">calendar_month</span>
                    </div>
                    <h3 class="font-h3 text-h3 mb-2">1. Pilih Tanggal</h3>
                    <p class="font-body-sm text-on-surface-variant">Tentukan jadwal yang sesuai dengan ketersediaan
                        Anda.</p>
                </div>
                <!-- Step 2 -->
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-6 z-10">
                        <span class="material-symbols-outlined text-secondary">photo_camera</span>
                    </div>
                    <h3 class="font-h3 text-h3 mb-2">2. Pilih Sesi</h3>
                    <p class="font-body-sm text-on-surface-variant">Pilih paket sesi foto yang paling sesuai dengan
                        kebutuhan Anda.</p>
                </div>
                <!-- Step 3 -->
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-6 z-10">
                        <span class="material-symbols-outlined text-secondary">door_front</span>
                    </div>
                    <h3 class="font-h3 text-h3 mb-2">3. Datang ke Studio</h3>
                    <p class="font-body-sm text-on-surface-variant">Hadir tepat waktu di lokasi studio kami yang nyaman.
                    </p>
                </div>
                <!-- Step 4 -->
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-16 h-16 rounded-full bg-primary text-on-primary flex items-center justify-center mb-6 z-10">
                        <span class="material-symbols-outlined text-secondary">auto_awesome</span>
                    </div>
                    <h3 class="font-h3 text-h3 mb-2">4. Terima Foto</h3>
                    <p class="font-body-sm text-on-surface-variant">Dapatkan hasil foto terbaik Anda dalam waktu
                        singkat.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Available Packages -->
    <section class="py-section-gap w-full max-w-container-max mx-auto px-margin" id="packages">
        <div class="flex flex-col md:flex-row justify-between items-center mb-16">
            <h2 class="font-h2 text-h2 text-on-surface text-center md:text-left">Paket Studio Kami</h2>
            <div class="h-[1px] bg-outline-variant flex-grow mx-8 hidden md:block"></div>
            <p class="font-body-md text-on-surface-variant italic">Harga transparan tanpa biaya tersembunyi.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <!-- Package 1 -->
            <div
                class="bg-surface border border-outline-variant/30 p-10 flex flex-col hover:shadow-xl transition-all duration-500 group">
                <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-6">Individual</span>
                <h3 class="font-h2 text-h2 mb-4">Self Photo</h3>
                <div class="flex items-baseline gap-2 mb-8">
                    <span class="text-h3 font-h3">Rp 50 rb</span>
                    <span class="text-body-sm text-on-surface-variant">/ 1 jam</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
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
                <button
                    class="w-full py-4 border border-primary text-secondary font-label text-label uppercase tracking-widest group-hover:bg-primary group-hover:bg-surface-container-highest group-hover:text-primary transition-all">Pilih
                    Paket</button>
            </div>
            <!-- Package 2 -->
            <!-- Menggunakan background 'primary-container' (#2b2a27) agar terlihat premium dan gelap -->
            <div class="bg-primary-container text-primary-fixed p-10 flex flex-col shadow-2xl relative rounded-xl">

                <!-- Badge Populer: Menggunakan secondary (#536251) dengan teks putih -->
                <div
                    class="absolute top-0 right-0 bg-secondary text-on-secondary px-4 py-1 font-label text-[10px] uppercase tracking-widest">
                    Populer
                </div>

                <!-- Label Kategori: Menggunakan 'on-primary-container' (#94918d) agar halus tapi terbaca -->
                <span class="font-label text-label text-on-primary-container uppercase tracking-[0.2em] mb-6">
                    Couple
                </span>

                <!-- Judul: Menggunakan font h2 dan warna primary-fixed (#e6e2dd) yang kontras di bg gelap -->
                <h3 class="font-h2 text-h2 text-primary-fixed mb-4">Couple Session</h3>

                <!-- Harga: Menggunakan primary-fixed-dim (#c9c6c1) untuk membedakan dengan judul -->
                <div class="flex items-baseline gap-2 mb-8">
                    <span class="text-h3 font-h3 text-primary-fixed-dim">Rp 80 rb</span>
                    <span class="text-body-sm text-on-primary-container">/ 1 jam</span>
                </div>

                <!-- List Fitur: Menggunakan secondary-fixed-dim (#bbcbb6) untuk icon check agar berwarna -->
                <ul class="space-y-4 mb-10 flex-grow">
                    <li class="flex items-center gap-2 font-body-sm text-primary-fixed">
                        <span class="material-symbols-outlined text-secondary-fixed-dim text-[18px]">check</span>
                        Romantic lighting setup
                    </li>
                    <li class="flex items-center gap-2 font-body-sm text-primary-fixed">
                        <span class="material-symbols-outlined text-secondary-fixed-dim text-[18px]">check</span>
                        2 high-res edits
                    </li>
                    <li class="flex items-center gap-2 font-body-sm text-primary-fixed">
                        <span class="material-symbols-outlined text-secondary-fixed-dim text-[18px]">check</span>
                        All raw files
                    </li>
                </ul>

                <!-- Tombol: Background tertiary-fixed (#f0e0d3) dengan teks gelap tertiary (#1c150d) -->
                <!-- Memberikan kesan mewah dan sangat mudah dibaca -->
                <button
                    class="w-full py-4 bg-tertiary-fixed text-tertiary font-label text-label uppercase tracking-widest hover:bg-secondary hover:text-on-secondary transition-all rounded-lg">
                    Pilih Paket
                </button>
            </div>
            <!-- Package 3 -->
            <div
                class="bg-surface border border-outline-variant/30 p-10 flex flex-col hover:shadow-xl transition-all duration-500 group">
                <span class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-6">Celebration</span>
                <h3 class="font-h2 text-h2 mb-4">Graduation</h3>
                <div class="flex items-baseline gap-2 mb-8">
                    <span class="text-h3 font-h3">Rp 100 rb</span>
                    <span class="text-body-sm text-on-surface-variant">/ 1 jam</span>
                </div>
                <ul class="space-y-4 mb-10 flex-grow">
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
                <button
                    class="w-full py-4 border border-primary text-primary font-label text-label uppercase tracking-widest group-hover:bg-primary group-hover:bg-surface-container-highest group-hover:text-primary transition-all">Pilih
                    Paket</button>
            </div>
        </div>
    </section>
    <!-- Admin Panel (Simulated Dashboard) -->
    <section class="py-section-gap bg-surface-container" id="admin">
        <div class="max-w-container-max mx-auto px-margin">
            <div class="glass-card p-10 border border-outline-variant/20">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-gutter">
                    <div>
                        <h2 class="font-h3 text-h3 text-on-surface">Admin Dashboard</h2>
                        <p class="font-body-sm text-on-surface-variant">Kelola jadwal dan pendapatan studio hari ini.
                        </p>
                    </div>
                    <div class="flex gap-4">
                        <div class="bg-surface-container-highest p-4 flex flex-col min-w-[150px]">
                            <span class="font-label text-[10px] uppercase text-on-surface-variant">Today's
                                Revenue</span>
                            <span class="font-h3 text-h3">Rp 1.450.000</span>
                        </div>
                        <div class="bg-secondary/10 p-4 flex flex-col min-w-[150px] border-l-4 border-secondary">
                            <span class="font-label text-[10px] uppercase text-secondary">Active Sessions</span>
                            <span class="font-h3 text-h3 text-secondary">12 Sesi</span>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left font-body-sm">
                        <thead>
                            <tr
                                class="border-b border-outline-variant/30 text-on-surface-variant font-label uppercase tracking-wider">
                                <th class="py-4 px-2">Jam</th>
                                <th class="py-4 px-2">Klien</th>
                                <th class="py-4 px-2">Paket</th>
                                <th class="py-4 px-2">Status</th>
                                <th class="py-4 px-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-outline-variant/10">
                                <td class="py-6 px-2 font-medium">10:00 - 11:00</td>
                                <td class="py-6 px-2">Adinda Putri</td>
                                <td class="py-6 px-2"><span
                                        class="bg-surface-container px-2 py-1 text-[10px] rounded-full">Self
                                        Photo</span></td>
                                <td class="py-6 px-2"><span class="text-secondary flex items-center gap-1"><span
                                            class="w-2 h-2 rounded-full bg-secondary"></span> Selesai</span></td>
                                <td class="py-6 px-2 text-right">
                                    <button class="text-on-surface-variant hover:text-primary transition-all"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                            <tr class="border-b border-outline-variant/10">
                                <td class="py-6 px-2 font-medium">13:00 - 14:00</td>
                                <td class="py-6 px-2">Budi &amp; Citra</td>
                                <td class="py-6 px-2"><span
                                        class="bg-surface-container px-2 py-1 text-[10px] rounded-full">Couple
                                        Session</span></td>
                                <td class="py-6 px-2"><span
                                        class="text-on-primary-container flex items-center gap-1"><span
                                            class="w-2 h-2 rounded-full bg-on-primary-container"></span>
                                        Berlangsung</span></td>
                                <td class="py-6 px-2 text-right">
                                    <button class="text-on-surface-variant hover:text-primary transition-all"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                            <tr class="border-b border-outline-variant/10">
                                <td class="py-6 px-2 font-medium">15:00 - 16:00</td>
                                <td class="py-6 px-2">Universitas Pelita</td>
                                <td class="py-6 px-2"><span
                                        class="bg-surface-container px-2 py-1 text-[10px] rounded-full">Graduation</span>
                                </td>
                                <td class="py-6 px-2"><span class="text-outline flex items-center gap-1"><span
                                            class="w-2 h-2 rounded-full bg-outline"></span> Menunggu</span></td>
                                <td class="py-6 px-2 text-right">
                                    <button class="text-on-surface-variant hover:text-primary transition-all"><span
                                            class="material-symbols-outlined">more_vert</span></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- CTA Section -->
    <section class="py-section-gap relative overflow-hidden bg-primary-container">
        <div class="absolute inset-0 opacity-30 pointer-events-none">
            <img class="w-full h-full object-cover" alt="Minimalist photography studio background"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuD0Rxn5J8i5TE2LMl_IvRmfP7XkH917Z_pHGwF_OsNj3tkrlzw6bkcvX7k1Hey_Sjn4cS5yF0EqXZMLJMaoSluy4aCyUsYMqIJFGZjhiPw06URLn1fT45gRwZk9o5LymJmX_GFfKrBxHgKszR_AK1PxuPkRoLoa0M71UTKApz2WdEs0GOY9iI_Qj6i2Tago-RD3uwWz0hFJayEzkKD1AhHH-SGaW3o4qi1sf8tcQ_KAfaYvVST6AVAUW4I4ppNK0NjO9_yRtlr24rg" />
            <div class="absolute inset-0 bg-primary-container/60"></div>
        </div>
        <div class="relative z-10 max-w-container-max mx-auto px-margin text-center">
            <h2 class="font-display text-h1 text-primary-fixed mb-8">Siap Untuk Sesi Anda?</h2>
            <p class="font-body-lg text-primary-fixed-dim max-w-xl mx-auto mb-12">
                Jangan lewatkan kesempatan untuk memiliki portofolio diri yang estetik dan berkualitas tinggi.
            </p>
            <button
                class="bg-tertiary-fixed text-on-tertiary-fixed px-16 py-5 font-label text-label uppercase tracking-widest hover:bg-secondary hover:text-on-secondary transition-all rounded-lg shadow-xl">
                Reservasi Sekarang
            </button>
        </div>
    </section>
    <!-- Footer -->
    <footer class="bg-surface-container-lowest border-t border-outline-variant/20">
        <div
            class="flex flex-col md:flex-row justify-between items-start px-margin py-section-gap w-full max-w-container-max mx-auto gap-gutter">
            <div class="max-w-xs">
                <div class="font-h2 text-h2 text-primary mb-6">Lumina Studio</div>
                <p class="font-body-sm text-on-surface-variant leading-relaxed mb-6">
                    Curating light and legacy. Kami percaya setiap individu memiliki cerita unik yang layak diabadikan
                    dengan indah.
                </p>
                <div class="flex gap-4">
                    <a class="text-on-surface-variant hover:text-primary transition-all" href="#"><span
                            class="material-symbols-outlined">public</span></a>
                    <a class="text-on-surface-variant hover:text-primary transition-all" href="#"><span
                            class="material-symbols-outlined">share</span></a>
                    <a class="text-on-surface-variant hover:text-primary transition-all" href="#"><span
                            class="material-symbols-outlined">alternate_email</span></a>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-16">
                <div>
                    <h4 class="font-label text-label uppercase tracking-widest text-primary mb-6">Navigasi</h4>
                    <ul class="space-y-4">
                        <li><a class="font-body-sm text-on-surface-variant hover:text-primary underline underline-offset-4 transition-all"
                                href="#">About</a></li>
                        <li><a class="font-body-sm text-on-surface-variant hover:text-primary underline underline-offset-4 transition-all"
                                href="#packages">Services</a></li>
                        <li><a class="font-body-sm text-on-surface-variant hover:text-primary underline underline-offset-4 transition-all"
                                href="#">Portfolio</a></li>
                        <li><a class="font-body-sm text-on-surface-variant hover:text-primary underline underline-offset-4 transition-all"
                                href="#">Privacy</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-label text-label uppercase tracking-widest text-primary mb-6">Kontak</h4>
                    <address class="not-italic space-y-4">
                        <p class="font-body-sm text-on-surface-variant">Jl. Senopati No. 42<br />Jakarta Selatan, 12190
                        </p>
                        <p class="font-body-sm text-on-surface-variant">WhatsApp: +62 812 3456 7890</p>
                        <p class="font-body-sm text-on-surface-variant">Email: hello@lumina.studio</p>
                    </address>
                </div>
            </div>
        </div>
        <div
            class="w-full max-w-container-max mx-auto px-margin py-gutter border-t border-outline-variant/10 text-center md:text-left">
            <p class="font-body-sm text-on-surface-variant opacity-70">© 2024 Lumina Studio. Curating light and legacy.
            </p>
        </div>
    </footer>
</body>

</html>