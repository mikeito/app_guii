<?php

namespace App\Http\Controllers;

use App\Models\Controle;
use App\Models\Convention;
use App\Models\Dossier;
use App\Models\Inscrit;
use App\Models\Recette;
use App\Models\User;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index(){

        $dossiers= Dossier::getDossiers(['dossiers.type'=>'C']);
        return view('pages.dossiers', compact('dossiers'));
    }

    public function inscrits(){

        $dossiers= Inscrit::all();
        return view('pages.dossiers', compact('dossiers'));
    }

    public function recettes(){

        $recettes=Recette::get();

        foreach($recettes as $recette){
            $dossier=Dossier::find($recette->num_d);
            $inscrit=User::getUserinfos($dossier->num_p);
            $recette->inscrit= $inscrit->nom_dem;
            $recette->dossier=$dossier->num_d;
            $recette->titre=$dossier->titre_proj;
            // dd($inscrit,$dossier->num_p);

        }
        return view('pages.redevances', compact('recettes'));

    }

    public function controles(){
        $controles= Controle::get();

        return view('pages.controles', compact('controles'));
    }

    public function conventions(){
        $conventions= Convention::all();
        foreach($conventions as $convention){
            $dossier = Dossier::find($convention->dossier);
            $convention->dossier= $dossier->num_d."/".$dossier->titre_proj;
        }

        return view('pages.conventions', compact('conventions'));
    }
}
