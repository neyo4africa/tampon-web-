<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TAMPAN is the professional community for Nigeria's theatre, film and motion picture practitioners.">
    <meta name="theme-color" content="#0b3d2b">
    <script>
        if (localStorage.getItem('tampan-theme') === 'dark') {
            document.documentElement.dataset.theme = 'dark';
        }
    </script>
    <title>TAMPAN | Theatre Arts and Motion Pictures Practitioners Association of Nigeria</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="site-shell">
        <div class="utility-bar">
            <div class="site-container utility-inner">
                <div class="utility-links">
                    <a href="mailto:Info@Tampan.Org">Info@Tampan.Org</a>
                    <a href="tel:+2348033130126">+2348033130126</a>
                </div>
                <div class="utility-note">A professional home for Nigeria's creative community</div>
            </div>
        </div>

        <header class="site-header" id="header">
            <div class="site-container site-nav-wrap">
                <a class="site-brand" href="{{ url('/') }}" aria-label="TAMPAN home">
                    <img src="{{ asset('assets/img/tampan.png') }}" alt="">
                    <span>
                        <span class="brand-name">TAMPAN</span>
                        <span class="brand-description">Film · Theatre · Culture</span>
                    </span>
                </a>

                <nav class="site-nav" id="navbar" aria-label="Main navigation">
                    <details class="nav-dropdown">
                        <summary>About</summary>
                        <div class="dropdown-panel">
                            <a href="{{ url('/about') }}">About TAMPAN</a>
                            <a href="{{ url('/history') }}">Our history</a>
                        </div>
                    </details>

                    <details class="nav-dropdown">
                        <summary>Members</summary>
                        <div class="dropdown-panel">
                            <a href="{{ url('/all-members') }}">All members</a>
                            <a href="{{ url('/original') }}">Original members</a>
                            <details class="nav-nested-dropdown">
                                <summary>Browse by location</summary>
                                <div class="dropdown-subpanel">
                                    <a href="{{ route('countries') }}">All countries</a>
                                    @forelse($country as $navCountry)
                                        <details class="nav-nested-dropdown">
                                            <summary>{{ $navCountry->name }}</summary>
                                            <div class="dropdown-subpanel">
                                                <a href="{{ route('countries.name', $navCountry->name) }}">All {{ $navCountry->name }} members</a>
                                                @foreach($navCountry->states as $navState)
                                                    <details class="nav-nested-dropdown">
                                                        <summary>{{ $navState->name }}</summary>
                                                        <div class="dropdown-subpanel">
                                                            <a href="{{ route('states.name', $navState->name) }}">All {{ $navState->name }} members</a>
                                                            @foreach($navState->lgas as $navLga)
                                                                @if($navLga->members->isNotEmpty())
                                                                    <a class="dropdown-leaf" href="{{ route('lmember', $navLga->name) }}">
                                                                        {{ $navLga->name }} <span>{{ $navLga->members->count() }}</span>
                                                                    </a>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </details>
                                                @endforeach
                                            </div>
                                        </details>
                                    @empty
                                        <span class="dropdown-empty">Member locations will appear here.</span>
                                    @endforelse
                                </div>
                            </details>
                        </div>
                    </details>

                    <details class="nav-dropdown">
                        <summary>Leadership</summary>
                        <div class="dropdown-panel">
                            <a href="{{ url('/#leadership') }}">Executive teams</a>
                            @forelse($admins as $navAdmin)
                                <a href="{{ route('Administrators', $navAdmin->name) }}">{{ $navAdmin->name }}</a>
                            @empty
                                <span class="dropdown-empty">Leadership profiles will appear here.</span>
                            @endforelse
                        </div>
                    </details>

                    <details class="nav-dropdown">
                        <summary>Guilds</summary>
                        <div class="dropdown-panel">
                            @forelse($guilds as $navGuild)
                                <a href="{{ route('guilds', $navGuild->name) }}">{{ $navGuild->name }}</a>
                            @empty
                                <span class="dropdown-empty">Guilds will appear here.</span>
                            @endforelse
                        </div>
                    </details>

                    <details class="nav-dropdown">
                        <summary>News</summary>
                        <div class="dropdown-panel">
                            <a href="{{ url('/blogs') }}">News &amp; events</a>
                            <a href="{{ url('/#updates') }}">Latest updates</a>
                        </div>
                    </details>

                    <a href="{{ url('/contact') }}">Contact</a>
                    <a class="nav-cta" href="{{ url('/contact') }}">Get involved <span aria-hidden="true">↗</span></a>
                    <button class="theme-toggle" type="button" aria-label="Switch to dark theme" title="Switch to dark theme">
                        <svg class="theme-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path d="M20.2 15.4A8.5 8.5 0 0 1 8.6 3.8 8.5 8.5 0 1 0 20.2 15.4Z" />
                        </svg>
                        <svg class="theme-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                        </svg>
                        <span class="theme-toggle-label">Dark theme</span>
                    </button>
                </nav>

                <button class="site-menu-toggle" type="button" aria-label="Toggle navigation" aria-controls="navbar" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </header>

        <div id="main-content">
            {{ $slot }}
        </div>

        <footer class="site-footer">
            <div class="site-container">
                <div class="footer-main">
                    <div class="footer-about-column">
                        <a class="footer-brand" href="{{ url('/') }}">
                            <img src="{{ asset('assets/img/tampan.png') }}" alt="">
                            <strong>TAMPAN</strong>
                        </a>
                        <p class="footer-about">
                            Bringing together the people, stories and ideas shaping Nigerian theatre and film.
                        </p>
                    </div>
                    <div class="footer-column">
                        <h3>Explore</h3>
                        <a href="{{ url('/about') }}">About TAMPAN</a>
                        <a href="{{ route('countries') }}">Member community</a>
                        <a href="{{ url('/blogs') }}">News &amp; events</a>
                    </div>
                    <div class="footer-column">
                        <h3>Connect</h3>
                        <a href="mailto:Info@Tampan.Org">Info@Tampan.Org</a>
                        <a href="tel:+2348033130126">+2348033130126</a>
                        <a href="{{ url('/contact') }}">Contact the association</a>
                    </div>
                </div>
                <div class="footer-bottom">
                    <span>&copy; {{ date('Y') }} TAMPAN. All rights reserved.</span>
                    <span>Theatre Arts and Motion Pictures Practitioners Association of Nigeria</span>
                </div>
            </div>
        </footer>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @livewireScripts
</body>
</html>
