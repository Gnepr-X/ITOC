@extends('layouts.app')

@section('title', 'Nouvelle dépense')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="mb-1">Nouvelle dépense</h4>
            <p class="text-muted mb-0">
                Enregistrement d'une dépense liée à une mission.
            </p>
        </div>

        <a href="{{ route('mission-depenses.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour à l'historique
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mission-depenses.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Informations de la dépense</h6>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label class="form-label">
                                Mission <span class="text-danger">*</span>
                            </label>

                            <select name="mission_id"
                                    id="mission_id"
                                    class="form-select"
                                    required>

                                <option value="">Sélectionner une mission</option>

                                @foreach ($missions as $mission)
                                    <option value="{{ $mission->id }}"
                                        data-techniciens="{{ json_encode($mission->techniciens->map(fn($t) => ['id' => $t->id, 'nom' => $t->nom_complet])) }}"
                                        @selected(old('mission_id', $missionSelectionnee?->id) == $mission->id)>
                                        {{ $mission->reference }} —
                                        {{ $mission->objet }}
                                        ({{ $mission->site->nom ?? 'Sans site' }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Technicien concerné</label>

                            <select name="employee_id"
                                    id="employee_id"
                                    class="form-select">

                                <option value="">Non précisé</option>

                            </select>

                            <small class="text-muted">
                                Seuls les techniciens affectés à la mission sélectionnée sont proposés.
                            </small>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Catégorie <span class="text-danger">*</span>
                                </label>

                                <select name="categorie"
                                        class="form-select"
                                        required>

                                    <option value="">Sélectionner une catégorie</option>

                                    @foreach ($categories as $valeur => $libelle)
                                        <option value="{{ $valeur }}"
                                            @selected(old('categorie') == $valeur)>
                                            {{ $libelle }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Montant (FCFA) <span class="text-danger">*</span>
                                </label>

                                <input type="number"
                                       name="montant"
                                       class="form-control"
                                       min="1"
                                       step="1"
                                       value="{{ old('montant') }}"
                                       required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Désignation <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="designation"
                                   class="form-control"
                                   maxlength="255"
                                   value="{{ old('designation') }}"
                                   placeholder="Ex. Achat de carburant pour déplacement"
                                   required>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    Date de la dépense <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="date_depense"
                                       class="form-control"
                                       value="{{ old('date_depense', now()->format('Y-m-d')) }}"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fournisseur</label>

                                <input type="text"
                                       name="fournisseur"
                                       class="form-control"
                                       maxlength="255"
                                       value="{{ old('fournisseur') }}">
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Numéro du justificatif</label>

                            <input type="text"
                                   name="numero_justificatif"
                                   class="form-control"
                                   maxlength="100"
                                   value="{{ old('numero_justificatif') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes complémentaires</label>

                            <textarea name="notes"
                                      class="form-control"
                                      rows="3"
                                      maxlength="5000">{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">Justificatif de dépense</h6>
                    </div>

                    <div class="card-body">

                        <label class="form-label">Joindre un fichier</label>

                        <input type="file"
                               name="justificatif"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png">

                        <small class="text-muted">
                            Formats acceptés : PDF, JPG, JPEG et PNG.
                            Taille maximale : 5 Mo.
                        </small>

                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('mission-depenses.index') }}"
                       class="btn btn-outline-secondary">
                        Annuler
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Enregistrer la dépense
                    </button>

                </div>

            </div>

            <div class="col-lg-4">

                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h6 class="mb-0">À savoir</h6>
                    </div>

                    <div class="card-body">
                        <ul class="mb-0 ps-3">
                            <li class="mb-2">
                                Une dépense doit être rattachée à une mission validée, en cours ou terminée.
                            </li>
                            <li class="mb-2">
                                Le technicien sélectionné doit être affecté à la mission.
                            </li>
                            <li class="mb-2">
                                Une référence unique sera générée automatiquement.
                            </li>
                            <li>
                                Les justificatifs sont conservés dans un stockage privé.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const missionSelect = document.getElementById('mission_id');
    const technicienSelect = document.getElementById('employee_id');

    const ancienTechnicien = @json(old('employee_id'));

    function chargerTechniciens() {

        technicienSelect.innerHTML = '';

        const optionVide = document.createElement('option');
        optionVide.value = '';
        optionVide.textContent = 'Non précisé';
        technicienSelect.appendChild(optionVide);

        const optionMission = missionSelect.options[missionSelect.selectedIndex];

        if (!optionMission || !optionMission.value) {
            return;
        }

        let techniciens = [];

        try {
            techniciens = JSON.parse(optionMission.dataset.techniciens || '[]');
        } catch (e) {
            techniciens = [];
        }

        techniciens.forEach(function (technicien) {

            const option = document.createElement('option');

            option.value = technicien.id;
            option.textContent = technicien.nom;
            option.selected = String(technicien.id) === String(ancienTechnicien);

            technicienSelect.appendChild(option);

        });
    }

    missionSelect.addEventListener('change', function () {
        chargerTechniciens();
    });

    chargerTechniciens();

});
</script>

@endsection