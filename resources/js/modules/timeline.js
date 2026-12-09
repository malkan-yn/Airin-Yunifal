import gsap from 'gsap';

export function initTimeline({ timeline, onOpenChapter, sfx }) {
    const buttons = document.querySelectorAll('.timeline-milestone-btn');

    const yearEl = document.getElementById('tl-detail-year');
    const badgeEl = document.getElementById('tl-detail-chapter-badge');
    const titleEl = document.getElementById('tl-detail-title');
    const descEl = document.getElementById('tl-detail-desc');
    const chTitleEl = document.getElementById('tl-detail-chapter-title');
    const openChapterBtn = document.getElementById('tl-open-chapter-btn');

    if (!buttons.length || !timeline?.length) return;

    const selectMilestone = (idx) => {
        const item = timeline[idx];
        if (!item) return;

        buttons.forEach((btn, bIdx) => {
            const dot = btn.querySelector('.timeline-dot');
            if (bIdx === idx) {
                btn.classList.add('border-[#B99A65]/55', 'bg-[#111010]', 'shadow-[0_12px_36px_rgba(84,21,34,0.28)]');
                btn.classList.remove('border-white/[0.06]', 'bg-[#111010]/50');
                dot?.classList.add('border-[#B99A65]', 'bg-[#541522]', 'text-[#F0E7D8]');
                dot?.classList.remove('border-[#B99A65]/35', 'bg-[#080808]', 'text-[#938982]');
            } else {
                btn.classList.remove('border-[#B99A65]/55', 'bg-[#111010]', 'shadow-[0_12px_36px_rgba(84,21,34,0.28)]');
                btn.classList.add('border-white/[0.06]', 'bg-[#111010]/50');
                dot?.classList.remove('border-[#B99A65]', 'bg-[#541522]', 'text-[#F0E7D8]');
                dot?.classList.add('border-[#B99A65]/35', 'bg-[#080808]', 'text-[#938982]');
            }
        });

        const applyUpdate = () => {
            if (yearEl) yearEl.textContent = item.year;
            if (badgeEl) badgeEl.textContent = `Chapter ${item.chapterNumber}`;
            if (titleEl) titleEl.textContent = item.title;
            if (descEl) descEl.textContent = item.description;
            if (chTitleEl) chTitleEl.textContent = `${item.chapterNumber} — ${item.chapterTitle}`;
            openChapterBtn?.setAttribute('data-target-chapter', item.chapterNumber);
        };

        if (!titleEl) {
            applyUpdate();
        } else {
            gsap.to([titleEl, descEl, chTitleEl], {
                opacity: 0,
                y: 6,
                duration: 0.16,
                onComplete: () => {
                    applyUpdate();
                    gsap.to([titleEl, descEl, chTitleEl], {
                        opacity: 1,
                        y: 0,
                        duration: 0.28,
                        ease: 'power2.out',
                    });
                },
            });
        }
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = Number(btn.getAttribute('data-timeline-index') || 0);
            sfx?.playTimelineTick();
            selectMilestone(idx);
        });
    });

    openChapterBtn?.addEventListener('click', () => {
        const chapterNum = openChapterBtn.getAttribute('data-target-chapter');
        if (chapterNum) {
            onOpenChapter?.(chapterNum);
        }
    });
}
