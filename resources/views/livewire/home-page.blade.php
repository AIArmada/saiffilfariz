<div>
    <section class="hero hero--identity" aria-labelledby="identity-title">
        <div class="wrap identity-hero">
            <div class="identity-hero__copy">
                <p class="label identity-hero__eyebrow">Programmer / Entrepreneur / Educator / Creator</p>
                <h1 id="identity-title">Saiffil<br>Fariz<span>.</span></h1>
                <p class="identity-hero__statement">Different worlds.<br><em>One purpose.</em></p>
                <p class="lede">I build technology, grow businesses, create meaningful experiences and share what I learn.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ route('story') }}">Explore my story <span aria-hidden="true">↗</span></a>
                    <a class="btn btn--ghost" href="{{ route('creations') }}">See my work</a>
                </div>
            </div>
            <figure class="identity-hero__portrait">
                <x-photo name="profile-charcoalgrey" alt="Saiffil Fariz in a charcoal suit"
                         sizes="(max-width: 720px) 90vw, 44vw" :eager="true" />
                <figcaption class="caption">Saiffil Fariz · Malaysia</figcaption>
            </figure>
        </div>
    </section>

    <x-editorial-journey />

    <section class="connection-rail" aria-label="Explore the five disciplines">
        <div class="wrap connection-rail__intro"><p>Five disciplines. One perspective.</p></div>
        <nav class="connection-rail__links" aria-label="Five disciplines">
            @foreach (config('site.pillars', []) as $pillar)
                <a href="{{ route('pillar', $pillar['slug']) }}">
                    <x-photo :name="$pillar['image']" alt="" sizes="(max-width: 720px) 50vw, 20vw" />
                    <span class="connection-rail__index">0{{ $loop->iteration }}</span>
                    <span class="connection-rail__title">{{ $pillar['name'] }} <span aria-hidden="true">↗</span></span>
                </a>
            @endforeach
        </nav>
    </section>

    <section class="strip identity-facts">
        <div class="wrap strip__grid">
            @foreach (config('site.facts') as $fact)
                <div>
                    <b>{{ $fact['value'] }}</b>
                    <span>{{ $fact['label'] }}</span>
                    <small>{{ $fact['note'] }}</small>
                </div>
            @endforeach
        </div>
    </section>

    <section class="section identity-business" aria-labelledby="identity-business-title">
        <div class="wrap">
            <div class="head">
                <div>
                    <p class="label">01 / Business and commerce</p>
                    <h2 id="identity-business-title">From ideas to real-world work.</h2>
                </div>
                <p class="body">Building a business means connecting the product, the people, the technology and the story. Here are some of the things that connection made possible.</p>
            </div>
            <div class="identity-business__grid">
                <figure>
                    <x-photo name="proof-airasia-cellmaxx-tarmac" alt="AirAsia aircraft carrying CellMaxx branding in 2017" sizes="(max-width: 720px) 100vw, 65vw" />
                    <figcaption class="caption">CellMaxx aircraft livery · 2017</figcaption>
                </figure>
                <div class="identity-business__aside">
                    <figure>
                        <x-photo name="proof-maxxima-hq" alt="Maxxima headquarters" sizes="(max-width: 720px) 100vw, 35vw" />
                        <figcaption class="caption">Maxxima headquarters</figcaption>
                    </figure>
                    <a class="link" href="{{ route('story') }}#business">Explore the business story <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </div>
    </section>

    <x-creations-showcase />

    <section class="section" id="work-with-me">
        <div class="wrap">
            <div class="head">
                <div>
                    <h2>What I do</h2>
                </div>
                <p class="body">
                    We can start with a talk, build your team's capability, work through a business problem or create the software that moves an idea forward. Tell me what you are trying to get done and we can find the right place to start.
                </p>
            </div>

            <div class="service-list">
                @foreach (config('site.services') as $serviceRoute => $service)
                    @continue ($serviceRoute === 'build')
                    <article class="service-row" wire:key="home-service-{{ $serviceRoute }}">
                        <div class="service-row__media">
                            <x-photo :name="$service['image']" :alt="$service['alt']"
                                     sizes="(max-width: 720px) 100vw, 44vw" />
                        </div>
                        <div class="service-row__copy">
                            <p class="small">{{ $service['meta'] }}</p>
                            <h3>{{ $service['title'] }}</h3>
                            <p>{{ $service['description'] }}</p>
                            <a class="link" href="{{ route($serviceRoute) }}">{{ $service['cta'] }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-build-showcase />

    <section class="section section--tight section--pine">
        <div class="wrap split">
            <div class="stack">
                <p class="label accent">Learn with me</p>
                <h2>Make knowledge useful.</h2>
                <p class="body">Explore practical AI programmes for individuals and teams, built around the work you actually do.</p>
                <div><a class="btn" href="{{ route('programmes') }}">Explore programmes <span aria-hidden="true">↗</span></a></div>
            </div>
            <x-photo name="talk-matrade-celik-ai-2026-08" alt="MATRADE AI literacy engagement photograph"
                     sizes="(max-width: 900px) 100vw, 50vw" />
        </div>
    </section>

    <section class="band section--paper">
        <div class="band__media">
            <x-photo name="story-saiffil-whizkid-1989-v1" alt="Saiffil with his Talking WhizKid in 1989"
                     sizes="(max-width: 900px) 100vw, 50vw" />
        </div>
        <div class="band__copy">
            <h2>A bit about me</h2>
            <p class="body">
                I live in Shah Alam with my wife and our two boys. A lot of how I think about technology comes from home. If a tool saves me an hour, I would rather spend that hour with my family than answer more email.
            </p>
            <p class="body">
                That is also how I teach and build. A useful tool takes repetitive work off people's plates so they have time for the parts that need them.
            </p>
            <a class="link" href="{{ route('story') }}">More about me</a>
        </div>
    </section>

    @php($letter = $recognition['letter'] ?? null)
    @if ($recognition && $letter)
        <section class="section section--tight rule-top" id="recognition">
            <div class="wrap recognition">
                <a class="recognition__doc"
                   href="{{ asset($letter['file']) }}"
                   target="_blank" rel="noopener"
                   aria-label="Read the {{ $letter['label'] }} (PDF)">
                    <x-photo :name="'talk-'.$recognition['slug'].'-letter'"
                             :alt="'First page of the '.$letter['label'].' from '.$recognition['org']"
                             sizes="(max-width: 720px) 180px, 260px" />
                </a>
                <div class="stack">
                    <p class="label accent">Recognition</p>
                    <h2>A letter from {{ $recognition['org'] }}.</h2>
                    <blockquote class="recognition__quote">
                        “Penyampaian yang menarik, interaktif dan mudah difahami.”
                    </blockquote>
                    <p class="body">
                        After two hybrid sessions on AI literacy for its officers, {{ $recognition['org'] }} wrote to
                        record its appreciation — citing the practical examples, the interactive
                        delivery and the shift in how participants saw AI in their own work.
                    </p>
                    <p class="small">
                        {{ $letter['label'] }} · {{ \Illuminate\Support\Carbon::parse($letter['date'])->format('j F Y') }}
                        @if (! empty($letter['ref'])) · Ref. {{ $letter['ref'] }} @endif
                    </p>
                    <div class="cta__actions">
                        <a class="btn btn--sm btn--ghost"
                           href="{{ asset($letter['file']) }}"
                           target="_blank" rel="noopener">
                            Read the letter (PDF)
                        </a>
                        <a class="link" href="{{ route('talk', $recognition['slug']) }}">
                            See the session <span aria-hidden="true">→</span>
                        </a>
                        <a class="link" href="{{ route('speaking') }}">
                            All sessions <span aria-hidden="true">→</span>
                        </a>
                        <a class="link" href="{{ route('story') }}#learning">
                            Why I teach this way <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="section section--journal">
        <div class="wrap">
            <div class="head">
                <h2>Recent ideas</h2>
                <div>
                    <p class="body">I share what I learn from talks, classes and projects in different formats. Start with the newest one, or browse by topic.</p>
                    <a class="link" href="{{ route('ideas') }}">Explore ideas</a>
                </div>
            </div>

            @if ($featured)
                <article class="card card--feature">
                    <div class="card__media">
                        <x-post-cover :post="$featured" sizes="(max-width: 900px) 100vw, 50vw" />
                    </div>
                    <div class="card__body">
                        <div class="tag-row">
                            <span class="chip chip--accent">{{ ucfirst($featured->pillar) }}</span>
                            <span class="chip">{{ $featured->format }}</span>
                            <span class="chip">{{ $featured->reading_time }} min</span>
                        </div>
                        <h3>{{ $featured->title }}</h3>
                        <p>{{ $featured->dek }}</p>
                        <div class="card__foot">
                            <span>{{ $featured->dateLabel() }}</span>
                            <a class="link" href="{{ $featured->url() }}">Read</a>
                        </div>
                    </div>
                </article>
            @endif

            <div class="grid grid--3">
                @foreach ($latest as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="quote-slider" data-quote-slider>
                @foreach ($quotes as $i => $quote)
                    <figure class="quote" data-quote-slide @hidden($i !== 0)>
                        <blockquote>{{ $quote['text'] }}</blockquote>
                        <figcaption>
                            <b>{{ $quote['name'] }}</b>
                            {{ $quote['role'] }}
                            @if ($quote['url'])
                                <a class="link link--inline" href="{{ $quote['url'] }}">See the session →</a>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
                <div class="quote-slider__controls">
                    <button type="button" class="btn btn--sm btn--ghost" data-quote-prev aria-label="Previous testimonial">←</button>
                    <p class="small" data-quote-status aria-live="polite">1 of {{ count($quotes) }}</p>
                    <button type="button" class="btn btn--sm btn--ghost" data-quote-next aria-label="Next testimonial">→</button>
                </div>
            </div>
        </div>
    </section>

    <section class="cta" id="connect">
        <div class="wrap cta__inner">
            <x-photo name="profile-pointingforward" alt="Saiffil pointing towards you" class="cta__avatar"
                     sizes="120px" />
            <h2>Get in touch</h2>
            <p class="lede">{{ config('site.contact.invitation') }}</p>
            <div class="cta__actions">
                <a class="btn btn--primary" href="mailto:{{ config('site.contact.email') }}">Email me</a>
                <a class="btn btn--ghost" href="{{ route('work') }}#enquire">Ways to work together</a>
            </div>
        </div>
    </section>
</div>
