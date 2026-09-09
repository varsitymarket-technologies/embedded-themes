<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skyf | Premium Vape StorE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=BBH+Hegarty&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        void: '#08070C',
                        ink: '#121019',
                        ink2: '#1A1724',
                        mist: '#8E889F',
                        bone: '#F3F1F8',
                        veil: { DEFAULT: '#7C5CFF', bright: '#B79CFF', dim: '#5B43BF' },
                        signal: '#5EEAD4'
                    },
                    fontFamily: {
                        display: ['"Space Grotesk"', 'sans-serif'],
                        body: ['"Inter"', 'sans-serif'],
                        mono: ['"Space Mono"', 'monospace']
                    },
                    boxShadow: {
                        glow: '0 0 60px -10px rgba(124,92,255,0.35)'
                    }
                }
            }
        }
    </script>
    <style>
        * {
            -webkit-tap-highlight-color: transparent;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #08070C;
        }

        ::selection {
            background: #7C5CFF;
            color: #08070C;
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #08070C;
        }

        ::-webkit-scrollbar-thumb {
            background: #241F33;
            border-radius: 8px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #352D4D;
        }

        *:focus-visible {
            outline: 2px solid #7C5CFF;
            outline-offset: 3px;
            border-radius: 2px;
        }

        .skyf-font {
            font-family: "BBH Hegarty", sans-serif;
            font-weight: 400;
            font-style: normal;
            letter-spacing: 2px !important;
        }


        skyf-logo {
            max-width: 6rem !important;
        }


        @keyframes drift {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(40px, -50px) scale(1.05);
            }

            66% {
                transform: translate(-30px, 30px) scale(0.97);
            }
        }

        .orb {
            filter: blur(90px);
            animation: drift 20s ease-in-out infinite;
        }

        .orb-slow {
            animation-duration: 28s;
        }

        .glow {
            position: relative;
        }

        .glow::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 50%), rgba(124, 92, 255, 0.16), transparent 60%);
            opacity: 0;
            transition: opacity .45s ease;
            z-index: 1;
        }

        .glow:hover::before,
        .glow:focus-within::before {
            opacity: 1;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .view-enter {
            animation: fadeSlide .55s cubic-bezier(.16, 1, .3, 1) both;
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .8s cubic-bezier(.16, 1, .3, 1), transform .8s cubic-bezier(.16, 1, .3, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .stagger>* {
            opacity: 0;
            transform: translateY(16px);
            animation: fadeSlide .7s cubic-bezier(.16, 1, .3, 1) forwards;
        }

        .stagger>*:nth-child(1) {
            animation-delay: .05s;
        }

        .stagger>*:nth-child(2) {
            animation-delay: .15s;
        }

        .stagger>*:nth-child(3) {
            animation-delay: .25s;
        }

        .stagger>*:nth-child(4) {
            animation-delay: .35s;
        }

        .hairline {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.14), transparent);
            height: 1px;
        }

        .navbar {
            transition: background-color .4s ease, border-color .4s ease, backdrop-filter .4s ease;
        }

        .navbar.scrolled {
            background-color: rgba(8, 7, 12, 0.72);
            border-color: rgba(255, 255, 255, 0.08);
        }

        .drawer {
            transition: transform .5s cubic-bezier(.16, 1, .3, 1);
        }

        .scrim {
            transition: opacity .4s ease;
        }

        .swatch {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .swatch:hover {
            transform: translateY(-2px);
        }

        .swatch.active {
            box-shadow: 0 0 0 2px #7C5CFF, 0 0 0 4px rgba(124, 92, 255, 0.25);
        }

        input[type="text"]::placeholder,
        input[type="email"]::placeholder,
        input[type="search"]::placeholder {
            color: #5B5667;
        }

        input[type="text"],
        input[type="email"],
        input[type="search"],
        input[type="tel"],
        textarea,
        select {
            background: rgba(255, 255, 255, 0.03);
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .001ms !important;
                scroll-behavior: auto !important;
            }
        }

        .text-balance {
            text-wrap: balance;
        }
    </style>
</head>