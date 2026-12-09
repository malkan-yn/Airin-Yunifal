{{-- SECTION 06: INTERACTIVE TIMELINE — A JOURNEY THROUGH TIME --}}
<section id="timeline-section"
         aria-label="A Journey Through Time"
         class="relative z-20 mx-auto max-w-6xl scroll-mt-16 border-t border-[#B99A65]/15 px-5 py-24 sm:px-8 sm:py-32">

    <div class="mb-14 text-center sm:mb-20">
        <span class="text-[11px] font-medium tracking-[0.38em] text-[#B99A65] uppercase">
            Historical Journal · Twelve Years
        </span>
        <h2 class="mt-3 font-display text-4xl font-semibold tracking-wide text-[#F0E7D8] sm:text-5xl">
            A JOURNEY THROUGH TIME
        </h2>
        <p class="mx-auto mt-4 max-w-xl font-body text-sm leading-relaxed text-[#938982] sm:text-base">
            Pilih satu titik waktu di bawah ini untuk membuka catatan memorinya—lalu lompat langsung ke halaman babnya di dalam buku.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
        {{-- Left Column: Historical Journal Milestones List --}}
        <div class="relative lg:col-span-7">
            <div aria-hidden="true" class="absolute top-3 bottom-3 left-4 w-px bg-gradient-to-b from-transparent via-[#541522] to-transparent sm:left-5"></div>

            <div class="space-y-3">
                @foreach ($timeline as $idx => $item)
                    <button type="button"
                            data-timeline-index="{{ $idx }}"
                            data-chapter-number="{{ $item['chapterNumber'] }}"
                            class="timeline-milestone-btn group relative flex w-full items-start gap-4 rounded-lg border px-4 py-4 text-left transition-all duration-300 sm:gap-5 sm:px-5 {{ $idx === 0 ? 'border-[#B99A65]/55 bg-[#111010] shadow-[0_12px_36px_rgba(84,21,34,0.28)]' : 'border-white/[0.06] bg-[#111010]/50 hover:border-[#541522] hover:bg-[#111010]' }}">
                        <span class="timeline-dot relative z-10 mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full border text-[11px] font-semibold transition-colors {{ $idx === 0 ? 'border-[#B99A65] bg-[#541522] text-[#F0E7D8]' : 'border-[#B99A65]/35 bg-[#080808] text-[#938982] group-hover:border-[#B99A65]' }}">
                            {{ $item['number'] }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[10px] font-medium tracking-[0.26em] text-[#B99A65] uppercase">
                                    {{ $item['year'] }}
                                </span>
                                <span class="text-[10px] tracking-[0.2em] text-[#938982] uppercase">
                                    Ch. {{ $item['chapterNumber'] }}
                                </span>
                            </div>
                            <h3 class="mt-1 font-chapter text-lg font-medium text-[#F0E7D8] sm:text-xl">
                                {{ $item['title'] }}
                            </h3>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Right Column: Selected Milestone Detail Card --}}
        <div class="lg:col-span-5">
            <div class="sticky top-24 rounded-xl border border-[#B99A65]/30 bg-[#111010] p-7 shadow-[0_24px_60px_rgba(0,0,0,0.75)] sm:p-9">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <span id="tl-detail-year" class="text-[11px] font-medium tracking-[0.3em] text-[#B99A65] uppercase">
                        {{ $timeline[0]['year'] }}
                    </span>
                    <span id="tl-detail-chapter-badge" class="rounded border border-[#B99A65]/35 bg-[#351019]/70 px-2.5 py-1 text-[10px] font-medium tracking-[0.2em] text-[#F0E7D8] uppercase">
                        Chapter {{ $timeline[0]['chapterNumber'] }}
                    </span>
                </div>

                <h3 id="tl-detail-title" class="mt-6 font-chapter text-2xl leading-snug font-semibold text-[#F0E7D8] sm:text-3xl">
                    {{ $timeline[0]['title'] }}
                </h3>

                <p id="tl-detail-desc" class="mt-4 font-body text-base leading-relaxed text-[#F0E7D8]/80">
                    {{ $timeline[0]['description'] }}
                </p>

                <div class="mt-6 rounded border border-white/5 bg-[#080808]/75 px-4 py-3">
                    <span class="text-[10px] tracking-[0.24em] text-[#938982] uppercase">Corresponding Chapter</span>
                    <p id="tl-detail-chapter-title" class="mt-1 font-chapter text-base text-[#B99A65]">
                        {{ $timeline[0]['chapterNumber'] }} — {{ $timeline[0]['chapterTitle'] }}
                    </p>
                </div>

                <button id="tl-open-chapter-btn"
                        type="button"
                        data-target-chapter="{{ $timeline[0]['chapterNumber'] }}"
                        class="btn-editorial-primary mt-7 w-full px-6 py-3.5 text-xs font-semibold tracking-[0.22em] uppercase">
                    <i data-lucide="book-open" class="h-4 w-4 text-[#DFC393]"></i>
                    <span>Open This Chapter in Book</span>
                </button>
            </div>
        </div>
    </div>
</section>
