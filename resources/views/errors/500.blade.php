@php($title = __('Erreur 500 — Erreur serveur | Audric Rosier'))

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="500"
        :title="__('Erreur serveur')"
        :message="__('Quelque chose a cassé derrière le rideau. Je regarde ça et je répare au plus vite.')"
        mascot="/images/mascot/errors/http-500.svg"
        :mascot-alt="__('Kitsune devant un serveur en panne')"
        tone="bg-mint-soft"
    />
@endsection
