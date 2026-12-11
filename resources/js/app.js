import 'bootstrap-icons/font/bootstrap-icons.css';
import './dashboard.js';
import { initLineItems } from './core/line-items.js';
import Alpine from  'alpinejs';
import collapse from '@alpinejs/collapse';

document.querySelectorAll('[data-line-items]').forEach(initLineItems);

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();
