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
        <div class="card-body">
            <div class="row g-6 mb-6">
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
                        <div class="text-gray-700 mt-2">
                            Nombre de personnels :
                            <span class="badge badge-light-info fw-semibold">
                                {{ $societe->users->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @include('pages.admin.societes.details.datapart')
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
                        <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                            data-bs-dismiss="modal">✕</button>
                    </div>

                    <div class="modal-body py-10 px-lg-17">
                        <input type="hidden" name="id" id="edit_user_id">

                        <div class="mb-5">
                            <label class="fw-bold mb-2">Nom</label>
                            <input type="text" name="nom" id="edit_user_nom" class="form-control form-control-solid"
                                required>
                        </div>

                        <div class="mb-5">
                            <label class="fw-bold mb-2">Prénoms</label>
                            <input type="text" name="prenom" id="edit_user_prenom" class="form-control form-control-solid"
                                required>
                        </div>

                        <div class="mb-5">
                            <label class="fw-bold mb-2">E-mail</label>
                            <input type="email" name="email" id="edit_user_email" class="form-control form-control-solid"
                                required>
                        </div>

                        <div class="mb-5">
                            <label class="fw-bold mb-2">Poste</label>
                            <input type="text" name="poste" id="edit_user_poste" class="form-control form-control-solid"
                                required>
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
                        <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                            data-bs-dismiss="modal">✕</button>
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
                        <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                            data-bs-dismiss="modal">✕</button>
                    </div>

                    <div class="modal-body py-10 px-lg-17">
                        <p>Voulez-vous vraiment réinitialiser le mot de passe de <strong id="reset_user_name"></strong> ?
                        </p>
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
    document.addEventListener('DOMContentLoaded', function () {
        const adminUsersBase = @json(url('/admin/utilisateurs'));
        const editModal = document.getElementById('modalEditUser');
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nom = button.getAttribute('data-nom');
            const prenom = button.getAttribute('data-prenom');
            const email = button.getAttribute('data-email');
            const poste = button.getAttribute('data-poste');

            document.getElementById('edit_user_id').value = id;
            document.getElementById('edit_user_nom').value = nom;
            document.getElementById('edit_user_prenom').value = prenom;
            document.getElementById('edit_user_email').value = email;
            document.getElementById('edit_user_poste').value = poste;

            document.getElementById('editUserForm').action = adminUsersBase + '/' + id;
        });

        const deleteModal = document.getElementById('modalDeleteUser');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nom = button.getAttribute('data-nom');

            document.getElementById('delete_user_name').textContent = nom;
            document.getElementById('deleteUserForm').action = adminUsersBase + '/' + id;
        });

        const resetModal = document.getElementById('modalResetPassword');
        resetModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nom = button.getAttribute('data-nom');
            document.getElementById('reset_user_name').textContent = nom;
            document.getElementById('resetPasswordForm').action = adminUsersBase + '/' + id + '/reinitialiser-mot-de-passe';
        });

    });
</script>