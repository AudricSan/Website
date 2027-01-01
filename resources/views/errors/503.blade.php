@php($title = __('Erreur 503 — Service indisponible | Audric Rosier'))

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="503"
        :title="__('Service indisponible')"
        :message="__('Le site est en réparation. Revenez dans quelques instants, tout sera rentré dans l’ordre.')"
        mascot="/images/mascot/errors/http-503.svg"
        :mascot-alt="__('Tanuki en tenue de maintenance')"
        tone="bg-sun-soft"
    />
@endsection
