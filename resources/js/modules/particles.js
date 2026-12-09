export function initParticles() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const canvas = document.getElementById('dust-particles');
    const spotlight = document.getElementById('ambient-spotlight');

    // Subtle moving spotlight on desktop
    if (spotlight && !prefersReducedMotion && window.matchMedia('(pointer: fine)').matches) {
        window.addEventListener('pointermove', (e) => {
            const xPct = (e.clientX / window.innerWidth) * 100;
            const yPct = (e.clientY / window.innerHeight) * 100;
            spotlight.style.background = `radial-gradient(640px circle at ${xPct}% ${yPct}%, rgba(84, 21, 34, 0.25), rgba(53, 16, 25, 0.12) 45%, transparent 76%)`;
        }, { passive: true });
    }

    if (!canvas || prefersReducedMotion) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let width = window.innerWidth;
    let height = window.innerHeight;
    let rafId = 0;

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };

    resize();
    window.addEventListener('resize', resize);

    const count = width < 768 ? 20 : 40;
    const particles = Array.from({ length: count }, () => ({
        x: Math.random() * width,
        y: Math.random() * height,
        r: Math.random() * 1.45 + 0.45,
        vx: (Math.random() - 0.5) * 0.16,
        vy: -(Math.random() * 0.18 + 0.04),
        alpha: Math.random() * 0.34 + 0.08,
        speed: Math.random() * 0.012 + 0.004,
        phase: Math.random() * Math.PI * 2,
        gold: Math.random() > 0.38,
    }));

    let t = 0;
    const draw = () => {
        t += 1;
        ctx.clearRect(0, 0, width, height);

        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;

            if (p.y < -12) {
                p.y = height + 12;
                p.x = Math.random() * width;
            }
            if (p.x < -12) p.x = width + 12;
            if (p.x > width + 12) p.x = -12;

            const pulse = 0.65 + 0.35 * Math.sin(t * p.speed + p.phase);
            const a = p.alpha * pulse;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.gold
                ? `rgba(185, 154, 101, ${a})`
                : `rgba(240, 231, 216, ${a * 0.7})`;
            ctx.fill();
        }

        rafId = window.requestAnimationFrame(draw);
    };

    rafId = window.requestAnimationFrame(draw);

    return () => {
        window.cancelAnimationFrame(rafId);
        window.removeEventListener('resize', resize);
    };
}
