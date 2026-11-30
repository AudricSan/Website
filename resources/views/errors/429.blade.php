@php($title = 'Erreur 429 — Trop de requêtes | Audric Rosier')

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="429"
        title="Trop de requêtes"
        message="On y va un peu trop vite. Laissez souffler le serveur une petite minute, puis réessayez."
        mascot="/images/mascot/errors/http-429.svg"
        mascot-alt="Tanuki submergé de demandes"
        tone="bg-peach-soft"
    />
@endsection
