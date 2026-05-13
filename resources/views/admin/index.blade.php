@extends('layouts.admin')

@section('title', 'Admin Dashboard - Celestia Studio')

@section('content')
    <div class="min-h-screen bg-background py-margin">
        <div class="max-w-container-max mx-auto px-margin">

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-4">
                <div>
                    <span
                        class="font-label text-label text-secondary uppercase tracking-[0.2em] mb-2 block">Management</span>
                    <h1 class="font-display text-h2 text-on-surface">Daftar Reservasi</h1>
                </div>
                <div class="glass-card border border-outline-variant/30 px-6 py-3 flex items-center gap-4">
                    <span class="material-symbols-outlined text-secondary">calendar_today</span>
                    <span class="font-body-sm text-on-surface-variant">{{ now()->format('d F Y') }}</span>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-12">
                <div class="bg-surface-container-low p-8 border border-outline-variant/20">
                    <p class="font-label text-label text-on-surface-variant uppercase mb-2">Total Booking</p>
                    <p class="font-h3 text-h3 text-on-surface">{{ $bookings->total() }}</p>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="bg-surface-container-lowest border border-outline-variant/30 p-6 mb-6">
                <form action="{{ route('admin.bookings.index') }}" method="GET"
                    class="flex flex-col md:flex-row gap-6 items-end">

                    <div class="flex-1 w-full">
                        <label for="search"
                            class="font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-2 block">Cari
                            Nama / Kode</label>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                placeholder="Contoh: LMN-..."
                                class="w-full bg-background border border-outline-variant/50 h-12 pl-10 pr-4 font-body-sm focus:outline-none focus:border-secondary transition-colors">
                        </div>
                    </div>

                    <div class="w-full md:w-64">
                        <label for="package"
                            class="font-label text-[10px] uppercase tracking-widest text-on-surface-variant mb-2 block">Filter
                            Paket</label>
                        <select name="package" id="package"
                            class="w-full bg-background border border-outline-variant/50 h-12 px-4 font-body-sm focus:outline-none focus:border-secondary appearance-none cursor-pointer transition-colors">
                            <option value="">Semua Paket</option>
                            <option value="Self Photo" {{ request('package') == 'Self Photo' ? 'selected' : '' }}>Self Photo</option>
                            <option value="Couple Session" {{ request('package') == 'Couple Session' ? 'selected' : '' }}>Couple Session</option>
                            <option value="Graduation" {{ request('package') == 'Graduation' ? 'selected' : '' }}>Graduation</option>
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="bg-secondary text-on-secondary px-8 h-12 font-label text-[11px] uppercase tracking-[0.2em] hover:bg-secondary/90 transition-all cursor-pointer">
                            Filter
                        </button>
                        @if(request()->has('search') || request()->has('package'))
                            <a href="{{ route('admin.bookings.index') }}"
                                class="flex items-center justify-center bg-surface-container-high text-on-surface px-4 h-12 hover:bg-outline-variant/20 transition-all border border-outline-variant/30"
                                title="Reset Filter">
                                <span class="material-symbols-outlined text-[20px]">refresh</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Booking Table -->
            <div class="bg-surface border border-outline-variant/30 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container text-on-surface-variant font-label text-[11px] uppercase tracking-widest">
                                <th class="px-8 py-4 border-b border-outline-variant/20">Customer</th>
                                <th class="px-8 py-4 border-b border-outline-variant/20">Kode Booking</th>
                                <th class="px-8 py-4 border-b border-outline-variant/20">Paket</th>
                                <th class="px-8 py-4 border-b border-outline-variant/20">Jadwal</th>
                                <th class="px-8 py-4 border-b border-outline-variant/20">WhatsApp</th>
                                <th class="px-8 py-4 border-b border-outline-variant/20 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="font-body-sm text-on-surface">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-8 py-6 border-b border-outline-variant/10">
                                        <span class="font-medium block text-body-md">{{ $booking->customer_name }}</span>
                                        <span class="text-[11px] text-on-surface-variant opacity-60">ID: #{{ $booking->id }}</span>
                                    </td>
                                    <td class="px-8 py-6 border-b border-outline-variant/10">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[16px] text-secondary/60">confirmation_number</span>
                                            <span class="font-mono text-[13px] font-bold tracking-wider text-on-surface bg-surface-container-high px-2 py-0.5 border border-outline-variant/30 shadow-sm">
                                                {{ $booking->booking_code }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 border-b border-outline-variant/10">
                                        <span class="px-3 py-1 bg-secondary-container text-on-secondary-container text-[11px] font-label uppercase">
                                            {{ $booking->package }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 border-b border-outline-variant/10">
                                        <div class="flex flex-col">
                                            <span class="font-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</span>
                                            <span class="text-on-surface-variant">{{ date('H:i', strtotime($booking->booking_time)) }} WIB</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 border-b border-outline-variant/10">
                                        <a href="https://wa.me/{{ $booking->phone_number }}" target="_blank"
                                            class="flex items-center gap-2 hover:text-secondary transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">chat</span>
                                            {{ $booking->phone_number }}
                                        </a>
                                    </td>
                                    <td class="px-8 py-6 border-b border-outline-variant/10 text-right">
                                        <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center gap-2 text-error hover:bg-error-container px-4 py-2 transition-all font-label text-[11px] uppercase tracking-widest cursor-pointer">
                                                <span class="material-symbols-outlined text-[18px]">cancel</span>
                                                Cancel
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($bookings->isEmpty())
                    <div class="py-20 text-center">
                        <span class="material-symbols-outlined text-display text-outline-variant mb-4">event_busy</span>
                        <p class="font-body-lg text-on-surface-variant">Belum ada data reservasi.</p>
                    </div>
                @endif

                <!-- Pagination -->
                @if($bookings->hasPages())
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 px-8 py-5 border-t border-outline-variant/20 bg-surface-container-lowest">

                        {{-- Info: "Menampilkan X–Y dari Z" --}}
                        <p class="font-label text-[11px] text-on-surface-variant uppercase tracking-widest">
                            Menampilkan
                            <span class="text-on-surface font-semibold">{{ $bookings->firstItem() }}</span>
                            –
                            <span class="text-on-surface font-semibold">{{ $bookings->lastItem() }}</span>
                            dari
                            <span class="text-on-surface font-semibold">{{ $bookings->total() }}</span>
                            reservasi
                        </p>

                        {{-- Tombol navigasi halaman --}}
                        <div class="flex items-center gap-1">

                            {{-- Prev --}}
                            @if($bookings->onFirstPage())
                                <span class="flex items-center justify-center w-9 h-9 border border-outline-variant/20 text-on-surface-variant/30 cursor-not-allowed">
                                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                                </span>
                            @else
                                <a href="{{ $bookings->previousPageUrl() }}"
                                    class="flex items-center justify-center w-9 h-9 border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container hover:text-secondary hover:border-secondary transition-all">
                                    <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                                </a>
                            @endif

                            {{-- Nomor halaman --}}
                            @foreach($bookings->getUrlRange(1, $bookings->lastPage()) as $page => $url)
                                @if($page == $bookings->currentPage())
                                    <span class="flex items-center justify-center w-9 h-9 bg-secondary text-on-secondary font-label text-[11px] font-semibold">
                                        {{ $page }}
                                    </span>
                                @elseif(
                                    $page == 1 ||
                                    $page == $bookings->lastPage() ||
                                    abs($page - $bookings->currentPage()) <= 1
                                )
                                    <a href="{{ $url }}"
                                        class="flex items-center justify-center w-9 h-9 border border-outline-variant/30 text-on-surface-variant font-label text-[11px] hover:bg-surface-container hover:text-secondary hover:border-secondary transition-all">
                                        {{ $page }}
                                    </a>
                                @elseif(abs($page - $bookings->currentPage()) == 2)
                                    <span class="flex items-center justify-center w-9 h-9 text-on-surface-variant/40 font-label text-[11px]">…</span>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if($bookings->hasMorePages())
                                <a href="{{ $bookings->nextPageUrl() }}"
                                    class="flex items-center justify-center w-9 h-9 border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container hover:text-secondary hover:border-secondary transition-all">
                                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                                </a>
                            @else
                                <span class="flex items-center justify-center w-9 h-9 border border-outline-variant/20 text-on-surface-variant/30 cursor-not-allowed">
                                    <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                                </span>
                            @endif

                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection