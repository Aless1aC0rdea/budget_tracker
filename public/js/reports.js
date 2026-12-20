/*
 * Graficele paginii Rapoarte (spec 3.8):
 *  - grafic circular: cheltuielile lunii pe categorii;
 *  - grafic cu bare: venituri și cheltuieli pe ultimele 6 luni, încheiate cu luna aleasă.
 * Datele vin din window.reportData (scris de resources/views/reports/index.blade.php).
 */
document.addEventListener('DOMContentLoaded', function () {
    var data = window.reportData;
    if (!data || typeof Chart === 'undefined') return;

    // Formatul sumelor după limbă (spec 3.10): 1.250,50 lei / RON 1,250.50
    function money(value) {
        if (data.locale === 'en') {
            return 'RON ' + value.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
        return value.toLocaleString('ro-RO', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' lei';
    }

    var palette = ['#0f6b57', '#d39a17', '#b4372f', '#3a7bd5', '#7b5ea7', '#2e8b57', '#c46d2b', '#5d6b65', '#1b9aaa', '#9c3d6b'];

    new Chart(document.getElementById('pie-chart'), {
        type: 'pie',
        data: {
            labels: data.pie.labels,
            datasets: [{ data: data.pie.values, backgroundColor: palette, borderColor: '#ffffff', borderWidth: 2 }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: function (ctx) { return ctx.label + ': ' + money(ctx.parsed); } } },
            },
        },
    });

    new Chart(document.getElementById('bar-chart'), {
        type: 'bar',
        data: {
            labels: data.bars.labels,
            datasets: [
                { label: data.bars.incomeLabel, data: data.bars.income, backgroundColor: '#17784f' },
                { label: data.bars.expenseLabel, data: data.bars.expense, backgroundColor: '#b4372f' },
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return money(v); } } } },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { callbacks: { label: function (ctx) { return ctx.dataset.label + ': ' + money(ctx.parsed.y); } } },
            },
        },
    });
});
