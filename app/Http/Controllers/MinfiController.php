<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Dossier;
use App\Models\Equipement;
use App\Models\Traitement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class MinfiController extends Controller
{
    public function index($id){

        $dossier = Dossier::find($id);
        $user = Session::get("user");
        $demandeur=User::getUserInfos($dossier->num_p);
        $equipements = Equipement::where('num_d', $dossier->demande)->get();

        return  view('pages.avis_minfi', compact('dossier', 'demandeur'));

    }

    public function avisMinfi(Request $request){
        try{
            DB::beginTransaction();

            $dossier= Dossier::find($request->input('dossier'));
            $dossier->date_mfi=$request->input('date');
            $dossier->avis_minfi = $request->input('avis');
            $dossier->type_conv = $request->input('type');
            $unique = uniqid();
            $dossier->statut='M';
            $dossier->fr_minfi = $unique . $request->file('fiche_avis')->getClientOriginalName();
            $file= $request->file('fiche_avis');
            $dossier->update(array($dossier));

            $file->storeAs('public/dossiers/' ,$unique. $request->file('fiche_avis')->getClientOriginalName());
            Traitement::NouveauTraitement($dossier->demande, 'Avis Minfi');

            // Traitement::NouveauTraitement($dossier->demande, 'Génération convention');

            DB::commit();

            return redirect()->route('/dossiers_minfi')->with('success', 'Avis effectué avec succès');

        }catch(Exception $e){
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }
    }


}
