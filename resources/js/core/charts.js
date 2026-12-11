import Chart from 'chart.js/auto';
import { rupiahSingkat } from './format.js';

const MERAH = '#e53935';
const KUNING = '#fbc02d';

export function cashflowChart(canvas, { labels, income, expense }) {
    return new Chart(canvas, {
        type: 'line',
        data: {
            labels,
            datasets: [
                { label: 'Pemasukan', data: income, borderColor: MERAH, backgroundColor: MERAH, tension: 0.4, pointRadius: 4 },
                { label: 'Pengeluaran', data: expense, borderColor: KUNING, backgroundColor: KUNING, tension: 0.4, pointRadius: 4 },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { ticks: { callback: (v) => rupiahSingkat(v) }, grid: { color: '#f3f4f6' } },
            },
        },
    });
}
