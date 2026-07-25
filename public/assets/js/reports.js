document.addEventListener('DOMContentLoaded', function () {
    const teal = '#0895ab';
    const orange = '#f97316';
    const soft = '#fdecd8';

    const salesBar = document.getElementById('salesBarChart');
    if (salesBar && typeof Chart !== 'undefined') {
        new Chart(salesBar, {
            type: 'bar',
            data: {
                labels: window.salesLabels || [],
                datasets: [{
                    label: 'Revenue',
                    data: window.salesData || [],
                    backgroundColor: teal,
                    barThickness: 18,
                    maxBarThickness: 24,
                    borderRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f3f4f6' }, ticks: { callback: value => '₹' + Number(value).toLocaleString('en-IN') } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    const target = document.getElementById('targetChart');
    if (target && typeof Chart !== 'undefined') {
        const achieved = Number(window.targetPercent || 0);
        new Chart(target, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [achieved, Math.max(0, 100 - achieved)],
                    backgroundColor: [teal, soft],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '70%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });
    }

    const revenue = document.getElementById('revenueChart');
    if (revenue && typeof Chart !== 'undefined') {
        const earned = Number(window.currentMonthRevenue || 0);
        const targetValue = Math.max(Number(window.salesTarget || 0), earned, 1);
        new Chart(revenue, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [earned, Math.max(0, targetValue - earned)],
                    backgroundColor: [teal, soft],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '75%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });
    }

    const monthlyLine = document.getElementById('monthlyLineChart');
    if (monthlyLine && typeof Chart !== 'undefined') {
        new Chart(monthlyLine, {
            type: 'line',
            data: {
                labels: window.monthlyLabels || [],
                datasets: [{
                    data: window.monthlyData || [],
                    borderColor: orange,
                    backgroundColor: 'rgba(249, 115, 22, 0.12)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: orange
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
