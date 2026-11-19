{{-- PARKED 2026-11-13: these quotes are sample text, not real residents, so they are not shown.
     Only include <x-resident-reviews /> again with real, consented quotes (names and wording). --}}
        <!-- 4. RESIDENT REVIEWS -->
        <section class="section-dark">
            <div class="container reveal">
                <h4 class="fw-bold mb-4 text-white text-center">What Residents Say</h4>
                <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @php
                            $reviews = [
                                [
                                    'quote' =>
                                        'Reported a broken street lamp outside our neighborhood in Brgy. Gredu. The crew arrived and replaced the fixture in less than 48 hours!',
                                    'name' => 'John Mark Genite',
                                    'role' => 'Panabo City Resident',
                                ],
                                [
                                    'quote' =>
                                        'Tracking the status with my reference code gave me complete peace of mind. You can actually see photo evidence after the fix is completed.',
                                    'name' => 'Alexia Jae S. Dorna',
                                    'role' => 'Local Business Owner',
                                ],
                                [
                                    'quote' =>
                                        'The clogged canal near our market flooded every rainy season. After reporting it here, the LGU cleared it and the water finally flows properly.',
                                    'name' => 'Jesryl Comeling',
                                    'role' => 'Brgy. Sto. Niño Resident',
                                ],
                                [
                                    'quote' =>
                                        'As a barangay official, this system cut our complaint log processing time in half. Everything is documented and transparent from day one.',
                                    'name' => 'John Stuart',
                                    'role' => 'Barangay Kagawad',
                                ],
                            ];
                        @endphp
                        @foreach ($reviews as $index => $review)
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card text-white border-secondary p-4 text-center hover-glow">
                                            <div class="mb-3 text-warning">
                                                <i class="bi bi-star-fill fs-5"></i>
                                                <i class="bi bi-star-fill fs-5"></i>
                                                <i class="bi bi-star-fill fs-5"></i>
                                                <i class="bi bi-star-fill fs-5"></i>
                                                <i class="bi bi-star-fill fs-5"></i>
                                            </div>
                                            <p class="fst-italic text-light fs-6">"{{ $review['quote'] }}"</p>
                                            <h6 class="fw-bold text-success mb-0">— {{ $review['name'] }}</h6>
                                            <small class="text-muted">{{ $review['role'] }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-success rounded-circle p-3"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-success rounded-circle p-3"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>
