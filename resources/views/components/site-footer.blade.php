<footer class="container-site pb-10">
    <div class="tile flex flex-col gap-8 bg-ink text-white sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="display-font text-3xl font-extrabold">Audric Rosier<span class="text-sun">.</span></p>
            <p class="mt-3 max-w-md text-sm text-white/70">Développeur web & designer graphique. Des interfaces vivantes, précises, et construites avec soin.</p>
        </div>
        <div class="flex flex-wrap gap-x-6 gap-y-3 text-sm font-bold text-white/80">
            <a href="{{ route('projets') }}" class="hover:text-sun transition">Projets</a>
            <a href="{{ route('technologie') }}" class="hover:text-sun transition">Technologie</a>
            <a href="{{ route('experience') }}" class="hover:text-sun transition">Expérience</a>
            <a href="{{ route('contact') }}" class="hover:text-sun transition">Contact</a>
        </div>
    </div>
</footer>
