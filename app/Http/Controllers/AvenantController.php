<?php

namespace App\Http\Controllers;

use App\Mail\AvenantValidationEmail;
use App\Models\Currencies;
use App\Models\Avenant;
use App\Models\User;
use App\Models\Dossier;
use App\Models\Equipement;
use App\Models\Equipement_av;
use App\Models\Inscrit;
use App\Models\Secteur;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AvenantController extends Controller
{
    public function index(){



    // $response = Http::get('https://v6.exchangerate-api.com/v6/f600a97fbdcd19d77bea67b6/latest/USD');


    // $jsonResponse = $response->json();

    // dd($jsonResponse['conversion_rates']);


        $currencies= Currencies::getCurrencies();
        // dd($currencies);
        $user=  Session::get('user');
        $dossiers= Dossier::where('avis_minfi','F')->where('statut', 'G')->where('num_p', $user->iduser)->get();
        $inscrit=User::getUserinfos($user->iduser);

        foreach($dossiers as $dossier){
            $inscrit->activite= Secteur::find($inscrit->secteur)->libelle;
            $dossier->inscrit=$inscrit->nom_dem;
        }
        $secteurs= Secteur::all();


        return view('pages.demande_avenant',compact('dossiers', 'inscrit', 'secteurs', 'currencies'));
    }


    public function store(Request $request){
        try{

            // dd($request->all());
            DB::beginTransaction();
            $type= $request->input('type');
            $dossier=$request->input('dossier');
            $value=$request->input('value');


            $num = 1;
            $last_num = Avenant::getLast();
            if ($last_num !== null) {
                $num = (int)$last_num->id_av + 1;
            }

            $avenant= new Avenant();
            $avenant->num_a=formWriting('AV', $num, 'N');
            $avenant->type=$type;
            $avenant->statut="A";
            $avenant->num_d=$dossier;
            $avenant->value=$value;
            $avenant->save();

            // if($type=='CM'){
            //     // Create equipement instances
            //     foreach ($request->input('noms_coms') as $key => $nom_com) {
            //         $equipement = new Equipement_Av();
            //         $equipement->num_e = "000" . $key;
            //         $equipement->num_av = $avenant->id_av;
            //         $equipement->nom_com = $nom_com;
            //         $equipement->code_dou = $request->input('codes_douanes')[$key];
            //         $equipement->libelle_dou = $request->input('libelles_douanes')[$key];
            //         $equipement->quantite = $request->input('quantites')[$key];
            //         $equipement->unite = trimOver($request->input('unites')[$key], ' ');
            //         $equipement->prix_unit = trimOver($request->input('pus')[$key], ' ');
            //         $equipement->origine = $request->input('origines')[$key];
            //         $equipement->mont_dev = $request->input('montants')[$key];
            //         // $equipement->demande_id = $demande->id;
            //         $equipement->save();
            //     }
            // }
            DB::commit();


            return redirect()->back()->with('success', "Demande d'avenant effectuée avec succès");

        }catch(Exception $e){
            dd($e);
            DB::rollBack();

            return redirect()->back()->with('danger', $e->getMessage());
        }
    }

    public function avenantAvalider(){

        $avenants= Avenant::where('statut', 'A')->get();

        foreach($avenants as $avenant){
            $dossier= Dossier::find($avenant->num_d);
            $inscrit=User::getUserinfos($dossier->num_p);
            $avenant->inscrit=$inscrit->nom_dem;
            $avenant->dossier=$dossier->num_d;
        }

        return view('pages.avenants_a_valider',compact('avenants'));
    }

    public function previewAvenant($id){
        $avenant= Avenant::find($id);
        $dossier= Dossier::find($avenant->num_d);
        $inscrit=User::getUserinfos($dossier->num_p);
        $avenant->inscrit=$inscrit->nom_dem;
        $equipements = Equipement_av::where('num_av', $avenant->id_av)->get();


        return view('pages.preview_avenant',compact('avenant', 'dossier','equipements'));


    }
    public function validation(Request $request){
        try{
            DB::beginTransaction();
            $type= $request->input('type');
            $avenant=$request->input('avenant');
            $dossier=$request->input('dossier');
            $value=$request->input('value');
            $statut=$request->input('statut');

            $avenant= Avenant::find($avenant);


            $avenant->statut=$statut;
            $avenant->update(array($avenant));

            $demande= Dossier::find($avenant->num_d);
            if($statut=='V'){

                if($avenant->type=='CM' || $avenant->type== 'CA'){

                    $demande->statut='V';

                    $dossier = new Dossier();
                    $dossier_num = 1;

                    $last_dossier = Dossier::getLast();
                    if ($last_dossier !== null) {
                        $dossier_num = $last_dossier->id_dos + 1;
                    }

                    $dossier->num_d = $avenant->num_a;
                    $dossier->num_p = $demande->num_p;
                    $dossier->titre_proj = $demande->titre_proj;
                    $dossier->dirige1 = $demande->dirige1;
                    $dossier->qualite1 = $demande->qualite1;
                    $dossier->nation1 = $demande->nation1;
                    $dossier->rent_int = $demande->rent_int;
                    $dossier->nb_emploi = $demande->nb_emploi;
                    $dossier->ca = $demande->ca;
                    $dossier->statut = $demande->statut;
                    $dossier->mt_invest = trimOver($avenant->value, ' ');
                    $dossier->mt_bank = $demande->mt_bank;
                    $dossier->fond_prop = $demande->fond_prop;
                    $dossier->mt_equip = $demande->mt_equip;
                    $dossier->mt_eq_cfa = $demande->mt_eq_cfa;
                    $dossier->mt_fret = $demande->mt_fret;
                    $dossier->mt_fret_cfa = $demande->mt_fret_cfa;
                    $dossier->f_dem_ori=$demande->f_dem_ori;
                    $dossier->f_nui=$demande->f_nui;
                    $dossier->f_att_im=$demande->f_att_im;
                    $dossier->f_etude_fai = $demande->f_etude_fai;

                    $dossier->f_statuts = $demande->f_statuts;
                    $dossier->f_action = $demande->f_action;
                    $dossier->f_acf = $demande->f_acf;
                    $dossier->f_patente = $demande->f_patente;

                    $dossier->f_cni=$demande->f_cni;
                    $dossier->avenant= $avenant->id_av;
                    $dossier->demande=$demande->demande;
                    $dossier->save();
                    $avenant->dossier_av=$dossier->id_dos;


                    $inscrit=User::getUserinfos($dossier->num_p);

                    $demande->inscrit=$inscrit->nom_dem;
                }
            }
            // Mail::to($inscrit->email)->send(new AvenantValidationEmail($inscrit, $avenant));
            Session::flash('avt',$avenant->id_av);

            DB::commit();
            return redirect()->route('/avenant_a_valider')->with('success','Succès');

        }catch(Exception $e){
            dd($e);
            DB::rollBack();

            return redirect()->back()->with('danger', $e->getMessage());
        }
    }

    public function printValidation(Request $request){

        $avenant= Avenant::find($request->input('avenant'));
        $dossier= Dossier::find($avenant->num_d);
        $inscrit= User::getUserinfos($dossier->num_p);

        $html = view('emails.validation_avenant', compact('avenant','inscrit', 'dossier'))->render();
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('VALIDATION_AVENANT/'.$avenant->num_a.'.pdf');




    }

    public function DossiersAvenant(){

        $user= Session::get('user');
        $avenants=[];
        $tousAvenants=Avenant::where('statut', 'V')->get();
        foreach($tousAvenants as $avenant){
            if($avenant->type== 'CM' || $avenant->type== 'CA'){
                $dossier = Dossier::where('avenant', $avenant->id_av)->where('avis_minfi', 'F')->first();
                if($dossier){
                    $avenants[]= $avenant;
                }

            }else{

                $avenants[]= $avenant;
            }
            $dossier= Dossier::find($avenant->num_d);
            $inscrit=User::getUserinfos($dossier->num_p);
            $avenant->inscrit=$inscrit->nom_dem;
            $avenant->dossier=$dossier->num_d;

        }


        return view('pages.dossiers_avenant', compact('avenants', 'user'));

    }

    public function preview($id){

        $avenant = Avenant::find($id);
        if($avenant->type== "CM"){
            $dossier = Dossier::find($avenant->dossier_av);
        }else{
            $dossier = Dossier::find($avenant->num_d);
        }
        $user = Session::get("user");
        $equipements = Equipement::where('num_d', $dossier->demande)->get();
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;
        $type='';
        if($inscrit->type=="N"){
            $type="NOUVEAU";
        }else{
            $type="ANCIEN";

        }

        return  view('pages.dossier_avenant', compact('dossier', 'equipements', 'type'));

    }

    public function notification($id){

        $dossier = Dossier::find($id);
        $user = Session::get("user");
        $inscrit=User::getUserinfos($dossier->num_p);

        $dossier->inscrit=$inscrit->nom_dem;





        return redirect()->route('/dossiers_a_traiter')->with('success', 'Traitement effectué avec succès');
    }

    public function AvenantGeneres(){
        $Avenants= Avenant::where('fichier_av', NULL)->where('statut', 'V')->get();
        $avenants=[];
        foreach($Avenants as $avenant){
            if($avenant->type== 'CM' || $avenant->type== 'CA'){
                $dossier = Dossier::where('avenant', $avenant->id_av)->where('avis_minfi', 'F')->first();
                if($dossier !== NULL){
                    $avenants[]= $avenant;
                }

            }else{

                $avenants[]= $avenant;
            }
            $dossier= Dossier::find($avenant->num_d);
            $inscrit=User::getUserinfos($dossier->num_p);
            $avenant->inscrit=$inscrit->nom_dem;
            $avenant->dossier=$dossier->num_d;

        }

        return view('pages.avenants_generes', compact('avenants'));

    }

    public function imprimer($id){

        $avenant= Avenant::find($id);
        $dossier = Dossier::find($avenant->num_d);
        $user = Session::get("user");
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;


        return  view('pages.imprimer_avenant', compact('dossier', 'avenant'));

    }

    public function archivage($id){

        $avenant= Avenant::find($id);
        $dossier = Dossier::find($avenant->num_d);




        $user = Session::get("user");
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;


        return  view('pages.archiver_avenant', compact('dossier', 'avenant'));

    }

    public function archiverAvenant(Request $request){
        try{

            DB::beginTransaction();

            $file= $request->file('file');
            $avenant= Avenant::find($request->input('avenant'));
            $unique= $avenant->num_a;
            $avenant->fichier_av=  $unique.$file->getClientOriginalName();

            $avenant->update(array($avenant));
            $file->storeAs('public/Avenants', $unique.$file->getClientOriginalName());

            DB::commit();

            return Redirect::back()->with('success', 'Avenant archivé avec succès');

        }catch(Exception $e){
            DB::rollback();
            return Redirect::back()->with('danger', 'error');

        }
    }

    public function print(Request $request){

        $avenant= Avenant::find($request->input('avenant'));

        $dossier = Dossier::find($avenant->num_d);
        $inscrit=User::getUserinfos($dossier->num_p);
        $type=$inscrit->type;
        $lang=$request->input('lang');



        if($lang=='fr'){
            $html = view('reports.french_avenant_old_enterprise', compact('dossier','inscrit', 'avenant'))->render();

        }

        if($lang=='en'){
            $html = view('reports.english_avenant_old_enterprise', compact('dossier','inscrit', 'avenant'))->render();

        }

        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('printable-page.pdf');

    }
}
