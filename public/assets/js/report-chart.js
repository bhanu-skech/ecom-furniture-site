const ctx = document.getElementById('reportChart');

if (ctx) {
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [72, 28],
                backgroundColor: ['#0895ab', '#fdecd8'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {
                legend: { display: false }
            }
        }
    });
}
