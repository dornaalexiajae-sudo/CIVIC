<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Civic Patrol - Panabo City</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://jsdelivr.net" rel="stylesheet">



  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="{{ asset('js/map-geocoding.js') }}"></script>
    <x-pwa-head />
</head>

<body>

  <nav class="navbar navbar-expand-sm  navbar-dark justify-content-center fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="img_avatar1.png" alt="Logo" style="width:40px;" class="rounded-pill">
      </a>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" >About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="">Hazard & Repair Map</a>
        </li>
      </ul>
      <form class="d-flex">
        <a href="#" class="btn btn-success ">Report Issue</a>
        <a href="#" class="btn btn-success">Login</a>
      </form>
    </div>
  </nav>


  <section class="hero-section text-white d-flex align-items-center" id="home">
  <div class="container">
    <div class="row align-items-center gy-4">
      
      <!-- LEFT COLUMN: Headline & CTA Buttons -->
      <div class="col-lg-6 text-lg-start text-center">
        <h1 class="display-4 fw-bold mb-2">Report City Hazards.</h1>
        <h1 class="display-4 fw-bold text-primary mb-3">Track Fixes in Real-Time.</h1>
        <h5 class="fw-normal opacity-90 mb-4">Help keep Panabo City safe, well-lit, and fully functional.</h5>
        <div class="d-flex flex-wrap gap-2 justify-content-lg-start justify-content-center">
          <a href="#report" class="btn btn-primary btn-lg">Report an Issue Now</a>
          <a href="#track" class="btn btn-outline-light btn-lg">Track Your Ticket</a>
        </div>
      </div>

      <!-- RIGHT COLUMN: Embedded Ticket Tracker Widget -->
      <div class="col-lg-5 offset-lg-1">
        <div class="card tracker-card p-2 p-md-3 shadow-lg border-0 rounded-3 text-dark">
          <div class="card-body">
            <div class="d-flex align-items-center gap-2 mb-2">
              <i class="bi bi-search text-primary fs-4"></i>
              <h4 class="card-title fw-bold mb-0">Track Issue Status</h4>
            </div>
            <p class="text-muted small mb-4">
              Already reported an issue? Enter Reference Code:
            </p>

            <form onsubmit="event.preventDefault();">
              <div class="mb-3">
                <label for="refCode" class="form-label small fw-semibold text-secondary">Enter Code:</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted border-end-0 fw-semibold">CP-</span>
                  <input type="text" id="refCode" class="form-control border-start-0 shadow-none" placeholder="2026-0892" required>
                </div>
              </div>
              <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Track Ticket</button>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<br>
<br>

<section class="map py-5">
  <div class="container">
    <div class="row g-4 align-items-stretch">

      <!-- LEFT COLUMN: Map Display Card -->
      <div class="col-lg-7">
        <div class="map-card-compact shadow-lg h-100">

          <!-- Header -->
          <div class="map-header d-flex justify-content-between align-items-center px-3 py-2">
            <span class="map-title">HAZARD & REPAIR MAP (PANABO CITY)</span>
            <button class="btn btn-sm btn-outline-light py-0 px-2" style="font-size: 0.75rem;">Open Full Map</button>
          </div>

          <!-- Map Body -->
          <div class="map-body-wrapper position-relative">

            <!-- Filter Pill -->
            <div class="map-filter-bar bg-white rounded-pill px-2 py-1 shadow-sm d-flex align-items-center gap-2">
              <span class="badge bg-danger rounded-pill px-2">✖ All</span>
              <span class="filter-text text-muted">( ) Unrepaired</span>
              <span class="filter-text text-muted">( ) Solved</span>
            </div>

            <!-- Popups / Pins -->
            <div class="map-popup-card popup-amber" style="top: 18%; left: 8%;">
              <div class="popup-title"><span class="dot dot-amber"></span> Amber Pin</div>
              <div class="popup-desc">Clogged Drain - Brgy. San Francisco</div>
              <div class="popup-sub">View resident photo &amp; SLA countdown</div>
            </div>

            <div class="map-popup-card popup-green" style="top: 15%; right: 8%;">
              <div class="popup-title"><span class="dot dot-green"></span> Green Pin</div>
              <div class="popup-desc">Broken Streetlight - Brgy. New Pandan</div>
              <div class="popup-sub">Resolved & Verified by admin</div>
            </div>

            <div class="map-popup-card popup-red" style="bottom: 12%; left: 8%;">
              <div class="popup-title"><span class="dot dot-red"></span> Red Pin</div>
              <div class="popup-desc">Damaged Road - Brgy. Poblacion</div>
              <div class="popup-sub">Urgent / Reported Hazard</div>
            </div>

            <div class="map-popup-card popup-green" style="bottom: 12%; right: 8%;">
              <div class="popup-title"><span class="dot dot-green"></span> Green Pin</div>
              <div class="popup-desc">Clogged Drain - Brgy. New Pandan</div>
              <div class="popup-sub">Before & after proof uploaded</div>
            </div>

          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN: Map Guide & Color Coding Information -->
      <div class="col-lg-5">
        <div class="card map-info-card shadow-lg border-0 h-100">
          <div class="map-header px-3 py-2">
            <span class="map-title"><i class="bi bi-info-circle me-1"></i> MAP GUIDE</span>
          </div>
          
          <div class="card-body p-4 bg-white d-flex flex-column justify-content-between">
            <div>
              <h6 class="fw-bold text-dark mb-2">How the Map Works?</h6>
              <p class="text-muted small mb-4">
                The CivicPatrol Map provides real-time public asset tracking across all barangays in Panabo City. Click on any pin to view reported images, SLA status, or field verification photos.
              </p>

              <h6 class="fw-bold text-dark mb-3">Color Coding </h6>

              <!-- Red Pin -->
              <div class="d-flex align-items-start gap-3 mb-3">
                <span class="dot dot-red p-2 mt-1"></span>
                <div>
                  <div class="fw-bold text-dark small">Red Pins — Reported / Unresolved</div>
                  <div class="text-muted extra-small">New issue submitted by a resident. Awaiting dispatch to local LGU response unit.</div>
                </div>
              </div>

              <!-- Amber Pin -->
              <div class="d-flex align-items-start gap-3 mb-3">
                <span class="dot dot-amber p-2 mt-1"></span>
                <div>
                  <div class="fw-bold text-dark small">Amber Pins — In Progress / Dispatched</div>
                  <div class="text-muted extra-small">LGU technicians assigned and actively working on-site to resolve the issue.</div>
                </div>
              </div>

              <!-- Green Pin -->
              <div class="d-flex align-items-start gap-3">
                <span class="dot dot-green p-2 mt-1"></span>
                <div>
                  <div class="fw-bold text-dark small">Green Pins — Resolved & Verified</div>
                  <div class="text-muted extra-small">Repair completed with mandatory photo-proof uploaded and audited by system admin.</div>
                </div>
              </div>
            </div>

            <div class="mt-4 pt-3 border-top">
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted extra-small">City Data Updated: Real-time</span>
                <a href="#report" class="btn btn-sm btn-primary">Report Issue</a>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="reports-section text-center p-5">
  <h1>What Can You Report?</h1>

  <div class="row row-cols-1 row-cols-md-5 g-4 p-5">
  <div class="col">
    <div class="card h-100 custom-zoom-card">
      <img src="/images/streetlight.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Broken Streetlights</h5>
        <p class="card-text">Pole ID & Wiring</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/cloggeddrainage.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Clogged/Broken Drainage</h5>
        <p class="card-text">Clogged Drainage</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/road.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Uneven/Damage Land roads</h5>
        <p class="card-text">Potholes & Cracks</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/trees.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Uprooted Trees</h5>
        <p class="card-text">Storm Hazards</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/debris.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Man made Damages</h5>
        <p class="card-text">Fire Debris</p>
      </div>
    </div>
  </div>
