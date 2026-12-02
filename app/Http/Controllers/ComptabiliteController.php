<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Ecriture;
use App\Models\EcritureLigne;
use App\Models\Journal;
use App\Services\Comptabilite\ComptabiliteService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Module de comptabilité : tableau de bord, journal des écritures,
 * saisie manuelle, grand livre et balance.
 */
class ComptabiliteController extends Controller
{
    private function periode(Request $request): array
    {
        $debut = $request->filled('debut') ? Carbon::parse($request->debut) : Carbon::now()->startOfMonth();
        $fin = $request->filled('fin') ? Carbon::parse($request->fin) : Carbon::now();

        if ($fin->lt($debut)) {
            [$debut, $fin] = [$fin, $debut];
        }

        return [$debut->startOfDay(), $fin->endOfDay()];
    }

    /**
     * Tableau de bord comptable.
     */
    public function index(Request $request)
    {
        Gate::authorize('comptabilite.consulter');
        [$debut, $fin] = $this->periode($request);

        $parJournal = Ecriture::query()
            ->join('ecriture_lignes', 'ecriture_lignes.ecriture_id', '=', 'ecritures.id')
            ->whereBetween('ecritures.date', [$debut->toDateString(), $fin->toDateString()])
            ->groupBy('ecritures.journal_id')
            ->select('ecritures.journal_id', DB::raw('COUNT(DISTINCT ecritures.id) as nombre'), DB::raw('SUM(ecriture_lignes.debit) as debit'), DB::raw('SUM(ecriture_lignes.credit) as credit'))
            ->get()->keyBy('journal_id');

        $journaux = Journal::orderBy('code')->get();

        // Contrôles : écritures déséquilibrées
        $desequilibrees = EcritureLigne::query()
            ->groupBy('ecriture_id')
            ->havingRaw('SUM(debit) <> SUM(credit)')
            ->pluck('ecriture_id');

        $tresorerie = Compte::whereIn('numero', ['101', '102'])->get()->map(function ($compte) use ($fin) {
            $compte->solde = (int) EcritureLigne::query()
                ->join('ecritures', 'ecritures.id', '=', 'ecriture_lignes.ecriture_id')
                ->where('compte_id', $compte->id)
                ->where('ecritures.date', '<=', $fin->toDateString())
                ->selectRaw('COALESCE(SUM(debit), 0) - COALESCE(SUM(credit), 0) as solde')
                ->value('solde');

            return $compte;
        });

        $dernieres = Ecriture::with('journal', 'lignes')->orderByDesc('date')->orderByDesc('id')->limit(10)->get();

        return view('comptabilite.index', compact('debut', 'fin', 'parJournal', 'journaux', 'desequilibrees', 'tresorerie', 'dernieres'));
    }

    /**
     * Journal des écritures (consultation, filtres).
     */
    public function journal(Request $request)
    {
        Gate::authorize('comptabilite.consulter');
        [$debut, $fin] = $this->periode($request);

        $ecritures = Ecriture::with(['journal', 'lignes.compte', 'user'])
            ->whereBetween('date', [$debut->toDateString(), $fin->toDateString()])
            ->when($request->filled('journal_id'), fn($q) => $q->where('journal_id', $request->journal_id))
            ->when($request->filled('origine'), fn($q) => $q->where('origine', $request->origine))
            ->when($request->filled('compte_id'), fn($q) => $q->whereHas('lignes', fn($l) => $l->where('compte_id', $request->compte_id)))
            ->when($request->filled('recherche'), fn($q) => $q->where(fn($w) => $w->where('libelle', 'like', '%' . $request->recherche . '%')
                ->orWhere('numero', 'like', '%' . $request->recherche . '%')
                ->orWhere('reference', 'like', '%' . $request->recherche . '%')))
            ->orderBy('date')->orderBy('id')
            ->paginate(50)->withQueryString();

        $journaux = Journal::orderBy('code')->get();
        $comptes = Compte::orderBy('numero')->get();

        return view('comptabilite.journal', compact('ecritures', 'journaux', 'comptes', 'debut', 'fin'));
    }

    public function show(Ecriture $ecriture)
    {
        Gate::authorize('comptabilite.consulter');
        $ecriture->load('journal', 'lignes.compte', 'user');

        return view('comptabilite.show', compact('ecriture'));
    }

