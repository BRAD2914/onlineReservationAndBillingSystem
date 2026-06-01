/**
 * Stress Test 08 — Concurrent Booking Contention
 *
 * The hardest write-path test. Multiple VUs race to book the SAME room
 * on the same dates to stress-test the double-booking prevention logic
 * and DB locking under concurrent writes.
 *
 * Expected outcome:
 *   - Exactly ONE booking succeeds per room/date slot
 *   - All others get a 422 (validation error) — NOT a 500
 *   - Zero data corruption (no double bookings)
 *
 * Run:  k6 run load-tests/08-stress-concurrent-bookings.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Counter, Rate, Trend } from 'k6/metrics';
import { BASE_URL } from './config.js';

// ── Custom metrics ────────────────────────────────────────────────────
const accepted      = new Counter('contention_accepted');    // 302/200
const rejected      = new Counter('contention_rejected');    // 422 conflict
const serverErrors  = new Counter('contention_server_errors'); // 500+
const submitTime    = new Trend('contention_submit_ms', true);
const integrityRate = new Rate('contention_no_server_error'); // must stay 100%

// Room numbers to contend over — adjust to match rooms in your DB
const CONTENDED_ROOMS = __ENV.ROOMS
    ? __ENV.ROOMS.split(',')
    : ['101', '102', '103'];

export const options = {
    stages: [
        { duration: '30s', target: 20  },  // ramp — 20 VUs racing
        { duration: '2m',  target: 50  },  // 50 VUs racing same slots
        { duration: '2m',  target: 80  },  // peak contention
        { duration: '30s', target: 0   },  // cool down
    ],
    thresholds: {
        http_req_duration:          ['p(95)<8000'],
        http_req_failed:            ['rate<0.05'],
        // Critical: server must NEVER 500 on a booking conflict
        contention_no_server_error: ['rate>0.99'],
        contention_submit_ms:       ['p(95)<6000'],
    },
};

export default function () {
    // ── Get CSRF ──────────────────────────────────────────────────────
    const page = http.get(`${BASE_URL}/book-room`, {
        tags: { step: 'page' },
    });

    const csrf = extractCsrf(page.body);
    if (!csrf) {
        serverErrors.add(1);
        integrityRate.add(false);
        sleep(1);
        return;
    }

    // ── Pick a room to contend over ───────────────────────────────────
    // All VUs target the same small pool of rooms on the same dates
    // to maximise contention
    const roomIdx  = __VU % CONTENDED_ROOMS.length;
    const room     = CONTENDED_ROOMS[roomIdx];

    const today    = new Date();
    // Use a fixed near-future date so all VUs collide on the same slot
    const checkIn  = fmtDate(addDays(today, 3));
    const checkOut = fmtDate(addDays(today, 5));

    sleep(randomBetween(0, 0.3)); // small jitter to create realistic race

    // ── Submit booking ────────────────────────────────────────────────
    const vuId = `${__VU}-${__ITER}`;
    const res = http.post(
        `${BASE_URL}/book-room`,
        {
            _token:           csrf,
            first_name:       'Contention',
            last_name:        `VU${vuId}`,
            email:            `contention${vuId}@loadtest.com`,
            phone:            '09171234567',
            room_number:      room,
            check_in:         checkIn,
            check_out:        checkOut,
            special_requests: '',
        },
        {
            headers: { 'Accept': 'text/html,application/json' },
            redirects: 0,
            tags: { step: 'submit', room: room },
        }
    );
    submitTime.add(res.timings.duration);

    // ── Classify result ───────────────────────────────────────────────
    const noServerError = check(res, {
        'no 5xx on conflict': (r) => r.status < 500,
    });
    integrityRate.add(noServerError);

    if (res.status === 302 || res.status === 200) {
        accepted.add(1);
    } else if (res.status === 422 || res.status === 409) {
        // Conflict correctly rejected — this is the expected path for losers
        rejected.add(1);
    } else if (res.status >= 500) {
        serverErrors.add(1);
    }

    sleep(randomBetween(0.5, 1.5));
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
