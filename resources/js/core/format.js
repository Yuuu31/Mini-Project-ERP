const rupiahFmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });

export const rupiah = (n) => rupiahFmt.format(n);
export const angka = (n) => Math.round(n).toLocaleString('id-ID');

// Untuk sumbu grafik: 1.2B, 800M, 400K
export function rupiahSingkat(n) {
    if (n >= 1e9) return `IDR ${(n / 1e9).toFixed(1)}B`;
    if (n >= 1e6) return `IDR ${(n / 1e6).toFixed(0)}M`;
    if (n >= 1e3) return `IDR ${(n / 1e3).toFixed(0)}K`;
    return `IDR ${n}`;
}
