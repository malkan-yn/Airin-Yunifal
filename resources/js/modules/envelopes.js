import gsap from 'gsap';

export function initEnvelopes({ envelopes, sfx }) {
    const triggers = document.querySelectorAll('.envelope-trigger');

    const modal = document.getElementById('letter-reader-modal');
    const card = document.getElementById('letter-unfold-card');
    const closeBtn = document.getElementById('close-letter-modal-btn');
    const closeFooterBtn = document.getElementById('close-letter-footer-btn');

    const sealEl = document.getElementById('modal-letter-seal');
    const titleEl = document.getElementById('modal-letter-title');
    const salutationEl = document.getElementById('modal-letter-salutation');
    const bodyEl = document.getElementById('modal-letter-body');
    const signOffEl = document.getElementById('modal-letter-signoff');

    if (!triggers.length || !modal || !card) return;

    let activeTrigger = null;

    const resetEnvelopeVisual = (triggerEl) => {
        if (!triggerEl) return;
        const body = triggerEl.querySelector('.envelope-body');
        const seal = triggerEl.querySelector('.envelope-seal');
        const flap = triggerEl.querySelector('.envelope-flap');
        const sheet = triggerEl.querySelector('.envelope-inner-sheet');

        gsap.to(sheet, { y: 0, duration: 0.25 });
        gsap.to(flap, { rotateX: 0, duration: 0.3 });
        gsap.to(seal, { scale: 1, rotation: 0, opacity: 1, duration: 0.3 });
        gsap.to(body, { y: 0, duration: 0.25 });
    };

    const closeModal = () => {
        if (modal.classList.contains('hidden')) return;
        sfx?.playEnvelopeClose();

        gsap.to(card, {
            opacity: 0,
            scaleY: 0.85,
            y: 20,
            duration: 0.28,
            ease: 'power2.in',
            onComplete: () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                resetEnvelopeVisual(activeTrigger);
                activeTrigger = null;
            },
        });
    };

    const showModalContent = (letter) => {
        if (sealEl) sealEl.textContent = letter.roman;
        if (titleEl) titleEl.textContent = letter.title;
        if (salutationEl) salutationEl.textContent = letter.salutation;
        if (signOffEl) signOffEl.textContent = letter.signOff;

        if (bodyEl) {
            bodyEl.innerHTML = '';
            letter.paragraphs.forEach((pText) => {
                const p = document.createElement('p');
                p.textContent = pText;
                bodyEl.appendChild(p);
            });
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        gsap.fromTo(
            card,
            { opacity: 0, y: 36, scaleY: 0.72, transformOrigin: 'center bottom' },
            { opacity: 1, y: 0, scaleY: 1, duration: 0.55, ease: 'power3.out' }
        );
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const idx = Number(trigger.getAttribute('data-envelope-index') || 0);
            const letter = envelopes[idx];
            if (!letter) return;

            activeTrigger = trigger;

            const body = trigger.querySelector('.envelope-body');
            const seal = trigger.querySelector('.envelope-seal');
            const flap = trigger.querySelector('.envelope-flap');
            const sheet = trigger.querySelector('.envelope-inner-sheet');

            // 1. Lift envelope -> 2. Break wax seal -> 3. Open flap -> 4. Slide out letter -> 5. Unfold modal
            const tl = gsap.timeline({
                onComplete: () => showModalContent(letter),
            });
            sfx?.playEnvelopeOpen();

            tl.to(body, { y: -8, duration: 0.25, ease: 'power2.out' })
                .to(seal, { scale: 0, rotation: 35, opacity: 0, duration: 0.3, ease: 'back.in(1.7)' })
                .to(flap, { rotateX: -172, duration: 0.45, ease: 'power2.inOut' }, '-=0.1')
                .to(sheet, { y: -38, duration: 0.42, ease: 'power2.out' }, '-=0.12');
        });
    });

    closeBtn?.addEventListener('click', closeModal);
    closeFooterBtn?.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}
