/**
 * Stress Test 06 — Public Booking Flow Under Stress
 *
 * Ramps VUs well beyond normal load to find the breaking point of the
 * public-facing booking flow: page load → availability check → submission.
 *
 * Stages:
 *   0 → 20 VUs  (1m)  — warm up
 *   20 → 50 VUs (2m)  — moderate stress
 *   50 → 100 VUs(2m)  — heavy stress
 *   100 → 150 VUs(2m) — near-breaking
 *   150 → 0 VUs (1m)  — cool down
 *
 * Run:  k6 run load-tests/06-stress-public.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Counter, Trend, Rate } from 'k6/metrics';
import { BASE_URL } from './config.js';

// ── Custom metrics ────────────────────────────────────────────────────
const pageTime    = new Trend('stress_page_ms',    true);  // true = percentiles
const availTime   = new Trend('stress_avail_ms',   true);
const submitTime  = new Trend('stress_submit_ms',  true);
const successRate = new Rate('stress_success_rate');
const bookings    = new Counter('stress_bookings_created');
const errors      = new Counter('stress_errors');

export const options = {
    stages: [
        { duration: '1m',  target: 20  },  // warm up
        { duration: '2m',  target: 50  },  // moderate stress
        { duration: '2m',  target: 100 },  // heavy stress
        { duration: '2m',  target: 150 },  // near-breaking point
        { duration: '1m',  target: 0   },  // cool down
    ],
    thresholds: {
        // Stress thresholds — relaxed vs normal load
        http_req_duration:   ['p(95)<5000', 'p(99)<10000'],
        http_req_failed:     ['rate<0.10'],   // allow up to 10% under extreme stress
        stress_success_rate: ['rate>0.85'],   // at least 85% of flows complete
        stress_page_ms:      ['p(95)<4000'],
        stress_avail_ms:     ['p(95)<3000'],
        stress_submit_ms:    ['p(95)<6000'],
    },
};

export default function () {
    // ── Step 1: Load booking page ─────────────────────────────────────
    const page = http.get(`${BASE_URL}/book-room`, {
        tags: { step: 'page_load' },
    });
    pageTime.add(page.timings.duration);

    const pageOk = check(page, {
        'page status 200':      (r) => r.status === 200,
        'page body not empty':  (r) => r.body && r.body.length > 100,
    });

    if (!pageOk) {
        errors.add(1);
        successRate.add(false);
        sleep(1);
        return;
    }

    const csrf = extractCsrf(page.body);
    if (!csrf) {
        errors.add(1);
        successRate.add(false);
        sleep(1);
        return;
    }

    sleep(randomBetween(0.5, 1.5));

    // ── Step 2: Check availability ────────────────────────────────────
    const today    = new Date();
    // Spread bookings across 30 days to reduce contention
    const offset   = (__VU % 28) + 1;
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
            tags: { step: 'availability' },
        }
    );
    availTime.add(avail.timings.duration);

    const availOk = check(avail, {
        'avail status 200': (r) => r.status === 200,
        'avail has rooms':  (r) => {
            try { return Array.isArray(JSON.parse(r.body).available); }
            catch { return false; }
        },
    });

    if (!availOk) {
        errors.add(1);
        successRate.add(false);
        sleep(1);
        return;
    }

    let roomNumber = null;
    try {
        const data = JSON.parse(avail.body);
        if (data.available && data.available.length > 0) {
            // Pick a random available room to spread load
            const idx = Math.floor(Math.random() * data.available.length);
            roomNumber = data.available[idx].room_number;
        }
    } catch (_) {}

    if (!roomNumber) {
        // No rooms for this date window — not a failure, just skip submit
        successRate.add(true);
        sleep(1);
        return;
    }

    sleep(randomBetween(0.5, 1.5));

    // ── Step 3: Submit booking ────────────────────────────────────────
    const vuId = `${__VU}-${__ITER}`;
    const res = http.post(
        `${BASE_URL}/book-room`,
        {
            _token:           csrf,
            first_name:       'Stress',
            last_name:        `User${vuId}`,
            email:            `stress${vuId}@loadtest.com`,
            phone:            '09171234567',
            room_number:      roomNumber,
            check_in:         checkIn,
            check_out:        checkOut,
            special_requests: '',
        },
        {
            headers: { 'Accept': 'text/html,application/json' },
            redirects: 0,
            tags: { step: 'booking_submit' },
        }
    );
    submitTime.add(res.timings.duration);

    const submitOk = check(res, {
        'submit no 5xx':          (r) => r.status < 500,
        'submit accepted (2xx/3xx)': (r) => r.status < 400,
    });

    if (submitOk && res.status < 400) {
        bookings.add(1);
        successRate.add(true);
    } else if (res.status >= 500) {
        errors.add(1);
        successRate.add(false);
    } else {
        // 4xx (validation, conflict) — expected under stress, not a server error
        successRate.add(true);
    }

    sleep(randomBetween(1, 2));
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

function randomBetween(min, max) {
    return Math.random() * (max - min) + min;
}
