const canUseCustomCursor = window.matchMedia('(pointer: fine) and (prefers-reduced-motion: no-preference)').matches;

if (canUseCustomCursor) {
    const dot = document.createElement('span');
    const ring = document.createElement('span');
    dot.className = 'custom-cursor-dot';
    ring.className = 'custom-cursor-ring';
    document.body.append(dot, ring);
    document.documentElement.classList.add('has-custom-cursor');

    let pointerX = -100;
    let pointerY = -100;
    let ringX = pointerX;
    let ringY = pointerY;
    let isOverInteractive = false;

    window.addEventListener('pointermove', (event) => {
        pointerX = event.clientX;
        pointerY = event.clientY;
        dot.style.transform = `translate3d(${pointerX}px, ${pointerY}px, 0)`;
        document.documentElement.classList.add('cursor-visible');
    });

    document.addEventListener('pointerover', (event) => {
        isOverInteractive = Boolean(event.target.closest('a, button, input, select, textarea, summary, [role="button"]'));
    });

    document.addEventListener('pointerout', (event) => {
        if (event.relatedTarget instanceof Element) {
            isOverInteractive = Boolean(event.relatedTarget.closest('a, button, input, select, textarea, summary, [role="button"]'));
        } else {
            isOverInteractive = false;
        }
    });

    const animateRing = () => {
        ringX += (pointerX - ringX) * 0.16;
        ringY += (pointerY - ringY) * 0.16;
        const distance = Math.hypot(pointerX - ringX, pointerY - ringY);
        const scale = isOverInteractive ? 1.45 : Math.max(0.42, 1 - distance / 420);

        ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0) scale(${scale})`;
        requestAnimationFrame(animateRing);
    };

    animateRing();
}
