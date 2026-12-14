@php
    $retryAfterSeconds = isset($exception) ? ($exception->getHeaders()['Retry-After'] ?? null) : null;
    $retryAfterMinutes = is_numeric($retryAfterSeconds) ? max(1, (int) ceil($retryAfterSeconds / 60)) : null;

    /** @var array<int, array{x: int, size: int, duration: int, delay: int}> $particles */
    $particles = [
        ['x' => 6, 'size' => 6, 'duration' => 16, 'delay' => 0],
        ['x' => 14, 'size' => 10, 'duration' => 22, 'delay' => 4],
        ['x' => 23, 'size' => 5, 'duration' => 18, 'delay' => 9],
        ['x' => 31, 'size' => 8, 'duration' => 24, 'delay' => 2],
        ['x' => 42, 'size' => 4, 'duration' => 15, 'delay' => 7],
        ['x' => 55, 'size' => 9, 'duration' => 21, 'delay' => 11],
        ['x' => 63, 'size' => 5, 'duration' => 17, 'delay' => 3],
        ['x' => 72, 'size' => 7, 'duration' => 23, 'delay' => 8],
        ['x' => 81, 'size' => 4, 'duration' => 16, 'delay' => 13],
        ['x' => 89, 'size' => 10, 'duration' => 25, 'delay' => 5],
        ['x' => 95, 'size' => 6, 'duration' => 19, 'delay' => 10],
    ];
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
            --ease-calm: cubic-bezier(0.45, 0, 0.25, 1);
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
            background: radial-gradient(ellipse at top, #fbf7f2 0%, var(--cream) 55%, #efe6dc 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* ---------- Ambient background ---------- */

        .ambient {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .blob {
            position: absolute;
            filter: blur(60px);
            opacity: 0.55;
            animation: morph 18s var(--ease-calm) infinite alternate, drift 26s var(--ease-calm) infinite alternate;
        }

        .blob--peach {
            width: 460px;
            height: 460px;
            background: var(--peach);
            top: -140px;
            left: -140px;
        }

        .blob--gold {
            width: 380px;
            height: 380px;
            background: var(--gold);
            opacity: 0.3;
            bottom: -140px;
            right: -110px;
            animation-delay: -6s, -10s;
        }

        .blob--clay {
            width: 260px;
            height: 260px;
            background: var(--clay);
            opacity: 0.18;
            top: 55%;
            left: 8%;
            animation-delay: -12s, -4s;
        }

        @keyframes morph {
            0% {
                border-radius: 42% 58% 63% 37% / 45% 40% 60% 55%;
            }

            50% {
                border-radius: 60% 40% 35% 65% / 55% 62% 38% 45%;
            }

            100% {
                border-radius: 38% 62% 50% 50% / 62% 38% 62% 38%;
            }
        }

        @keyframes drift {
            to {
                transform: translate(60px, 40px) rotate(25deg) scale(1.1);
            }
        }

        .particle {
            position: absolute;
            bottom: -20px;
            left: var(--x);
            width: var(--size);
            height: var(--size);
            border-radius: 50%;
            background: radial-gradient(circle, #fff 0%, var(--gold) 70%);
            opacity: 0;
            animation: rise var(--duration) linear var(--delay) infinite;
        }

        @keyframes rise {
            0% {
                transform: translate(0, 0) scale(0.6);
                opacity: 0;
            }

            10% {
                opacity: 0.55;
            }

            50% {
                transform: translate(28px, -55vh) scale(1);
            }

            90% {
                opacity: 0.4;
            }

            100% {
                transform: translate(-12px, -110vh) scale(0.7);
                opacity: 0;
            }
        }

        /* ---------- Card ---------- */

        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(14px) saturate(1.2);
            -webkit-backdrop-filter: blur(14px) saturate(1.2);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 28px;
            padding: 48px 40px 40px;
            text-align: center;
            box-shadow:
                0 1px 0 rgba(255, 255, 255, 0.9) inset,
                0 40px 80px -40px rgba(60, 33, 14, 0.35),
                0 0 0 1px rgba(197, 162, 103, 0.12);
            animation: card-in 1s var(--ease-calm) both;
        }

        @keyframes card-in {
            from {
                opacity: 0;
                transform: translateY(24px) scale(0.98);
            }
        }

        .reveal {
            animation: fade-up 0.9s var(--ease-calm) both;
            animation-delay: calc(var(--i) * 120ms + 300ms);
        }

        @keyframes fade-up {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
        }

        .logo {
            height: 56px;
            width: auto;
            margin-bottom: 28px;
        }

        /* ---------- Lotus emblem ---------- */

        .emblem {
            position: relative;
            width: 148px;
            height: 148px;
            margin: 0 auto 28px;
            display: grid;
            place-items: center;
        }

        .ripple {
            position: absolute;
            inset: 18px;
            border-radius: 50%;
            border: 1.5px solid var(--gold);
            opacity: 0;
            animation: ripple 6s var(--ease-calm) infinite;
        }

        .ripple:nth-child(2) {
            animation-delay: 2s;
        }

        .ripple:nth-child(3) {
            animation-delay: 4s;
        }

        @keyframes ripple {
            0% {
                transform: scale(0.75);
                opacity: 0;
            }

            15% {
                opacity: 0.55;
            }

            100% {
                transform: scale(1.35);
                opacity: 0;
            }
        }

        .halo {
            position: absolute;
            inset: 14px;
            border-radius: 50%;
            padding: 2px;
            background: conic-gradient(from 0deg, transparent 0deg, var(--gold) 90deg, var(--peach) 180deg, transparent 270deg);
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: spin 8s linear infinite;
            opacity: 0.85;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .core {
            position: relative;
            width: 104px;
            height: 104px;
            border-radius: 50%;
            background: radial-gradient(circle at 50% 35%, #fff 0%, var(--cream) 70%);
            box-shadow: 0 10px 30px -12px rgba(196, 137, 107, 0.55), inset 0 0 0 1px var(--sand);
            display: grid;
            place-items: center;
            animation: breathe 6s var(--ease-calm) infinite;
        }

        @keyframes breathe {
            50% {
                transform: scale(1.06);
                box-shadow: 0 16px 40px -12px rgba(196, 137, 107, 0.7), inset 0 0 0 1px var(--sand);
            }
        }

        .lotus {
            width: 60px;
            height: 60px;
            overflow: visible;
            animation: float 6s var(--ease-calm) infinite;
        }

        @keyframes float {
            50% {
                transform: translateY(-3px);
            }
        }

        .lotus path {
            fill: none;
            stroke-width: 1.4;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            animation: draw 1.6s var(--ease-calm) forwards, petal-fill 1.2s ease forwards;
        }

        .lotus .petal {
            stroke: var(--clay);
        }

        .lotus .petal--outer {
            stroke: var(--gold);
        }

        .lotus .water {
            stroke: var(--gold);
            opacity: 0.7;
            animation: draw 1.6s var(--ease-calm) forwards, wave 4s var(--ease-calm) 2s infinite;
        }

        .lotus path:nth-child(1) {
            animation-delay: 0.5s, 2.1s;
        }

        .lotus path:nth-child(2),
        .lotus path:nth-child(3) {
            animation-delay: 0.8s, 2.3s;
        }

        .lotus path:nth-child(4),
        .lotus path:nth-child(5) {
            animation-delay: 1.1s, 2.5s;
        }

        .lotus path:nth-child(6) {
            animation-delay: 1.4s, 2s;
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0;
            }
        }

        @keyframes petal-fill {
            to {
                fill: rgba(254, 218, 194, 0.45);
            }
        }

        @keyframes wave {
            50% {
                transform: translateX(1.5px);
            }
        }

        /* ---------- Text ---------- */

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--clay);
            margin-bottom: 12px;
        }

        .eyebrow::before,
        .eyebrow::after {
            content: '';
            width: 18px;
            height: 1px;
            background: currentColor;
            opacity: 0.5;
        }

        h1 {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 600;
            font-size: clamp(28px, 6vw, 38px);
            line-height: 1.2;
            margin: 0 0 16px;
            background: linear-gradient(100deg, var(--cocoa) 0%, var(--cocoa) 40%, var(--clay) 50%, var(--cocoa) 60%, var(--cocoa) 100%);
            background-size: 250% 100%;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: fade-up 0.9s var(--ease-calm) both, sheen 7s ease-in-out 2s infinite;
            animation-delay: 540ms, 2s;
        }

        @keyframes sheen {
            0% {
                background-position: 100% 0;
            }

            40%,
            100% {
                background-position: 0% 0;
            }
        }

        p {
            font-size: 16px;
            line-height: 1.7;
            color: var(--muted);
            margin: 0 auto 12px;
            max-width: 420px;
        }

        /* ---------- Progress ---------- */

        .progress {
            position: relative;
            width: 100%;
            max-width: 280px;
            height: 4px;
            margin: 28px auto 10px;
            border-radius: 999px;
            background: var(--sand);
            overflow: hidden;
        }

        .progress::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 40%;
            border-radius: inherit;
            background: linear-gradient(90deg, transparent, var(--gold), var(--clay), transparent);
            animation: slide 2.6s var(--ease-calm) infinite;
        }

        @keyframes slide {
            from {
                transform: translateX(-100%);
            }

            to {
                transform: translateX(250%);
            }
        }

        .status {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .status .dots span {
            display: inline-block;
            animation: blink 1.4s infinite both;
        }

        .status .dots span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .status .dots span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes blink {

            0%,
            80%,
            100% {
                opacity: 0.2;
            }

            40% {
                opacity: 1;
            }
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
            margin-bottom: 24px;
        }

        .eta .dot {
            position: relative;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--gold);
        }

        .eta .dot::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: var(--gold);
            animation: ping 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        @keyframes ping {

            75%,
            100% {
                transform: scale(2.6);
                opacity: 0;
            }
        }

        /* ---------- Button ---------- */

        .btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            border-radius: 999px;
            background: var(--navy);
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            overflow: hidden;
            box-shadow: 0 10px 24px -12px rgba(1, 29, 73, 0.6);
            transition: background 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-20deg);
            transition: left 0.6s ease;
        }

        .btn:hover {
            background: var(--cocoa);
            transform: translateY(-2px);
            box-shadow: 0 16px 28px -12px rgba(60, 33, 14, 0.55);
        }

        .btn:hover::before {
            left: 120%;
        }

        .btn svg {
            width: 16px;
            height: 16px;
            transition: transform 0.5s var(--ease-calm);
        }

        .btn:hover svg {
            transform: rotate(180deg);
        }

        .btn:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 3px;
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
                border-radius: 22px;
            }

            .logo {
                height: 44px;
                margin-bottom: 20px;
            }

            .emblem {
                width: 128px;
                height: 128px;
            }

            .core {
                width: 90px;
                height: 90px;
            }

            .lotus {
                width: 52px;
                height: 52px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                animation-delay: 0s !important;
                transition-duration: 0.01ms !important;
            }

            .particle,
            .ripple,
            .progress::after {
                display: none;
            }

            .halo {
                animation: none;
            }
        }
    </style>
