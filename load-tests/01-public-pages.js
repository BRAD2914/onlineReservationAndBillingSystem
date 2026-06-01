/**
 * Load Test 01 — Public Pages
 *
 * Simulates anonymous visitors browsing the public booking page,
 * checking room availability, and viewing the payment page.
 *
 * Run:  k6 run load-tests/01-public-pages.js
 * Env:  BASE_URL=http://localhost:8000 k6 run load-tests/01-public-pages.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Trend, Rate } from 'k6/metrics';
import { BASE_URL, THRESHOLDS, STAGES } from './config.js';

const pageLoadTime   = new Trend('public_page_load_ms');
const availCheckTime = new Trend('availability_check_ms');
const errorRate      = new Rate('public_errors');

export const options = {
    stages:     STAGES.load,
    thresholds: {
        ...THRESHOLDS,
        public_page_load_ms:   ['p(95)<1500'],
        availability_check_ms: ['p(95)<1000'],
        public_errors:         ['rate<0.01'],
    },
};

const HEADERS = { 'Accept': 'text/html,application/json' };

export default function () {
    // 1. Book-room landing page
    const page = http.get(`${BASE_URL}/book-room`, { headers: HEADERS });
    pageLoadTime.add(page.timings.duration);
    const pageOk = check(page, {
        'book-room page 200': (r) => r.status === 200,
        'contains Casa Rafael': (r) => r.body.includes('Casa Rafael'),
    });
    errorRate.add(!pageOk);

    sleep(1);

    // 2. Check room availability — extract CSRF from page first
    const today    = new Date();
    const checkIn  = fmtDate(addDays(today, 1));
    const checkOut = fmtDate(addDays(today, 3));
    const csrf     = extractCsrf(page.body);

    const avail = http.post(
        `${BASE_URL}/check-availability`,
        JSON.stringify({ check_in: checkIn, check_out: checkOut }),
        { headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf || '',
            'X-Requested-With': 'XMLHttpRequest',
        }}
    );
    availCheckTime.add(avail.timings.duration);
    const availOk = check(avail, {
        'availability 200': (r) => r.status === 200,
        'returns available key': (r) => {
            try { return JSON.parse(r.body).hasOwnProperty('available'); }
            catch { return false; }
        },
    });
    errorRate.add(!availOk);

    sleep(1);

    // 3. Check event availability — accepts 200 or 404 (no hall seeded in load env)
    const eventDate = fmtDate(addDays(today, 7));
    const eventAvail = http.get(
        `${BASE_URL}/check-event-availability?event_date=${eventDate}`,
        { headers: { 'Accept': 'application/json' } }
    );
    check(eventAvail, {
        'event availability no 5xx': (r) => r.status < 500,
    });

    sleep(2);
}

// ── Helpers ───────────────────────────────────────────────────────────

function extractCsrf(html) {
    const match = html.match(/name="_token"\s+value="([^"]+)"/);
    return match ? match[1] : null;
}

function addDays(date, days) {
    const d = new Date(date);
    d.setDate(d.getDate() + days);
    return d;
}

function fmtDate(date) {
    return date.toISOString().split('T')[0];
}
