<footer class="s-footer">
    <div class="container">
        <div class="s-footer-grid">
            <div>
                <a class="cp-brand d-inline-flex mb-3" href="{{ url('/') }}" aria-label="CivicPatrol home">
                    <span class="cp-brand-mark is-logo"><x-logo-mark /></span>
                    <span class="cp-brand-word">Civic<em>Patrol</em></span>
                </a>
                <p class="mb-0 s-footer-about">Panabo City’s official hazard reporting and repair tracking service. Report a hazard, follow the repair, see the proof.</p>
            </div>

            <nav aria-labelledby="footer-use">
                <h2 id="footer-use">Use CivicPatrol</h2>
                <ul>
                    <li><a href="{{ url('/report') }}">Report a hazard</a></li>
                    <li><a href="{{ route('track.page') }}">Track a report</a></li>
                    <li><a href="{{ url('/map') }}">Hazard &amp; repair map</a></li>
                    <li><a href="{{ route('advisories') }}">Barangay advisories</a></li>
                    <li><a href="{{ url('/faq') }}">FAQs</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
                    {{-- Phones fold the "City staff" column into this list (see "Phone trim" in site.css). --}}
                    <li class="s-footer-staff-link"><a href="{{ url('/portal') }}">Staff portal</a></li>
                    {{-- Desktop home for "Install app" (the navbar keeps it only in the mobile menu).
                         Shown by the navbar's install script when the browser can install. --}}
                    <li class="js-install s-footer-install" hidden>
                        <button type="button" class="js-install-btn" aria-controls="footerInstallHint" aria-expanded="false">
                            <i class="bi bi-phone" aria-hidden="true"></i> Install app
                        </button>
                        <p class="js-install-hint" id="footerInstallHint" role="status" hidden>
                            Tap <i class="bi bi-box-arrow-up" aria-label="Share"></i> Share, then <strong>Add to Home Screen</strong>.
                        </p>
                    </li>
                </ul>
            </nav>

            <div>
                <h2>Emergency and City contacts</h2>
                <ul>
                    <li>CDRRMO hotline: <a class="s-footer-tel" href="tel:+63848221198">(084) 822-1198</a></li>
                    <li>City Engineering Office: <a class="s-footer-tel" href="tel:+63848222234">(084) 822-2234</a></li>
                    <li>City Hall Compound, Panabo City</li>
                </ul>
            </div>

            <nav class="s-footer-staff" aria-labelledby="footer-staff">
                <h2 id="footer-staff">City staff</h2>
                <p class="mb-2">Admins and field crews sign in through the staff portal.</p>
                <ul>
                    <li><a href="{{ url('/portal') }}">Staff portal</a></li>
                </ul>
            </nav>
        </div>

        <div class="s-footer-base">
            <span>&copy; {{ date('Y') }} CivicPatrol · City Government of Panabo</span>
            <span>Panabo City, Davao del Norte</span>
        </div>
    </div>
</footer>
