@php($title = __('Erreur 429 — Trop de requêtes | Audric Rosier'))

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="429"
        :title="__('Trop de requêtes')"
        :message="__('On y va un peu trop vite. Laissez souffler le serveur une petite minute, puis réessayez.')"
        mascot="/images/mascot/errors/http-429.svg"
        :mascot-alt="__('Tanuki submergé de demandes')"
        tone="bg-peach-soft"
    />
@endsection
