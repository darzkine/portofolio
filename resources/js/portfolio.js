window.__portfolioReady = true;
document.documentElement.classList.add('js');

const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function safe(fn) {
    try { fn(); } catch (e) { /* satu modul gagal tidak boleh mematikan yang lain */ }
}

/* ---------- Filter proyek ---------- */
function initProjectFilter() {
    const cards = $$('[data-project]');
    if (!cards.length) return null;

    const catBtns = $$('[data-category-filter]');
    const stackBtns = $$('[data-stack-filter]');
    const search = $('[data-search]');
    const results = $('[data-results]');
    const empty = $('[data-empty]');
    const resets = $$('[data-reset]');
    const resetMain = resets[0] || null;
    const state = { category: 'all', stack: null, query: '' };

    const apply = () => {
        const q = state.query.trim().toLowerCase();
        let shown = 0;
        cards.forEach((card) => {
            const okCat = state.category === 'all' || card.dataset.categories.split(' ').includes(state.category);
            const okStack = !state.stack || card.dataset.stack.split(' ').includes(state.stack);
            const okText = !q || card.dataset.text.includes(q);
            const visible = okCat && okStack && okText;
            card.hidden = !visible;
            if (visible) shown++;
        });
        catBtns.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.categoryFilter === state.category)));
        stackBtns.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.stackFilter === state.stack)));
        if (results) results.textContent = `Menampilkan ${shown} dari ${cards.length} proyek`;
        if (empty) empty.hidden = shown !== 0;
        if (resetMain) resetMain.disabled = state.category === 'all' && !state.stack && !state.query.trim();
        if (search && search.value !== state.query) search.value = state.query;
    };

    const reset = () => { state.category = 'all'; state.stack = null; state.query = ''; apply(); };

    catBtns.forEach((b) => b.addEventListener('click', () => { state.category = b.dataset.categoryFilter; apply(); }));
    stackBtns.forEach((b) => b.addEventListener('click', () => {
        state.stack = state.stack === b.dataset.stackFilter ? null : b.dataset.stackFilter;
        apply();
    }));
    resets.forEach((b) => b.addEventListener('click', reset));

    if (search) {
        let t;
        search.addEventListener('input', () => {
            clearTimeout(t);
            t = setTimeout(() => { state.query = search.value; apply(); }, 120);
        });
    }

    apply();

    return {
        fromHero(type, value) {
            if (type === 'category') { state.category = value; state.stack = null; }
            else { state.stack = value; state.category = 'all'; }
            state.query = '';
            apply();
        },
    };
}

/* ---------- Chip hero ---------- */
function initHeroChips(filter) {
    $$('[data-hero-filter]').forEach((chip) => {
        chip.addEventListener('click', () => {
            if (!filter) return;
            filter.fromHero(chip.dataset.type, chip.dataset.value);
            const target = $('#proyek');
            if (target) target.scrollIntoView({ behavior: reduced() ? 'auto' : 'smooth', block: 'start' });
            const h2 = $('#proyek-judul');
            if (h2) h2.focus({ preventScroll: true });
        });
    });
}

/* ---------- Filter riwayat ---------- */
function initTimeline() {
    const btns = $$('[data-timeline-filter]');
    const items = $$('[data-timeline-item]');
    if (!btns.length || !items.length) return;

    btns.forEach((btn) => btn.addEventListener('click', () => {
        const type = btn.dataset.timelineFilter;
        btns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
        let n = 0;
        items.forEach((item) => {
            const match = type === 'all' || item.dataset.type === type;
            item.hidden = !match;
            if (match && !reduced()) {
                item.animate(
                    [{ opacity: 0, transform: 'translateY(8px)' }, { opacity: 1, transform: 'none' }],
                    { duration: 350, delay: n * 50, easing: 'cubic-bezier(.2,.7,.2,1)', fill: 'backwards' },
                );
                n++;
            }
        });
    }));
}

/* ---------- Scroll reveal ---------- */
function initReveal() {
    const els = $$('.fade-up');
    if (!els.length) return;

    const showAll = () => els.forEach((el) => el.classList.add('is-visible'));
    if (reduced() || !('IntersectionObserver' in window)) { showAll(); return; }

    els.forEach((el) => {
        if (el.dataset.delay) { el.style.setProperty('--d', `${el.dataset.delay}ms`); return; }
        const sibs = Array.from(el.parentElement.children).filter((c) => c.classList.contains('fade-up'));
        el.style.setProperty('--d', `${(sibs.indexOf(el) % 4) * 70}ms`);
    });

    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
    els.forEach((el) => io.observe(el));
}

/* ---------- Navbar dan menu seluler ---------- */
function initNavbar() {
    const bar = $('[data-nav]');
    const toggle = $('[data-menu-toggle]');
    const menu = $('[data-menu]');
    const header = $('header');

    if (bar) {
        const onScroll = () => bar.dataset.scrolled = String(window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }
    if (!toggle || !menu) return;

    const iconOpen = $('[data-icon-open]', toggle);
    const iconClose = $('[data-icon-close]', toggle);

    const setOpen = (open, returnFocus = false) => {
        menu.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        if (iconOpen) iconOpen.classList.toggle('hidden', open);
        if (iconClose) iconClose.classList.toggle('hidden', !open);
        if (open) { const first = $('a', menu); if (first) first.focus(); }
        else if (returnFocus) toggle.focus();
    };
    const isOpen = () => !menu.hidden;

    toggle.addEventListener('click', () => setOpen(!isOpen()));
    $$('a', menu).forEach((a) => a.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && isOpen()) setOpen(false, true); });
    document.addEventListener('click', (e) => { if (isOpen() && header && !header.contains(e.target)) setOpen(false); });
    if (header) header.addEventListener('focusout', (e) => {
        if (isOpen() && e.relatedTarget && !header.contains(e.relatedTarget)) setOpen(false);
    });
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (e) => { if (e.matches && isOpen()) setOpen(false); });
}

/* ---------- Scrollspy ---------- */
function initScrollspy() {
    const sections = $$('[data-section]');
    const links = $$('[data-nav-link]');
    if (!sections.length || !links.length || !('IntersectionObserver' in window)) return;

    const setActive = (id) => {
        links.forEach((l) => {
            if (id && l.getAttribute('href').endsWith(`#${id}`)) l.setAttribute('aria-current', 'location');
            else l.removeAttribute('aria-current');
        });
    };
    const first = sections[0];
    const update = (id) => {
        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) { setActive('kontak'); return; }
        if (first.getBoundingClientRect().top > window.innerHeight * 0.35) { setActive(null); return; }
        if (id) setActive(id);
    };

    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => { if (e.isIntersecting) update(e.target.id); });
    }, { rootMargin: '-35% 0px -55% 0px' });
    sections.forEach((s) => io.observe(s));
    window.addEventListener('scroll', () => update(null), { passive: true });
}

/* ---------- Jam WIB ---------- */
function initClock() {
    const el = $('[data-wib-clock]');
    if (!el) return;
    const fmt = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Jakarta' });
    const tick = () => { el.textContent = `Waktu setempat ${fmt.format(new Date())}`; };
    tick();
    el.hidden = false;
    setInterval(tick, 30000);
}

let filter = null;
safe(() => { filter = initProjectFilter(); });
safe(() => initHeroChips(filter));
safe(initTimeline);
safe(initReveal);
safe(initNavbar);
safe(initScrollspy);
safe(initClock);
