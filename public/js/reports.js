/* ============================================================
   Reports – shared Chart.js helpers
   Requires Chart.js to be loaded before this file
   ============================================================ */

Chart.defaults.font.family = "'Open Sans', sans-serif";
Chart.defaults.color = '#8392ab';
Chart.defaults.animation = false;

const RPT = {
    /* Read the page's CSS accent variable */
    accent: () => getComputedStyle(document.documentElement).getPropertyValue('--rpt-accent').trim() || '#17c1e8',
    accent2: () => getComputedStyle(document.documentElement).getPropertyValue('--rpt-accent2').trim() || '#007AFF',
    bg: () => getComputedStyle(document.documentElement).getPropertyValue('--rpt-bg').trim() || '#f5f9ff',

    /* hex + alpha string, e.g. RPT.alpha('#1e88e5', 0.15) */
    alpha(hex, a) {
        const r = parseInt(hex.slice(1,3),16), g = parseInt(hex.slice(3,5),16), b = parseInt(hex.slice(5,7),16);
        return `rgba(${r},${g},${b},${a})`;
    },

    /* Peso tick formatter */
    pesoTick: v => '₱' + v.toLocaleString(),

    /* Bar chart — uses page accent when colors/borderColors omitted */
    bar(id, labels, data, colors, borderColors, opts = {}) {
        const el = document.getElementById(id);
        if (!el) return;
        const ac = RPT.accent();
        const bg = colors      || data.map(() => RPT.alpha(ac, 0.18));
        const bc = borderColors || data.map(() => ac);
        return new Chart(el, {
            type: 'bar',
            data: {
                labels,
                datasets: [{ data, backgroundColor: bg, borderColor: bc, borderWidth: 2, borderRadius: 6 }]
            },
            options: {
                animation: false, responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { color: '#f0f2f5' }, ticks: { callback: opts.pesoY ? RPT.pesoTick : undefined }, beginAtZero: true },
                    x: { grid: { display: false } }
                },
                ...opts.extra
            }
        });
    },

    /* Doughnut — first slice uses page accent when colors omitted */
    donut(id, labels, data, colors, cutout = '70%') {
        const el = document.getElementById(id);
        if (!el) return;
        const ac = RPT.accent();
        const cols = colors || [ac, '#ffa726', '#ea0606', '#82d616', '#8392ab'];
        return new Chart(el, {
            type: 'doughnut',
            data: { labels, datasets: [{ data, backgroundColor: cols, borderWidth: 2, borderColor: '#fff' }] },
            options: { animation: false, cutout, plugins: { legend: { display: false } } }
        });
    },

    /* Sparkline — uses page accent when color omitted */
    sparkline(id, data, color) {
        const el = document.getElementById(id);
        if (!el) return;
        const c = color || RPT.accent();
        return new Chart(el, {
            type: 'line',
            data: {
                labels: data.map((_, i) => i),
                datasets: [{ data, borderColor: c, borderWidth: 2, pointRadius: 0, fill: false, tension: .4 }]
            },
            options: {
                animation: false, responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false } }
            }
        });
    },

    /* Half-gauge doughnut */
    gauge(id, value) {
        const el = document.getElementById(id);
        if (!el) return;
        const color = value >= 80 ? '#82d616' : value >= 50 ? '#ffa726' : '#ea0606';
        return new Chart(el, {
            type: 'doughnut',
            data: { datasets: [{ data: [value, 100 - value], backgroundColor: [color, '#f0f2f5'], borderWidth: 0 }] },
            options: {
                animation: false, circumference: 180, rotation: -90, cutout: '75%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } }
            }
        });
    },

    /* Accent-tinted multi-bar — generates shades of the accent for multiple datasets */
    accentBar(id, labels, datasets, opts = {}) {
        const el = document.getElementById(id);
        if (!el) return;
        const ac = RPT.accent();
        return new Chart(el, {
            type: 'bar',
            data: { labels, datasets },
            options: {
                animation: false, responsive: true,
                plugins: { legend: { position: 'top', labels: { boxWidth: 12 } } },
                scales: {
                    y: { grid: { color: '#f0f2f5' }, ticks: { callback: opts.pesoY ? RPT.pesoTick : undefined }, beginAtZero: true },
                    x: { grid: { display: false } }
                },
                ...opts.extra
            }
        });
    }
};
