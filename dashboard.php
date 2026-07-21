<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xpedia - Book Flights Across Africa</title>
    <?php require_once("headers.html"); ?>
    <style>
        body { background: #f8fafc; }
    </style>
</head>
<body>
    <?php require_once("navigation.html"); ?>

    <!-- ========== HERO SECTION ========== -->
    <section class="hero-section d-flex align-items-center">
        <i class="fas fa-paper-plane hero-planes"></i>
        <i class="fas fa-plane hero-planes"></i>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="hero-title">Your Adventure<br>Starts Here</h1>
                    <p class="hero-subtitle">Discover Africa's most amazing destinations with the best flight deals. Book your next journey with Xpedia.</p>
                </div>
                <div class="col-lg-5">
                    <div class="hero-search-box">
                        <h6 class="text-white mb-3"><i class="fas fa-search"></i> Quick Flight Search</h6>
                        <form action="booking.html" method="get">
                            <div class="row g-2">
                                <div class="col-12 mb-2">
                                    <select class="form-control" name="origin" required>
                                        <option value="">From (City/Airport)</option>
                                        <option value="1">Nairobi (NBO)</option>
                                        <option value="3">Mombasa (MBA)</option>
                                        <option value="4">Kisumu (KIS)</option>
                                        <option value="5">Eldoret (EDL)</option>
                                        <option value="8">Entebbe (EBB)</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-2">
                                    <select class="form-control" name="destination" required>
                                        <option value="">To (City/Airport)</option>
                                        <option value="1">Nairobi (NBO)</option>
                                        <option value="3">Mombasa (MBA)</option>
                                        <option value="4">Kisumu (KIS)</option>
                                        <option value="5">Eldoret (EDL)</option>
                                        <option value="8">Entebbe (EBB)</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-2">
                                    <input type="date" class="form-control" name="date" required>
                                </div>
                                <div class="col-6 mb-2">
                                    <select class="form-control" name="passengers">
                                        <option value="1">1 Passenger</option>
                                        <option value="2">2 Passengers</option>
                                        <option value="3">3 Passengers</option>
                                        <option value="4">4 Passengers</option>
                                        <option value="5">5 Passengers</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn btn-warning btn-block text-dark fw-bold">
                                        <i class="fas fa-plane-departure"></i> Search Flights
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== STATS SECTION ========== -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="fas fa-plane"></i></div>
                        <div class="stat-number" data-target="150">150+</div>
                        <div class="stat-label">Daily Flights</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="stat-number" data-target="25">25+</div>
                        <div class="stat-label">Destinations</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon orange"><i class="fas fa-smile"></i></div>
                        <div class="stat-number" data-target="50000">50K+</div>
                        <div class="stat-label">Happy Customers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon teal"><i class="fas fa-trophy"></i></div>
                        <div class="stat-number" data-target="12">12+</div>
                        <div class="stat-label">Awards Won</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== POPULAR DESTINATIONS ========== -->
    <section class="py-5">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Popular Destinations</h2>
                <p class="section-subtitle">Explore Africa's most sought-after travel destinations</p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="card destination-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1506973035872-a4ec16b8e8d9?w=600&q=80" class="card-img-top" alt="Nairobi">
                            <span class="destination-badge">Popular</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Nairobi</h5>
                            <p class="card-text"><i class="fas fa-map-pin"></i> Kenya's Capital City</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price">From KES 5,500</span>
                                <div class="destination-amenities">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card destination-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=600&q=80" class="card-img-top" alt="Mombasa">
                            <span class="destination-badge">Beach</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Mombasa</h5>
                            <p class="card-text"><i class="fas fa-umbrella-beach"></i> Coastal Paradise</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price">From KES 3,500</span>
                                <div class="destination-amenities">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card destination-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1569172122301-bc5008bc09c5?w=600&q=80" class="card-img-top" alt="Kisumu">
                            <span class="destination-badge">Lake View</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Kisumu</h5>
                            <p class="card-text"><i class="fas fa-water"></i> Lakeside City</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price">From KES 4,500</span>
                                <div class="destination-amenities">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card destination-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1539635278303-d4002c07eae3?w=600&q=80" class="card-img-top" alt="Eldoret">
                            <span class="destination-badge">Highlands</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Eldoret</h5>
                            <p class="card-text"><i class="fas fa-mountain"></i> The City of Champions</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price">From KES 3,000</span>
                                <div class="destination-amenities">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card destination-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1559141106-8f1a6a89c94b?w=600&q=80" class="card-img-top" alt="Entebbe">
                            <span class="destination-badge">International</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Entebbe</h5>
                            <p class="card-text"><i class="fas fa-globe-africa"></i> Gateway to Uganda</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price">From KES 8,500</span>
                                <div class="destination-amenities">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="card destination-card">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=600&q=80" class="card-img-top" alt="Dar es Salaam">
                            <span class="destination-badge">Coming Soon</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Dar es Salaam</h5>
                            <p class="card-text"><i class="fas fa-ship"></i> Tanzania's Business Hub</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price">Coming Soon</span>
                                <div class="destination-amenities">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <a href="booking.html" class="btn btn-success btn-lg px-5">
                    <i class="fas fa-search"></i> View All Flights
                </a>
            </div>
        </div>
    </section>

    <!-- ========== HOW IT WORKS ========== -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">How It Works</h2>
                <p class="section-subtitle">Book your flight in three simple steps</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="how-card">
                        <div class="how-step step-1">1</div>
                        <h6><i class="fas fa-search text-success"></i> Search Flights</h6>
                        <p>Enter your origin, destination, and travel dates to find the best available flights.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-card">
                        <div class="how-step step-2">2</div>
                        <i class="fas fa-chevron-right how-connector"></i>
                        <h6><i class="fas fa-chair text-primary"></i> Select & Customize</h6>
                        <p>Choose your preferred flight, pick your seats, add luggage, and enter passenger details.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-card">
                        <div class="how-step step-3">3</div>
                        <h6><i class="fas fa-credit-card text-warning"></i> Pay & Fly</h6>
                        <p>Complete your booking with M-Pesa or card payment and receive your e-ticket instantly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== WHY CHOOSE US ========== -->
    <section class="py-5">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Why Choose Xpedia</h2>
                <p class="section-subtitle">We make your travel experience seamless and enjoyable</p>
            </div>
            <div class="row">
                <div class="col-md-3 col-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon green-bg"><i class="fas fa-tag"></i></div>
                        <h6>Best Prices</h6>
                        <p>Competitive fares with price match guarantee on all domestic routes.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon blue-bg"><i class="fas fa-headset"></i></div>
                        <h6>24/7 Support</h6>
                        <p>Our dedicated support team is available around the clock to assist you.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon orange-bg"><i class="fas fa-shield-alt"></i></div>
                        <h6>Secure Payment</h6>
                        <p>Pay safely with M-Pesa, Visa, or Mastercard with encrypted transactions.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon purple-bg"><i class="fas fa-bolt"></i></div>
                        <h6>Easy Booking</h6>
                        <p>Simple 3-step booking process with instant confirmation and e-tickets.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SPECIAL OFFER ========== -->
    <section class="py-4">
        <div class="container">
            <div class="offer-banner">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3><i class="fas fa-gem"></i> Weekend Special Offer</h3>
                        <p>Book your weekend getaway and enjoy exclusive discounts on select routes. Limited time offer!</p>
                        <span class="offer-price">50% OFF <small>on return flights</small></span>
                    </div>
                    <div class="col-lg-4 text-lg-right mt-4 mt-lg-0">
                        <a href="booking.html" class="btn btn-warning text-dark">
                            <i class="fas fa-plane-departure"></i> Book Now
                        </a>
                        <p class="mt-2 mb-0"><small class="text-white-50">Terms & conditions apply</small></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== TESTIMONIALS ========== -->
    <section class="py-5">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">What Our Customers Say</h2>
                <p class="section-subtitle">Real reviews from happy travelers</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"Amazing service! Booked my flight from Nairobi to Mombasa in under 2 minutes. The seat selection feature is fantastic!"</p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1580618672591-eb180b1a973f?w=150&q=80" alt="Sarah" class="testimonial-avatar">
                            <div>
                                <div class="testimonial-name">Sarah Wanjiku</div>
                                <div class="testimonial-role">Frequent Traveler</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"The M-Pesa payment option made it so convenient. No need for credit cards. Got my e-ticket instantly. Highly recommended!"</p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=150&q=80" alt="James" class="testimonial-avatar">
                            <div>
                                <div class="testimonial-name">James Ochieng</div>
                                <div class="testimonial-role">Business Traveler</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="testimonial-text">"Travelled with my family to Kisumu. The booking process was smooth and the customer support team was very helpful."</p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1596815064285-7ed0bc8eec6e?w=150&q=80" alt="Grace" class="testimonial-avatar">
                            <div>
                                <div class="testimonial-name">Grace Muthoni</div>
                                <div class="testimonial-role">Family Traveler</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== NEWSLETTER ========== -->
    <section class="py-4">
        <div class="container">
            <div class="newsletter-section">
                <h3><i class="fas fa-envelope-open-text"></i> Stay Updated</h3>
                <p>Subscribe to our newsletter for exclusive deals, new routes, and travel tips.</p>
                <div class="newsletter-input">
                    <form class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email address" required>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="site-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand"><i class="fas fa-plane-departure"></i> XPEDIA</div>
                    <p style="color: rgba(255,255,255,0.5); font-size: 0.9rem;">Xpedia is your trusted flight booking platform. We connect you to Africa's most exciting destinations with the best prices and seamless booking experience.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="dashboard.php"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Home</a></li>
                        <li><a href="booking.html"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Book Flight</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> My Bookings</a></li>
                        <li><a href="settings.php"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Settings</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <h6>Top Destinations</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="booking.html"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Nairobi to Mombasa</a></li>
                        <li><a href="booking.html"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Nairobi to Kisumu</a></li>
                        <li><a href="booking.html"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Nairobi to Eldoret</a></li>
                        <li><a href="booking.html"><i class="fas fa-chevron-right mr-1" style="font-size: 0.6rem;"></i> Nairobi to Entebbe</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 mb-4">
                    <h6>Contact Us</h6>
                    <ul class="list-unstyled footer-links">
                        <li><i class="fas fa-phone mr-2"></i> +254 700 123 456</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@xpedia.co.ke</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Nairobi, Kenya</li>
                        <li><i class="fas fa-clock mr-2"></i> Mon - Sat: 8AM - 8PM</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">&copy; 2025 Xpedia Flight Booking. All rights reserved.Dev Mark Murithi| <a href="#" style="color: rgba(255,255,255,0.4);">Privacy Policy</a> | <a href="#" style="color: rgba(255,255,255,0.4);">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <?php require_once("footer.html"); ?>
    <script src="js/settings.js"></script>
</body>
</html>

