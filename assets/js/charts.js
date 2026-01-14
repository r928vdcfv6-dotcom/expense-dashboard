/* ---------------- PIE CHART (Category Wise Amount) ---------------- */

fetch("charts.php")
.then(res => res.json())
.then(data => {
    const labels = data.map(i => i.category);
    const values = data.map(i => i.total);

    new Chart(document.getElementById("categoryChart"), {
        type: "pie",
        data: {
            labels: labels,
            datasets: [{
                data: values
            }]
        }
    });
});


/* ---------------- BAR CHART (Monthly Claims & Amount) ---------------- */

fetch("trends_chart.php")
.then(res => res.json())
.then(data => {
    const labels = data.map(i => i.month);
    const claims = data.map(i => i.total_claims);
    const amounts = data.map(i => i.total_amount);

    new Chart(document.getElementById("trendChart"), {
        type: "bar",
        data: {
            labels: labels,
            datasets: [
                {
                    label: "Number of Claims",
                    data: claims
                },
                {
                    label: "Total Amount (£)",
                    data: amounts
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});