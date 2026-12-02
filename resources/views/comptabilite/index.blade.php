@section('title', 'Comptabilité')

@extends('master')

@section('content')
@php $f = fn ($n) => number_format((int) $n, 0, ',', ' '); @endphp
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('comptabilite._entete', ['titre' => 'Comptabilité'])

            <form method="GET" class="form-inline mb-3">
                @include('comptabilite._periode')
                <button class="btn btn-primary mb-2" type="submit"><i class="ri-filter-2-line"></i> Afficher</button>
            </form>

            @if ($desequilibrees->count())
                <div class="alert alert-danger">
                    <i class="ri-error-warning-line"></i> {{ $desequilibrees->count() }} écriture(s) déséquilibrée(s) détectée(s) :
                    @foreach ($desequilibrees->take(20) as $id)
                        <a href="{{ route('comptabilite.show', $id) }}" class="alert-link">#{{ $id }}</a>@if(!$loop->last), @endif
                    @endforeach
                </div>
            @endif

            <div class="row">
                @foreach ($tresorerie as $compte)
                <div class="col-md-3">
                    <div class="card"><div class="card-body">
                        <p class="text-truncate font-size-14 mb-2">{{ $compte->numero }} — {{ $compte->libelle }} au {{ $fin->format('d/m/Y') }}</p>
                        <h4 class="mb-0 {{ $compte->solde < 0 ? 'text-danger' : 'text-success' }}">{{ $f($compte->solde) }} FCFA</h4>
                    </div></div>
                </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-lg-5">
                    <div class="card"><div class="card-body">
                        <h4 class="card-title mb-3">Activité par journal ({{ $debut->format('d/m/Y') }} – {{ $fin->format('d/m/Y') }})</h4>
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light"><tr><th>Journal</th><th class="text-right">Écritures</th><th class="text-right">Débit</th><th class="text-right">Crédit</th></tr></thead>
                            <tbody>
                            @foreach ($journaux as $journal)
                                @php $j = $parJournal->get($journal->id); @endphp
                                <tr>
                                    <td><a href="{{ route('comptabilite.journal', ['journal_id' => $journal->id, 'debut' => $debut->format('Y-m-d'), 'fin' => $fin->format('Y-m-d')]) }}">{{ $journal->code }} — {{ $journal->libelle }}</a></td>
                                    <td class="text-right">{{ $j->nombre ?? 0 }}</td>
                                    <td class="text-right">{{ $f($j->debit ?? 0) }}</td>
                                    <td class="text-right">{{ $f($j->credit ?? 0) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div></div>
                </div>
                <div class="col-lg-7">
                    <div class="card"><div class="card-body">
                        <h4 class="card-title mb-3">Dernières écritures
                            @can('comptabilite.saisir')
                            <a href="{{ route('comptabilite.create') }}" class="btn btn-sm btn-success float-right"><i class="ri-add-line"></i> Nouvelle écriture</a>
                            @endcan
                        </h4>
                        <table class="table table-sm table-hover mb-0">
                            <thead class="thead-light"><tr><th>Date</th><th>N°</th><th>Libellé</th><th class="text-right">Montant</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($dernieres as $e)
                                <tr>
                                    <td>{{ $e->date->format('d/m/Y') }}</td>
                                    <td><a href="{{ route('comptabilite.show', $e) }}">{{ $e->numero }}</a></td>
                                    <td>{{ \Illuminate\Support\Str::limit($e->libelle, 60) }}</td>
                                    <td class="text-right">{{ $f($e->lignes->sum('debit')) }}</td>
                                    <td>@if($e->estManuelle())<span class="badge badge-soft-warning">Manuelle</span>@else<span class="badge badge-soft-info">Auto</span>@endif</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Aucune écriture pour le moment.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
