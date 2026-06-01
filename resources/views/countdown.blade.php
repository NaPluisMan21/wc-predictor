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

        <style>
            :root {
                --bg-start: #0b3d2e;
                --bg-end: #03110c;
                --accent: #f8b803;
                --accent-soft: #ffd95a;
                --text: #f4f7f5;
                --muted: #9db5aa;
                --card: rgba(255, 255, 255, 0.06);
                --card-border: rgba(255, 255, 255, 0.12);
            }

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 2.5rem;
                padding: 2rem 1.5rem;
                font-family: "Instrument Sans", ui-sans-serif, system-ui, sans-serif;
                color: var(--text);
                background: radial-gradient(circle at 50% 0%, var(--bg-start), var(--bg-end) 70%);
                text-align: center;
                overflow-x: hidden;
            }

            .badge {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.4rem 1rem;
                border: 1px solid var(--card-border);
                border-radius: 999px;
                font-size: 0.8rem;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: var(--accent-soft);
                background: var(--card);
            }

            .title {
                font-size: clamp(2.25rem, 7vw, 4.5rem);
                font-weight: 800;
                line-height: 1.05;
                letter-spacing: -0.02em;
            }

            .title span {
                color: var(--accent);
            }

            .countdown {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: clamp(0.75rem, 3vw, 1.75rem);
            }

            .unit {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
                min-width: clamp(4.5rem, 18vw, 7.5rem);
                padding: 1.25rem 1rem;
                background: var(--card);
                border: 1px solid var(--card-border);
                border-radius: 1rem;
                backdrop-filter: blur(8px);
            }

            .unit .value {
                font-size: clamp(2.25rem, 8vw, 4rem);
                font-weight: 800;
                font-variant-numeric: tabular-nums;
                line-height: 1;
                color: var(--accent-soft);
            }

            .unit .label {
                font-size: 0.75rem;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--muted);
            }

            .kickoff {
                color: var(--muted);
                font-size: 0.9rem;
            }

            .live {
                font-size: clamp(1.5rem, 5vw, 2.25rem);
                font-weight: 700;
                color: var(--accent);
            }
        </style>
    </head>
    <body>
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

        <p class="kickoff">Kickoff: June 11, 2026 · 21:00</p>

        <script>
            (function () {
                const kickoff = new Date("2026-06-11T19:00:00Z").getTime();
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
