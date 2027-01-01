@php($title = __('Erreur 419 — Page expirée | Audric Rosier'))

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="419"
        :title="__('Page expirée')"
        :message="__('Votre session s’est éteinte pendant votre absence. Rechargez la page et reprenez là où vous étiez.')"
        mascot="/images/mascot/errors/http-419.svg"
        :mascot-alt="__('Tanuki attendant avec une horloge')"
        tone="bg-sky-soft"
    />
@endsection
