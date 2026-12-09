import gsap from 'gsap';

export function initFinalSurprise({ onReturnCover, sfx }) {
    const overlay = document.getElementById('final-surprise-overlay');
    const envelopeStage = document.getElementById('surprise-envelope-stage');
    const seal = document.getElementById('surprise-wax-seal');
    const flap = document.getElementById('surprise-envelope-flap');
    const card = document.getElementById('surprise-letter-card');
    const lines = document.querySelectorAll('#surprise-letter-card .surprise-line');

    const closeBtn = document.getElementById('close-surprise-btn');
    const returnBookBtn = document.getElementById('surprise-return-book-btn');
    const returnCoverBtn = document.getElementById('surprise-return-cover-btn');

    if (!overlay || !card) return { openSurprise: () => {} };

    const closeSurprise = () => {
        gsap.to(overlay, {
            opacity: 0,
            duration: 0.45,
            ease: 'power2.in',
            onComplete: () => {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            },
        });
    };

    const openSurprise = () => {
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');

        // Reset initial states
        gsap.set(overlay, { opacity: 0 });
        gsap.set(envelopeStage, { opacity: 0, scale: 0.85, y: 20 });
        gsap.set(seal, { scale: 1, opacity: 1, rotation: 0 });
        gsap.set(flap, { rotateX: 0 });
        gsap.set(card, { opacity: 0, y: 28, scaleY: 0.8 });
        gsap.set(lines, { opacity: 0, y: 14 });

        const tl = gsap.timeline();
        sfx?.playEnvelopeOpen();
        // 1. Dark atmospheric fade
        tl.to(overlay, { opacity: 1, duration: 0.85, ease: 'power2.out' })
            // 2. Sealed burgundy envelope appears
            .to(envelopeStage, { opacity: 1, scale: 1, y: 0, duration: 0.7, ease: 'power2.out' })
            // 3. Seal breaks & flap opens gently
            .to(seal, { scale: 0, opacity: 0, rotation: 25, duration: 0.4, delay: 0.35 })
            .to(flap, { rotateX: -170, duration: 0.55, ease: 'power2.inOut' }, '-=0.15')
            // 4. Final letter unfolds
            .to(card, { opacity: 1, y: 0, scaleY: 1, duration: 0.75, ease: 'power3.out' }, '-=0.15')
            // 5. Final message appears line by line
            .to(lines, {
                opacity: 1,
                y: 0,
                duration: 0.85,
                stagger: 0.65,
                ease: 'power2.out',
            });
    };

    closeBtn?.addEventListener('click', closeSurprise);
    returnBookBtn?.addEventListener('click', closeSurprise);
    returnCoverBtn?.addEventListener('click', () => {
        closeSurprise();
        window.setTimeout(() => {
            onReturnCover?.();
        }, 300);
    });

    return {
        openSurprise,
    };
}
