<?php

namespace App\Http\Controllers;

use App\Models\Controle;
use App\Models\LignesControle;
use App\Models\Promoteur;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControleController extends Controller
{
    public function index(){

        $promoteurs= Promoteur::all();
        return view('pages.planifier_controle', compact('promoteurs'));
    }

    public function planification(Request $request){
        try{

            // dd($request->all());
            DB::beginTransaction();

            $promoteurs= $request->input('promoteurs');
            $libelle= $request->input('libelle');
            $from= $request->input('from');
            $to= $request->input('to');

            $no = 1;
            $last = Controle::getLast();
            if ($last !== null) {
                $no = $last->id_cont + 1;
            }



            $controle= new Controle();
            $controle->num_c=formWriting("CT", $no);
            $controle->libelle=$libelle;
            $controle->date_fr=$from;
            $controle->date_to=$to;
            $controle->save();

            foreach ($promoteurs as $index => $promoteur) {
                $ligne = new LignesControle();
                $ligne->promoteur = $promoteur;
                $ligne->controle = $controle->id_cont;
                $ligne->save();

            }

            

            DB::commit();
            
            return redirect()->back()->with('success', 'Contrôle planifié avec succès');;

        }catch(Exception $e){
            dd($e);
            DB::rollBack();
            return redirect()->back()->with('danger', 'Une erreur est survenue');

        }
    }

    public function controlesPlanifies(){

        $controles= Controle::where('date_eff', NULL)->get();
        
        return view('pages.controles_planifies', compact('controles'));
    }

    public function controle($id){
        
        $controle= Controle::find($id);
        $promoteurs=[];
        $lignesControle= LignesControle::where('controle', $controle->id_cont)->get();
        foreach($lignesControle as $ligne){
            $promoteur= Promoteur::find($ligne->promoteur);
            $promoteurs[] = $promoteur;
        }

        return view('pages.controle', compact('controle', 'promoteurs'));
    }

    public function controleStore(Request $request){
        try{
            // dd($request->all());
            DB::beginTransaction();

            $idcontrole= $request->input('controle');
            $promoteurs= $request->input('promoteurs');
            

            $notes= $request->input('notes');
            $file= $request->file('file');
            
            $unique= uniqid('controle');

            $controle= Controle::find($idcontrole);
            $controle->date_eff= date('Y-m-d');
            $controle->fichier_c= $unique.$file->getClientOriginalName();
            $controle->update(array($controle));

            foreach ($promoteurs as $index => $promoteur) {
                $ligne = LignesControle::where('controle', $controle->id_cont)
                                        ->where('promoteur', $promoteur)->first();

                $ligne->note = $notes[$index];
                $ligne->update(array($ligne));

            }
            $file->storeAs('public/controles', $unique.$file->getClientOriginalName());


            DB::commit();
            
            return redirect()->route('/controles_planifies')->with('success', 'Contrôle effectué avec succès');;

        }catch(Exception $e){

            dd($e);
            DB::rollBack();
            return redirect()->back()->with('danger', 'Une erreur est survenue');

        }
    }
}
