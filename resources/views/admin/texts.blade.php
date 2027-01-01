@extends('admin.layout', ['title' => 'Textes'])

@php
    $inputClass = 'w-full rounded-2xl border border-line bg-white px-3 py-2 text-sm font-normal';
    $languages = ['fr' => 'Français', 'en' => 'Anglais', 'ja' => 'Japonais'];
@endphp

@section('content')
    <a href="{{ route('admin.index') }}" class="text-sm font-bold text-muted hover:text-ink">← Retour</a>
    <h1 class="display-font mt-2 text-4xl font-extrabold text-ink">Textes</h1>
    <p class="mt-2 text-muted">Tous les textes fixes du site (pages, pages légales, titres et descriptions pour les moteurs de recherche), dans les trois langues.</p>
    <p class="mt-2 rounded-2xl bg-sun-soft px-4 py-3 text-sm text-ink">Les textes marqués « Attention » contiennent du HTML (&lt;…&gt;) ou des paramètres comme <code>:email</code> : garde-les tels quels dans chaque langue.</p>

    @if (session('status'))
        <p role="status" class="mt-6 rounded-2xl bg-mint-soft px-4 py-3 text-sm font-bold text-ink">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-2xl bg-peach-soft px-4 py-3 text-sm text-ink">
            <p class="font-bold">Le formulaire contient des erreurs :</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <label class="mt-6 flex flex-col gap-2 text-sm font-bold text-ink">
        Rechercher un texte
        <input type="search" id="text-search" autocomplete="off" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
    </label>

    <form method="POST" action="{{ route('admin.texts.update') }}" class="mt-6">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-4">
            @foreach ($keys as $index => $key)
                <fieldset data-row data-search="{{ mb_strtolower($current['fr'][$key].' '.($current['en'][$key] ?? '').' '.($current['ja'][$key] ?? '')) }}" class="tile bg-white">
                    @if (str_contains($key, '<') || preg_match('/:[a-z]+/i', $key))
                        <p class="mb-3 text-xs font-bold text-accent">Attention : contient du HTML ou des paramètres à conserver.</p>
                    @endif
                    <div class="grid gap-3 lg:grid-cols-3">
                        @foreach ($languages as $locale => $language)
                            <label class="flex flex-col gap-1 text-xs font-bold text-ink">
                                {{ $language }}
                                <textarea name="texts[{{ $locale }}][{{ $index }}]" rows="3" class="{{ $inputClass }}">{{ old("texts.$locale.$index", $current[$locale][$key] ?? '') }}</textarea>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary">Enregistrer</button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.texts.reset') }}" class="mt-10 border-t border-line pt-6" onsubmit="return confirm('Rétablir les textes d’origine ? Toutes tes modifications de textes seront perdues.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm font-bold text-muted underline hover:text-ink">Rétablir les textes d’origine</button>
    </form>

    <script>
        (function () {
            var rows = document.querySelectorAll('[data-row]');

            document.getElementById('text-search').addEventListener('input', function (event) {
                var query = event.target.value.trim().toLowerCase();
                rows.forEach(function (row) {
                    row.style.display = query !== '' && row.dataset.search.indexOf(query) === -1 ? 'none' : '';
                });
            });
        })();
    </script>
@endsection
