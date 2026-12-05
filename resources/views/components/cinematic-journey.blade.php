@props(['documentary' => false])

@php
    $chapters = config('site.journey');
    if (! $documentary) {
        $chapters = array_values(array_filter($chapters, fn ($chapter) => $chapter['year'] !== '1996'));
    }
    $sectionId = $documentary ? 'documentary' : 'journey';
@endphp

<section class="v3-journey {{ $documentary ? 'v3-journey--documentary' : '' }}" id="{{ $sectionId }}" aria-labelledby="{{ $sectionId }}-heading" data-cinematic-journey>
    <div class="wrap v3-journey__layout">
        <div class="v3-journey__heading">
            <p class="label v3-kicker">1989 / Today</p>
            <h2 id="{{ $sectionId }}-heading">A lifetime of <em>curiosity.</em></h2>
            <p>Every chapter led to another question, a different kind of work, or a new way of seeing things.</p>
            <nav class="v3-journey__index" aria-label="Journey chapters">
                @foreach ($chapters as $chapter)
                    <a href="#{{ $sectionId }}-{{ $chapter['key'] }}"><span>{{ $chapter['year'] }}</span>{{ $chapter['title'] }}</a>
                @endforeach
            </nav>
        </div>
        <div class="v3-journey__steps">
            @foreach ($chapters as $chapter)
                <article class="v3-journey__step" id="{{ $sectionId }}-{{ $chapter['key'] }}" data-journey-chapter>
                    <div class="v3-journey__chapter-copy">
                        <p class="v3-journey__year">{{ $chapter['year'] }}</p>
                        <h3>{{ $chapter['title'] }}</h3>
                        <p>{{ $chapter['text'] }}</p>
                        <a class="link" href="{{ route($chapter['route']).$chapter['anchor'] }}">{{ $chapter['link'] }} <span aria-hidden="true">↗</span></a>
                    </div>
                    @if (isset($chapter['photo']) && ! ($documentary && $chapter['key'] === 'curiosity'))
                        <figure class="v3-journey__photo">
                            <x-photo :name="$chapter['photo']" :alt="$chapter['alt']" :sizes="$documentary ? '(max-width: 720px) 100vw, 38vw' : '(max-width: 380px) 100vw, (max-width: 720px) 42vw, (max-width: 1100px) 30vw, 18vw'" />
                            <figcaption>{{ $chapter['caption'] }}</figcaption>
                        </figure>
                    @elseif (isset($chapter['project']))
                        <figure class="v3-journey__photo">
                            <img src="{{ asset($chapter['project']) }}" alt="{{ $chapter['alt'] }}" width="1200" height="850" loading="lazy" decoding="async">
                            <figcaption>{{ $chapter['caption'] }}</figcaption>
                        </figure>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
