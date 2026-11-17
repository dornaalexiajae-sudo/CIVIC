<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#10251d">
    <title>Report a hazard — CivicPatrol Panabo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    <style>
        :root {
            --ease-out: cubic-bezier(.2, .7, .25, 1);
            --ease-spring: cubic-bezier(.16, 1, .3, 1);
            --rv-dur: .68s;
            --rv-item-dur: .52s;
        }

        html {
            scrollbar-gutter: stable
        }

        ::-webkit-scrollbar {
            width: 10px
        }

        ::-webkit-scrollbar-track {
            background: #111412
        }

        ::-webkit-scrollbar-thumb {
            background: #111412;
            border-radius: 5px
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #111412
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #111412 #111412
        }

        a,
        button,
        [role="button"] {
            -webkit-tap-highlight-color: transparent
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 3px solid rgba(17, 20, 18, .42);
            outline-offset: 2px;
        }

        /* ---------- single reveal system (all pages, all hooks) ---------- */
        .js-reveal .reveal,
        .js-reveal .faq-reveal,
        .js-reveal .section-reveal {
            opacity: 0;
            transform: translate3d(var(--faq-x, var(--section-x, 0)), 24px, 0) scale(.99);
            transition: opacity var(--rv-dur) var(--ease-out),
                transform calc(var(--rv-dur) + .1s) var(--ease-out);
            will-change: opacity, transform;
        }

        .js-reveal .reveal.reveal-from-left {
            transform: translate3d(-34px, 16px, 0)
        }

        .js-reveal .reveal.reveal-from-right {
            transform: translate3d(34px, 16px, 0)
        }

        .js-reveal .reveal.active,
        .js-reveal .faq-reveal.is-visible,
        .js-reveal .section-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .js-reveal .cascade-item,
        .js-reveal .rainfall-item {
            opacity: 0;
            transform: translate3d(var(--rain-x, var(--cascade-x, 0)), -18px, 0) scale(.985);
            transform-origin: center;
            transition: opacity var(--rv-item-dur) var(--ease-out),
                transform calc(var(--rv-item-dur) + .12s) var(--ease-spring);
            transition-delay: var(--rain-delay, var(--cascade-delay, 0ms));
        }

        .js-reveal .reveal.active .cascade-item,
        .js-reveal .faq-reveal.is-visible .rainfall-item,
        .js-reveal .section-reveal.is-visible .cascade-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* ---------- shared footer hardening (replaces per-page override blocks) ---------- */
        body>footer,
        body>.site-footer,
        body>.footer {
            flex-shrink: 0;
            width: 100%;
            background: #111412 !important;
            background-image: none !important;
            color: rgba(255, 255, 255, .68);
        }

        body>footer .footer-link,
        body>.site-footer .footer-link {
            color: rgba(255, 255, 255, .64);
            text-decoration: none;
            transition: color .2s ease;
        }

        body>footer .footer-link:hover {
            color: #ffc414
        }

        body>footer .col-lg-2 .footer-link {
            text-decoration: none !important
        }

        /* ---------- reduced motion: single guard for every page ---------- */
        @media (prefers-reduced-motion:reduce) {
            html {
                scroll-behavior: auto
            }

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                transition-delay: 0ms !important;
            }

            .js-reveal .reveal,
            .js-reveal .faq-reveal,
            .js-reveal .section-reveal,
            .js-reveal .cascade-item,
            .js-reveal .rainfall-item {
                opacity: 1 !important;
                transform: none !important
            }
        }

        /* ---------- pages that opt into the navbar offset variable ---------- */
        @media (max-width:767.98px) {
            body {
                padding-top: var(--nav-h-mobile, 66px)
            }
        }

        /* ---------- page-specific ---------- */
        :root {
            --ink: #111412;
            --muted: #708078;
            --forest: #111412;
            --forest-deep: #111412;
            --green: #111412;
            --lime: #ffc414;
            --canvas: #f5f6f4;
            --line: #e5e7e3;
            --shadow: 0 18px 55px rgba(17, 20, 18, .08)
        }

        .picker-map {
            height: 280px;
            width: 100%;
            z-index: 1;
            cursor: crosshair
        }

        .leaflet-container {
            font: inherit
        }

        .picker-pin {
            background: none;
            border: 0;
            color: #d84d4d;
            font-size: 2.3rem;
            line-height: 1;
            filter: drop-shadow(0 3px 4px rgba(0, 0, 0, .3))
        }

        .leaflet-control-zoom a {
            color: #173d2a !important
        }

        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            margin: 0;
            padding-top: var(--nav-h, 76px);
            color: var(--ink);
            background: var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif
        }

        main {
            flex: 1 0 auto
        }

        a {
            text-decoration: none
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 46px 0 38px;
            color: #fff;
            background: radial-gradient(ellipse at 83% 5%, rgba(255, 196, 20, .16), transparent 31%), linear-gradient(125deg, #111412 0%, #111412 100%)
        }

        .hero::after {
            position: absolute;
            right: -58px;
            bottom: -168px;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            box-shadow: 0 0 0 38px rgba(255, 255, 255, .025), 0 0 0 78px rgba(255, 255, 255, .02);
            content: "";
            pointer-events: none
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 13px;
            color: var(--lime);
            font-size: .75rem;
            font-weight: 750;
            letter-spacing: .13em;
            text-transform: uppercase
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--lime);
            box-shadow: 0 0 0 4px rgba(255, 196, 20, .13)
        }

        .hero h1 {
            max-width: 650px;
            margin: 0;
            font-size: clamp(1.8rem, 4vw, 2.65rem);
            font-weight: 780;
            letter-spacing: -.04em;
            line-height: 1.12
        }

        .hero p {
            max-width: 590px;
            margin: 12px 0 0;
            color: rgba(255, 255, 255, .69);
            font-size: .99rem;
            line-height: 1.65
        }

        .page-wrap {
            position: relative;
            z-index: 1;
            margin-top: -1px;
            padding: 28px 0 70px
        }

        .progress-shell {
            display: flex;
            align-items: center;
            max-width: 760px;
            margin: 0 auto 28px;
            padding: 15px 20px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(17, 20, 18, .045)
        }

        .progress-step {
            display: flex;
            flex: 1;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: #98a59c
        }

        .progress-step:not(:last-child)::after {
            flex: 1;
            height: 1px;
            margin: 0 12px;
            background: #e7e9e6;
            content: ""
        }

        .progress-step.active {
            color: var(--forest)
        }

        .progress-step.done {
            color: var(--green)
        }

        .step-circle {
            display: grid;
            flex: 0 0 31px;
            place-items: center;
            width: 31px;
            height: 31px;
            border: 1px solid #e0e2df;
            border-radius: 50%;
            font-size: .81rem;
            font-weight: 750;
            transition: background-color .25s ease, color .25s ease, border-color .25s ease, box-shadow .25s ease
        }

        .progress-step.active .step-circle {
            color: #fff;
            background: var(--forest);
            border-color: var(--forest);
            box-shadow: 0 0 0 4px rgba(17, 20, 18, .1)
        }

        .progress-step.done .step-circle {
            color: #fff;
            background: var(--green);
            border-color: var(--green)
        }

        .step-label {
            white-space: nowrap;
            font-size: .78rem;
            font-weight: 700
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            align-items: start;
            gap: 22px
        }

        .form-card,
        .side-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow)
        }

        .form-card {
            position: relative;
            overflow: hidden
        }

        .rain-transition {
            position: absolute;
            z-index: 5;
            inset: 0;
            display: none;
            overflow: hidden;
            pointer-events: none;
            background: linear-gradient(180deg, rgba(117, 168, 183, .22), rgba(226, 241, 244, .78))
        }

        .rain-transition.is-raining {
            display: block;
            animation: rain-wash 2s ease-in-out both
        }

        .rain-drop {
            position: absolute;
            top: -36px;
            left: var(--drop-x);
            width: 2px;
            height: var(--drop-height);
            opacity: 0;
            border-radius: 50%;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0), rgba(92, 151, 172, .75));
            animation: rainfall var(--drop-duration) linear var(--drop-delay) both
        }

        @keyframes rainfall {
            0% {
                opacity: 0;
                transform: translateY(-10px) translateX(0)
            }

            12% {
                opacity: .8
            }

            100% {
                opacity: 0;
                transform: translateY(calc(100% + 70px)) translateX(-12px)
            }
        }

        @keyframes rain-wash {
            0% {
                opacity: 0
            }

            22% {
                opacity: 1
            }

            62% {
                opacity: .94
            }

            100% {
                opacity: 0
            }
        }

        .form-intro {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding: 25px 28px 21px;
            border-bottom: 1px solid #eff0ee
        }

        .form-intro h2 {
            margin: 0 0 5px;
            font-size: 1.15rem;
            font-weight: 760;
            letter-spacing: -.02em
        }

        .form-intro p {
            margin: 0;
            color: var(--muted);
            font-size: .86rem
        }

        .required-note {
            flex: 0 0 auto;
            margin-top: 3px;
            color: var(--muted);
            font-size: .75rem
        }

        .required-note b {
            color: #d84d4d
        }

        .form-body {
            padding: 25px 28px 28px
        }

        .wizard-panel[hidden] {
            display: none !important
        }

        .wizard-panel.is-entering {
            animation: wizard-enter .36s var(--ease-out) both
        }

        @keyframes wizard-enter {
            from {
                opacity: 0;
                transform: translateX(18px)
            }

            to {
                opacity: 1;
                transform: translateX(0)
            }
        }

        .wizard-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #eff0ee
        }

        .wizard-controls .submit-btn {
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease
        }

        .wizard-back {
            min-height: 46px;
            padding: .65rem 1rem;
            color: var(--forest);
            background: #fff;
            border: 1px solid #e0e2df;
            border-radius: 10px;
            font-weight: 700;
            transition: background-color .2s ease
        }

        .wizard-back:hover {
            background: #f6f7f5
        }

        .review-list {
            display: grid;
            gap: 0;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .review-list li {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 12px 0;
            border-bottom: 1px solid #eff0ee
        }

        .review-list li span:first-child {
            color: var(--muted);
            font-size: .82rem
        }

        .review-list li strong {
            max-width: 65%;
            text-align: right;
            overflow-wrap: anywhere;
            font-size: .84rem
        }

        .form-section+.form-section {
            margin-top: 27px;
            padding-top: 25px;
            border-top: 1px solid #eff0ee
        }

        .section-heading {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 16px
        }

        .section-number {
            display: grid;
            flex: 0 0 29px;
            place-items: center;
            width: 29px;
            height: 29px;
            color: var(--green);
            background: #eff0ef;
            border-radius: 9px;
            font-size: .78rem;
            font-weight: 800
        }

        .section-heading h3 {
            margin: 1px 0 3px;
            font-size: .97rem;
            font-weight: 760
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: .79rem
        }

        .form-label {
            margin-bottom: 7px;
            color: #1c211e;
            font-size: .81rem;
            font-weight: 700
        }

        .form-label .req {
            color: #d84d4d
        }

        .form-control,
        .form-select {
            min-height: 46px;
            color: var(--ink);
            border-color: #e0e2df;
            border-radius: 10px;
            font-size: .89rem;
            box-shadow: none !important;
            transition: border-color .2s ease, box-shadow .2s ease
        }

        textarea.form-control {
            min-height: 108px;
            resize: vertical
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #7e8878;
            box-shadow: 0 0 0 3px rgba(17, 20, 18, .1) !important
        }

        .form-control::placeholder {
            color: #a1aca4
        }

        .hint {
            margin-top: 6px;
            color: #86938a;
            font-size: .74rem
        }

        .location-panel {
            overflow: hidden;
            border: 1px solid #e4e6e2;
            border-radius: 14px
        }

        .location-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 15px;
            background: #f9f9f9
        }

        .location-copy {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0
        }

        .location-icon {
            display: grid;
            flex: 0 0 37px;
            place-items: center;
            width: 37px;
            height: 37px;
            color: var(--green);
            background: #eeefed;
            border-radius: 11px;
            font-size: 1.05rem
        }

        .location-copy strong {
            display: block;
            font-size: .83rem
        }

        .location-copy small {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: .74rem
        }

        .btn-detect {
            flex: 0 0 auto;
            padding: .63rem .86rem;
            color: var(--green);
            background: #fff;
            border: 1px solid #d8dad6;
            border-radius: 9px;
            font-size: .77rem;
            font-weight: 750;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease
        }

        .btn-detect:hover {
            color: #fff;
            background: var(--green);
            border-color: var(--green)
        }

        .map-placeholder {
            position: relative;
            display: grid;
            min-height: 158px;
            overflow: hidden;
            place-items: center;
            background-color: #eff0ee;
            background-image: linear-gradient(30deg, transparent 47%, rgba(112, 120, 106, .12) 48%, rgba(112, 120, 106, .12) 51%, transparent 52%), linear-gradient(145deg, transparent 46%, rgba(112, 120, 106, .1) 47%, rgba(112, 120, 106, .1) 50%, transparent 51%), radial-gradient(#c2c6bf .8px, transparent .8px);
            background-size: 100% 100%, 100% 100%, 15px 15px
        }

        .map-road {
            position: absolute;
            width: 120%;
            height: 13px;
            background: rgba(255, 255, 255, .78);
            border: 1px solid rgba(145, 153, 139, .22);
            transform: rotate(-13deg)
        }

        .map-road.road-two {
            width: 80%;
            height: 10px;
            transform: rotate(62deg)
        }

        .map-pin {
            position: relative;
            z-index: 1;
            display: grid;
            width: 43px;
            height: 43px;
            place-items: center;
            color: #fff;
            background: #d84d4d;
            border: 4px solid rgba(255, 255, 255, .85);
            border-radius: 50% 50% 50% 4px;
            box-shadow: 0 6px 15px rgba(65, 66, 46, .22);
            transform: rotate(-45deg)
        }

        .map-pin i {
            transform: rotate(45deg)
        }

        .map-caption {
            position: absolute;
            right: 12px;
            bottom: 10px;
            z-index: 1;
            padding: 5px 8px;
            color: #5a6056;
            background: rgba(255, 255, 255, .9);
            border: 1px solid rgba(225, 227, 223, .9);
            border-radius: 6px;
            font-size: .68rem;
            font-weight: 650
        }

        .coords-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 13px;
            color: #657369;
            background: #fff;
            font-size: .74rem
        }

        .coords-value {
            color: var(--forest);
            font-weight: 700
        }

        .upload-zone {
            position: relative;
            display: block;
            padding: 22px 15px;
            text-align: center;
            background: #fafbfa;
            border: 1.5px dashed #d2d5d0;
            border-radius: 13px;
            cursor: pointer;
            transition: background-color .2s ease, border-color .2s ease
        }

        .upload-zone:hover,
        .upload-zone.dragover {
            background: #f4f5f4;
            border-color: #7a8274
        }

        .upload-icon {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            margin: 0 auto 9px;
            color: var(--green);
            background: #eeefed;
            border-radius: 13px;
            font-size: 1.1rem
        }

        .upload-zone strong {
            display: block;
            color: #1c211e;
            font-size: .84rem
        }

        .upload-zone strong span {
            color: var(--green)
        }

        .upload-zone small {
            display: block;
            margin-top: 5px;
            color: #87948b;
            font-size: .72rem
        }

        .upload-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%)
        }

        .photo-preview {
            display: none;
            align-items: center;
            gap: 11px;
            margin-top: 12px;
            padding: 9px 11px;
            background: #f7f8f7;
            border: 1px solid #e5e7e4;
            border-radius: 10px
        }

        .photo-preview.visible {
            display: flex
        }

        .photo-thumb {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 8px
        }

        .photo-meta {
            flex: 1;
            min-width: 0
        }

        .photo-meta strong {
            display: block;
            overflow: hidden;
            font-size: .77rem;
            text-overflow: ellipsis;
            white-space: nowrap
        }

        .photo-meta small {
            color: var(--muted);
            font-size: .69rem
        }

        .remove-photo {
            padding: 5px 8px;
            color: #a94442;
            background: transparent;
            border: 0;
            font-size: .75rem;
            font-weight: 700
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px
        }

        .privacy-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 15px;
            padding: 12px 13px;
            color: #637166;
            background: #f8f8f8;
            border: 1px solid #eaece9;
            border-radius: 10px;
            font-size: .75rem;
            line-height: 1.5
        }

        .privacy-note i {
            margin-top: 1px;
            color: var(--green)
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #eff0ee
        }

        .form-actions small {
            color: #86938a;
            font-size: .74rem
        }

        .submit-btn {
            min-height: 48px;
            padding: .72rem 1.25rem;
            color: #fff;
            background: var(--green);
            border: 0;
            border-radius: 10px;
            font-size: .88rem;
            font-weight: 760;
            box-shadow: 0 5px 12px rgba(17, 20, 18, .16);
            transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease
        }

        .submit-btn:hover {
            color: #fff;
            background: #111412;
            transform: translateY(-1px)
        }

        .sidebar {
            display: grid;
            gap: 15px
        }

        .side-card {
            padding: 19px;
            box-shadow: 0 10px 28px rgba(17, 20, 18, .045)
        }

        .side-card h3 {
            margin: 0 0 12px;
            font-size: .91rem;
            font-weight: 760
        }

        .side-card p {
            margin: 0;
            color: var(--muted);
            font-size: .78rem;
            line-height: 1.6
        }

        .tip-icon {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            margin-bottom: 13px;
            color: #7a6514;
            background: #fff5d6;
            border-radius: 11px;
            font-size: 1rem
        }

        .help-list {
            display: grid;
            gap: 13px;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .help-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #666d61;
            font-size: .77rem;
            line-height: 1.45
        }

        .help-list i {
            margin-top: 1px;
            color: var(--green)
        }

        .emergency-card {
            color: #fff;
            background: var(--forest);
            border-color: var(--forest)
        }

        .emergency-card h3 {
            color: #fff
        }

        .emergency-card p {
            color: rgba(255, 255, 255, .72)
        }

        .hotline {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 14px;
            padding: 11px 12px;
            color: #fff;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 10px;
            transition: background-color .2s ease
        }

        .hotline:hover {
            background: rgba(255, 255, 255, .14)
        }

        .hotline i {
            color: var(--lime)
        }

        .hotline strong {
            font-size: .87rem
        }

        .hotline small {
            display: block;
            color: rgba(255, 255, 255, .65);
            font-size: .67rem
        }

        .emergency-strip {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 48px;
            margin-bottom: 16px;
            padding: 10px 14px;
            color: #fff;
            font-size: .88rem;
            line-height: 1.35;
            text-decoration: none;
            background: var(--forest);
            border-radius: 12px
        }

        .emergency-strip i {
            flex: 0 0 auto;
            color: var(--lime);
            font-size: 1.1rem
        }

        .emergency-strip strong {
            color: var(--lime)
        }

        .emergency-strip:hover,
        .emergency-strip:focus-visible {
            color: #fff;
            background: var(--forest-deep)
        }

        .emergency-strip:focus-visible {
            outline: 3px solid var(--lime);
            outline-offset: 2px
        }

        /* From 768px the sidebar sits beside the form: lead it with the hotline card so it is the one
           call prompt above the fold (the .emergency-strip covers phones, where the sidebar stacks below). */
        @media (min-width:768px) {
            .sidebar .emergency-card {
                order: -1
            }
        }

        /* Urgent flag (step 1): big tap target + high-contrast hotline callout */
        .urgent-block {
            margin-bottom: 22px
        }

        .urgent-toggle {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 56px;
            margin: 0;
            padding: 12px 14px;
            cursor: pointer;
            background: #fff8eb;
            border: 2px solid #e0b252;
            border-radius: 12px;
            transition: background-color .2s ease, border-color .2s ease
        }

        .urgent-toggle:has(.urgent-input:checked) {
            background: #fdecea;
            border-color: #b42318
        }

        .urgent-toggle:has(.urgent-input:focus-visible) {
            outline: 3px solid #b42318;
            outline-offset: 2px
        }

        .urgent-input {
            flex: 0 0 auto;
            width: 26px;
            height: 26px;
            margin: 0;
            cursor: pointer;
            accent-color: #b42318
        }

        .urgent-text {
            color: var(--ink);
            font-size: .95rem;
            line-height: 1.35
        }

        .urgent-text small {
            display: block;
            color: #5b4a2a;
            font-size: .82rem
        }

        .urgent-callout {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 10px;
            padding: 12px 14px;
            color: #fff;
            font-size: .92rem;
            font-weight: 600;
            line-height: 1.45;
            background: #9f1c12;
            border-radius: 12px
        }

        .urgent-callout[hidden] {
            display: none
        }

        .urgent-callout i {
            flex: 0 0 auto;
            margin-top: 2px;
            color: #ffd6d1
        }

        .urgent-callout .urgent-call {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: fit-content;
            min-height: 44px;
            margin-top: 10px;
            padding: 8px 16px;
            color: #9f1c12;
            font-weight: 800;
            text-decoration: none;
            background: #fff;
            border-radius: 10px
        }

        .urgent-callout .urgent-call i {
            margin: 0;
            color: #9f1c12
        }

        .urgent-callout .urgent-call:focus-visible {
            outline: 3px solid #fff;
            outline-offset: 2px;
            border-radius: 4px
        }

        .success-message {
            display: none;
            margin-bottom: 20px;
            padding: 15px 17px;
            color: #215c35;
            background: #eaf6ec;
            border: 1px solid #cce6d0;
            border-radius: 12px
        }

        .success-message.show {
            display: block
        }

        .success-message strong {
            display: block;
            margin-bottom: 3px
        }

        @media (max-width:991.98px) {
            .layout {
                grid-template-columns: minmax(0, 1fr) 260px;
                gap: 16px
            }

            .form-body,
            .form-intro {
                padding-right: 22px;
                padding-left: 22px
            }
        }

        @media (max-width:767.98px) {
            .hero {
                padding: 34px 0 30px
            }

            .page-wrap {
                padding-top: 20px
            }

            .layout {
                grid-template-columns: 1fr
            }

            .sidebar {
                grid-template-columns: 1fr 1fr
            }

            .emergency-card {
                grid-column: 1/-1
            }

            .progress-shell {
                padding: 12px 13px
            }

            .progress-step {
                gap: 7px
            }

            .progress-step:not(:last-child)::after {
                margin: 0 6px
            }

            .step-label {
                font-size: .68rem
            }
        }

        @media (max-width:575.98px) {
            .form-intro {
                padding: 20px 17px 17px
            }

            .form-body {
                padding: 20px 17px 21px
            }

            .required-note {
                display: none
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 13px
            }

            .sidebar {
                grid-template-columns: 1fr
            }

            .emergency-card {
                grid-column: auto
            }

            .step-circle {
                flex-basis: 27px;
                width: 27px;
                height: 27px;
                font-size: .73rem
            }

            /* Single-word labels fit at 320px; no truncation needed. */

            .progress-step:not(:last-child)::after {
                margin: 0 5px
            }

            .location-actions {
                align-items: flex-start;
                flex-direction: column
            }

            .btn-detect {
                width: 100%
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column
            }

            .submit-btn {
                width: 100%
            }

            .wizard-controls {
                flex-wrap: wrap
            }

            .wizard-controls .hint {
                order: -1;
                width: 100%
            }

            .wizard-controls .submit-btn {
                width: auto;
                flex: 1
            }

            .wizard-controls .wizard-back {
                flex: 1
            }
        }

        .field-error {
            margin-top: 6px;
            color: #d84d4d;
            font-size: .75rem;
            font-weight: 600
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #d84d4d;
            background-image: none;
            padding-right: .75rem
        }

        .upload-zone.is-invalid {
            border-color: #d84d4d;
            background: #fff6f6
        }

        /* ---------- success: reference code ---------- */
        .success-message .success-sub {
            display: block;
            font-size: .85rem
        }

        .ref-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin: 10px 0 8px
        }

        .ref-code {
            padding: 8px 14px;
            color: var(--forest);
            background: #fff;
            border: 2px dashed #a7ada3;
            border-radius: 10px;
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: .06em
        }

        .ref-copy {
            min-height: 44px;
            padding: 0 14px;
            color: var(--green);
            background: #fff;
            border: 1px solid #c9cdc7;
            border-radius: 10px;
            font-size: .85rem;
            font-weight: 700
        }

        .ref-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px 14px
        }

        .ref-track {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 16px;
            color: #fff;
            background: var(--green);
            border-radius: 10px;
            font-size: .88rem;
            font-weight: 760
        }

        .ref-track:hover {
            color: #fff;
            background: #111412
        }

        /* ---------- your recent reports (this device) ---------- */
        .recent-list {
            display: grid;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
            max-height: 300px;
            overflow-y: auto
        }

        .recent-list a {
            display: block;
            min-height: 44px;
            padding: 9px 12px;
            color: var(--forest);
            background: #f8f8f8;
            border: 1px solid #eaece9;
            border-radius: 10px;
            font-size: .75rem;
            line-height: 1.4
        }

        .recent-list a:hover {
            border-color: #c9cdc7
        }

        .recent-list strong {
            display: block;
            font-size: .82rem;
            letter-spacing: .03em
        }

        .recent-list span {
            color: var(--muted)
        }

        /* ---------- duplicate hint under the map ---------- */
        .nearby-hint {
            margin-top: 12px;
            padding: 12px 14px;
            color: #5a4500;
            background: #fff8e1;
            border: 1px solid #f1dd9c;
            border-radius: 12px;
            font-size: .8rem
        }

        .nearby-hint p {
            margin: 4px 0 8px
        }

        .nearby-hint ul {
            display: grid;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none
        }

        .nearby-hint a {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 4px 10px;
            min-height: 44px;
            align-items: center;
            padding: 8px 10px;
            color: #3d3000;
            background: #fff;
            border: 1px solid #f1dd9c;
            border-radius: 9px;
            font-weight: 650
        }

        .nearby-hint a small {
            color: #7a6514;
            font-weight: 500
        }
    </style>
    <x-basemap-script />
