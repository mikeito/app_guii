<?php

namespace App\Http\Controllers;

use App\Models\Dossier;
use App\Models\LignesReunion;
use App\Models\Promoteur;
use App\Models\Reunion;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReunionController extends Controller
{
    public function index(){

        $dossiers= Dossier::all();

        return view('pages.planifier_reunion', compact('dossiers'));

    }

        public function store(Request $request){
            try{
                // dd($request->all());
                DB::beginTransaction();

                $no = 1;
                $last = Reunion::getLast();
                if ($last !== null) {
                    $no = $last->id_re + 1;
                }


                $reunion= new Reunion();
                $reunion->num_re= formWriting('RE', $no);
                $reunion->object= $request->input('objet');
                $reunion->date_to= $request->input('to');
                $reunion->date_fr= $request->input('from');
                $reunion->save();

                $dossiers = $request->input('dossiers');


                foreach ($dossiers as $index => $dossier) {
                    $ligne = new LignesReunion();
                    $ligne->dossier = $dossier;
                    $ligne->reunion = $reunion->id_re;
                    $ligne->save();

                }



                DB::commit();
                return redirect()->back()->with('success', 'La reunion a été ajouté');

            }catch(Exception $e){
                dd($e);
                DB::rollback();
                return redirect()->back()->with('danger', 'Une erreur est urvenu lors de la planification');
            }
        }

    public function planifies(){

        $reunions= Reunion::where('date_eff', NULL)->get();


        return view('pages.reunions_planifiees', compact('reunions'));

    }

    public function validation($id){
        $reunion = Reunion::find($id);
        $dossiers=[];
        $lignesReunion= LignesReunion::where('reunion', $reunion->id_re)->get();
        foreach($lignesReunion as $ligne){
            $dossier= Dossier::find($ligne->dossier);
            $dossiers[] = $dossier;
        }

        return view('pages.valider_reunion', compact('reunion', 'dossiers'));

    }

    public function valider(Request $request){
        try{

            DB::beginTransaction();
            $file= $request->file('file');

            $unique= uniqid('reunion');
            $reunion= Reunion::find($request->input('reunion'));
            $reunion->date_eff= date('Y-m-d');
            $reunion->fichier_re=  $unique.$file->getClientOriginalName();
            $reunion->update(array($reunion));

            $file->storeAs('public/reunions', $unique.$file->getClientOriginalName());

            DB::commit();

            return redirect()->route('/reunions_planifiees')->with('success', 'La reunion a été validé');

        }catch(Exception $e){
            dd($e);
            DB::rollback();
            return redirect()->back()->with('danger', 'Erreur');


        }


    }
}
