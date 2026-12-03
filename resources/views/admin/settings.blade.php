@extends('admin.layout', ['title' => 'Paramètres'])

@section('content')
    <div class="mx-auto max-w-md">
        <a href="{{ route('admin.index') }}" class="text-sm font-bold text-muted hover:text-ink">← Retour</a>
        <h1 class="display-font mt-2 text-4xl font-extrabold text-ink">Paramètres</h1>
        <p class="mt-2 text-muted">Changer l'identifiant et le mot de passe de l'administration.</p>

        @if ($usesDefaults)
            <p role="alert" class="mt-6 rounded-2xl bg-peach-soft px-4 py-3 text-sm font-bold text-ink">Les identifiants de test (admin / admin) sont actifs : choisissez un vrai mot de passe.</p>
        @endif
        @if (session('status'))
            <p role="status" class="mt-6 rounded-2xl bg-white px-4 py-3 text-sm font-bold text-ink">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" class="tile mt-8 flex flex-col gap-5 bg-white">
            @csrf
            @method('PUT')
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Mot de passe actuel
                <input type="password" name="current_password" required autocomplete="current-password" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
                @error('current_password') <span role="alert" class="font-normal text-ink">{{ $message }}</span> @enderror
            </label>
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Identifiant
                <input type="text" name="user" value="{{ old('user', $user) }}" required autocomplete="username" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
                @error('user') <span role="alert" class="font-normal text-ink">{{ $message }}</span> @enderror
            </label>
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Nouveau mot de passe (10 caractères minimum)
                <input type="password" name="password" required minlength="10" autocomplete="new-password" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
                @error('password') <span role="alert" class="font-normal text-ink">{{ $message }}</span> @enderror
            </label>
            <label class="flex flex-col gap-2 text-sm font-bold text-ink">
                Confirmer le nouveau mot de passe
                <input type="password" name="password_confirmation" required minlength="10" autocomplete="new-password" class="rounded-2xl border border-line bg-white px-4 py-3 font-normal">
            </label>
            <button type="submit" class="btn-primary">Enregistrer</button>
        </form>
    </div>
@endsection
