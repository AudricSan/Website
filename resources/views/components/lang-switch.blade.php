@props(['alternates'])

@php
    $codes = array_keys(\App\Support\Locale::LOCALES);
    $activeIndex = array_search(app()->getLocale(), $codes, true) ?: 0;
@endphp

<div {{ $attributes->merge(['class' => 'lang-switch relative grid grid-cols-3 rounded-full border border-line bg-white p-1']) }} role="group" aria-label="{{ __('Choisir la langue') }}" style="--lang-index: {{ $activeIndex }}">
    <span class="lang-switch-pill" aria-hidden="true"></span>
    @foreach (\App\Support\Locale::LOCALES as $code => $name)
        <a href="{{ $alternates[$code] }}" hreflang="{{ $code }}" lang="{{ $code }}" data-lang-index="{{ $loop->index }}"
           class="relative z-10 rounded-full px-2.5 py-1 text-center text-xs font-bold uppercase transition-colors {{ $loop->index === $activeIndex ? 'text-white' : 'text-muted hover:text-ink' }}"
           title="{{ $name }}"
           @if ($loop->index === $activeIndex) aria-current="true" @endif>
            <span aria-hidden="true">{{ $code }}</span><span class="sr-only">{{ $name }}</span>
        </a>
    @endforeach
</div>
