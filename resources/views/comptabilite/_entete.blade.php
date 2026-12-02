{{-- En-tête commun des pages de comptabilité : titre + navigation --}}
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 text-success">{{ $titre }}</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('comptabilite.index') }}">Comptabilité</a></li>
                    <li class="breadcrumb-item active">{{ $titre }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="row mb-3">
    <div class="col-12">
        <ul class="nav nav-pills">
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('comptabilite.index') ? 'active' : '' }}" href="{{ route('comptabilite.index') }}"><i class="ri-dashboard-line"></i> Tableau de bord</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('comptabilite.journal', 'comptabilite.show') ? 'active' : '' }}" href="{{ route('comptabilite.journal') }}"><i class="ri-book-2-line"></i> Journal</a></li>
            @can('comptabilite.saisir')
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('comptabilite.create', 'comptabilite.edit') ? 'active' : '' }}" href="{{ route('comptabilite.create') }}"><i class="ri-edit-2-line"></i> Saisie manuelle</a></li>
            @endcan
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('comptabilite.grand_livre') ? 'active' : '' }}" href="{{ route('comptabilite.grand_livre') }}"><i class="ri-file-list-3-line"></i> Grand livre</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('comptabilite.balance') ? 'active' : '' }}" href="{{ route('comptabilite.balance') }}"><i class="ri-scales-3-line"></i> Balance</a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('comptabilite.plan') ? 'active' : '' }}" href="{{ route('comptabilite.plan') }}"><i class="ri-list-settings-line"></i> Plan comptable &amp; paramétrage</a></li>
        </ul>
    </div>
</div>
