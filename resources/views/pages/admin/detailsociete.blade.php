@extends('layouts.index')
@section('title', 'Détail Société')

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
        <div class="card-title">
            <div class="d-flex flex-column">
                <span class="fw-bold fs-4">{{ $societe->nom ?? 'Nom de la société' }}</span>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('pages.admin.index') }}" 
               class="btn btn-danger d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row g-6 mb-6">
            <!-- Informations principales -->
            <div class="col-md-6">
                <div class="p-4 bg-light rounded">
                    <div class="fw-bold mb-2">Informations</div>
                    <div class="text-gray-700 mb-2">
                        Nom : <span class="badge badge-light-info fw-bold">{{ $societe->nom ?? '---' }}</span>
                    </div>
                    <div class="text-gray-700 mt-2">
                        Adresse : <span class="fw-semibold">{{ $societe->adresse ?? '---' }}</span>
                    </div>
                    <div class="text-gray-700 mt-2">
                        Téléphone : <span class="fw-semibold">{{ $societe->telephone ?? '---' }}</span>
                    </div>
                </div>
            </div>

            <!-- Autres informations -->
            <div class="col-md-6">
                <div class="p-4 bg-light rounded">
                    <div class="fw-bold mb-2">Autres informations</div>
                    <div class="text-gray-700 mt-2">
                        Nombre d'utilisateurs :
                        <span class="badge badge-light-info fw-semibold">
                            {{ $societe->users->count() ?? 0 }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau des utilisateurs -->
<style>
    /* Centrer tout le texte dans le tableau et autoriser le retour à la ligne */
    #usersTable td,
    #usersTable th {
        text-align: center;
        vertical-align: middle;
        word-break: break-word;
        white-space: normal;
    }
</style>

<style>
    /* Centrer tout le texte dans le tableau et autoriser le retour à la ligne */
    #appareilsTableBody td,
    #appareilsTableBody th {
        text-align: center;
        vertical-align: middle;
        word-break: break-word;  /* permet de casser les mots longs si nécessaire */
        white-space: normal;     /* autorise le retour à la ligne */
    }
</style>

<div class="card">
    <!-- Titre du tableau -->
    <div class="card-header">
        <h3 class="card-title fw-bold">Liste des utilisateurs</h3>
    </div>

    <!-- Corps du tableau -->
    <div class="card-body">
        <table class="table align-middle table-row-dashed fs-6 gy-5">
            <thead>
                <tr style="font-weight: 600">
                    <th>Nom</th>
                    <th>Prénoms</th>
                    <th>E-mail</th>
                    <th>Poste</th>
                    <th class="fw-bold mb-2">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($societe->users as $user)
                    <tr>
                        <td>{{ $user->nom ?? '-' }}</td>
                        <td>{{ $user->prenom ?? '-' }}</td>
                        <td>{{ $user->email ?? '-' }}</td>
                        <td>{{ $user->poste ?? '-' }}</td>

                        <td>
                            <div class="d-flex flex-column align-items-center">
                                <!-- Boutons Actions -->
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-info"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalResetPassword"
                                            data-id="{{ $user->id }}"
                                            data-nom="{{ $user->nom }}">
                                        <i class="bi bi-eye me-1"></i> Réinitialiser
                                    </button>

                                    <button type="button" class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEditUser"
                                            data-id="{{ $user->id }}"
                                            data-nom="{{ $user->nom }}"
                                            data-prenom="{{ $user->prenom }}"
                                            data-email="{{ $user->email }}"
                                            data-poste="{{ $user->poste }}">
                                        <i class="bi bi-pencil-square me-1"></i> Modifier
                                    </button>

                                    <button type="button" class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDeleteUser"
                                            data-id="{{ $user->id }}"
                                            data-nom="{{ $user->nom }}">
                                        <i class="bi bi-trash me-1"></i> Supprimer
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Aucun utilisateur disponible
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



    </div>
</div>




<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <form id="editUserForm" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h2>Modifier l'utilisateur</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>

                <div class="modal-body py-10 px-lg-17">
                    <input type="hidden" name="id" id="edit_user_id">

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Nom</label>
                        <input type="text" name="nom" id="edit_user_nom" class="form-control form-control-solid" required>
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Prénoms</label>
                        <input type="text" name="prenom" id="edit_user_prenom" class="form-control form-control-solid" required>
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">E-mail</label>
                        <input type="email" name="email" id="edit_user_email" class="form-control form-control-solid" required>
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Poste</label>
                        <input type="text" name="poste" id="edit_user_poste" class="form-control form-control-solid" required>
                    </div>
                </div>

                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDeleteUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="deleteUserForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h2>Confirmer la suppression</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>

                <div class="modal-body py-10 px-lg-17">
                    <p>Voulez-vous vraiment supprimer l'utilisateur <strong id="delete_user_name"></strong> ?</p>
                </div>

                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="modalResetPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-450px">
        <div class="modal-content">
            <form id="resetPasswordForm" method="POST">
                @csrf

                <div class="modal-header">
                    <h2>Réinitialiser le mot de passe</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">✕</button>
                </div>

                <div class="modal-body py-10 px-lg-17">
                    <p>Voulez-vous vraiment réinitialiser le mot de passe de <strong id="reset_user_name"></strong> ?</p>
                </div>

                <div class="modal-footer flex-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-info">Réinitialiser</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Modifier utilisateur
    const editModal = document.getElementById('modalEditUser');
    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');
        const prenom = button.getAttribute('data-prenom');
        const email = button.getAttribute('data-email');
        const poste = button.getAttribute('data-poste');

        // Injecter dans le formulaire
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_user_nom').value = nom;
        document.getElementById('edit_user_prenom').value = prenom;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_user_poste').value = poste;

        // Mettre la bonne action dynamique
        document.getElementById('editUserForm').action = '/users/' + id;
    });

    // Supprimer utilisateur
    const deleteModal = document.getElementById('modalDeleteUser');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');

        document.getElementById('delete_user_name').textContent = nom;
        document.getElementById('deleteUserForm').action = '/users/' + id;
    });
//Reinitialiser mot de passe
    const resetModal = document.getElementById('modalResetPassword');
    resetModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');
        document.getElementById('reset_user_name').textContent = nom;
        document.getElementById('resetPasswordForm').action = '/users/' + id + '/reset-password';
    });

});
</script>