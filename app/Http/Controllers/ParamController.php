<?php

namespace App\Http\Controllers;

use App\Models\Param;
use App\Models\Recette_param;
use App\Models\Signataires;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ParamController extends Controller
{
    public function index(){
        $param=Param::first();

        $recette_params= Recette_param::all();
        $signataires= Signataires::all();
        return view('pages.setting', compact('param' , 'signataires', 'recette_params'));
    }

    public function store(Request $request){
        try{
            DB::beginTransaction();


            $setting= Param::first();

            $setting->temps_inscrits=$request->input('time_block');
            $setting->crc_recette_rate=$request->input('crc_rate');
            $setting->apme_recette_rate=$request->input('apme_rate');
            $setting->penalite_rate=$request->input('penalite_rate');
            $setting->update(array($setting));
            

            $starts = $request->input('starts');
            $ends = $request->input('ends');
            $amounts = $request->input('amounts');

            Recette_param::query()->delete();

            foreach ($starts as $index => $start) {
                $param_tab = new Recette_param();

                $param_tab->debut = trimOver($start,' ');
                $param_tab->fin = trimOver($ends[$index],' ');

                $param_tab->montant = $amounts[$index];


                $param_tab->save();
            }
            $libelles = $request->input('libelles');
            $emails = $request->input('emails');

            Signataires::query()->delete();

            foreach ($libelles as $index => $libelle) {
                $signataire = new Signataires();
                $signataire->libelle = $libelle;
                $signataire->email = $emails[$index];
                $signataire->save();
            }



            DB::commit();

            return redirect()->back()->with('success', 'Succès');

        }catch(Exception $e){
            DB::rollBack();
            dd($e);
        }
    }
}
