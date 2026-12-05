<div class="v3-page v3-page--home">
    <section class="hero hero--connected">
        <div class="hero__visual v3-home-art" aria-hidden="true">
            <x-photo name="editorial-confluence-v1" alt="" sizes="100vw" :eager="true" />
        </div>
        <div class="v3-home-portrait">
            <x-photo name="profile-charcoalgrey" alt="Saiffil Fariz in a charcoal suit" sizes="(max-width: 720px) 75vw, 44vw" :eager="true" />
        </div>
        <div class="wrap hero__inner">
            <div class="hero__copy">
                <p class="hero__eyebrow">Saiffil Fariz <span>Technology · Business · Creativity · People</span></p>
                <h1>Different worlds.<br><em>One purpose.</em></h1>
                <p class="lede">
                    I’m a programmer, entrepreneur and lifelong learner. I build businesses, write software, explore creative ideas and share what I learn along the way.
                </p>
                <div class="hero__actions">
                    <a class="btn hero__primary" href="{{ route('story') }}">Explore my story <span aria-hidden="true">→</span></a>
                    <a class="btn hero__secondary" href="{{ route('creations') }}">See my work</a>
                </div>
            </div>
        </div>
    </section>


    <x-cinematic-journey />

    <section class="v3-pillars" aria-labelledby="pillars-heading">
        <div class="wrap">
            <div class="v3-pillars__intro">
                <h2 id="pillars-heading">Five pillars. One direction.</h2>
                <p>Five lenses through which I look at the world, from writing software to deciding what matters.</p>
            </div>
            <div class="v3-pillars__grid">
                @foreach (config('site.pillars', []) as $index => $pillar)
                    <a class="v3-pillar" href="{{ route('pillar', $pillar['slug']) }}">
                        <x-discipline-art :topic="$pillar['slug']" />
                        <span class="v3-pillar__index">0{{ $loop->iteration }} / DISCIPLINE</span>
                        <span class="v3-pillar__label">{{ $pillar['name'] }} <span aria-hidden="true">↗</span></span>
                        <span class="v3-pillar__description">{{ $pillar['line'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="strip">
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

    <section class="section v3-business-proof" aria-labelledby="business-proof-heading">
        <div class="wrap">
            <div class="head">
                <div><p class="label">From business to brand</p><h2 id="business-proof-heading">The work beyond the screen.</h2></div>
                <p class="body">Running Maxxima taught me how technology, products, branding and execution come together. Some of that work quite literally took to the skies.</p>
            </div>
            <div class="v3-business-proof__grid">
                <figure>
                    <x-photo name="proof-airasia-cellmaxx-tarmac" alt="AirAsia aircraft carrying CellMaxx branding" sizes="(max-width: 720px) 100vw, 65vw" />
                    <figcaption>CellMaxx aircraft livery · 2017</figcaption>
                </figure>
                <div class="v3-business-proof__aside">
                    <figure>
                        <x-photo name="proof-maxxima-hq" alt="Maxxima headquarters" sizes="(max-width: 720px) 100vw, 35vw" />
                        <figcaption>Maxxima headquarters</figcaption>
                    </figure>
                    <a class="link" href="{{ route('story') }}#business">Read the business story <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </div>
    </section>

    <x-creations-showcase />
    <x-build-showcase />

    <section class="section" id="work-with-me">
        <div class="wrap">
            <div class="head">
                <div>
                    <p class="label accent">Working together</p>
                    <h2>What I can help you do.</h2>
                </div>
                <p class="body">
                    Bring a question, a team or a problem you have been working on. We can start with a conversation and work out the right approach.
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

    <section class="section section--tight section--pine" aria-labelledby="home-programmes-heading">
        <div class="wrap head">
            <div>
                <p class="label accent">Speaking & learning</p>
                <h2 id="home-programmes-heading">Make difficult ideas practical.</h2>
            </div>
            <div>
                <p class="body">Explore talks, workshops and programmes designed around real work, genuine understanding and useful next steps.</p>
                <a class="btn btn--primary" href="{{ route('programmes') }}">Explore programmes <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="band section--paper v3-personal-band">
        <div class="band__media">
            <x-photo name="profile-ornatebatikshirt" alt="Saiffil Fariz in a batik shirt"
                     sizes="(max-width: 900px) 100vw, 50vw" />
        </div>
        <div class="band__copy">
            <p class="label">Beyond the work</p>
            <h2>What makes an hour worth saving.</h2>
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
                <p class="label">The notebook</p>
                <h2>Notes along the way.</h2>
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

    <section class="cta" id="connect">
        <div class="wrap cta__inner">
            <x-photo name="profile-pointingforward" alt="Saiffil pointing towards you" class="cta__avatar"
                     sizes="120px" />
            <h2>What are you curious about?</h2>
            <p class="lede">{{ config('site.contact.invitation') }}</p>
            <div class="cta__actions">
                <a class="btn btn--primary" href="mailto:{{ config('site.contact.email') }}">Email me</a>
                <a class="btn btn--ghost" href="{{ route('work') }}#enquire">Ways to work together</a>
            </div>
        </div>
    </section>
</div>
