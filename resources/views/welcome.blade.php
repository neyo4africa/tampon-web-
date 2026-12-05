<x-master>
    <main class="home-page">
        <section class="home-hero" style="--hero-image: url('{{ asset('assets/img/slide/slide-1 (2).png') }}')" aria-labelledby="hero-title">
            <div class="hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-mark"></span> The creative community of Nigeria</p>
                    <h1 id="hero-title">Stories shape us.<br><span>Culture moves us.</span></h1>
                    <p>
                        TAMPAN brings together the people and stories shaping Nigerian theatre and film,
                        building a stronger future for the arts at home and on the world stage.
                    </p>
                    <div class="hero-actions">
                        <a class="button-primary" href="{{ url('/about') }}">
                            Discover TAMPAN
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                        </a>
                        <a class="button-quiet" href="{{ route('countries') }}">
                            Meet our community
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>
                <aside class="hero-aside" aria-label="Our purpose">
                    <span>Our purpose</span>
                    <p>Championing the people who bring Nigerian stories to life.</p>
                </aside>
            </div>
            <div class="hero-footer">
                <span>Arts · Identity · Possibility</span>
                <span>Made in Nigeria, shared with the world</span>
            </div>
        </section>

        <section class="trustees-section" aria-labelledby="trustees-heading" data-member-carousel>
            <div class="section-wrap">
                <div class="section-heading-row" data-reveal>
                    <div>
                        <p class="section-kicker">Leadership</p>
                        <h2 class="section-title" id="trustees-heading">Board of <em>Trustees.</em></h2>
                    </div>
                    @if($trustees->isNotEmpty())
                        <div class="carousel-controls" aria-label="Board of Trustees carousel controls">
                            <button class="carousel-control" type="button" data-carousel-step="-1" aria-label="Previous BOT members" aria-controls="trustees-track">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7" /></svg>
                            </button>
                            <button class="carousel-control" type="button" data-carousel-step="1" aria-label="Next BOT members" aria-controls="trustees-track">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7" /></svg>
                            </button>
                        </div>
                    @endif
                </div>

                @if($trustees->isNotEmpty())
                    <div class="trustees-carousel">
                        <div class="trustees-track" id="trustees-track" data-carousel-track tabindex="0" aria-label="TAMPAN Board of Trustees members">
                            @foreach($trustees as $trustee)
                                @php
                                    $positions = $trustee->offices->pluck('title')->filter()->implode(' · ');
                                @endphp
                                <article class="trustee-card">
                                    @if($trustee->avatar)
                                        <img class="trustee-photo" src="{{ asset($trustee->avatar) }}" alt="{{ $trustee->name }}" loading="lazy">
                                    @else
                                        <div class="trustee-photo trustee-photo-placeholder" aria-hidden="true">
                                            {{ collect(explode(' ', $trustee->name))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->join('') }}
                                        </div>
                                    @endif
                                    <div class="trustee-details">
                                        <h3>{{ $trustee->name }}</h3>
                                        <p>{{ $positions ?: 'Board of Trustees' }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="trustees-empty" data-reveal>Board of Trustees profiles will appear here when members are assigned to a BOT or Trustee office.</p>
                @endif
            </div>
        </section>

        <section class="member-metrics" aria-label="TAMPAN membership metrics">
            <div class="section-wrap member-metrics-grid">
                @foreach($memberMetrics as $metric)
                    <div class="member-metric" data-metric="{{ $metric['key'] }}">
                        <strong>{{ number_format($metric['value']) }}</strong>
                        <span>{{ $metric['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="intro-band" aria-label="What TAMPAN does">
            <div class="section-wrap intro-band-inner">
                <div class="intro-point"><strong>01</strong><span>One community, many creative voices</span></div>
                <div class="intro-point"><strong>02</strong><span>Professional growth and representation</span></div>
                <div class="intro-point"><strong>03</strong><span>Stories rooted in culture, reaching the world</span></div>
            </div>
        </section>

        <section class="president-profile" aria-labelledby="president-heading">
            <div class="section-wrap president-profile-grid">
                <figure class="president-portrait" data-reveal>
                    <img src="{{ asset('tp-president.png') }}" alt="Akeem Olayiwola, known as Ajala Jalingo" loading="lazy">
                    <figcaption>
                        <span>TAMPAN Global President</span>
                        <strong>Akeem Olayiwola</strong>
                    </figcaption>
                </figure>
                <div class="president-profile-copy" data-reveal>
                    <p class="section-kicker">Leadership spotlight</p>
                    <h2 id="president-heading">Akeem Olayiwola <em>“Ajala Jalingo”</em></h2>
                    <p class="president-profile-role">Global President, TAMPAN</p>
                    <p>
                        An Egba-born actor and filmmaker from Ogun State, Akeem Olayiwola is
                        widely known as Ajala Jalingo. He has been active in the Yoruba movie industry
                        since the mid-1990s.
                    </p>
                    <p>
                        Before becoming TAMPAN’s Global President, he served in the leadership of the
                        Lagos State chapter of the Association of Nigerian Theatre Arts Practitioners
                        (ANTP). Following an earlier election, he was inaugurated on November 25, 2026,
                        succeeding Bolaji Amusan, popularly known as Mr Latin, after Amusan’s eight-year
                        tenure.
                    </p>
                    <a class="text-link president-profile-source" href="https://punchng.com/tampan-swears-in-new-national-executive/" target="_blank" rel="noopener noreferrer">
                        Read the inauguration report
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </a>
                </div>
            </div>
        </section>

        <section class="story-section">
            <div class="section-wrap story-grid">
                <div class="story-visual" data-reveal>
                    <img src="{{ asset('assets/img/hubert_ogunde.jpg') }}" alt="Hubert Ogunde, a pioneer of Nigerian theatre" loading="lazy">
                    <div class="story-caption">Honouring the legacy. Creating what comes next.</div>
                </div>
                <div data-reveal>
                    <p class="section-kicker">Who we are</p>
                    <h2 class="section-title">A home for the people behind <em>the stories.</em></h2>
                    <p class="section-copy">
                        The Theatre Arts and Motion Pictures Practitioners Association of Nigeria is a
                        professional community for the people who bring our culture to the stage and screen.
                        We connect practitioners, champion their work and help create the conditions for the
                        creative industry to thrive.
                    </p>
                    <a class="text-link" href="{{ url('/about') }}">
                        Learn about the association
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </a>
                </div>
            </div>
        </section>

        <section class="pillars-section">
            <div class="section-wrap">
                <div class="section-heading-row" data-reveal>
                    <div>
                        <p class="section-kicker">Our commitment</p>
                        <h2 class="section-title">Stronger together.<br><em>Greater on every stage.</em></h2>
                    </div>
                    <p class="section-copy">
                        We work to make the creative community more connected, more respected and better
                        equipped to tell the stories only we can tell.
                    </p>
                </div>
                <div class="pillar-grid">
                    <article class="pillar-card" data-reveal>
                        <span class="pillar-number">01</span>
                        <div class="pillar-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" /></svg>
                        </div>
                        <h3>Professional growth</h3>
                        <p>Encouraging learning, collaboration and high standards across the industry.</p>
                    </article>
                    <article class="pillar-card" data-reveal>
                        <span class="pillar-number">02</span>
                        <div class="pillar-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                        </div>
                        <h3>A united voice</h3>
                        <p>Building a connected professional community and advocating for its members.</p>
                    </article>
                    <article class="pillar-card" data-reveal>
                        <span class="pillar-number">03</span>
                        <div class="pillar-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3v18M3 12h18M5.64 5.64l12.72 12.72M18.36 5.64 5.64 18.36" /><circle cx="12" cy="12" r="9" /></svg>
                        </div>
                        <h3>Culture on the world stage</h3>
                        <p>Celebrating Nigerian creativity and sharing our stories with wider audiences.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="members-section">
            <div class="section-wrap">
                <div class="section-heading-row" data-reveal>
                    <div>
                        <p class="section-kicker">Our people</p>
                        <h2 class="section-title">Many talents.<br><em>One creative community.</em></h2>
                    </div>
                    <a class="text-link" href="{{ route('countries') }}">
                        Explore our network
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </a>
                </div>
                @if($members->isNotEmpty())
                    <div class="members-grid">
                        @foreach($members as $member)
                        <a class="member-card" href="{{ route('memberDetail', $member->id) }}" data-reveal>
                                <img class="member-photo" src="{{ asset($member->avatar) }}" alt="{{ $member->name }}" loading="lazy">
                                <h3>{{ $member->name }}</h3>
                                <p>TAMPAN practitioner</p>
                        </a>
                        @endforeach
                    </div>
                @else
                    <div class="members-empty" data-reveal>
                        <p>Our members bring together a wealth of experience across Nigerian theatre and film.</p>
                        <a class="text-link" href="{{ route('countries') }}">Discover the TAMPAN community</a>
                    </div>
                @endif
            </div>
        </section>

        <section class="leadership-section" id="leadership">
            <div class="section-wrap">
                <div class="executive-intro" data-reveal>
                    <p class="section-kicker">Leadership</p>
                    <h2 class="section-title">Guided by a commitment to <em>our creative future.</em></h2>
                    <p class="section-copy">
                        Meet the people serving TAMPAN at national, central and state levels.
                    </p>
                </div>

                <div class="executive-level-grid">
                    <article class="executive-level-card" data-reveal>
                        <div class="executive-level-heading">
                            <span>01 / National</span>
                            <h3>National Executive</h3>
                        </div>
                        @if($national->isNotEmpty())
                            <div class="executive-people">
                                @foreach($national->take(4) as $leader)
                                    <div class="executive-person">
                                        <img src="{{ asset($leader->avatar) }}" alt="" loading="lazy">
                                        <div>
                                            <h4>{{ $leader->name }}</h4>
                                            <p>{{ $leader->offices->first()?->title ?? 'National executive' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="executive-empty">National executive profiles will be added soon.</p>
                        @endif
                    </article>

                    <article class="executive-level-card" data-reveal>
                        <div class="executive-level-heading">
                            <span>02 / Central</span>
                            <h3>Central Executive</h3>
                        </div>
                        @if($central->isNotEmpty())
                            <div class="executive-people">
                                @foreach($central->take(4) as $leader)
                                    <div class="executive-person">
                                        <img src="{{ asset($leader->avatar) }}" alt="" loading="lazy">
                                        <div>
                                            <h4>{{ $leader->name }}</h4>
                                            <p>{{ $leader->offices->first()?->title ?? 'Central executive' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="executive-empty">Central executive profiles will be added soon.</p>
                        @endif
                    </article>
                </div>

                <div class="state-executive-block" data-reveal>
                    <div class="state-executive-heading">
                        <div>
                            <p class="section-kicker">Across Nigeria</p>
                            <h3>State Executive Teams</h3>
                        </div>
                        <span>03 / State</span>
                    </div>
                    @if($states->isNotEmpty())
                        <div class="state-executive-grid">
                            @foreach($states as $state)
                                <article class="state-executive-card">
                                    <h4>{{ $state->name }}</h4>
                                    <div class="state-executive-people">
                                        @foreach($state->members->take(3) as $leader)
                                            <div class="state-executive-person">
                                                <img src="{{ asset($leader->avatar) }}" alt="" loading="lazy">
                                                <span>
                                                    <strong>{{ $leader->name }}</strong>
                                                    <small>{{ $leader->offices->first()?->title ?? 'State executive' }}</small>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <a href="{{ route('states.name', $state->name) }}">Explore {{ $state->name }} <span aria-hidden="true">↗</span></a>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="executive-empty">State executive profiles will be added soon.</p>
                    @endif
                </div>
            </div>
        </section>

        <section class="updates-section" id="updates">
            <div class="section-wrap">
                <div class="section-heading-row" data-reveal>
                    <div>
                        <p class="section-kicker">From our community</p>
                        <h2 class="section-title">What's happening <em>at TAMPAN.</em></h2>
                    </div>
                    <a class="text-link" href="{{ url('/blogs') }}">
                        All news and updates
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                    </a>
                </div>

                @php
                    $events = $mix['events'] ?? collect();
                    $blogs = $mix['blogs'] ?? collect();
                @endphp
                <div class="updates-grid">
                    @foreach($events as $event)
                        <article class="update-card" data-reveal>
                            <div class="update-image-wrap">
                                <img class="update-image" src="{{ asset($event->cover ?: 'assets/img/slide/slide-1 (2).png') }}" alt="" loading="lazy">
                                <span class="update-kind">Event</span>
                            </div>
                            <div class="update-content">
                                @if($event->start_date)
                                    <span class="update-meta">{{ \Illuminate\Support\Carbon::parse($event->start_date)->format('M j, Y') }}</span>
                                @endif
                                <h3>{{ $event->name }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->description ?? ''), 135) }}</p>
                                <a class="text-link" href="{{ url('/blogs') }}">Explore updates <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach

                    @foreach($blogs as $blog)
                        <article class="update-card" data-reveal>
                            <div class="update-image-wrap">
                                <img class="update-image" src="{{ asset($blog->cover ?: 'assets/img/slide/slide-1 (2).png') }}" alt="" loading="lazy">
                                <span class="update-kind">News</span>
                            </div>
                            <div class="update-content">
                                @if($blog->created_at)
                                    <span class="update-meta">{{ $blog->created_at->format('M j, Y') }}</span>
                                @endif
                                <h3>{{ $blog->name }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($blog->body ?? ''), 135) }}</p>
                                <a class="text-link" href="{{ url('/blogs') }}">Read more <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach

                    @if($events->isEmpty() && $blogs->isEmpty())
                        <div class="empty-updates" data-reveal>
                            <p>There are no recent updates to share just yet. Check back soon to hear from our community.</p>
                            <a class="text-link" href="{{ url('/contact') }}">Get in touch</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="home-cta">
            <div class="section-wrap cta-inner">
                <div data-reveal>
                    <p class="section-kicker">Be part of the story</p>
                    <h2>Our creative future is something we make together.</h2>
                    <p>Connect with the association and find your place in Nigeria's creative community.</p>
                </div>
                <a class="button-primary" href="{{ url('/contact') }}">
                    Connect with TAMPAN
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
                </a>
            </div>
        </section>
    </main>
</x-master>
