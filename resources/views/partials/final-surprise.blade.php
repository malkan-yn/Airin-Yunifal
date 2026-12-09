{{-- SECTION 10: THE FINAL SURPRISE (Triggered Only When Reader Completes the Story) --}}
<div id="final-surprise-overlay"
     class="fixed inset-0 z-[110] hidden flex-col items-center justify-center overflow-y-auto bg-[#050405]/98 px-5 py-12 text-center backdrop-blur-md"
     role="dialog"
     aria-modal="true"
     aria-label="The Final Surprise">

    {{-- Soft Atmospheric Burgundy Glow --}}
    <div aria-hidden="true"
         class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_45%,rgba(84,21,34,0.28)_0%,rgba(53,16,25,0.14)_40%,transparent_72%)]"></div>

    {{-- Close / Return Control --}}
    <button id="close-surprise-btn"
            type="button"
            class="fixed top-5 right-5 z-20 inline-flex items-center gap-2 rounded-full border border-[#B99A65]/35 bg-[#111010]/85 px-4 py-2 text-[11px] font-medium tracking-[0.2em] text-[#F0E7D8] uppercase transition-colors hover:border-[#B99A65] hover:bg-[#351019]">
        <i data-lucide="x" class="h-3.5 w-3.5 text-[#B99A65]"></i>
        <span>Return</span>
    </button>

    <div class="relative z-10 mx-auto flex w-full max-w-2xl flex-col items-center">

        {{-- Phase 1: Sealed Burgundy Envelope Appears & Opens --}}
        <div id="surprise-envelope-stage" class="relative mb-6 flex flex-col items-center">
            <div id="surprise-envelope"
                 class="leather-surface relative h-36 w-60 overflow-hidden rounded-lg border border-[#B99A65]/50 shadow-[0_24px_65px_rgba(0,0,0,0.9)]">
                <div id="surprise-envelope-flap"
                     class="absolute inset-x-0 top-0 z-10 h-20 origin-top bg-gradient-to-b from-[#6a1c2d] to-[#4a111d]"
                     style="clip-path: polygon(0 0, 100% 0, 50% 100%);"></div>
                <div id="surprise-wax-seal"
                     class="wax-seal-red absolute top-1/2 left-1/2 z-20 flex h-11 w-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border border-[#B99A65]/50 font-display text-sm font-bold text-[#F0E7D8]">
                    M
                </div>
            </div>
        </div>

        {{-- Phase 2: Unfolded Final Letter & Line-by-Line Climax --}}
        <div id="surprise-letter-card"
             class="w-full rounded-lg border border-[#B99A65]/25 bg-[#111010]/85 px-6 py-10 shadow-[0_30px_90px_rgba(0,0,0,0.95)] opacity-0 sm:px-12 sm:py-14">

            <span class="surprise-line block text-[11px] font-medium tracking-[0.38em] text-[#B99A65] uppercase opacity-0">
                A Final Note · For Airin Yunifal
            </span>

            <h2 class="surprise-line mt-6 font-display text-3xl leading-snug font-semibold italic text-[#F0E7D8] opacity-0 sm:text-5xl">
                “{{ $meta['finalSurprise']['line1'] }}”
            </h2>

            <p class="surprise-line mx-auto mt-7 max-w-lg font-body text-base leading-relaxed text-[#F0E7D8]/85 opacity-0 sm:text-lg sm:leading-8">
                {{ $meta['finalSurprise']['line2'] }}
            </p>

            <div class="surprise-line mx-auto my-8 h-px w-24 bg-gradient-to-r from-transparent via-[#B99A65]/60 to-transparent opacity-0"></div>

            <p class="surprise-line font-chapter text-xl italic text-[#B99A65] opacity-0 sm:text-2xl">
                “{{ $meta['finalSurprise']['closing'] }}”
            </p>

            <p class="surprise-line mt-6 font-display text-2xl font-semibold tracking-widest italic text-[#F0E7D8] opacity-0">
                {{ $meta['finalSurprise']['signature'] }}
            </p>

            <div class="surprise-line mt-10 flex flex-wrap items-center justify-center gap-4 opacity-0">
                <button id="surprise-return-book-btn"
                        type="button"
                        class="btn-editorial px-7 py-3 text-[11px] font-medium tracking-[0.2em] uppercase">
                    Back to Pages
                </button>
                <button id="surprise-return-cover-btn"
                        type="button"
                        class="btn-editorial-primary px-7 py-3 text-[11px] font-medium tracking-[0.2em] uppercase">
                    Close the Book
                </button>
            </div>
        </div>
    </div>
</div>
