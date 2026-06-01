/**
 * Load Test 05 — Smoke Test
 *
 * Minimal 2-VU run to verify the app is up and all critical endpoints
 * respond correctly before running heavier tests.
 *
 * Run this first:  k6 run load-tests/05-smoke-test.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { BASE_URL } from './config.js';

export const options = {
    vus:      2,
    duration: '30s',
    thresholds: {
        http_req_failed:   ['rate<0.01'],
        http_req_duration: ['p(95)<3000'],
    },
};

const ENDPOINTS = [
    { url: '/book-room',   label: 'public booking page' },
    { url: '/login',       label: 'staff login page' },
    { url: '/guest-login', label: 'guest login page' },
    { url: '/up',          label: 'health check' },
];

export default function () {
    ENDPOINTS.forEach(({ url, label }) => {
        const res = http.get(`${BASE_URL}${url}`);

        check(res, {
            [`${label} — no 5xx`]:    (r) => r.status < 500,
            [`${label} — not empty`]: (r) => r.body.length > 0,
        });

        sleep(0.5);
    });

    // Availability check — grab CSRF from the booking page we already loaded
    const bookingPage = http.get(`${BASE_URL}/book-room`);
    const csrf = extractCsrf(bookingPage.body) || '';

    const today    = new Date();
    const checkIn  = fmtDate(addDays(today, 1));
    const checkOut = fmtDate(addDays(today, 2));

    const avail = http.post(
        `${BASE_URL}/check-availability`,
        JSON.stringify({ check_in: checkIn, check_out: checkOut }),
        { headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest',
        }}
    );
    check(avail, {
        'availability endpoint responds': (r) => r.status === 200 || r.status === 422,
    });

    sleep(1);
}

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
