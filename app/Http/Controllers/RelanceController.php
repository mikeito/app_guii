<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class RelanceController extends Controller
{
    public function index($id){
        $dossier= Dossier::find($id);
        $promoteur= User::getUserinfos($dossier->num_p);
        $dossier->promoteur= $promoteur->num."/".$promoteur->dem;

        return view('pages.relance', compact('dossier'));

    }

    public function relance(Request $request){
        $dossier= Dossier::find($request->input('dossier'));
        $dossier->statut='R';
        $dossier->relance= $dossier->relance+1;
        $dossier->justif= $request->input("justif");

        $dossier->update(array($dossier));

        Session::flash('relance', $dossier->id_dos);
        return Redirect::route("/convention")->with('success', 'relance effectué avec succés');


    }
    public function printRelance(Request $request){
        // dd($request->all());;
        $dossier= Dossier::find($request->input('dossier'));
        $inscrit= User::getUserinfos($dossier->num_p);
        $justif=$dossier->justif;

        $html = view('emails.relance', compact('dossier','justif', 'inscrit'))->render();
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('RELANCE/'.$dossier->num_d.'.pdf');




    }

    public function DossiersRelance(){
        $user= Session::get('user');
        $dossiers=Dossier::getDossiers(['dossiers.statut'=> 'R', 'dossiers.num_p'=> $user->iduser]);

        return view('pages.dossiers_a_relancer', compact('dossiers'));

    }

    public function relancer($id){
        $dossier= Dossier::getDossier($id);
        return view('pages.relancer', compact('dossier'));
    }

    public function store(Request $request){
        $dossier= Dossier::find(request()->input('dossier'));
        $promoteur= Session::get('user');

        $dossier->nb_emploi = $request->input('nb_emp');
        $dossier->ca = trimOver($request->input('ca'), ' ');
        $dossier->statut = 'V';
        $dossier->mt_invest = trimOver($request->input('mt_inv'), ' ');
        $dossier->mt_bank = trimOver($request->input('mt_banq'), ' ');
        $dossier->fond_prop = trimOver($request->input('fd_propre'), ' ');
        $dossier->mt_equip = trimOver($request->input('total_dollar'), ' ');
        $dossier->rent_int = trimOver($request->input('rent_int'), ' ');
        $dossier->mt_eq_cfa = trimOver($request->input('total_dollar'), ' ');
        $dossier->mt_fret = trimOver($request->input('montant_fret'), ' ');
        $dossier->mt_fret_cfa = trimOver($request->input('montant_fret'), ' ');
        $unique = time('DOS');

        // Retrieve file names and store them in demande table
        $dossier->f_dem_ori = $unique . $request->file('dem_ori')->getClientOriginalName();
        $dossier->f_nui = $unique . $request->file('nui')->getClientOriginalName();
        $dossier->f_att_im = $unique . $request->file('att_im')->getClientOriginalName();
        $dossier->f_etude_fai = $unique . $request->file('etude_fai')->getClientOriginalName();
        if($promoteur->genre=='M'){
            $dossier->f_statuts = $unique . $request->file('status')->getClientOriginalName();
            $dossier->f_action = $unique . $request->file('action')->getClientOriginalName();
            $dossier->f_acf = $unique . $request->file('acf')->getClientOriginalName();
            $dossier->f_patente = $unique . $request->file('patente')->getClientOriginalName();

        }else{
            $dossier->f_cni = $unique . $request->file('patente')->getClientOriginalName();

        }

        $dossier->update(array($dossier));
        // Save files to storage
        $files = $request->allFiles();

        foreach ($files as $file) {
            $filename = $unique . $file->getClientOriginalName();
            $file->storeAs('public/demandes/', $filename);
        }

        return redirect()->route('/dossiers_a_relancer')->with('success', 'dossier relancé avec succès');;

    }
}

