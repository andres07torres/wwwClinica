import { Controller } from '@hotwired/stimulus';
import Chart from 'chart.js/auto';

export default class extends Controller {
    static values = {
        data: Object,
    };

    connect() {
        this.charts = [];
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : '#e2e8f0';
        const tickColor = isDark ? '#94a3b8' : '#64748b';
        const data = this.dataValue || {};

        this.renderAppointmentChart(data.appointmentStatus || {}, gridColor, tickColor);
        this.renderHceDonut(data.hceSignoff || {}, isDark);
        this.renderTriageChart(data.triage || {}, gridColor, tickColor);
        this.renderPaymentPie(data.paymentMethods || {}, tickColor);
    }

    disconnect() {
        this.charts.forEach((chart) => chart.destroy());
        this.charts = [];
    }

    renderAppointmentChart(counts, gridColor, tickColor) {
        const canvas = this.element.querySelector('#chartAppointmentsStatus');
        if (!canvas) {
            return;
        }

        const labels = Object.keys(counts);
        const values = Object.values(counts);

        this.charts.push(new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: ['#0c2d48', '#2563eb', '#f59e0b', '#10b981', '#64748b'],
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 38,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: tickColor } },
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0, color: tickColor },
                        grid: { color: gridColor },
                    },
                },
            },
        }));
    }

    renderHceDonut(counts, isDark) {
        const canvas = this.element.querySelector('#chartHceSignoff');
        if (!canvas) {
            return;
        }

        const signed = Number(counts.Firmadas || 0);
        const pending = Number(counts.Pendientes || 0);
        const hasData = signed + pending > 0;

        this.charts.push(new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: ['Firmadas', 'Pendientes'],
                datasets: [{
                    data: hasData ? [signed, pending] : [1, 0],
                    backgroundColor: hasData
                        ? ['#10b981', '#f59e0b']
                        : [isDark ? '#334155' : '#e2e8f0', 'transparent'],
                    borderWidth: 2,
                    borderColor: isDark ? '#0f172a' : '#ffffff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: { legend: { display: false } },
            },
        }));
    }

    renderTriageChart(counts, gridColor, tickColor) {
        const canvas = this.element.querySelector('#chartTriagePriority');
        if (!canvas) {
            return;
        }

        this.charts.push(new Chart(canvas, {
            type: 'bar',
            data: {
                labels: Object.keys(counts),
                datasets: [{
                    data: Object.values(counts),
                    backgroundColor: ['#ef4444', '#f59e0b', '#3b82f6', '#10b981', '#0ea5e9'],
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 22,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0, color: tickColor },
                        grid: { color: gridColor },
                    },
                    y: { grid: { display: false }, ticks: { color: tickColor } },
                },
            },
        }));
    }

    renderPaymentPie(counts, tickColor) {
        const canvas = this.element.querySelector('#chartPaymentMethods');
        if (!canvas) {
            return;
        }

        const labels = Object.keys(counts);
        const values = Object.values(counts);
        const total = values.reduce((acc, v) => acc + Number(v), 0);

        this.charts.push(new Chart(canvas, {
            type: 'pie',
            data: {
                labels: total > 0 ? labels : ['Sin cobros aún'],
                datasets: [{
                    data: total > 0 ? values : [1],
                    backgroundColor: total > 0
                        ? ['#0c2d48', '#0284c7', '#0d9488', '#f59e0b', '#8b5cf6']
                        : ['#cbd5e1'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            color: tickColor,
                            boxWidth: 12,
                            padding: 12,
                            font: { size: 11 },
                        },
                    },
                },
            },
        }));
    }
}
