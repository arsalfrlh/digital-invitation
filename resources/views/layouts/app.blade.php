
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#123B30">
    <meta name="description" content="Undangan Tasyakuran Khitan Diandra Darmawansa, Minggu 13 Desember 2026.">

    <title>@yield('title', 'Undangan Khitan Diandra Darmawansa')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @fonts

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="invitation-page is-locked">

    @yield('content')

    <!-- Background Music -->
    <audio
        id="background-audio"
        src="{{ asset('assets/music/sholawat.mp3') }}"
        loop
        preload="none">
    </audio>

    <!-- Floating Music Player -->
    <div class="music-player" id="music-player">

        <button
            type="button"
            class="music-player__button"
            id="music-toggle"
            aria-label="Putar musik">

            <span class="music-player__symbol" id="music-symbol">
                ♫
            </span>

        </button>

        <div class="music-player__info">
            <strong>Now Playing</strong>
            <span>Islamic Instrumental</span>
        </div>

        <span class="music-player__equalizer" id="music-equalizer">
            <i></i>
            <i></i>
            <i></i>
            <i></i>
        </span>

    </div>

    <!-- Flash Message -->
    <div
        id="flash-message"
        data-type="{{ session('success') ? 'success' : ($errors->any() ? 'error' : '') }}"
        data-message="{{ session('success') ?? $errors->first() }}"
        hidden>
    </div>

</body>
</html>
