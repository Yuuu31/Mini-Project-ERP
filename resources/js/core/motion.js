import { animate, stagger } from 'motion';
import { angka, rupiah } from './format.js';

// Elemen dengan data-reveal muncul bertahap
export function reveal(selector = '[data-reveal]') {
    const els = document.querySelectorAll(selector);
    if (!els.length) return;

    animate(els, { opacity: [0, 1], y: [16, 0] }, { duration: 0.5, delay: stagger(0.08) });
}

// Angka naik dari 0 ke nilai akhir (data-count dan data-format)
export function countUp(el) {
    const to = Number(el.dataset.count);
    const fmt = el.dataset.format === 'rupiah' ? rupiah : angka;

    animate(0, to, {
        duration: 1.2,
        onUpdate: (v) => (el.textContent = fmt(v)),
    });
}
