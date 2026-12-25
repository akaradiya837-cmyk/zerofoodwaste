<section class="home-hero">
    <div class="container home-hero-container">
        <div class="row g-5 align-items-center home-hero-row">
            <div class="col-lg-6">
                <p class="home-hero-eyebrow">
                    <span class="home-live-dot" aria-hidden="true"></span>
                    Food rescue, made simple
                    <span class="home-hero-availability">{{ number_format($availableListings) }} food {{ $availableListings === 1 ? 'listing' : 'listings' }} available</span>
                </p>
                <h1>Good food.<br><span>Better impact.</span></h1>
                <p class="home-hero-copy">
                    We connect surplus food with local organizations.
                </p>
                <div class="home-hero-actions">
                    <a href="{{ route('register') }}" class="btn home-primary-button">
                        Join the network <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                    </a>
                    <a href="#how-it-works" class="btn home-secondary-button">
                        See how it works
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="home-hero-visual" aria-label="Restaurants share surplus food with community organizations">
                    <div class="home-visual-orb home-visual-orb--one"></div>
                    <div class="home-visual-orb home-visual-orb--two"></div>
                    <div class="home-visual-card">
                        <div class="home-visual-header">
                            <span class="home-visual-brand">
                                <i class="fas fa-globe-americas home-rotating-earth" aria-hidden="true"></i>
                                <span>Rescue flow</span>
                            </span>
                            <span class="home-visual-status">01 — 03</span>
                        </div>
                        <div class="home-food-flow">
                            <div class="home-flow-node">
                                <span class="home-flow-icon home-flow-icon--restaurant"><i class="fas fa-store" aria-hidden="true"></i></span>
                                <span>Restaurant</span>
                            </div>
                            <span class="home-flow-connector" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                            <div class="home-flow-node home-flow-node--food">
                                <span class="home-flow-icon home-flow-icon--food"><i class="fas fa-utensils" aria-hidden="true"></i></span>
                                <span>Surplus food</span>
                            </div>
                            <span class="home-flow-connector" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                            <div class="home-flow-node">
                                <span class="home-flow-icon home-flow-icon--community"><i class="fas fa-users" aria-hidden="true"></i></span>
                                <span>Community</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="home-hero-earth" aria-hidden="true">
                <i class="fas fa-globe-americas"></i>
            </div>
        </div>
    </div>
</section>
