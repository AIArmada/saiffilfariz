@props(['post', 'sizes' => '100vw', 'eager' => false])

@php
    $image = $post->image;
    $isDocumented = is_string($image) && \Illuminate\Support\Str::startsWith($image, [
        'profile-', 'proof-', 'talk-', 'poster-', 'story-saiffil-whizkid-',
    ]) && preg_match('/\A[a-z0-9-]+\z/', $image) && count(glob(public_path('assets/img/opt/'.$image.'-*.webp'))) > 0;
@endphp

@if ($isDocumented)
    <x-photo :name="$image" alt="" :sizes="$sizes" :eager="$eager" />
@else
    <div class="post-cover" data-topic="{{ $post->pillar }}" aria-hidden="true">
        <span class="post-cover__mark">{{ $post->format }} / FIELD NOTES</span>
        <span class="post-cover__graphic"><img src="{{ asset('images/identity/topic-'.$post->pillar.'.svg') }}" width="800" height="560" alt="" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" @if ($eager) fetchpriority="high" @endif></span>
        <span class="post-cover__topic">{{ $post->pillarName() }}<span>.</span></span>
        <span class="post-cover__index">{{ $post->dateLabel() }} · {{ $post->reading_time }} min</span>
    </div>
@endif
