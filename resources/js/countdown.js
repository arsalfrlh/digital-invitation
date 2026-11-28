
export function initializeCountdown() {

    const countdown = document.getElementById('countdown');

    if (!countdown) return;

    const daysElement = document.querySelector('[data-countdown-days]');
    const hoursElement = document.querySelector('[data-countdown-hours]');
    const minutesElement = document.querySelector('[data-countdown-minutes]');
    const secondsElement = document.querySelector('[data-countdown-seconds]');

    const statusElement = document.getElementById('countdown-status');

    // 13 Desember 2026, pukul 08.00 WIB
    const targetDate = new Date(
        '2026-12-13T08:00:00+07:00'
    ).getTime();

    function updateCountdown() {

        const now = Date.now();

        const distance = targetDate - now;

        if (distance <= 0) {

            daysElement.textContent = '00';
            hoursElement.textContent = '00';
            minutesElement.textContent = '00';
            secondsElement.textContent = '00';

            statusElement.textContent =
                'Hari bahagia telah tiba. Terima kasih atas doa Anda.';

            clearInterval(interval);

            return;

        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));

        const hours = Math.floor(
            (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
        );

        const minutes = Math.floor(
            (distance % (1000 * 60 * 60)) / (1000 * 60)
        );

        const seconds = Math.floor(
            (distance % (1000 * 60)) / 1000
        );

        daysElement.textContent = String(days).padStart(2, '0');
        hoursElement.textContent = String(hours).padStart(2, '0');
        minutesElement.textContent = String(minutes).padStart(2, '0');
        secondsElement.textContent = String(seconds).padStart(2, '0');

    }

    updateCountdown();

    const interval = setInterval(updateCountdown, 1000);

}
