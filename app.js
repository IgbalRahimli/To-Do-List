document.addEventListener("DOMContentLoaded", function () {
    const selects = document.querySelectorAll(".js-auto-submit");
    selects.forEach(function (select) {
        select.addEventListener("change", function () {
            if (select.form) {
                select.form.submit();
            }
        });
    });

    const descCells = document.querySelectorAll(".col-desc");
    descCells.forEach(function (cell) {
        cell.addEventListener("click", function () {
            cell.classList.toggle("is-expanded");
        });
    });

    if (typeof window.reportData !== "undefined" && typeof Chart !== "undefined") {
        const statusColors = {
            "Not started :)": "#9e9e9e",
            "Working in it ...": "#2563eb",
            "Finished (Finally)": "#16a34a",
            "Canceled X_X": "#dc2626"
        };

        const priorityColors = {
            "VERY HIGH": "#b91c1c",
            "High": "#ea580c",
            "Medium": "#d97706",
            "Low": "#2563eb",
            "very low": "#64748b"
        };

        const categoryPalette = ["#2563eb", "#7c3aed", "#0d9488", "#ea580c", "#db2777", "#4f46e5"];

        function getColors(labels, colorMap, fallbackPalette) {
            return labels.map(function (label, index) {
                if (colorMap && colorMap[label]) {
                    return colorMap[label];
                }
                return fallbackPalette[index % fallbackPalette.length];
            });
        }

        function buildChart(canvasId, items, chartType, colorMap) {
            const canvas = document.getElementById(canvasId);
            if (!canvas) {
                return;
            }
            const labels = items.map(function (item) { return item.label; });
            const values = items.map(function (item) { return Number(item.total); });
            const colors = getColors(labels, colorMap, categoryPalette);

            new Chart(canvas, {
                type: chartType,
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Tasks",
                        data: values,
                        backgroundColor: colors,
                        borderColor: "#ffffff",
                        borderWidth: 1
                    }]
                },
                options: {
                    animation: false,
                    responsive: true,
                    plugins: {
                        legend: {
                            position: "bottom",
                            display: chartType === "doughnut"
                        }
                    },
                    scales: chartType === "bar" ? {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    } : {}
                }
            });
        }

        buildChart("statusChart", window.reportData.status, "doughnut", statusColors);
        buildChart("priorityChart", window.reportData.priority, "bar", priorityColors);
        buildChart("categoryChart", window.reportData.category, "bar", null);
    }
});