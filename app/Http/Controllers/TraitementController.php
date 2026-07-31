<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Equipement;
use App\Models\Inscrit;
use App\Models\User;
use App\Models\Secteur;
use App\Models\Traitement;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TraitementController extends Controller
{
    public function index($id){

        $dossier = Dossier::find($id);
        $user = Session::get("user");
        $equipements = Equipement::where('num_d', $dossier->demande)->get();

        return  view('pages.dossier_traitement', compact('dossier', 'equipements'));

    }

    public function traitement(Request $request){
        try{
            // dd($request->all());

            DB::beginTransaction();

            $dossier = Dossier::find($request->input('dossier'));
            $unique = time();
            $dossier->date_trt=$request->input('date');
            $dossier->note_expl=$request->input('note_expl');
            $dossier->fe_minfi = $unique . $request->file('lettre_trans')->getClientOriginalName();
            $dossier->statut= 'T';
            $dossier->update(array($dossier));

            $file= $request->file('lettre_trans');

            $file->storeAs('public/dossiers/' ,$unique. $request->file('lettre_trans')->getClientOriginalName());
            Traitement::NouveauTraitement($dossier->demande, 'Traitement du dossier');


            DB::commit();

            return redirect()->route('/dossiers_a_traiter')->with('success', 'Traitement effectué avec succès');

        }catch(Exception $e){

            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());

        }



    }

    public function printFiche($id){
        $dossier = Dossier::find($id);
        $inscrit=User::getUserinfos($dossier->num_p);
        $secteur= Secteur::find($inscrit->secteur);

        $html = view('reports.fiche_synthetique', compact('secteur','dossier', 'inscrit'))->render();
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        // return $pdf->download('Convention.pdf');

        return $pdf->stream('printable-page.pdf');
    }
}
