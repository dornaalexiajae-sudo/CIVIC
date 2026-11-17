<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff portal — CivicPatrol Panabo</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- App CSS (Vite) -->
    @vite(['resources/css/app.css'])

    <style>
/* ============================================================
   CivicPatrol shared polish layer
   ============================================================ */
:root{
  --ease-out:cubic-bezier(.2,.7,.25,1);
  --ease-spring:cubic-bezier(.16,1,.3,1);
  --rv-dur:.68s;
  --rv-item-dur:.52s;
}
html{scrollbar-gutter:stable}
::-webkit-scrollbar{width:10px}
::-webkit-scrollbar-track{background:#111412}
::-webkit-scrollbar-thumb{background:#111412;border-radius:5px}
::-webkit-scrollbar-thumb:hover{background:#111412}
*{scrollbar-width:thin;scrollbar-color:#111412 #111412}
a,button,[role="button"]{-webkit-tap-highlight-color:transparent}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,[tabindex]:focus-visible{
  outline:3px solid rgba(17, 20, 18,.42);outline-offset:2px;
}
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
body>footer,body>.site-footer,body>.footer{
  flex-shrink:0;width:100%;
  background:#111412!important;background-image:none!important;
  color:rgba(255,255,255,.68);
}
body>footer .footer-link,body>.site-footer .footer-link{
  color:rgba(255,255,255,.64);text-decoration:none;
  transition:color .2s ease;
}
body>footer .footer-link:hover{color:#ffc414}
body>footer .col-lg-2 .footer-link{text-decoration:none!important}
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
@media (max-width:767.98px){body{padding-top:var(--nav-h-mobile,66px)}}

/* ---------- page-specific ---------- */
body.portal-page{padding-top:62px;color:#111412;background:#f5f6f4!important;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
header.bg-dark{position:relative;overflow:hidden;padding:clamp(2.7rem,6vw,4.25rem) 0!important;color:#fff;background:radial-gradient(ellipse at 85% 0%,rgba(255, 196, 20,.16),transparent 32%),linear-gradient(125deg,#111412,#111412)!important;border-bottom:1px solid rgba(255, 196, 20,.19)}
header.bg-dark .container{position:relative;z-index:1}
header.bg-dark h1{font-size:clamp(1.8rem,4vw,2.55rem);letter-spacing:-.04em}
header.bg-dark p{max-width:620px;margin-right:auto;margin-left:auto;color:rgba(255,255,255,.73)!important;font-size:.95rem}
main.container{max-width:1120px;padding-top:1.1rem}
.alert-success .btn-success{border-radius:9px;font-size:.86rem}
main>section.card{padding:clamp(1.25rem,3vw,2rem)!important;border:1px solid #e7e8e6!important;border-radius:18px;box-shadow:0 18px 48px rgba(17, 20, 18,.075)!important}
main>section.card>.text-center h2{letter-spacing:-.035em}
main>section.card>.text-center p{color:#758279!important}
.portal-card{position:relative;overflow:hidden;padding:1.1rem!important;background:#fff!important;border:1px solid #e5e7e3!important;border-radius:15px;box-shadow:0 8px 24px rgba(17, 20, 18,.055)!important;transition:transform .25s var(--ease-out),box-shadow .25s ease,border-color .25s ease}
.portal-card::before{position:absolute;top:0;left:0;width:100%;height:4px;content:"";background:#111412;opacity:.72}
.portal-card:hover{transform:translateY(-5px);box-shadow:0 18px 35px rgba(17, 20, 18,.12)!important;border-color:#111412!important}
.portal-card .card-body{padding:1rem}
.portal-card h3{font-size:1rem;letter-spacing:-.015em}
.portal-card .icon-box{flex:0 0 58px;width:58px;height:58px;color:#111412!important;background:#eff0ef!important;border-radius:16px;display:flex;align-items:center;justify-content:center}
.portal-card .badge{padding:.42rem .62rem;font-size:.68rem;font-weight:700;letter-spacing:.025em}
.portal-card p{min-height:3em;line-height:1.55}
.portal-card ul{padding-top:.25rem}
.portal-card li{color:#5f665b!important;line-height:1.45}
.portal-card li i{color:#111412!important}
.portal-card .btn{min-height:46px;border-radius:9px;letter-spacing:.035em;white-space:normal}
.portal-card .btn-success{background:#16804a;border-color:#16804a}
.portal-card .btn-success:hover{background:#11663a;border-color:#11663a}
main>section.card hr{opacity:.6}
main>section.card>.text-center.text-muted,
main>section.card .help-note{color:#758279!important;line-height:1.8}
main>section.card .help-note .bi-headset{color:#111412}
main>section.card .help-note a{color:#111412;font-weight:650}

/* ---------- responsive: hamburger menu panel (navbar collapses below 992px) ---------- */
@media (max-width:991.98px){
 .topbar .navbar-collapse{
   margin-top:.6rem;padding:.5rem 0 1rem;
   background:#111412;border-top:1px solid rgba(255,255,255,.1);
   max-height:calc(100vh - 72px);overflow-y:auto;
 }
 .topbar .navbar-nav{align-items:flex-start;width:100%}
 .topbar .navbar-nav .nav-link{padding:.65rem .25rem}
 .topbar .topbar-actions{flex-direction:column;align-items:stretch!important;width:100%}
 .topbar .topbar-actions .btn-brand,
 .topbar .topbar-actions .nav-portal-btn{width:100%;justify-content:center}
 .topbar .topbar-actions .dropdown{margin-left:0!important}
 .topbar .topbar-actions .dropdown-menu{position:static!important;transform:none!important;width:100%;margin-top:.5rem!important}
}

/* ---------- responsive: page content ---------- */
@media (max-width:767.98px){
 body.portal-page{padding-top:56px}
 main.container{padding-top:.7rem}
 .alert-success{align-items:stretch!important;text-align:left}
 .alert-success>.d-flex{align-items:flex-start!important}
 .alert-success>.btn{width:100%;white-space:normal!important}
 .portal-card p{min-height:0}
}
@media (max-width:575.98px){
 header.bg-dark{padding:2.3rem 0!important}
 header.bg-dark h1{font-size:1.5rem}
 main>section.card{border-radius:15px;padding:1rem!important}
 .portal-card{padding:.65rem!important}
 .portal-card:hover{transform:none}
 .portal-card .card-body{padding:.85rem}
 .portal-card .d-flex.align-items-center.gap-3{gap:.75rem!important}
 .portal-card .icon-box{flex-basis:50px;width:50px;height:50px;border-radius:14px}
 .portal-card h3{font-size:.93rem;word-break:break-word}
 .portal-card .btn{font-size:.85rem}
 .help-note{font-size:.8rem}
}
</style>
</head>

<body class="portal-page bg-light d-flex flex-column min-vh-100">
    <!-- NAVBAR -->
    <x-navbar />

    <section class="s-page-head" data-enter>
        <div class="container">
            <div>
                <nav class="s-crumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Staff portal</span></nav>
                <h1 class="s-h1">Staff and field crew sign-in</h1>
                <p class="s-lead">Choose your portal to sign in. Residents do not need an account to report or track a hazard.</p>
            </div>
        </div>
    </section>

    <main class="container my-5">

        <div class="s-portal-note mb-4">
            <div>
                <strong class="d-block">Reporting a hazard as a resident?</strong>
                <span class="s-muted">You don’t need an account to report or track a hazard.</span>
            </div>
            <a href="{{ url('/report') }}" class="s-btn s-btn-primary">
                <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>Report a hazard
            </a>
        </div>

        <section aria-labelledby="portal-choose">
            <h2 id="portal-choose" class="s-h2 mb-1">Choose your portal</h2>
            <p class="s-body mb-4">For CivicPatrol administrators and field technicians only.</p>

            <div class="s-portals">
                <article class="s-portal">
                    <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-building"></i></span>
                    <h3 class="s-h3">City administrators</h3>
                    <p class="s-muted">For dispatch officers and department staff at City Hall.</p>
                    <ul>
                        <li>Review and verify residents’ reports</li>
                        <li>Dispatch the right repair crew</li>
                        <li>Check proof photos and close fixed reports</li>
                        <li>See performance and barangay trends</li>
                    </ul>
                    <a href="{{ url('/adminlogin') }}" class="s-btn s-btn-primary w-100">
                        Sign in as admin <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>

                <article class="s-portal">
                    <span class="s-promise-icon" aria-hidden="true"><i class="bi bi-tools"></i></span>
                    <h3 class="s-h3">Field technicians</h3>
                    <p class="s-muted">For repair crews working on site.</p>
                    <ul>
                        <li>See the jobs assigned to your crew</li>
                        <li>Get directions with Google Maps or Waze</li>
                        <li>Report a blocker when a job can’t be finished</li>
                        <li>Upload the after-repair photo from the site</li>
                    </ul>
                    <a href="{{ url('/techlogin') }}" class="s-btn s-btn-primary w-100">
                        Sign in as technician <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </article>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap JS: required for the navbar hamburger (collapse) and the Login dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>