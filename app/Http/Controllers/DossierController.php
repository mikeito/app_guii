<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use Illuminate\Support\Facades\Session;

class DossierController extends Controller
{
    public function DossiersTraitement(){

        $user= Session::get('user');
        $dossiers=Dossier::getDossiers(['dossiers.statut'=> 'D','dossiers.traitant'=> $user->iduser]);

        return view('pages.dossiers_traitement', compact('dossiers', 'user'));
    }

    public function DossiersMinfi(){

        $user= Session::get('user');
        $dossiers=Dossier::getDossiers(['dossiers.statut'=> 'T']);

        return view('pages.dossiers_minfi', compact('dossiers', 'user'));


    }
    public function DossiersConvention(){

        $user= Session::get('user');
        $dossiers=Dossier::getDossiers(['dossiers.statut'=> 'M', 'dossiers.convention'=> NULL]);

        return view('pages.dossiers_convention', compact('dossiers', 'user'));

    }

    public function DossiersMinMesa(){

        $user= Session::get('user');
        $dossier=Dossier::where('statut', 'M')->get();
        
        return view('pages.dossiers_minmesa', compact('dossier', 'user'));

    }

    public function DossierValides(){

        $user= Session::get('user');
        $dossier=Dossier::getDossiers(['dossiers.statut'=> 'V']);
        return view('pages.dossiers_valides', compact('dossier', 'user'));

    }


}
