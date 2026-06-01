/**
 * Load Test 03 — Staff Dashboard & Authenticated Routes
 *
 * Simulates front-desk staff navigating the dashboard, bookings list,
 * rooming chart, and bills — the most-used staff workflows.
 *
 * Requires a seeded staff account. Set via env vars:
 *   STAFF_EMAIL=fd@hotel.com STAFF_PASSWORD=password k6 run load-tests/03-staff-dashboard.js
 */

import http from 'k6/http';
import { check, sleep, group } from 'k6';
import { Trend, Rate } from 'k6/metrics';
import { BASE_URL, THRESHOLDS, STAGES } from './config.js';

const dashboardTime   = new Trend('dashboard_load_ms');
const bookingsTime    = new Trend('bookings_list_ms');
const roomingTime     = new Trend('rooming_chart_ms');
const errorRate       = new Rate('staff_errors');

const STAFF_EMAIL    = __ENV.STAFF_EMAIL    || 'fd@hotel.com';
const STAFF_PASSWORD = __ENV.STAFF_PASSWORD || 'password';

// Track whether this VU has already logged in this iteration cycle
// k6 VUs are persistent — we re-login each iteration to keep the session fresh
// (Laravel sessions expire; re-login is the safest approach for load tests)

export const options = {
    stages: STAGES.load,
    thresholds: {
        ...THRESHOLDS,
        dashboard_load_ms:  ['p(95)<2000'],
        bookings_list_ms:   ['p(95)<2000'],
        rooming_chart_ms:   ['p(95)<2500'],
        staff_errors:       ['rate<0.01'],
    },
};

export default function () {
    // ── Login ─────────────────────────────────────────────────────────
    const loginPage = http.get(`${BASE_URL}/login`);
    const csrf = extractCsrf(loginPage.body);

    const loginRes = http.post(`${BASE_URL}/login`, {
        _token:   csrf,
        email:    STAFF_EMAIL,
        password: STAFF_PASSWORD,
    }, { redirects: 5 });

    const loggedIn = check(loginRes, {
        'staff login succeeds': (r) => r.status === 200 && !r.url.includes('/login'),
    });

    if (!loggedIn) {
        errorRate.add(1);
        sleep(2);
        return;
    }

    sleep(1);

    // ── Dashboard ─────────────────────────────────────────────────────
    group('dashboard', () => {
        const res = http.get(`${BASE_URL}/dashboard`);
        dashboardTime.add(res.timings.duration);
        const ok = check(res, {
            'dashboard 200':       (r) => r.status === 200,
            'dashboard has content': (r) => r.body.includes('Dashboard') || r.body.includes('dashboard'),
        });
        errorRate.add(!ok);
    });

    sleep(1);

    // ── Bookings list ─────────────────────────────────────────────────
    group('bookings', () => {
        const res = http.get(`${BASE_URL}/bookings`);
        bookingsTime.add(res.timings.duration);
        const ok = check(res, {
            'bookings list 200': (r) => r.status === 200,
        });
        errorRate.add(!ok);
    });

    sleep(1);

    // ── Rooming chart ─────────────────────────────────────────────────
    group('rooming-chart', () => {
        const res = http.get(`${BASE_URL}/rooming-chart`);
        roomingTime.add(res.timings.duration);
        const ok = check(res, {
            'rooming chart 200': (r) => r.status === 200,
        });
        errorRate.add(!ok);
    });

    sleep(1);

    // ── Bills list ────────────────────────────────────────────────────
    group('bills', () => {
        const res = http.get(`${BASE_URL}/bills`);
        const ok = check(res, {
            'bills list 200': (r) => r.status === 200,
        });
        errorRate.add(!ok);
    });

    sleep(2);
}

// ── Helpers ───────────────────────────────────────────────────────────

function extractCsrf(html) {
    const match = html.match(/name="_token"\s+value="([^"]+)"/);
    return match ? match[1] : null;
}