</head>

<body>
    <div class="ambient" aria-hidden="true">
        <div class="blob blob--peach"></div>
        <div class="blob blob--gold"></div>
        <div class="blob blob--clay"></div>
        @foreach ($particles as $particle)
            <span class="particle"
                style="--x: {{ $particle['x'] }}%; --size: {{ $particle['size'] }}px; --duration: {{ $particle['duration'] }}s; --delay: -{{ $particle['delay'] }}s;"></span>
        @endforeach
    </div>

    <main class="card" role="main">
        <img class="logo reveal" style="--i: 0" src="{{ asset('web/logo/wellness-logo.svg') }}" alt="{{ config('app.name') }}" />

        <div class="emblem reveal" style="--i: 1" aria-hidden="true">
            <span class="ripple"></span>
            <span class="ripple"></span>
            <span class="ripple"></span>
            <span class="halo"></span>
            <div class="core">
                <svg class="lotus" viewBox="0 0 48 48">
                    <path class="petal" pathLength="1" d="M24 9C28.5 15 28.5 26 24 34C19.5 26 19.5 15 24 9Z" />
                    <path class="petal" pathLength="1" d="M24 34C17 32.5 12 26.5 12 18C18 19 22.5 24.5 24 34Z" />
                    <path class="petal" pathLength="1" d="M24 34C31 32.5 36 26.5 36 18C30 19 25.5 24.5 24 34Z" />
                    <path class="petal petal--outer" pathLength="1" d="M24 34C15 35.5 8 31.5 4.5 25C12 23 19 27 24 34Z" />
                    <path class="petal petal--outer" pathLength="1" d="M24 34C33 35.5 40 31.5 43.5 25C36 23 29 27 24 34Z" />
                    <path class="water" pathLength="1" d="M9 40.5C13 38.5 17 42.5 24 40.5C31 38.5 35 42.5 39 40.5" />
                </svg>
            </div>
        </div>

        <span class="eyebrow reveal" style="--i: 2">Scheduled maintenance</span>
        <h1>We'll be back shortly</h1>
        <p class="reveal" style="--i: 4">
            We're making a few improvements to give you a calmer, smoother experience.
            Thank you for your patience. Please check back in a little while.
        </p>

        <div class="reveal" style="--i: 5">
            <div class="progress" role="progressbar" aria-label="Maintenance in progress"></div>
            <div class="status">
                Improvements in progress<span class="dots"><span>.</span><span>.</span><span>.</span></span>
            </div>
        </div>

        @if ($retryAfterMinutes)
            <div class="reveal" style="--i: 6">
                <div class="eta">
                    <span class="dot" aria-hidden="true"></span>
                    Expected back in about {{ $retryAfterMinutes }} {{ Str::plural('minute', $retryAfterMinutes) }}
                </div>
            </div>
        @endif

        <div class="reveal" style="--i: 7">
            <a class="btn" href="{{ url()->current() }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 1 1-2.64-6.36" />
                    <path d="M21 3v6h-6" />
                </svg>
                Try again
            </a>
        </div>

        <div class="footer reveal" style="--i: 8">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </div>
    </main>
</body>

</html>
