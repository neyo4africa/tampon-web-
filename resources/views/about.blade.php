<x-master>
    <main class="about-page">
        <section class="about-hero" style="--about-hero-image: url('{{ asset('assets/img/slide/slide-1 (2).png') }}')">
            <div class="about-hero-content" data-reveal>
                <p class="about-eyebrow"><span aria-hidden="true"></span> Film · Theatre · Culture</p>
                <h1>A home for the people<br>who bring <em>our stories</em> to life.</h1>
                <p class="about-hero-copy">
                    TAMPAN connects theatre and motion picture practitioners, celebrates Nigerian creativity
                    and helps our creative community thrive.
                </p>
                <div class="about-hero-actions">
                    <a class="about-button about-button-primary" href="{{ route('countries') }}">Explore our community <span aria-hidden="true">↗</span></a>
                    <a class="about-hero-link" href="#our-story">Discover our story <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <div class="about-hero-caption">
                <a href="{{ url('/') }}">Home</a><span aria-hidden="true">/</span><span>About TAMPAN</span>
            </div>
        </section>

        <section class="about-intro" id="our-story">
            <div class="about-wrap about-intro-grid">
                <div class="about-intro-heading" data-reveal>
                    <p class="about-kicker">Who we are</p>
                    <h2>One community.<br><em>Many creative voices.</em></h2>
                </div>
                <div class="about-intro-copy" data-reveal>
                    <p class="about-lead">
                        The Theatre Arts and Motion Pictures Practitioners Association of Nigeria (TAMPAN)
                        is a professional association for people working across theatre, film and the wider
                        motion picture industry.
                    </p>
                    <p>
                        We bring practitioners together across generations, disciplines and locations.
                        From stage productions to cinema and digital platforms, our members help tell
                        stories that entertain, inform and reflect the richness of Nigerian life.
                    </p>
                </div>
            </div>
        </section>

        <section class="about-purpose">
            <div class="about-wrap about-purpose-grid">
                <div class="about-purpose-visual" data-reveal>
                    <img src="{{ asset('assets/img/hubert_ogunde.jpg') }}" alt="Hubert Ogunde, a pioneer of Nigerian theatre" loading="lazy">
                    <span>Rooted in our culture. Ready for what comes next.</span>
                </div>
                <div class="about-purpose-copy" data-reveal>
                    <p class="about-kicker">Our purpose</p>
                    <h2>Build a stronger future for the arts.</h2>
                    <p>
                        We work to promote Nigerian culture, encourage creativity and professional
                        excellence, and create a supportive home for practitioners. We believe the stories
                        we make can bring people together, preserve cultural knowledge and contribute to
                        national development.
                    </p>
                    <div class="about-purpose-points">
                        <div><span>01</span><p><strong>Connect</strong> practitioners and creative disciplines.</p></div>
                        <div><span>02</span><p><strong>Champion</strong> quality, integrity and opportunity.</p></div>
                        <div><span>03</span><p><strong>Share</strong> Nigerian stories with audiences everywhere.</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-work">
            <div class="about-wrap">
                <div class="about-section-heading" data-reveal>
                    <div>
                        <p class="about-kicker">What we do</p>
                        <h2>More than an association.<br><em>A platform to grow.</em></h2>
                    </div>
                    <p>We support a creative ecosystem where people can learn, collaborate and build sustainable careers.</p>
                </div>
                <div class="about-work-grid">
                    <article class="about-work-card" data-reveal>
                        <span class="about-card-number">01</span>
                        <h3>Bring people together</h3>
                        <p>Connect practitioners, emerging talent and experienced professionals across Nigeria and beyond.</p>
                    </article>
                    <article class="about-work-card" data-reveal>
                        <span class="about-card-number">02</span>
                        <h3>Strengthen the craft</h3>
                        <p>Support professional collaboration and specialist guilds across the theatre and film industries.</p>
                    </article>
                    <article class="about-work-card" data-reveal>
                        <span class="about-card-number">03</span>
                        <h3>Celebrate our culture</h3>
                        <p>Champion distinctive Nigerian stories, creative expression and inclusive cultural representation.</p>
                    </article>
                    <article class="about-work-card" data-reveal>
                        <span class="about-card-number">04</span>
                        <h3>Reach every screen and stage</h3>
                        <p>Encourage work across live performance, cinema, radio and evolving digital platforms.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="about-history" id="history">
            <div class="about-wrap about-history-grid">
                <div class="about-history-heading" data-reveal>
                    <p class="about-kicker">The heritage behind our work</p>
                    <h2>From travelling stages<br>to <em>stories on screen.</em></h2>
                    <p>
                        TAMPAN’s creative heritage is part of a much longer story. Yoruba travelling theatre
                        and the practitioners who carried their work into film helped shape Nigeria’s screen
                        culture.
                    </p>
                    <a class="about-text-link" href="{{ url('/history') }}">Read the full history <span aria-hidden="true">↗</span></a>
                </div>
                <div class="about-timeline" aria-label="Highlights from Nigerian theatre and Yoruba cinema">
                    <article class="about-timeline-item" data-reveal>
                        <span class="about-timeline-date">1950s</span>
                        <div>
                            <h3>The travelling theatre takes shape</h3>
                            <p>Yoruba theatre troupes bring live performance to audiences across communities, connecting popular entertainment with cultural identity.</p>
                        </div>
                    </article>
                    <article class="about-timeline-item" data-reveal>
                        <span class="about-timeline-date">1976</span>
                        <div>
                            <h3><em>Ajani Ogun</em> reaches the screen</h3>
                            <p>Practitioners including Ola Balogun, Duro Ladipo and Adeyemi Afolayan contribute to the landmark Yoruba film identified in TAMPAN’s history account.</p>
                        </div>
                    </article>
                    <article class="about-timeline-item" data-reveal>
                        <span class="about-timeline-date">1979–80</span>
                        <div>
                            <h3>Film carries theatre to new audiences</h3>
                            <p>Productions such as Hubert Ogunde’s <em>Aiye</em> and <em>Jaiyesinmi</em> build on the stage tradition and expand the reach of Yoruba-language cinema.</p>
                        </div>
                    </article>
                    <article class="about-timeline-item" data-reveal>
                        <span class="about-timeline-date">Today</span>
                        <div>
                            <h3>The story keeps moving forward</h3>
                            <p>TAMPAN brings practitioners together across disciplines and platforms to support the next generation of Nigerian theatre and film.</p>
                        </div>
                    </article>
                </div>
            </div>
            <p class="about-history-note">These milestones describe the artistic heritage outlined in our history—not the founding date of the association.</p>
        </section>

        <section class="about-values">
            <div class="about-wrap">
                <div class="about-section-heading" data-reveal>
                    <div>
                        <p class="about-kicker">What guides us</p>
                        <h2>Principles that keep<br><em>the work meaningful.</em></h2>
                    </div>
                    <p>Our community is built on respect for the craft, the people behind it and the audiences we serve.</p>
                </div>
                <div class="about-values-grid">
                    <article data-reveal><span>01</span><h3>Integrity</h3><p>Acting with responsibility and respect in our creative and professional relationships.</p></article>
                    <article data-reveal><span>02</span><h3>Creativity</h3><p>Making space for fresh ideas, distinctive voices and stories grounded in our lived experience.</p></article>
                    <article data-reveal><span>03</span><h3>Excellence</h3><p>Encouraging high standards and continued growth in every part of our industry.</p></article>
                    <article data-reveal><span>04</span><h3>Inclusion</h3><p>Welcoming relevant practitioners and respecting the breadth of our creative community.</p></article>
                </div>
            </div>
        </section>

        <section class="about-leadership" id="national-executive">
            <div class="about-wrap">
                <div class="about-section-heading" data-reveal>
                    <div>
                        <p class="about-kicker">Leadership</p>
                        <h2>Meet the national<br><em>executive team.</em></h2>
                    </div>
                    <p>Our national executive helps guide the association and serve its creative community.</p>
                </div>
                @if($national->isNotEmpty())
                    <div class="about-leadership-grid">
                        @foreach($national as $nation)
                            <article class="about-leader-card" data-reveal>
                                <div class="about-leader-photo">
                                    <img src="{{ asset('tampan-google/' . $nation->avatar) }}" alt="{{ $nation->name }}" loading="lazy">
                                </div>
                                <div class="about-leader-info">
                                    <h3>{{ $nation->name }}</h3>
                                    <p>{{ $nation->offices->first()?->title ?? 'National executive' }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="about-empty-state">National executive profiles will be displayed here soon.</p>
                @endif
            </div>
        </section>

        <section class="about-cta">
            <div class="about-wrap about-cta-inner" data-reveal>
                <div>
                    <p class="about-kicker">Be part of the story</p>
                    <h2>Help shape the future<br>of Nigerian creativity.</h2>
                </div>
                <a class="about-button about-button-primary" href="{{ url('/contact') }}">Connect with TAMPAN <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </main>
</x-master>
