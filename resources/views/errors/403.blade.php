@php($title = __('Erreur 403 — Accès interdit | Audric Rosier'))

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="403"
        :title="__('Accès interdit')"
        :message="__('Cette porte est fermée. Vous n’avez pas les clés pour entrer ici.')"
        mascot="/images/mascot/errors/http-403.svg"
        :mascot-alt="__('Tanuki bloqué par une barrière')"
        tone="bg-peach-soft"
    />
@endsection
