<footer class="site-footer">
    <div class="wrap">
        <div class="footer-intro">
            <div class="footer-signature"><img src="{{ asset('images/identity/monogram.svg') }}" alt="" width="56" height="56"><p>Still curious.<br><em>Still building.</em></p></div>
            <a class="footer-contact" href="mailto:{{ config('site.contact.email') }}">
                Start a conversation <span aria-hidden="true">↗</span>
            </a>
        </div>
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand__name">Saiffil Fariz<span aria-hidden="true">.</span></span>
                </a>
                <p>{{ config('site.positioning.bio') }} I live in {{ config('site.contact.city') }}.</p>
            </div>

            <div>
                <h2>Explore</h2>
                <a href="{{ route('story') }}">My Story</a>
                <a href="{{ route('work') }}">Work With Me</a>
                <a href="{{ route('creations') }}">My Work</a>
                <a href="{{ route('speaking') }}">Speaking & Learning</a>
                <a href="{{ route('ideas') }}">Ideas</a>
                <a href="{{ route('signals.consent.show') }}">Analytics preferences</a>
            </div>

            <div>
                <h2>Work together</h2>
                @foreach (config('site.services') as $serviceRoute => $service)
                    <a href="{{ route($serviceRoute).($service['anchor'] ? '#'.$service['anchor'] : '') }}">{{ $service['action'] }}</a>
                @endforeach
            </div>

            <div>
                <h2>Ideas by topic</h2>
                @foreach (config('site.pillars') as $pillar)
                    <a href="{{ route('pillar', $pillar['slug']) }}">{{ $pillar['name'] }}</a>
                @endforeach
            </div>
        </div>

        <div class="footer-base">
            <span>&copy; {{ date('Y') }} Saiffil Fariz</span>
            <a href="mailto:{{ config('site.contact.email') }}">{{ config('site.contact.email') }}</a>
            <nav class="footer-socials" aria-label="Social media">
                @foreach (config('site.socials') as $social)
                    <a class="footer-socials__link" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Follow me on {{ $social['label'] }}" title="{{ $social['label'] }}" data-platform="{{ strtolower($social['label']) }}">
                        <img src="{{ asset($social['icon']) }}" alt="" aria-hidden="true" width="26" height="26">
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
</footer>