</div>

<div class="row row-cols-1 row-cols-md-5 g-4 p-5">
  <div class="col">
    <div class="card h-100 custom-zoom-card">
      <img src="/images/streetlight.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Broken Streetlights</h5>
        <p class="card-text">Pole ID & Wiring</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/cloggeddrainage.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Clogged/Broken Drainage</h5>
        <p class="card-text">Clogged Drainage</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/road.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Uneven/Damage Land roads</h5>
        <p class="card-text">Potholes & Cracks</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/trees.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Uprooted Trees</h5>
        <p class="card-text">Storm Hazards</p>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card custom-zoom-card">
      <img src="/images/debris.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Natural Calamity Damage</h5>
        <p class="card-text">Landslide Debris</p>
      </div>
    </div>
  </div>
</div>



</section>

  
  <section class="statistics">
    <h1 class="text-center p-5">City Action Statistics</h1>
    <div class="card-row-container">


      <!-- Card 1 -->
      <div class="info-card">
        <h3 class="card-title">Total Reports:</h3>
        <div class="card-divider"></div>
        <ul class="info-list">
          <li class="info-item">
            <span class="info-value">120</span>
          </li>
        </ul>
      </div>

      <!-- Card 2 -->
      <div class="info-card">
        <h3 class="card-title">Active Issues:</h3>
        <div class="card-divider"></div>
        <ul class="info-list">
          <li class="info-item">
            <span class="info-value">15</span>
          </li>
        </ul>
      </div>

      <!-- Card 3 -->
      <div class="info-card">
        <h3 class="card-title">Fixed Today:</h3>
        <div class="card-divider"></div>
        <ul class="info-list">
          <li class="info-item">
            <span class="info-value">8</span>
          </li>
        </ul>
      </div>

    </div>


  </section>

  <!-- FOOTER -->
<footer class="footer-section bg-dark text-light py-4 border-top border-secondary">
  <div class="container">
    <div class="row align-items-center gy-3">
      
      <!-- LEFT COLUMN: Brand & Purpose -->
      <div class="col-md-5 text-center text-md-start">
        <span class="fw-bold fs-5 text-white">CivicPatrol</span>
        <span class="text-muted d-block small">Panabo City Public Asset Protection</span>
      </div>

      <!-- CENTER COLUMN: Quick Links -->
      <div class="col-md-7 text-center text-md-end">
        <ul class="list-inline mb-0 footer-links">
          <li class="list-inline-item me-3 me-md-4">
            <a href="#emergency" class="text-light-emphasis text-decoration-none small">
              <i class="bi bi-telephone-fill me-1 text-danger"></i>Emergency Contacts
            </a>
          </li>
          <li class="list-inline-item me-3 me-md-4">
            <a href="#terms" class="text-light-emphasis text-decoration-none small">
              <i class="bi bi-file-earmark-text me-1 text-primary"></i>Terms of Use
            </a>
          </li>
          <li class="list-inline-item">
            <a href="#lgu-public-works" class="text-light-emphasis text-decoration-none small">
              <i class="bi bi-building me-1 text-info"></i>LGU Public Works Department
            </a>
          </li>
        </ul>
      </div>

    </div>

    <hr class="my-3 border-secondary opacity-25">

    <!-- SUB-FOOTER COPYRIGHT -->
    <div class="row">
      <div class="col text-center">
        <p class="text-muted extra-small mb-0" style="font-size: 0.75rem;">
          &copy; 2026 City Government of Panabo. All rights reserved. Centralized Public Infrastructure Management.
        </p>
      </div>
    </div>
  </div>
</footer>


</body>

</html>