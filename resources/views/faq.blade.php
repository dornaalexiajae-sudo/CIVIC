<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ — CivicPatrol Panabo</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    {{-- Brand colors now live once in styles.css (imported by app.css) --}}
    @vite('resources/css/pages/faq.css')
    <x-pwa-head />
    <x-orion-tag />
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- NAVBAR -->
    <x-navbar />

    <section class="s-page-head" data-enter>
        <div class="container">
            <div>
                <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">FAQs</span></nav>
                <h1 class="s-h1">Frequently asked questions</h1>
                <p class="s-lead">Quick answers about reporting hazards, tracking repairs and staff access.</p>
            </div>
        </div>
    </section>

    <main class="container my-5 flex-grow-1" style="max-width: 900px;">

        <!-- SEARCH BAR (Optional Wireframe Element) -->
        <div class="card shadow-sm border-0 p-3 mb-4 bg-white">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" aria-label="Search frequently asked questions" class="form-control border-start-0 bg-light" placeholder="Search questions (e.g., ticket ID, status, account)...">
            </div>
        </div>

        <!-- CATEGORY 1: PUBLIC & RESIDENTS -->
        <div class="mb-4">
            <h2 class="h5 fw-bold text-dark category-header mb-3">Reporting and tracking</h2>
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
                            Upon submitting a report, you will receive a unique <strong>Ticket Reference Number</strong>. You can enter this ID on the <a href="{{ url('/home') }}#tracking-section" class="text-success fw-semibold">Track Status</a>page to see live updates from LGU dispatchers and repair crews.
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
            <h2 class="h5 fw-bold text-dark category-header mb-3">Staff portal and accounts</h2>
            <div class="accordion shadow-sm" id="staffFaqAccordion">

                <div class="accordion-item border-0 mb-2 rounded overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                            Who can sign in to the admin and technician portals?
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
                <a href="{{ url('/report') }}" class="s-btn s-btn-primary me-2 mb-2"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard</a>
                <a href="tel:+63848221198" class="s-btn s-btn-secondary mb-2"><i class="bi bi-telephone-fill" aria-hidden="true"></i>Call CDRRMO (084) 822-1198</a>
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
                    question.style.setProperty("--rain-delay", `${questionIndex * 140}ms`);
                    question.style.setProperty("--rain-x", questionIndex % 2 ? "12px" : "-12px");
                });
            });

            document.documentElement.classList.add("js-reveal");
            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        entry.target.querySelectorAll(".rainfall-item").forEach((item, itemIndex) => {
                            window.setTimeout(() => item.classList.add("is-appeared"), itemIndex * 140 + 520);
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