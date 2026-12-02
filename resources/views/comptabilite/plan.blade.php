@section('title', 'Plan comptable')

@extends('master')

@section('content')
@php $peutSaisir = auth()->user()->can('comptabilite.saisir'); @endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => 'Plan comptable & paramétrage'])

            <div class="row">
                <div class="col-xl-6">
                    <div class="card"><div class="card-body">
                        <h4 class="card-title mb-3">Plan comptable
                            @if ($peutSaisir)
                            <button type="button" class="btn btn-sm btn-success float-right" data-toggle="modal" data-target="#nouveauCompte"><i class="ri-add-line"></i> Nouveau compte</button>
                            @endif
                        </h4>
                        <table class="table table-sm table-bordered">
                            <thead class="thead-light"><tr><th>N°</th><th>Libellé</th><th>Type</th><th>État</th>@if($peutSaisir)<th></th>@endif</tr></thead>
                            <tbody>
                            @php $classe = null; @endphp
                            @foreach ($comptes as $c)
                                @if ($classe !== $c->classe)
                                    @php $classe = $c->classe; @endphp
                                    <tr class="table-active"><td colspan="5"><b>Classe {{ $classe }} — {{ \App\Models\Compte::CLASSES[$classe] ?? '' }}</b></td></tr>
                                @endif
                                <tr class="{{ $c->actif ? '' : 'text-muted' }}">
                                    <td>{{ $c->numero }}</td>
                                    <td>{{ $c->libelle }}</td>
                                    <td>{{ \App\Models\Compte::TYPES[$c->type] ?? $c->type }}</td>
                                    <td>{!! $c->actif ? '<span class="badge badge-soft-success">Actif</span>' : '<span class="badge badge-soft-secondary">Inactif</span>' !!}</td>
                                    @if ($peutSaisir)
                                    <td><button type="button" class="btn btn-sm btn-light" data-toggle="modal" data-target="#compte{{ $c->id }}"><i class="ri-edit-line"></i></button></td>
                                    @endif
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div></div>
                </div>

                <div class="col-xl-6" id="parametrage">
                    <div class="card"><div class="card-body">
                        <h4 class="card-title mb-1">Écritures automatiques</h4>
                        <p class="text-muted font-size-13">Compte débité et compte crédité pour chaque type d'opération. Les opérations désactivées ne sont pas comptabilisées automatiquement (ex. récapitulatifs de caisse déjà couverts par les recouvrements et déblocages).</p>
                        <table class="table table-sm table-bordered">
                            <thead class="thead-light"><tr><th>Opération</th><th>Journal</th><th>Débit</th><th>Crédit</th><th>Actif</th>@if($peutSaisir)<th></th>@endif</tr></thead>
                            <tbody>
                            @foreach ($parametres as $p)
                                <tr class="{{ $p->actif ? '' : 'text-muted' }}">
                                    @if ($peutSaisir)
                                        @php $fid = 'param' . $p->id; @endphp
                                        <td>{{ $p->libelle }}<br><small class="text-muted">{{ $p->operation }}</small></td>
                                        <td>
                                            <select name="journal_code" form="{{ $fid }}" class="form-control form-control-sm">
                                                @foreach ($journaux as $j)<option value="{{ $j->code }}" {{ $p->journal_code === $j->code ? 'selected' : '' }}>{{ $j->code }}</option>@endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="compte_debit" form="{{ $fid }}" class="form-control form-control-sm">
                                                @foreach ($comptes as $c)<option value="{{ $c->numero }}" {{ $p->compte_debit === $c->numero ? 'selected' : '' }}>{{ $c->numero }} {{ \Illuminate\Support\Str::limit($c->libelle, 22) }}</option>@endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="compte_credit" form="{{ $fid }}" class="form-control form-control-sm">
                                                @foreach ($comptes as $c)<option value="{{ $c->numero }}" {{ $p->compte_credit === $c->numero ? 'selected' : '' }}>{{ $c->numero }} {{ \Illuminate\Support\Str::limit($c->libelle, 22) }}</option>@endforeach
                                            </select>
                                        </td>
                                        <td class="text-center"><input type="checkbox" name="actif" value="1" form="{{ $fid }}" {{ $p->actif ? 'checked' : '' }}></td>
                                        <td><button form="{{ $fid }}" class="btn btn-sm btn-primary" title="Enregistrer"><i class="ri-save-line"></i></button></td>
                                    @else
                                        <td>{{ $p->libelle }}</td><td>{{ $p->journal_code }}</td><td>{{ $p->compte_debit }}</td><td>{{ $p->compte_credit }}</td><td>{{ $p->actif ? 'Oui' : 'Non' }}</td>
                                    @endif
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        @if ($peutSaisir)
                            @foreach ($parametres as $p)
                                <form id="param{{ $p->id }}" method="POST" action="{{ route('comptabilite.parametre.update', $p) }}">@csrf @method('PUT')</form>
                            @endforeach
                        @endif
                        <p class="text-muted font-size-12 mb-0">Après une modification du paramétrage, l'historique peut être recalculé avec la commande <code>php artisan comptabilite:generer</code>.</p>
                    </div></div>
                </div>
            </div>

            @if ($peutSaisir)
            {{-- Nouveau compte --}}
            <div class="modal fade" id="nouveauCompte" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog"><form method="POST" action="{{ route('comptabilite.plan.store') }}">@csrf
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Nouveau compte</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <div class="modal-body">
                            <div class="form-group"><label>Numéro de compte</label><input type="text" name="numero" class="form-control" required maxlength="20" pattern="[1-7][0-9A-Za-z]*" title="Le premier chiffre indique la classe (1 à 7)"></div>
                            <div class="form-group"><label>Libellé</label><input type="text" name="libelle" class="form-control" required></div>
                            <div class="form-group"><label>Type</label>
                                <select name="type" class="form-control">@foreach (\App\Models\Compte::TYPES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select>
                            </div>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Annuler</button><button class="btn btn-success">Créer</button></div>
                    </div>
                </form></div>
            </div>

            {{-- Modification des comptes --}}
            @foreach ($comptes as $c)
            <div class="modal fade" id="compte{{ $c->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog"><form method="POST" action="{{ route('comptabilite.plan.update', $c) }}">@csrf @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header"><h5 class="modal-title">Compte {{ $c->numero }}</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
                        <div class="modal-body">
                            <div class="form-group"><label>Libellé</label><input type="text" name="libelle" class="form-control" required value="{{ $c->libelle }}"></div>
                            <div class="form-group"><label>Type</label>
                                <select name="type" class="form-control">@foreach (\App\Models\Compte::TYPES as $k => $v)<option value="{{ $k }}" {{ $c->type === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select>
                            </div>
                            <div class="form-check"><input type="checkbox" class="form-check-input" name="actif" value="1" id="actif{{ $c->id }}" {{ $c->actif ? 'checked' : '' }}><label class="form-check-label" for="actif{{ $c->id }}">Compte actif</label></div>
                            <p class="text-muted font-size-12 mt-2 mb-0">{{ $c->lignes_count }} ligne(s) d'écriture sur ce compte. Le numéro n'est pas modifiable.</p>
                        </div>
                        <div class="modal-footer"><button type="button" class="btn btn-light" data-dismiss="modal">Annuler</button><button class="btn btn-primary">Enregistrer</button></div>
                    </div>
                </form></div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
