@php($title = 'Erreur 419 — Page expirée | Audric Rosier')

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="419"
        title="Page expirée"
        message="Votre session s’est éteinte pendant votre absence. Rechargez la page et reprenez là où vous étiez."
        mascot="/images/mascot/errors/http-419.svg"
        mascot-alt="Tanuki attendant avec une horloge"
        tone="bg-sky-soft"
    />
@endsection
