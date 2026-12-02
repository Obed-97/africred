@section('title', 'Écriture ' . $ecriture->numero)

@extends('master')

@section('content')
@php $f = fn ($n) => number_format((int) $n, 0, ',', ' '); @endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => 'Écriture ' . $ecriture->numero])

            <div class="card"><div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-8">
                        <h5>{{ $ecriture->libelle }}</h5>
                        <p class="mb-1">Journal : <b>{{ $ecriture->journal->code }} — {{ $ecriture->journal->libelle }}</b></p>
                        <p class="mb-1">Date : <b>{{ $ecriture->date->format('d/m/Y') }}</b> @if($ecriture->reference) · Référence : <b>{{ $ecriture->reference }}</b>@endif</p>
                        <p class="mb-1">Origine :
                            @if($ecriture->estManuelle())
                                <span class="badge badge-soft-warning">Saisie manuelle</span>
                            @else
                                <span class="badge badge-soft-info">Automatique</span> — {{ $ecriture->source_libelle }}
                            @endif
                            @if($ecriture->user) · par {{ $ecriture->user->nom }} @endif
                        </p>
                    </div>
                    <div class="col-md-4 text-right">
                        @can('comptabilite.saisir')
                        @if($ecriture->estManuelle())
                            <a href="{{ route('comptabilite.edit', $ecriture) }}" class="btn btn-primary"><i class="ri-edit-line"></i> Modifier</a>
                            <form action="{{ route('comptabilite.destroy', $ecriture) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer définitivement cette écriture ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger"><i class="ri-delete-bin-line"></i> Supprimer</button>
                            </form>
                        @else
                            <small class="text-muted">Écriture générée automatiquement : elle se met à jour quand l'opération d'origine est modifiée.</small>
                        @endif
                        @endcan
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="thead-light"><tr><th>Compte</th><th>Libellé</th><th class="text-right">Débit</th><th class="text-right">Crédit</th></tr></thead>
                    <tbody>
                    @foreach ($ecriture->lignes as $l)
                        <tr>
                            <td>{{ $l->compte->numero }} — {{ $l->compte->libelle }}</td>
                            <td>{{ $l->libelle }}</td>
                            <td class="text-right">{{ $l->debit ? $f($l->debit) : '' }}</td>
                            <td class="text-right">{{ $l->credit ? $f($l->credit) : '' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="font-weight-bold {{ $ecriture->estEquilibree() ? '' : 'text-danger' }}">
                            <td colspan="2" class="text-right">Total {{ $ecriture->estEquilibree() ? '(équilibrée)' : '(DÉSÉQUILIBRÉE)' }}</td>
                            <td class="text-right">{{ $f($ecriture->totalDebit()) }}</td>
                            <td class="text-right">{{ $f($ecriture->totalCredit()) }}</td>
                        </tr>
                    </tfoot>
                </table>
                <a href="{{ url()->previous() }}" class="btn btn-light"><i class="ri-arrow-left-line"></i> Retour</a>
            </div></div>
        </div>
    </div>
</div>
@endsection
