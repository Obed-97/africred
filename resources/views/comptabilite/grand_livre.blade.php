@section('title', 'Grand livre')

@extends('master')

@section('content')
@php $f = fn ($n) => number_format((int) $n, 0, ',', ' '); $sens = fn ($n) => $n >= 0 ? 'D' : 'C'; @endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => 'Grand livre'])

            <div class="card"><div class="card-body">
                <form method="GET" class="form-inline">
                    <div class="form-group mr-2 mb-2">
                        <select name="compte_id" class="form-control select2" style="min-width:280px">
                            @foreach ($comptes as $c)
                                <option value="{{ $c->id }}" {{ optional($compte)->id === $c->id ? 'selected' : '' }}>{{ $c->numero }} — {{ $c->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    @include('comptabilite._periode')
                    <button class="btn btn-primary mb-2 mr-2" type="submit"><i class="ri-filter-2-line"></i> Afficher</button>
                    <button class="btn btn-light mb-2" type="button" onclick="window.print()"><i class="ri-printer-line"></i> Imprimer</button>
                </form>
            </div></div>

            @if ($compte && $livre)
            <div class="card"><div class="card-body">
                <h5 class="mb-3">{{ $compte->numero }} — {{ $compte->libelle }} <small class="text-muted">du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</small></h5>
                <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="thead-light"><tr><th>Date</th><th>N° écriture</th><th>Libellé</th><th class="text-right">Débit</th><th class="text-right">Crédit</th><th class="text-right">Solde</th></tr></thead>
                    <tbody>
                        <tr class="font-italic"><td colspan="5">Solde d'ouverture</td><td class="text-right">{{ $f(abs($livre['ouverture'])) }} {{ $sens($livre['ouverture']) }}</td></tr>
                        @forelse ($livre['lignes'] as $l)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($l->date_ecriture)->format('d/m/Y') }}</td>
                            <td><a href="{{ route('comptabilite.show', $l->ecriture_ref) }}">{{ $l->numero }}</a></td>
                            <td>{{ $l->libelle_ecriture }} @if($l->libelle)<small class="text-muted">— {{ $l->libelle }}</small>@endif</td>
                            <td class="text-right">{{ $l->debit ? $f($l->debit) : '' }}</td>
                            <td class="text-right">{{ $l->credit ? $f($l->credit) : '' }}</td>
                            <td class="text-right">{{ $f(abs($l->solde)) }} {{ $sens($l->solde) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted">Aucun mouvement sur la période.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-weight-bold">
                            <td colspan="3" class="text-right">Totaux de la période / solde de clôture</td>
                            <td class="text-right">{{ $f($livre['lignes']->sum('debit')) }}</td>
                            <td class="text-right">{{ $f($livre['lignes']->sum('credit')) }}</td>
                            <td class="text-right">{{ $f(abs($livre['cloture'])) }} {{ $sens($livre['cloture']) }}</td>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div></div>
            @endif
        </div>
    </div>
</div>
@endsection
