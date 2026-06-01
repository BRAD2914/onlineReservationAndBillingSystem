/* ============================================================
   Casa Rafael – Shared Application JS
   ============================================================ */

/* ── Table filter by status ── */
function filterByStatus(status, tableId = 'bookingsTable', titleId = 'tableTitle') {
    window._currentFilter = status;
    const rows = document.querySelectorAll('#' + tableId + ' tbody tr[data-status]');
    const noResults = document.getElementById('noResults');
    let visible = 0;

    document.querySelectorAll('[id^="filter-"]').forEach(btn => {
        btn.classList.remove('active');
        btn.classList.add('inactive');
    });
    const activeBtn = document.getElementById('filter-' + status);
    if (activeBtn) { activeBtn.classList.add('active'); activeBtn.classList.remove('inactive'); }

    const titles = {
        all: 'All Bookings', pending: 'Pending Bookings', confirmed: 'Confirmed Bookings',
        checked_in: 'Checked In Guests', checked_out: 'Checked Out Guests',
        cancelled: 'Cancelled Bookings', 'check-in': "Today's Check-ins", 'check-out': "Today's Check-outs"
    };
    const titleEl = document.getElementById(titleId);
    if (titleEl) titleEl.textContent = titles[status] || 'All Bookings';

    const today = new Date().toISOString().split('T')[0];
    rows.forEach(row => {
        const rs = row.dataset.status;
        const ci = row.dataset.checkin;
        let show = status === 'all' ? true
            : status === 'check-in'  ? (ci === today && rs !== 'cancelled')
            : status === 'check-out' ? rs === 'checked_in'
            : rs === status;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    if (noResults) noResults.style.display = visible === 0 ? '' : 'none';
}

/* ── Table search ── */
function initTableSearch(inputId = 'searchInput', tableId = 'bookingsTable') {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('input', function () {
        const term = this.value.toLowerCase();
        const rows = document.querySelectorAll('#' + tableId + ' tbody tr[data-status]');
        let visible = 0;
        rows.forEach(row => {
            const match = row.textContent.toLowerCase().includes(term);
            const filterOk = !window._currentFilter || window._currentFilter === 'all'
                || row.dataset.status === window._currentFilter;
            const show = match && filterOk;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        const noResults = document.getElementById('noResults');
        if (noResults) noResults.style.display = visible === 0 ? '' : 'none';
    });
}

/* ── CSV export ── */
function exportTable(tableId = 'bookingsTable', filename = 'export') {
    const table = document.getElementById(tableId);
    if (!table) return;
    const rows = [...table.querySelectorAll('tr')].filter(r => r.style.display !== 'none');
    const csv = rows.map(row =>
        [...row.querySelectorAll('th,td')].slice(0, -1)
            .map(c => '"' + c.innerText.replace(/"/g, '""').replace(/\n/g, ' ') + '"')
            .join(',')
    ).join('\n');
    const a = Object.assign(document.createElement('a'), {
        href: URL.createObjectURL(new Blob([csv], { type: 'text/csv' })),
        download: filename + '-' + new Date().toISOString().split('T')[0] + '.csv'
    });
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
}

/* ── Modal helpers ── */
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('active');
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('active');
}
// Close on backdrop click
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
    }
});

/* ── Toggle visibility ── */
function toggleEl(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

/* ── Year select populate ── */
function populateYearSelect(selectId, span = 10) {
    const sel = document.getElementById(selectId);
    if (!sel) return;
    const cur = new Date().getFullYear();
    for (let y = cur; y >= cur - span; y--) {
        const opt = document.createElement('option');
        opt.value = y; opt.textContent = y;
        if (y === cur) opt.selected = true;
        sel.appendChild(opt);
    }
}

/* ── World clock ── */
function updateClock(id, timezone) {
    const now = new Date();
    const timeEl = document.getElementById(id + '-time');
    const dateEl = document.getElementById(id + '-date');
    if (!timeEl) return;
    timeEl.textContent = new Intl.DateTimeFormat('en-US', { timeZone: timezone, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).format(now);
    if (dateEl) dateEl.textContent = new Intl.DateTimeFormat('en-US', { timeZone: timezone, month: 'short', day: 'numeric', year: 'numeric' }).format(now);
}
function startWorldClocks(clocks) {
    function tick() { clocks.forEach(([id, tz]) => updateClock(id, tz)); }
    tick(); setInterval(tick, 1000);
}
