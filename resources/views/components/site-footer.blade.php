<footer class="container-site pb-10">
    <div class="tile flex flex-col gap-8 bg-ink text-white sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="display-font text-3xl font-extrabold">Audric Rosier<span class="text-sun">.</span></p>
            <p class="mt-3 max-w-md text-sm text-white/70">Développeur web & designer graphique. Installé au Japon, je travaille en français, en anglais et en japonais.</p>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-bold text-white/80">
            <a href="{{ route('projets') }}" class="hover:text-sun transition">Projets</a>
            <a href="{{ route('technologie') }}" class="hover:text-sun transition">Technologie</a>
            <a href="{{ route('experience') }}" class="hover:text-sun transition">Expérience</a>
            <a href="{{ route('contact') }}" class="hover:text-sun transition">Contact</a>
            <a href="mailto:{{ config('site.contact_email') }}" class="hover:text-sun transition">Email</a>
            @foreach (['LinkedIn', 'GitHub'] as $label)
                <a href="{{ config('site.profiles.'.$label) }}" target="_blank" rel="noopener noreferrer" class="hover:text-sun transition">{{ $label }}<span class="sr-only"> (nouvel onglet)</span></a>
            @endforeach
        </div>
    </div>
</footer>
