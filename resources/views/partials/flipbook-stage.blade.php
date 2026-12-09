{{-- SECTION 02: INTERACTIVE OLD-BOOK FLIPBOOK STAGE & PILL CONTROLS --}}
<section id="book-reader-stage"
         aria-label="Interactive Book Reader"
         class="relative z-20 hidden min-h-screen flex-col justify-between px-3 pt-20 pb-16 sm:px-6 md:px-10">

    {{-- Fixed Floating Reading Toolbar + Real Reading Progress Bar --}}
    <header id="reader-topbar" class="fixed top-0 right-0 left-0 z-50 border-b border-[#C8AA78]/15 bg-[#080808]/88 backdrop-blur-md">
        <div class="h-1 w-full bg-[#111010]">
            <div id="reading-progress-bar"
                 class="h-full w-0 bg-gradient-to-r from-[#541522] via-[#C8AA78] to-[#EFE2CA] transition-[width] duration-300"></div>
        </div>

        <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2.5 sm:px-6">
            <div class="flex items-center gap-2">
                <button id="return-cover-btn"
                        type="button"
                        class="btn-editorial px-4 py-1.5 text-[11px] font-medium tracking-[0.16em] uppercase">
                    <i data-lucide="rotate-ccw" class="h-3.5 w-3.5 text-[#C8AA78]"></i>
                    <span class="hidden sm:inline">Close Book</span>
                </button>

                <button id="toc-toggle-btn"
                        type="button"
                        class="btn-editorial-primary px-4 py-1.5 text-[11px] font-medium tracking-[0.16em] uppercase">
                    <i data-lucide="list" class="h-3.5 w-3.5 text-[#DFC393]"></i>
                    <span>Contents</span>
                </button>
            </div>

            {{-- Live Current Chapter & Page Counter --}}
            <div class="flex items-center gap-2 text-center sm:gap-3">
                <span id="current-chapter-label" class="font-chapter text-xs font-medium text-[#EFE2CA] sm:text-sm">
                    00 — Dedication
                </span>
                <span class="text-[#988D84]">·</span>
                <span id="page-counter-label" class="text-[11px] font-medium tracking-wider text-[#C8AA78] sm:text-xs">
                    Page 1 / {{ count($bookPages) }}
                </span>
            </div>

            {{-- Bookmark & Section Quick Pills --}}
            <div class="flex items-center gap-2">
                <button id="bookmark-btn"
                        type="button"
                        title="Save or jump to bookmark"
                        class="btn-editorial px-3.5 py-1.5 text-[11px] font-medium tracking-[0.15em] uppercase">
                    <i data-lucide="bookmark" class="h-3.5 w-3.5 text-[#C8AA78]"></i>
                    <span id="bookmark-btn-text" class="hidden md:inline">Bookmark</span>
                </button>
                <a href="#timeline-section"
                   class="btn-editorial hidden px-3.5 py-1.5 text-[11px] font-medium tracking-[0.15em] uppercase sm:inline-flex">
                    <i data-lucide="compass" class="h-3.5 w-3.5 text-[#C8AA78]"></i>
                    <span class="hidden lg:inline">Timeline</span>
                </a>
                <a href="#letters-section"
                   class="btn-editorial hidden px-3.5 py-1.5 text-[11px] font-medium tracking-[0.15em] uppercase sm:inline-flex">
                    <i data-lucide="mail" class="h-3.5 w-3.5 text-[#C8AA78]"></i>
                    <span class="hidden lg:inline">Letters</span>
                </a>
            </div>
        </div>
    </header>

    {{-- Main Interactive StPageFlip Container --}}
    <div class="relative mx-auto flex w-full max-w-6xl flex-1 flex-col items-center justify-center py-4">

        {{-- Soft Reading Lamp Halo --}}
        <div aria-hidden="true"
             class="pointer-events-none absolute top-0 left-1/2 h-80 w-[85%] -translate-x-1/2 rounded-full bg-[#C8AA78]/[0.08] blur-[120px]"></div>

        {{-- Old-Book Open Hardcover Binding Tray --}}
        <div class="open-book-binding">

            {{-- Bookmark Silk Ribbon Hanging From Top Spine --}}
            <button id="ribbon-bookmark"
                    type="button"
                    title="Jump to saved bookmark"
                    class="absolute -top-2 left-1/2 z-30 hidden -translate-x-1/2 flex-col items-center transition-transform hover:translate-y-1">
                <span class="block h-10 w-5 bg-gradient-to-b from-[#861e34] to-[#541522] shadow-lg"
                      style="clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 78%, 0 100%);"></span>
            </button>

            {{-- Permanent Outer Mount (Prevents PageFlip.destroy() from removing mount node) --}}
            <div id="flipbook-mount" class="flipbook-wrapper mx-auto"></div>

            {{-- Hidden Pristine Page Templates Read by flipbook.js --}}
            <div id="flipbook-templates" class="hidden" aria-hidden="true">
                @foreach ($bookPages as $idx => $page)
                    <div class="book-page oldbook-paper relative h-full w-full px-5 py-4 sm:px-8 sm:py-6"
                         data-page-index="{{ $idx }}"
                         data-chapter-number="{{ $page['chapterNumber'] }}"
                         data-chapter-title="{{ $page['chapterTitle'] }}"
                         data-is-chapter-start="{{ $page['isChapterStart'] ? '1' : '0' }}"
                         data-kind="{{ $page['kind'] }}">

                        <div class="flex h-full w-full flex-col justify-between">
                            {{-- Running Page Header --}}
                            <div class="flex items-center justify-between border-b border-[#2A201A]/15 pb-2 text-[9px] font-medium tracking-[0.26em] text-[#2A201A]/55 uppercase sm:text-[10px]">
                                <span>{{ $meta['title'] }}</span>
                                <span>
                                    @if ($page['chapterNumber'] === '00')
                                        Prologue
                                    @elseif ($page['chapterNumber'] === 'XII')
                                        Epilogue
                                    @else
                                        Bab {{ $page['chapterNumber'] }}
                                    @endif
                                </span>
                            </div>

                            {{-- Page Body (Zero Vertical Scroll — Every Page Fits Cleanly) --}}
                            <div class="my-auto flex flex-1 flex-col justify-center overflow-hidden py-2 sm:py-3">
                                @if ($page['kind'] === 'dedication')
                                    <div class="flex h-full flex-col items-center justify-center text-center">
                                        <div class="mb-3 w-20 -rotate-2 rounded-[2px] bg-[#f4efe6] p-1 pb-2 shadow-md">
                                            <img src="{{ $page['data']['coverPortrait'] }}"
                                                 alt="Polaroid Memory"
                                                 class="h-20 w-full object-cover sepia-[0.12]">
                                        </div>
                                        <span class="text-[9.5px] font-semibold tracking-[0.34em] text-[#541522] uppercase">
                                            Edisi Pribadi · Untuk
                                        </span>
                                        <h2 class="mt-1.5 font-display text-2xl font-bold tracking-wide text-[#2A201A] sm:text-3xl">
                                            {{ $page['data']['dedicatedTo'] }}
                                        </h2>
                                        <div class="my-3 h-px w-12 bg-[#541522]/30"></div>
                                        <p class="max-w-xs font-body text-[13px] leading-relaxed italic text-[#541522] sm:text-sm">
                                            “{{ $page['data']['epigraphQuestion'] }}”
                                        </p>
                                        <p class="mt-2.5 max-w-xs font-body text-[13px] leading-relaxed italic text-[#2A201A]/80 sm:text-sm">
                                            “{{ $page['data']['epigraphPromise'] }}”
                                        </p>
                                        <p class="mt-4 text-[10px] font-medium tracking-[0.26em] text-[#2A201A]/65 uppercase">
                                            Written by {{ $page['data']['author'] }}
                                        </p>
                                        <p class="mt-1.5 text-[10.5px] text-[#541522]/85">
                                            Klik atau geser ujung halaman untuk membalik →
                                        </p>
                                    </div>

                                @elseif ($page['kind'] === 'secret-end')
                                    <div class="flex h-full flex-col items-center justify-center text-center">
                                        <div class="wax-seal-red flex h-14 w-14 items-center justify-center rounded-full border border-[#C8AA78]/45 font-display text-base font-semibold text-[#EFE2CA]">
                                            M
                                        </div>
                                        <span class="mt-5 text-[10px] font-semibold tracking-[0.34em] text-[#541522] uppercase">
                                            Halaman Terakhir
                                        </span>
                                        <h3 class="mt-2.5 font-chapter text-2xl font-semibold text-[#2A201A] sm:text-3xl">
                                            One Last Envelope
                                        </h3>
                                        <p class="mt-3 max-w-xs font-body text-sm leading-relaxed text-[#2A201A]/85 sm:text-base">
                                            {{ $page['data']['note'] }}
                                        </p>
                                        <button type="button"
                                                data-trigger-surprise="true"
                                                class="btn-editorial-primary mt-6 px-7 py-3 text-[11px] font-semibold tracking-[0.22em] uppercase">
                                            <span>Open Final Surprise</span>
                                            <i data-lucide="sparkles" class="h-3.5 w-3.5 text-[#DFC393]"></i>
                                        </button>
                                    </div>

                                @else
                                    @if ($page['isChapterStart'])
                                        <div class="chapter-header-anim mb-3 text-center sm:mb-4">
                                            <span class="text-[9.5px] font-semibold tracking-[0.28em] text-[#541522] uppercase">
                                                Chapter {{ $page['chapterNumber'] }} · {{ $page['era'] }}
                                            </span>
                                            <h3 class="mt-1 font-chapter text-xl leading-snug font-semibold text-[#2A201A] sm:text-[1.48rem]">
                                                {{ $page['chapterTitle'] }}
                                            </h3>
                                            <div class="mx-auto mt-2 h-px w-12 bg-[#541522]/30"></div>
                                        </div>

                                        @if (!empty($page['data']['epigraph']))
                                            <div class="mb-3 border-l-2 border-[#541522]/45 pl-3 font-body text-[12px] leading-relaxed italic text-[#541522] sm:text-[13px]">
                                                @foreach ($page['data']['epigraph'] as $epi)
                                                    <p class="{{ !$loop->first ? 'mt-1' : '' }}">{{ $epi }}</p>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endif

                                    <div class="chapter-paragraphs-anim space-y-3 font-body text-[13.5px] leading-[1.74] text-[#2A201A] sm:text-[14.5px] sm:leading-[1.8]">
                                        @foreach ($page['data']['paragraphs'] as $para)
                                            @php $style = $para['style'] ?? 'normal'; @endphp
                                            @if ($style === 'dropcap')
                                                <p class="literary-dropcap">{{ $para['text'] }}</p>
                                            @elseif ($style === 'callout-italic')
                                                <p class="rounded-lg border-l-2 border-[#541522]/65 bg-[#C8AA78]/25 px-3.5 py-2.5 text-center font-body text-[14px] font-medium italic text-[#541522] sm:text-[15px]">
                                                    {{ $para['text'] }}
                                                </p>
                                            @elseif ($style === 'bold-promise')
                                                <p class="border-y border-[#541522]/25 py-3 font-body text-[14px] leading-relaxed font-semibold text-[#541522] sm:text-[15px]">
                                                    {{ $para['text'] }}
                                                </p>
                                            @elseif ($style === 'closing-italic')
                                                <p class="pt-2 text-center font-body text-sm italic text-[#2A201A]/80">
                                                    {{ $para['text'] }}
                                                </p>
                                            @elseif ($style === 'signature')
                                                <p class="text-center font-display text-2xl font-semibold tracking-wider italic text-[#541522]">
                                                    {{ $para['text'] }}
                                                </p>
                                            @else
                                                <p>{{ $para['text'] }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            {{-- Page Footer Folio --}}
                            <div class="flex items-center justify-between border-t border-[#2A201A]/12 pt-2 text-[10px] font-medium tracking-[0.2em] text-[#2A201A]/55">
                                <span>{{ $page['chapterTitle'] }}</span>
                                <span>{{ $idx + 1 }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Organic Pill Pagination Controls Below Book --}}
        <div class="mt-7 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3.5">
            <button id="prev-chapter-btn"
                    type="button"
                    class="btn-editorial px-4 py-2.5 text-[11px] font-medium tracking-[0.16em] uppercase">
                <i data-lucide="chevrons-left" class="h-3.5 w-3.5 text-[#C8AA78]"></i>
                <span class="hidden sm:inline">Prev Bab</span>
            </button>

            <button id="prev-page-btn"
                    type="button"
                    class="btn-editorial px-6 py-2.5 text-xs font-medium tracking-[0.16em] uppercase">
                <i data-lucide="arrow-left" class="h-4 w-4 text-[#C8AA78]"></i>
                <span>Previous</span>
            </button>

            <button id="next-page-btn"
                    type="button"
                    class="btn-editorial-primary px-6 py-2.5 text-xs font-medium tracking-[0.16em] uppercase">
                <span>Next</span>
                <i data-lucide="arrow-right" class="h-4 w-4 text-[#DFC393]"></i>
            </button>

            <button id="next-chapter-btn"
                    type="button"
                    class="btn-editorial px-4 py-2.5 text-[11px] font-medium tracking-[0.16em] uppercase">
                <span class="hidden sm:inline">Next Bab</span>
                <i data-lucide="chevrons-right" class="h-3.5 w-3.5 text-[#C8AA78]"></i>
            </button>
        </div>

        <p class="mt-3 text-center text-[11px] text-[#988D84]">
            Klik atau tarik ujung halaman · Geser di HP · Gunakan panah keyboard ← →
        </p>
    </div>

    {{-- Slide-Over Table of Contents Drawer --}}
    <div id="toc-drawer"
         class="fixed inset-0 z-[90] hidden bg-black/75 backdrop-blur-sm"
         role="dialog"
         aria-modal="true"
         aria-label="Table of Contents">
        <div id="toc-panel"
             class="ml-auto flex h-full w-full max-w-md flex-col border-l border-[#C8AA78]/20 bg-[#111010] p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b border-white/10 pb-4">
                <div>
                    <span class="text-[10px] font-medium tracking-[0.3em] text-[#C8AA78] uppercase">
                        Daftar Isi
                    </span>
                    <h3 class="mt-1 font-display text-2xl font-semibold text-[#EFE2CA]">
                        Twelve Chapters
                    </h3>
                </div>
                <button id="toc-close-btn"
                        type="button"
                        aria-label="Close table of contents"
                        class="btn-editorial h-9 w-9 p-0">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <div class="mt-5 flex-1 space-y-2 overflow-y-auto pr-1">
                <button type="button"
                        data-jump-page="0"
                        class="toc-chapter-btn flex w-full items-center justify-between rounded-2xl border border-white/5 bg-[#080808]/60 px-4 py-3 text-left transition-colors hover:border-[#C8AA78]/45 hover:bg-[#351019]/50">
                    <div>
                        <span class="text-[10px] tracking-[0.24em] text-[#C8AA78] uppercase">Prologue</span>
                        <p class="font-chapter text-base text-[#EFE2CA]">Dedication &amp; Epigraph</p>
                    </div>
                    <span class="text-xs text-[#988D84]">p. 1</span>
                </button>

                @foreach ($chapters as $ch)
                    @php $startPg = $chapterStartPages[$ch['number']] ?? 1; @endphp
                    <button type="button"
                            data-jump-page="{{ $startPg }}"
                            data-toc-chapter="{{ $ch['number'] }}"
                            class="toc-chapter-btn flex w-full items-center justify-between rounded-2xl border border-white/5 bg-[#080808]/60 px-4 py-3 text-left transition-colors hover:border-[#C8AA78]/45 hover:bg-[#351019]/50">
                        <div>
                            <span class="text-[10px] tracking-[0.24em] text-[#C8AA78] uppercase">
                                Bab {{ $ch['number'] }} · {{ $ch['era'] }}
                            </span>
                            <p class="font-chapter text-base text-[#EFE2CA]">{{ $ch['title'] }}</p>
                        </div>
                        <span class="text-xs text-[#988D84]">p. {{ $startPg + 1 }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>
