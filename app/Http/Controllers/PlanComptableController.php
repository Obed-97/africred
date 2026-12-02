<?php

namespace App\Http\Controllers;

use App\Models\Compte;
use App\Models\Journal;
use App\Models\ParametreComptable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Plan comptable, journaux et paramétrage des écritures automatiques.
 */
class PlanComptableController extends Controller
{
    public function index()
    {
        Gate::authorize('comptabilite.consulter');

        $comptes = Compte::withCount('lignes')->orderBy('numero')->get();
        $journaux = Journal::orderBy('code')->get();
        $parametres = ParametreComptable::orderBy('operation')->get();

        return view('comptabilite.plan', compact('comptes', 'journaux', 'parametres'));
    }

    public function store(Request $request)
    {
        Gate::authorize('comptabilite.saisir');

        if ($erreur = $this->valider($request, [
            'numero'  => 'required|string|max:20|unique:comptes,numero',
            'libelle' => 'required|string|max:191',
            'type'    => ['required', Rule::in(array_keys(Compte::TYPES))],
        ])) {
            return $erreur;
        }

        Compte::create([
            'numero'  => trim($request->numero),
            'libelle' => $request->libelle,
            'classe'  => (int) substr(trim($request->numero), 0, 1),
            'type'    => $request->type,
            'actif'   => true,
        ]);

        alert()->success('Compte créé', 'Le compte ' . $request->numero . ' a été ajouté au plan comptable.');

        return redirect()->route('comptabilite.plan');
    }

    public function update(Request $request, Compte $compte)
    {
        Gate::authorize('comptabilite.saisir');

        if ($erreur = $this->valider($request, [
            'libelle' => 'required|string|max:191',
            'type'    => ['required', Rule::in(array_keys(Compte::TYPES))],
        ])) {
            return $erreur;
        }

        // Le numéro n'est pas modifiable : il est référencé par le paramétrage et l'historique
        $actif = $request->boolean('actif');
        if (!$actif && ParametreComptable::where('actif', true)->where(fn ($q) => $q->where('compte_debit', $compte->numero)->orWhere('compte_credit', $compte->numero))->exists()) {
            alert()->error('Désactivation impossible', 'Ce compte est utilisé par le paramétrage des écritures automatiques.');
            return redirect()->back();
        }

        $compte->update(['libelle' => $request->libelle, 'type' => $request->type, 'actif' => $actif]);

        alert()->success('Compte modifié', '');

        return redirect()->route('comptabilite.plan');
    }

    public function updateParametre(Request $request, ParametreComptable $parametre)
    {
        Gate::authorize('comptabilite.saisir');

        if ($erreur = $this->valider($request, [
            'journal_code'  => 'required|exists:journaux,code',
            'compte_debit'  => 'required|exists:comptes,numero|different:compte_credit',
            'compte_credit' => 'required|exists:comptes,numero',
        ], [
            'compte_debit.different' => 'Les comptes débité et crédité doivent être différents.',
        ])) {
            return $erreur;
        }

        $parametre->update([
            'journal_code'  => $request->journal_code,
            'compte_debit'  => $request->compte_debit,
            'compte_credit' => $request->compte_credit,
            'actif'         => $request->boolean('actif'),
        ]);

        alert()->success('Paramétrage enregistré', 'S\'applique aux nouvelles opérations. Pour reprendre l\'existant : php artisan comptabilite:generer');

        return redirect()->to(route('comptabilite.plan') . '#parametrage');
    }
}
