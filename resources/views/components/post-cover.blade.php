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
        <span class="post-cover__mark">SF / {{ $post->format }}</span>
        <span class="post-cover__topic">{{ $post->pillarName() }}<span>.</span></span>
        <span class="post-cover__index">Ideas &amp; field notes</span>
    </div>
@endif
