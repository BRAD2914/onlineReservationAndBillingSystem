/**
 * Stress Test 07 — Staff Authenticated Routes Under Stress
 *
 * Pushes the authenticated staff workflows (dashboard, bookings, rooming
 * chart, bills, reports) to find where session handling and DB queries
 * start to degrade.
 *
 * Requires a seeded staff account:
 *   STAFF_EMAIL=fd@hotel.com STAFF_PASSWORD=password k6 run load-tests/07-stress-staff.js
 *
 * Run:  k6 run load-tests/07-stress-staff.js
 */

import http from 'k6/http';
import { check, sleep, group } from 'k6';
import { Trend, Rate, Counter } from 'k6/metrics';
import { BASE_URL } from './config.js';

// ── Custom metrics ────────────────────────────────────────────────────
const loginTime     = new Trend('stress_login_ms',     true);
const dashTime      = new Trend('stress_dashboard_ms', true);
const bookingsTime  = new Trend('stress_bookings_ms',  true);
const roomingTime   = new Trend('stress_rooming_ms',   true);
const reportsTime   = new Trend('stress_reports_ms',   true);
const authErrors    = new Counter('stress_auth_errors');
const pageErrors    = new Counter('stress_page_errors');
const sessionRate   = new Rate('stress_session_success');

const STAFF_EMAIL    = __ENV.STAFF_EMAIL    || 'fd@hotel.com';
const STAFF_PASSWORD = __ENV.STAFF_PASSWORD || 'password';

export const options = {
    stages: [
        { duration: '1m',  target: 10  },  // warm up
        { duration: '2m',  target: 30  },  // moderate
        { duration: '2m',  target: 60  },  // heavy — session store pressure
        { duration: '2m',  target: 80  },  // peak staff load
        { duration: '1m',  target: 0   },  // cool down
    ],
    thresholds: {
        http_req_duration:      ['p(95)<6000', 'p(99)<12000'],
        http_req_failed:        ['rate<0.10'],
        stress_login_ms:        ['p(95)<4000'],
        stress_dashboard_ms:    ['p(95)<5000'],
        stress_bookings_ms:     ['p(95)<5000'],
        stress_rooming_ms:      ['p(95)<6000'],
        stress_reports_ms:      ['p(95)<8000'],  // reports are heavier queries
        stress_session_success: ['rate>0.85'],
    },
};

export default function () {
    // ── Login ─────────────────────────────────────────────────────────
    const loginPage = http.get(`${BASE_URL}/login`, {
        tags: { step: 'login_page' },
    });
    const csrf = extractCsrf(loginPage.body);

    if (!csrf) {
        authErrors.add(1);
        sessionRate.add(false);
        sleep(2);
        return;
    }

    const loginRes = http.post(
        `${BASE_URL}/login`,
        { _token: csrf, email: STAFF_EMAIL, password: STAFF_PASSWORD },
        { redirects: 5, tags: { step: 'login_submit' } }
    );
    loginTime.add(loginRes.timings.duration);

    const loggedIn = check(loginRes, {
        'login status 200':       (r) => r.status === 200,
        'not redirected to login': (r) => !r.url.includes('/login'),
    });

    if (!loggedIn) {
        authErrors.add(1);
        sessionRate.add(false);
        sleep(2);
        return;
    }

    sessionRate.add(true);
    sleep(randomBetween(0.5, 1));

    // ── Dashboard ─────────────────────────────────────────────────────
    group('dashboard', () => {
        const res = http.get(`${BASE_URL}/dashboard`, {
            tags: { step: 'dashboard' },
        });
        dashTime.add(res.timings.duration);
        const ok = check(res, {
            'dashboard 200':    (r) => r.status === 200,
            'dashboard no 5xx': (r) => r.status < 500,
        });
        if (!ok) pageErrors.add(1);
    });

    sleep(randomBetween(0.5, 1.5));

    // ── Bookings list ─────────────────────────────────────────────────
    group('bookings', () => {
        const res = http.get(`${BASE_URL}/bookings`, {
            tags: { step: 'bookings_list' },
        });
        bookingsTime.add(res.timings.duration);
        const ok = check(res, {
            'bookings 200':    (r) => r.status === 200,
            'bookings no 5xx': (r) => r.status < 500,
        });
        if (!ok) pageErrors.add(1);
    });

    sleep(randomBetween(0.5, 1.5));

    // ── Rooming chart ─────────────────────────────────────────────────
    group('rooming-chart', () => {
        const res = http.get(`${BASE_URL}/rooming-chart`, {
            tags: { step: 'rooming_chart' },
        });
        roomingTime.add(res.timings.duration);
        const ok = check(res, {
            'rooming chart 200':    (r) => r.status === 200,
            'rooming chart no 5xx': (r) => r.status < 500,
        });
        if (!ok) pageErrors.add(1);
    });

    sleep(randomBetween(0.5, 1.5));

    // ── Bills list ────────────────────────────────────────────────────
    group('bills', () => {
        const res = http.get(`${BASE_URL}/bills`, {
            tags: { step: 'bills_list' },
        });
        const ok = check(res, {
            'bills 200':    (r) => r.status === 200,
            'bills no 5xx': (r) => r.status < 500,
        });
        if (!ok) pageErrors.add(1);
    });

    sleep(randomBetween(0.5, 1.5));

    // ── Reports (heavy DB queries) ────────────────────────────────────
    group('reports', () => {
        // Rotate through report types per VU to spread DB load
        const reportPaths = [
            '/reports/bookings',
            '/reports/revenue',
            '/reports/occupancy',
        ];
        const path = reportPaths[__VU % reportPaths.length];

        const res = http.get(`${BASE_URL}${path}`, {
            tags: { step: 'reports' },
        });
        reportsTime.add(res.timings.duration);
        const ok = check(res, {
            'report 200':    (r) => r.status === 200,
            'report no 5xx': (r) => r.status < 500,
        });
        if (!ok) pageErrors.add(1);
    });

    sleep(randomBetween(1, 2));
}

// ── Helpers ───────────────────────────────────────────────────────────

function extractCsrf(html) {
    const match = html.match(/name="_token"\s+value="([^"]+)"/);
    return match ? match[1] : null;
}

function randomBetween(min, max) {
    return Math.random() * (max - min) + min;
}
