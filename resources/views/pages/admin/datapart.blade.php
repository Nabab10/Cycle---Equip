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

<table class="table align-middle table-row-dashed fs-6 gy-5">
    <thead>
        <tr style="font-weight: 600">
            <th>Nom de la société</th>
            <th>Adresse</th>
            <th>Telephone</th>

            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse ($societes as $societe)
        <tr>
            <td>{{ $societe->nom }}</td>
            <td>{{ $societe->adresse }}</td>
            <td>{{ $societe->telephone }}</td>

            <td>
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" data-bs-display="static" type="button" data-bs-toggle="dropdown">
                        Actions
                    </button>

                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ route('pages.admin.detailsociete', ['id' => $societe->id]) }}" class="dropdown-item">
    <i class="bi bi-eye text-info me-2"></i> Details
</a>
                        </li>
                        <li>
                            <a href="#" class="dropdown-item open-add-user-modal" 
   data-bs-toggle="modal" 
   data-bs-target="#kt_modal_new_user"
   data-societe-id="{{ $societe->id }}"
   data-societe-nom="{{ $societe->nom }}">
    <i class="bi bi-plus-circle text-primary me-2"></i> Ajouter un utilisateur
</a>
                        </li>

                        <li>
                            <a href="#" 
   class="dropdown-item open-edit-modal"
   data-bs-toggle="modal" 
   data-bs-target="#kt_modal_edit_societe"
   data-id="{{ $societe->id }}"
   data-nom="{{ $societe->nom }}"
   data-adresse="{{ $societe->adresse }}"
   data-telephone="{{ $societe->telephone }}">
    <i class="bi bi-pencil-square text-warning me-2"></i> Modifier
</a>
                        </li>
                        
                    </ul>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-muted">
                Aucune société enregistrée
            </td>
        </tr>
    @endforelse
</tbody>
</table>
<div class="modal fade" id="kt_modal_edit_societe" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">

            <form method="POST" id="editSocieteForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="id" id="edit_id">

                <div class="modal-header">
                    <h2>Modifier une société</h2>
                    <div class="btn btn-sm btn-icon" data-bs-dismiss="modal">✕</div>
                </div>

                <div class="modal-body py-10 px-lg-17">

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Nom</label>
                        <input type="text" name="nom" id="edit_nom" class="form-control form-control-solid">
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Adresse</label>
                        <input type="text" name="adresse" id="edit_adresse" class="form-control form-control-solid">
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold mb-2">Téléphone</label>
                        <input type="text" name="telephone" id="edit_telephone" class="form-control form-control-solid">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>

            </form>

        </div>
    </div>
</div>


<!-- ================= TON MODAL ORIGINAL (INCHANGÉ) ================= -->
@include('pages.admin.modaluser')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('kt_modal_edit_societe');

    modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const nom = button.getAttribute('data-nom');
        const adresse = button.getAttribute('data-adresse');
        const telephone = button.getAttribute('data-telephone');

        // Injecter dans le formulaire
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_nom').value = nom;
        document.getElementById('edit_adresse').value = adresse;
        document.getElementById('edit_telephone').value = telephone;

        // Mettre la bonne route dynamique
        const form = document.getElementById('editSocieteForm');
        form.action = "/societes/" + id; // adapte selon ta route
    });

});
</script>