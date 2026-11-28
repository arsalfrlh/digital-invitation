
export function initializeMusicPlayer() {

    const audio = document.getElementById('background-audio');
    const toggleButton = document.getElementById('music-toggle');
    const player = document.getElementById('music-player');
    const symbol = document.getElementById('music-symbol');

    if (!audio || !toggleButton || !player) {
        return null;
    }

    audio.volume = 0.4;

    function updatePlayerState() {

        const isPlaying = !audio.paused;

        player.classList.toggle('is-playing', isPlaying);

        toggleButton.setAttribute(
            'aria-label',
            isPlaying ? 'Jeda musik' : 'Putar musik'
        );

        if (symbol) {
            symbol.textContent = isPlaying ? 'Ⅱ' : '♫';
        }

    }

    async function start() {

        try {

            await audio.play();

        } catch (error) {

            console.warn('Audio tidak dapat diputar:', error);

        }

        updatePlayerState();

    }

    function toggle() {

        if (audio.paused) {

            start();

        } else {

            audio.pause();

            updatePlayerState();

        }

    }

    audio.addEventListener('play', updatePlayerState);
    audio.addEventListener('pause', updatePlayerState);
    audio.addEventListener('ended', updatePlayerState);

    toggleButton.addEventListener('click', toggle);

    return {
        start,
        toggle
    };

}
