<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promoteur;
use App\Models\LignesControle;
use App\Models\Dossier;
use App\Models\Reunion;
use App\Models\Traitement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index(){
        $promoteurs= Promoteur::count();
        $visites= LignesControle::distinct('promoteur')->count();
        $traitees= Dossier::where('statut', 'G')->count();
        $sessions= Reunion::count();
        $delai= "2.4";

        // dd(Session::get('user'));
        return view("pages.home", compact('promoteurs', 'visites', 'traitees','sessions', 'delai'))->render();
    }

    public function getDash(Request $request){
        $promoteurs= Promoteur::where('created_at', '<', $request->date)->count();
        $visites= LignesControle::where('created_at', '<', $request->date)->distinct('promoteur')->count();
        $traitees= Dossier::where('created_at', '<', $request->date)->where('statut', 'G')->count();
        $sessions= Reunion::where('created_at', '<', $request->date)->count();
        $delai= Traitement::where('date_sortie','<', $request->date)->avg(DB::raw("DATEDIFF(date_entree, date_sortie)"));
        // $delai= rand(1, 5);

        return  response()->json([
            'promoteurs' => $promoteurs,
            'visites' => $visites,
            'traitees' => $traitees,
            'sessions' => $sessions,
            'delai' => (int)$delai,
        ]);
    }
}