</head>

<body>
    <!-- NAVBAR -->
    <x-navbar />

    <section class="s-page-head" data-enter>
        <div class="container">
            <div>
                <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Report a hazard</span></nav>
                <h1 class="s-h1">Report a hazard</h1>
                <p class="s-lead">Tell the City what is broken and where. Your report helps the right crew find it and fix it.</p>
            </div>
        </div>
    </section>

    <main class="page-wrap">
        <div class="container">
            <div class="progress-shell" aria-label="Report progress">
                <div class="progress-step active" aria-current="step"><span class="step-circle">1</span><span class="step-label">Details</span><span class="visually-hidden step-state"></span></div>
                <div class="progress-step"><span class="step-circle">2</span><span class="step-label">Contact</span><span class="visually-hidden step-state"></span></div>
                <div class="progress-step"><span class="step-circle">3</span><span class="step-label">Review</span><span class="visually-hidden step-state"></span></div>
            </div>

            <div class="success-message" id="successMessage" role="status" aria-live="polite" tabindex="-1">
                <strong><i class="bi bi-check-circle-fill me-1"></i> Report sent. Thank you!</strong>
                <span class="success-sub">Save this reference code. You need it to follow your report.</span>
                <div class="ref-row">
                    <code class="ref-code" id="referenceCode">—</code>
                    <button type="button" class="ref-copy" id="copyReference"><i class="bi bi-clipboard me-1"></i><span>Copy</span></button>
                </div>
                <div class="ref-actions">
                    <a href="{{ route('track.page') }}" id="trackLink" class="ref-track"><i class="bi bi-search me-1"></i> Track this report</a>
                    <span class="hint mb-0">It is also saved on this phone under "Your recent reports".</span>
                </div>
            </div>

            <div class="alert alert-danger d-none" id="errorMessage" role="alert"></div>

            <a class="emergency-strip d-md-none" href="tel:+63848221198">
                <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                <span>Someone in danger right now? <strong>Call CDRRMO (084) 822-1198</strong></span>
            </a>

            <div class="layout">
                <section class="form-card" aria-labelledby="formTitle">
                    <div class="rain-transition" id="rainTransition" aria-hidden="true"></div>
                    <div class="form-intro">
                        <div>
                            <h2 id="formTitle">Submit a hazard report</h2>
                            <p>Tell us what happened and where to find it.</p>
                        </div>
                        <div class="required-note"><b>*</b> Required fields</div>
                    </div>

                    <form class="form-body" id="reportForm" action="{{ route('reports.store') }}" method="POST"
                        enctype="multipart/form-data" novalidate
                        data-bounds="{{ json_encode(config('panabo.bounds')) }}">
                        @csrf
                        <div class="wizard-panel is-entering" data-wizard-panel="1">
                            <div class="urgent-block">
                                <label class="urgent-toggle" for="urgentFlag">
                                    <input class="urgent-input" type="checkbox" id="urgentFlag" name="urgent"
                                        value="1" aria-controls="urgentCallout">
                                    <span class="urgent-text"><strong>This could hurt someone soon</strong>
                                        <small>e.g. live wire, deep flood, blocked road</small></span>
                                </label>
                                <div class="urgent-callout" id="urgentCallout" role="status" hidden>
                                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                                    <span>If someone is in danger now, call CDRRMO (084) 822-1198. You can still
                                        send this report.
                                        <a class="urgent-call" href="tel:+63848221198"><i
                                                class="bi bi-telephone-fill" aria-hidden="true"></i> Call (084)
                                            822-1198</a></span>
                                </div>
                            </div>
                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">1</span>
                                    <div>
                                        <h3>What needs attention?</h3>
                                        <p>Choose the category that best describes the issue.</p>
                                    </div>
                                </div>
                                <label for="hazardCategory" class="form-label">Hazard category <span
                                        class="req">*</span></label>
                                <select class="form-select" id="hazardCategory" name="category" required>
                                    <option value="" selected disabled>Select a hazard type</option>
                                    <option value="streetlight">Broken streetlight</option>
                                    <option value="drainage">Clogged or damaged drainage</option>
                                    <option value="road">Uneven or damaged road / pothole</option>
                                    <option value="tree">Fallen or hazardous tree</option>
                                    <option value="calamity">Storm, flood, or landslide damage</option>
                                    <option value="other">Other hazard or concern</option>
                                </select>
                                <div class="hint">For urgent emergencies, contact the city hotline rather than waiting
                                    for an online report.</div>
                            </div>

                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">2</span>
                                    <div>
                                        <h3>Where is the issue?</h3>
                                        <p>Pinpoint the location so the right team can find it.</p>
                                    </div>
                                </div>
                                <div class="location-panel">
                                    <div class="location-actions">
                                        <div class="location-copy"><span class="location-icon"><i
                                                    class="bi bi-geo-alt-fill"></i></span><span><strong>Set the hazard
                                                    location</strong><small id="locationStatus">Tap the map or drag the
                                                    pin to set the exact spot.</small></span></div>
                                        <button class="btn-detect" type="button" id="detectLocation"><i
                                                class="bi bi-crosshair me-1"></i> Use my location</button>
                                    </div>
                                    <div id="pickerMap" class="picker-map" role="application"
                                        aria-label="Map of Panabo City. Tap the map or drag the pin to set the hazard location.">
                                    </div>
                                    <div class="coords-row"><span><i
                                                class="bi bi-pin-map me-1"></i>Coordinates</span><span
                                            class="coords-value" id="coordinates">7.3061, 125.6836</span></div>
                                </div>
                                <div class="nearby-hint" id="nearbyHint" hidden>
                                    <strong><i class="bi bi-info-circle-fill me-1"></i>Already reported nearby?</strong>
                                    <p>These open reports are close to your pin. If one is the same hazard, you can
                                        track it instead. If not, just continue.</p>
                                    <ul id="nearbyList"></ul>
                                </div>
                                <input type="hidden" name="latitude" id="latitude" value="7.3061">
                                <input type="hidden" name="longitude" id="longitude" value="125.6836">

                                <div class="row g-3 mt-1">
                                    <div class="col-12">
                                        <label for="barangay" class="form-label">Barangay <span
                                                class="text-muted fw-normal">(optional)</span></label>
                                        <select class="form-select" id="barangay" name="barangay">
                                            <option value="" selected>Not sure / skip</option>
                                            @foreach (collect(config('barangays'))->filter(fn($b) => is_string($b))->sort()->values() as $name)
                                                <option value="{{ $name }}">{{ $name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <label for="locationDetails" class="form-label">Location details <span
                                                class="text-muted fw-normal">(optional)</span></label>
                                        <input type="text" class="form-control" id="locationDetails"
                                            name="location_details" maxlength="255"
                                            placeholder="Street, barangay, purok, or nearby area">
                                        <div class="hint">Use this if the map pin is not exact.</div>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="landmark" class="form-label">Landmark <span
                                                class="text-muted fw-normal">(optional)</span></label>
                                        <input type="text" class="form-control" id="landmark" name="landmark"
                                            maxlength="150" placeholder="e.g., near Panabo Public Market">
                                    </div>
                                </div>

                                <div class="hint mt-2">Location is approximate until you grant permission to use GPS.
                                    Reports are only accepted inside Panabo City.</div>
                            </div>

                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">3</span>
                                    <div>
                                        <h3>Add a description and photo</h3>
                                        <p>A few details and a clear photo help us assess the issue.</p>
                                    </div>
                                </div>
                                <div class="mb-3" id="assetField" hidden>
                                    <label for="assetTag" class="form-label">Pole ID / asset tag <span
                                            class="text-muted fw-normal">(optional)</span></label>
                                    <input type="text" class="form-control" id="assetTag" name="asset_tag"
                                        maxlength="30" placeholder="For example, P-402">
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Describe the issue <span
                                            class="req">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="4" minlength="10" maxlength="1000"
                                        placeholder="What is damaged, when did you notice it, and is it creating an immediate danger?" required></textarea>

                                </div>
                                <div>
                                    <label for="proofPhoto" class="form-label">Photo evidence <span
                                            class="req">*</span></label>
                                    <label class="upload-zone" id="uploadZone" for="proofPhoto">
                                        <span class="upload-icon"><i class="bi bi-camera-fill"></i></span>
                                        <strong><span>Choose a photo</span> or drag it here</strong>
                                        <small>JPG, PNG, or WEBP · Up to 10 MB</small>
                                        <input class="upload-input" type="file" id="proofPhoto" name="photo"
                                            accept="image/jpeg,image/png,image/webp" required>
                                    </label>
                                    <div class="photo-preview" id="photoPreview">
                                        <img class="photo-thumb" id="photoThumb" alt="Selected hazard photo preview">
                                        <div class="photo-meta"><strong id="photoName"></strong><small
                                                id="photoSize"></small></div>
                                        <button class="remove-photo" id="removePhoto" type="button"
                                            aria-label="Remove selected photo"><i class="bi bi-trash3"></i>
                                            Remove</button>
                                    </div>
                                </div>
                            </div>

                            <div class="wizard-controls">
                                <span class="hint mb-0">Step 1 of 3 · Report details</span>
                                <button class="submit-btn" type="button" data-wizard-next>Continue <i
                                        class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="wizard-panel" data-wizard-panel="2" hidden>
                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">4</span>
                                    <div>
                                        <h3>How can we reach you? <span class="text-muted fw-normal"
                                                style="font-size:.8rem">(Optional)</span></h3>
                                        <p>Leave blank to report anonymously. We'll use these details only for report
                                            follow-up.</p>
                                    </div>
                                </div>
                                <div class="contact-grid">
                                    <div><label for="fullName" class="form-label">Full name <span
                                                class="text-muted fw-normal">(optional)</span></label><input
                                            class="form-control" type="text" id="fullName" name="full_name"
                                            maxlength="100" autocomplete="name" placeholder="Your name"></div>
                                    <div><label for="phone" class="form-label">Mobile number <span
                                                class="text-muted fw-normal">(optional)</span></label><input
                                            class="form-control" type="tel" id="phone" name="phone"
                                            maxlength="20" inputmode="tel" autocomplete="tel"
                                            placeholder="+63 9XX XXX XXXX"></div>
                                </div>
                                <label class="sms-optin" for="smsUpdates">
                                    <input class="form-check-input" type="checkbox" id="smsUpdates" name="sms_updates"
                                        value="1">
                                    <span><strong>Text me when the status changes</strong>
                                        <small>One SMS each time your report moves (received, verified, crew working, fixed).
                                            Needs your mobile number.</small></span>
                                </label>
                                <div class="privacy-note"><i class="bi bi-shield-lock-fill"></i><span>Your contact
                                        information is used for report updates and is not shown publicly on the hazard
                                        map.</span></div>
                            </div>

                            <div class="wizard-controls">
                                <button class="wizard-back" type="button" data-wizard-back><i
                                        class="bi bi-arrow-left me-1"></i> Back</button>
                                <span class="hint mb-0">Step 2 of 3 · Your contact</span>
                                <button class="submit-btn" type="button" data-wizard-next>Review report <i
                                        class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="wizard-panel" data-wizard-panel="3" hidden>
                            <div class="section-heading"><span class="section-number"><i
                                        class="bi bi-check2"></i></span>
                                <div>
                                    <h3>Review your report</h3>
                                    <p>Check the information below before sending.</p>
                                </div>
                            </div>
                            <ul class="review-list">
                                <li><span>Hazard</span><strong id="reviewCategory">—</strong></li>
                                <li><span>Urgent</span><strong id="reviewUrgent">No</strong></li>
                                <li><span>Location</span><strong id="reviewCoordinates">—</strong></li>
                                <li><span>Barangay</span><strong id="reviewBarangay">—</strong></li>
                                <li><span>Location details</span><strong id="reviewLocationDetails">—</strong></li>
                                <li><span>Landmark</span><strong id="reviewLandmark">—</strong></li>
                                <li><span>Description</span><strong id="reviewDescription">—</strong></li>
                                <li><span>Photo</span><strong id="reviewPhoto">—</strong></li>
                                <li><span>Contact</span><strong id="reviewContact">—</strong></li>
                            </ul>
                            <div class="wizard-controls">
                                <button class="wizard-back" type="button" data-wizard-back><i
                                        class="bi bi-arrow-left me-1"></i> Back</button>
                                <span class="hint mb-0">Step 3 of 3 · Review &amp; send</span>
                                <button class="submit-btn" type="submit">Submit report <i
                                        class="bi bi-check2 ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </section>

                <aside class="sidebar" aria-label="Reporting guidance">
                    <section class="side-card">
                        <span class="tip-icon"><i class="bi bi-lightbulb-fill"></i></span>
                        <h3>Tips for a useful report</h3>
                        <ul class="help-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Choose the closest matching hazard
                                    category.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Include a nearby landmark or street name
                                    in your description.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Take a clear photo from a safe
                                    distance.</span></li>
                        </ul>
                    </section>
                    <section class="side-card">
                        <h3>What happens next?</h3>
                        <p>Your report is reviewed by the appropriate city team. You can use your reference code to
                            follow updates after submission.</p>
                        <div class="mt-3"><a href="{{ route('track.page') }}" class="small fw-bold"
                                style="color:var(--green)">How report tracking works <i
                                    class="bi bi-arrow-up-right ms-1"></i></a></div>
                    </section>

                    {{-- Reference codes sent from this device (localStorage only, nothing personal) --}}
                    <section class="side-card">
                        <h3><i class="bi bi-clock-history me-1"></i>Your recent reports</h3>
                        <p id="recentEmpty">Reports you send from this phone will be listed here so you can track
                            them later.</p>
                        <ul class="recent-list" id="recentList"></ul>
                    </section>

                    <section class="side-card emergency-card">
                        <h3><i class="bi bi-telephone-outbound me-1"></i> Immediate danger?</h3>
                        <p>For urgent hazards or emergencies, call the city response hotline directly.</p>
                        <a class="hotline" href="tel:+63848221198"><i
                                class="bi bi-telephone-fill"></i><span><strong>(084) 822-1198</strong><small>CDRRMO
                                    Hotline (landline)</small></span></a>
                        <a class="hotline" href="tel:+639302385937"><i
                                class="bi bi-phone-fill"></i><span><strong>0930-238-5937</strong><small>CDRRMO
                                    Hotline (mobile)</small></span></a>
                    </section>
                </aside>
            </div>
        </div>

    </main>

    <x-footer />


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        // ---------- Safe setup ----------
        const reportForm = document.getElementById('reportForm');

        const POST_URL = reportForm.action; // POST /reports (reports.store)
        const TRACK_URL = @json(route('track.page'));
        const NEARBY_URL = @json(route('map.nearby'));

        // HTML escape helper (defined early so every function can use it)
        const escapeHtml = s => String(s).replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        } [c]));

        let PANABO;
        try {
            PANABO = JSON.parse(reportForm.dataset.bounds);
            ['min_lat', 'max_lat', 'min_lng', 'max_lng'].forEach(k => {
                if (!Number.isFinite(Number(PANABO[k]))) throw new Error('bad bounds');
                PANABO[k] = Number(PANABO[k]);
            });
        } catch (e) {
            // Fallback so the page still works if the config is missing or malformed.
            PANABO = {
                min_lat: 7.20,
                max_lat: 7.42,
                min_lng: 125.55,
                max_lng: 125.80
            };
        }

        const inPanabo = (lat, lng) =>
            Number.isFinite(lat) && Number.isFinite(lng) &&
            lat >= PANABO.min_lat && lat <= PANABO.max_lat &&
            lng >= PANABO.min_lng && lng <= PANABO.max_lng;

        const category = document.getElementById('hazardCategory');
        const assetField = document.getElementById('assetField');
        const assetTagInput = document.getElementById('assetTag');
        category.addEventListener('change', () => {
            // Re-rank the "already reported nearby?" list for the new hazard type.
            if (nearbyHint && !nearbyHint.hidden) {
                scheduleNearbyCheck(parseFloat(latInput.value), parseFloat(lngInput.value));
            }
            assetField.hidden = category.value !== 'streetlight';
            if (assetField.hidden) {
                assetTagInput.value = '';
                clearFieldError(assetTagInput);
            }
            clearFieldError(category);
        });

        // ---------- Validation rules ----------
        const ALLOWED_CATEGORIES = [...category.options].map(o => o.value).filter(Boolean);
        const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
        const MAX_PHOTO_BYTES = 10 * 1024 * 1024;
        const NAME_RE = /^[\p{L}][\p{L}\p{M}\s.'-]*$/u;
        const PH_MOBILE_RE = /^(?:\+639|639|09)\d{9}$/;
        const ASSET_RE = /^[A-Za-z0-9][A-Za-z0-9\-_/ ]{0,29}$/;
        const CONTROL_CHARS_RE = /[\u0000-\u0008\u000B\u000C\u000E-\u001F\u007F]/;

        function errorElFor(field) {
            const host = field.id === 'proofPhoto' ? document.getElementById('uploadZone') : field;
            let el = host.parentElement.querySelector(`.field-error[data-for="${field.id}"]`);
            if (!el) {
                el = document.createElement('div');
                el.className = 'field-error';
                el.dataset.for = field.id;
                el.setAttribute('role', 'alert');
                const anchor = field.id === 'proofPhoto' ? document.getElementById('photoPreview') : field;
                anchor.insertAdjacentElement('afterend', el);
            }
            return el;
        }

        function showFieldError(field, message) {
            const el = errorElFor(field);
            el.textContent = message;
            (field.id === 'proofPhoto' ? document.getElementById('uploadZone') : field).classList.add('is-invalid');
            field.setAttribute('aria-invalid', 'true');
        }

        function clearFieldError(field) {
            const el = field.parentElement.querySelector(`.field-error[data-for="${field.id}"]`) ||
                document.querySelector(`.field-error[data-for="${field.id}"]`);
            if (el) el.textContent = '';
            (field.id === 'proofPhoto' ? document.getElementById('uploadZone') : field).classList.remove('is-invalid');
            field.removeAttribute('aria-invalid');
        }

        // Each validator returns an error message, or '' when the value is valid.
        const validators = {
            hazardCategory(f) {
                if (!f.value) return 'Please select a hazard category.';
                if (!ALLOWED_CATEGORIES.includes(f.value)) return 'That hazard category is not valid.';
                return '';
            },
            latitude() {
                const lat = parseFloat(latInput.value),
                    lng = parseFloat(lngInput.value);
                if (!Number.isFinite(lat) || !Number.isFinite(lng)) return 'Please set the hazard location on the map.';
                if (!inPanabo(lat, lng)) return 'The selected location is outside Panabo City.';
                return '';
            },
            locationDetails(f) {
                const v = f.value.trim();
                if (v.length > 255) return 'Location details must be 255 characters or fewer.';
                if (CONTROL_CHARS_RE.test(v)) return 'Location details contain invalid characters.';
                // Client-side hint: warn about places outside Panabo
                const OUTSIDE = ['davao city', 'tagum', 'mati', 'digos', 'samal', 'igacos',
                    'bukidnon', 'cotabato', 'agusan', 'surigao', 'compostela', 'nabunturan',
                    'maco', 'mawab', 'lupon', 'banaybanay', 'san isidro', 'tarragona'
                ];
                const lower = v.toLowerCase();
                if (OUTSIDE.some(p => lower.includes(p)))
                    return 'That location seems to be outside Panabo City. Please report issues within Panabo City only.';
                return '';
            },
            landmark(f) {
                const v = f.value.trim();
                if (v.length > 150) return 'Landmark must be 150 characters or fewer.';
                if (CONTROL_CHARS_RE.test(v)) return 'Landmark contains invalid characters.';
                return '';
            },
            assetTag(f) {
                if (category.value !== 'streetlight') return '';
                const v = f.value.trim();
                if (!v) return '';
                if (!ASSET_RE.test(v)) return 'Use letters, numbers, dashes or slashes only (max 30 characters).';
                return '';
            },
            description(f) {
                const v = f.value.trim();
                if (!v) return 'Please describe the issue.';
                if (v.length < 10) return 'Please add a little more detail (at least 10 characters).';
                if (v.length > 1000) return 'Description must be 1000 characters or fewer.';
                if (CONTROL_CHARS_RE.test(v)) return 'Description contains invalid characters.';
                return '';
            },
            proofPhoto(f) {
                const file = f.files && f.files[0];
                if (!file) return 'Please attach a photo of the hazard.';
                if (!ALLOWED_TYPES.includes(file.type)) return 'Photo must be a JPG, PNG, or WEBP image.';
                if (file.size === 0) return 'The selected photo is empty.';
                if (file.size > MAX_PHOTO_BYTES) return 'Photo must be 10 MB or smaller.';
                if (photoBroken) return 'That photo could not be read. Please choose another image.';
                return '';
            },
            fullName(f) {
                const v = f.value.trim();
                if (!v) return '';
                if (v.length < 2) return 'Name is too short.';
                if (v.length > 100) return 'Name must be 100 characters or fewer.';
                if (!NAME_RE.test(v)) return 'Name can only contain letters, spaces, periods, apostrophes and dashes.';
                return '';
            },
            phone(f) {
                const v = f.value.trim();
                if (!v) return document.getElementById('smsUpdates')?.checked ?
                    'Add your mobile number so we can text you updates, or untick the box.' : '';
                const compact = v.replace(/[\s\-().]/g, '');
                if (!PH_MOBILE_RE.test(compact))
                    return 'Enter a valid PH mobile number, e.g. 09XX XXX XXXX or +63 9XX XXX XXXX.';
                return '';
            }
        };

        // Returns true if valid; shows an inline message if not.
        function validateField(field) {
            const custom = validators[field.id];
            if (custom) {
                const message = custom(field);
                if (message) {
                    showFieldError(field, message);
                    return false;
                }
            }
            if (!field.checkValidity()) {
                showFieldError(field, field.validationMessage || 'Please check this field.');
                return false;
            }
            clearFieldError(field);
            return true;
        }

        // ---------- Interactive location picker ----------
        const DEFAULT_POS = [7.3061, 125.6836];
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const coordsText = document.getElementById('coordinates');
        const locationStatus = document.getElementById('locationStatus');

        const mapReady = typeof L !== 'undefined';
        let pickerMap, pin, lastValid = DEFAULT_POS;

        function placePin(lat, lng, message, quiet) {
            if (!inPanabo(lat, lng)) return; // never write an invalid coordinate
            lastValid = [lat, lng];
            pin.setLatLng(lastValid);
            latInput.value = lat.toFixed(5);
            lngInput.value = lng.toFixed(5);
            coordsText.textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
            clearFieldError(latInput);
            if (message) locationStatus.textContent = message;
            if (!quiet) scheduleNearbyCheck(lat, lng);
        }

        function resetPicker() {
            hideNearby();
            if (mapReady) {
                placePin(DEFAULT_POS[0], DEFAULT_POS[1], 'Tap the map or drag the pin to set the exact spot.', true);
                pickerMap.setView(DEFAULT_POS, 15);
            } else {
                latInput.value = '';
                lngInput.value = '';
                coordsText.textContent = 'Not set';
            }
        }

        if (mapReady) {
            const cityBounds = L.latLngBounds([PANABO.min_lat, PANABO.min_lng], [PANABO.max_lat, PANABO.max_lng]);
            pickerMap = L.map('pickerMap', {
                center: DEFAULT_POS,
                zoom: 15,
                minZoom: 12,
                maxBounds: cityBounds.pad(0.08),
                maxBoundsViscosity: 1.0
            });
            const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(pickerMap);
            // Satellite helps residents pin the exact spot (a canal, a pole, a corner).
            if (window.cpBasemap) window.cpBasemap(pickerMap, tiles);
            let tileErrorShown = false;
            tiles.on('tileerror', () => {
                if (tileErrorShown) return;
                tileErrorShown = true;
                locationStatus.textContent =
                    'Some map tiles failed to load. You can still tap the map or use your location.';
            });

            pin = L.marker(DEFAULT_POS, {
                draggable: true,
                icon: L.divIcon({
                    className: 'picker-pin',
                    html: '<i class="bi bi-geo-alt-fill"></i>',
                    iconSize: [36, 40],
                    iconAnchor: [18, 38]
                })
            }).addTo(pickerMap);

            pickerMap.on('click', (e) => {
                if (!inPanabo(e.latlng.lat, e.latlng.lng)) {
                    locationStatus.textContent =
                        'That spot is outside Panabo City. Reports are only accepted inside the city.';
                    return;
                }
                placePin(e.latlng.lat, e.latlng.lng, 'Location set. Drag the pin to adjust it.');
            });

            pin.on('dragend', () => {
                const p = pin.getLatLng();
                if (!inPanabo(p.lat, p.lng)) {
                    pin.setLatLng(lastValid);
                    locationStatus.textContent =
                        'That spot is outside Panabo City, so the pin went back to the last valid spot.';
                    return;
                }
                placePin(p.lat, p.lng, 'Location set. Drag the pin to adjust it.');
            });

            // Make sure tiles render correctly once layout/CSS/fonts have settled.
            window.addEventListener('load', () => setTimeout(() => pickerMap.invalidateSize(), 150));
            setTimeout(() => pickerMap.invalidateSize(), 300);
        } else {
            // Map library failed to load: keep the page working, and require GPS instead.
            const noop = () => {};
            pickerMap = {
                on: noop,
                setView: noop,
                invalidateSize: noop
            };
            pin = {
                on: noop,
                setLatLng: noop,
                getLatLng: () => ({
                    lat: DEFAULT_POS[0],
                    lng: DEFAULT_POS[1]
                })
            };
            latInput.value = '';
            lngInput.value = '';
            coordsText.textContent = 'Not set';
            locationStatus.textContent = 'The map could not be loaded. Use "Use my location" or refresh the page.';
        }
        const locationButton = document.getElementById('detectLocation');
        locationButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                locationStatus.textContent =
                    'GPS is not available in this browser. Tap the map to set the location.';
                return;
            }
            locationButton.disabled = true;
            locationButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Finding location…';
            navigator.geolocation.getCurrentPosition((position) => {
                const {
                    latitude,
                    longitude
                } = position.coords;
                locationButton.disabled = false;
                if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                    locationStatus.textContent =
                        'Your device returned an invalid location. Tap the map to set the spot instead.';
                    locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
                    return;
                }
                if (!inPanabo(latitude, longitude)) {
                    locationStatus.textContent =
                        'Your location is outside Panabo City, so it was not added. Tap the map to set the spot instead.';
                    locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
                    return;
                }
                placePin(latitude, longitude, 'Current location added. Drag the pin if it is not exact.');
                pickerMap.setView([latitude, longitude], 17);
                locationButton.innerHTML = '<i class="bi bi-check2 me-1"></i> Location added';
            }, (err) => {
                const reasons = {
                    1: 'Location permission was denied. Allow it in your browser settings or tap the map.',
                    2: 'Your position could not be determined. Tap the map to set the location.',
                    3: 'Finding your location timed out. Try again or tap the map.'
                };
                locationStatus.textContent = reasons[err && err.code] ||
                    'Could not access GPS. Check browser permissions or tap the map to set the location.';
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
            }, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            });
        });

        // ---------- Photo handling ----------
        const fileInput = document.getElementById('proofPhoto');
        const zone = document.getElementById('uploadZone');
        const preview = document.getElementById('photoPreview');
        const photoThumb = document.getElementById('photoThumb');
        let photoBroken = false;
        let currentObjectUrl = null;

        const clearPhoto = () => {
            fileInput.value = '';
            preview.classList.remove('visible');
            photoThumb.removeAttribute('src');
            photoThumb.onerror = null;
            photoBroken = false;
            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
                currentObjectUrl = null;
            }
        };

        const showPhoto = (file) => {
            if (!file) return;
            photoBroken = false;
            if (!ALLOWED_TYPES.includes(file.type)) {
                clearPhoto();
                showFieldError(fileInput, 'Photo must be a JPG, PNG, or WEBP image.');
                return;
            }
            if (file.size === 0) {
                clearPhoto();
                showFieldError(fileInput, 'The selected photo is empty.');
                return;
            }
            if (file.size > MAX_PHOTO_BYTES) {
                clearPhoto();
                showFieldError(fileInput, 'Photo must be 10 MB or smaller.');
                return;
            }
            if (currentObjectUrl) URL.revokeObjectURL(currentObjectUrl);
            currentObjectUrl = URL.createObjectURL(file);
            // A corrupted or fake image fails to decode; catch that here.
            photoThumb.onerror = () => {
                photoBroken = true;
                showFieldError(fileInput, 'That photo could not be read. Please choose another image.');
                preview.classList.remove('visible');
            };
            photoThumb.onload = () => clearFieldError(fileInput);
            document.getElementById('photoName').textContent = file.name;
            document.getElementById('photoSize').textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
            photoThumb.src = currentObjectUrl;
            preview.classList.add('visible');
        };

        fileInput.addEventListener('change', () => showPhoto(fileInput.files[0]));
        document.getElementById('removePhoto').addEventListener('click', clearPhoto);
        ['dragenter', 'dragover'].forEach(eventName => zone.addEventListener(eventName, event => {
            event.preventDefault();
            zone.classList.add('dragover');
        }));
        ['dragleave', 'drop'].forEach(eventName => zone.addEventListener(eventName, event => {
            event.preventDefault();
            zone.classList.remove('dragover');
        }));
        zone.addEventListener('drop', event => {
            const files = event.dataTransfer && event.dataTransfer.files;
            if (!files || !files.length) return;
            if (files.length > 1) {
                showFieldError(fileInput, 'Please drop only one photo.');
                return;
            }
            try {
                fileInput.files = files;
            } catch (e) {
                showFieldError(fileInput, 'Could not attach that file. Use the "Choose a photo" option instead.');
                return;
            }
            showPhoto(fileInput.files[0]);
        });

        // ---------- Live validation: clear errors as the user fixes them ----------
        ['hazardCategory', 'locationDetails', 'landmark', 'assetTag', 'description', 'fullName', 'phone'].forEach(id => {
            const el = document.getElementById(id);
            el.addEventListener('blur', () => validateField(el));
            el.addEventListener('input', () => {
                if (el.classList.contains('is-invalid')) validateField(el);
            });
        });

        // Three-step wizard: validate each panel, animate transitions, then show a review.
        const wizardPanels = [...reportForm.querySelectorAll('[data-wizard-panel]')];
        const progressSteps = [...document.querySelectorAll('.progress-step')];
        let currentStep = 1;

        function updateProgress(step) {
            progressSteps.forEach((item, index) => {
                const number = index + 1;
                item.classList.toggle('active', number === step);
                item.classList.toggle('done', number < step);
                const circle = item.querySelector('.step-circle');
                circle.innerHTML = number < step ? '<i class="bi bi-check2"></i>' : String(number);
                if (number === step) {
                    item.setAttribute('aria-current', 'step');
                } else {
                    item.removeAttribute('aria-current');
                }
                const state = item.querySelector('.step-state');
                if (state) state.textContent = number < step ? ' (completed)' : '';
            });
        }

        const rainTransition = document.getElementById('rainTransition');
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let transitionInProgress = false;

        function renderStep(step) {
            const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === step);
            if (!panel) return;
            wizardPanels.forEach(item => {
                item.hidden = item !== panel;
                item.classList.remove('is-entering');
            });
            currentStep = step;
            updateProgress(step);
            requestAnimationFrame(() => panel.classList.add('is-entering'));
            if (step === 1) setTimeout(() => pickerMap.invalidateSize(), 60);
            if (step === 3) updateReview();
        }

        function transitionTo(step) {
            if (step === currentStep || transitionInProgress) return;
            if (prefersReducedMotion.matches) {
                renderStep(step);
                return;
            }

            transitionInProgress = true;
            rainTransition.replaceChildren();
            for (let i = 0; i < 42; i++) {
                const drop = document.createElement('span');
                drop.className = 'rain-drop';
                drop.style.setProperty('--drop-x', `${Math.random() * 100}%`);
                drop.style.setProperty('--drop-height', `${16 + Math.random() * 22}px`);
                drop.style.setProperty('--drop-delay', `${Math.random() * 0.55}s`);
                drop.style.setProperty('--drop-duration', `${1.15 + Math.random() * 0.45}s`);
                rainTransition.appendChild(drop);
            }
            rainTransition.classList.remove('is-raining');
            void rainTransition.offsetWidth;
            rainTransition.classList.add('is-raining');

            window.setTimeout(() => renderStep(step), 800);
            window.setTimeout(() => {
                rainTransition.classList.remove('is-raining');
                rainTransition.replaceChildren();
                transitionInProgress = false;
            }, 2100);
        }

        // Validates every field in a given step. Focuses the first invalid one.
        function validateStep(step) {
            const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === step);
            if (!panel) return true;
            const fields = [...panel.querySelectorAll('input, select, textarea')]
                .filter(f => f.type !== 'hidden' || f.id === 'latitude')
                .filter(f => !f.closest('[hidden]') || f === panel);
            let firstInvalid = null;
            fields.forEach(field => {
                if (!validateField(field) && !firstInvalid) firstInvalid = field;
            });
            if (firstInvalid) {
                const target = firstInvalid.type === 'hidden' ? document.getElementById('pickerMap') : firstInvalid;
                if (firstInvalid.type === 'hidden') {
                    locationStatus.textContent = validators.latitude();
                }
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                if (target.focus && firstInvalid.type !== 'file') target.focus({
                    preventScroll: true
                });
                return false;
            }
            return true;
        }

        function validateCurrentStep() {
            return validateStep(currentStep);
        }

        // Urgent flag: show the hotline callout while checked; the box itself is sent as `urgent=1` via FormData.
        const urgentFlag = document.getElementById('urgentFlag');
        const urgentCallout = document.getElementById('urgentCallout');
        const syncUrgent = () => { urgentCallout.hidden = !urgentFlag.checked; };
        urgentFlag.addEventListener('change', syncUrgent);
        reportForm.addEventListener('reset', () => setTimeout(syncUrgent, 0));

        function updateReview() {
            const selectedCategory = category.options[category.selectedIndex];
            document.getElementById('reviewCategory').textContent = selectedCategory?.text || '—';
            document.getElementById('reviewUrgent').textContent = urgentFlag.checked ?
                'Yes, could hurt someone soon' : 'No';
            document.getElementById('reviewCoordinates').textContent = document.getElementById('coordinates').textContent;
            document.getElementById('reviewLocationDetails').textContent = document.getElementById('locationDetails').value
                .trim() || '—';
            document.getElementById('reviewLandmark').textContent = document.getElementById('landmark').value.trim() || '—';
            document.getElementById('reviewDescription').textContent = document.getElementById('description').value
                .trim() || '—';
            document.getElementById('reviewPhoto').textContent = fileInput.files[0]?.name || '—';
            document.getElementById('reviewBarangay').textContent = document.getElementById('barangay').value || '—';
            const name = document.getElementById('fullName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            document.getElementById('reviewContact').textContent = [name, phone].filter(Boolean).join(' · ') || 'Anonymous';
        }

        reportForm.querySelectorAll('[data-wizard-next]').forEach(button => {
            button.addEventListener('click', () => {
                if (!validateCurrentStep()) return;
                transitionTo(Math.min(currentStep + 1, wizardPanels.length));
                document.querySelector('.progress-shell').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });
        reportForm.querySelectorAll('[data-wizard-back]').forEach(button => {
            button.addEventListener('click', () => {
                transitionTo(Math.max(currentStep - 1, 1));
                document.querySelector('.progress-shell').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        // ---------- Your recent reports (reference codes kept on this device only) ----------
        const RECENT_KEY = 'cp_recent_reports';
        const recentList = document.getElementById('recentList');
        const recentEmpty = document.getElementById('recentEmpty');

        function readRecent() {
            try {
                const rows = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]');
                return Array.isArray(rows) ? rows.filter(r => r && /^CP-[A-Z0-9]{8}$/.test(r.ref)) : [];
            } catch (e) {
                return [];
            }
        }

        function renderRecent() {
            const rows = readRecent();
            recentList.innerHTML = rows.map(r => {
                const when = r.at ? new Date(r.at).toLocaleDateString('en-PH', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                }) : '';
                return `<li><a href="${TRACK_URL}?code=${encodeURIComponent(r.ref)}">
                    <strong>${escapeHtml(r.ref)}</strong>
                    <span>${escapeHtml(r.label || 'Report')}${when ? ' · ' + escapeHtml(when) : ''}</span></a></li>`;
            }).join('');
            recentEmpty.hidden = rows.length > 0;
        }

        function rememberReport(ref, label) {
            try {
                const rows = readRecent().filter(r => r.ref !== ref);
                rows.unshift({
                    ref,
                    label,
                    at: new Date().toISOString()
                });
                localStorage.setItem(RECENT_KEY, JSON.stringify(rows.slice(0, 10)));
            } catch (e) {
                /* private mode or storage blocked: the success box still shows the code */
            }
            renderRecent();
        }

        renderRecent();

        document.getElementById('copyReference').addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            const code = document.getElementById('referenceCode').textContent.trim();
            let ok = false;
            try {
                await navigator.clipboard.writeText(code);
                ok = true;
            } catch (err) {
                const range = document.createRange();
                range.selectNodeContents(document.getElementById('referenceCode'));
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
                try {
                    ok = document.execCommand('copy');
                } catch (err2) {}
            }
            btn.querySelector('span').textContent = ok ? 'Copied' : 'Select and copy';
            setTimeout(() => {
                btn.querySelector('span').textContent = 'Copy';
            }, 2000);
        });

        // ---------- "Already reported nearby?" hint (open reports within 150 m of the pin) ----------
        const nearbyHint = document.getElementById('nearbyHint');
        const nearbyList = document.getElementById('nearbyList');
        let nearbyTimer = null;
        let nearbyRequest = 0;

        function hideNearby() {
            clearTimeout(nearbyTimer);
            nearbyRequest++;
            nearbyHint.hidden = true;
            nearbyList.innerHTML = '';
        }

        function scheduleNearbyCheck(lat, lng) {
            clearTimeout(nearbyTimer);
            nearbyTimer = setTimeout(() => checkNearby(lat, lng), 500);
        }

        async function checkNearby(lat, lng) {
            const mine = ++nearbyRequest;
            try {
                const res = await fetch(NEARBY_URL + '?latitude=' + lat.toFixed(6) + '&longitude=' + lng.toFixed(6), {
                    headers: {
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                });
                if (!res.ok || mine !== nearbyRequest) return;
                const picked = category.value;
                const STATUS_KEYS = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];
                // Same hazard type first (most likely the same problem), then by distance.
                const rows = ((await res.json()).data || [])
                    .map(r => ({ ...r, same: !!picked && r.category === picked }))
                    .sort((a, b) => (b.same - a.same) || (a.distance_m - b.distance_m))
                    .slice(0, 3);
                if (mine !== nearbyRequest) return;
                nearbyList.innerHTML = rows.map(r => {
                    const st = STATUS_KEYS.includes(r.status) ? r.status : 'pending';
                    return `<li><a href="${TRACK_URL}?code=${encodeURIComponent(r.reference_code)}" target="_blank" rel="noopener">
                    <span>${escapeHtml(r.category_label || 'Report')}${r.same ? ' <em class="nearby-same">Same type</em>' : ''}</span>
                    <small><span class="st-tag st-${st}">${escapeHtml(r.status_label || '')}</span> about ${Number(r.distance_m) || 0} m away · Track it</small></a></li>`;
                }).join('');
                nearbyHint.hidden = rows.length === 0;
            } catch (e) {
                /* optional hint: ignore network errors */
            }
        }

        // ---------- Arriving from "Start from where I am now" on the home page (/report?locate=1) ----------
        if (new URLSearchParams(window.location.search).get('locate') === '1') {
            document.getElementById('detectLocation')?.click();
        }

        // ---------- Arriving from a hazard photo on the home page (/report?category=road) ----------
        (function() {
            const preset = new URLSearchParams(window.location.search).get('category');
            if (preset && [...category.options].some(o => o.value === preset)) {
                category.value = preset;
                category.dispatchEvent(new Event('change'));
            }
        })();

        // ---------- Photo compression before upload ----------
        const MAX_EDGE = 1600;

        async function compressPhoto(file) {
            try {
                if (!file || !ALLOWED_TYPES.includes(file.type) || !window.HTMLCanvasElement) return file;
                let source;
                let objectUrl = null;
                if ('createImageBitmap' in window) {
                    try {
                        source = await createImageBitmap(file, {
                            imageOrientation: 'from-image'
                        });
                    } catch (e) {
                        source = await createImageBitmap(file);
                    }
                } else {
                    objectUrl = URL.createObjectURL(file);
                    source = await new Promise((resolve, reject) => {
                        const img = new Image();
                        img.onload = () => resolve(img);
                        img.onerror = reject;
                        img.src = objectUrl;
                    });
                }
                const w = source.width || source.naturalWidth;
                const h = source.height || source.naturalHeight;
                const scale = Math.min(1, MAX_EDGE / Math.max(w, h));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(w * scale));
                canvas.height = Math.max(1, Math.round(h * scale));
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#fff'; // flatten PNG transparency
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.drawImage(source, 0, 0, canvas.width, canvas.height);
                if (source.close) source.close();
                if (objectUrl) URL.revokeObjectURL(objectUrl);
                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', 0.8));
                if (!blob || blob.size === 0 || blob.size >= file.size) return file;
                const name = (file.name || 'photo').replace(/\.[^.]+$/, '') + '.jpg';
                return new File([blob], name, {
                    type: 'image/jpeg'
                });
            } catch (e) {
                return file;
            }
        }

        // POST with upload progress (fetch cannot report upload progress).
        function sendForm(url, formData, onProgress) {
            return new Promise((resolve, reject) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', url);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.timeout = 90000; // slow 3G with a photo
                xhr.upload.onprogress = (e) => {
                    if (e.lengthComputable) onProgress(e.loaded / e.total);
                };
                xhr.onload = () => {
                    let data = {};
                    try {
                        data = JSON.parse(xhr.responseText || '{}');
                    } catch (e) {}
                    resolve({
                        status: xhr.status,
                        ok: xhr.status >= 200 && xhr.status < 300,
                        data
                    });
                };
                xhr.onerror = () => reject(new Error('network'));
                xhr.ontimeout = () => {
                    const err = new Error('timeout');
                    err.name = 'AbortError';
                    reject(err);
                };
                xhr.send(formData);
            });
        }

        // ---------- Submit ----------
        const successBox = document.getElementById('successMessage');
        const errorBox = document.getElementById('errorMessage');

        function showErrors(messages) {
            const list = (messages && messages.length ? messages : ['Something went wrong. Please try again.']);
            errorBox.innerHTML = '<ul class="mb-0 ps-3">' +
                list.map(m => `<li>${escapeHtml(m)}</li>`).join('') + '</ul>';
            errorBox.classList.remove('d-none');
            errorBox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        // Maps server-side (422) field errors onto the matching inputs where possible.
        const SERVER_FIELD_MAP = {
            category: 'hazardCategory',
            latitude: 'latitude',
            longitude: 'latitude',
            barangay: 'barangay',
            location_details: 'locationDetails',
            landmark: 'landmark',
            asset_tag: 'assetTag',
            description: 'description',
            photo: 'proofPhoto',
            full_name: 'fullName',
            phone: 'phone'
        };

        function applyServerErrors(errors) {
            Object.entries(errors || {}).forEach(([key, msgs]) => {
                const id = SERVER_FIELD_MAP[key];
                const el = id && document.getElementById(id);
                if (el && el.type !== 'hidden') showFieldError(el, [].concat(msgs)[0]);
            });
        }

        let isSubmitting = false;

        reportForm.addEventListener('submit', async event => {
            event.preventDefault();
            if (isSubmitting) return;

            // Re-validate every step so nothing invalid slips through (e.g. edited hidden fields).
            for (let step = 1; step <= wizardPanels.length; step++) {
                const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === step);
                const wasHidden = panel.hidden;
                if (wasHidden) panel.hidden = false;
                const ok = validateStep(step);
                if (wasHidden) panel.hidden = true;
                if (!ok) {
                    if (step !== currentStep) renderStep(step);
                    showErrors(['Please fix the highlighted fields before submitting.']);
                    return;
                }
            }

            if (!navigator.onLine) {
                showErrors(['You appear to be offline. Check your connection and try again.']);
                return;
            }

            const submitBtn = reportForm.querySelector('button[type="submit"]');
            const originalLabel = submitBtn.innerHTML;
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span> Sending…';
            errorBox.classList.add('d-none');

            try {
                const formData = new FormData(reportForm);
                // Send trimmed text values.
                ['location_details', 'landmark', 'asset_tag', 'description', 'full_name', 'phone'].forEach(
                    k => {
                        const v = formData.get(k);
                        if (typeof v === 'string') formData.set(k, v.trim());
                    });
                if (category.value !== 'streetlight') formData.delete('asset_tag');

                // Shrink big phone photos before upload (falls back to the original on any error).
                if (fileInput.files[0]) {
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span> Preparing photo…';
                    const photo = await compressPhoto(fileInput.files[0]);
                    formData.set('photo', photo, photo.name);
                }

                const response = await sendForm(POST_URL, formData, (fraction) => {
                    const pct = Math.round(fraction * 100);
                    submitBtn.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span> Sending… ' +
                        pct + '%';
                });
                const data = response.data;

                if (response.status === 422) {
                    applyServerErrors(data.errors);
                    showErrors(Object.values(data.errors || {}).flat());
                    return;
                }
                if (response.status === 419) {
                    showErrors(['Your session expired. Please refresh the page and try again.']);
                    return;
                }
                if (response.status === 413) {
                    showErrors(['The photo is too large to upload. Please choose a smaller image.']);
                    return;
                }
                if (response.status === 429) {
                    showErrors(['You have sent several reports recently. Please wait a while and try again.']);
                    return;
                }
                if (!response.ok) {
                    showErrors([data.message || 'Something went wrong. Please try again.']);
                    return;
                }
                if (!data.reference) {
                    showErrors([
                        'Your report was received but no reference code was returned. Please contact the city office.'
                    ]);
                    return;
                }

                const categoryLabel = category.options[category.selectedIndex]?.text || '';
                document.getElementById('referenceCode').textContent = data.reference;
                document.getElementById('trackLink').href = TRACK_URL + '?code=' + encodeURIComponent(data.reference);
                rememberReport(data.reference, categoryLabel);
                // Confirmation page: big code, copy, what happens next (bookmarkable).
                if (data.confirm_url) {
                    window.location.assign(data.confirm_url);
                    return;
                }
                successBox.classList.add('show');
                reportForm.reset();
                clearPhoto();
                reportForm.querySelectorAll('.field-error').forEach(el => el.textContent = '');
                reportForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                assetField.hidden = true;
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Use my location';
                resetPicker();
                renderStep(1);
                successBox.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                successBox.focus({
                    preventScroll: true
                });
            } catch (err) {
                if (err && err.name === 'AbortError') {
                    showErrors(['The request took too long. Check your connection and try again.']);
                } else {
                    showErrors(['Network error. Check your connection and try again.']);
                }
            } finally {
                isSubmitting = false;
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalLabel;
            }
        });
    </script>
</body>

</html>
