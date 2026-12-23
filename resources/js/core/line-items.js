// Baris dinamis Satu fungsi untuk semua form (dipakai komponen item-rows).
// Elemen Wajib: [data-line-items] berisi [data-rows], [data-add], dan <template>.
// Form baru mulai dengan satu baris kosong. Form ubah melanjutkan dari baris yang sudah ada.

export function initLineItems(root) {
    const tpl = root.querySelector('template');
    const rows = root.querySelector('[data-rows]');
    const addBtn = root.querySelector('[data-add]');
    let index = rows.querySelectorAll('[data-row]').length;

    if (!tpl || !rows || !addBtn) return;

    const tambah = () => {
        const wrap = document.createElement('div');
        wrap.innerHTML = tpl.innerHTML.replaceAll('__INDEX__', String(index++)).trim();
        rows.appendChild(wrap.firstElementChild);
    };

    addBtn.addEventListener('click', tambah);

    rows.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-remove]');
        if (btn) btn.closest('[data-row]').remove();
    });

    if (index === 0) tambah();
}
