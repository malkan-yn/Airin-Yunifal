{{-- SECTION 07: HIDDEN LETTERS — FOUR SEALED BURGUNDY ENVELOPES --}}
<section id="letters-section"
         aria-label="Hidden Letters"
         class="relative z-20 mx-auto max-w-6xl scroll-mt-16 border-t border-[#B99A65]/15 px-5 py-24 sm:px-8 sm:py-32">

    <div class="mb-14 text-center sm:mb-20">
        <span class="text-[11px] font-medium tracking-[0.38em] text-[#B99A65] uppercase">
            Sealed Correspondence
        </span>
        <h2 class="mt-3 font-display text-4xl font-semibold tracking-wide text-[#F0E7D8] sm:text-5xl">
            HIDDEN LETTERS
        </h2>
        <p class="mx-auto mt-4 max-w-xl font-body text-sm leading-relaxed text-[#938982] sm:text-base">
            Empat amplop tertutup dengan segel lilin merah. Klik salah satu untuk memecahkan segel, membuka lipatannya, dan membaca pesannya.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
        @foreach ($envelopes as $idx => $env)
            <div class="envelope-card relative flex flex-col justify-between rounded-xl border border-[#B99A65]/25 bg-[#111010] p-6 shadow-[0_22px_55px_rgba(0,0,0,0.75)] sm:p-8"
                 data-envelope-id="{{ $env['id'] }}"
                 data-envelope-index="{{ $idx }}">

                {{-- Interactive Burgundy Envelope Visual --}}
                <button type="button"
                        class="envelope-trigger group relative mx-auto w-full max-w-md cursor-pointer text-left focus-visible:ring-2 focus-visible:ring-[#B99A65] focus-visible:outline-none"
                        data-envelope-index="{{ $idx }}"
                        style="perspective: 1200px;">

                    <div class="envelope-body leather-surface relative h-56 w-full overflow-hidden rounded-lg border border-[#B99A65]/40 shadow-[0_18px_40px_rgba(0,0,0,0.75)] transition-transform duration-300 group-hover:-translate-y-1.5">

                        {{-- Cream Letter Peeking Inside Pocket --}}
                        <div class="envelope-inner-sheet vintage-cream-paper absolute right-4 bottom-2 left-4 h-40 rounded-t border border-[#D5C7B3] p-4 transition-transform duration-500">
                            <span class="text-[9px] font-semibold tracking-[0.25em] text-[#541522] uppercase">
                                Unsent Letter {{ $env['roman'] }}
                            </span>
                            <p class="mt-1 font-chapter text-base font-medium text-[#29231F] italic">
                                {{ $env['salutation'] }}
                            </p>
                        </div>

                        {{-- Lower Pocket Fold --}}
                        <div aria-hidden="true"
                             class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-[#351019] via-[#541522] to-[#5e1726]"
                             style="clip-path: polygon(0 28%, 50% 0%, 100% 28%, 100% 100%, 0% 100%);"></div>

                        {{-- Top Triangular Flap (Animates RotateX on Click) --}}
                        <div class="envelope-flap absolute inset-x-0 top-0 z-10 h-32 origin-top bg-gradient-to-b from-[#661b2b] to-[#4b121e] shadow-md"
                             style="clip-path: polygon(0 0, 100% 0, 50% 100%); transform-style: preserve-3d;"></div>

                        {{-- Red Wax Seal --}}
                        <div class="envelope-seal wax-seal-red absolute top-[54%] left-1/2 z-20 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-[#B99A65]/45 transition-transform duration-300 group-hover:scale-105">
                            <span class="font-display text-base font-bold text-[#F0E7D8]">
                                {{ $env['roman'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Envelope Caption --}}
                    <div class="mt-6 text-center">
                        <h3 class="font-chapter text-2xl font-medium text-[#F0E7D8] transition-colors group-hover:text-[#B99A65]">
                            {{ $env['title'] }}
                        </h3>
                        <p class="mt-1.5 text-sm text-[#938982]">
                            {{ $env['subtitle'] }}
                        </p>
                        <span class="mt-4 inline-flex items-center gap-2 text-[11px] font-medium tracking-[0.24em] text-[#B99A65] uppercase">
                            <span>Break Seal &amp; Open</span>
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </span>
                    </div>
                </button>
            </div>
        @endforeach
    </div>

    {{-- Unfolded Vintage Cream Letter Modal --}}
    <div id="letter-reader-modal"
         class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/85 px-4 py-8 backdrop-blur-sm"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-letter-title">
        <div id="letter-unfold-card"
             class="vintage-cream-paper relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-md border border-[#B99A65]/50 px-6 py-9 sm:px-11 sm:py-12">

            <button id="close-letter-modal-btn"
                    type="button"
                    aria-label="Close letter"
                    class="absolute top-4 right-4 inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#29231F]/20 text-[#29231F] transition-colors hover:bg-[#541522] hover:text-[#F0E7D8]">
                <i data-lucide="x" class="h-4 w-4"></i>
            </button>

            <div class="flex items-center gap-3">
                <div id="modal-letter-seal" class="wax-seal-red flex h-10 w-10 items-center justify-center rounded-full font-display text-sm font-bold text-[#F0E7D8]">
                    I
                </div>
                <span class="text-[10px] font-semibold tracking-[0.28em] text-[#541522] uppercase">
                    Hidden Letter
                </span>
            </div>

            <h3 id="modal-letter-title" class="mt-5 font-chapter text-2xl font-semibold text-[#29231F] sm:text-3xl">
                Letter Title
            </h3>
            <div class="my-4 h-px w-full bg-[#541522]/20"></div>

            <p id="modal-letter-salutation" class="font-display text-xl font-semibold italic text-[#541522]">
                Untuk Rin,
            </p>

            <div id="modal-letter-body" class="mt-4 space-y-4 font-body text-base leading-[1.85] text-[#29231F]"></div>

            <p id="modal-letter-signoff" class="mt-7 text-right font-display text-2xl font-semibold italic text-[#541522]">
                — Mal
            </p>

            <div class="mt-8 flex justify-center border-t border-[#541522]/15 pt-6">
                <button id="close-letter-footer-btn"
                        type="button"
                        class="rounded-full border border-[#541522]/45 bg-[#541522]/8 px-7 py-2.5 text-[11px] font-semibold tracking-[0.22em] text-[#541522] uppercase transition-all hover:bg-[#541522] hover:text-[#F0E7D8]">
                    Fold &amp; Close
                </button>
            </div>
        </div>
    </div>
</section>
