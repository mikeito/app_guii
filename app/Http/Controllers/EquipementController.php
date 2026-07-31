<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dossier;
use App\Models\Equipement;
use App\Models\Currencies;
use Exception;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Session;

class EquipementController extends Controller
{
    public function index(){

        $user= Session::get('user');
        $currencies= Currencies::getCurrencies();
        $dossiers= Dossier::where('num_p', $user->iduser)->get();
        return view('pages.ajouter_equipement', compact('dossiers', 'currencies'));
    }



    public function getEquipements(Request $request){
        return Equipement::where('num_d', $request->input('dossier'))->get();
    }

    public function store(Request $request){
        try {
            DB::beginTransaction();
            $dossier=$request->input('dossier');
            if($request->input('noms_coms')){

                foreach ($request->input('noms_coms') as $key => $nom_com) {
                    $no = 1;
                    $last = Equipement::getLast();
                    if ($last !== null) {
                        $no = $last->id_equip + 1;
                    }

                    $equipement = new Equipement();
                    $equipement->num_e = formWriting('EQ', $no);
                    $equipement->num_d = $dossier;
                    $equipement->nom_com = $nom_com;
                    $equipement->code_dou = $request->input('codes_douanes')[$key];
                    $equipement->currency = $request->input('currency')[$key];
                    $equipement->libelle_dou = $request->input('libelles_douanes')[$key];
                    $equipement->quantite = $request->input('quantites')[$key];
                    $equipement->unite = trimOver($request->input('unites')[$key], ' ');
                    $equipement->prix_unit = trimOver($request->input('pus')[$key], ' ');
                    $equipement->origine = $request->input('origines')[$key];
                    $equipement->mont_dev = $request->input('montants')[$key];
                    // $equipement->demande_id = $demande->id;
                    $equipement->save();
                }
            }

            DB::commit();

            // Redirect to a success page
            return redirect()->back()->with('success', 'équipement enregistré avec succès');;
        } catch (Exception $e) {
            DB::rollBack();
            // dd($e);
            return redirect()->back()->with('danger', $e->getMessage());
        }
    }

    public function toXAF(Request $request){
        $currency= $request->currency;
        $amount= $request->amount;
        if($currency){
            $client = new \GuzzleHttp\Client(['verify' => false]);
            $response = $client->get('https://v6.exchangerate-api.com/v6/f600a97fbdcd19d77bea67b6/pair/'.$currency.'/XAF/'.$amount);

            $data = json_decode($response->getBody()->getContents(), true);
            return $data['conversion_result'];

        }
        return false;

    }




}
