// Logo-Physik-Canvas

document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.querySelector('.b7-logo-canvas');
    if (!canvas || typeof Matter === 'undefined' || typeof b7Theme === 'undefined') {
        return;
    }

    const ctx = canvas.getContext('2d');

    // Zeichenfläche an die per CSS gesetzte Größe anpassen
    const rect = canvas.getBoundingClientRect();
    canvas.width = rect.width;
    canvas.height = rect.height;

    const { Engine, World, Bodies, Body, Events } = Matter;
    const engine = Engine.create();
    const world = engine.world;

    // Mausposition relativ zum Canvas
    const mouse = { x: -1000, y: -1000 };
    canvas.addEventListener('mousemove', (e) => {
        const r = canvas.getBoundingClientRect();
        mouse.x = e.clientX - r.left;
        mouse.y = e.clientY - r.top;
    });
    canvas.addEventListener('mouseleave', () => {
        mouse.x = -1000;
        mouse.y = -1000;
    });

    const size = 50;
    const logoBodies = [];

    // Bilder laden und Matter.js-Körper erstellen
    b7Theme.logos.forEach((src, index) => {
        const img = new Image();
        img.onload = () => {
            const x = Math.min(size + index * size * 1.5, canvas.width - size);
            const body = Bodies.rectangle(x, size, size, size, {
                restitution: 0.9, // "Sprungkraft"
                friction: 0.1     // Reibung
            });
            body.b7Image = img;

            World.add(world, body);
            logoBodies.push(body);
        };
        img.src = src;
    });

    // Wände am Rand des Canvas
    const w = canvas.width;
    const h = canvas.height;
    World.add(world, [
        Bodies.rectangle(w / 2, -10, w, 20, { isStatic: true }),
        Bodies.rectangle(w / 2, h + 10, w, 20, { isStatic: true }),
        Bodies.rectangle(-10, h / 2, 20, h, { isStatic: true }),
        Bodies.rectangle(w + 10, h / 2, 20, h, { isStatic: true })
    ]);

    // Mausinteraktion: Logos in der Nähe des Zeigers anstoßen
    Events.on(engine, 'beforeUpdate', () => {
        logoBodies.forEach((body) => {
            const dx = mouse.x - body.position.x;
            const dy = mouse.y - body.position.y;
            const distance = Math.sqrt(dx * dx + dy * dy);

            if (distance < 100) {
                const angle = Math.atan2(dy, dx);
                const impulseMagnitude = 0.2;
                Body.applyForce(body, body.position, {
                    x: Math.cos(angle) * impulseMagnitude,
                    y: Math.sin(angle) * impulseMagnitude
                });
            }
        });
    });

    function animationLoop() {
        Engine.update(engine, 1000 / 60);

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        logoBodies.forEach((body) => {
            ctx.save();
            ctx.translate(body.position.x, body.position.y);
            ctx.rotate(body.angle);
            ctx.drawImage(body.b7Image, -size / 2, -size / 2, size, size);
            ctx.restore();
        });

        requestAnimationFrame(animationLoop);
    }

    animationLoop();
});
