<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Promoteur;
use App\Models\LignesEvals;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index(){

        $promoteurs= Promoteur::all();
        return view('pages.planifier_evaluation', compact('promoteurs'));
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
            $last = Evaluation::getLast();
            if ($last !== null) {
                $no = $last->id_cont + 1;
            }



            $evaluation= new Evaluation();
            $evaluation->num_ev=formWriting("EV", $no);
            $evaluation->libelle=$libelle;
            $evaluation->date_fr=$from;
            $evaluation->date_to=$to;
            $evaluation->save();

            foreach ($promoteurs as $index => $promoteur) {
                $ligne = new LignesEvals();
                $ligne->promoteur = $promoteur;
                $ligne->evaluation = $evaluation->id_eval;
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

    public function evaluationsPlanifies(){

        $evaluations= Evaluation::where('date_eff', NULL)->get();
        
        return view('pages.evaluations_planifies', compact('evaluations'));
    }

    public function evaluation($id){
        
        $evaluation= Evaluation::find($id);
        $promoteurs=[];
        $LignesEvals= LignesEvals::where('evaluation', $evaluation->id_eval)->get();
        foreach($LignesEvals as $ligne){
            $promoteur= Promoteur::find($ligne->promoteur);
            $promoteurs[] = $promoteur;
        }
        return view('pages.evaluation', compact('evaluation', 'promoteurs'));
    }

    public function evaluationStore(Request $request){
        try{
            // dd($request->all());
            DB::beginTransaction();

            $idevaluation= $request->input('evaluation');
            $promoteurs= $request->input('promoteurs');
            

            $notes= $request->input('notes');
            $file= $request->file('file');
            
            $unique= uniqid('evaluation');

            $evaluation= Evaluation::find($idevaluation);
            $evaluation->date_eff= date('Y-m-d');
            $evaluation->fichier_ev= $unique.$file->getClientOriginalName();
            $evaluation->update(array($evaluation));

            foreach ($promoteurs as $index => $promoteur) {
                $ligne = LignesEvals::where('evaluation', $evaluation->id_eval)
                                        ->where('promoteur', $promoteur)->first();

                $ligne->note = $notes[$index];
                $ligne->update(array($ligne));

            }
            $file->storeAs('public/evaluations', $unique.$file->getClientOriginalName());

            DB::commit();
            
            return redirect()->route('/evaluations_planifies')->with('success', 'Evaluation effectué avec succès');;

        }catch(Exception $e){

            dd($e);
            DB::rollBack();
            return redirect()->back()->with('danger', 'Une erreur est survenue');

        }
    }
}
