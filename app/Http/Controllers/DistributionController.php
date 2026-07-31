<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Inscrit;
use App\Models\Traitement;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistributionController extends Controller
{

// *************************** Préparation Page de distribution des dossiers *********************

    public function index(){

        $users= User::where('promotor', NULL)->where('privilege', 4)->get();

        $dossiers= Dossier::getDossiersAdistribuer();
        foreach($dossiers as $dossier){
            $dossier->inscrit=$dossier->nom_dem;
        }

        return view('pages.distribution', compact('users', 'dossiers'));
    }

// ************************* Distribution *****************************************************

    public function distribution(Request $request){
        try{
            // dd($request->all());
            DB::beginTransaction();

            $traitant=User::find($request->input('traitant'));

            $dossier= Dossier::find($request->input('dossier'));
            $dossier->traitant=$traitant->iduser;
            $dossier->date_dis=$request->input('date');
            $dossier->statut='D';
            $dossier->update(array($dossier));

            DB::commit();
            Traitement::NouveauTraitement($dossier->demande, 'Distribution du dossier');



            return redirect()->back()->with('success', 'Distribution effectué avec succès');


        }catch(Exception $e){
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }
    }



}
