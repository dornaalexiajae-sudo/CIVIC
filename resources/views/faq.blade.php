<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ | CivicPatrol Panabo City Hazard & Repair Tracker</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    <style>
        :root {
            --brand-green: #16804a;
            --brand-green-dark: #11663a;
            --brand-green-light: #eaf5ed;
            --brand-black: #12231b;
            --brand-dark-gray: #193329;
            --brand-white: #ffffff;
            --brand-offwhite: #f4f7f4;
            --brand-lime: #b8e986;
        }


        body {
            min-height: 100vh;
            color: #1b2a21;
            background-color: var(--brand-offwhite) !important;
            padding-top: 72px;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        /* Match the shared navbar styling used on the About page. */
       .navbar {
            min-height: 76px;
            transition: all 0.3s ease-in-out;
            backdrop-filter: blur(10px);
            background: rgba(18, 35, 27, .96) !important;
            border-bottom: 1px solid rgba(184, 233, 134, .23) !important;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .13) !important;
            padding-left: 9.6vh;
        }

        .navbar-brand {
            letter-spacing: .045em;
        }

        .navbar-brand .text-success {
            color: var(--brand-lime) !important;
        }

        .nav-link {
            font-weight: 550;
        }

        .nav-link:hover,
        .nav-link:focus-visible {
            color: var(--brand-lime) !important;
        }

        .navbar .btn-success {
            color: #10251a;
            background: var(--brand-lime);
            border-color: var(--brand-lime);
        }

        .navbar .btn-success:hover {
            color: #10251a;
            background: #c9f39f;
            border-color: #c9f39f;
        }

        /* Shared Admin / Tech Login button treatment from the other CivicPatrol pages. */
        .nav-portal-btn {
            border-radius: 50rem;
            border: 1px solid rgba(255, 255, 255, .3);
            transition: all .25s ease-in-out;
        }

        .nav-portal-btn:hover {
            background-color: #fff !important;
            color: #12231b !important;
            border-color: #fff !important;
        }

        /* Keep the shared footer dark green and anchored at the bottom on short pages. */
        main {
            flex: 1 0 auto;
            width: 100%;
        }

        body>footer,
        body>footer[class],
        body>.site-footer,
        body>.footer {
            flex-shrink: 0;
            width: 100%;
            padding: 24px 0;
            color: rgba(255, 255, 255, .68);
            background: #10231a !important;
            background-color: #10231a !important;
            background-image: none !important;
           
        }

        body>footer[class*="bg-"],
        body>.site-footer[class*="bg-"],
        body>.footer[class*="bg-"] {
            background: #10231a !important;
            background-color: #10231a !important;
            background-image: none !important;
        }

        body>footer a,
        body>.site-footer a,
        body>.footer a {
            color: rgba(255, 255, 255, .72);
        }

        body>footer a:hover,
        body>.site-footer a:hover,
        body>.footer a:hover {
            color: var(--brand-lime) !important;
        }

        .footer-brand {
            color: #fff;
            font-weight: 800;
            letter-spacing: .04em;
        }

        .footer-brand span,
        footer .navbar-brand .text-success {
            color: var(--brand-lime) !important;
        }

        /* Keep the Quick Links column clean; other footer links keep their own behavior. */
        body > footer .col-lg-2 .footer-link,
        body > footer .col-lg-2 .footer-link:hover,
        body > footer .col-lg-2 .footer-link:focus,
        body > footer .col-lg-2 .footer-link:focus-visible {
            text-decoration: none !important;
        }

        header.bg-dark {
            background: radial-gradient(ellipse at 85% 0%, rgba(184, 233, 134, .16), transparent 32%), linear-gradient(125deg, #10251d, #194a33) !important;
            border-bottom: 1px solid rgba(184, 233, 134, .19);
        }

        .accordion-button:not(.collapsed) {
            color: var(--brand-green-dark);
            background-color: #eaf5ed;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(22, 128, 74, 0.25);
        }

        .category-header {
            border-left: 4px solid var(--brand-green);
            padding-left: 0.75rem;
        }

        /* FAQ scroll entrance: content eases inward, questions fall in sequence. */
        .js-reveal .faq-reveal {
            opacity: 0;
            transform: translate3d(var(--faq-x, 0), 22px, 0) scale(.985);
            transition: opacity .7s cubic-bezier(.2, .7, .25, 1),
                transform .78s cubic-bezier(.2, .7, .25, 1);
        }

        .js-reveal .faq-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        .js-reveal .faq-reveal .rainfall-item {
            opacity: 0;
            transform: translate3d(var(--rain-x, 0), 10px, 0) scale(.86);
            transform-origin: center;
            transition: opacity .45s ease,
                transform .58s cubic-bezier(.16, 1, .3, 1);
            transition-delay: var(--rain-delay, 0ms);
        }

        .js-reveal .faq-reveal.is-visible .rainfall-item {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* Small hover/focus lift only after that question's pop-in has finished. */
        .js-reveal .faq-reveal .accordion-item.is-appeared {
            position: relative;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .js-reveal .faq-reveal .accordion-item.is-appeared:hover,
        .js-reveal .faq-reveal .accordion-item.is-appeared:focus-within {
            z-index: 1;
            transform: translate3d(0, -2px, 0) scale(1);
            box-shadow: 0 7px 16px rgba(18, 35, 27, .1);
        }

        .faq-reveal .accordion-button {
            transition: color .2s ease, background-color .2s ease;
        }

        .faq-reveal .accordion-item.is-appeared:hover .accordion-button.collapsed,
        .faq-reveal .accordion-item.is-appeared:focus-within .accordion-button.collapsed {
            background-color: #f7faf7;
        }

        @media (prefers-reduced-motion: reduce) {

            .faq-reveal .accordion-item,
            .faq-reveal .accordion-button {
                transition: none !important;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 66px;
            }

            .navbar {
                min-height: 66px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- NAVBAR -->
    <x-navbar />

    <!-- PAGE HEADER -->
    <header class="bg-dark text-white py-4 mb-4">
        <div class="container text-center">
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-question-circle me-2"></i>Frequently Asked Questions</h1>
            <p class="text-white-50 small mb-0">Find quick answers about reporting hazards, tracking repairs, and portal access.</p>
        </div>
    </header>

    <main class="container mb-5 flex-grow-1" style="max-width: 900px;">

        <!-- SEARCH BAR (Optional Wireframe Element) -->
        <div class="card shadow-sm border-0 p-3 mb-4 bg-white">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0 bg-light" placeholder="Search questions (e.g., ticket ID, status, account)...">
            </div>
        </div>

        <!-- CATEGORY 1: PUBLIC & RESIDENTS -->
        <div class="mb-4">
            <h2 class="h5 fw-bold text-dark category-header mb-3">Public Reporting & Tracking</h2>
            <div class="accordion shadow-sm" id="publicFaqAccordion">

                <div class="accordion-item border-0 mb-2 rounded overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            Do I need an account to report a hazard?
                        </button>
                    </h3>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#publicFaqAccordion">
                        <div class="accordion-body text-secondary small">
                            No! CivicPatrol allows any resident of Panabo City to file a report directly without logging in or creating an account.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mb-2 rounded overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            How do I track the progress of my report?
                        </button>
                    </h3>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#publicFaqAccordion">
                        <div class="accordion-body text-secondary small">
                            Upon submitting a report, you will receive a unique <strong>Ticket Reference Number</strong>. You can enter this ID on the <a href="/track" class="text-success fw-semibold">Track Status</a> page to see live updates from LGU dispatchers and repair crews.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 rounded overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            Can I file a report anonymously?
                        </button>
                    </h3>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#publicFaqAccordion">
                        <div class="accordion-body text-secondary small">
                            Yes. Contact details are completely optional. However, leaving a phone number or email helps dispatch officers contact you if additional location landmarks are needed.
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- CATEGORY 2: STAFF & PORTAL ACCESS -->
        <div class="mb-4">
            <h2 class="h5 fw-bold text-dark category-header mb-3">Portal & Account Access</h2>
            <div class="accordion shadow-sm" id="staffFaqAccordion">

                <div class="accordion-item border-0 mb-2 rounded overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            Who can log in to the Administrative & Technician Portals?
                        </button>
                    </h3>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#staffFaqAccordion">
                        <div class="accordion-body text-secondary small">
                            Only authorized LGU staff, department heads, and assigned field repair technicians possess login credentials. Residents do not need to log in to use CivicPatrol.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 rounded overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                            What should I do if I forgot my staff credentials?
                        </button>
                    </h3>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#staffFaqAccordion">
                        <div class="accordion-body text-secondary small">
                            Contact the Panabo City LGU IT Helpdesk at <strong>(084) XXX-XXXX</strong> or email <a href="mailto:support@panabocity.gov.ph" class="text-success">support@panabocity.gov.ph</a> for credential resetting.
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- STILL NEED HELP BOX -->
        <div class="card border-0 bg-white p-4 text-center shadow-sm">
            <i class="bi bi-headset fs-2 text-success mb-2"></i>
            <h3 class="h5 fw-bold mb-1">Still have questions?</h3>
            <p class="text-muted small mb-3">If you need immediate assistance regarding a severe hazard or emergency, please contact the City Disaster Risk Reduction Management Office (CDRRMO).</p>
            <div>
                <a href="/report" class="btn btn-success fw-semibold btn-sm me-2"><i class="bi bi-plus-circle me-1"></i>File a Report</a>
                <a href="mailto:support@panabocity.gov.ph" class="btn btn-outline-secondary fw-semibold btn-sm"><i class="bi bi-envelope me-1"></i>Contact Support</a>
            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Staggered scroll reveal for FAQ sections -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
            if (reduceMotion || !("IntersectionObserver" in window)) return;

            const heading = document.querySelector("header .container");
            const contentBlocks = [...document.querySelectorAll("main > .card, main > .mb-4")];
            const targets = [heading, ...contentBlocks].filter(Boolean);

            targets.forEach((target, index) => {
                target.classList.add("faq-reveal");
                target.style.setProperty("--faq-x", index === 0 ? "0px" : (index % 2 ? "-30px" : "30px"));

                const questions = [...target.querySelectorAll(".accordion-item")];
                questions.forEach((question, questionIndex) => {
                    question.classList.add("rainfall-item");
                    question.style.setProperty("--rain-delay", `${questionIndex * 1000}ms`);
                    question.style.setProperty("--rain-x", questionIndex % 2 ? "12px" : "-12px");
                });
            });

            document.documentElement.classList.add("js-reveal");
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        entry.target.querySelectorAll(".rainfall-item").forEach((item, itemIndex) => {
                            window.setTimeout(() => item.classList.add("is-appeared"), itemIndex * 1000 + 650);
                        });
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: "0px 0px -30px 0px"
            });

            targets.forEach((target) => observer.observe(target));
        });
    </script>
</body>

</html>