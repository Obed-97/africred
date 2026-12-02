<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Client;
use App\Models\User;
use App\Models\Depot;
use App\Models\Credit;
use Carbon\Carbon;
use App\Services\Tool;
use App\Services\ReportingIndicateurs;

class ReportingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
        // Trimestre demandé ("TRIMESTRE 1" ... "TRIMESTRE 4") et année (par défaut l'année en cours)
        $numero = (int) preg_replace('/\D/', '', (string) $request->trimestre);
        if ($numero < 1 || $numero > 4) {
            $numero = (int) ceil(Carbon::now()->month / 3);
        }
        $annee = (int) ($request->annee ?: Carbon::now()->year);

        $trimestre = 'TRIMESTRE ' . $numero;
        $bornes = ReportingIndicateurs::bornesTrimestre($annee, $numero);

        $date_debut = $bornes['debut'];
        $date_fin = $bornes['fin'];
        $t_1 = $bornes['fin_precedent'];
        $now = Carbon::now();

        // Situation à la fin du trimestre précédent (T-1) et à la fin du trimestre (T)
        $ind = (new ReportingIndicateurs())->comparer($t_1, $date_fin);

        return view('reporting.index', compact('ind', 'trimestre', 'annee', 'date_debut', 'date_fin', 't_1', 'now'));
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
