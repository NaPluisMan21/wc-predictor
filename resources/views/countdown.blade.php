<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Countdown') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite('resources/css/countdown.css')
    </head>
    <body>
        @if (Route::has('login'))
            <nav class="top-nav">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn">Login</a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    @endif
                @endauth
            </nav>
        @endif

        <span class="badge">World Cup 2026</span>

        <div>
            <h1 class="title">The countdown to the <span>World Cup</span> is on</h1>
        </div>

        <div id="countdown" class="countdown" role="timer" aria-live="off">
            <div class="unit"><span class="value" id="days">--</span><span class="label">Days</span></div>
            <div class="unit"><span class="value" id="hours">--</span><span class="label">Hours</span></div>
            <div class="unit"><span class="value" id="minutes">--</span><span class="label">Minutes</span></div>
            <div class="unit"><span class="value" id="seconds">--</span><span class="label">Seconds</span></div>
        </div>

        <p class="kickoff">Kickoff: {{ $kickoff?->timezone('Europe/Amsterdam')->format('F j, Y · H:i') ?? 'TBD' }} (CEST)</p>

        <script>
            (function () {
                const kickoff = new Date("{{ $kickoff?->toIsoString() ?? '' }}").getTime();
                const countdown = document.getElementById("countdown");
                const fields = {
                    days: document.getElementById("days"),
                    hours: document.getElementById("hours"),
                    minutes: document.getElementById("minutes"),
                    seconds: document.getElementById("seconds"),
                };

                const pad = (value) => String(value).padStart(2, "0");

                function tick() {
                    const distance = kickoff - Date.now();

                    if (distance <= 0) {
                        countdown.innerHTML = '<p class="live">🎉 The World Cup is here! 🎉</p>';
                        clearInterval(timer);
                        return;
                    }

                    const day = 1000 * 60 * 60 * 24;
                    const hour = 1000 * 60 * 60;
                    const minute = 1000 * 60;

                    fields.days.textContent = Math.floor(distance / day);
                    fields.hours.textContent = pad(Math.floor((distance % day) / hour));
                    fields.minutes.textContent = pad(Math.floor((distance % hour) / minute));
                    fields.seconds.textContent = pad(Math.floor((distance % minute) / 1000));
                }

                const timer = setInterval(tick, 1000);
                tick();
            })();
        </script>
    </body>
</html>
