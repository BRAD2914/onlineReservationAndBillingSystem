/**
 * Load Test 02 — Public Booking Submission
 *
 * Simulates guests submitting room bookings concurrently.
 * Each VU uses a unique email to avoid duplicate-booking conflicts.
 *
 * Run:  k6 run load-tests/02-booking-submission.js
 */

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Counter, Trend, Rate } from 'k6/metrics';
import { BASE_URL, THRESHOLDS, STAGES } from './config.js';

const bookingCreated  = new Counter('bookings_created');
const bookingFailed   = new Counter('bookings_failed');
const submissionTime  = new Trend('booking_submission_ms');
const errorRate       = new Rate('booking_errors');

export const options = {
    stages: STAGES.load,
    thresholds: {
        ...THRESHOLDS,
        booking_submission_ms: ['p(95)<3000'],
        booking_errors:        ['rate<0.02'],
    },
};

export default function () {
    // Step 1: Load the booking page to get CSRF token
    const page = http.get(`${BASE_URL}/book-room`);
    const csrf = extractCsrf(page.body);

    if (!csrf) {
        bookingFailed.add(1);
        return;
    }

    sleep(1);

    // Step 2: Check availability
    const today    = new Date();
    const checkIn  = fmtDate(addDays(today, 2));
    const checkOut = fmtDate(addDays(today, 4));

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

    let roomNumber = null;
    try {
        const data = JSON.parse(avail.body);
        if (data.available && data.available.length > 0) {
            roomNumber = data.available[0].room_number;
        }
    } catch (_) {}

    if (!roomNumber) {
        // No rooms available — still a valid scenario, not an error
        sleep(2);
        return;
    }

    sleep(1);

    // Step 3: Submit booking
    const vuId = `${__VU}-${__ITER}`;
    const payload = {
        _token:       csrf,
        first_name:   'LoadTest',
        last_name:    `User${vuId}`,
        email:        `loadtest${vuId}@example.com`,
        phone:        '09171234567',
        room_number:  roomNumber,
        check_in:     checkIn,
        check_out:    checkOut,
        special_requests: '',
    };

    const res = http.post(`${BASE_URL}/book-room`, payload, {
        headers: { 'Accept': 'text/html,application/json' },
        redirects: 0,   // don't follow redirect — just check it happens
    });

    submissionTime.add(res.timings.duration);

    check(res, {
        'booking redirects (302)': (r) => r.status === 302 || r.status === 200,
        'no server error':         (r) => r.status < 500,
    });

    if (res.status === 302 || res.status === 200) {
        bookingCreated.add(1);
    } else {
        bookingFailed.add(1);
    }
    errorRate.add(res.status >= 500);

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
