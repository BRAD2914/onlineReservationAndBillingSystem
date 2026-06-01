/**
 * Soak Test 09 — Extended Duration (Memory & Connection Leak Detection)
 *
 * Runs a moderate load for a long time to surface:
 *   - Memory leaks (response times slowly climbing)
 *   - DB connection pool exhaustion
 *   - Session store bloat
 *   - Slow query accumulation
 *
 * Default: 20 VUs for 30 minutes. Adjust SOAK_DURATION via env.
 *
 * Run:  k6 run load-tests/09-soak-test.js
 * Long: SOAK_DURATION=60m k6 run load-tests/09-soak-test.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Trend, Rate, Counter } from 'k6/metrics';
import { BASE_URL } from './config.js';

// ── Custom metrics ────────────────────────────────────────────────────
// Track response times in 5-minute windows via tags to spot drift
const pageTime   = new Trend('soak_page_ms',   true);
const availTime  = new Trend('soak_avail_ms',  true);
const errorRate  = new Rate('soak_error_rate');
const totalReqs  = new Counter('soak_total_requests');

const SOAK_DURATION = __ENV.SOAK_DURATION || '30m';

export const options = {
    stages: [
        { duration: '2m',          target: 20 },  // ramp up
        { duration: SOAK_DURATION, target: 20 },  // hold steady
        { duration: '2m',          target: 0  },  // ramp down
    ],
    thresholds: {
        // Soak thresholds — response times must NOT drift upward
        // If p(95) breaches 3s after being fine at the start, that's a leak
        http_req_duration: ['p(95)<3000', 'p(99)<6000'],
        http_req_failed:   ['rate<0.02'],
        soak_error_rate:   ['rate<0.02'],
        soak_page_ms:      ['p(95)<2500'],
        soak_avail_ms:     ['p(95)<1500'],
    },
};

export default function () {
    // Tag requests with elapsed-time bucket for post-run analysis
    const bucket = timeBucket();

    // ── Public page ───────────────────────────────────────────────────
    const page = http.get(`${BASE_URL}/book-room`, {
        tags: { scenario: 'soak', bucket: bucket, step: 'page' },
    });
    pageTime.add(page.timings.duration);
    totalReqs.add(1);

    const pageOk = check(page, {
        'soak page 200':       (r) => r.status === 200,
        'soak page no 5xx':    (r) => r.status < 500,
    });
    errorRate.add(!pageOk);

    const csrf = extractCsrf(page.body);
    if (!csrf) {
        errorRate.add(true);
        sleep(2);
        return;
    }

    sleep(randomBetween(1, 2));

    // ── Availability check ────────────────────────────────────────────
    const today    = new Date();
    const offset   = (__VU % 14) + 1;  // spread across 2 weeks
    const checkIn  = fmtDate(addDays(today, offset));
    const checkOut = fmtDate(addDays(today, offset + 2));

    const avail = http.post(
        `${BASE_URL}/check-availability`,
        JSON.stringify({ check_in: checkIn, check_out: checkOut }),
        {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            tags: { scenario: 'soak', bucket: bucket, step: 'avail' },
        }
    );
    availTime.add(avail.timings.duration);
    totalReqs.add(1);

    const availOk = check(avail, {
        'soak avail 200':    (r) => r.status === 200,
        'soak avail no 5xx': (r) => r.status < 500,
    });
    errorRate.add(!availOk);

    sleep(randomBetween(2, 4));

    // ── Health check (lightweight — detects if app is still alive) ────
    const health = http.get(`${BASE_URL}/up`, {
        tags: { scenario: 'soak', bucket: bucket, step: 'health' },
    });
    totalReqs.add(1);
    check(health, {
        'health check up': (r) => r.status === 200,
    });

    sleep(randomBetween(1, 3));
}

// ── Helpers ───────────────────────────────────────────────────────────

/**
 * Returns a 5-minute time bucket label for grouping metrics post-run.
 * e.g. "t05", "t10", "t15" ...
 */
function timeBucket() {
    const elapsed = Math.floor(Date.now() / 1000 / 300); // 5-min buckets
    return `t${String((elapsed % 12) * 5).padStart(2, '0')}`;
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

function randomBetween(min, max) {
    return Math.random() * (max - min) + min;
}
