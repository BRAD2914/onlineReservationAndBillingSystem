# Load Tests — Casa Rafael Booking System

Built with [k6](https://k6.io). All scripts target the running Laravel app.

## Prerequisites

Install k6 (Windows):
```powershell
winget install k6 --source winget
# or download from https://github.com/grafana/k6/releases
```

Start the app before running:
```powershell
php artisan serve
```

---

## Test Scenarios

| File | Scenario | VUs | Duration |
|------|----------|-----|----------|
| `05-smoke-test.js` | Sanity check — all endpoints up | 2 | 30s |
| `01-public-pages.js` | Anonymous browsing + availability checks | 20 | ~5m |
| `02-booking-submission.js` | Concurrent guest booking submissions | 20 | ~5m |
| `03-staff-dashboard.js` | Authenticated staff navigating dashboard | 20 | ~5m |
| `04-spike-test.js` | Sudden burst of 100 VUs on public endpoints | 100 | ~5m |
| `06-stress-public.js` | Public booking flow ramped to 150 VUs | 150 | ~8m |
| `07-stress-staff.js` | Staff authenticated routes ramped to 80 VUs | 80 | ~8m |
| `08-stress-concurrent-bookings.js` | Race condition / double-booking contention | 80 | ~5m |
| `09-soak-test.js` | Memory & connection leak detection (30m hold) | 20 | ~34m |

---

## Running Tests

Always run smoke first:
```powershell
k6 run load-tests/05-smoke-test.js
```

Normal load tests:
```powershell
k6 run load-tests/01-public-pages.js
k6 run load-tests/02-booking-submission.js
k6 run load-tests/03-staff-dashboard.js --env STAFF_EMAIL=fd@hotel.com --env STAFF_PASSWORD=password
k6 run load-tests/04-spike-test.js
```

Stress tests:
```powershell
# Public flow stress — ramps to 150 VUs
k6 run load-tests/06-stress-public.js

# Staff dashboard stress — ramps to 80 VUs
k6 run load-tests/07-stress-staff.js --env STAFF_EMAIL=fd@hotel.com --env STAFF_PASSWORD=password

# Concurrent booking contention — races 80 VUs on same room slots
k6 run load-tests/08-stress-concurrent-bookings.js --env ROOMS=101,102,103

# Soak test — 20 VUs for 30 minutes (memory/connection leak detection)
k6 run load-tests/09-soak-test.js

# Extended soak (1 hour)
k6 run load-tests/09-soak-test.js --env SOAK_DURATION=60m
```

Override base URL:
```powershell
k6 run --env BASE_URL=http://192.168.1.10:8000 load-tests/06-stress-public.js
```

Save results to JSON for analysis:
```powershell
k6 run --out json=results/stress-public.json load-tests/06-stress-public.js
```

---

## Thresholds

| Test | p(95) | p(99) | Error rate |
|------|-------|-------|------------|
| Smoke / Load | 2000ms | 4000ms | < 1% |
| Spike | 5000ms | 8000ms | < 5% |
| Stress public | 5000ms | 10000ms | < 10% |
| Stress staff | 6000ms | 12000ms | < 10% |
| Contention | 8000ms | — | 5xx < 1% |
| Soak | 3000ms | 6000ms | < 2% |

The contention test (`08`) has a special threshold: `contention_no_server_error > 99%` — the app must never return a 500 on a booking conflict, only a clean 422.

---

## Recommended Test Order

1. Smoke → confirm app is healthy
2. Public pages → baseline read performance
3. Booking submission → write throughput under load
4. Staff dashboard → authenticated session performance
5. Spike → resilience under sudden burst
6. Stress public → find the public flow breaking point
7. Stress staff → find the authenticated flow breaking point
8. Concurrent bookings → verify double-booking protection holds under race conditions
9. Soak → run overnight to detect memory/connection leaks
