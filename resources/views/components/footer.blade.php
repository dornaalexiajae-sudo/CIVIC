<footer class="s-footer">
    <div class="container">
        <div class="s-footer-grid">
            <div>
                <a class="cp-brand d-inline-flex mb-3" href="{{ url('/') }}" aria-label="CivicPatrol home">
                    <span class="cp-brand-mark"><i class="bi bi-shield-check"></i></span>
                    <span class="cp-brand-word">Civic<em>Patrol</em></span>
                </a>
                <p class="mb-0">Panabo City’s official hazard reporting and repair tracking service. Report a hazard, follow the repair, see the proof.</p>
            </div>

            <nav aria-labelledby="footer-use">
                <h2 id="footer-use">Use CivicPatrol</h2>
                <ul>
                    <li><a href="{{ url('/report') }}">Report a hazard</a></li>
                    <li><a href="{{ route('track.page') }}">Track a report</a></li>
                    <li><a href="{{ url('/map') }}">Hazard &amp; repair map</a></li>
                    <li><a href="{{ url('/faq') }}">FAQs</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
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

            <nav aria-labelledby="footer-staff">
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
