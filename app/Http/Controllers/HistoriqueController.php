<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recouvrement;
use App\Models\Credit;
use App\Models\Marche;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\EncoursService;
use App\Exceptions\MontantSuperieurEncoursException;

class HistoriqueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8 ) {
            $historiques = Recouvrement::whereDate('date', Carbon::today())->get();
          }else {
            $historiques = Recouvrement::whereDate('date', Carbon::today())->where('user_id', auth()->user()->id)->get();
          }
         
          if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $credits = Credit::all();
          }else {
            $credits = Credit::where('user_id', auth()->user()->id)->get(); 
          }

        return view('historique.index', compact('historiques','credits'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $date = $request->date;

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $historiques = Recouvrement::whereDate('date', $request->date)->get();
          }else {
            $historiques = Recouvrement::whereDate('date', $request->date)->where('user_id', auth()->user()->id)->get();
          }

        return view('historique.date', compact('date','historiques'));
    }
    
    public function hist(Request $request)
    {
        $credit_id = $request->credit_id;

        $historiques = Recouvrement::where('credit_id', $credit_id)->get();
        
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $credits = Credit::all();
          }else {
            $credits = Credit::where('user_id', auth()->user()->id)->get(); 
          }
        
        return view('historique.global', compact('historiques','credits'));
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
        $marches = Marche::get();
        $credits = Credit::where('user_id', auth()->user()->id)->get();

        $historique = Recouvrement::where('id', $id)->firstOrFail();

        return view('historique.edit', compact('historique', 'credits','marches'));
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
        $historique = Recouvrement::where('id', $id)->firstOrFail();

        if ($erreur = $this->valider($request, [
            'credit_id'        => 'required|integer',
            'date'             => 'required|date|before_or_equal:today',
            'recouvrement_jrs' => 'required|integer|min:0',
            'interet_jrs'      => 'required|integer|min:0',
            'epargne_jrs'      => 'nullable|integer|min:0',
            'assurance'        => 'nullable|integer|min:0',
        ], [
            'date.before_or_equal' => "La date d'enregistrement ne peut pas être dans le futur.",
        ])) {
            return $erreur;
        }

        $service = new EncoursService();

        try {
            DB::transaction(function () use ($request, $historique, $service) {
                $credit = Credit::where('id', intval($request->credit_id))->lockForUpdate()->firstOrFail();

                // Encours hors ce recouvrement (on le remplace)
                $exclure = $historique->credit_id == $credit->id ? $historique->id : null;
                $encours = $service->encoursCredit($credit, $exclure);
                $montant = intval($request->recouvrement_jrs) + intval($request->interet_jrs);

                if ($montant > 0 && $montant > $encours['encours']) {
                    throw new MontantSuperieurEncoursException(
                        "Le montant saisi (" . EncoursService::fcfa($montant) . ") dépasse l'encours du client ("
                        . EncoursService::fcfa(max(0, $encours['encours'])) . ")."
                    );
                }

                $historique->update([
                    'credit_id'        => $credit->id,
                    'marche_id'        => $request->marche_id ?: $credit->marche_id,
                    'date'             => Carbon::parse($request->date)->toDateString(),
                    'encours_actualise'=> max(0, $encours['encours'] - $montant),
                    'interet_jrs'      => intval($request->interet_jrs),
                    'recouvrement_jrs' => intval($request->recouvrement_jrs),
                    'epargne_jrs'      => intval($request->epargne_jrs),
                    'assurance'        => intval($request->assurance),
                ]);
            });
        } catch (MontantSuperieurEncoursException $e) {
            alert()->error('Montant refusé', $e->getMessage());
            return redirect()->back()->withInput();
        }

        alert()->image('Modifier','Le recouvrement a été modifié','/assets/images/accept.png','100','100');

        return redirect()->route('etat_recouvrement.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $historique = Recouvrement::findOrFail($request->historique);
        $historique->delete();
        
        alert()->image('Supprimé!!!','','/assets/images/recycle.png','150','150');
        return redirect()->back();
    }
}
