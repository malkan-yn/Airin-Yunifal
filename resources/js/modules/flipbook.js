import { PageFlip } from 'page-flip';
import gsap from 'gsap';

const BOOKMARK_KEY = 'twelve_years_one_name_bookmark';

export function initFlipbook({ payload, onReachEnd, onReturnCover, sfx }) {
    const experienceEl = document.getElementById('story-experience');
    const readerStage = document.getElementById('book-reader-stage');
    const mountParent = document.getElementById('flipbook-mount');
    const templatesContainer = document.getElementById('flipbook-templates');

    const progressBar = document.getElementById('reading-progress-bar');
    const chapterLabel = document.getElementById('current-chapter-label');
    const counterLabel = document.getElementById('page-counter-label');

    const prevPageBtn = document.getElementById('prev-page-btn');
    const nextPageBtn = document.getElementById('next-page-btn');
    const prevChapterBtn = document.getElementById('prev-chapter-btn');
    const nextChapterBtn = document.getElementById('next-chapter-btn');
    const returnCoverBtn = document.getElementById('return-cover-btn');

    const tocToggleBtn = document.getElementById('toc-toggle-btn');
    const tocDrawer = document.getElementById('toc-drawer');
    const tocCloseBtn = document.getElementById('toc-close-btn');

    const bookmarkBtn = document.getElementById('bookmark-btn');
    const bookmarkBtnText = document.getElementById('bookmark-btn-text');
    const ribbonBookmark = document.getElementById('ribbon-bookmark');

    if (!mountParent || !templatesContainer || !experienceEl || !readerStage) {
        return { openReader: () => {}, turnToChapter: () => {}, hideReader: () => {} };
    }

    const totalPages = payload.totalPages;
    const chapterStarts = Object.entries(payload.chapterStartPages || {}).map(([num, pg]) => ({
        number: num,
        page: Number(pg),
    })).sort((a, b) => a.page - b.page);

    const pageTemplateNodes = Array.from(templatesContainer.querySelectorAll('.book-page')).map((node) =>
        node.cloneNode(true)
    );

    let pageFlip = null;
    let activeInstanceEl = null;
    let currentPage = 0;
    let lastModePortrait = null;
    let surpriseTriggeredOnce = false;
    let resizeTimer = null;

    const getDimensions = () => {
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const isPortrait = vw < 720;

        if (isPortrait) {
            const w = Math.max(290, Math.min(vw - 44, 415));
            const h = Math.max(510, Math.min(Math.round(w * 1.5), vh - 165, 645));
            return { isPortrait: true, width: w, height: h };
        }

        const maxSpreadW = Math.min(vw - 96, 980);
        const w = Math.max(330, Math.min(Math.floor(maxSpreadW / 2), 465));
        const h = Math.max(530, Math.min(Math.round(w * 1.46), vh - 165, 675));
        return { isPortrait: false, width: w, height: h };
    };

    const getSpreadIndex = (pageIdx) => {
        if (!pageFlip) return pageIdx;
        try {
            const collection = pageFlip.getPageCollection?.();
            const spread = collection?.getSpreadIndexByPage?.(pageIdx);
            return typeof spread === 'number' ? spread : pageIdx;
        } catch {
            return pageIdx;
        }
    };

    const getCurrentSpread = () => {
        if (!pageFlip) return 0;
        try {
            return pageFlip.getPageCollection?.().getCurrentSpreadIndex?.() ?? 0;
        } catch {
            return 0;
        }
    };

    const getSpreadCount = () => {
        if (!pageFlip) return totalPages;
        try {
            return pageFlip.getPageCollection?.().getSpread?.().length ?? totalPages;
        } catch {
            return totalPages;
        }
    };

    const animateChapterPageEntrance = (pageIndex) => {
        if (!activeInstanceEl) return;
        const activeEl = activeInstanceEl.querySelector(`.book-page[data-page-index="${pageIndex}"]`);
        if (!activeEl) return;

        const isChapterStart = activeEl.getAttribute('data-is-chapter-start') === '1';
        if (!isChapterStart) return;

        const header = activeEl.querySelector('.chapter-header-anim');
        const paragraphs = activeEl.querySelectorAll('.chapter-paragraphs-anim > p');

        if (header) {
            gsap.fromTo(header, { opacity: 0.25, y: 10 }, { opacity: 1, y: 0, duration: 0.75, ease: 'power2.out' });
        }
        if (paragraphs.length) {
            gsap.fromTo(
                paragraphs,
                { opacity: 0.35, y: 8 },
                { opacity: 1, y: 0, duration: 0.7, stagger: 0.1, ease: 'power2.out' }
            );
        }
    };

    const updateUIState = (pageIndex) => {
        currentPage = pageIndex;
        const pageMetaNode = pageTemplateNodes[pageIndex];
        const chNum = pageMetaNode?.getAttribute('data-chapter-number') || '00';
        const chTitle = pageMetaNode?.getAttribute('data-chapter-title') || 'Dedication';
        const kind = pageMetaNode?.getAttribute('data-kind') || '';

        if (chapterLabel) {
            chapterLabel.textContent = chNum === '00' ? 'Prologue — Dedication' : `${chNum} — ${chTitle}`;
        }
        if (counterLabel) {
            counterLabel.textContent = `Page ${pageIndex + 1} / ${totalPages}`;
        }
        if (progressBar) {
            const pct = Math.min(100, Math.max(4, Math.round(((pageIndex + 1) / totalPages) * 100)));
            progressBar.style.width = `${pct}%`;
        }

        const currentSpread = getCurrentSpread();
        const spreadCount = getSpreadCount();

        if (prevPageBtn) prevPageBtn.disabled = currentSpread <= 0 && pageIndex <= 0;
        if (nextPageBtn) nextPageBtn.disabled = currentSpread >= spreadCount - 1 && pageIndex >= totalPages - 1;
        if (prevChapterBtn) prevChapterBtn.disabled = currentSpread <= 0 && pageIndex <= 0;
        if (nextChapterBtn) nextChapterBtn.disabled = currentSpread >= spreadCount - 1 && pageIndex >= totalPages - 1;

        document.querySelectorAll('.toc-chapter-btn').forEach((btn) => {
            const btnCh = btn.getAttribute('data-toc-chapter');
            if (btnCh && btnCh === chNum) {
                btn.classList.add('border-[#C8AA78]/65', 'bg-[#351019]/70');
            } else {
                btn.classList.remove('border-[#C8AA78]/65', 'bg-[#351019]/70');
            }
        });

        const saved = localStorage.getItem(BOOKMARK_KEY);
        if (saved !== null) {
            ribbonBookmark?.classList.remove('hidden');
            ribbonBookmark?.classList.add('flex');
        }
        if (bookmarkBtnText) {
            bookmarkBtnText.textContent = saved !== null && Number(saved) === pageIndex ? 'Bookmarked' : 'Bookmark';
        }

        if (kind === 'secret-end' && !surpriseTriggeredOnce) {
            surpriseTriggeredOnce = true;
            window.setTimeout(() => {
                onReachEnd?.();
            }, 750);
        }
    };

    const mountPageFlip = (startPage = 0) => {
        const dims = getDimensions();
        lastModePortrait = dims.isPortrait;

        if (pageFlip) {
            try {
                pageFlip.destroy();
            } catch {
                // ignore
            }
            pageFlip = null;
        }

        mountParent.innerHTML = '';
        const totalWidth = dims.isPortrait ? dims.width : dims.width * 2;
        mountParent.style.width = `${totalWidth}px`;
        mountParent.style.height = `${dims.height}px`;

        activeInstanceEl = document.createElement('div');
        activeInstanceEl.style.width = `${totalWidth}px`;
        activeInstanceEl.style.height = `${dims.height}px`;
        mountParent.appendChild(activeInstanceEl);

        pageTemplateNodes.forEach((tpl) => {
            activeInstanceEl.appendChild(tpl.cloneNode(true));
        });

        pageFlip = new PageFlip(activeInstanceEl, {
            width: dims.width,
            height: dims.height,
            size: 'fixed',
            minWidth: 270,
            maxWidth: 520,
            minHeight: 460,
            maxHeight: 740,
            drawShadow: true,
            flippingTime: 850,
            usePortrait: dims.isPortrait,
            startZIndex: 10,
            autoSize: false,
            maxShadowOpacity: 0.48,
            showCover: false,
            mobileScrollSupport: true,
            swipeDistance: 28,
            clickEventForward: true,
            useMouseEvents: true,
            showPageCorners: true,
            disableFlipByClick: false,
            startPage,
        });

        pageFlip.loadFromHTML(activeInstanceEl.querySelectorAll('.book-page'));

        pageFlip.on('flip', (e) => {
            const idx = Number(e.data);
            sfx?.playPageFlip();
            updateUIState(idx);
            animateChapterPageEntrance(idx);
        });

        activeInstanceEl.querySelectorAll('[data-trigger-surprise="true"]').forEach((btn) => {
            btn.addEventListener('click', (ev) => {
                ev.stopPropagation();
                onReachEnd?.();
            });
        });

        updateUIState(startPage);
    };

    const openReader = (targetPage = 0) => {
        experienceEl.classList.remove('hidden');
        readerStage.classList.remove('hidden');
        readerStage.classList.add('flex');
        window.scrollTo({ top: 0, behavior: 'auto' });

        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                mountPageFlip(targetPage);
                gsap.fromTo(
                    experienceEl,
                    { opacity: 0, scale: 0.98 },
                    { opacity: 1, scale: 1, duration: 0.65, ease: 'power2.out' }
                );
            });
        });
    };

    const hideReader = () => {
        window.clearTimeout(resizeTimer);
        if (pageFlip) {
            try {
                pageFlip.destroy();
            } catch {
                // ignore
            }
            pageFlip = null;
        }
        mountParent.innerHTML = '';
        experienceEl.classList.add('hidden');
        readerStage.classList.add('hidden');
        readerStage.classList.remove('flex');
    };

    /**
     * Reliable page turn helper that prevents StPageFlip's flipPrev/flip coordinate
     * bug when jumping across spreads, clicking rapidly, or using portrait mode.
     */
    const turnToPage = (pageIdx) => {
        const clamped = Math.max(0, Math.min(totalPages - 1, pageIdx));
        if (!pageFlip) {
            openReader(clamped);
            return;
        }

        const currentSpread = getCurrentSpread();
        const targetSpread = getSpreadIndex(clamped);
        if (targetSpread === currentSpread) {
            updateUIState(clamped);
            return;
        }

        // Finish any active animation cleanly before initiating the flip
        try {
            pageFlip.getRender()?.finishAnimation?.();
        } catch {
            // ignore
        }

        try {
            pageFlip.flip(clamped, 'top');
            window.setTimeout(() => {
                if (pageFlip && getCurrentSpread() === currentSpread && pageFlip.getState?.() === 'read') {
                    sfx?.playPageFlip();
                    pageFlip.turnToPage(clamped);
                }
            }, 60);
        } catch {
            sfx?.playPageFlip();
            pageFlip.turnToPage(clamped);
        }
    };

    const safeFlipPrev = () => {
        if (!pageFlip) return;
        const currentSpread = getCurrentSpread();
        if (currentSpread <= 0) return;

        try {
            pageFlip.getRender()?.finishAnimation?.();
        } catch {
            // ignore
        }

        // Use explicit spread target instead of raw flipPrev() coordinates which can miss in portrait/custom padding
        const collection = pageFlip.getPageCollection?.();
        const spreads = collection?.getSpread?.();
        const targetPage = spreads?.[currentSpread - 1]?.[0];
        if (typeof targetPage === 'number') {
            turnToPage(targetPage);
        } else {
            pageFlip.turnToPrevPage();
        }
    };

    const safeFlipNext = () => {
        if (!pageFlip) return;
        const currentSpread = getCurrentSpread();
        const spreadCount = getSpreadCount();
        if (currentSpread >= spreadCount - 1) return;

        try {
            pageFlip.getRender()?.finishAnimation?.();
        } catch {
            // ignore
        }

        const collection = pageFlip.getPageCollection?.();
        const spreads = collection?.getSpread?.();
        const targetPage = spreads?.[currentSpread + 1]?.[0];
        if (typeof targetPage === 'number') {
            turnToPage(targetPage);
        } else {
            pageFlip.turnToNextPage();
        }
    };

    const turnToChapter = (chapterNumber) => {
        const targetPage = payload.chapterStartPages?.[chapterNumber];
        if (typeof targetPage === 'number') {
            readerStage.scrollIntoView({ behavior: 'smooth', block: 'start' });
            window.setTimeout(() => {
                turnToPage(targetPage);
            }, 240);
        }
    };

    prevPageBtn?.addEventListener('click', safeFlipPrev);
    nextPageBtn?.addEventListener('click', safeFlipNext);

    prevChapterBtn?.addEventListener('click', () => {
        const currentSpread = getCurrentSpread();
        const prev = [...chapterStarts].reverse().find((c) => getSpreadIndex(c.page) < currentSpread);
        turnToPage(prev ? prev.page : 0);
    });

    nextChapterBtn?.addEventListener('click', () => {
        const currentSpread = getCurrentSpread();
        const next = chapterStarts.find((c) => getSpreadIndex(c.page) > currentSpread);
        turnToPage(next ? next.page : totalPages - 1);
    });

    returnCoverBtn?.addEventListener('click', () => {
        gsap.to(experienceEl, {
            opacity: 0,
            duration: 0.35,
            ease: 'power2.in',
            onComplete: () => {
                experienceEl.style.opacity = '';
                onReturnCover?.();
            },
        });
    });

    window.addEventListener('keydown', (e) => {
        if (experienceEl.classList.contains('hidden')) return;
        const modalOpen =
            !document.getElementById('letter-reader-modal')?.classList.contains('hidden') ||
            !document.getElementById('final-surprise-overlay')?.classList.contains('hidden') ||
            !tocDrawer?.classList.contains('hidden');
        if (modalOpen) return;

        if (e.key === 'ArrowRight') {
            safeFlipNext();
        } else if (e.key === 'ArrowLeft') {
            safeFlipPrev();
        }
    });

    const openToc = () => tocDrawer?.classList.remove('hidden');
    const closeToc = () => tocDrawer?.classList.add('hidden');

    tocToggleBtn?.addEventListener('click', openToc);
    tocCloseBtn?.addEventListener('click', closeToc);
    tocDrawer?.addEventListener('click', (e) => {
        if (e.target === tocDrawer) closeToc();
    });

    document.querySelectorAll('.toc-chapter-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const pg = Number(btn.getAttribute('data-jump-page') || 0);
            closeToc();
            turnToPage(pg);
        });
    });

    bookmarkBtn?.addEventListener('click', () => {
        localStorage.setItem(BOOKMARK_KEY, String(currentPage));
        ribbonBookmark?.classList.remove('hidden');
        ribbonBookmark?.classList.add('flex');
        if (bookmarkBtnText) {
            bookmarkBtnText.textContent = 'Saved!';
            window.setTimeout(() => {
                bookmarkBtnText.textContent = 'Bookmarked';
            }, 1400);
        }
    });

    ribbonBookmark?.addEventListener('click', () => {
        const saved = localStorage.getItem(BOOKMARK_KEY);
        if (saved !== null) {
            turnToPage(Number(saved));
        }
    });

    window.addEventListener('resize', () => {
        if (experienceEl.classList.contains('hidden') || !pageFlip) return;
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(() => {
            if (experienceEl.classList.contains('hidden') || !pageFlip) return;
            const nextDims = getDimensions();
            if (nextDims.isPortrait !== lastModePortrait || Math.abs(nextDims.width - pageFlip.getSettings().width) > 40) {
                mountPageFlip(currentPage);
            }
        }, 250);
    });

    return {
        openReader,
        turnToChapter,
        hideReader,
    };
}
