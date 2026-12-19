(function () {
    'use strict';
    const root = document.getElementById('heroPromo');
    if (!root) return;

    let slides;
    try { slides = JSON.parse(root.dataset.slides || '[]'); } catch (e) { return; }
    if (slides.length < 2) return;

    const content   = document.getElementById('heroContent');
    const badge     = document.getElementById('heroBadge');
    const title     = document.getElementById('heroTitle');
    const text      = document.getElementById('heroText');
    const tint      = document.getElementById('heroTint');
    const dots      = document.getElementById('heroDots');
    const bdA       = document.getElementById('bdA');
    const bdB       = document.getElementById('bdB');
    const slideEls  = root.querySelectorAll('.hero-slide');

    let current = 0, useA = true, busy = false, timer;

    slides.forEach(function (_, i) {
        const dot = document.createElement('button');
        dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
        dot.addEventListener('click', function () { if (i !== current) go(i); });
        dots.appendChild(dot);
    });

    function go(i) {
        if (busy) return;
        busy = true;
        current = i;
        const s = slides[i];

        slideEls.forEach(function (el, idx) { el.classList.toggle('active', idx === i); });

        const incoming = useA ? bdB : bdA;
        const outgoing = useA ? bdA : bdB;
        incoming.src = s.img;
        const finish = function () {
            incoming.classList.add('active');
            outgoing.classList.remove('active');
            useA = !useA;
        };
        if (incoming.complete) finish(); else incoming.onload = finish;

        tint.style.background = s.tint;
        content.classList.add('fading');

        setTimeout(function () {
            badge.innerHTML = '<i class="fas ' + s.badgeIcon + '"></i> ' + s.badgeText;
            title.textContent = s.title;
            text.textContent = s.text;
            const btn = document.getElementById('heroStartBtn');
            if (btn) btn.dataset.url = s.url;
            content.classList.remove('fading');
        }, 280);

        dots.querySelectorAll('.hero-dot').forEach(function (d, idx) {
            d.classList.toggle('active', idx === i);
        });

        setTimeout(function () { busy = false; }, 650);
    }

    function start() { timer = setInterval(function () { go((current + 1) % slides.length); }, 6000); }

    root.addEventListener('mouseenter', function () { clearInterval(timer); });
    root.addEventListener('mouseleave', start);
    start();

    const startBtn = document.getElementById('heroStartBtn');
    if (startBtn) {
        startBtn.addEventListener('click', function () { window.location.href = this.dataset.url; });
    }
})();