@extends('admin.layout', ['title' => 'Coordonnées'])

@php
    $inputClass = 'rounded-2xl border border-line bg-white px-4 py-3 font-normal';
@endphp

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('admin.index') }}" class="text-sm font-bold text-muted hover:text-ink">← Retour</a>
        <h1 class="display-font mt-2 text-4xl font-extrabold text-ink">Coordonnées</h1>
        <p class="mt-2 text-muted">Adresse de réception des messages et profils affichés sur le site. Un profil laissé vide est retiré.</p>

        @if (session('status'))
            <p role="status" class="mt-6 rounded-2xl bg-mint-soft px-4 py-3 text-sm font-bold text-ink">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.site.update') }}" class="tile mt-8 flex flex-col gap-5 bg-white">
            @csrf
            @method('PUT')
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Adresse e-mail de contact *
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="{{ $inputClass }}">
                @error('email') <span role="alert" class="font-normal text-ink">{{ $message }}</span> @enderror
            </label>
            @foreach ($profiles as $name => $url)
                <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                    {{ $name }} (adresse du profil)
                    <input type="url" name="profiles[{{ $name }}]" value="{{ old("profiles.$name", $url) }}" class="{{ $inputClass }}">
                    @error("profiles.$name") <span role="alert" class="font-normal text-ink">{{ $message }}</span> @enderror
                </label>
            @endforeach
            <button type="submit" class="btn-primary">Enregistrer</button>
        </form>

        <form method="POST" action="{{ route('admin.site.reset') }}" class="mt-10 border-t border-line pt-6" onsubmit="return confirm('Rétablir les valeurs d’origine ? Tes modifications seront perdues.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-bold text-muted underline hover:text-ink">Rétablir les valeurs d’origine</button>
        </form>
    </div>
@endsection
