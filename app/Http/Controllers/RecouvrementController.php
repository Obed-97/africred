<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Credit;
use App\Models\Client;
use App\Models\Recouvrement;
use App\Models\Marche;
use App\Services\Tool;
use App\Services\EncoursService;
use App\Exceptions\MontantSuperieurEncoursException;
use App\Models\User;
use Carbon\Carbon;
use Alert;

class RecouvrementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $recouvrements = null;


        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $recouvrements = Recouvrement::selectRaw(
            'credit_id,
                SUM(recouvrement_jrs) as recouvrement_jrs,
                SUM(epargne_jrs) as epargne_jrs,
                SUM(assurance) as assurance,
                SUM(interet_jrs) as interet_jrs,
                SUM(retrait) as retrait')
            ->groupBy('credit_id')
            ->get();

          }else {
            $recouvrements = Recouvrement::selectRaw(
            'credit_id,
                SUM(recouvrement_jrs) as recouvrement_jrs,
                SUM(epargne_jrs) as epargne_jrs,
                SUM(assurance) as assurance,
                SUM(interet_jrs) as interet_jrs,
                SUM(retrait) as retrait')
            ->groupBy('credit_id')
            ->where('user_id', auth()->user()->id)->get();
          }


        $tool = new Tool();
        $credits = [];

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $listes = Credit::where('statut', 'Accordé')->get();
              
            foreach ($listes as $liste) {

                $encours =  $tool->encours_actualiser($liste->id); 

                if ($encours > 0){
                    array_push($credits, $liste);
                }

            }
        } else {
            $listes = Credit::where('statut', 'Accordé')->where('user_id', auth()->user()->id)->get();

            foreach ($listes as $liste) {

                $encours =  $tool->encours_actualiser($liste->id); 

                if ($encours > 0){
                    array_push($credits, $liste);
                }

            }
        }

        
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $epargnes = Credit::where('statut', 'Accordé')->get();
        } else {
            $epargnes = Credit::where('statut', 'Accordé')->where('user_id', auth()->user()->id)->get();

        }
        
        
        $marches = Marche::get();

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $total = Recouvrement::get();
        } else {
            $total = Recouvrement::where('user_id', auth()->user()->id)->get();

        }
        
       $agents = User::where('role_id', '2')->get();

       return view('recouvrement.index', compact('epargnes','credits','recouvrements','marches','total','agents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $recouvrements = null;

          if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $par_marche = Recouvrement::selectRaw(
               'marche_id,
                SUM(encours_actualise) as encours_actualise,
                SUM(recouvrement_jrs) as recouvrement_jrs,
                SUM(epargne_jrs) as epargne_jrs,
                SUM(assurance) as assurance,
                SUM(interet_jrs) as interet_jrs,
                SUM(retrait) as retrait')
            ->groupBy('marche_id')
            ->get();

          }else {
            $par_marche = Recouvrement::selectRaw(
            'marche_id,
                SUM(recouvrement_jrs) as recouvrement_jrs,
                SUM(epargne_jrs) as epargne_jrs,
                SUM(assurance) as assurance,
                SUM(interet_jrs) as interet_jrs,
                SUM(retrait) as retrait')
            ->groupBy('marche_id')
            ->where('user_id', auth()->user()->id)->get();
          }

        
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $credits = Credit::where('statut', 'Accordé')->get();
        } else {
            $credits = Credit::where('statut', 'Accordé')->where('user_id', auth()->user()->id)->get();
        }
        
        
        
        $marches = Marche::get();

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $total = Recouvrement::get();
        } else {
            $total = Recouvrement::where('user_id', auth()->user()->id)->get();
        }
        
       

        return view('recouvrement.marche', compact('credits','marches','total','par_marche'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data_credit = explode('|', (string) $request['credit_id']);
        $creditId = intval($data_credit[0] ?? 0);

        if ($erreur = $this->valider($request, [
            'credit_id'        => 'required',
            'date'             => 'nullable|date|before_or_equal:today',
            'recouvrement_jrs' => 'required|integer|min:0',
            'interet_jrs'      => 'required|integer|min:0',
            'epargne_jrs'      => 'nullable|integer|min:0',
            'assurance'        => 'nullable|integer|min:0',
            'penalite'         => 'nullable|integer|min:0',
        ], [
            'date.before_or_equal' => "La date d'enregistrement ne peut pas être dans le futur.",
        ])) {
            return $erreur;
        }

        // Date choisie par l'utilisateur (date du jour par défaut)
        $date = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : Carbon::today()->toDateString();

        $service = new EncoursService();

        try {
            DB::transaction(function () use ($request, $data_credit, $creditId, $date, $service) {
                // Verrouille le crédit pour éviter deux saisies simultanées qui dépasseraient l'encours
                $credit = Credit::where('id', $creditId)->lockForUpdate()->firstOrFail();

                $encours = $service->encoursCredit($credit);
                $montant = intval($request->recouvrement_jrs) + intval($request->interet_jrs);

                if ($montant > 0 && $montant > $encours['encours']) {
                    throw new MontantSuperieurEncoursException(
                        "Le montant saisi (" . EncoursService::fcfa($montant) . ") dépasse l'encours du client ("
                        . EncoursService::fcfa(max(0, $encours['encours'])) . ")."
                    );
                }

                Recouvrement::create([
                    'user_id'          => auth()->user()->id,
                    'credit_id'        => $credit->id,
                    'marche_id'        => $data_credit[1] ?? $credit->marche_id,
                    'type_id'          => $data_credit[3] ?? $credit->type_id,
                    'date'             => $date,
                    'encours_actualise'=> max(0, $encours['encours'] - $montant),
                    'interet_jrs'      => intval($request->interet_jrs),
                    'recouvrement_jrs' => intval($request->recouvrement_jrs),
                    'epargne_jrs'      => intval($request->epargne_jrs),
                    'assurance'        => intval($request->assurance),
                    'penalite'         => intval($request->penalite),
                ]);
            });
        } catch (MontantSuperieurEncoursException $e) {
            alert()->error('Montant refusé', $e->getMessage());
            return redirect()->back()->withInput();
        }

        alert()->image('Recouvrement réussi','Le recouvrement a été effectué!','assets/images/money.png','175','175');

        return redirect()->route('etat_recouvrement.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function retrait(Request $request)
    {
        $data_credit = explode('|', (string) $request['credit_id']);
        $creditId = intval($data_credit[0] ?? 0);

        if ($erreur = $this->valider($request, [
            'credit_id' => 'required',
            'date'      => 'nullable|date|before_or_equal:today',
            'retrait'   => 'required|integer|min:1',
        ], [
            'date.before_or_equal' => "La date ne peut pas être dans le futur.",
        ])) {
            return $erreur;
        }

        $date = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : Carbon::today()->toDateString();
        $service = new EncoursService();

        try {
            DB::transaction(function () use ($request, $data_credit, $creditId, $date, $service) {
                $credit = Credit::where('id', $creditId)->lockForUpdate()->firstOrFail();

                $disponible = $service->epargneDisponible($credit->id);

                if (intval($request->retrait) > $disponible) {
                    throw new MontantSuperieurEncoursException(
                        "Le retrait demandé (" . EncoursService::fcfa($request->retrait) . ") dépasse l'épargne disponible du client ("
                        . EncoursService::fcfa(max(0, $disponible)) . ")."
                    );
                }

                Recouvrement::create([
                    'user_id'   => auth()->user()->id,
                    'credit_id' => $credit->id,
                    'marche_id' => $data_credit[1] ?? $credit->marche_id,
                    'type_id'   => $data_credit[3] ?? $credit->type_id,
                    'date'      => $date,
                    'retrait'   => intval($request->retrait),
                ]);
            });
        } catch (MontantSuperieurEncoursException $e) {
            alert()->error('Retrait refusé', $e->getMessage());
            return redirect()->back()->withInput();
        }

        alert()->image('Retrait effectué!','Le retrait a été effectué avec succès!','assets/images/salary.png','125','125');
        return redirect()->back();
    }
}