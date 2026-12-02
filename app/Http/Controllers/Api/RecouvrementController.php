<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Recouvrement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Credit;
use App\Services\EncoursService;
use App\Exceptions\MontantSuperieurEncoursException;
use Carbon\Carbon;

class RecouvrementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Recouvrement::selectRaw(
               'credit_id,
                SUM(encours_actualise) as encours_actualise,
                SUM(recouvrement_jrs) as recouvrement_jrs,
                SUM(epargne_jrs) as epargne_jrs,
                SUM(assurance) as assurance,
                SUM(interet_jrs) as interet_jrs,
                SUM(retrait) as retrait')
            ->groupBy('credit_id')
            ->get();

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'credit_id'        => 'required|integer|exists:credits,id',
            'date'             => 'nullable|date|before_or_equal:today',
            'recouvrement_jrs' => 'nullable|integer|min:0',
            'interet_jrs'      => 'nullable|integer|min:0',
            'epargne_jrs'      => 'nullable|integer|min:0',
            'assurance'        => 'nullable|integer|min:0',
            'retrait'          => 'nullable|integer|min:0',
            'penalite'         => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first(), 'errors' => $validator->errors()], 422);
        }

        $service = new EncoursService();

        try {
            $recouvrement = DB::transaction(function () use ($request, $service) {
                $credit = Credit::where('id', $request->credit_id)->lockForUpdate()->firstOrFail();

                $encours = $service->encoursCredit($credit);
                $montant = intval($request->recouvrement_jrs) + intval($request->interet_jrs);

                if ($montant > 0 && $montant > $encours['encours']) {
                    throw new MontantSuperieurEncoursException(
                        "Le montant saisi (" . EncoursService::fcfa($montant) . ") dépasse l'encours du client ("
                        . EncoursService::fcfa(max(0, $encours['encours'])) . ")."
                    );
                }

                if (intval($request->retrait) > 0 && intval($request->retrait) > $service->epargneDisponible($credit->id) + intval($request->epargne_jrs)) {
                    throw new MontantSuperieurEncoursException("Le retrait demandé dépasse l'épargne disponible du client.");
                }

                $data = $request->only(['user_id', 'marche_id', 'type_id', 'interet_jrs', 'recouvrement_jrs', 'epargne_jrs', 'assurance', 'retrait', 'penalite']);
                $data['credit_id'] = $credit->id;
                $data['marche_id'] = $data['marche_id'] ?? $credit->marche_id;
                $data['date'] = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : Carbon::today()->toDateString();
                $data['encours_actualise'] = max(0, $encours['encours'] - $montant);

                return Recouvrement::create($data);
            });
        } catch (MontantSuperieurEncoursException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => 'Recouvrement créé avec succès!',
            'id' => $recouvrement->id,
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Recouvrement  $recouvrement
     * @return \Illuminate\Http\Response
     */
    public function show(Recouvrement $recouvrement)
    {
        return $recouvrement;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Recouvrement  $recouvrement
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Recouvrement $recouvrement)
    {
        if($recouvrement->update($request->only(['date', 'epargne_jrs', 'assurance', 'penalite']))){
            
            return response()->json([
                'success' => 'Recouvrement modifié avec succès!'
                ], 200);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Recouvrement  $recouvrement
     * @return \Illuminate\Http\Response
     */
    public function destroy(Recouvrement $recouvrement)
    {
        if($recouvrement->delete()){
            
            return response()->json([
                'success' => 'Recouvrement supprimé avec succès!'
                ], 200);
        }
    }
}
