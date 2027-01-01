@props(['heading', 'sections' => []])

<section class="container-site section-site">
    <div class="reveal max-w-3xl">
        <p class="eyebrow">{{ __('Informations légales') }}</p>
        <h1 class="display-font mt-4 text-4xl font-extrabold text-ink sm:text-6xl">{{ $heading }}</h1>
        <p class="mt-6 text-sm text-muted">{{ __('Dernière mise à jour : 1er janvier 2027') }}</p>
    </div>

    <div class="tile reveal mt-10 max-w-3xl">
        @foreach ($sections as $id => $section)
            <h2 @if (is_string($id)) id="{{ $id }}" @endif class="display-font text-2xl font-extrabold text-ink {{ $loop->first ? '' : 'mt-8' }}">{{ $section[0] }}</h2>
            <p class="mt-3 leading-relaxed text-muted">{{ $section[1] }}</p>
        @endforeach
        {{ $slot }}
    </div>
</section>
