@section('title', $ecriture ? 'Modifier l\'écriture' : 'Saisie d\'écriture')

@extends('master')

@section('content')
@php
    $lignes = old('lignes', $ecriture
        ? $ecriture->lignes->map(fn ($l) => ['compte_id' => $l->compte_id, 'libelle' => $l->libelle, 'debit' => $l->debit ?: '', 'credit' => $l->credit ?: ''])->all()
        : [['compte_id' => '', 'libelle' => '', 'debit' => '', 'credit' => ''], ['compte_id' => '', 'libelle' => '', 'debit' => '', 'credit' => '']]);
@endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => $ecriture ? 'Modifier l\'écriture ' . $ecriture->numero : 'Saisie manuelle d\'une écriture'])

            @if ($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" action="{{ $ecriture ? route('comptabilite.update', $ecriture) : route('comptabilite.store') }}" id="form-ecriture">
                @csrf
                @if ($ecriture) @method('PUT') @endif

                <div class="card"><div class="card-body">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Journal</label>
                            <select name="journal_id" class="form-control" required>
                                @foreach ($journaux as $j)
                                    <option value="{{ $j->id }}" {{ old('journal_id', optional($ecriture)->journal_id ?? $journaux->firstWhere('code', 'OD')?->id) == $j->id ? 'selected' : '' }}>{{ $j->code }} — {{ $j->libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" required value="{{ old('date', $ecriture ? $ecriture->date->format('Y-m-d') : date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-5 form-group">
                            <label>Libellé</label>
                            <input type="text" name="libelle" class="form-control" required maxlength="250" value="{{ old('libelle', optional($ecriture)->libelle) }}" placeholder="Ex. Paiement loyer agence de novembre">
                        </div>
                        <div class="col-md-2 form-group">
                            <label>Référence pièce</label>
                            <input type="text" name="reference" class="form-control" maxlength="100" value="{{ old('reference', optional($ecriture)->reference) }}" placeholder="Facture, reçu...">
                        </div>
                    </div>
                </div></div>

                <div class="card"><div class="card-body">
                    <table class="table table-sm table-bordered" id="table-lignes">
                        <thead class="thead-light">
                            <tr><th style="width:35%">Compte</th><th>Libellé de ligne</th><th style="width:15%" class="text-right">Débit</th><th style="width:15%" class="text-right">Crédit</th><th style="width:40px"></th></tr>
                        </thead>
                        <tbody>
                        @foreach ($lignes as $i => $l)
                            <tr class="ligne">
                                <td>
                                    <select name="lignes[{{ $i }}][compte_id]" class="form-control form-control-sm compte">
                                        <option value="">— Choisir un compte —</option>
                                        @foreach ($comptes as $c)
                                            <option value="{{ $c->id }}" {{ (string) ($l['compte_id'] ?? '') === (string) $c->id ? 'selected' : '' }}>{{ $c->numero }} — {{ $c->libelle }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="text" name="lignes[{{ $i }}][libelle]" class="form-control form-control-sm" value="{{ $l['libelle'] ?? '' }}"></td>
                                <td><input type="number" min="0" step="1" name="lignes[{{ $i }}][debit]" class="form-control form-control-sm text-right debit" value="{{ $l['debit'] ?? '' }}"></td>
                                <td><input type="number" min="0" step="1" name="lignes[{{ $i }}][credit]" class="form-control form-control-sm text-right credit" value="{{ $l['credit'] ?? '' }}"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-light supprimer" title="Retirer la ligne"><i class="ri-close-line"></i></button></td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="ajouter-ligne"><i class="ri-add-line"></i> Ajouter une ligne</button>
                                    <span class="ml-3" id="etat-equilibre"></span>
                                </td>
                                <td class="text-right font-weight-bold" id="total-debit">0</td>
                                <td class="text-right font-weight-bold" id="total-credit">0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>

                    <div class="text-right">
                        <a href="{{ $ecriture ? route('comptabilite.show', $ecriture) : route('comptabilite.journal') }}" class="btn btn-light">Annuler</a>
                        <button type="submit" class="btn btn-success" id="btn-enregistrer"><i class="ri-save-line"></i> Enregistrer</button>
                    </div>
                </div></div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    var tbody = document.querySelector('#table-lignes tbody');
    var fmt = function (n) { return Number(n).toLocaleString('fr-FR'); };

    function renumeroter() {
        tbody.querySelectorAll('tr.ligne').forEach(function (tr, i) {
            tr.querySelectorAll('[name^="lignes["]').forEach(function (el) {
                el.name = el.name.replace(/^lignes\[\d+\]/, 'lignes[' + i + ']');
            });
        });
    }

    function totaux() {
        var d = 0, c = 0;
        tbody.querySelectorAll('.debit').forEach(function (el) { d += parseInt(el.value, 10) || 0; });
        tbody.querySelectorAll('.credit').forEach(function (el) { c += parseInt(el.value, 10) || 0; });
        document.getElementById('total-debit').textContent = fmt(d);
        document.getElementById('total-credit').textContent = fmt(c);
        var etat = document.getElementById('etat-equilibre');
        if (d > 0 && d === c) {
            etat.innerHTML = '<span class="text-success"><i class="ri-checkbox-circle-line"></i> Écriture équilibrée</span>';
        } else {
            etat.innerHTML = '<span class="text-danger"><i class="ri-error-warning-line"></i> Écart : ' + fmt(Math.abs(d - c)) + '</span>';
        }
        return d > 0 && d === c;
    }

    document.getElementById('ajouter-ligne').addEventListener('click', function () {
        var modele = tbody.querySelector('tr.ligne');
        var tr = modele.cloneNode(true);
        tr.querySelectorAll('input').forEach(function (el) { el.value = ''; });
        tr.querySelectorAll('select').forEach(function (el) { el.selectedIndex = 0; });
        tbody.appendChild(tr);
        renumeroter();
        totaux();
    });

    tbody.addEventListener('click', function (e) {
        var btn = e.target.closest('.supprimer');
        if (!btn) { return; }
        if (tbody.querySelectorAll('tr.ligne').length <= 2) { return; }
        btn.closest('tr').remove();
        renumeroter();
        totaux();
    });

    // Un montant au débit vide le crédit de la même ligne et inversement
    tbody.addEventListener('input', function (e) {
        var tr = e.target.closest('tr');
        if (e.target.classList.contains('debit') && e.target.value) { tr.querySelector('.credit').value = ''; }
        if (e.target.classList.contains('credit') && e.target.value) { tr.querySelector('.debit').value = ''; }
        totaux();
    });

    document.getElementById('form-ecriture').addEventListener('submit', function (e) {
        if (!totaux()) {
            e.preventDefault();
            var msg = "L'écriture doit être équilibrée (total débit = total crédit) avant l'enregistrement.";
            if (window.Swal) { Swal.fire({ icon: 'error', title: 'Écriture déséquilibrée', text: msg }); } else { alert(msg); }
        }
    });

    totaux();
})();
</script>
@endsection
