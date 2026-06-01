/**
 * Shared config for all load test scenarios.
 * Change BASE_URL to match your running server.
 */
export const BASE_URL = __ENV.BASE_URL || 'http://localhost:8000';

// Thresholds applied globally
export const THRESHOLDS = {
    http_req_duration: ['p(95)<2000', 'p(99)<4000'],
    http_req_failed:   ['rate<0.01'],   // <1% error rate
};

// Reusable stage presets
export const STAGES = {
    smoke: [
        { duration: '30s', target: 5 },
        { duration: '30s', target: 0 },
    ],
    load: [
        { duration: '1m',  target: 20 },   // ramp up
        { duration: '3m',  target: 20 },   // hold
        { duration: '1m',  target: 0  },   // ramp down
    ],
    stress: [
        { duration: '1m',  target: 20  },
        { duration: '2m',  target: 50  },
        { duration: '2m',  target: 100 },
        { duration: '2m',  target: 50  },
        { duration: '1m',  target: 0   },
    ],
    spike: [
        { duration: '30s', target: 5   },
        { duration: '10s', target: 100 },  // sudden spike
        { duration: '1m',  target: 100 },
        { duration: '10s', target: 5   },  // drop back
        { duration: '30s', target: 0   },
    ],
};
