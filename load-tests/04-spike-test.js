/**
 * Load Test 04 — Spike Test
 *
 * Simulates a sudden burst of traffic (e.g. a promo announcement)
 * hitting the public booking page and availability check simultaneously.
 *
 * Run:  k6 run load-tests/04-spike-test.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Rate, Trend } from 'k6/metrics';
import { BASE_URL, STAGES } from './config.js';

const errorRate  = new Rate('spike_errors');
const spikeTime  = new Trend('spike_response_ms');

export const options = {
    stages: STAGES.spike,
    thresholds: {
        // Relaxed thresholds — spike tests are expected to be harder
        http_req_duration: ['p(95)<5000', 'p(99)<8000'],
        http_req_failed:   ['rate<0.05'],   // allow up to 5% errors under spike
        spike_errors:      ['rate<0.05'],
    },
};

export default function () {
    const today    = new Date();
    const checkIn  = fmtDate(addDays(today, 1));
    const checkOut = fmtDate(addDays(today, 2));

    // Load page first to get CSRF token
    const page = http.get(`${BASE_URL}/book-room`);
    const csrf = extractCsrf(page.body) || '';
    spikeTime.add(page.timings.duration);
    check(page, { 'book-room no 5xx': (r) => r.status < 500 });

    // Batch the two JSON endpoints
    const responses = http.batch([
        ['POST', `${BASE_URL}/check-availability`,
            JSON.stringify({ check_in: checkIn, check_out: checkOut }),
            { headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            }}
        ],
        ['GET', `${BASE_URL}/check-event-availability?event_date=${fmtDate(addDays(today, 7))}`,
            null,
            { headers: { 'Accept': 'application/json' } }
        ],
    ]);

    responses.forEach((res, i) => {
        spikeTime.add(res.timings.duration);
        const ok = check(res, {
            [`batch[${i}] no 5xx under spike`]: (r) => r.status < 500,
        });
        errorRate.add(!ok);
    });

    sleep(0.5);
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
