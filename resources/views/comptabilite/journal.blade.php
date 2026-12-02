@section('title', 'Journal des écritures')

@extends('master')

@section('content')
@php $f = fn ($n) => number_format((int) $n, 0, ',', ' '); @endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => 'Journal des écritures'])

            <div class="card"><div class="card-body">
                <form method="GET" class="form-inline">
                    @include('comptabilite._periode')
                    <div class="form-group mr-2 mb-2">
                        <select name="journal_id" class="form-control">
                            <option value="">Tous les journaux</option>
                            @foreach ($journaux as $j)
                                <option value="{{ $j->id }}" {{ (request('journal_id') == $j->id) ? 'selected' : '' }}>{{ $j->code }} — {{ $j->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <select name="compte_id" class="form-control select2" style="min-width:220px">
                            <option value="">Tous les comptes</option>
                            @foreach ($comptes as $c)
                                <option value="{{ $c->id }}" {{ (request('compte_id') == $c->id) ? 'selected' : '' }}>{{ $c->numero }} — {{ $c->libelle }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <select name="origine" class="form-control">
                            <option value="">Auto + manuelles</option>
                            <option value="auto" {{ (request('origine') === 'auto') ? 'selected' : '' }}>Automatiques</option>
                            <option value="manuel" {{ (request('origine') === 'manuel') ? 'selected' : '' }}>Manuelles</option>
                        </select>
                    </div>
                    <div class="form-group mr-2 mb-2">
                        <input type="text" name="recherche" class="form-control" placeholder="Libellé, n°, référence" value="{{ request('recherche') }}">
                    </div>
                    <button class="btn btn-primary mb-2 mr-2" type="submit"><i class="ri-filter-2-line"></i> Filtrer</button>
                    @can('comptabilite.saisir')
                    <a href="{{ route('comptabilite.create') }}" class="btn btn-success mb-2"><i class="ri-add-line"></i> Nouvelle écriture</a>
                    @endcan
                </form>
            </div></div>

            <div class="card"><div class="card-body">
                <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead class="thead-light">
                        <tr><th>Date</th><th>N° / Journal</th><th>Compte</th><th>Libellé</th><th class="text-right">Débit</th><th class="text-right">Crédit</th></tr>
                    </thead>
                    <tbody>
                    @php $totalD = 0; $totalC = 0; @endphp
                    @forelse ($ecritures as $e)
                        @foreach ($e->lignes as $i => $l)
                            @php $totalD += $l->debit; $totalC += $l->credit; @endphp
                            <tr @if($i === 0) style="border-top:2px solid #ced4da" @endif>
                                @if ($i === 0)
                                <td rowspan="{{ $e->lignes->count() }}">{{ $e->date->format('d/m/Y') }}</td>
                                <td rowspan="{{ $e->lignes->count() }}">
                                    <a href="{{ route('comptabilite.show', $e) }}">{{ $e->numero }}</a><br>
                                    <small class="text-muted">{{ $e->journal->code }}</small>
                                    @if($e->estManuelle())<span class="badge badge-soft-warning">Manuelle</span>@else<span class="badge badge-soft-info">Auto</span>@endif
                                </td>
                                @endif
                                <td>{{ optional($l->compte)->numero }} <small class="text-muted">{{ optional($l->compte)->libelle }}</small></td>
                                <td>@if($i === 0)<b>{{ $e->libelle }}</b><br>@endif<small>{{ $l->libelle }}</small></td>
                                <td class="text-right">{{ $l->debit ? $f($l->debit) : '' }}</td>
                                <td class="text-right">{{ $l->credit ? $f($l->credit) : '' }}</td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Aucune écriture sur la période.</td></tr>
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="font-weight-bold"><td colspan="4" class="text-right">Total de la page</td><td class="text-right">{{ $f($totalD) }}</td><td class="text-right">{{ $f($totalC) }}</td></tr>
                    </tfoot>
                </table>
                </div>
                {{ $ecritures->links('pagination::bootstrap-4') }}
            </div></div>
        </div>
    </div>
</div>
@endsection
