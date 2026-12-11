(() => {
    const canvas = document.getElementById('site-seasonal-canvas') || document.getElementById('season-preview-canvas');
    // The administrator explicitly enables this seasonal canvas before it is
    // emitted. Keep that site-level choice authoritative, including on devices
    // which report prefers-reduced-motion.
    if (canvas && typeof canvas.getContext === 'function' && canvas.getContext('2d')) {
        const context = canvas.getContext('2d');
        let season = canvas.dataset.season;
        const preview = canvas.dataset.preview === 'true';
        let mobile = window.matchMedia('(max-width: 720px)').matches;
        const colors = [
            getComputedStyle(document.documentElement).getPropertyValue('--color-primary').trim() || '#8A1F37',
            getComputedStyle(document.documentElement).getPropertyValue('--color-primary-hover').trim() || '#701729',
            getComputedStyle(document.documentElement).getPropertyValue('--color-accent').trim() || '#D99B9E',
            '#FFFFFF'
        ];
        // Keep fireworks bright in both site themes. The theme palette is
        // intentionally deep maroon, so it needs a few luminous celebration
        // colors to remain visible over dark and light page content.
        const fireworkColors = ['#FFD166', '#FF5D73', '#FFFFFF', '#8A1F37', '#70D6FF', '#F7A8D8'];
        const flakes = [];
        const rockets = [];
        const sparks = [];
        const avuruduParticles = [];
        const deepawaliDiyas = [];
        const avuruduFoodTypes = ['kokis', 'kiribath', 'kevum', 'aluwa', 'asmi'];
        let width = 0;
        let height = 0;
        let pixelRatio = 1;
        let lastLaunch = 0;
        let frameId = 0;

        const resize = () => {
            mobile = window.matchMedia('(max-width: 720px)').matches;
            pixelRatio = Math.min(window.devicePixelRatio || 1, 1.5);
            const previewBounds = preview ? canvas.parentElement.getBoundingClientRect() : null;
            width = previewBounds ? previewBounds.width : window.innerWidth;
            height = previewBounds ? previewBounds.height : window.innerHeight;
            canvas.width = Math.round(width * pixelRatio);
            canvas.height = Math.round(height * pixelRatio);
            canvas.style.width = `${width}px`;
            canvas.style.height = `${height}px`;
            context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
            if (season === 'christmas') {
                const target = preview ? 22 : Math.min(mobile ? 38 : 72, Math.round(width / 17));
                while (flakes.length < target) flakes.push(makeFlake(true));
                flakes.length = target;
            }
            if (season === 'avurudu') {
                const target = Math.min(preview ? 6 : (mobile ? 8 : 15), Math.max(4, Math.round(width / (preview ? 68 : 82))));
                while (avuruduParticles.length < target) avuruduParticles.push(makeAvuruduFood(true));
                avuruduParticles.length = target;
            }
            if (season === 'deepawali') {
                const target = Math.min(preview ? 5 : (mobile ? 7 : 14), Math.max(3, Math.round(width / (preview ? 72 : 86))));
                while (deepawaliDiyas.length < target) deepawaliDiyas.push(makeDeepawaliDiya(true));
                deepawaliDiyas.length = target;
            }
        };

        const makeFlake = (randomY = false) => ({
            x: Math.random() * width,
            y: randomY ? Math.random() * height : -10,
            radius: preview ? Math.random() * 1.1 + 1.3 : Math.random() * 1.5 + 1.8,
            speed: Math.random() * .85 + .45,
            drift: Math.random() * .9 - .45,
            opacity: preview ? .82 : Math.random() * .24 + .42
        });

        const makeAvuruduFood = (randomY = false) => ({
            x: Math.random() * width,
            y: randomY ? Math.random() * height : height + 48,
            size: preview ? Math.random() * 4 + 8 : (mobile ? Math.random() * 3 + 8 : Math.random() * 6 + 12),
            speed: Math.random() * .42 + .25,
            drift: Math.random() * .7 - .35,
            rotation: Math.random() * Math.PI * 2,
            spin: (Math.random() * .035 + .012) * (Math.random() < .5 ? -1 : 1),
            swayOffset: Math.random() * Math.PI * 2,
            type: avuruduFoodTypes[Math.floor(Math.random() * avuruduFoodTypes.length)],
            opacity: preview ? .86 : Math.random() * .18 + .44
        });

        const makeDeepawaliDiya = (randomY = false) => ({
            x: Math.random() * width,
            y: randomY ? Math.random() * height : height + 40,
            size: preview ? Math.random() * 4 + 8 : (mobile ? Math.random() * 3 + 10 : Math.random() * 6 + 14),
            speed: Math.random() * .36 + .18,
            swayOffset: Math.random() * Math.PI * 2,
            phase: Math.random() * Math.PI * 2,
            rotation: (Math.random() - .5) * .16,
            opacity: preview ? .88 : Math.random() * .18 + .5
        });

        const launchRocket = () => rockets.push({
            x: width * (.12 + Math.random() * .76),
            y: height + 4,
            targetY: height * (.12 + Math.random() * .5),
            speed: 6.5 + Math.random() * 2.8,
            color: fireworkColors[Math.floor(Math.random() * fireworkColors.length)]
        });

        const burst = (rocket) => {
            const count = preview ? 28 : (mobile ? 36 : 54);
            for (let i = 0; i < count; i++) {
                const angle = (Math.PI * 2 * i) / count + Math.random() * .1;
                const speed = 1.3 + Math.random() * 4.1;
                sparks.push({
                    x: rocket.x, y: rocket.y,
                    vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed,
                    life: 58 + Math.random() * 30, maxLife: 88,
                    radius: preview ? 1 + Math.random() * .7 : 1.2 + Math.random() * 1.1,
                    color: Math.random() < .76 ? rocket.color : fireworkColors[Math.floor(Math.random() * fireworkColors.length)]
                });
            }
        };

        const drawSnow = () => {
            flakes.forEach((flake, index) => {
                flake.y += flake.speed;
                flake.x += flake.drift + Math.sin(flake.y / 42) * .25;
                if (flake.y > height + 8) flakes[index] = makeFlake();
                context.globalAlpha = flake.opacity;
                context.fillStyle = '#FFFFFF';
                context.shadowColor = 'rgba(45, 13, 23, .82)';
                context.shadowBlur = 7;
                context.beginPath();
                context.arc(flake.x, flake.y, flake.radius, 0, Math.PI * 2);
                context.fill();
            });
            context.globalAlpha = 1;
            context.shadowBlur = 0;
        };

        const drawFireworks = (time) => {
            if (time - lastLaunch > (mobile ? 920 : 690)) {
                launchRocket();
                if (Math.random() < .42) launchRocket();
                lastLaunch = time;
            }
            rockets.forEach((rocket, index) => {
                rocket.y -= rocket.speed;
                context.globalAlpha = .8;
                context.fillStyle = rocket.color;
                context.shadowColor = rocket.color;
                context.shadowBlur = 11;
                context.fillRect(rocket.x - 1, rocket.y, 2, 8);
                if (rocket.y <= rocket.targetY) {
                    burst(rocket);
                    rockets.splice(index, 1);
                }
            });
            sparks.forEach((spark, index) => {
                spark.x += spark.vx;
                spark.y += spark.vy;
                spark.vy += .045;
                spark.vx *= .992;
                spark.life -= 1;
                context.globalAlpha = Math.max(0, spark.life / spark.maxLife);
                context.fillStyle = spark.color;
                context.shadowColor = spark.color;
                context.shadowBlur = 8;
                context.beginPath();
                context.arc(spark.x, spark.y, spark.radius, 0, Math.PI * 2);
                context.fill();
                if (spark.life <= 0) sparks.splice(index, 1);
            });
            context.globalAlpha = 1;
            context.shadowBlur = 0;
        };

        const drawAvuruduFood = (type, size) => {
            context.lineWidth = Math.max(1.2, size * .065);
            context.lineJoin = 'round';
            if (type === 'kokis') {
                context.fillStyle = '#FACC15';
                context.strokeStyle = '#B45309';
                context.beginPath();
                for (let point = 0; point <= 20; point++) {
                    const radius = point % 2 === 0 ? size : size * .82;
                    const angle = (point * Math.PI) / 10;
                    context.lineTo(Math.cos(angle) * radius, Math.sin(angle) * radius);
                }
                context.closePath();
                context.fill();
                context.stroke();
                context.strokeStyle = 'rgba(120,53,15,.8)';
                context.lineWidth = Math.max(1, size * .035);
                for (let spoke = 0; spoke < 6; spoke++) {
                    const angle = (spoke * Math.PI) / 3;
                    context.beginPath();
                    context.moveTo(0, 0);
                    context.lineTo(Math.cos(angle) * size * .76, Math.sin(angle) * size * .76);
                    context.stroke();
                }
                context.fillStyle = '#7F1D1D';
                context.beginPath();
                context.arc(0, 0, size * .18, 0, Math.PI * 2);
                context.fill();
            } else if (type === 'kiribath') {
                context.fillStyle = '#FFFDF7';
                context.strokeStyle = '#CBD5E1';
                context.beginPath();
                context.moveTo(0, -size);
                context.lineTo(size * .74, 0);
                context.lineTo(0, size);
                context.lineTo(-size * .74, 0);
                context.closePath();
                context.fill();
                context.stroke();
                context.fillStyle = '#DC2626';
                context.beginPath();
                context.arc(0, 0, size * .2, 0, Math.PI * 2);
                context.fill();
            } else if (type === 'kevum') {
                context.fillStyle = '#A65319';
                context.strokeStyle = '#6B3512';
                context.beginPath();
                context.moveTo(-size * .72, size * .12);
                context.quadraticCurveTo(-size * .52, -size * .72, 0, -size * .28);
                context.quadraticCurveTo(size * .52, -size * .72, size * .72, size * .12);
                context.quadraticCurveTo(size * .72, size * .52, 0, size * .52);
                context.quadraticCurveTo(-size * .72, size * .52, -size * .72, size * .12);
                context.fill();
                context.stroke();
                context.beginPath();
                context.ellipse(0, -size * .5, size * .24, size * .34, 0, 0, Math.PI * 2);
                context.fill();
                context.stroke();
            } else if (type === 'aluwa') {
                context.fillStyle = '#FEF3C7';
                context.strokeStyle = '#D97706';
                context.beginPath();
                context.moveTo(0, -size * .8);
                context.lineTo(size * .82, 0);
                context.lineTo(0, size * .8);
                context.lineTo(-size * .82, 0);
                context.closePath();
                context.fill();
                context.stroke();
                context.strokeStyle = 'rgba(180,83,9,.42)';
                context.beginPath();
                context.moveTo(-size * .48, 0);
                context.lineTo(size * .48, 0);
                context.stroke();
            } else {
                context.fillStyle = '#FFFBEB';
                context.strokeStyle = '#FDE68A';
                context.beginPath();
                context.moveTo(-size * .82, size * .34);
                context.bezierCurveTo(-size * .9, -size * .52, -size * .3, -size * .1, 0, -size * .45);
                context.bezierCurveTo(size * .28, -size * .78, size * .88, -size * .36, size * .82, size * .34);
                context.quadraticCurveTo(0, size * .7, -size * .82, size * .34);
                context.closePath();
                context.fill();
                context.stroke();
                context.strokeStyle = '#F6D98B';
                context.beginPath();
                context.moveTo(-size * .48, size * .2);
                context.quadraticCurveTo(0, -size * .08, size * .48, size * .2);
                context.stroke();
            }
        };

        const drawAvurudu = (time) => {
            avuruduParticles.forEach((particle, index) => {
                particle.y -= particle.speed;
                const sway = Math.sin(time * .0015 + particle.swayOffset) * (preview ? 5 : (mobile ? 7 : 16));
                particle.rotation += particle.spin;
                if (particle.y < -particle.size * 2) avuruduParticles[index] = makeAvuruduFood();

                context.save();
                context.translate(particle.x + sway, particle.y);
                context.rotate(particle.rotation);
                context.globalAlpha = particle.opacity;
                context.shadowColor = 'rgba(35, 10, 15, .58)';
                context.shadowBlur = preview ? 2 : 4;
                drawAvuruduFood(particle.type, particle.size);
                context.restore();
            });

            context.globalAlpha = 1;
            context.shadowBlur = 0;
        };

        const drawDeepawali = (time) => {
            deepawaliDiyas.forEach((diya, index) => {
                diya.y -= diya.speed;
                const sway = Math.sin(time * .001 + diya.swayOffset) * (preview ? 5 : (mobile ? 8 : 17));
                if (diya.y < -diya.size * 3) deepawaliDiyas[index] = makeDeepawaliDiya();

                context.save();
                context.translate(diya.x + sway, diya.y);
                context.rotate(diya.rotation);
                context.globalAlpha = diya.opacity;
                const flicker = .82 + (Math.sin(time * .012 + diya.phase) + 1) * .16;
                const size = diya.size;

                // Warm halo around each floating clay lamp.
                const halo = context.createRadialGradient(0, -size * .2, 1, 0, -size * .2, size * 1.7);
                halo.addColorStop(0, `rgba(255, 190, 72, ${.22 * flicker})`);
                halo.addColorStop(1, 'rgba(255, 145, 36, 0)');
                context.fillStyle = halo;
                context.beginPath();
                context.arc(0, -size * .2, size * 1.7, 0, Math.PI * 2);
                context.fill();

                // Teardrop flame with a bright inner core.
                context.shadowColor = '#FF9F1C';
                context.shadowBlur = size * .55;
                context.fillStyle = '#FF9F1C';
                context.beginPath();
                context.moveTo(0, -size * .38);
                context.bezierCurveTo(size * .68, -size * 1.02, size * .28, -size * 1.56 * flicker, 0, -size * 1.82 * flicker);
                context.bezierCurveTo(-size * .2, -size * 1.3, -size * .64, -size * .94, 0, -size * .38);
                context.fill();
                context.fillStyle = '#FFF2B2';
                context.beginPath();
                context.ellipse(0, -size * .83, size * .14, size * .38, 0, 0, Math.PI * 2);
                context.fill();

                // Terracotta bowl and a fine golden rim.
                context.shadowBlur = size * .2;
                context.fillStyle = '#B94B2B';
                context.strokeStyle = '#FFD166';
                context.lineWidth = Math.max(1, size * .07);
                context.beginPath();
                context.moveTo(-size, -size * .34);
                context.quadraticCurveTo(-size * .78, size * .62, 0, size * .66);
                context.quadraticCurveTo(size * .78, size * .62, size, -size * .34);
                context.quadraticCurveTo(size * .38, size * .06, 0, -size * .12);
                context.quadraticCurveTo(-size * .38, size * .06, -size, -size * .34);
                context.closePath();
                context.fill();
                context.stroke();
                context.restore();
            });
            context.globalAlpha = 1;
            context.shadowBlur = 0;
        };

        const animate = (time) => {
            if (document.hidden) {
                frameId = 0;
                return;
            }
            context.clearRect(0, 0, width, height);
            if (season === 'christmas') drawSnow();
            if (season === 'new_year') drawFireworks(time);
            if (season === 'avurudu') drawAvurudu(time);
            if (season === 'deepawali') drawDeepawali(time);
            frameId = window.requestAnimationFrame(animate);
        };

        const start = () => {
            if (!frameId) frameId = window.requestAnimationFrame(animate);
        };
        const stop = () => {
            if (frameId) window.cancelAnimationFrame(frameId);
            frameId = 0;
        };
        resize();
        start();
        window.addEventListener('resize', resize, { passive: true });
        if (preview && typeof ResizeObserver === 'function' && canvas.parentElement) {
            new ResizeObserver(resize).observe(canvas.parentElement);
        }
        if (preview) {
            document.querySelectorAll('[data-season-choice]').forEach((choice) => choice.addEventListener('change', () => {
                const selected = document.querySelector('[data-season-choice]:checked');
                season = selected ? selected.value : 'off';
                canvas.dataset.season = season;
                canvas.style.display = season === 'off' ? 'none' : 'block';
                flakes.length = 0;
                rockets.length = 0;
                sparks.length = 0;
                avuruduParticles.length = 0;
                deepawaliDiyas.length = 0;
                lastLaunch = 0;
                resize();
                const title = document.querySelector('[data-season-preview-title]');
                const note = document.querySelector('[data-season-preview-note]');
                if (title) title.textContent = ({ christmas: 'Christmas snowfall', new_year: 'New Year fireworks', avurudu: 'Avurudu food animation', deepawali: 'Deepawali diya lights' })[season] || 'Season effects are off';
                if (note) note.textContent = season === 'off' ? 'Choose a season to preview its effect.' : 'Live preview · public effect follows the switch above.';
            }));
        }
        document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    }

    const popup = document.getElementById('seasonal-popup');
    if (!popup) return;

    const frequency = popup.dataset.frequency || 'session';
    const storageKey = `nvti-seasonal-popup:${popup.dataset.version || 'default'}`;
    const closeButton = popup.querySelector('[data-seasonal-close]');
    const wasDismissed = () => {
        if (frequency === 'always') return false;
        try {
            if (frequency === 'once') return localStorage.getItem(storageKey) === 'dismissed';
            return sessionStorage.getItem(storageKey) === 'dismissed';
        } catch (_) { return false; }
    };
    const rememberDismissal = () => {
        if (frequency === 'always') return;
        try {
            (frequency === 'once' ? localStorage : sessionStorage).setItem(storageKey, 'dismissed');
        } catch (_) { /* Storage may be disabled; the dialog can still be closed. */ }
    };
    const closePopup = () => {
        if (popup.open && typeof popup.close === 'function') popup.close();
        else popup.removeAttribute('open');
        rememberDismissal();
    };
    const showPopup = () => {
        if (document.hidden || wasDismissed()) return;
        if (typeof popup.showModal === 'function') popup.showModal();
        else popup.setAttribute('open', '');
    };

    closeButton?.addEventListener('click', closePopup);
    popup.addEventListener('click', (event) => { if (event.target === popup) closePopup(); });
    popup.addEventListener('close', rememberDismissal);
    const delay = Math.max(0, Math.min(Number(popup.dataset.delay) || 0, 10000));
    window.setTimeout(() => {
        if (document.hidden) {
            document.addEventListener('visibilitychange', function waitForVisible() {
                if (!document.hidden) {
                    document.removeEventListener('visibilitychange', waitForVisible);
                    showPopup();
                }
            });
        } else {
            showPopup();
        }
    }, delay);
})();
