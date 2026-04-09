@extends('layouts.index')
@section('title', 'Détail Société - ' . ($societe->nom ?? ''))

@section('toolbar')
    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
        <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
            Détail - {{ $societe->nom ?? 'Nom Société' }}
        </h1>
    </div>
@endsection

@section('content')
    <div class="card">
        <div class="card-header border-0 pt-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i>
                    Retour
                </a>
            </div>
            <div class="card-title">
                <div class="d-flex align-items-center gap-3">
                    @if($societe->logo)
                        <img src="{{ asset('storage/' . $societe->logo) }}" alt="Logo {{ $societe->nom }}" class="rounded"
                            width="50">
                    @endif
                    <div class="d-flex flex-column">
                        <span class="fw-bold fs-4">{{ $societe->nom ?? 'Nom de la société' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-9 pt-5">

            <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                <div class="text-gray-500">Nom</div>
                <div class="ms-auto">
                    <span class="badge badge-light-info fw-bold">
                        {{ $societe->nom ?? '-' }}
                    </span>
                </div>
            </div>

            <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                <div class="text-gray-500">Adresse</div>
                <div class="ms-auto text-gray-700">
                    {{ $societe->adresse ?? '-' }}
                </div>
            </div>

            <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                <div class="text-gray-500">Téléphone</div>
                <div class="ms-auto text-gray-700">
                    {{ $societe->telephone ?? '-' }}
                </div>
            </div>

            <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                <div class="text-gray-500">Email</div>
                <div class="ms-auto text-gray-700">
                    {{ $societe->email ?? '-' }}
                </div>
            </div>

            <div class="d-flex fs-6 fw-semibold align-items-center">
                <div class="text-gray-500">Nombre de personnels</div>
                <div class="ms-auto">
                    <span class="badge badge-light-primary fw-bold">
                        {{ $users->total() ?? $societe->users->count() }}
                    </span>
                </div>
            </div>

        </div>
    </div>
    @include('pages.admin.societes.details.datapart')
@endsection