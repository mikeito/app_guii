<?php

namespace App\Http\Controllers;

use App\Mail\InscritCreatedMail;
use App\Models\Inscrit;
use App\Models\Secteur;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class InscriptionController extends Controller
{
    public function index(){
        $secteurs= Secteur::all();
        return view('pages.inscription', compact('secteurs'));
    }

    public function updateInscrit($id){
        $inscrit = Inscrit::find($id);
        $secteurs= Secteur::all();

        return view('pages.modifier_inscrit', compact('inscrit','secteurs'));
    }


    public function store(Request $request){
        try{
            DB::beginTransaction();
            // dd($request->all());


            // Enregistrement des données dans la table inscrits
            $inscrit = new Inscrit();
            $inscrit->nom_dem = $request->input('nom');
            $inscrit->dom_siege = $request->input('dom_sie');
            $inscrit->sexe = $request->input('sexe');
            $inscrit->type = $request->input('type');
            $inscrit->secteur = $request->input('secteur');
            $inscrit->site_web = $request->input('site_web');
            $inscrit->tel = $request->input('telephone');
            $inscrit->cnircmm = $request->input('cni_rccm');
            $inscrit->lieu_cni = $request->input('lieu_cni_rccm');
            $inscrit->dirigeant = $request->input('dirigeant');
            $inscrit->adresse = $request->input('adresse');
            $inscrit->nat_jur = $request->input('nat_jur');
            $inscrit->genre = $request->input('genre');
            $inscrit->email = $request->input('email');
            $inscrit->nation = $request->input('nation');
            $inscrit->date_ins = $request->input('date');
            $inscrit->date_cni = $request->input('date_cni_rccm');
            $inscrit->statut = 'N';
            $inscrit->niu = $request->input('nui');
            // Génération d'un numéro d'inscrit unique
            $no = 1;
            $last = Inscrit::getLast();
            if ($last !== null) {
                $no = $last->id_ins + 1;
            }
            $inscrit->num_i = formWriting('INS', $no);

            $inscrit->save();

            // dd('here2');

            // Création d'un utilisateur dans la table users
            $no = 1;
            $last = User::getLast();
            if ($last !== null) {
                $no = $last->iduser + 1;
            }
            $user = new User();
            $user->username = formWriting('GUII',$no, 'N');
            $user->email = $request->input('email');
            $password= str_pad(rand(1, 99999), 10, '0', STR_PAD_LEFT);
            $user->password = bcrypt($password); // Génération d'un mot de passe aléatoire
            $user->privilege = 1; // Attribut par défaut, à modifier en fonction de vos besoins
            $user->inscrit = $inscrit->id_ins; // Attribut par défaut, à modifier en fonction de vos besoins
            $user->save();

            // Envoi d'un email à l'inscrit avec ses identifiants
             Mail::to($inscrit->email)->send(new InscritCreatedMail($inscrit, $user, $password));

            DB::commit();

            return redirect()->route('/login')->with('success', 'Inscrit créé avec succès!');

        }catch(Exception $e){
            dd($e);
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }

    }

    public function update(Request $request){
        try{
            DB::beginTransaction();
            // dd($request->all());


            // Enregistrement des données dans la table inscrits
            $inscrit = new Inscrit();
            $inscrit->nom_dem = $request->input('nom');
            $inscrit->dom_siege = $request->input('dom_sie');
            $inscrit->sexe = $request->input('sexe');
            $inscrit->type = $request->input('type');
            $inscrit->secteur = $request->input('secteur');
            $inscrit->site_web = $request->input('site_web');
            $inscrit->tel = $request->input('telephone');
            $inscrit->cnircmm = $request->input('cni_rccm');
            $inscrit->lieu_cni = $request->input('lieu_cni_rccm');
            $inscrit->dirigeant = $request->input('dirigeant');
            $inscrit->adresse = $request->input('adresse');
            $inscrit->nat_jur = $request->input('nat_jur');
            $inscrit->genre = $request->input('genre');
            $inscrit->email = $request->input('email');
            $inscrit->nation = $request->input('nation');
            $inscrit->date_ins = $request->input('date');
            $inscrit->date_cni = $request->input('date_cni_rccm');
            $inscrit->statut = 'N';
            $inscrit->niu = $request->input('nui');
            // Génération d'un numéro d'inscrit unique
            $no = 1;
            $last = Inscrit::getLast();
            if ($last !== null) {
                $no = $last->id_ins + 1;
            }
            $inscrit->num_i = formWriting('INS', $no);

            $inscrit->save();

            // dd('here2');

            // Création d'un utilisateur dans la table users
            $no = 1;
            $last = User::getLast();
            if ($last !== null) {
                $no = $last->iduser + 1;
            }
            $user = new User();
            $user->username = formWriting('GUII',$no, 'N');
            $user->email = $request->input('email');
            $password= str_pad(rand(1, 99999), 10, '0', STR_PAD_LEFT);
            $user->password = bcrypt($password); // Génération d'un mot de passe aléatoire
            $user->privilege = 1; // Attribut par défaut, à modifier en fonction de vos besoins
            $user->inscrit = $inscrit->id_ins; // Attribut par défaut, à modifier en fonction de vos besoins
            $user->save();

            // Envoi d'un email à l'inscrit avec ses identifiants
            Mail::to($inscrit->email)->send(new InscritCreatedMail($inscrit, $user, $password));

            DB::commit();

            return redirect()->route('/login')->with('success', 'Inscrit créé avec succès!');

        }catch(Exception $e){
            dd($e);
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }

    }
}
