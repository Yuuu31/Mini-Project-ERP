import { reveal, countUp } from './core/motion.js';
import { cashflowChart } from './core/charts.js';

reveal();
document.querySelectorAll('[data-count]').forEach(countUp);

const canvas = document.getElementById('cashflow-chart');
const data = JSON.parse(document.getElementById('dashboard-data')?.textContent || '{}');

if (canvas && data.cashflow) {
    cashflowChart(canvas, data.cashflow);
}
