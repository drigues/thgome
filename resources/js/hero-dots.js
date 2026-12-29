/*
 * Fundo do hero: pontos soltos, em posições aleatórias, levados por um campo de fluxo suave (somas de senos
 * que mudam devagar no tempo), por isso derivam como pó em água, sem grelha nem loop visível. Só tons de
 * cinza, a partir da cor do texto do tema. Cada ponto respira na opacidade; o rato afasta-os de leve.
 * Com reduced motion desenha um só frame.
 */
const AREA_PER_DOT = 1200;
const MAX_DOTS = 2000;
const SPEED = 0.22;
const POINTER_RADIUS = 170;

function readDotColor() {
    return getComputedStyle(document.documentElement).getPropertyValue('--color-text').trim() || '#111111';
}

function flowAngle(x, y, seconds) {
    return (
        Math.sin(x * 0.0016 + seconds * 0.11) +
        Math.cos(y * 0.0021 - seconds * 0.08) +
        Math.sin((x + y) * 0.0009 + seconds * 0.05)
    ) * Math.PI * 0.75;
}

function createDot(width, height) {
    return {
        x: Math.random() * width,
        y: Math.random() * height,
        radius: 0.6 + Math.random() ** 2 * 1.6,
        alpha: 0.12 + Math.random() * 0.28,
        phase: Math.random() * Math.PI * 2,
        pace: 0.6 + Math.random() * 0.8,
        pushX: 0,
        pushY: 0,
    };
}

export function initHeroDots(canvas) {
    const context = canvas.getContext('2d');
    if (!context) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let width = 0;
    let height = 0;
    let dots = [];
    let color = readDotColor();
    let pointer = null;
    let visible = true;
    let frame = 0;
    let lastTime = 0;

    const resize = () => {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = canvas.clientWidth;
        height = canvas.clientHeight;
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        context.setTransform(ratio, 0, 0, ratio, 0, 0);

        const count = Math.min(Math.round((width * height) / AREA_PER_DOT), MAX_DOTS);
        dots = dots.slice(0, count);
        while (dots.length < count) {
            dots.push(createDot(width, height));
        }
    };

    const step = (dot, seconds, delta) => {
        const angle = flowAngle(dot.x, dot.y, seconds);
        dot.x += Math.cos(angle) * SPEED * dot.pace * delta;
        dot.y += Math.sin(angle) * SPEED * dot.pace * delta;

        if (pointer) {
            const dx = dot.x - pointer.x;
            const dy = dot.y - pointer.y;
            const distance = Math.hypot(dx, dy);
            if (distance < POINTER_RADIUS && distance > 0) {
                const force = (1 - distance / POINTER_RADIUS) * 0.9;
                dot.pushX += (dx / distance) * force;
                dot.pushY += (dy / distance) * force;
            }
        }

        dot.x += dot.pushX * delta;
        dot.y += dot.pushY * delta;
        dot.pushX *= 0.92;
        dot.pushY *= 0.92;

        if (dot.x < -4) {
            dot.x += width + 8;
        } else if (dot.x > width + 4) {
            dot.x -= width + 8;
        }
        if (dot.y < -4) {
            dot.y += height + 8;
        } else if (dot.y > height + 4) {
            dot.y -= height + 8;
        }
    };

    const draw = (seconds) => {
        context.clearRect(0, 0, width, height);
        context.fillStyle = color;

        for (const dot of dots) {
            const breath = 0.55 + 0.45 * Math.sin(seconds * 0.6 * dot.pace + dot.phase);
            context.globalAlpha = dot.alpha * breath;
            context.beginPath();
            context.arc(dot.x, dot.y, dot.radius, 0, Math.PI * 2);
            context.fill();
        }

        context.globalAlpha = 1;
    };

    const loop = (time) => {
        frame = 0;
        if (!visible || document.hidden) {
            lastTime = 0;
            return;
        }

        const delta = lastTime ? Math.min((time - lastTime) / 16.7, 3) : 1;
        lastTime = time;
        const seconds = time / 1000;

        for (const dot of dots) {
            step(dot, seconds, delta);
        }
        draw(seconds);

        frame = requestAnimationFrame(loop);
    };

    const start = () => {
        if (!reducedMotion && !frame) {
            frame = requestAnimationFrame(loop);
        }
    };

    resize();
    draw(0);

    window.addEventListener('resize', () => {
        /* No telemóvel a barra de endereço dispara resize a cada scroll sem mudar o tamanho do canvas. */
        if (canvas.clientWidth === width && canvas.clientHeight === height) {
            return;
        }
        resize();
        draw(performance.now() / 1000);
    });

    new MutationObserver(() => {
        color = readDotColor();
        draw(performance.now() / 1000);
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

    if (reducedMotion) {
        return;
    }

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        start();
    }).observe(canvas);

    document.addEventListener('visibilitychange', start);

    const hero = canvas.parentElement;
    if (window.matchMedia('(pointer: fine)').matches) {
        hero.addEventListener('pointermove', (event) => {
            const rect = canvas.getBoundingClientRect();
            pointer = { x: event.clientX - rect.left, y: event.clientY - rect.top };
        });
        hero.addEventListener('pointerleave', () => {
            pointer = null;
        });
    }

    start();
}
