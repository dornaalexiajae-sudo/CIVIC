<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PORTAL | CivicPatrol Panabo City Hazard & Repair Tracker </title>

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
::-webkit-scrollbar-track{background:#12231b}
::-webkit-scrollbar-thumb{background:#16804a;border-radius:5px}
::-webkit-scrollbar-thumb:hover{background:#11663a}
*{scrollbar-width:thin;scrollbar-color:#16804a #12231b}
a,button,[role="button"]{-webkit-tap-highlight-color:transparent}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,[tabindex]:focus-visible{
  outline:3px solid rgba(22,128,74,.42);outline-offset:2px;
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
  background:#10231a!important;background-image:none!important;
  color:rgba(255,255,255,.68);
}
body>footer .footer-link,body>.site-footer .footer-link{
  color:rgba(255,255,255,.64);text-decoration:none;
  transition:color .2s ease;
}
body>footer .footer-link:hover{color:#b8e986}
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
body.portal-page{padding-top:62px;color:#1b2a21;background:#f3f7f3!important;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
header.bg-dark{position:relative;overflow:hidden;padding:clamp(2.7rem,6vw,4.25rem) 0!important;color:#fff;background:radial-gradient(ellipse at 85% 0%,rgba(184,233,134,.16),transparent 32%),linear-gradient(125deg,#10251d,#194a33)!important;border-bottom:1px solid rgba(184,233,134,.19)}
header.bg-dark .container{position:relative;z-index:1}
header.bg-dark h1{font-size:clamp(1.8rem,4vw,2.55rem);letter-spacing:-.04em}
header.bg-dark p{max-width:620px;margin-right:auto;margin-left:auto;color:rgba(255,255,255,.73)!important;font-size:.95rem}
main.container{max-width:1120px;padding-top:1.1rem}
.alert-success{gap:1.25rem;color:#24402d;background:#edf7ee;border:1px solid #d1e8d4!important;border-left:4px solid #16804a!important;border-radius:13px;box-shadow:0 8px 24px rgba(25,70,36,.055)!important}
.alert-success .bi-megaphone-fill{display:grid;flex:0 0 42px;width:42px;height:42px;place-items:center;color:#16804a!important;background:#dff0e2;border-radius:12px}
.alert-success .text-muted{color:#647368!important}
.alert-success .btn-success{border-radius:9px;font-size:.86rem}
main>section.card{padding:clamp(1.25rem,3vw,2rem)!important;border:1px solid #e3ebe3!important;border-radius:18px;box-shadow:0 18px 48px rgba(21,51,34,.075)!important}
main>section.card>.text-center h2{letter-spacing:-.035em}
main>section.card>.text-center p{color:#758279!important}
.portal-card{position:relative;overflow:hidden;padding:1.1rem!important;background:#fff!important;border:1px solid #e1e9e1!important;border-radius:15px;box-shadow:0 8px 24px rgba(20,50,31,.055)!important;transition:transform .25s var(--ease-out),box-shadow .25s ease,border-color .25s ease}
.portal-card::before{position:absolute;top:0;left:0;width:100%;height:4px;content:"";background:#16804a;opacity:.72}
.portal-card:hover{transform:translateY(-5px);box-shadow:0 18px 35px rgba(20,50,31,.12)!important;border-color:#16804a!important}
.portal-card .card-body{padding:1rem}
.portal-card h3{font-size:1rem;letter-spacing:-.015em}
.portal-card .icon-box{flex:0 0 58px;width:58px;height:58px;color:#16804a!important;background:#eaf5ed!important;border-radius:16px;display:flex;align-items:center;justify-content:center}
.portal-card .badge{padding:.42rem .62rem;font-size:.68rem;font-weight:700;letter-spacing:.025em}
.portal-card p{min-height:3em;line-height:1.55}
.portal-card ul{padding-top:.25rem}
.portal-card li{color:#59685e!important;line-height:1.45}
.portal-card li i{color:#16804a!important}
.portal-card .btn{min-height:46px;border-radius:9px;letter-spacing:.035em;white-space:normal}
.portal-card .btn-success{background:#16804a;border-color:#16804a}
.portal-card .btn-success:hover{background:#11663a;border-color:#11663a}
main>section.card hr{opacity:.6}
main>section.card>.text-center.text-muted,
main>section.card .help-note{color:#758279!important;line-height:1.8}
main>section.card .help-note .bi-headset{color:#16804a}
main>section.card .help-note a{color:#16804a;font-weight:650}

/* ---------- responsive: hamburger menu panel (navbar collapses below 992px) ---------- */
@media (max-width:991.98px){
 .topbar .navbar-collapse{
   margin-top:.6rem;padding:.5rem 0 1rem;
   background:#10231a;border-top:1px solid rgba(255,255,255,.1);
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

    <!-- PAGE HEADER -->
    <header class="bg-dark text-white py-4 mb-4">
        <div class="container text-center">
            <h1 class="h3 fw-bold mb-1">CivicPatrol Staff & Field Access</h1>
            <p class="text-white-50 small mb-0">Select your portal to log in and manage Panabo City public infrastructure.</p>
        </div>
    </header>

    <main class="container mb-5">

        <!-- PUBLIC NOTICE / RESIDENT SAFETY NET -->
        <div class="alert alert-success border-success d-flex flex-column flex-md-row align-items-center justify-content-between p-3 mb-4 shadow-sm" role="alert">
            <div class="d-flex align-items-center mb-2 mb-md-0">
                <i class="bi bi-megaphone-fill fs-4 me-3 text-success"></i>
                <div>
                    <strong class="d-block text-dark">Are you a resident reporting a hazard?</strong>
                    <span class="small text-muted">No login required to file public reports or track repairs!</span>
                </div>
            </div>
            <a href="{{ url('/report') }}" class="btn btn-success fw-semibold">
                <i class="bi bi-plus-circle me-1"></i>Click Here to File a Hazard Report
            </a>
        </div>

        <!-- PORTAL SELECTION CONTAINER -->
        <section class="card shadow-sm border-0 p-4 bg-white mb-4">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold text-dark mb-1">CHOOSE YOUR ACCESS PORTAL</h2>
                <p class="text-muted small mb-3">Select your designated role to proceed to the secure authentication gate.</p>

                {{-- Notice for residents placed here --}}
                <div class="alert alert-secondary text-center small mx-auto" style="max-width: 600px;" role="alert">
                    <i class="bi bi-info-circle me-1"></i>
                    This portal is restricted to <strong>CivicPatrol Administrators and Technicians only</strong>.
                </div>
            </div>

            <div class="row g-4 justify-content-center">

                <!-- ADMINISTRATIVE DISPATCH PORTAL -->
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="card h-100 shadow-sm portal-card portal-card-admin bg-light p-3">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="icon-box bg-success-subtle text-success">
                                    <i class="bi bi-building fs-2"></i>
                                </div>
                                <div>
                                    <h3 class="h5 fw-bold mb-0 text-dark">ADMINISTRATIVE DISPATCH</h3>
                                    <span class="badge bg-success text-white">Management</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-3">
                                Designated for Municipal Managers, Department Heads, and LGU Dispatch Officers.
                            </p>

                            <ul class="list-unstyled small text-secondary mb-4 flex-grow-1">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Review & Assign Public Tickets</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>SLA Performance Analytics</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Resource & Crew Allocation</li>
                            </ul>

                            <a href="{{ url('/adminlogin') }}" class="btn btn-success w-100 fw-bold py-2">
                                LOG IN AS ADMIN <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- FIELD TECHNICIAN PORTAL -->
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="card h-100 shadow-sm portal-card portal-card-tech bg-light p-3">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="icon-box bg-success-subtle text-success">
                                    <i class="bi bi-tools fs-2"></i>
                                </div>
                                <div>
                                    <h3 class="h5 fw-bold mb-0 text-dark">FIELD TECHNICIAN PORTAL</h3>
                                    <span class="badge bg-success text-white">Field Operations</span>
                                </div>
                            </div>

                            <p class="text-muted small mb-3">
                                Designated for Field Crews, On-Site Repair Teams, and Inspection Officers.
                            </p>

                            <ul class="list-unstyled small text-secondary mb-4 flex-grow-1">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>View Assigned Work Orders</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Update Repair Status & Proof Photos</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Quick PIN & Mobile Access</li>
                            </ul>

                            <a href="{{ url('/techlogin') }}" class="btn btn-success w-100 fw-bold py-2">
                                LOG IN AS TECHNICIAN <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div> {{-- /.row (this closing tag was missing in the original) --}}

            <hr class="my-4 text-secondary opacity-25">

            <div class="text-center text-muted small help-note">
                <i class="bi bi-headset me-1"></i>Need assistance? Contact LGU IT Helpdesk: <strong>(084) XXX-XXXX</strong> | <a href="mailto:support@panabocity.gov.ph" class="text-decoration-none">support@panabocity.gov.ph</a>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <x-footer />

    <!-- Bootstrap JS: required for the navbar hamburger (collapse) and the Login dropdown -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>