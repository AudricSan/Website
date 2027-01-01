@extends('layouts.app')

@section('content')
    <x-legal-page :heading="__('Conditions de vente et remboursement')" :sections="[
        [__('Vendeur'), __('Audric Rosier, particulier résidant au Japon, sans société. Contact : :email.', ['email' => config('site.contact_email')])],
        [__('Ce qui est vendu'), __('Des options payantes pour mes applications, présentées sur la page Applications, et des prestations de développement sur devis.')],
        [__('Prix et paiement'), __('Le prix est affiché avant le paiement, sur la page Applications ou dans le devis. Le paiement se fait par carte bancaire via Stripe.')],
        [__('Accès au service'), __('Une option est activée sur votre compte dès que le paiement est confirmé. Une prestation sur mesure est livrée selon le calendrier du devis.')],
        [__('Abonnement et résiliation'), __('Un abonnement se renouvelle à chaque période. Vous pouvez le résilier à tout moment par e-mail ou depuis l’application ; il s’arrête à la fin de la période déjà payée.')],
        'remboursement' => [__('Remboursement'), __('Vous pouvez demander le remboursement d’un paiement d’option dans les 14 jours qui le suivent, sans justification, par e-mail. Le montant est reversé sur la carte utilisée. Pour une prestation sur mesure, les conditions de remboursement sont fixées dans le devis.')],
    ]" />
@endsection
