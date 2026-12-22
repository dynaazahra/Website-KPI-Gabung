                                }
                            },

                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.dataset.label + ': ' +
                                            Number(context.raw).toFixed(2);
                                    }
                                }
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            /* 2. GRAFIK PERTUMBUHAN RATA-RATA SEMESTER */

            const canvasTren = document.getElementById('chartTrenSemester');

            if (
                canvasTren &&
                semesterLabels.length > 0 &&
                nilaiRataRata.length > 0
            ) {
                new Chart(canvasTren, {
                    type: 'line',

                    data: {
                        labels: semesterLabels,

                        datasets: [
                            {
                                label: 'Rata-rata ML dan KPI',
                                data: nilaiRataRata,
                                borderColor: '#078bd0',
                                backgroundColor: 'rgba(7, 139, 208, 0.12)',
                                fill: true,
                                tension: 0.3,
                                pointRadius: 5,
                                pointHoverRadius: 7,
                                pointBackgroundColor: '#078bd0',
                                borderWidth: 3
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 18,
                                    font: { size: 11 }
                                }
                            },

                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return 'Rata-rata: ' +
                                            Number(context.raw).toFixed(2);
                                    }
                                }
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

        });
    </script>

</body>
</html>