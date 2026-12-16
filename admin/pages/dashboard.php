<?php
$total_pengguna = $db->sql("SELECT COUNT(*) AS total FROM users WHERE role='user'")[0]['total'];
$total_produk = $db->sql("SELECT COUNT(*) AS total FROM produk")[0]['total'];
$produk_tersedia = $db->sql("SELECT COUNT(*) AS total FROM produk WHERE status='tersedia'")[0]['total'];
$total_pesanan = $db->sql("SELECT COUNT(*) AS total FROM orders")[0]['total'];
?>

<!-- Header Halaman -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <!-- Total Pengguna -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= $total_pengguna ?></h3>
                <p>Total Pengguna</p>
            </div>
            <i class="bi bi-people-fill small-box-icon"></i>
        </div>
    </div>

    <!-- Total Produk -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= $total_produk ?></h3>
                <p>Total Produk</p>
            </div>
            <i class="bi bi-box-seam-fill small-box-icon"></i>
        </div>
    </div>

    <!-- Produk Tersedia -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3><?= $produk_tersedia ?></h3>
                <p>Produk Tersedia</p>
            </div>
            <i class="bi bi-bag-check-fill small-box-icon"></i>
        </div>
    </div>

    <!-- Total Pesanan -->
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3><?= $total_pesanan ?></h3>
                <p>Total Pesanan</p>
            </div>
            <i class="bi bi-cart-check-fill small-box-icon"></i>
        </div>
    </div>
</div>


<!--end::Third Party Plugin(Bootstrap Icons)-->

<!--end::Head-->
<h2>&nbsp; &nbsp; Fitur Demo!</h2>
<!--begin::Body-->

<div class="row g-4">
    <!--begin::Column Chart-->
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">Jumlah Produk per Kategori</h3>

                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse"
                        aria-label="Collapse card">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative" style="height: 300px">
                    <canvas id="column-chart" role="img"
                        aria-label="Column chart of online store and retail store sales per quarter of 2025"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!--end::Column Chart-->

    <!--begin::Donut Chart-->
    <div class="col-12 col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h3 class="card-title">Jumlah Produk Berdasarkan Status</h3>

                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse"
                        aria-label="Collapse card">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="position-relative" style="height: 350px">
                    <canvas id="donut-chart" role="img" aria-label="Donut chart of traffic sources"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!--end::Donut Chart-->
</div>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>
<!--end::Third Party Plugin(Chart.js)-->

