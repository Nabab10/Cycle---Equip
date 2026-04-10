<div class="card-toolbar">
    <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">

        <!-- Bouton Filter -->
        <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
            data-kt-menu-placement="bottom-end">
            <span class="svg-icon svg-icon-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                        fill="black">
                    </path>
                </svg>
            </span>
            Filter
        </button>

        <!-- Menu dropdown -->
        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
            <form method="GET" action="" class="px-7 py-5" id="filterForm">
                <input type="hidden" name="search" value="">

                <div class="px-7 py-5">
                    <div class="fs-5 text-dark fw-bold">Options de filtrage</div>
                </div>
                <div class="separator border-gray-200"></div>

                <!-- Form -->
                <div class="px-7 py-5" data-kt-user-table-filter="form">
                    <!-- Select corrigé -->
                    <div class="mb-10">
                        <label class="form-label fw-semibold fs-6">
                            <i class="ki-outline ki-filter me-2"></i> Logs
                        </label>

                        <select name="log" id="logFilter"
                            data-control="select2"
                            data-placeholder="Choisir un type de log"
                            data-hide-search="false"
                            class="form-select form-select-solid fw-bold w-100">

                            <option value="">Toutes les actions</option>
                            <option value="Connexion utilisateur">Connexion</option>
                            <option value="Deconnexion utilisateur">Déconnexion</option>
                            <option value="Ajoute societe">Ajout société</option>
                            <option value="Modifie societe">Modification société</option>
                            <option value="Ajoute utilisateur">Ajout utilisateur</option>
                            <option value="Modifie utilisateur">Modification utilisateur</option>
                            <option value="Active utilisateur">Activation utilisateur</option>
                            <option value="Desactive utilisateur">Désactivation utilisateur</option>
                            <option value="Reinitialise mot de passe utilisateur">Réinitialisation mot de passe</option>
                            <option value="Ajoute appareil">Ajout appareil</option>
                            <option value="Modifie appareil">Modification appareil</option>
                            <option value="Archive appareil">Archivage appareil</option>
                            <option value="Ajoute action">Ajout action appareil</option>
                            <option value="Telecharge fiche de vie appareil">Téléchargement fiche de vie</option>
                        </select>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end">
                        <button type="reset"
                            class="btn btn-light btn-active-light-primary fw-bold me-2 px-6"
                            data-kt-menu-dismiss="true">
                            Annuler
                        </button>

                        <button type="submit"
                            class="btn btn-primary fw-bold px-6"
                            data-kt-menu-dismiss="true">
                            Appliquer
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>