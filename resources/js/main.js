
import '../css/style.css';
import '../css/responsive.css';
import '../css/animation.css';

import { initializeMusicPlayer } from './music-player.js';
import { initializeCountdown } from './countdown.js';
import { initializeMap } from './map.js';
import { initializeGuestbook } from './guestbook.js';

document.addEventListener('DOMContentLoaded', () => {

    const cover = document.getElementById('hero-cover');
    const content = document.getElementById('invitation-content');
    const openButton = document.getElementById('open-invitation');
    const musicPlayerElement = document.getElementById('music-player');

    const musicPlayer = initializeMusicPlayer();

    initializeCountdown();
    initializeMap();
    initializeGuestbook();

    openButton?.addEventListener('click', () => {

        // Tutup opening screen
        cover?.classList.add('is-hidden');

        // Buka halaman undangan
        content?.classList.add('is-visible');

        document.body.classList.remove('is-locked');

        // Tampilkan music player
        musicPlayerElement?.classList.add('is-visible');

        // Mulai musik setelah interaksi pengguna
        musicPlayer?.start();

    });

});
