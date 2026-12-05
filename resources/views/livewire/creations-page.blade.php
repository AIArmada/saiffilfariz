<x-slot:description>Music, websites, films and experiments by Saiffil Fariz. Listen to Kita Bersama and explore the connected creative and software work behind Konsert KITA.</x-slot:description>

<div class="creations-page v3-page v3-page--work">
    <section class="creations-opening">
        <div class="v3-work-hero-art" aria-hidden="true"></div>
        <div class="wrap creations-opening__inner">
            <div class="creations-opening__intro">
                <p class="creation-context">Technology · Business · Creativity · People</p>
                <h1>From imagination<br>to reality.</h1>
                <div class="creations-opening__note">
                    <p class="lede">Some projects begin with a brief. Others begin with a question, a song or a problem I cannot leave alone.</p>
                    <p>Explore the finished work and the thinking behind the experience.</p>
                    <a class="btn btn--primary" href="{{ route('creation', 'nusavue') }}#inside-experience">Explore Nusavue’s ticketing experience</a>
                </div>
            </div>
            <figure class="v3-work-hero-proof">
                <a href="{{ route('creation', 'nusavue') }}">
                    <img src="{{ asset('images/projects/nusavue-event-desktop.jpg') }}" alt="Archived Konsert KITA event page, built with Nusavue" width="1440" height="900" fetchpriority="high" decoding="async">
                    <span>Selected work · Archived project <span aria-hidden="true">↗</span></span>
                </a>
            </figure>
        </div>
        <div class="wrap creations-opening__line"><span>For a brief.</span><span>For a cause.</span><span>For the joy of it.</span></div>
    </section>

    <section class="section creations-gallery" id="creation-gallery" aria-label="Explore creations" data-creation-gallery>
        <div class="wrap">
            <div class="creation-browser">
                <h2>Explore the work.</h2>
                <div class="creation-filters" role="group" aria-label="Filter creations by medium" data-creation-filters hidden>
                    <button type="button" data-creation-filter="all" aria-pressed="true">All creations</button>
                    <button type="button" data-creation-filter="music" aria-pressed="false">Music</button>
                    <button type="button" data-creation-filter="web" aria-pressed="false">Websites &amp; systems</button>
                </div>
            </div>
            <p class="creation-result sr-only" role="status" aria-live="polite" data-creation-result></p>

            <div id="konsert-kita" data-creation data-creation-formats="music web">
                <x-concert-creation />
            </div>

            <div class="creation-web-heading" id="websites" data-creation-formats="web">
                <h2>Four different briefs. Four ways to solve them.</h2>
                <p class="body">Different audiences, different needs. Explore each website and the purpose behind it.</p>
                <a class="link" href="{{ route('build') }}">Want something like this built?</a>
            </div>
            <div class="creation-web-grid">
                @foreach (config('site.creations.websites') as $creation)
                    <article class="creation-web" id="{{ $creation['slug'] }}" data-creation data-creation-formats="web" wire:key="creation-{{ $creation['slug'] }}">
                        <a class="creation-web__image" href="{{ route('creation', $creation['slug']) }}" aria-label="Read the {{ $creation['name'] }} project story">
                            <span class="v3-browser-frame" aria-hidden="true"><i></i><i></i><i></i></span><img src="{{ asset($creation['image']) }}" alt="{{ $creation['name'] }} website built by Saiffil Fariz" width="1200" height="850" loading="lazy">
                            <span aria-hidden="true">↗</span>
                        </a>
                        <div class="creation-web__copy"><p class="v3-exhibit-number">PROJECT 0{{ $loop->iteration }}</p><p class="creation-context">{{ $creation['type'] }}</p><h3><a href="{{ route('creation', $creation['slug']) }}">{{ $creation['name'] }}</a></h3><div class="tag-row"><span class="chip">{{ $creation['relationship'] ?? 'Owned venture' }}</span><span class="chip chip--accent">{{ $creation['status'] ?? 'Live' }}</span></div><p>{{ $creation['description'] }}</p><div class="creation-web__actions"><a class="link" href="{{ route('creation', $creation['slug']) }}">Read the project story</a><a class="creation-web__visit" href="{{ $creation['url'] }}" target="_blank" rel="noopener noreferrer">Visit website <span aria-hidden="true">↗</span></a></div></div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="creation-closing">
        <div class="wrap">
            <h2>What could we<br>make together?</h2>
            <div><x-photo name="profile-baroqueshirt" alt="Saiffil in an ornate baroque shirt" class="creation-closing__portrait"
                     sizes="(max-width: 900px) 70vw, 400px" /><p class="lede">A story to tell, a song to shape, a digital experience to build. Tell me what you are imagining.</p><a class="btn btn--primary" href="mailto:{{ config('site.contact.email') }}">Start a creative conversation</a><a class="link" href="{{ route('work') }}">Other ways to work with me</a></div>
        </div>
    </section>
</div>
