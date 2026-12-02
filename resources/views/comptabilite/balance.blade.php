@section('title', 'Balance générale')

@extends('master')

@section('content')
@php $f = fn ($n) => $n ? number_format((int) $n, 0, ',', ' ') : ''; @endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => 'Balance générale'])

            <div class="card"><div class="card-body">
                <form method="GET" class="form-inline">
                    @include('comptabilite._periode')
                    <button class="btn btn-primary mb-2 mr-2" type="submit"><i class="ri-filter-2-line"></i> Afficher</button>
                    <button class="btn btn-light mb-2" type="button" onclick="window.print()"><i class="ri-printer-line"></i> Imprimer</button>
                </form>
            </div></div>

            <div class="card"><div class="card-body">
                <h5 class="mb-3">Balance du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</h5>
                <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="thead-light text-center">
                        <tr><th rowspan="2" class="align-middle">Compte</th><th colspan="2">Solde d'ouverture</th><th colspan="2">Mouvements de la période</th><th colspan="2">Solde de clôture</th></tr>
                        <tr><th>Débit</th><th>Crédit</th><th>Débit</th><th>Crédit</th><th>Débiteur</th><th>Créditeur</th></tr>
                    </thead>
                    <tbody>
                    @php $classe = null; @endphp
                    @forelse ($lignes as $l)
                        @if ($classe !== $l->compte->classe)
                            @php $classe = $l->compte->classe; @endphp
                            <tr class="table-active"><td colspan="7"><b>Classe {{ $classe }} — {{ \App\Models\Compte::CLASSES[$classe] ?? '' }}</b></td></tr>
                        @endif
                        <tr>
                            <td><a href="{{ route('comptabilite.grand_livre', ['compte_id' => $l->compte->id, 'debut' => $debut->format('Y-m-d'), 'fin' => $fin->format('Y-m-d')]) }}">{{ $l->compte->numero }}</a> {{ $l->compte->libelle }}</td>
                            <td class="text-right">{{ $f($l->ouverture_debit) }}</td>
                            <td class="text-right">{{ $f($l->ouverture_credit) }}</td>
                            <td class="text-right">{{ $f($l->debit) }}</td>
                            <td class="text-right">{{ $f($l->credit) }}</td>
                            <td class="text-right">{{ $f($l->solde_debit) }}</td>
                            <td class="text-right">{{ $f($l->solde_credit) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Aucun mouvement.</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                        @php
                            $t = fn ($k) => number_format($lignes->sum($k), 0, ',', ' ');
                            $equilibre = $lignes->sum('debit') === $lignes->sum('credit') && $lignes->sum('solde_debit') === $lignes->sum('solde_credit');
                        @endphp
                        <tr class="font-weight-bold {{ $equilibre ? '' : 'text-danger' }}">
                            <td class="text-right">TOTAUX {{ $equilibre ? '' : '(déséquilibre)' }}</td>
                            <td class="text-right">{{ $t('ouverture_debit') }}</td>
                            <td class="text-right">{{ $t('ouverture_credit') }}</td>
                            <td class="text-right">{{ $t('debit') }}</td>
                            <td class="text-right">{{ $t('credit') }}</td>
                            <td class="text-right">{{ $t('solde_debit') }}</td>
                            <td class="text-right">{{ $t('solde_credit') }}</td>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div></div>
        </div>
    </div>
</div>
@endsection
