@extends('layouts.app')

@section('content')
    <section class="container-site section-site">
        <div class="reveal flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-3xl">
                <p class="eyebrow">Contact</p>
                <h1 class="display-font mt-4 text-5xl font-extrabold text-ink sm:text-7xl">Parlons de <span class="text-accent">votre projet.</span></h1>
                <p class="mt-6 max-w-2xl text-lg text-muted">Un site à créer, une interface à repenser, une collaboration à discuter ? Écrivez-moi.</p>
            </div>
            <img src="/images/mascot/tanuki-reflechit.svg" alt="" aria-hidden="true" class="w-28 shrink-0 sm:w-36" loading="lazy" decoding="async">
        </div>

        <div class="mt-12 grid gap-4 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-4">
                <div class="tile reveal bg-peach-soft">
                    <p class="eyebrow">Email</p>
                    <a href="mailto:audricrosier@gmail.com" class="mt-3 block text-lg font-bold text-ink hover:text-accent transition">audricrosier@gmail.com</a>
                </div>
                <div class="tile reveal bg-mint-soft">
                    <p class="eyebrow">Téléphone</p>
                    <a href="tel:+32485836132" class="mt-3 block text-lg font-bold text-ink hover:text-accent transition">+32 4 85 83 61 32</a>
                </div>
                <div class="tile reveal bg-sky-soft">
                    <p class="eyebrow">Réseaux</p>
                    <ul class="mt-4 space-y-3 text-sm font-bold">
                        <li><a href="https://www.linkedin.com/in/audricrosier/" target="_blank" rel="noopener noreferrer" class="text-ink hover:text-accent transition">LinkedIn</a></li>
                        <li><a href="https://github.com/AudricSan" target="_blank" rel="noopener noreferrer" class="text-ink hover:text-accent transition">GitHub</a></li>
                        <li><a href="https://www.instagram.com/audric_san/" target="_blank" rel="noopener noreferrer" class="text-ink hover:text-accent transition">Instagram</a></li>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-8">
                @if (session('status'))
                    <p class="reveal mb-4 rounded-2xl border border-mint/40 bg-mint-soft px-5 py-4 text-sm font-bold text-ink" role="status">{{ session('status') }}</p>
                @endif

                @if ($errors->any())
                    <div id="form-errors" tabindex="-1" class="reveal mb-4 rounded-2xl border border-accent/30 bg-peach-soft px-5 py-4 text-sm font-bold text-ink" role="alert">
                        Merci de corriger les champs indiqués ci-dessous.
                    </div>
                    <script>document.getElementById('form-errors')?.focus();</script>
                @endif

                @if (config('site.static'))
                    <form id="contact-form" data-mailto="{{ config('site.contact_email') }}" class="tile reveal space-y-5">
                @else
                    <form action="{{ route('contact.submit') }}" method="POST" class="tile reveal space-y-5">
                        @csrf
                @endif
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-bold text-ink">Nom</label>
                            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}" class="field-input" placeholder="Votre nom…" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                            @error('name') <p id="name-error" class="mt-2 text-sm font-bold text-accent" role="alert">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-sm font-bold text-ink">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" spellcheck="false" required value="{{ old('email') }}" class="field-input" placeholder="vous@exemple.com…" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email') <p id="email-error" class="mt-2 text-sm font-bold text-accent" role="alert">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="subject" class="mb-2 block text-sm font-bold text-ink">Sujet</label>
                        <input id="subject" name="subject" type="text" autocomplete="off" required value="{{ old('subject') }}" class="field-input" placeholder="Le sujet de votre message…" @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                        @error('subject') <p id="subject-error" class="mt-2 text-sm font-bold text-accent" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message" class="mb-2 block text-sm font-bold text-ink">Message</label>
                        <textarea id="message" name="message" rows="6" autocomplete="off" required class="field-input resize-y" placeholder="Décrivez votre projet…" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                        @error('message') <p id="message-error" class="mt-2 text-sm font-bold text-accent" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary">Envoyer le message</button>
                    @if (config('site.static'))
                        <p class="text-sm text-muted">Le bouton ouvre votre messagerie avec le message prérempli.</p>
                    @endif
                </form>
                @if (config('site.static'))
                    <script>
                        document.getElementById('contact-form')?.addEventListener('submit', (event) => {
                            event.preventDefault();
                            const form = event.currentTarget;
                            const value = (name) => form.elements[name].value.trim();
                            const body = `${value('message')}\n\n${value('name')} <${value('email')}>`;
                            window.location.href = `mailto:${form.dataset.mailto}`
                                + `?subject=${encodeURIComponent(value('subject'))}`
                                + `&body=${encodeURIComponent(body)}`;
                        });
                    </script>
                @endif
            </div>
        </div>
    </section>
@endsection
