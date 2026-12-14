@php
    $retryAfterSeconds = isset($exception) ? ($exception->getHeaders()['Retry-After'] ?? null) : null;
    $retryAfterMinutes = is_numeric($retryAfterSeconds) ? max(1, (int) ceil($retryAfterSeconds / 60)) : null;
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    @if ($retryAfterSeconds && is_numeric($retryAfterSeconds))
        <meta http-equiv="refresh" content="{{ (int) $retryAfterSeconds }}" />
    @endif
    <title>We'll be back soon &middot; {{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('web/logo/favicon_32x32.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet" />

    <style>
        :root {
            --cream: #f5f0ea;
            --sand: #e4ddd4;
            --peach: #fedac2;
            --clay: #c4896b;
            --gold: #c5a267;
            --cocoa: #3c210e;
            --navy: #011d49;
            --muted: #6b5a4c;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            font-family: 'Nunito', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--cocoa);
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.55;
            z-index: 0;
            pointer-events: none;
        }

        .blob--peach {
            width: 420px;
            height: 420px;
            background: var(--peach);
            top: -120px;
            left: -120px;
            animation: drift 14s ease-in-out infinite alternate;
        }

        .blob--gold {
            width: 360px;
            height: 360px;
            background: var(--gold);
            opacity: 0.28;
            bottom: -120px;
            right: -100px;
            animation: drift 18s ease-in-out infinite alternate-reverse;
        }

        @keyframes drift {
            to {
                transform: translate(40px, 30px) scale(1.08);
            }
        }

        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--sand);
            border-radius: 24px;
            padding: 48px 40px 40px;
            text-align: center;
            box-shadow: 0 30px 60px -30px rgba(60, 33, 14, 0.25);
        }

        .logo {
            height: 56px;
            width: auto;
            margin-bottom: 32px;
        }

        .icon {
            width: 88px;
            height: 88px;
            margin: 0 auto 28px;
            border-radius: 50%;
            background: var(--cream);
            border: 1px solid var(--sand);
            display: grid;
            place-items: center;
            position: relative;
        }

        .icon::after {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 1px solid var(--gold);
            opacity: 0;
            animation: breathe 4s ease-in-out infinite;
        }

        @keyframes breathe {
            0% {
                transform: scale(0.9);
                opacity: 0;
            }

            50% {
                opacity: 0.6;
            }

            100% {
                transform: scale(1.25);
                opacity: 0;
            }
        }

        .icon svg {
            width: 40px;
            height: 40px;
            stroke: var(--clay);
        }

        .eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--clay);
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 600;
            font-size: clamp(28px, 6vw, 38px);
            line-height: 1.2;
            margin: 0 0 16px;
            color: var(--cocoa);
        }

        p {
            font-size: 16px;
            line-height: 1.7;
            color: var(--muted);
            margin: 0 auto 12px;
            max-width: 420px;
        }

        .divider {
            width: 64px;
            height: 2px;
            background: var(--gold);
            border: 0;
            margin: 28px auto;
            opacity: 0.7;
        }

        .eta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: var(--cream);
            border: 1px solid var(--sand);
            font-size: 14px;
            font-weight: 600;
            color: var(--cocoa);
            margin-top: 8px;
        }

        .eta .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gold);
            animation: pulse 1.6s ease-in-out infinite;
        }

        @keyframes pulse {
            50% {
                opacity: 0.3;
            }
        }

        .btn {
            display: inline-block;
            margin-top: 8px;
            padding: 12px 28px;
            border-radius: 999px;
            background: var(--navy);
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .btn:hover {
            background: var(--cocoa);
            transform: translateY(-1px);
        }

        .footer {
            margin-top: 32px;
            font-size: 13px;
            color: var(--muted);
            opacity: 0.8;
        }

        @media (max-width: 480px) {
            .card {
                padding: 36px 22px 28px;
                border-radius: 20px;
            }

            .logo {
                height: 44px;
                margin-bottom: 24px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .blob,
            .icon::after,
            .eta .dot {
                animation: none;
            }
        }
    </style>
</head>

<body>
    <div class="blob blob--peach" aria-hidden="true"></div>
    <div class="blob blob--gold" aria-hidden="true"></div>

    <main class="card" role="main">
        <img class="logo" src="{{ asset('web/logo/wellness-logo.svg') }}" alt="{{ config('app.name') }}" />

        <div class="icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 21c-4.5-2.2-7-5.6-7-9.5C5 8 7.5 5.5 10.5 5.5c.6 0 1.1.1 1.5.2" />
                <path d="M12 21c4.5-2.2 7-5.6 7-9.5 0-3.5-2.5-6-5.5-6-1.8 0-3.3.9-4.2 2.3" />
                <path d="M12 21V11" />
                <path d="M12 14c-1.4-.4-2.6-1.4-3.2-2.8" />
                <path d="M12 16c1.4-.4 2.6-1.4 3.2-2.8" />
            </svg>
        </div>

        <span class="eyebrow">Scheduled maintenance</span>
        <h1>We'll be back shortly</h1>
        <p>
            We're making a few improvements to give you a calmer, smoother experience.
            Thank you for your patience. Please check back in a little while.
        </p>

        @if ($retryAfterMinutes)
            <div class="eta">
                <span class="dot" aria-hidden="true"></span>
                Expected back in about {{ $retryAfterMinutes }} {{ Str::plural('minute', $retryAfterMinutes) }}
            </div>
        @endif

        <hr class="divider" />

        <a class="btn" href="{{ url()->current() }}">Try again</a>

        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </div>
    </main>
</body>

</html>
