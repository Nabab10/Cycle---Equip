@extends('layouts.index')

@section('title')
    Gestion du cycle de vie des appareils - Plateforme interne
@endsection

@section('toolbar')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <!-- Bouton Retour -->
        <a href="{{ route('home') }}" class="btn btn-primary btn-sm me-3 mb-2">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
        <!-- Titre de la page -->
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1 flex-grow-1 flex-wrap">
            Fiche technique
            <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
            <small class="text-muted fs-7 fw-bold my-1 ms-1 text-truncate"
                style="max-width:300px;">{{ $appareil->nom }}</small>
        </h1>
    </div>
@endsection

@section('content')
    @include('pages.fiches.datapart.details_appareils')
    @include('pages.fiches.datapart.action')
@endsection