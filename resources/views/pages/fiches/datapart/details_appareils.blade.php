@php
    $formatDate = function ($date) {
        return $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '-';
    };
@endphp

<div class="row gx-6 gx-xl-9">
    <div class="col-lg-6">
        <div class="card card-flush h-lg-100">
            <div class="card-header mt-6">
                <div class="card-title flex-column">
                    <h3 class="fw-bold mb-1">Informations générales</h3>
                    <div class="fs-6 fw-semibold text-gray-500">Détails de l'appareil</div>
                </div>
                <div class="card-toolbar">
                    <button type="button" id="downloadFicheBtn" class="btn btn-danger btn-sm">
                        <span class="indicator-label">
                            <i class="bi bi-download me-1"></i>
                            Télécharger
                        </span>

                        <span class="indicator-progress" style="display:none;">
                            Chargement...
                            <span class="spinner-border spinner-border-sm ms-2"></span>
                        </span>
                    </button>

                    <input type="hidden" id="download_url"
                        value="{{ route('fiche.download', ['id' => $appareil->id]) }}">
                </div>
            </div>
            <div class="card-body p-9 pt-5">
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Nom</div>
                    <div class="ms-auto">
                        <span class="badge badge-light-info fw-bold">{{ $appareil->nom ?? '-' }}</span>
                    </div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Marque / Modèle</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->marque ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Type d'équipement</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->type ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Numero de série</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->numero_serie ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Code équipement</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->code_equipement ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Désignation</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->designation ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Domaine de mesure</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->domaine_mesure ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Plage de mesure</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->plage_mesure ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Fournisseur</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->fournisseur ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Bon de commande / Facture</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->bon_commande ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Laboratoire</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->laboratoire ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">N certificat</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->certificat_numero ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Date certificat</div>
                    <div class="ms-auto text-gray-700">{{ $formatDate($appareil->date_certificat) }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Périodicite (mois)</div>
                    <div class="ms-auto text-gray-700">{{ $appareil->periodicite ?? '-' }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center mb-3">
                    <div class="text-gray-500">Date réception</div>
                    <div class="ms-auto text-gray-700">{{ $formatDate($appareil->date_reception) }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center">
                    <div class="text-gray-500">Date mise en service</div>
                    <div class="ms-auto text-gray-700">{{ $formatDate($appareil->date_mise_service) }}</div>
                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center">
                    <div class="text-gray-500">Guide d'utilisation</div>
                    <div class="ms-auto text-gray-700">
                        @if($appareil->guides && $appareil->guides->count())
                            @foreach($appareil->guides as $guide)
                                <div class="d-flex align-items-center mb-2">

                                    <!-- Bouton Télécharger -->
                                    <a href="{{ asset('storage/' . $guide->file_path) }}" download
                                        class="btn btn-danger btn-sm d-inline-flex align-items-center gap-2"
                                        title="Télécharger">

                                        <i class="bi bi-download"></i>
                                        <span>Télécharger</span>

                                    </a>

                                </div>
                            @endforeach
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>

                </div>
                <div class="d-flex fs-6 fw-semibold align-items-center">
                    <div class="text-gray-500">État</div>

                    <div class="ms-auto">
                        @if($appareil->statut_info)
                            <span class="badge badge-light-success">Complet</span>
                        @else
                            <span class="badge badge-light-warning">Incomplet</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card card-flush h-lg-100">
            <div class="card-header mt-6">
                <div class="card-title flex-column">
                    <h3 class="fw-bold mb-1">Entreprise et photos</h3>
                    <div class="fs-6 fw-semibold text-gray-500">Structure rattachée à l'appareil</div>
                </div>
            </div>

            <div class="card-body p-9 pt-5">
                <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-6 p-6">
                    <div class="fw-semibold">
                        <div class="fs-6 text-gray-500">Structure</div>
                        <div class="fs-4 fw-bold text-gray-900">{{ $appareil->societe->nom ?? '-' }}</div>
                        <div class="fs-7 text-gray-700 mt-2">
                            Adresse: {{ $appareil->societe->adresse ?? 'Abomey-Calavi, Benin' }}
                        </div>
                    </div>
                </div>

                <div class="fw-bold fs-5 mb-3">Photos de l'équipement</div>
                @if(!empty($appareil->photos) && is_array($appareil->photos))
                    <div id="appareilCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($appareil->photos as $index => $photo)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $photo) }}" class="d-block w-100 rounded border"
                                        alt="Photo appareil" style="height:460px; object-fit:cover;">
                                </div>
                            @endforeach
                        </div>

                        @if(count($appareil->photos) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#appareilCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Précedent</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#appareilCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Suivant</span>
                            </button>

                            <div class="carousel-indicators mt-2">
                                @foreach($appareil->photos as $index => $photo)
                                    <button type="button" data-bs-target="#appareilCarousel" data-bs-slide-to="{{ $index }}"
                                        class="{{ $index === 0 ? 'active' : '' }}"
                                        aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-label="Photo {{ $index + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-muted">Photo non renseignée</div>
                @endif
            </div>
        </div>
    </div>
</div>