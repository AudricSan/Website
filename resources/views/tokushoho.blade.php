@extends('layouts.app')

@section('content')
    <x-legal-page :heading="__('Mentions commerciales (特定商取引法に基づく表記)')">
        <dl class="divide-y divide-line">
            @foreach ([
                __('Vendeur') => 'Audric Rosier',
                __('Responsable') => 'Audric Rosier',
                __('Adresse') => __('Communiquée sans délai sur demande par e-mail.'),
                __('Téléphone') => __('Communiqué sans délai sur demande par e-mail.'),
                __('E-mail') => config('site.contact_email'),
                __('Prix') => __('Affiché sur la page Applications ou dans le devis, taxes comprises.'),
                __('Frais supplémentaires') => __('Frais de connexion à Internet, à votre charge.'),
                __('Moyen de paiement') => __('Carte bancaire, via Stripe.'),
                __('Moment du paiement') => __('À la commande ; pour une prestation sur mesure, selon le devis.'),
                __('Mise à disposition') => __('Dès la confirmation du paiement ; pour une prestation sur mesure, selon le devis.'),
                __('Annulation et remboursement') => __('Remboursement sur demande dans les 14 jours qui suivent le paiement. Abonnement résiliable à tout moment, effectif à la fin de la période payée.'),
                __('Environnement requis') => __('Un navigateur web récent.'),
            ] as $label => $value)
                <div class="grid gap-1 py-4 sm:grid-cols-3 sm:gap-4">
                    <dt class="font-bold text-ink">{{ $label }}</dt>
                    <dd class="text-muted sm:col-span-2">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </x-legal-page>
@endsection
