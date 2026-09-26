<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#10251d">
    <title>Report an Issue | CivicPatrol Panabo City</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css'])

    <style>
        :root {
            --ink: #15251e;
            --muted: #708078;
            --forest: #123c2c;
            --forest-deep: #10251d;
            --green: #16804a;
            --lime: #b8ed6d;
            --canvas: #f4f7f3;
            --line: #e1e9e1;
            --shadow: 0 18px 55px rgba(22, 52, 36, .08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            margin: 0;
            padding-top: 74px;
            color: var(--ink);
            background: var(--canvas);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .navbar {
            min-height: 76px;
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(10px);
            background: rgba(18, 35, 27, .96) !important;
            border-bottom: 1px solid rgba(184, 233, 134, .23) !important;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .13) !important;
            padding-left: 8vh;
            /* padding-top: 4vh; */
        }

        .navbar-brand {
            letter-spacing: .045em;
        }

        .navbar-brand .text-success {
            color: var(--lime) !important;
        }

        .navbar .nav-link {
            color: rgba(255, 255, 255, .72) !important;
            font-weight: 550;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus-visible {
            color: var(--lime) !important;
        }

        .navbar .btn-success {
            color: var(--forest-deep);
            background: var(--lime);
            border-color: var(--lime);
        }

        .navbar .btn-success:hover {
            color: var(--forest-deep);
            background: #c9f58c;
            border-color: #c9f58c;
        }

        .nav-portal-btn {
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 50rem;
            transition: all .25s ease-in-out;
        }

        .nav-portal-btn:hover {
            color: #12231b !important;
            background-color: #fff !important;
            border-color: #fff !important;
        }

        main {
            flex: 1 0 auto;
        }

        a {
            text-decoration: none;
        }

        .topbar {
            min-height: 76px;
            background: rgba(16, 37, 29, .97);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(184, 237, 109, .14);
        }

        .brand-mark {
            display: inline-grid;
            place-items: center;
            width: 38px;
            height: 38px;
            margin-right: 10px;
            color: var(--forest-deep);
            background: var(--lime);
            border-radius: 12px;
            font-size: 19px;
        }

        .brand-word {
            color: #fff;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: .055em;
        }

        .brand-word span {
            color: var(--lime);
        }

        .nav-link {
            color: rgba(255, 255, 255, .72) !important;
            font-size: .92rem;
            font-weight: 550;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff !important;
        }

        .nav-report {
            padding: .68rem 1rem;
            color: var(--forest-deep);
            background: var(--lime);
            border: 0;
            border-radius: 10px;
            font-weight: 750;
        }

        .nav-report:hover {
            color: var(--forest-deep);
            background: #c9f58c;
        }

        .hero {
            position: relative;
            overflow: hidden;
            padding: 46px 0 38px;
            color: #fff;
            background: radial-gradient(ellipse at 83% 5%, rgba(184, 237, 109, .16), transparent 31%), linear-gradient(125deg, #10251d 0%, #174832 100%);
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
            pointer-events: none;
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
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--lime);
            box-shadow: 0 0 0 4px rgba(184, 237, 109, .13);
        }

        .hero h1 {
            max-width: 650px;
            margin: 0;
            font-size: clamp(1.8rem, 4vw, 2.65rem);
            font-weight: 780;
            letter-spacing: -.04em;
            line-height: 1.12;
        }

        .hero p {
            max-width: 590px;
            margin: 12px 0 0;
            color: rgba(255, 255, 255, .69);
            font-size: .99rem;
            line-height: 1.65;
        }

        .page-wrap {
            position: relative;
            z-index: 1;
            margin-top: -1px;
            padding: 28px 0 70px;
        }

        .progress-shell {
            display: flex;
            align-items: center;
            gap: 0;
            max-width: 760px;
            margin: 0 auto 28px;
            padding: 15px 20px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(22, 52, 36, .045);
        }

        .progress-step {
            display: flex;
            flex: 1;
            align-items: center;
            gap: 10px;
            min-width: 0;
            color: #98a59c;
        }

        .progress-step:not(:last-child)::after {
            flex: 1;
            height: 1px;
            margin: 0 12px;
            background: #e4ebe4;
            content: "";
        }

        .progress-step.active {
            color: var(--forest);
        }

        .progress-step.done {
            color: var(--green);
        }

        .step-circle {
            display: grid;
            flex: 0 0 31px;
            place-items: center;
            width: 31px;
            height: 31px;
            border: 1px solid #dce5dc;
            border-radius: 50%;
            font-size: .81rem;
            font-weight: 750;
        }

        .progress-step.active .step-circle {
            color: #fff;
            background: var(--forest);
            border-color: var(--forest);
            box-shadow: 0 0 0 4px rgba(22, 128, 74, .1);
        }

        .progress-step.done .step-circle {
            color: #fff;
            background: var(--green);
            border-color: var(--green);
        }

        .step-label {
            white-space: nowrap;
            font-size: .78rem;
            font-weight: 700;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 300px;
            align-items: start;
            gap: 22px;
        }

        .form-card,
        .side-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }

        .form-card {
            position: relative;
            overflow: hidden;
        }

        .rain-transition {
            position: absolute;
            z-index: 5;
            inset: 0;
            display: none;
            overflow: hidden;
            pointer-events: none;
            background: linear-gradient(180deg, rgba(117, 168, 183, .22), rgba(226, 241, 244, .78));
        }

        .rain-transition.is-raining {
            display: block;
            animation: rain-wash 2s ease-in-out both;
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
            animation: rainfall var(--drop-duration) linear var(--drop-delay) both;
        }

        @keyframes rainfall {
            0% {
                opacity: 0;
                transform: translateY(-10px) translateX(0);
            }

            12% {
                opacity: .8;
            }

            100% {
                opacity: 0;
                transform: translateY(calc(100% + 70px)) translateX(-12px);
            }
        }

        @keyframes rain-wash {
            0% {
                opacity: 0;
            }

            22% {
                opacity: 1;
            }

            62% {
                opacity: .94;
            }

            100% {
                opacity: 0;
            }
        }

        .form-intro {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding: 25px 28px 21px;
            border-bottom: 1px solid #edf1ed;
        }

        .form-intro h2 {
            margin: 0 0 5px;
            font-size: 1.15rem;
            font-weight: 760;
            letter-spacing: -.02em;
        }

        .form-intro p {
            margin: 0;
            color: var(--muted);
            font-size: .86rem;
        }

        .required-note {
            flex: 0 0 auto;
            margin-top: 3px;
            color: var(--muted);
            font-size: .75rem;
        }

        .required-note b {
            color: #d84d4d;
        }

        .form-body {
            padding: 25px 28px 28px;
        }

        .wizard-panel[hidden] {
            display: none !important;
        }

        .wizard-panel.is-entering {
            animation: wizard-enter .36s cubic-bezier(.2, .75, .25, 1) both;
        }

        @keyframes wizard-enter {
            from {
                opacity: 0;
                transform: translateX(18px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .wizard-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #edf1ed;
        }

        .wizard-controls .submit-btn {
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
        }

        .wizard-back {
            min-height: 46px;
            padding: .65rem 1rem;
            color: var(--forest);
            background: #fff;
            border: 1px solid #dce5dc;
            border-radius: 10px;
            font-weight: 700;
        }

        .wizard-back:hover {
            background: #f5f8f4;
        }

        .review-list {
            display: grid;
            gap: 0;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .review-list li {
            display: flex;
            justify-content: space-between;
            gap: 18px;
            padding: 12px 0;
            border-bottom: 1px solid #edf1ed;
        }

        .review-list li span:first-child {
            color: var(--muted);
            font-size: .82rem;
        }

        .review-list li strong {
            max-width: 65%;
            text-align: right;
            overflow-wrap: anywhere;
            font-size: .84rem;
        }

        @media (prefers-reduced-motion: reduce) {
            .wizard-panel.is-entering {
                animation: none;
            }
        }

        .form-section+.form-section {
            margin-top: 27px;
            padding-top: 25px;
            border-top: 1px solid #edf1ed;
        }

        .section-heading {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 16px;
        }

        .section-number {
            display: grid;
            flex: 0 0 29px;
            place-items: center;
            width: 29px;
            height: 29px;
            color: var(--green);
            background: #eaf5ed;
            border-radius: 9px;
            font-size: .78rem;
            font-weight: 800;
        }

        .section-heading h3 {
            margin: 1px 0 3px;
            font-size: .97rem;
            font-weight: 760;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: .79rem;
        }

        .form-label {
            margin-bottom: 7px;
            color: #34453c;
            font-size: .81rem;
            font-weight: 700;
        }

        .form-label .req {
            color: #d84d4d;
        }

        .form-control,
        .form-select {
            min-height: 46px;
            color: var(--ink);
            border-color: #dce5dc;
            border-radius: 10px;
            font-size: .89rem;
            box-shadow: none !important;
        }

        textarea.form-control {
            min-height: 108px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #58a876;
            box-shadow: 0 0 0 3px rgba(22, 128, 74, .1) !important;
        }

        .form-control::placeholder {
            color: #a1aca4;
        }

        .hint {
            margin-top: 6px;
            color: #86938a;
            font-size: .74rem;
        }

        .location-panel {
            overflow: hidden;
            border: 1px solid #dfe9df;
            border-radius: 14px;
        }

        .location-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 15px;
            background: #f8fbf7;
        }

        .location-copy {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .location-icon {
            display: grid;
            flex: 0 0 37px;
            place-items: center;
            width: 37px;
            height: 37px;
            color: var(--green);
            background: #e8f4e9;
            border-radius: 11px;
            font-size: 1.05rem;
        }

        .location-copy strong {
            display: block;
            font-size: .83rem;
        }

        .location-copy small {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: .74rem;
        }

        .btn-detect {
            flex: 0 0 auto;
            padding: .63rem .86rem;
            color: var(--green);
            background: #fff;
            border: 1px solid #cfe1d2;
            border-radius: 9px;
            font-size: .77rem;
            font-weight: 750;
        }

        .btn-detect:hover {
            color: #fff;
            background: var(--green);
            border-color: var(--green);
        }

        .map-placeholder {
            position: relative;
            display: grid;
            min-height: 158px;
            overflow: hidden;
            place-items: center;
            background-color: #edf3eb;
            background-image: linear-gradient(30deg, transparent 47%, rgba(87, 139, 98, .12) 48%, rgba(87, 139, 98, .12) 51%, transparent 52%), linear-gradient(145deg, transparent 46%, rgba(87, 139, 98, .1) 47%, rgba(87, 139, 98, .1) 50%, transparent 51%), radial-gradient(#b8cdb8 .8px, transparent .8px);
            background-size: 100% 100%, 100% 100%, 15px 15px;
        }

        .map-road {
            position: absolute;
            width: 120%;
            height: 13px;
            background: rgba(255, 255, 255, .78);
            border: 1px solid rgba(132, 160, 132, .22);
            transform: rotate(-13deg);
        }

        .map-road.road-two {
            width: 80%;
            height: 10px;
            transform: rotate(62deg);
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
            transform: rotate(-45deg);
        }

        .map-pin i {
            transform: rotate(45deg);
        }

        .map-caption {
            position: absolute;
            right: 12px;
            bottom: 10px;
            z-index: 1;
            padding: 5px 8px;
            color: #526457;
            background: rgba(255, 255, 255, .9);
            border: 1px solid rgba(219, 231, 219, .9);
            border-radius: 6px;
            font-size: .68rem;
            font-weight: 650;
        }

        .coords-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 13px;
            color: #657369;
            background: #fff;
            font-size: .74rem;
        }

        .coords-value {
            color: var(--forest);
            font-weight: 700;
        }

        .upload-zone {
            position: relative;
            display: block;
            padding: 22px 15px;
            text-align: center;
            background: #fafcf9;
            border: 1.5px dashed #cbdacb;
            border-radius: 13px;
            cursor: pointer;
            transition: .2s ease;
        }

        .upload-zone:hover,
        .upload-zone.dragover {
            background: #f2f8f1;
            border-color: #55a16d;
        }

        .upload-icon {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            margin: 0 auto 9px;
            color: var(--green);
            background: #e8f4e9;
            border-radius: 13px;
            font-size: 1.1rem;
        }

        .upload-zone strong {
            display: block;
            color: #34453c;
            font-size: .84rem;
        }

        .upload-zone strong span {
            color: var(--green);
        }

        .upload-zone small {
            display: block;
            margin-top: 5px;
            color: #87948b;
            font-size: .72rem;
        }

        .upload-input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .photo-preview {
            display: none;
            align-items: center;
            gap: 11px;
            margin-top: 12px;
            padding: 9px 11px;
            background: #f6faf5;
            border: 1px solid #e0ebe0;
            border-radius: 10px;
        }

        .photo-preview.visible {
            display: flex;
        }

        .photo-thumb {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: 8px;
        }

        .photo-meta {
            flex: 1;
            min-width: 0;
        }

        .photo-meta strong {
            display: block;
            overflow: hidden;
            font-size: .77rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .photo-meta small {
            color: var(--muted);
            font-size: .69rem;
        }

        .remove-photo {
            padding: 5px 8px;
            color: #a94442;
            background: transparent;
            border: 0;
            font-size: .75rem;
            font-weight: 700;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .privacy-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 15px;
            padding: 12px 13px;
            color: #637166;
            background: #f7faf6;
            border: 1px solid #e8eee7;
            border-radius: 10px;
            font-size: .75rem;
            line-height: 1.5;
        }

        .privacy-note i {
            margin-top: 1px;
            color: var(--green);
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #edf1ed;
        }

        .form-actions small {
            color: #86938a;
            font-size: .74rem;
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
            box-shadow: 0 5px 12px rgba(22, 128, 74, .16);
        }

        .submit-btn:hover {
            color: #fff;
            background: #116d3d;
            transform: translateY(-1px);
        }

        .sidebar {
            display: grid;
            gap: 15px;
        }

        .side-card {
            padding: 19px;
            box-shadow: 0 10px 28px rgba(22, 52, 36, .045);
        }

        .side-card h3 {
            margin: 0 0 12px;
            font-size: .91rem;
            font-weight: 760;
        }

        .side-card p {
            margin: 0;
            color: var(--muted);
            font-size: .78rem;
            line-height: 1.6;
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
            font-size: 1rem;
        }

        .help-list {
            display: grid;
            gap: 13px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .help-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            color: #5f6f64;
            font-size: .77rem;
            line-height: 1.45;
        }

        .help-list i {
            margin-top: 1px;
            color: var(--green);
        }

        .emergency-card {
            color: #fff;
            background: var(--forest);
            border-color: var(--forest);
        }

        .emergency-card h3 {
            color: #fff;
        }

        .emergency-card p {
            color: rgba(255, 255, 255, .72);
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
        }

        .hotline i {
            color: var(--lime);
        }

        .hotline strong {
            font-size: .87rem;
        }

        .hotline small {
            display: block;
            color: rgba(255, 255, 255, .65);
            font-size: .67rem;
        }

        .success-message {
            display: none;
            margin-bottom: 20px;
            padding: 15px 17px;
            color: #215c35;
            background: #eaf6ec;
            border: 1px solid #cce6d0;
            border-radius: 12px;
        }

        .success-message.show {
            display: block;
        }

        .success-message strong {
            display: block;
            margin-bottom: 3px;
        }

        /* Shared x-footer component styling to match the About-page footer. */
        body>footer {
            flex: 0 0 auto;
            width: 100%;
            margin-top: auto !important;
            padding: 3rem 0 1.5rem !important;
            color: rgba(255, 255, 255, .68);
            background: #10231a !important;
            background-color: #10231a !important;
            background-image: none !important;
            border-top: 1px solid rgba(184, 233, 134, .18) !important;
            font-size: 1rem;
        }

        body>footer .container {
            max-width: 1320px;
        }

        body>footer .row {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 1.25rem;
        }

        body>footer h6 {
            margin-bottom: .8rem !important;
            font-size: 1rem;
        }

        body>footer .small {
            font-size: .875rem !important;
        }

        body>footer p,
        body>footer ul {
            line-height: 1.6;
        }

        body>footer .text-white-50 {
            color: rgba(255, 255, 255, .62) !important;
        }

        body>footer .text-success {
            color: #16804a !important;
        }

        body>footer .footer-link {
            color: rgba(255, 255, 255, .64);
            text-decoration: none;
            transition: color .2s ease;
        }

        body>footer .footer-link:hover {
            color: #b8e986 !important;
            text-decoration: underline;
        }

        /* Quick Links remain un-underlined even on hover and keyboard focus. */
        body>footer .container>.row:first-child>.col-lg-2 a.footer-link,
        body>footer .container>.row:first-child>.col-lg-2 a.footer-link:hover,
        body>footer .container>.row:first-child>.col-lg-2 a.footer-link:focus,
        body>footer .container>.row:first-child>.col-lg-2 a.footer-link:focus-visible {
            text-decoration: none !important;
        }

        body>footer hr {
            margin: 1.25rem 0;
            border-color: rgba(255, 255, 255, .14);
            opacity: 1;
        }

        body>footer .btn-outline-success {
            color: #16804a;
            border-color: rgba(22, 128, 74, .7);
        }

        body>footer .btn-outline-success:hover {
            color: #fff;
            background: #16804a;
        }

        @media (max-width: 991.98px) {
            .layout {
                grid-template-columns: minmax(0, 1fr) 260px;
                gap: 16px;
            }

            .form-body,
            .form-intro {
                padding-right: 22px;
                padding-left: 22px;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 66px;
            }

            .navbar {
                min-height: 66px;
            }

            .hero {
                padding: 34px 0 30px;
            }

            .page-wrap {
                padding-top: 20px;
            }

            .layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                grid-template-columns: 1fr 1fr;
            }

            .emergency-card {
                grid-column: 1 / -1;
            }

            .progress-shell {
                padding: 12px 13px;
            }

            .progress-step {
                gap: 7px;
            }

            .progress-step:not(:last-child)::after {
                margin: 0 6px;
            }

            .step-label {
                font-size: .68rem;
            }
        }

        @media (max-width: 575.98px) {
            .form-intro {
                padding: 20px 17px 17px;
            }

            .form-body {
                padding: 20px 17px 21px;
            }

            .required-note {
                display: none;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .sidebar {
                grid-template-columns: 1fr;
            }

            .emergency-card {
                grid-column: auto;
            }

            .progress-shell {
                gap: 0;
            }

            .step-circle {
                flex-basis: 27px;
                width: 27px;
                height: 27px;
                font-size: .73rem;
            }

            .step-label {
                max-width: 67px;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .progress-step:not(:last-child)::after {
                margin: 0 5px;
            }

            .location-actions {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-detect {
                width: 100%;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .submit-btn {
                width: 100%;
            }

            .wizard-controls {
                flex-wrap: wrap;
            }

            .wizard-controls .hint {
                order: -1;
                width: 100%;
            }

            .wizard-controls .submit-btn {
                width: auto;
                flex: 1;
            }

            .wizard-controls .wizard-back {
                flex: 1;
            }
        }

        /* Screenshot-matched CivicPatrol navbar and readable navigation links. */
        /* body {
            padding-top: 80px;
        } */

        /* .navbar {
            position: fixed;
            z-index: 1030;
            top: 0;
            right: 6px;
            left: 0;
            min-height: 80px;
            padding-top: 0;
            padding-bottom: 0;
            background: #10231b !important;
            border-bottom: 1px solid rgba(184, 233, 134, .18) !important;
            box-shadow: 0 5px 18px rgba(0, 0, 0, .12) !important;
        }

        .navbar>.container,
        .navbar>.container-fluid {
            min-height: 85px;
            align-items: center;
        }

        .navbar .navbar-brand {
            color: #f7faf7;
            font-size: 1rem;
            font-weight: 800;
        }

        .navbar .navbar-brand .text-success {
            color: #b8e986 !important;
        }

        .navbar .nav-link {
            padding: .55rem .8rem;
            color: rgba(255, 255, 255, .68) !important;
            font-size: .95rem;
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: .005em;
            white-space: nowrap;
            transition: color .2s ease;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus-visible {
            color: #b8e986 !important;
        }

        .navbar .nav-link.active {
            color: #f7faf7 !important;
        }

        .navbar .nav-report {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: .42rem;
            padding: .55rem 1.15rem;
            color: #17301e !important;
            background: #a9e93e !important;
            border: 1px solid #a9e93e !important;
            border-radius: 50rem;
            font-size: .86rem;
            font-weight: 780;
            line-height: 1.1;
            white-space: nowrap;
            box-shadow: none;
            transition: background-color .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .navbar .nav-report:hover {
            color: #17301e !important;
            background: #b8f052 !important;
            border-color: #b8f052 !important;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(169, 233, 62, .2);
        }

        .navbar .nav-portal-btn {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: .42rem;
            padding: .55rem 1.05rem;
            color: #f4f7f4 !important;
            background: transparent !important;
            border: 1px solid rgba(255, 255, 255, .35) !important;
            border-radius: 50rem;
            font-size: .86rem;
            font-weight: 730;
            line-height: 1.1;
            white-space: nowrap;
            box-shadow: none;
            transition: color .2s ease, background-color .2s ease, border-color .2s ease, transform .2s ease;
        }

        .navbar .nav-portal-btn:hover,
        .navbar .nav-portal-btn:focus-visible {
            color: #1f2d24 !important;
            background: #fff !important;
            border-color: #fff !important;
            transform: translateY(-1px);
        }

        .navbar .nav-report i,
        .navbar .nav-portal-btn i {
            font-size: .95rem;
            line-height: 1;
        }

        .navbar .navbar-nav {
            align-items: center;
        }

        .navbar .navbar-collapse {
            align-items: center;
        }

        @media (min-width: 992px) {
            .navbar .navbar-collapse {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
            }

            .navbar .navbar-nav {
                align-items: center;
                justify-content: center;
                margin-left: auto !important;
                margin-right: auto !important;
            }

            .navbar .navbar-collapse>.d-flex {
                display: flex;
                flex: 0 0 auto;
                align-items: center;
               
            }
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 68px;
            }

            .navbar {
                min-height: 70px;
                padding: .35rem 0;
            }

            .navbar>.container,
            .navbar>.container-fluid {
                min-height: 55px;
            }

            .navbar .navbar-collapse {
                padding: .87 rem 0 .88rem;
            }

            .navbar .navbar-nav {
                align-items: stretch;
            }

            .navbar .nav-link {
                padding: .55rem .35rem;
            }

            .navbar .nav-report,
            .navbar .nav-portal-btn {
                width: 100%;
                margin-top: .56rem;
            }
        } */
    </style>
</head>

<body >
    <!-- NAVBAR -->
    <x-navbar />

    <header class="hero">
        <div class="container position-relative" style="z-index:1">
            <div class="eyebrow"><span class="eyebrow-dot"></span> CivicPatrol · Panabo City</div>
            <h1>Help make our streets<br class="d-none d-sm-block"> safer for everyone.</h1>
            <p>Report a public hazard or damaged infrastructure. Your report helps city teams find the issue and respond faster.</p>
        </div>
    </header>

    <main class="page-wrap">
        <div class="container">
            <div class="progress-shell" aria-label="Report progress">
                <div class="progress-step active"><span class="step-circle">1</span><span class="step-label">Report details</span></div>
                <div class="progress-step"><span class="step-circle">2</span><span class="step-label">Your contact</span></div>
                <div class="progress-step"><span class="step-circle">3</span><span class="step-label">Review &amp; send</span></div>
            </div>

            <div class="success-message" id="successMessage" role="status" aria-live="polite">
                <strong><i class="bi bi-check-circle-fill me-1"></i> Your report details are ready.</strong>
                This page is a front-end preview. Connect the form to your report submission route to send it to the city.
            </div>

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
                    <!-- Preview form: replace action="#" and the demo submit handler with your Laravel report endpoint. -->
                    <form class="form-body" id="reportForm" action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="wizard-panel is-entering" data-wizard-panel="1">
                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">1</span>
                                    <div>
                                        <h3>What needs attention?</h3>
                                        <p>Choose the category that best describes the issue.</p>
                                    </div>
                                </div>
                                <label for="hazardCategory" class="form-label">Hazard category <span class="req">*</span></label>
                                <select class="form-select" id="hazardCategory" name="category" required>
                                    <option value="" selected disabled>Select a hazard type</option>
                                    <option value="streetlight">Broken streetlight</option>
                                    <option value="drainage">Clogged or damaged drainage</option>
                                    <option value="road">Uneven or damaged road / pothole</option>
                                    <option value="tree">Fallen or hazardous tree</option>
                                    <option value="calamity">Storm, flood, or landslide damage</option>
                                    <option value="other">Other hazard or concern</option>
                                </select>
                                <div class="hint">For urgent emergencies, contact the city hotline rather than waiting for an online report.</div>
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
                                        <div class="location-copy"><span class="location-icon"><i class="bi bi-geo-alt-fill"></i></span><span><strong>Set the hazard location</strong><small id="locationStatus">Use your current location or enter coordinates.</small></span></div>
                                        <button class="btn-detect" type="button" id="detectLocation"><i class="bi bi-crosshair me-1"></i> Use my location</button>
                                    </div>
                                    <div class="map-placeholder" aria-label="Map preview for Panabo City">
                                        <span class="map-road"></span><span class="map-road road-two"></span>
                                        <span class="map-pin"><i class="bi bi-geo-fill"></i></span>
                                        <span class="map-caption"><i class="bi bi-arrows-move me-1"></i>Map preview</span>
                                    </div>
                                    <div class="coords-row"><span><i class="bi bi-pin-map me-1"></i>Coordinates</span><span class="coords-value" id="coordinates">7.3061, 125.6836</span></div>
                                </div>
                                <input type="hidden" name="latitude" id="latitude" value="7.3061">
                                <input type="hidden" name="longitude" id="longitude" value="125.6836">
                                <div class="hint">Location is approximate until you grant permission to use GPS. The map shown is a visual preview.</div>
                            </div>

                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">3</span>
                                    <div>
                                        <h3>Add a description and photo</h3>
                                        <p>A few details and a clear photo help us assess the issue.</p>
                                    </div>
                                </div>
                                <div class="mb-3" id="assetField" hidden>
                                    <label for="assetTag" class="form-label">Pole ID / asset tag <span class="text-muted fw-normal">(optional)</span></label>
                                    <input type="text" class="form-control" id="assetTag" name="asset_tag" placeholder="For example, P-402">
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Describe the issue <span class="req">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="What is damaged, when did you notice it, and is it creating an immediate danger?" required></textarea>
                                </div>
                                <div>
                                    <label for="proofPhoto" class="form-label">Photo evidence <span class="req">*</span></label>
                                    <label class="upload-zone" id="uploadZone" for="proofPhoto">
                                        <span class="upload-icon"><i class="bi bi-camera-fill"></i></span>
                                        <strong><span>Choose a photo</span> or drag it here</strong>
                                        <small>JPG, PNG, or WEBP · Up to 10 MB</small>
                                        <input class="upload-input" type="file" id="proofPhoto" name="photo" accept="image/jpeg,image/png,image/webp" required>
                                    </label>
                                    <div class="photo-preview" id="photoPreview">
                                        <img class="photo-thumb" id="photoThumb" alt="Selected hazard photo preview">
                                        <div class="photo-meta"><strong id="photoName"></strong><small id="photoSize"></small></div>
                                        <button class="remove-photo" id="removePhoto" type="button" aria-label="Remove selected photo"><i class="bi bi-trash3"></i> Remove</button>
                                    </div>
                                </div>
                            </div>

                            <div class="wizard-controls">
                                <span class="hint mb-0">Step 1 of 3 · Report details</span>
                                <button class="submit-btn" type="button" data-wizard-next>Continue <i class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="wizard-panel" data-wizard-panel="2" hidden>
                            <div class="form-section">
                                <div class="section-heading"><span class="section-number">4</span>
                                    <div>
                                        <h3>How can we reach you?</h3>
                                        <p>We’ll use these details only for report follow-up.</p>
                                    </div>
                                </div>
                                <div class="contact-grid">
                                    <div><label for="fullName" class="form-label">Full name <span class="req">*</span></label><input class="form-control" type="text" id="fullName" name="full_name" autocomplete="name" placeholder="Your name" required></div>
                                    <div><label for="phone" class="form-label">Mobile number <span class="req">*</span></label><input class="form-control" type="tel" id="phone" name="phone" autocomplete="tel" placeholder="+63 9XX XXX XXXX" required></div>
                                </div>
                                <div class="privacy-note"><i class="bi bi-shield-lock-fill"></i><span>Your contact information is used for report updates and is not shown publicly on the hazard map.</span></div>
                            </div>

                            <div class="wizard-controls">
                                <button class="wizard-back" type="button" data-wizard-back><i class="bi bi-arrow-left me-1"></i> Back</button>
                                <span class="hint mb-0">Step 2 of 3 · Your contact</span>
                                <button class="submit-btn" type="button" data-wizard-next>Review report <i class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="wizard-panel" data-wizard-panel="3" hidden>
                            <div class="section-heading"><span class="section-number"><i class="bi bi-check2"></i></span>
                                <div>
                                    <h3>Review your report</h3>
                                    <p>Check the information below before sending.</p>
                                </div>
                            </div>
                            <ul class="review-list">
                                <li><span>Hazard</span><strong id="reviewCategory">—</strong></li>
                                <li><span>Location</span><strong id="reviewCoordinates">—</strong></li>
                                <li><span>Description</span><strong id="reviewDescription">—</strong></li>
                                <li><span>Photo</span><strong id="reviewPhoto">—</strong></li>
                                <li><span>Contact</span><strong id="reviewContact">—</strong></li>
                            </ul>
                            <div class="wizard-controls">
                                <button class="wizard-back" type="button" data-wizard-back><i class="bi bi-arrow-left me-1"></i> Back</button>
                                <span class="hint mb-0">Step 3 of 3 · Review &amp; send</span>
                                <button class="submit-btn" type="submit">Submit report <i class="bi bi-check2 ms-2"></i></button>
                            </div>
                        </div>
                    </form>
                </section>

                <aside class="sidebar" aria-label="Reporting guidance">
                    <section class="side-card">
                        <span class="tip-icon"><i class="bi bi-lightbulb-fill"></i></span>
                        <h3>Tips for a useful report</h3>
                        <ul class="help-list">
                            <li><i class="bi bi-check-circle-fill"></i><span>Choose the closest matching hazard category.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Include a nearby landmark or street name in your description.</span></li>
                            <li><i class="bi bi-check-circle-fill"></i><span>Take a clear photo from a safe distance.</span></li>
                        </ul>
                    </section>
                    <section class="side-card">
                        <h3>What happens next?</h3>
                        <p>Your report is reviewed by the appropriate city team. You can use your reference code to follow updates after submission.</p>
                        <div class="mt-3"><a href="{{ url('/home#tracking-section') }}" class="small fw-bold" style="color:var(--green)">How report tracking works <i class="bi bi-arrow-up-right ms-1"></i></a></div>
                    </section>
                    <section class="side-card emergency-card">
                        <h3><i class="bi bi-telephone-outbound me-1"></i> Immediate danger?</h3>
                        <p>For urgent hazards or emergencies, call the city response hotline directly.</p>
                        <a class="hotline" href="tel:+63846281234"><i class="bi bi-telephone-fill"></i><span><strong>(084) 628-1234</strong><small>CDRRMO Hotline</small></span></a>
                    </section>
                </aside>
            </div>
        </div>

    </main>

    <x-footer />


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const category = document.getElementById('hazardCategory');
        const assetField = document.getElementById('assetField');
        category.addEventListener('change', () => {
            assetField.hidden = category.value !== 'streetlight';
        });

        const locationButton = document.getElementById('detectLocation');
        locationButton.addEventListener('click', () => {
            const status = document.getElementById('locationStatus');
            if (!navigator.geolocation) {
                status.textContent = 'GPS is not available in this browser. The default location is shown.';
                return;
            }
            locationButton.disabled = true;
            locationButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Finding location…';
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude.toFixed(5);
                const lng = position.coords.longitude.toFixed(5);
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                document.getElementById('coordinates').textContent = `${lat}, ${lng}`;
                status.textContent = 'Current location added. Check the pin before you submit.';
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="bi bi-check2 me-1"></i> Location added';
            }, () => {
                status.textContent = 'Could not access GPS. Check browser permissions or use the default location.';
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="bi bi-crosshair me-1"></i> Try again';
            }, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            });
        });

        const fileInput = document.getElementById('proofPhoto');
        const zone = document.getElementById('uploadZone');
        const preview = document.getElementById('photoPreview');
        const showPhoto = (file) => {
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024) {
                fileInput.value = '';
                alert('Choose a JPG, PNG, or WEBP image under 10 MB.');
                return;
            }
            document.getElementById('photoName').textContent = file.name;
            document.getElementById('photoSize').textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
            document.getElementById('photoThumb').src = URL.createObjectURL(file);
            preview.classList.add('visible');
        };
        fileInput.addEventListener('change', () => showPhoto(fileInput.files[0]));
        document.getElementById('removePhoto').addEventListener('click', () => {
            fileInput.value = '';
            preview.classList.remove('visible');
            document.getElementById('photoThumb').removeAttribute('src');
        });
        ['dragenter', 'dragover'].forEach(eventName => zone.addEventListener(eventName, event => {
            event.preventDefault();
            zone.classList.add('dragover');
        }));
        ['dragleave', 'drop'].forEach(eventName => zone.addEventListener(eventName, event => {
            event.preventDefault();
            zone.classList.remove('dragover');
        }));
        zone.addEventListener('drop', event => {
            if (event.dataTransfer.files.length) {
                fileInput.files = event.dataTransfer.files;
                showPhoto(fileInput.files[0]);
            }
        });

        // Three-step wizard: validate each panel, animate transitions, then show a review.
        const reportForm = document.getElementById('reportForm');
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

        function validateCurrentStep() {
            const panel = wizardPanels.find(item => Number(item.dataset.wizardPanel) === currentStep);
            const invalid = [...panel.querySelectorAll('input, select, textarea')]
                .find(field => !field.checkValidity());
            if (invalid) {
                invalid.reportValidity();
                invalid.focus();
                return false;
            }
            return true;
        }

        function updateReview() {
            const selectedCategory = category.options[category.selectedIndex];
            document.getElementById('reviewCategory').textContent = selectedCategory?.text || '—';
            document.getElementById('reviewCoordinates').textContent = document.getElementById('coordinates').textContent;
            document.getElementById('reviewDescription').textContent = document.getElementById('description').value.trim() || '—';
            document.getElementById('reviewPhoto').textContent = fileInput.files[0]?.name || '—';
            const name = document.getElementById('fullName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            document.getElementById('reviewContact').textContent = [name, phone].filter(Boolean).join(' · ') || '—';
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

        // Demo-only submission feedback; replace with the Laravel route and normal server response.
        reportForm.addEventListener('submit', event => {
            event.preventDefault();
            if (currentStep !== 3 || !validateCurrentStep()) return;
            document.getElementById('successMessage').classList.add('show');
            document.getElementById('successMessage').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        });
    </script>
</body>

</html>