<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\RapportAnnuel;
use App\Models\Dossier;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class RapportAnnuelController extends Controller
{
    public function index(){
        $user= Session::get('user');
        $dossiers= Dossier::where('num_p', $user->iduser)->get();

        return view('pages.rapport_annuel', compact('dossiers'));
    }

    public function store(Request $request){
        try{
            $user= Session::get('user');
            $file= $request->file('rapport');
            $unique= uniqid('rapport_annuel');

            $no = 1;
            $last = RapportAnnuel::getLast();
            if ($last !== null) {
                $no = $last->id_ra + 1;
            }

            $rapport= new RapportAnnuel();
            $rapport->num_ra= formWriting('RA', $no);
            $rapport->promoteur= $user->iduser;
            $rapport->annee= date('Y');
            $rapport->date_depot= date('Y-m-d');
            $rapport->fichier_ra= $unique.$file->getClientOriginalName();
            $rapport->save();

            $file->storeAs('public/rapportsAnnuel', $unique.$file->getClientOriginalName());


            return Redirect::back()->with('success', 'Rapport envoyé avec succès');

        }catch(Exception $e){
            return Redirect::back()->with('danger', 'error');

        }
    }

    public function Averifier(){

    }

    public function verification(){

    }
}
