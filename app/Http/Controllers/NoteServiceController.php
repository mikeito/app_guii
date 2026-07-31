<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Signataires;
use App\Models\Dossier;
use App\Models\User;
use App\Models\NoteService;
use App\Models\LignesNote;
use App\Models\Param;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class NoteServiceController extends Controller
{
    public function index(){
        $signataires= Signataires::all();
        $dossiers= Dossier::getDossiers(['dossiers.statut'=> 'G']);

        return view('pages.note_de_service', compact('signataires', 'dossiers'));
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();


            $no = 1;
            $last = NoteService::getLast();
            if ($last !== null) {
                $no = $last->id_nt + 1;
            }

            $note= new NoteService();
            $note->num_nt= formWriting('NS', $no);
            $note->date_depot= date('Y-m-d');
            $note->date_fr= $request->input('from');
            $note->date_to= $request->input('to');
            $note->save();

            $dossiers = $request->input('dossiers');


                foreach ($dossiers as $index => $dossier) {
                    $ligne = new LignesNote();
                    $ligne->dossier = $dossier;
                    $ligne->note_service = $note->id_nt;
                    $ligne->save();

                }
            DB::commit();



            return Redirect::back()->with('success', 'Note de service enregistré avec succès');

        }catch(Exception $e){
            DB::rollback();
            dd($e);
        }
    }

    public function liste(){
        $notes= NoteService::where('statut', 'P')->get();
        return view('pages.notes_planifiees', compact('notes'));
    }

    public function imprimer($id){
        $note= NoteService::find($id);
        $signataires= Signataires::all();
        return view('pages.imprimer_note', compact('note', 'signataires'));
    }
    public function archiver($id){
        $note= NoteService::find($id);
        $signataires= Signataires::all();
        return view('pages.archiver_note', compact('note', 'signataires'));
    }

    public function archivage(){

    }

    public function impression(Request $request){

        $note= NoteService::find($request->note);
        $lignesNote= LignesNote::where('note_service', $note->id_nt)->get();
        $signataire= Signataires::find($request->signataire);
        $dossiers= [];
        $promoteurs= [];
        foreach($lignesNote as $ligne){
            $dossier= Dossier::find($ligne->dossier);
            $promoteur= User::getUserInfos($dossier->num_p);
            $dossier->ville=$promoteur->adresse;
            $promoteurs[]=$promoteur;
            $dossiers[]=$dossier;
        }
        $init= Param::first()->init_conv;
        $already= Dossier::where('statut', 'G')->count();


        $html = view('reports.Modele_note_service', compact('note','promoteurs', 'dossiers', 'signataire', 'init', 'already'))->render();

        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        // return $pdf->download('Convention.pdf');

        return $pdf->download('Note N°'.$note->num_nt."/".$signataire->libelle.'.pdf');
    }
}
