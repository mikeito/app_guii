<?php

namespace App\Http\Controllers;

use App\Mail\AvisMinfiMail;
use App\Models\Convention;
use App\Models\Dossier;
use App\Models\User;
use App\Models\Equipement;
use App\Models\Recette_param;
use App\Models\Param;
use App\Models\Inscrit;
use App\Models\Secteur;
use App\Models\Traitement;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class ConventionController extends Controller
{
    //

    public function index($id){

        $dossier = Dossier::find($id);
        $user = Session::get("user");
        $equipements = Equipement::where('num_d', $dossier->demande)->get();
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;
        $type='';
        if($dossier->type_conv=="N"){
            $type="NOUVEAU";
        }else{
            $type="ANCIEN";

        }

        return  view('pages.dossier_convention', compact('dossier', 'equipements', 'type'));

    }

    public function draft($id){

        $dossier = Dossier::find($id);
        $user = Session::get("user");
        $equipements = Equipement::where('num_d', $dossier->demande)->get();
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;
        $type='';
        if($dossier->type_conv=="N"){
            $type="NOUVEAU";
        }else{
            $type="ANCIEN";

        }

        return  view('pages.convention_draft', compact('dossier', 'equipements', 'type'));

    }

    public function printDraft(Request $request){

        $dossier = Dossier::find($request->dossier);

        $params= Recette_param::all();


        foreach($params as $param){
            if((int)$param->debut < (int)$dossier->mt_invest && (int)$param->fin >= (int)$dossier->mt_invest){
                $dossier->redevance= ((int)$param->montant);
            }
        }

        $convention= (object)[];
        $convention->num_conv= "________";
        $convention->categorie= $request->input('categorie');
        $param= Param::first();
        $dossier->apme= $dossier->redevance* $param->apme_recette_rate/100;
        $dossier->crc= $dossier->redevance* $param->crc_recette_rate/100;

        $promoteur=User::getUserinfos($dossier->num_p);
        $secteur= Secteur::find($promoteur->secteur);
        $promoteur->secteur=$secteur->libelle;
        $type='N';
        $lang=$request->input('lang');

        // dd($lang);



        if($lang=='fr' && $type=='N'){
            $html = view('reports.french_convention_new_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        if($lang=='fr' && $type=='A'){
            $html = view('reports.french_convention_old_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        if($lang=='en' && $type=='N'){
            $html = view('reports.english_convention_new_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        if($lang=='en' && $type=='A'){
            $html = view('reports.english_convention_old_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        // return $pdf->download('Convention.pdf');

        return $pdf->download('Brouillon N°'.$dossier->num_d.'.pdf');

    }

    public function storeConvention(Request $request){
        try{

            DB::beginTransaction();

            $no = 1;
            $last = Convention::getLast();
            if ($last !== null) {
                $no = $last->id_conv + 1;
            }
            $dossier = Dossier::find($request->input('dossier'));
            $dossier->statut='G';
            $dossier->date_gen=$request->input('date');
            $dossier->update(array($dossier));
            $annee= $request->input('annee');

            $convention= new Convention();
            $convention->num_conv= formWriting('CV',$no, 'N');
            $convention->dossier= $request->input('dossier');
            $convention->date_gen= $request->input('date');
            $convention->categorie= $request->input('categorie');
            $convention->debut= $convention->date_gen;

            $convention->annee= $annee;
            $convention->duree= $request->input('duree');
            $convention->expiration=$convention->annee+ $convention->duree."-". date('m-d');
            $convention->save();

            Traitement::NouveauTraitement($dossier->demande, 'Avis Minfi');


            DB::commit();

            return Redirect::route('/convention')->with('success', 'Rapport envoyé avec succès');

        }catch(Exception $e){
            DB::rollback();
            return Redirect::back()->with('danger', 'error');

        }
    }

    public function updateConvention(Request $request){
        try{

            DB::beginTransaction();

            $convention= Convention::find($request->input('convention'));
            $convention->duree= $request->input('duree');
            $convention->expiration=$convention->annee+ $convention->duree."-". date('m-d');
            $convention->update(array($convention));

            DB::commit();

            return Redirect::route('/rapport/conventions')->with('success', 'Succès');

        }catch(Exception $e){
            dd($e);
            DB::rollback();
            return Redirect::back()->with('danger', 'error');

        }
    }

    public function ConventionsGeneres(){
        $conventions= Convention::where('fichier_conv', NULL)->get();
        foreach($conventions as $convention){
            $dossier = Dossier::find($convention->dossier);
            $convention->dossier= $dossier->num_d."/".$dossier->titre_proj;
        }

        return view('pages.conventions_generees', compact('conventions'));

    }

    public function imprimer($id){

        $convention= Convention::find($id);
        $dossier = Dossier::find($convention->dossier);
        $user = Session::get("user");
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;
        $type='';
        if($dossier->type_conv=="N"){
            $type="NOUVEAU";
        }else{
            $type="ANCIEN";

        }

        return  view('pages.imprimer_convention', compact('dossier', 'convention', 'type'));

    }

    public function duree($id){

        $convention= Convention::find($id);
        $dossier = Dossier::find($convention->dossier);
        $user = Session::get("user");
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;
        $type='';
        if($dossier->type_conv=="N"){
            $type="NOUVEAU";
        }else{
            $type="ANCIEN";

        }

        return  view('pages.duree_convention', compact('dossier', 'convention', 'type'));

    }

    public function archivage($id){

        $convention= Convention::find($id);
        $dossier = Dossier::find($convention->dossier);




        $user = Session::get("user");
        $inscrit=User::getUserinfos($dossier->num_p);
        $dossier->inscrit=$inscrit->nom_dem;
        $type='';
        if($dossier->type_conv=="N"){
            $type="NOUVEAU";
        }else{
            $type="ANCIEN";

        }

        return  view('pages.archiver_convention', compact('dossier', 'convention', 'type'));

    }

    public function archiverConvention(Request $request){
        try{

            DB::beginTransaction();

            $file= $request->file('file');
            $convention= Convention::find($request->input('convention'));
            $dossier= Dossier::find($convention->dossier);
            $dossier->date_ar= $request->input('date');
            $dossier->date_ar= $request->input('date');
            $unique= $convention->num_conv;
            $convention->fichier_conv=  $unique.$file->getClientOriginalName();
            $convention->date_ar= $request->input('date');
            $convention->update(array($convention));
            $file->storeAs('public/Conventions', $unique.$file->getClientOriginalName());

            DB::commit();

            return Redirect::back()->with('success', 'Convention archivé avec succès');

        }catch(Exception $e){
            DB::rollback();
            return Redirect::back()->with('danger', 'error');

        }
    }

    public function printConvention(Request $request){

        $convention= Convention::find($request->input('convention'));
        $dossier = Dossier::find($convention->dossier);

        $params= Recette_param::all();


        foreach($params as $param){
            if((int)$param->debut < (int)$dossier->mt_invest && (int)$param->fin >= (int)$dossier->mt_invest){
                $dossier->redevance= ((int)$param->montant);
            }
        }

        $param= Param::first();
        $dossier->apme= $dossier->redevance* $param->apme_recette_rate/100;
        $dossier->crc= $dossier->redevance* $param->crc_recette_rate/100;

        $promoteur=User::getUserinfos($dossier->num_p);
        $secteur= Secteur::find($promoteur->secteur);
        $promoteur->secteur=$secteur->libelle;
        $type=$dossier->type_conv;
        $lang=$request->input('lang');
        // dd($lang, $type);




        if($lang=='fr' && $type=='N'){
            $html = view('reports.french_convention_new_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        if($lang=='fr' && $type=='A'){
            $html = view('reports.french_convention_old_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        if($lang=='en' && $type=='N'){
            $html = view('reports.english_convention_new_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        if($lang=='en' && $type=='A'){
            $html = view('reports.english_convention_old_enterprise', compact('dossier','promoteur', 'convention'))->render();

        }
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        $totalPages = 15; // This method does not exist, so we need to calculate it manually
        $footer = '<div style="text-align: center; font-size: 10px;">Page {PAGE_NUM} of {PAGE_COUNT}</div>';
        // return $pdf->download('Convention.pdf');

        return $pdf->stream('convention N°'.$convention->num_conv.'.pdf');

    }




    public function notification($id){

        $dossier = Dossier::find($id);
        $user = Session::get("user");
        $equipements = Equipement::where('num_d', $dossier->demande)->get();
        $inscrit=User::getUserinfos($dossier->num_p);

        $dossier->inscrit=$inscrit->nom_dem;

        Mail::to($inscrit->email)->send(new AvisMinfiMail($inscrit, $dossier));


        return redirect()->route('/dossiers_a_traiter')->with('success', 'Traitement effectué avec succès');
    }






    public function conventioninfos(Request $request){

        $convention= Convention::where('dossier',$request->input('dossier'))->first();

       $dossier= Dossier::find($request->input('dossier'));
       $convention->mt_invest=money($dossier->mt_invest);
        return $convention;






    }
}
