@extends('admin.layout', ['title' => $definition['label']])

@php
    $inputClass = 'rounded-2xl border border-line bg-white px-4 py-3 font-normal';
@endphp

@section('content')
    <a href="{{ route('admin.index') }}" class="text-sm font-bold text-muted hover:text-ink">← Retour</a>
    <h1 class="display-font mt-2 text-4xl font-extrabold text-ink">{{ $definition['label'] }}</h1>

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

    <form method="POST" action="{{ route('admin.update', $section) }}" class="mt-8">
        @csrf
        @method('PUT')

        <div id="rows" class="flex flex-col gap-4">
            @foreach ($items as $index => $item)
                @include('admin.row', ['index' => $index, 'item' => $item, 'definition' => $definition, 'inputClass' => $inputClass])
            @endforeach
        </div>

        <template id="row-template">
            @include('admin.row', ['index' => '__INDEX__', 'item' => [], 'definition' => $definition, 'inputClass' => $inputClass])
        </template>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="button" id="add-row" class="rounded-full border border-line bg-white px-5 py-3 text-sm font-bold text-ink hover:bg-bg">+ Ajouter {{ in_array(mb_substr($definition['singular'], 0, 1), ['a', 'e', 'é', 'i', 'o', 'u']) ? 'une' : 'un' }} {{ $definition['singular'] }}</button>
            <button type="submit" class="btn-primary">Enregistrer</button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.reset', $section) }}" class="mt-10 border-t border-line pt-6" onsubmit="return confirm('Rétablir les valeurs d’origine ? Tes modifications de cette rubrique seront perdues.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="text-sm font-bold text-muted underline hover:text-ink">Rétablir les valeurs d’origine</button>
    </form>

    <script>
        (function () {
            var rows = document.getElementById('rows');
            var template = document.getElementById('row-template');
            var next = rows.children.length + 1000;

            document.getElementById('add-row').addEventListener('click', function () {
                var html = template.innerHTML.split('__INDEX__').join(String(next++));
                rows.insertAdjacentHTML('beforeend', html);
                var inputs = rows.lastElementChild.querySelectorAll('input, textarea');
                if (inputs.length) { inputs[0].focus(); }
            });

            rows.addEventListener('click', function (event) {
                var button = event.target.closest('[data-remove-row]');
                if (button) { button.closest('[data-row]').remove(); }
            });
        })();
    </script>
@endsection