<!--begin::Chart.js theme preset-->
<script>
    (() => {
        'use strict';
        const { Chart } = globalThis;
        if (!Chart) {
            return;
        }

        const root = document.documentElement;
        const cssVar = (name, fallback = '') =>
            getComputedStyle(root).getPropertyValue(name).trim() || fallback;

        const alpha = (color, opacity) => {
            let hex = String(color).trim().replace(/^#/, '');
            if (!/^[\da-f]{3}([\da-f]{3})?$/i.test(hex)) {
                return color;
            }

            if (hex.length === 3) {
                hex = [...hex].map((c) => c + c).join('');
            }

            const [r, g, b] = [0, 2, 4].map((i) => Number.parseInt(hex.slice(i, i + 2), 16));
            return `rgba(${r}, ${g}, ${b}, ${opacity})`;
        };

        const areaFill =
            (color, from = 0.35, to = 0) =>
                (context) => {
                    const { ctx, chartArea } = context.chart;
                    if (!chartArea) {
                        return alpha(color, from);
                    }

                    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    gradient.addColorStop(0, alpha(color, from));
                    gradient.addColorStop(1, alpha(color, to));
                    return gradient;
                };

        let applied = [];

        const apply = () => {
            const text = cssVar('--bs-secondary-color', '#6c757d');
            const body = cssVar('--bs-body-color', '#212529');
            const surface = cssVar('--bs-body-bg', '#fff');
            const grid = `rgba(${cssVar('--bs-emphasis-color-rgb', '0, 0, 0')}, 0.08)`;
            const rtl = root.getAttribute('dir') === 'rtl';
            const d = Chart.defaults;
            applied = [text, grid];

            d.font.family = cssVar('--bs-body-font-family', d.font.family);
            d.font.size = 12;
            d.color = text;
            d.borderColor = grid;
            d.maintainAspectRatio = false;

            d.scale.grid.color = grid;
            d.scale.border.color = grid;
            d.scale.ticks.padding = 8;
            d.set('scales.linear', { border: { display: false } });
            d.set('scales.category', { grid: { display: false } });

            d.elements.line.borderWidth = 2;
            d.elements.point.radius = 0;
            d.elements.point.hoverRadius = 5;
            d.elements.point.hitRadius = 8;
            d.elements.point.hoverBorderWidth = 2;
            d.elements.point.borderColor = surface;
            d.elements.bar.borderRadius = 4;
            d.elements.arc.borderColor = surface;
            d.elements.arc.borderWidth = 2;

            const { legend, tooltip } = d.plugins;
            legend.position = 'bottom';
            legend.rtl = rtl;
            Object.assign(legend.labels, {
                color: body,
                usePointStyle: true,
                pointStyle: 'circle',
                boxWidth: 8,
                boxHeight: 8,
                padding: 16,
            });

            Object.assign(tooltip, {
                rtl,
                backgroundColor: surface,
                borderColor: cssVar('--bs-border-color', '#dee2e6'),
                borderWidth: 1,
                titleColor: cssVar('--bs-emphasis-color', '#000'),
                bodyColor: body,
                titleFont: { weight: '600' },
                padding: 10,
                cornerRadius: 6,
                caretSize: 5,
                boxPadding: 4,
                usePointStyle: true,
            });

            for (const type of ['line', 'bar']) {
                Chart.overrides[type].interaction = { mode: 'index', intersect: false };
            }
        };

        const forgetThemeColors = (options, stale) => {
            for (const [key, value] of Object.entries(options)) {
                if (value && typeof value === 'object' && !Array.isArray(value)) {
                    forgetThemeColors(value, stale);
                } else if (/color$/i.test(key) && stale.includes(value)) {
                    delete options[key];
                }
            }
        };

        const refresh = () => {
            const stale = applied;
            apply();
            for (const chart of Object.values(Chart.instances)) {
                forgetThemeColors(chart.config.options.scales || {}, stale);
                chart.update('none');
            }
        };

        apply();
        new MutationObserver(refresh).observe(root, {
            attributes: true,
            attributeFilter: ['data-bs-theme', 'dir'],
        });
        document.fonts?.addEventListener('loadingdone', refresh);

        globalThis.lteChartTheme = { cssVar, alpha, areaFill, refresh };
    })();
</script>
<!--end::Chart.js theme preset-->

<!--begin::Charts Init-->
<script>
    const thousands = (value) => `$${Math.round(value / 1000)}k`;
    const dollars = (context) =>
        ` ${context.dataset.label}: $${context.parsed.y.toLocaleString()}`;

    //----------------
    // - COLUMN CHART -
    //----------------
    new Chart(document.querySelector('#column-chart'), {
        type: 'bar',
        data: {
            labels: ['Q1 2025', 'Q2 2025', 'Q3 2025', 'Q4 2025'],
            datasets: [
                {
                    label: 'Online Store',
                    data: [44300, 55600, 57200, 61400],
                    backgroundColor: '#6f42c1',
                },
                {
                    label: 'Retail Stores',
                    data: [35100, 41200, 36800, 45300],
                    backgroundColor: '#20c997',
                },
            ],
        },
        options: {
            datasets: {
                bar: { categoryPercentage: 0.55, barPercentage: 0.9 },
            },
            plugins: {
                tooltip: { callbacks: { label: dollars } },
            },
            scales: {
                y: { ticks: { callback: thousands } },
            },
        },
    });

    //---------------
    // - DONUT CHART -
    //---------------
    new Chart(document.querySelector('#donut-chart'), {
        type: 'doughnut',
        data: {
            labels: ['Organic Search', 'Direct', 'Referral', 'Social Media', 'Email'],
            datasets: [
                {
                    label: 'Sessions',
                    data: [3450, 2210, 1160, 940, 620],
                    backgroundColor: ['#0d6efd', '#20c997', '#ffc107', '#d63384', '#6f42c1'],
                },
            ],
        },
        options: {
            cutout: '65%',
            plugins: {
                legend: { position: 'right' },
            },
        },
    });
</script>
<!--end::Charts Init-->
<!--end::Body-->