 <footer class="text-white pt-5 pb-4 mt-auto border-top border-success border-opacity-25" style="background-color: #10231a !important; background-image: none !important;">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4 col-md-6">
                    <a class="cp-brand d-inline-flex mb-3" href="{{ url('/') }}" aria-label="CivicPatrol home">
                        <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
                        <span class="cp-brand-word">CIVIC<em>PATROL</em></span>
                    </a>
                    <p class="text-white-50 small pe-lg-3">
                        Panabo City’s official civic engagement and public asset maintenance system. Empowering citizens to report infrastructure hazards and track repairs with real-time verification.
                    </p>
                    <div class="d-flex gap-3 fs-5 text-success">
                        {{-- TODO: replace # with real social/page URLs --}}
                        <a href="#" class="text-success hover-green" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-success hover-green" aria-label="X (Twitter)"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-success hover-green" aria-label="Email"><i class="bi bi-envelope-fill"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Quick Links</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="{{ url('/home') }}" class="footer-link">Home</a></li>
                        <li><a href="{{ url('/about') }}" class="footer-link">About Us</a></li>
                        <li><a href="{{ url('/map') }}" class="footer-link">Hazard Map</a></li>
                        <li><a href="{{ url('/report') }}" class="footer-link">File a Report</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Emergency & LGU Contacts</h6>
                    <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2 mb-0">
                        <li><i class="bi bi-telephone-fill text-success me-2"></i>CDRRMO Hotline: (084) 628-1234</li>
                        <li><i class="bi bi-building text-success me-2"></i>City Engineering Office</li>
                        <li><i class="bi bi-geo-alt-fill text-success me-2"></i>City Hall Compound, Panabo City</li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Public Transparency</h6>
                    <p class="text-white-50 small mb-2">Monitor government SLA response times and completed municipal work orders directly from the public dashboard.</p>
                    <a href="{{ url('/portal') }}" class="btn btn-outline-success btn-sm fw-semibold">Staff Portal Access</a>
                </div>
            </div>

            <hr class="border-secondary opacity-25">

            <div class="row align-items-center small text-white-50">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    &copy; {{ date('Y') }} CivicPatrol • City Government of Panabo. All rights reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    {{-- TODO: point these to real pages --}}
                    <a href="#" class="footer-link me-3">Privacy Policy</a>
                    <a href="#" class="footer-link me-3">Terms of Service</a>
                    <a href="#" class="footer-link">LGU Governance</a>
                </div>
            </div>
        </div>
    </footer>