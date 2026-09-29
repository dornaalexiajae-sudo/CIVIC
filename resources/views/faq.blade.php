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
@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/components.js'])

    {{-- Brand colors now live once in styles.css (imported by app.css) --}}
    <style>
/* ============================================================
   CivicPatrol shared polish layer
   - Design tokens, one reveal/motion system for every page,
     hardened footer, scrollbar, focus rings, reduced-motion guard.
   - JS hooks preserved: .reveal/.active, .faq-reveal/.is-visible,
     .section-reveal/.is-visible, .cascade-item, .rainfall-item,
     and the --faq-x/--section-x/--cascade-x/--rain-x/--cascade-delay/
     --rain-delay custom properties.
   - Extract to resources/css/civic-shared.css (imported by app.css)
     to remove the per-page duplication entirely.
   ============================================================ */
:root{
  --ease-out:cubic-bezier(.2,.7,.25,1);
  --ease-spring:cubic-bezier(.16,1,.3,1);
  --rv-dur:.68s;
  --rv-item-dur:.52s;
}
html{scrollbar-gutter:stable}
::-webkit-scrollbar{width:10px}
::-webkit-scrollbar-track{background:#12231b}
::-webkit-scrollbar-thumb{background:#16804a;border-radius:5px}
::-webkit-scrollbar-thumb:hover{background:#11663a}
*{scrollbar-width:thin;scrollbar-color:#16804a #12231b}
a,button,[role="button"]{-webkit-tap-highlight-color:transparent}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,[tabindex]:focus-visible{
  outline:3px solid rgba(22,128,74,.42);outline-offset:2px;
}
/* ---------- single reveal system (all pages, all hooks) ---------- */
.js-reveal .reveal,.js-reveal .faq-reveal,.js-reveal .section-reveal{
  opacity:0;
  transform:translate3d(var(--faq-x,var(--section-x,0)),24px,0) scale(.99);
  transition:opacity var(--rv-dur) var(--ease-out),
             transform calc(var(--rv-dur) + .1s) var(--ease-out);
  will-change:opacity,transform;
}
.js-reveal .reveal.reveal-from-left{transform:translate3d(-34px,16px,0)}
.js-reveal .reveal.reveal-from-right{transform:translate3d(34px,16px,0)}
.js-reveal .reveal.active,.js-reveal .faq-reveal.is-visible,.js-reveal .section-reveal.is-visible{
  opacity:1;transform:translate3d(0,0,0) scale(1);
}
.js-reveal .cascade-item,.js-reveal .rainfall-item{
  opacity:0;
  transform:translate3d(var(--rain-x,var(--cascade-x,0)),-18px,0) scale(.985);
  transform-origin:center;
  transition:opacity var(--rv-item-dur) var(--ease-out),
             transform calc(var(--rv-item-dur) + .12s) var(--ease-spring);
  transition-delay:var(--rain-delay,var(--cascade-delay,0ms));
}
.js-reveal .reveal.active .cascade-item,
.js-reveal .faq-reveal.is-visible .rainfall-item,
.js-reveal .section-reveal.is-visible .cascade-item{
  opacity:1;transform:translate3d(0,0,0) scale(1);
}
/* ---------- shared footer hardening (replaces per-page override blocks) ---------- */
body>footer,body>.site-footer,body>.footer{
  flex-shrink:0;width:100%;
  background:#10231a!important;background-image:none!important;
  color:rgba(255,255,255,.68);
}
body>footer .footer-link,body>.site-footer .footer-link{
  color:rgba(255,255,255,.64);text-decoration:none;
  transition:color .2s ease;
}
body>footer .footer-link:hover{color:#b8e986}
body>footer .col-lg-2 .footer-link{text-decoration:none!important}
/* ---------- reduced motion: single guard for every page ---------- */
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  *,*::before,*::after{
    animation-duration:.01ms!important;
    animation-iteration-count:1!important;
    transition-duration:.01ms!important;
    transition-delay:0ms!important;
  }
  .js-reveal .reveal,.js-reveal .faq-reveal,.js-reveal .section-reveal,
  .js-reveal .cascade-item,.js-reveal .rainfall-item{opacity:1!important;transform:none!important}
}
/* ---------- pages that opt into the navbar offset variable ---------- */
@media (max-width:767.98px){body{padding-top:var(--nav-h-mobile,66px)}}
/* ---------- page-specific ---------- */
body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;min-height:100vh;color:#1b2a21;background-color:var(--brand-offwhite,#f4f7f4)!important;padding-top:var(--nav-h,76px);line-height:1.65;-webkit-font-smoothing:antialiased}
main{flex:1 0 auto;width:100%}
header.bg-dark{background:radial-gradient(ellipse at 85% 0%,rgba(184,233,134,.16),transparent 32%),linear-gradient(125deg,#10251d,#194a33);border-bottom:1px solid rgba(184,233,134,.19)}
.accordion-button:not(.collapsed){color:var(--brand-green-dark,#11663a);background-color:#eaf5ed;box-shadow:none}
.accordion-button:focus{box-shadow:0 0 0 .25rem rgba(22,128,74,.25)}
.category-header{border-left:4px solid var(--brand-green,#16804a);padding-left:.75rem}
.js-reveal .faq-reveal .accordion-item.is-appeared{position:relative;transition:transform .2s ease,box-shadow .2s ease}
.js-reveal .faq-reveal .accordion-item.is-appeared:hover,.js-reveal .faq-reveal .accordion-item.is-appeared:focus-within{z-index:1;transform:translate3d(0,-2px,0);box-shadow:0 7px 16px rgba(18,35,27,.1)}
.faq-reveal .accordion-button{transition:color .2s ease,background-color .2s ease}
.faq-reveal .accordion-item.is-appeared:hover .accordion-button.collapsed,.faq-reveal .accordion-item.is-appeared:focus-within .accordion-button.collapsed{background-color:#f7faf7}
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