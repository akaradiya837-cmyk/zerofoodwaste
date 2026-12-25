@extends('layouts.app')

@section('title', 'ZeroFoodWaste · Good food shared')

@section('content')
<div class="home-page">
    <div class="home-scroll-progress" aria-hidden="true">
        <span></span>
    </div>
    @include('hero')

    <section id="how-it-works" class="home-section home-overview" hidden>
        <div class="container">
            <div class="row g-4 align-items-end home-overview-header">
                <div class="col-lg-5 home-reveal">
                    <p class="home-eyebrow">How it works</p>
                    <h2 class="home-section-title">From surplus to shared meals.</h2>
                    <a href="{{ route('home') }}" class="btn home-secondary-button mt-4">
                        <i class="fas fa-home me-2" aria-hidden="true"></i> Home
                    </a>
                </div>
                <div class="col-lg-7 home-reveal home-reveal--delay">
                    <div id="impact" class="home-impact-strip" aria-label="Community impact">
                        <div class="home-impact-stat">
                            <span class="home-stat-value">{{ number_format($stats['meals']) }}</span>
                            <span class="home-stat-label">Portions collected</span>
                        </div>
                        <div class="home-impact-stat">
                            <span class="home-stat-value">{{ number_format($stats['donors']) }}</span>
                            <span class="home-stat-label">Restaurants</span>
                        </div>
                        <div class="home-impact-stat">
                            <span class="home-stat-value">{{ number_format($stats['ngos']) }}</span>
                            <span class="home-stat-label">Organizations</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 home-process-grid">
                <div class="col-md-4">
                    <article class="home-process-card home-reveal h-100">
                        <div class="home-step-top">
                            <span class="home-step-number">01</span>
                            <span class="home-step-icon"><i class="fas fa-store" aria-hidden="true"></i></span>
                        </div>
                        <h3>List surplus</h3>
                        <p>Restaurants share available food.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="home-process-card home-reveal home-reveal--delay h-100">
                        <div class="home-step-top">
                            <span class="home-step-number">02</span>
                            <span class="home-step-icon"><i class="fas fa-hands-helping" aria-hidden="true"></i></span>
                        </div>
                        <h3>Arrange pickup</h3>
                        <p>Organizations request what they need.</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="home-process-card home-reveal home-reveal--delay-long h-100">
                        <div class="home-step-top">
                            <span class="home-step-number">03</span>
                            <span class="home-step-icon"><i class="fas fa-heart" aria-hidden="true"></i></span>
                        </div>
                        <h3>Share the good</h3>
                        <p>Good food reaches local communities.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endpush

@push('scripts')
    <script>
        (() => {
            const progressIndicator = document.querySelector('.home-scroll-progress span');

            if (progressIndicator) {
                let scrollUpdateScheduled = false;
                const updateScrollProgress = () => {
                    if (scrollUpdateScheduled) {
                        return;
                    }

                    scrollUpdateScheduled = true;
                    window.requestAnimationFrame(() => {
                        const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
                        const progress = scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

                        progressIndicator.style.transform = `scaleX(${Math.min(progress, 1)})`;
                        scrollUpdateScheduled = false;
                    });
                };

                window.addEventListener('scroll', updateScrollProgress, { passive: true });
                window.addEventListener('resize', updateScrollProgress);
                updateScrollProgress();
            }

            const howItWorksSection = document.getElementById('how-it-works');

            if (howItWorksSection) {
                const revealHowItWorks = () => {
                    howItWorksSection.hidden = false;
                    window.scrollTo({
                        top: howItWorksSection.getBoundingClientRect().top + window.scrollY,
                        behavior: 'instant',
                    });
                };

                if (window.location.hash === '#how-it-works') {
                    revealHowItWorks();
                }

                document.querySelectorAll('a[href$="#how-it-works"]').forEach((link) => {
                    link.addEventListener('click', (event) => {
                        if (link.origin !== window.location.origin || link.pathname !== window.location.pathname) {
                            return;
                        }

                        event.preventDefault();

                        if (window.location.hash !== '#how-it-works') {
                            window.history.pushState(null, '', '#how-it-works');
                        }

                        revealHowItWorks();
                    });
                });
            }

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
                return;
            }

            const revealItems = document.querySelectorAll('.home-reveal');
            if (!revealItems.length) {
                return;
            }

            document.documentElement.classList.add('home-scroll-effects');

            const observer = new IntersectionObserver((entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    } else {
                        entry.target.classList.remove('is-visible');
                    }
                }
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px',
            });

            revealItems.forEach((item) => observer.observe(item));
        })();
    </script>
@endpush
