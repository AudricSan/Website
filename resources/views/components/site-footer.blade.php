<footer class="container-site pb-10">
    <div class="tile flex flex-col gap-8 bg-ink text-white sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="display-font text-3xl font-extrabold">Audric Rosier<span class="text-sun">.</span></p>
            <p class="mt-3 max-w-md text-sm text-white/70">{{ __('Développeur web & designer graphique. Installé au Japon, je travaille en français, en anglais et en japonais.') }}</p>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-bold text-white/80">
            <a href="{{ \App\Support\Locale::route('projets') }}" class="hover:text-sun transition">{{ __('Projets') }}</a>
            <a href="{{ \App\Support\Locale::route('technologie') }}" class="hover:text-sun transition">{{ __('Technologie') }}</a>
            <a href="{{ \App\Support\Locale::route('experience') }}" class="hover:text-sun transition">{{ __('Expérience') }}</a>
            <a href="{{ \App\Support\Locale::route('apps') }}" class="hover:text-sun transition">{{ __('Apps') }}</a>
            <a href="{{ \App\Support\Locale::route('contact') }}" class="hover:text-sun transition">{{ __('Contact') }}</a>
            <a href="mailto:{{ config('site.contact_email') }}" class="hover:text-sun transition">{{ __('Email') }}</a>
            @foreach (['LinkedIn', 'GitHub'] as $label)
                <a href="{{ config('site.profiles.'.$label) }}" target="_blank" rel="noopener noreferrer" class="hover:text-sun transition">{{ $label }}<span class="sr-only"> {{ __('(nouvel onglet)') }}</span></a>
            @endforeach
            @foreach (['conditions' => __('Conditions de vente'), 'confidentialite' => __('Confidentialité'), 'tokushoho' => __('特定商取引法')] as $route => $label)
                <a href="{{ \App\Support\Locale::route($route) }}" class="font-normal text-white/60 hover:text-sun transition">{{ $label }}</a>
            @endforeach
        </div>
    </div>
</footer>
