@extends('layouts.app')

@section('content')
    <x-legal-page :heading="__('Confidentialité')" :sections="[
        [__('Responsable'), __('Audric Rosier, particulier résidant au Japon. Contact : :email.', ['email' => config('site.contact_email')])],
        [__('Ce site'), __('Ce site ne dépose aucun cookie et n’utilise aucun outil de mesure d’audience. Le formulaire de contact ouvre votre messagerie : je reçois seulement l’e-mail que vous m’envoyez.')],
        [__('Les applications'), __('Une application ne conserve que les données nécessaires à son fonctionnement, comme votre nom, votre e-mail et ce que vous y saisissez. Ces données ne sont ni vendues ni partagées.')],
        [__('Paiements'), __('Stripe traite les paiements et les données de carte selon sa propre politique de confidentialité (stripe.com/privacy). Je ne vois ni ne conserve vos numéros de carte.')],
        [__('Vos droits'), __('Vous pouvez demander à consulter, corriger ou supprimer vos données par e-mail. Je réponds sous 30 jours.')],
    ]" />
@endsection
