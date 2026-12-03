@extends('admin.layout', ['title' => 'Connexion'])

@section('content')
    <div class="mx-auto max-w-md">
        <h1 class="display-font text-4xl font-extrabold text-ink">Connexion</h1>
        <p class="mt-2 text-muted">Espace réservé à la modification du contenu du site.</p>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="tile mt-8 flex flex-col gap-5 bg-white">
            @csrf
            @error('user')
                <p role="alert" class="rounded-2xl bg-peach-soft px-4 py-3 text-sm font-bold text-ink">{{ $message }}</p>
            @enderror
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Identifiant
                <input type="text" name="user" value="{{ old('user') }}" required autofocus autocomplete="username" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
            </label>
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Mot de passe
                <input type="password" name="password" required autocomplete="current-password" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
            </label>
            <button type="submit" class="btn-primary">Se connecter</button>
        </form>
    </div>
@endsection