    /**
     * Saisie manuelle d'une écriture.
     */
    public function create()
    {
        Gate::authorize('comptabilite.saisir');

        return view('comptabilite.form', [
            'ecriture' => null,
            'journaux' => Journal::orderBy('code')->get(),
            'comptes'  => Compte::where('actif', true)->orderBy('numero')->get(),
        ]);
    }

    public function store(Request $request, ComptabiliteService $service)
    {
        Gate::authorize('comptabilite.saisir');

        if ($erreur = $this->validerEntete($request)) {
            return $erreur;
        }

        $lignes = $request->input('lignes', []);
        $erreurs = $service->verifierLignes($lignes);

        if ($erreurs) {
            alert()->error('Écriture refusée', implode("\n", $erreurs));
            return redirect()->back()->withInput()->withErrors($erreurs);
        }

        $ecriture = $service->enregistrerManuelle($request->only('journal_id', 'date', 'libelle', 'reference'), $lignes);

        alert()->success('Écriture enregistrée', 'Écriture ' . $ecriture->numero . ' enregistrée.');

        return redirect()->route('comptabilite.show', $ecriture);
    }

    public function edit(Ecriture $ecriture)
    {
        Gate::authorize('comptabilite.saisir');

        if (!$ecriture->estManuelle()) {
            alert()->error('Modification impossible', 'Les écritures automatiques se modifient depuis l\'opération d\'origine.');
            return redirect()->route('comptabilite.show', $ecriture);
        }

        $ecriture->load('lignes');

        return view('comptabilite.form', [
            'ecriture' => $ecriture,
            'journaux' => Journal::orderBy('code')->get(),
            'comptes'  => Compte::where('actif', true)->orWhereIn('id', $ecriture->lignes->pluck('compte_id'))->orderBy('numero')->get(),
        ]);
    }

    public function update(Request $request, Ecriture $ecriture, ComptabiliteService $service)
    {
        Gate::authorize('comptabilite.saisir');

        if (!$ecriture->estManuelle()) {
            abort(403, 'Les écritures automatiques ne sont pas modifiables manuellement.');
        }

        if ($erreur = $this->validerEntete($request)) {
            return $erreur;
        }

        $lignes = $request->input('lignes', []);
        $erreurs = $service->verifierLignes($lignes);

        if ($erreurs) {
            alert()->error('Écriture refusée', implode("\n", $erreurs));
            return redirect()->back()->withInput()->withErrors($erreurs);
        }

        $ecriture = $service->enregistrerManuelle($request->only('journal_id', 'date', 'libelle', 'reference'), $lignes, $ecriture);

        alert()->success('Écriture modifiée', 'Écriture ' . $ecriture->numero . ' modifiée.');

        return redirect()->route('comptabilite.show', $ecriture);
    }

    public function destroy(Ecriture $ecriture)
    {
        Gate::authorize('comptabilite.saisir');

        if (!$ecriture->estManuelle()) {
            abort(403, 'Les écritures automatiques ne sont pas supprimables manuellement.');
        }

        DB::transaction(function () use ($ecriture) {
            $ecriture->lignes()->delete();
            $ecriture->delete();
        });

        alert()->success('Écriture supprimée', '');

        return redirect()->route('comptabilite.journal');
    }

    /**
     * Grand livre d'un compte.
     */
    public function grandLivre(Request $request, ComptabiliteService $service)
    {
        Gate::authorize('comptabilite.consulter');
        [$debut, $fin] = $this->periode($request);

        $comptes = Compte::orderBy('numero')->get();
        $compte = $request->filled('compte_id') ? Compte::find($request->compte_id) : $comptes->firstWhere('numero', '101');
        $livre = $compte ? $service->grandLivre($compte, $debut, $fin) : null;

        return view('comptabilite.grand_livre', compact('comptes', 'compte', 'livre', 'debut', 'fin'));
    }

    /**
     * Balance générale.
     */
    public function balance(Request $request, ComptabiliteService $service)
    {
        Gate::authorize('comptabilite.consulter');
        [$debut, $fin] = $this->periode($request);

        $lignes = $service->balance($debut, $fin);

        return view('comptabilite.balance', compact('lignes', 'debut', 'fin'));
    }

    private function validerEntete(Request $request)
    {
        return $this->valider($request, [
            'journal_id' => 'required|exists:journaux,id',
            'date'       => 'required|date',
            'libelle'    => 'required|string|max:250',
            'reference'  => 'nullable|string|max:100',
            'lignes'     => 'required|array|min:2',
        ], [
            'lignes.min' => 'Une écriture doit comporter au moins deux lignes.',
        ]);
    }
}
