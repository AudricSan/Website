@php($title = __('Erreur 404 — Page introuvable | Audric Rosier'))

@extends('layouts.app')

@section('content')
    <x-error-panel
        code="404"
        :title="__('Page introuvable')"
        :message="__('Cette page s’est perdue dans un pli du carnet. Elle n’existe pas, ou n’existe plus.')"
        mascot="/images/mascot/errors/http-404.svg"
        :mascot-alt="__('Tanuki cherchant une page avec une loupe')"
        tone="bg-sun-soft"
    />
@endsection
