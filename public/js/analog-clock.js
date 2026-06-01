// Analog Clock Functionality
class AnalogClock {
    constructor(clockId, timezone) {
        this.clockId = clockId;
        this.timezone = timezone;
        this.hourHand = document.querySelector(`#${clockId} .hour-hand`);
        this.minuteHand = document.querySelector(`#${clockId} .minute-hand`);
        this.secondHand = document.querySelector(`#${clockId} .second-hand`);
        this.digitalTime = document.querySelector(`#${clockId}-digital`);
        this.dateDisplay = document.querySelector(`#${clockId}-date`);
    }

    updateClock() {
        const now = new Date();
        const timeString = now.toLocaleString('en-US', { timeZone: this.timezone });
        const time = new Date(timeString);

        const hours = time.getHours() % 12;
        const minutes = time.getMinutes();
        const seconds = time.getSeconds();

        // Calculate degrees
        const secondDegrees = (seconds / 60) * 360;
        const minuteDegrees = (minutes / 60) * 360 + (seconds / 60) * 6;
        const hourDegrees = (hours / 12) * 360 + (minutes / 60) * 30;

        // Apply rotation
        if (this.secondHand) {
            this.secondHand.style.transform = `rotate(${secondDegrees}deg)`;
        }
        if (this.minuteHand) {
            this.minuteHand.style.transform = `rotate(${minuteDegrees}deg)`;
        }
        if (this.hourHand) {
            this.hourHand.style.transform = `rotate(${hourDegrees}deg)`;
        }

        // Update digital time display
        if (this.digitalTime) {
            const displayHours = time.getHours();
            const displayMinutes = minutes.toString().padStart(2, '0');
            const displaySeconds = seconds.toString().padStart(2, '0');
            this.digitalTime.textContent = `${displayHours.toString().padStart(2, '0')}:${displayMinutes}:${displaySeconds}`;
        }

        // Update date display
        if (this.dateDisplay) {
            const options = { month: 'short', day: 'numeric', year: 'numeric' };
            this.dateDisplay.textContent = time.toLocaleDateString('en-US', options);
        }
    }

    start() {
        this.updateClock();
        setInterval(() => this.updateClock(), 1000);
    }
}

// Initialize clocks when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const clocks = [
        { id: 'manila-clock', timezone: 'Asia/Manila' },
        { id: 'newyork-clock', timezone: 'America/New_York' },
        { id: 'london-clock', timezone: 'Europe/London' },
        { id: 'tokyo-clock', timezone: 'Asia/Tokyo' }
    ];

    clocks.forEach(clockConfig => {
        const clockElement = document.getElementById(clockConfig.id);
        if (clockElement) {
            const clock = new AnalogClock(clockConfig.id, clockConfig.timezone);
            clock.start();
        }
    });
});
