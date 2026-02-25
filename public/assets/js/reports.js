document.addEventListener('DOMContentLoaded', function () {

    // ===== SALES BAR CHART =====
    if (typeof salesLabels !== 'undefined') {
        const bar = document.getElementById('salesBarChart');
        if (bar) {
            new Chart(bar, {
                type: 'bar',
                data: {
                    labels: salesLabels,
                    datasets: [{
                        label: 'Sales',
            data: salesData,
            backgroundColor: '#0895ab',

            // 🔥 BAR THICKNESS CONTROL
            barThickness: 16,        // 👈 exact bar width
            maxBarThickness: 20,
            borderRadius: 6
                    }]
                },
               options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        y: { grid: { color: '#f3f4f6' } },
        x: { grid: { display: false } }
    }
}


            });
        }
    }

    // ===== REVENUE CIRCULAR =====
const revenue = document.getElementById('revenueChart');
if (revenue) {
    new Chart(revenue, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [45000, 55000], // earned vs remaining
                backgroundColor: ['#0895ab', '#fdecd8'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '75%',
            plugins: {
                legend: { display: false }
            }
        }
    });
}


    // ===== TARGET CIRCULAR =====
    const target = document.getElementById('targetChart');
    if (target) {
        new Chart(target, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [69, 31],
                    backgroundColor: ['#0895ab', '#fdecd8'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '70%',
                plugins: { legend: { display: false } }
            }
        });
    }

    // ===== MONTHLY LINE =====
    const line = document.getElementById('monthlyLineChart');
    if (line) {
        new Chart(line, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    data: monthlyData,
                    borderColor: '#f97316',
                    tension: 0.4,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

});
