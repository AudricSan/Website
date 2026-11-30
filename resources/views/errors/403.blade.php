@php($title = 'Erreur 403 — Accès interdit | Audric Rosier')

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="403"
        title="Accès interdit"
        message="Cette porte est fermée. Vous n’avez pas les clés pour entrer ici."
        mascot="/images/mascot/errors/http-403.svg"
        mascot-alt="Tanuki bloqué par une barrière"
        tone="bg-peach-soft"
    />
@endsection
