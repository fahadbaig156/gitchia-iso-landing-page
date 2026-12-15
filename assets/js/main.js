/* Gitchia Institute – landing page interactions */
(() => {
    'use strict';

    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];

    /* ---------- Inertia smooth scrolling (mouse wheel + in-page links) ----------
       Runs on requestAnimationFrame, so it follows the display's refresh rate (60/120/144 Hz);
       easing is time-based so the feel is identical at every frame rate.
       Touch devices keep native scrolling; reduced-motion users get plain scrolling. */
    const smooth = (() => {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
        const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
        const enabled = () => !reduce.matches && finePointer.matches;
        const root = document.documentElement;
        const LERP = 0.1;                       // fraction of the remaining distance per 60 Hz frame
        let target = window.scrollY, current = target, last = 0, raf = 0, lastSet = target, tween = null;

        const maxScroll = () => root.scrollHeight - window.innerHeight;
        const clamp = v => Math.max(0, Math.min(v, maxScroll()));
        const stop = () => { cancelAnimationFrame(raf); raf = 0; tween = null; root.style.scrollBehavior = ''; };

        const frame = now => {
            const dt = last ? Math.min(now - last, 64) : 16.67;
            last = now;
            if (tween) {                        // link jumps: fixed-duration ease-in-out, however far
                const k = Math.min((now - (tween.t0 ??= now)) / tween.dur, 1);
                current = tween.from + (target - tween.from) * (k < .5 ? 4 * k * k * k : 1 - Math.pow(-2 * k + 2, 3) / 2);
                if (k === 1) current = target;
            } else {
                current += (target - current) * (1 - Math.pow(1 - LERP, dt / 16.67));
            }
            if (Math.abs(target - current) < 0.5) current = target;
            lastSet = Math.round(current * 100) / 100;
            window.scrollTo(0, lastSet);
            if (current === target) { stop(); return; }
            raf = requestAnimationFrame(frame);
        };
        const start = () => {
            if (raf) return;
            root.style.scrollBehavior = 'auto';  // let scrollTo jump each frame; the easing is ours
            last = 0;
            raf = requestAnimationFrame(frame);
        };
        const scrollTo = y => {
            current = window.scrollY;
            target = clamp(y);
            tween = { from: current, t0: null, dur: Math.min(1100, Math.max(550, Math.abs(target - current) * 0.18)) };
            start();
        };

        // an inner element that can still scroll this way should get the wheel itself
        const innerScroller = (el, dy) => {
            for (; el && el !== document.body && el !== root; el = el.parentElement) {
                const oy = getComputedStyle(el).overflowY;
                if ((oy === 'auto' || oy === 'scroll') && el.scrollHeight > el.clientHeight) {
                    if ((dy > 0 && el.scrollTop + el.clientHeight < el.scrollHeight - 1) || (dy < 0 && el.scrollTop > 0)) return true;
                }
            }
            return false;
        };

        window.addEventListener('wheel', e => {
            if (root.classList.contains('modal-open')) { e.preventDefault(); return; }   // page stays still behind the video popup
            if (!enabled() || e.ctrlKey || e.defaultPrevented) return;
            let dy = e.deltaY;
            if (e.deltaMode === 1) dy *= 40; else if (e.deltaMode === 2) dy *= window.innerHeight;
            if (!dy || Math.abs(e.deltaX) > Math.abs(dy) || innerScroller(e.target, dy)) return;
            e.preventDefault();
            if (!raf) current = target = window.scrollY;
            if (tween) { tween = null; target = current; }   // wheel takes over a running link jump
            target = clamp(target + dy);
            start();
        }, { passive: false });

        // keyboard, scrollbar drag, find-in-page etc.: if something else moved the page, hand control back
        window.addEventListener('scroll', () => {
            if (raf && Math.abs(window.scrollY - lastSet) > 2) stop();
            if (!raf) target = current = window.scrollY;
        }, { passive: true });
        window.addEventListener('resize', () => { target = clamp(target); }, { passive: true });

        return { scrollTo, enabled };
    })();

    // in-page links (#about, #inquiry …) glide with the same easing
    document.addEventListener('click', e => {
        const a = e.target.closest('a[href^="#"]');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey) return;
        const id = a.getAttribute('href');
        if (id.length < 2 || !smooth.enabled()) return;
        const el = document.getElementById(id.slice(1));
        if (!el) return;
        e.preventDefault();
        smooth.scrollTo(el.getBoundingClientRect().top + window.scrollY);
        history.pushState(null, '', id);
    });

    /* ---------- Video popup (Gitchia YouTube video, no redirect) ---------- */
    const modal = $('#videoModal');
    if (modal && typeof modal.showModal === 'function') {
        const frame = $('#videoFrame');
        let opener = null;
        const close = () => modal.open && modal.close();
        modal.addEventListener('close', () => {
            frame.innerHTML = '';                               // removing the iframe stops the video
            document.documentElement.classList.remove('modal-open');
            opener?.focus();
        });
        $$('[data-video]').forEach(btn => btn.addEventListener('click', e => {
            e.preventDefault();
            opener = btn;
            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(btn.dataset.video)}?autoplay=1&rel=0&modestbranding=1&playsinline=1`;
            iframe.title = 'Gitchia Institute of Global Certification video';
            iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
            iframe.allowFullscreen = true;
            frame.replaceChildren(iframe);                       // removing it on close stops the video
            document.documentElement.classList.add('modal-open');
            modal.showModal();
            $('#videoClose').focus();
        }));
        $('#videoClose').addEventListener('click', close);
        modal.addEventListener('click', e => { if (e.target === modal) close(); });   // click outside the video
    }

    /* ---------- Reveal on scroll ---------- */
    const revealer = new IntersectionObserver((entries, obs) => {
        entries.forEach(en => {
            if (en.isIntersecting) {
                en.target.classList.add('visible');
                obs.unobserve(en.target);
            }
        });
    }, { threshold: 0.12 });
    $$('.reveal').forEach(el => revealer.observe(el));

    /* ---------- Counters ---------- */
    const counter = new IntersectionObserver((entries, obs) => {
        entries.forEach(en => {
            if (!en.isIntersecting) return;
            const el = en.target;
            const target = parseInt(el.dataset.target, 10) || 0;
            const start = performance.now();
            const tick = now => {
                const p = Math.min((now - start) / 1400, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
            obs.unobserve(el);
        });
    }, { threshold: 0.6 });
    $$('.counter').forEach(el => counter.observe(el));


    /* ---------- Inquiry form: client validation + AJAX submit ---------- */
    const form = $('#inquiryForm');
    const alertBox = $('#formAlert');
    const submitBtn = $('#submitBtn');

    // Phone country: dial code + digit count per country (same rules as the PHP side)
    const countrySel = $('#phoneCountry');
    const country = () => {
        const o = countrySel.selectedOptions[0];
        return { code: o.value, name: o.dataset.name, dial: o.dataset.dial, min: +o.dataset.min, max: +o.dataset.max };
    };
    const nationalDigits = (v, c) => {
        const raw = v.trim();
        let d = raw.replace(/\D/g, '');
        const intl = raw.startsWith('+') || d.startsWith('00');
        if (d.startsWith('00')) d = d.slice(2);
        if (intl && d.startsWith(c.dial)) d = d.slice(c.dial.length);
        if (c.code !== 'IT' && d.startsWith('0')) d = d.slice(1);
        return d;
    };
    const syncCountry = () => {
        const c = country();
        $('#phoneDial').textContent = '+' + c.dial;
        $('#phoneHint').textContent = `${c.name}: ${c.min === c.max ? c.min : c.min + '–' + c.max} digits`;
    };

    const rules = {
        full_name: v => !v ? 'Full name is required.'
            : (v.length < 3 ? 'Name must be at least 3 characters.'
            : (!/^[\p{L}\s.'-]+$/u.test(v) ? 'Name may only contain letters, spaces, dots, apostrophes and hyphens.' : '')),
        email: v => !v ? 'Email address is required.'
            : (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? 'Please enter a valid email address.' : ''),
        phone: v => {
            const c = country();
            if (!v) return 'Phone number is required.';
            if (!/^\+?[0-9\s\-()]+$/.test(v)) return 'Phone number may only contain digits.';
            const n = nationalDigits(v, c).length;
            if (n < c.min || n > c.max) {
                const need = c.min === c.max ? `${c.min} digits` : `${c.min}–${c.max} digits`;
                return `${c.name} numbers must be ${need} after +${c.dial} (you entered ${n}).`;
            }
            return '';
        },
        message: v => !v ? 'Message is required.'
            : (v.length < 10 ? 'Please write at least 10 characters.' : ''),
    };

    const setError = (name, msg) => {
        const input = form.elements[name];
        if (!input) return;
        const field = input.closest('.field');
        let small = $('.field-error', field);
        if (msg) {
            if (!small) {
                small = document.createElement('small');
                small.className = 'field-error';
                field.appendChild(small);
            }
            small.textContent = msg;
            field.classList.add('invalid');
        } else {
            small?.remove();
            field.classList.remove('invalid');
        }
    };

    const showAlert = (type, msg) => {
        alertBox.className = `form-alert ${type} show`;
        alertBox.innerHTML = `<i class="fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'}"></i> `;
        alertBox.appendChild(document.createTextNode(msg));
    };

    countrySel.addEventListener('change', () => {
        syncCountry();
        const v = form.elements.phone.value.trim();
        if (v) setError('phone', rules.phone(v));
    });

    // mark server-side errors (non-JS fallback) as invalid
    $$('.field-error', form).forEach(s => s.closest('.field').classList.add('invalid'));

    Object.keys(rules).forEach(name => {
        const input = form.elements[name];
        input.addEventListener('blur', () => setError(name, rules[name](input.value.trim())));
        input.addEventListener('input', () => {
            if (input.closest('.field').classList.contains('invalid')) setError(name, rules[name](input.value.trim()));
        });
    });

    form.addEventListener('submit', async e => {
        e.preventDefault();
        let firstInvalid = null;
        Object.keys(rules).forEach(name => {
            const msg = rules[name](form.elements[name].value.trim());
            setError(name, msg);
            if (msg && !firstInvalid) firstInvalid = form.elements[name];
        });
        if (firstInvalid) {
            showAlert('error', 'Please correct the highlighted fields.');
            firstInvalid.focus();
            return;
        }

        submitBtn.disabled = true;
        const label = $('span', submitBtn);
        label.textContent = 'Sending...';

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (data.success) {
                form.reset();
                syncCountry();
                $$('.field', form).forEach(f => f.classList.remove('invalid'));
                showAlert('success', data.message);
            } else {
                Object.entries(data.errors || {}).forEach(([k, v]) => setError(k, v));
                showAlert('error', data.message || 'Something went wrong.');
            }
        } catch {
            showAlert('error', 'Network error. Please try again or contact us by phone.');
        } finally {
            submitBtn.disabled = false;
            label.textContent = 'Send Inquiry';
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
})();
