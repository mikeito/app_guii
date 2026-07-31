<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\Inscrit;
use App\Models\Param;
use App\Models\Recette;
use App\Models\Recette_param;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class RecetteController extends Controller
{
    public function index(){

        $user= Session::get('user');
        // dd($user);
        $dossiers= Dossier::where('num_p', $user->iduser)->get();
        foreach($dossiers as $dossier){
            $inscrit=User::getUserinfos($dossier->num_p);
            // dd($inscrit,$dossier->num_p);
            $dossier->inscrit=$inscrit->nom_dem;
        }


        return view('pages.paiement_recette', compact('dossiers'));
    }

    public function recettesPromoteur(){
        $user= Session::get('user');
        $recette= Recette::all();


    }

    public function recettesAttente(){

        $recettes=Recette::where('statut', 'A')->get();

        foreach($recettes as $recette){
            $dossier=Dossier::find($recette->num_d);
            $inscrit=User::getUserinfos($dossier->num_p);
            $recette->inscrit= $inscrit->nom_dem;
            $recette->dossier=$dossier->num_d;
            $recette->titre=$dossier->titre_proj;
            // dd($inscrit,$dossier->num_p);

        }
        return view('pages.recettes_attente', compact('recettes'));

    }

    public function recettes(){


    }

    public function validation($id){

        $recette= Recette::find($id);
        $dossier=Dossier::find($recette->num_d);
        $inscrit=User::getUserinfos($dossier->num_p);
        $recette->inscrit= $inscrit->nom_dem;
        $recette->dossier=$dossier->num_d;
        $recette->titre=$dossier->titre_proj;

        return view('pages.valider_recette', compact('recette'));

    }

    public function valider(Request $request){

        try{
            DB::beginTransaction();
            $recette= Recette::find($request->input('recette'));
            $recette->statut= $request->input('statut');
            $recette->update(array($recette));


            // Mail::to('tchatchouangfarel@gmail.com')->send(new ValidateDemandeEmail($dossier, $promoteur));

            DB::commit();

            return redirect()->route('/recettes_a_valider')->with('success', 'Redevance Validée avec succès');;


        }catch(Exception $e){
        DB::rollBack();
            return redirect()->back()->with('danger', 'Une erreur est survenue');
        }

    }


    public function recetteinfos(Request $request){

        $dossier= Dossier::find($request->input('dossier'));
        $params= Recette_param::all();
        $redevance= 0;

        
        foreach($params as $param){
            if((int)$param->debut < (int)$dossier->mt_invest && (int)$param->fin >= (int)$dossier->mt_invest){
                $redevance= ((int)$param->montant);
            }
        }

        $param= Param::first();
        $apme= $redevance* $param->apme_recette_rate/100;
        $crc= $redevance* $param->crc_recette_rate/100;
        $penalite= 0;
        $verifPenalty= Recette::where('annee', date('Y'))->first();
        // dd(date('m-d') > "03-31", !$verifPenalty);
        if(!$verifPenalty && date('m-d') > "03-31"){
            $penalite= ((int)((int)($redevance* (int)$param->penalite_rate)/100));
        }

       
        return [
            "redevance"=>money($redevance),
            "crc"=>money($crc),
            "apme"=>money($apme),
            "penalite"=>money($penalite),
            "total"=> money($redevance+$penalite)
        ];






    }


    public function store(Request $request){
        try{
            DB::beginTransaction();
            $param= Param::first();

            $ifexiste= Recette::where('date_r', date('Y-m-d'))->first();
            if($ifexiste){
                return redirect()->back()->with('danger', "Redevance déja payée");
            }
            $dossier= Dossier::find($request->input('dossier'));
            $redevance= $request->input('redevance');
            $penalite= $request->input('penalite');

            $recu= $request->file('releve_b');
            $unique= uniqid("recu");

            $recette= new Recette();
            $recette->num_r= 1;
            $recette->num_d=$dossier->id_dos;
            $recette->contribuable= "RCC4437865";
            $recette->mt_apayer= trimOver($redevance, ' ');
            $recette->penalite= trimOver($penalite, ' ');
            $recette->date_r= date('Y-m-d');
            $recette->annee= date('Y');
            $recette->ref_conv=$dossier->id_dos;
            $recette->quote_apme= (int)(($recette->mt_apayer*$param->apme_recette_rate)/100);
            $recette->quote_crc= (int)(($recette->mt_apayer*$param->crc_recette_rate)/100);
            $recette->f_recu= $unique . $recu->getClientOriginalName();

            $recette->save();

            $recu->storeAs('public/recette/', $unique . $recu->getClientOriginalName());
            DB::commit();


            return redirect()->back()->with('success', 'Redevance enregistrée avec succès');;
        }
        catch(\Exception $e){
            DB::rollBack();
            dd($e);
            return redirect()->back()->with('danger', $e->getMessage());
        }

    }
}
