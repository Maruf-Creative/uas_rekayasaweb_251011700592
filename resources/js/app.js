import './bootstrap';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';
import { initDashboardApiWidget } from './dashboard-api';

window.bootstrap = bootstrap;
window.Chart = Chart;

document.addEventListener('DOMContentLoaded', () => {
    const widget = document.querySelector('[data-api-dashboard]');
    if (widget) {
        initDashboardApiWidget(widget);
    }
});
