import gsap from 'gsap';

export function initBookCover3D({ onBookOpened, sfx }) {
    const loader = document.getElementById('publisher-loader');
    const loaderBar = document.getElementById('loader-bar');

    const coverStage = document.getElementById('cover-stage');
    const cameraWrap = document.getElementById('book-camera-wrap');
    const assembly = document.getElementById('book-3d-assembly');
    const frontCover = document.getElementById('book-front-cover');
    const innerShadow = document.getElementById('book-inner-shadow');
    const openBtn = document.getElementById('open-book-btn');
    const ctaWrap = document.getElementById('cover-cta-wrap');
    const captionWrap = document.getElementById('cover-intro-caption');

    // 1. Literary Publisher Loading Curtain (plays shimmer if audio unlocked)
    if (loader) {
        sfx?.playLoaderShimmer();
        gsap.to(loaderBar, {
            width: '100%',
            duration: 0.85,
            ease: 'power2.inOut',
            onComplete: () => {
                gsap.to(loader, {
                    opacity: 0,
                    duration: 0.55,
                    ease: 'power2.out',
                    onComplete: () => {
                        loader.style.display = 'none';
                    },
                });
            },
        });
    }

    // 2. Gentle Ambient Float & Desktop Pointer Tilt
    let isOpening = false;
    let isOpened = false;

    const floatTween = assembly
        ? gsap.to(assembly, {
              y: -6,
              duration: 3.4,
              repeat: -1,
              yoyo: true,
              ease: 'sine.inOut',
          })
        : null;

    if (assembly && window.matchMedia('(pointer: fine)').matches) {
        coverStage?.addEventListener('pointermove', (e) => {
            if (isOpening || isOpened) return;
            const rect = coverStage.getBoundingClientRect();
            const nx = (e.clientX - rect.left) / rect.width - 0.5;
            const ny = (e.clientY - rect.top) / rect.height - 0.5;

            gsap.to(assembly, {
                rotateY: -17 + nx * 12,
                rotateX: 6 - ny * 9,
                duration: 0.6,
                ease: 'power2.out',
            });
        }, { passive: true });

        coverStage?.addEventListener('pointerleave', () => {
            if (isOpening || isOpened) return;
            gsap.to(assembly, {
                rotateY: -17,
                rotateX: 6,
                duration: 0.8,
                ease: 'power2.out',
            });
        });
    }

    // 3. Always-Animated Smooth 3D Book Opening Sequence
    const openBook = () => {
        if (isOpening || isOpened) return;
        isOpening = true;
        floatTween?.pause();

        const isDesktop = window.innerWidth >= 720;
        const shiftX = isDesktop ? Math.min(window.innerWidth * 0.14, 185) : 0;

        // Ensure frontCover starts cleanly at z=20, rotateY=0
        gsap.set(frontCover, { z: 20, rotateY: 0, transformOrigin: 'left center' });
        sfx?.playBookOpen();

        const tl = gsap.timeline({
            onComplete: () => {
                isOpened = true;
                isOpening = false;
                coverStage?.classList.add('hidden');
                onBookOpened();
            },
        });

        tl.to([ctaWrap, captionWrap], {
            opacity: 0,
            y: 12,
            duration: 0.35,
            stagger: 0.05,
            ease: 'power2.inOut',
        })
            .to(assembly, {
                y: 0,
                x: shiftX,
                rotateY: -3,
                rotateX: 2,
                duration: 0.8,
                ease: 'power3.inOut',
            }, '<')
            .to(cameraWrap, {
                scale: isDesktop ? 1.07 : 1.03,
                duration: 0.95,
                ease: 'power2.inOut',
            }, '<')
            // Visibly swing front hardcover open 166deg around its left spine!
            .to(frontCover, {
                z: 20,
                rotateY: -166,
                duration: 1.45,
                ease: 'power3.inOut',
            }, '-=0.4')
            // Brighten inner dedication page as cover opens
            .to(innerShadow, {
                opacity: 0.06,
                duration: 1.0,
                ease: 'power2.out',
            }, '-=1.0')
            // Brief appreciative pause showing the open hardcover, then cross-fade into StPageFlip
            .to(coverStage, {
                opacity: 0,
                duration: 0.5,
                ease: 'power2.inOut',
            }, '+=0.28');
    };

    openBtn?.addEventListener('click', openBook);

    // 4. Always-Animated Smooth 3D Book Closing Sequence (Close Book)
    const returnToCover = (beforeShowCover) => {
        if (!coverStage || !frontCover || !assembly || !cameraWrap) return;

        isOpened = false;
        isOpening = true;
        window.scrollTo({ top: 0, behavior: 'smooth' });

        if (typeof beforeShowCover === 'function') {
            beforeShowCover();
        }

        const isDesktop = window.innerWidth >= 720;
        const shiftX = isDesktop ? Math.min(window.innerWidth * 0.14, 185) : 0;

        // Start from the open-book 3D pose (-166deg) and visibly swing shut to 0deg!
        gsap.set(coverStage, { opacity: 0 });
        coverStage.classList.remove('hidden');

        gsap.set(frontCover, { z: 20, rotateY: -166, transformOrigin: 'left center' });
        gsap.set(cameraWrap, { scale: isDesktop ? 1.07 : 1.03 });
        gsap.set(assembly, { x: shiftX, y: 0, rotateY: -3, rotateX: 2 });
        if (innerShadow) gsap.set(innerShadow, { opacity: 0.06 });
        gsap.set([ctaWrap, captionWrap], { opacity: 0, y: 12 });

        const closeTl = gsap.timeline({
            onComplete: () => {
                isOpening = false;
                floatTween?.resume();
            },
        });
        sfx?.playBookClose();

        closeTl
            .to(coverStage, {
                opacity: 1,
                duration: 0.4,
                ease: 'power2.out',
            })
            .to(frontCover, {
                z: 20,
                rotateY: 0,
                duration: 1.35,
                ease: 'power3.inOut',
            })
            .to(innerShadow, {
                opacity: 0.72,
                duration: 0.9,
                ease: 'power2.in',
            }, '<')
            .to(cameraWrap, {
                scale: 1,
                duration: 0.95,
                ease: 'power2.out',
            }, '-=0.75')
            .to(assembly, {
                x: 0,
                rotateY: -17,
                rotateX: 6,
                duration: 0.95,
                ease: 'power2.out',
            }, '<')
            .to([ctaWrap, captionWrap], {
                opacity: 1,
                y: 0,
                duration: 0.45,
                stagger: 0.06,
                ease: 'power2.out',
            }, '-=0.45');
    };

    return {
        returnToCover,
    };
}
