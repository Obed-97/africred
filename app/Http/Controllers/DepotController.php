<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Depot;
use App\Models\Type_depot;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Services\EncoursService;
use App\Exceptions\MontantSuperieurEncoursException;

class DepotController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $tout_depot = Depot::get();
        }else {
            $tout_depot = Depot::where('user_id', auth()->user()->id)->get();
        }

        
        
        $depots = null;

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $depots = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')
                ->get();

        }else {
            $depots = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->where('user_id', auth()->user()->id)
                ->get();
        }


        $depotss = null;

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $depotss = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->whereDate('date', Carbon::today())
                ->get();

        }else {
            $depotss = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->where('user_id', auth()->user()->id)->whereDate('date', Carbon::today())
                ->get();
        }




        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $clients = Client::get();
        }else {
            $clients = Client::where('user_id', auth()->user()->id)->get();
        }


        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $tontine = Depot::where('type_depot_id', 1)->get();
        }else {
            $tontine = Depot::where('type_depot_id', 1)->where('user_id', auth()->user()->id)->get();
        }

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $epargne = Depot::where('type_depot_id', 2)->get();
        }else {
            $epargne = Depot::where('type_depot_id', 2)->where('user_id', auth()->user()->id)->get();
        }

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $depot_jour = Depot::whereDate('date', Carbon::now())->get();
        }else {
            $depot_jour = Depot::whereDate('date', Carbon::now())->where('user_id', auth()->user()->id)->get();
        }

        $types = Type_depot::get();

        return view('depot.index', compact('depots', 'depot_jour', 'depotss','clients','types','tontine','epargne','tout_depot'));
    }
    
    public function livret(Request $request)
    {
        $client_id = $request->client_id;

        $info = Depot::where('client_id', $request->client_id)->first();
        
        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $client = Client::get();
        }else {
            $client = Client::where('user_id', auth()->user()->id)->get();
        }
   

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $livret = Depot::where('client_id', $request->client_id)->get();
        }else {
            $livret = Depot::where('client_id', $request->client_id)->where('user_id', auth()->user()->id)->get();
        }

        return view('depot.show', compact('livret','client_id','info','client'));
    }


    public function tontine()
    {
        $depots = null;

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $depots = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->where('type_depot_id', 1)
                ->get();

        }else {
            $depots = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->where('type_depot_id', 1)->where('user_id', auth()->user()->id)
                ->get();
        }

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $clients = Client::get();
        }else {
            $clients = Client::where('user_id', auth()->user()->id)->get();
        }


        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $tontine = Depot::where('type_depot_id', 1)->get();
        }else {
            $tontine = Depot::where('type_depot_id', 1)->where('user_id', auth()->user()->id)->get();
        }

        

        $types =Type_depot::get();

        return view('depot.tontine', compact('depots','clients','types','tontine'));
    }

    public function epargne()
    {
        $depots = null;

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $depots = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->where('type_depot_id', 2)
                ->get();

        }else {
            $depots = Depot::selectRaw(
                'client_id,
                 SUM(depot) as depot,
                 SUM(retrait) as retrait')
                ->groupBy('client_id')->where('type_depot_id', 2)->where('user_id', auth()->user()->id)
                ->get();
        }

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $clients = Client::get();
        }else {
            $clients = Client::where('user_id', auth()->user()->id)->get();
        }


       

        if (auth()->user()->role_id == 1 || auth()->user()->role_id == 6 || auth()->user()->role_id == 8) {
            $epargne = Depot::where('type_depot_id', 2)->get();
        }else {
            $epargne = Depot::where('type_depot_id', 2)->where('user_id', auth()->user()->id)->get();
        }

        $types =Type_depot::get();

        return view('depot.epargne', compact('depots','clients','types','epargne'));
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
        $data_client = explode('|', (string) $request['client_id']);
        $clientId = intval($data_client[0] ?? 0);

        if ($erreur = $this->valider($request, [
            'client_id' => 'required',
            'depot'     => 'required|integer|min:1',
            'date'      => 'nullable|date|before_or_equal:today',
        ], [
            'date.before_or_equal' => "La date ne peut pas être dans le futur.",
        ])) {
            return $erreur;
        }

        $date = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : Carbon::today()->toDateString();
        $service = new EncoursService();

        DB::transaction(function () use ($request, $data_client, $clientId, $date, $service) {
            Client::where('id', $clientId)->lockForUpdate()->first();

            $solde = max(0, $service->soldeDepot($clientId) + intval($request->depot));

            Depot::create([
                'user_id'       => auth()->user()->id,
                'client_id'     => $clientId,
                'nature'        => $data_client[1] ?? null,
                'sexe'          => $data_client[2] ?? null,
                'type_depot_id' => $request->type_depot_id,
                'date'          => $date,
                'depot'         => intval($request->depot),
                'solde'         => $solde,
            ]);
        });

        alert()->image('Dépôt effectué!','Le dépôt a été effectué avec succès!','assets/images/jar.png','125','125');
        return redirect()->route('depot.index');
    }

    public function retrait(Request $request)
    {
        $data_client = explode('|', (string) $request['client_id']);
        $clientId = intval($data_client[0] ?? 0);

        if ($erreur = $this->valider($request, [
            'client_id' => 'required',
            'retrait'   => 'required|integer|min:1',
            'date'      => 'nullable|date|before_or_equal:today',
        ], [
            'date.before_or_equal' => "La date ne peut pas être dans le futur.",
        ])) {
            return $erreur;
        }

        $date = $request->filled('date') ? Carbon::parse($request->date)->toDateString() : Carbon::today()->toDateString();
        $service = new EncoursService();

        try {
            DB::transaction(function () use ($request, $data_client, $clientId, $date, $service) {
                Client::where('id', $clientId)->lockForUpdate()->first();

                $disponible = $service->soldeDepot($clientId);

                if (intval($request->retrait) > $disponible) {
                    throw new MontantSuperieurEncoursException(
                        "Le retrait demandé (" . EncoursService::fcfa($request->retrait) . ") dépasse le solde disponible du client ("
                        . EncoursService::fcfa(max(0, $disponible)) . ")."
                    );
                }

                Depot::create([
                    'user_id'       => auth()->user()->id,
                    'client_id'     => $clientId,
                    'nature'        => $data_client[1] ?? null,
                    'sexe'          => $data_client[2] ?? null,
                    'type_depot_id' => $request->type_depot_id,
                    'date'          => $date,
                    'retrait'       => intval($request->retrait),
                    'solde'         => $disponible - intval($request->retrait),
                ]);
            });
        } catch (MontantSuperieurEncoursException $e) {
            alert()->error('Retrait refusé', $e->getMessage());
            return redirect()->back()->withInput();
        }

        alert()->image('Retrait effectué!','Le retrait a été effectué avec succès!','assets/images/salary.png','125','125');
        return redirect()->route('depot.index');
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
}
