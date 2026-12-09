{{-- SECTION 01: TERE LIYE-STYLE OLD-BOOK 3D NOVEL COVER WITH POLAROID MEMORY --}}
<section id="cover-stage"
         aria-label="3D Book Cover"
         class="relative z-20 flex min-h-screen flex-col items-center justify-center overflow-hidden px-4 py-10 sm:px-8">

    {{-- Warm Nostalgic Desk Halo Behind the Novel --}}
    <div aria-hidden="true"
         class="pointer-events-none absolute top-1/2 left-1/2 h-[560px] w-[560px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[radial-gradient(circle,rgba(200,170,120,0.13)_0%,rgba(84,21,34,0.22)_46%,transparent_74%)] blur-2xl"></div>

    {{-- Subtle Top Caption --}}
    <div id="cover-intro-caption" class="relative z-10 mb-6 text-center">
        <p class="text-[11px] font-medium tracking-[0.38em] text-[#C8AA78] uppercase">
            {{ $meta['subtitle'] }}
        </p>
    </div>

    {{-- 3D Novel Assembly --}}
    <div class="book-stage relative z-10 flex items-center justify-center">
        <div id="book-camera-wrap" class="relative flex items-center justify-center" style="transform-style: preserve-3d;">
            <div id="book-3d-assembly" class="book-3d-assembly">

            {{-- Back Hardcover --}}
            <div class="book-back-board"></div>

            {{-- Crimson Silk Ribbon Peeking Below --}}
            <div class="closed-ribbon-tail" aria-hidden="true"></div>

            {{-- Aged Layered Old-Book Paper Edges --}}
            <div class="book-edge-right" aria-hidden="true"></div>
            <div class="book-edge-bottom" aria-hidden="true"></div>

            {{-- Inner First Aged Page Visible as Cover Hinges Open --}}
            <div class="book-page-block oldbook-paper flex flex-col items-center justify-center px-8 py-10 text-center">
                <span class="text-[10px] font-semibold tracking-[0.32em] text-[#541522] uppercase">
                    Prologue · Untuk Airin Yunifal
                </span>
                <div class="my-4 h-px w-12 bg-[#541522]/30"></div>
                <p class="font-body text-sm leading-relaxed italic text-[#541522] sm:text-base">
                    “{{ $meta['epigraphQuestion'] }}”
                </p>
                <p class="mt-4 font-body text-xs leading-relaxed text-[#2A201A]/85 sm:text-sm">
                    Sudah dua belas tahun lamanya aku menyimpan perasaan ini untukmu…
                </p>

                <div id="book-inner-shadow" class="book-inner-shadow"></div>
            </div>

            {{-- Weathered Cloth Left Spine (Minimalist Tere Liye Spine) --}}
            <div class="book-spine-left flex flex-col items-center justify-between py-9" aria-hidden="true">
                <span class="text-[9px] font-semibold tracking-[0.26em] text-[#C8AA78]/75 uppercase">XII</span>
                <span class="font-display text-[11px] tracking-[0.28em] text-[#EFE2CA]/80 uppercase" style="writing-mode: vertical-rl; transform: rotate(180deg);">
                    Twelve Years, One Name
                </span>
                <span class="font-display text-[10px] italic text-[#C8AA78]/75">Mal</span>
            </div>

            {{-- Front Hardcover Leaf (Pivots 165° Around Spine) --}}
            <div id="book-front-cover" class="book-front-cover">
                {{-- Tere Liye-Inspired Matte Cloth Old-Book Cover --}}
                <div class="book-cover-face oldbook-cloth flex flex-col justify-between px-7 py-7 sm:px-9 sm:py-9">
                    {{-- Spine Hinge Crease --}}
                    <div class="cover-hinge-groove" aria-hidden="true"></div>

                    {{-- Soft Atmospheric Fog / Warm Light Streak Across Cloth --}}
                    <div aria-hidden="true"
                         class="pointer-events-none absolute -top-20 -right-20 h-72 w-72 rounded-full bg-[#C8AA78]/[0.08] blur-3xl"></div>

                    {{-- Top Poetic Novel Title Block (Clean, Open, No Yasin Borders) --}}
                    <div class="relative ml-2 text-left">
                        <span class="text-[9px] font-medium tracking-[0.28em] text-[#C8AA78]/90 uppercase">
                            The Pages of an Unspoken Heart
                        </span>
                        <h1 class="mt-2.5 font-display text-[2rem] leading-[1.03] font-semibold tracking-tight text-[#F3E8D4] sm:text-[2.55rem]">
                            Twelve Years,<br>
                            <span class="italic font-normal text-[#DFC393]">One Name.</span>
                        </h1>
                        <p class="mt-2 font-body text-[11px] leading-relaxed italic text-[#EFE2CA]/70 sm:text-xs">
                            Tentang satu nama yang selalu tinggal dalam diam.
                        </p>
                    </div>

                    {{-- Centerpiece: Mounted Childhood Polaroid Memory With Masking Tape --}}
                    <div class="relative my-auto ml-2 flex justify-center py-2">
                        <div class="relative w-44 -rotate-2 transition-transform duration-500 hover:rotate-0 sm:w-52">
                            {{-- Top Translucent Washi Tape Strips --}}
                            <span aria-hidden="true" class="polaroid-tape pointer-events-none absolute -top-2.5 left-4 z-20 h-4 w-12 -rotate-12"></span>
                            <span aria-hidden="true" class="polaroid-tape pointer-events-none absolute -top-2.5 right-4 z-20 h-4 w-12 rotate-12"></span>

                            {{-- Polaroid Frame --}}
                            <div class="rounded-[3px] bg-[#f4efe6] p-1.5 pb-3 shadow-[0_18px_38px_rgba(0,0,0,0.72)]">
                                <div class="overflow-hidden bg-[#1a1513]">
                                    <img src="{{ $meta['coverPortrait'] }}"
                                         alt="Twelve Years, One Name — Polaroid Memory"
                                         class="h-44 w-full object-cover object-center contrast-[1.03] sepia-[0.12] sm:h-52">
                                </div>
                                <p class="mt-1.5 text-center font-display text-xs tracking-wide italic text-[#3a2b24]">
                                    A story kept in silence.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Minimalist Bottom Author Signature --}}
                    <div class="relative ml-2 flex items-end justify-between border-t border-[#EFE2CA]/12 pt-3">
                        <div>
                            <p class="text-[9px] tracking-[0.28em] text-[#C8AA78]/80 uppercase">Written by</p>
                            <p class="font-display text-lg font-medium tracking-wide text-[#F3E8D4] italic sm:text-xl">
                                M
                            </p>
                        </div>
                        <span class="text-[9.5px] tracking-[0.26em] text-[#EFE2CA]/65 uppercase">
                            December 2026
                        </span>
                    </div>
                </div>

                {{-- Aged Endpaper Inside Front Cover (Visible Once Swung Open) --}}
                <div class="book-cover-inner flex flex-col items-center justify-center p-8 text-center text-[#2A201A]">
                    <span class="text-[9px] font-semibold tracking-[0.35em] text-[#541522]/75 uppercase">Ex Libris</span>
                    <p class="mt-2 font-display text-3xl font-semibold text-[#541522] italic">
                        Mal
                    </p>
                    <div class="my-3 h-px w-10 bg-[#541522]/25"></div>
                    <p class="font-body text-xs italic text-[#2A201A]/75">
                        Untuk {{ $meta['dedicatedTo'] }}
                    </p>
                </div>
            </div>
        </div>
        </div>
    </div>

    {{-- Soft Organic Pill CTA Button Below Book --}}
    <div id="cover-cta-wrap" class="relative z-20 mt-9 flex flex-col items-center gap-3 sm:mt-11">
        <button id="open-book-btn"
                type="button"
                class="btn-editorial-primary px-9 py-4 text-xs font-semibold tracking-[0.26em] uppercase">
            <i data-lucide="book-open" class="h-4 w-4 text-[#DFC393]"></i>
            <span>Open The Book</span>
        </button>
        <p class="text-xs text-[#988D84]">
            Klik untuk membuka sampul dan membaca kisah ini
        </p>
    </div>
</section>
