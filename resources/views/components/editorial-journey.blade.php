@php
    $chapters = [
        ['id' => 'curiosity', 'time' => '1989 / First contact', 'title' => 'Curiosity.', 'description' => 'My first computer was a learning machine. It began a lifelong habit of asking how things work.', 'image' => 'story-saiffil-whizkid-1989-v1', 'caption' => 'Personal photograph · 1989', 'url' => route('story').'#first-contact', 'link' => 'The beginning'],
        ['id' => 'building', 'time' => 'Building / Technology', 'title' => 'Make it work.', 'description' => 'Software turns an idea into something people can actually use. The interesting part is finding the right problem.', 'src' => 'images/projects/ilmu360.jpg', 'caption' => 'ilmu360° · Learning and discovery', 'url' => route('build'), 'link' => 'Explore technology'],
        ['id' => 'business', 'time' => 'Business / Commerce', 'title' => 'Think beyond the code.', 'description' => 'Running a business taught me how technology, people, brands and execution belong together.', 'image' => 'proof-airasia-cellmaxx-tarmac', 'caption' => 'CellMaxx aircraft livery · 2017', 'url' => route('story').'#business', 'link' => 'The business story'],
        ['id' => 'sharing', 'time' => 'Sharing / Learning', 'title' => 'Pass it on.', 'description' => 'Teaching makes me a better learner. The point is to leave people with something they can apply.', 'image' => 'talk-matrade-celik-ai-2026-08', 'caption' => 'MATRADE · AI literacy sessions', 'url' => route('speaking'), 'link' => 'Explore speaking'],
        ['id' => 'impact', 'time' => 'Now / Looking forward', 'title' => 'Create something useful.', 'description' => 'Across all these different worlds, the purpose is the same: make things that matter to people.', 'image' => 'profile-bluevest', 'caption' => 'Saiffil Fariz', 'url' => route('work').'#enquire', 'link' => 'Start a conversation'],
    ];
@endphp

<section class="editorial-journey" id="journey" aria-labelledby="journey-title" data-editorial-journey>
    <div class="wrap editorial-journey__layout">
        <div class="editorial-journey__index">
            <p class="label">The journey / 01—05</p>
            <h2 id="journey-title">A lifetime of<br><em>making.</em></h2>
            <p class="body">Five chapters. One continuous thread of curiosity, work and learning.</p>
            <nav class="editorial-journey__nav" aria-label="Journey chapters">
                @foreach ($chapters as $chapter)
                    <a href="#journey-{{ $chapter['id'] }}" @if ($loop->first) aria-current="location" @endif><span>0{{ $loop->iteration }}</span>{{ $chapter['title'] }}</a>
                @endforeach
            </nav>
            <figure class="editorial-journey__art">
                <x-photo name="editorial-continuous-thread" alt="" sizes="(max-width: 720px) 100vw, 280px" />
                <figcaption class="caption">The continuous thread · illustration</figcaption>
            </figure>
        </div>
        <div class="editorial-journey__chapters">
            @foreach ($chapters as $chapter)
                <article id="journey-{{ $chapter['id'] }}" class="journey-chapter" data-journey-chapter>
                    <figure class="journey-chapter__media" @if ($chapter['id'] === 'impact') data-portrait @endif>
                        @if (isset($chapter['image']))
                            <x-photo :name="$chapter['image']" alt="" sizes="(max-width: 720px) 100vw, 42vw" />
                        @else
                            <img src="{{ asset($chapter['src']) }}" alt="" width="1200" height="850" loading="lazy" decoding="async">
                        @endif
                        <figcaption>{{ $chapter['caption'] }}</figcaption>
                    </figure>
                    <div class="journey-chapter__copy">
                        <p class="label">{{ $chapter['time'] }}</p>
                        <h3>{{ $chapter['title'] }}</h3>
                        <p>{{ $chapter['description'] }}</p>
                        <a class="link" href="{{ $chapter['url'] }}">{{ $chapter['link'] }} <span aria-hidden="true">↗</span></a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
