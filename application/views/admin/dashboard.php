<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<link rel="stylesheet" href="<?= base_url('assets/css/dashboard.css') ?>">
<div class="main">
    <div class="content">

        <!-- CARD ATAS -->
        <div class="card-container">
            <div class="card blue">
                <p>Total Peserta</p>
                <h2><?= number_format($total_peserta); ?></h2>
            </div>

            <div class="card teal">
                <p>Status Pegawai</p>
                <h2><?= number_format($pns); ?> / <?= number_format($pppk); ?></h2>
            </div>

            <div class="card dark">
                <p>Total Kegiatan</p>
                <h2><?= number_format($kegiatan); ?></h2>
            </div>
        </div>

        <!-- CHART 3 BIJI -->
        <div class="chart-grid">

            <div class="chart-box">
                <h4>Status</h4>
                <canvas id="chart1"></canvas>
            </div>

            <div class="chart-box">
                <h4>Asal Peserta</h4>
                <canvas id="chart2"></canvas>
            </div>

            <div class="chart-box">
                <h4>Jenis Kelamin</h4>
                <canvas id="chart3"></canvas>
            </div>

        </div>

        <div class="chart-bar">

            <div class="chart-box">
                <h3>Grafik Peserta per Tahun</h3>
                <canvas id="chartTahun"></canvas>
            </div>

            <div class="chart-box">
                <h3>Grafik Jenis Pembelajaran</h3>
                <canvas id="chartJenis"></canvas>
            </div>

        </div>
    </div>
</div>

<script>
    Chart.register(ChartDataLabels);

    // 🔵 DATA DARI PHP
    const status = <?= json_encode($status_pegawai); ?>;
    const asal = <?= json_encode($asal); ?>;
    const jk = <?= json_encode($jk); ?>;
    const tahun = <?= json_encode($grafik_tahun); ?>;
    const jenis = <?= json_encode($grafik_jenis); ?>;

    // 🔵 MAPPING
    const mapData = (arr, labelKey) => ({
        labels: arr.map(x => x[labelKey]),
        data: arr.map(x => x.total)
    });

    // 🔵 WARNA
    const colors = ['#36A2EB', '#FF6384', '#4BC0C0', '#FFCE56', '#9966FF', '#FF9F40'];

    // 🔵 OPTIONS
    const baseOptions = {
        responsive: true,
        maintainAspectRatio: false,
        layout: {
            padding: 12
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#33475b',
                    boxWidth: 16,
                    padding: 16,
                    usePointStyle: true
                }
            },
            tooltip: {
                backgroundColor: '#0d3358',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                borderColor: 'rgba(255,255,255,0.12)',
                borderWidth: 1,
                padding: 12,
                callbacks: {
                    label: context => {
                        const value = context.parsed;
                        return ` ${context.label}: ${value}`;
                    }
                }
            },
            datalabels: {
                color: '#ffffff',
                font: {
                    weight: '700',
                    size: 12
                },
                formatter: (value, ctx) => {
                    const total = ctx.chart._metasets[0].total;
                    const percent = total ? (value / total * 100).toFixed(1) : 0;
                    return `${value} (${percent}%)`;
                }
            }
        }
    };

    // 🔥 GENERATOR
    const createChart = (id, labels, data) => {
        const ctx = document.getElementById(id);
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{
                    data,
                    backgroundColor: colors,
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: 14,
                    cutout: '58%'
                }]
            },
            options: baseOptions
        });
    };

    // 🔥 BUILD DATA
    const s = mapData(status, 'status_pegawai');
    const a = mapData(asal, 'asal');
    const j = mapData(jk, 'jenis_kelamin');

    // 🔥 RENDER
    createChart('chart1', s.labels, s.data);
    createChart('chart2', a.labels, a.data);
    createChart('chart3', j.labels, j.data);

    // GRAFIK TAHUN
    new Chart(document.getElementById('chartTahun'), {
        type: 'bar',
        data: {
            labels: tahun.map(t => t.tahun),
            datasets: [{
                label: 'Jumlah Peserta',
                data: tahun.map(t => t.total),
                backgroundColor: '#3B82F6',
                borderRadius: 12,
                borderSkipped: false,
                maxBarThickness: 32
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: 12
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#0d3358',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: 'rgba(255,255,255,0.12)',
                    borderWidth: 1,
                    padding: 12
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#4a637d'
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#4a637d'
                    },
                    grid: {
                        color: 'rgba(13,110,253,0.08)'
                    }
                }
            }
        }
    });


    // GRAFIK JENIS
    new Chart(document.getElementById('chartJenis'), {
        type: 'bar',
        data: {
            labels: jenis.map(j => j.jenis_pembelajaran),
            datasets: [{
                label: 'Jumlah',
                data: jenis.map(j => j.total),
                backgroundColor: [
                    '#4BC0C0',
                    '#36A2EB',
                    '#FFCE56',
                    '#FF6384',
                    '#9966FF'
                ],
                borderRadius: 12,
                borderSkipped: false,
                maxBarThickness: 32
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: 12
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#0d3358',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: 'rgba(255,255,255,0.12)',
                    borderWidth: 1,
                    padding: 12
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#4a637d'
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#4a637d'
                    },
                    grid: {
                        color: 'rgba(13,110,253,0.08)'
                    }
                }
            }
        }
    });
</script>
</body>