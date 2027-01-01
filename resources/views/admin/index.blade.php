@extends('admin.layout', ['title' => 'Tableau de bord'])

@section('content')
    <h1 class="display-font text-4xl font-extrabold text-ink">Que veux-tu modifier ?</h1>
    <p class="mt-2 text-muted">Chaque rubrique correspond à une page du site. Les changements sont visibles tout de suite sur ce serveur ; le site GitHub Pages n’est pas concerné.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        @foreach ($sections as $key => $section)
            <a href="{{ route('admin.edit', $key) }}" class="tile bg-white transition hover:-translate-y-0.5">
                <h2 class="display-font text-2xl font-extrabold text-ink">{{ $section['label'] }}</h2>
                <p class="mt-2 text-sm text-muted">{{ count(\App\Support\PortfolioData::get($key)) }} élément(s)</p>
            </a>
        @endforeach
        <a href="{{ route('admin.site') }}" class="tile bg-white transition hover:-translate-y-0.5">
            <h2 class="display-font text-2xl font-extrabold text-ink">Coordonnées</h2>
            <p class="mt-2 text-sm text-muted">E-mail de contact et profils</p>
        </a>
        <a href="{{ route('admin.texts') }}" class="tile bg-white transition hover:-translate-y-0.5">
            <h2 class="display-font text-2xl font-extrabold text-ink">Textes</h2>
            <p class="mt-2 text-sm text-muted">Tous les textes fixes, en 3 langues</p>
        </a>
    </div>
@endsection
