<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Helper;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Writer;
use App\Mail\NonValidatedFilesEmail;
use App\Mail\ValidateDemandeEmail;
use App\Models\Demande;
use App\Models\Dossier;
use App\Models\Equipement;
use App\Models\Inscrit;
use App\Models\Promoteur;
use App\Models\Source;
use App\Models\Traitement;
use App\Models\User;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class DemandeController extends Controller
{

    public function index()
    {
        return view('pages.nouvelle_demande');
    }

    // ************************** Toutes les demandes ****************************************
    public function Demandes()
    {

        $user = Session::get("user");
        $demandes = Demande::get();
        return view('pages.liste_demandes', compact('demandes'));
    }

    // ************************* Demandes des promoteurs **************************************

    public function DemandesPromoteurs()
    {

        $user = Session::get("user");
        $demandes = Demande::where('num_p', $user->iduser)->get();
        foreach($demandes as $demande){
            $demandeur= User::getUserinfos($demande->num_p);
            $demande->num= $demandeur->num;
        }

        return view('pages.liste_demandes', compact('demandes'));
    }

    // ************************ Demandes prêtes pour la conformité *****************************

    public function DemandesConformite()
    {

        $user = Session::get("user");
        $demandes = Demande::where('statut', 'D')->get();
        foreach($demandes as $demande){
            $demandeur= User::getUserinfos($demande->num_p);
            $demande->num= $demandeur->num;
        }
        return view('pages.liste_demandes', compact('demandes'));
    }

    // ************************ Demandes prêtes pour la validation *****************************

    public function DemandesValidation()
    {

        $user = Session::get("user");
        $demandes = Demande::where('statut', 'C')->get();
        foreach($demandes as $demande){
            $demandeur= User::getUserinfos($demande->num_p);
            $demande->num= $demandeur->num;
        }
        return view('pages.liste_demandes_a_valider', compact('demandes'));
    }



    // ************************************* Prévisualisation demande *********************************
    public function preview($id)
    {
        $demande = Demande::find($id);
        $user = Session::get("user");
        $demandeur= User::getUserinfos($demande->num_p);        $equipements = Equipement::where('num_d', $demande->id_dos)->get();

        if ($user->promotor !== NULL || $user->inscrit !== NULL) {
            return  view('pages.preview_demande', compact('demande', 'equipements','demandeur'));
        }

        if ($demande->statut == 'D') {
            return view('pages.conformite', compact('demande', 'equipements','demandeur'));
        }
        if ($demande->statut == 'C') {
            return view('pages.validation', compact('demande', 'equipements','demandeur'));
        }
    }

    // ************************************* Enregistrement d'une demande *************************

    public function store(Request $request)
    {
        try {
            // dd($request->all());
            DB::beginTransaction();
            // Validate the request data
            // $validate = $request->validate([
            //     'titre_proj' => 'required',
            //     'dirig1' => 'required',
            //     'qual1' => 'required',
            //     'nat1' => 'required',
            //     'montant_fret' => 'required',
            //     'nb_emp' => 'required',
            //     'ca' => 'required',
            //     'mt_inv' => 'required',
            //     'mt_banq' => 'required',
            //     'rent_int' => 'required',
            //     'fd_propre' => 'required',

            //     'dem_ori' => 'required|mimes:pdf|max:10000',
            //     'dem_cp1' => 'required|mimes:pdf|max:10000',
            //     'dem_cp2' => 'required|mimes:pdf|max:10000',
            //     'dem_cp3' => 'required|mimes:pdf|max:10000',
            //     'nui' => 'required|mimes:pdf|max:10000',
            //     'att_im' => 'required|mimes:pdf|max:10000',
            //     'etude_fai' => 'required|mimes:pdf|max:10000',

            //     'cni' => 'mimes:pdf|max:10000',

            //     'status' => 'mimes:pdf|max:10000',
            //     'action' => 'mimes:pdf|max:10000',
            //     'acf' => 'mimes:pdf|max:10000',
            //     'patente' => 'mimes:pdf|max:10000',

            // ]);

            $promoteur = Session::get("user");
            // Create a new demande instance
            // dd($promoteur->genre)
            $no = 1;
            $last = Demande::getLast();
            if ($last !== null) {
                $no = $last->id_dos + 1;
            }

            $demande = new Demande();
            $demande->num_d = formWriting('DEM',$no);
            $demande->num_p = $promoteur->iduser;

            $demande->date_dem = $request->input('date');
            $demande->titre_proj = $request->input('titre_proj');
            $demande->dirige1 = $request->input('dirig1');
            $demande->qualite1 = $request->input('qual1');
            $demande->nation1 = $request->input('nat1');
            $demande->dirige2 = $request->input('dirig2');
            $demande->qualite2 = $request->input('qual2');
            $demande->nation2 = $request->input('nat2');
            $demande->dirige3 = $request->input('dirig3');
            $demande->qualite3 = $request->input('qual3');
            $demande->nation3 = $request->input('nat3');
            $demande->nb_emploi = $request->input('nb_emp');
            $demande->ca = trimOver($request->input('ca'), ' ');
            $demande->van= trimOver($request->input('van'), ' ');
            $demande->statut = 'D';
            $demande->mt_invest = trimOver($request->input('mt_inv'), ' ');
            $demande->mt_bank = trimOver($request->input('mt_banq'), ' ');
            $demande->fond_prop = trimOver($request->input('fd_propre'), ' ');
            $demande->mt_equip = trimOver($request->input('total_dollar'), ' ');
            $demande->rent_int = trimOver($request->input('rent_int'), ' ');
            $demande->mt_eq_cfa = trimOver($request->input('total_dollar'), ' ');
            $demande->mt_fret = trimOver($request->input('montant_fret'), ' ');
            $demande->mt_fret_cfa = trimOver($request->input('montant_fret'), ' ');
            $unique = uniqid('DOS');

            // Retrieve file names and store them in demande table
            $demande->f_dem_ori = $unique . $request->file('dem_ori')->getClientOriginalName();
            $demande->f_nui = $unique . $request->file('nui')->getClientOriginalName();
            $demande->f_att_im = $unique . $request->file('att_im')->getClientOriginalName();
            $demande->f_rccm = $unique . $request->file('rccm')->getClientOriginalName();
            $demande->f_etude_fai = $unique . $request->file('etude_fai')->getClientOriginalName();
            if($promoteur->genre=='M'){
                $demande->f_statuts = $unique . $request->file('statuts')->getClientOriginalName();
                $demande->f_action = $unique . $request->file('action')->getClientOriginalName();
                $demande->f_acf = $unique . $request->file('acf')->getClientOriginalName();
                $demande->f_patente = $unique . $request->file('patente')->getClientOriginalName();

            }else{
                $demande->f_cni = $unique . $request->file('cni')->getClientOriginalName();
            }
            $amounts= $request->input('montants');

            // dd($demande->id_dos);
            $demande->save(); // Save first to get the id_dos generated

            if($request->input('libelles')){

                foreach ($request->input('libelles') as $key => $libelle) {

                    $source = new Source();
                    $source->dossier = $demande->id_dos;
                    $source->libelle = $libelle;
                    $source->montant = $amounts[$key];
                    $source->save();
                }
            }

            // $demande->save();

            // Create equipement instances


            

            Traitement::NouveauTraitement($demande->id_dos, "Demande d'agrément");

            DB::commit();

            // Save files to storage (after commit so that files are uploaded only on db success)
            $files = $request->allFiles();

            foreach ($files as $file) {
                $filename = $unique . $file->getClientOriginalName();
                $file->storeAs('public/demandes/', $filename);
            }

            // Redirect to a success page
            return redirect()->route('/demande')->with('success', 'demande enregistrée avec succès');;
        } catch (Exception $e) {
            // dd($e);
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }
    }

    // ************************************** Conformer une demande ***************************************

    public function conformite(Request $request)
    {
        try {
            DB::beginTransaction();

            $filesM = array(
                "Demande d'agrément",
                "Numéro d'identifiant unique",
                "Attestion d'immatriculation",
                "Etude de faisabilité",

                "Statut",
                "Patente",
                "Attestation de conformité fiscale",
                "Liste des actionnaires",
            );
            $filesP = array(
                "Demande d'agrément",
                "Numéro d'identifiant unique",
                "Attestion d'immatriculation",
                "Etude de faisabilité",

                "CNI certifiée"
            );
            $demande = Demande::find($request->input('demande'));
            $demande->date_conf = $request->input('date');
            $demandeur= User::getUserinfos($demande->num_p);
            if($demandeur->genre=="M"){
                $files= $filesM;
            }else{
                $files= $filesP;
            }
            if (array_diff($files, $request->input('files'))) {
                $diff = array_diff($files, $request->input('files'));

                $demande->statut = 'N';
                $demande->update(array($demande));

            } else {
                $demande->statut = 'C';
                $demande->update(array($demande));

            }



            DB::commit();
            return redirect()->route('/demandes_a_conformer')->with('success', 'Conformité validé avec succès');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }
    }

    // ************************************ Validation d'une demande ******************************

    public function validateDemande(Request $request)
    {
        try {
            DB::beginTransaction();

            $filesM = array(
                "Demande d'agrément",
                "Numéro d'identifiant unique",
                "Attestion d'immatriculation",
                "Etude de faisabilité",

                "Statut",
                "Patente",
                "Etude de faisabilité",
                "Liste des actionnaires",
            );
            $filesP = array(
                "Demande d'agrément",
                "Numéro d'identifiant unique",
                "Attestion d'immatriculation",
                "Etude de faisabilité",
                "CNI certifiée"
            );
            $demande = Demande::find($request->input('demande'));
            $demande->date_val = $request->input('date');
            $demandeur= User::getUserinfos($demande->num_p);
            if($demandeur->genre=="M"){
                $files= $filesM;
            }else{
                $files= $filesP;
            }
            // dd($request->all(), $demande);
            if (array_diff($files, $request->input('files'))) {
                $diff = array_diff($files, $request->input('files'));
                // Mail::to($demandeur->email)->send(new NonValidatedFilesEmail($diff));

                $demande->statut = 'N';
                $demande->update(array($demande));

                Session::flash("conformite", $demande->id_dos);

            } else {

                $demande->statut='V';
                $demande->conformite='C';
                $demande->update(array($demande));
                if($demandeur->type=="I"){
                    $inscrit= Inscrit::find( $demandeur->id_ins);
                    $inscrit->statut='V';
                    $inscrit->update(array($inscrit));

                    // ******** L'inscrit devient un promoteur ******************
                    $no = 1;
                    $last = Promoteur::getLast();
                    if ($last !== null) {
                        $no = $last->id_promo + 1;
                    }
                    $promoteur = new Promoteur();
                    $promoteur->nump = formWriting('APME', $no);
                    $promoteur->nom_dem = $inscrit->nom_dem;
                    $promoteur->dom_siege = $inscrit->dom_siege;
                    $promoteur->sexe = $inscrit->sexe;
                    $promoteur->type = $inscrit->type;
                    $promoteur->secteur = $inscrit->secteur;
                    $promoteur->site_web = $inscrit->site_web;
                    $promoteur->tel = $inscrit->tel;
                    $promoteur->cnircmm = $inscrit->cnircmm;
                    $promoteur->lieu_cni = $inscrit->lieu_cni;
                    $promoteur->dirigeant = $inscrit->dirigeant;
                    $promoteur->adresse = $inscrit->adresse;
                    $promoteur->nat_jur = $inscrit->nat_jur;
                    $promoteur->genre = $inscrit->genre;
                    $promoteur->email = $inscrit->email;
                    $promoteur->nation = $inscrit->nation;
                    $promoteur->date_cni = $inscrit->date_cni;
                    $promoteur->date_ins = $inscrit->date_ins;
                    $promoteur->date_val = $request->input('date');
                    // $promoteur->statut = $inscrit->statut;
                    $promoteur->niu = $inscrit->niu;
                    $promoteur->inscrit=$inscrit->id_ins;
                    $promoteur->save();

                    $user= User::getUser($demande->num_p);
                    $user->promotor=$promoteur->id_promo;
                    $user->inscrit=NULL;
                    $user->privilege=6;
                    $user->update(array($user));
                }



                // ************ La demande devient un dossier *****************************

                $dossier = new Dossier();
                $dossier_num = 1;
                $last_dossier = Dossier::getLast();
                if ($last_dossier !== null) {
                    $dossier_num = $last_dossier->id_dos + 1;
                }

                $dossier->num_d = formWriting('DS',$dossier_num);
                $dossier->num_p = $demande->num_p;
                $dossier->titre_proj = $demande->titre_proj;
                $dossier->dirige1 = $demande->dirige1;
                $dossier->qualite1 = $demande->qualite1;
                $dossier->nation1 = $demande->nation1;
                $dossier->rent_int = $demande->rent_int;
                $dossier->van = $demande->van;
                $dossier->nb_emploi = $demande->nb_emploi;
                $dossier->ca = $demande->ca;
                $dossier->statut = $demande->statut;
                $dossier->date_dem = $demande->date_dem;
                $dossier->date_conf = $demande->date_conf;
                $dossier->date_val = $demande->date_val;
                $dossier->mt_invest = $demande->mt_invest;
                $dossier->mt_bank = $demande->mt_bank;
                $dossier->fond_prop = $demande->fond_prop;
                $dossier->mt_equip = $demande->mt_equip;
                $dossier->mt_eq_cfa = $demande->mt_eq_cfa;
                $dossier->mt_fret = $demande->mt_fret;
                $dossier->mt_fret_cfa = $demande->mt_fret_cfa;

                $dossier->f_dem_ori=$demande->f_dem_ori;
                $dossier->f_nui=$demande->f_nui;
                $dossier->f_rccm=$demande->f_rccm;
                $dossier->f_att_im=$demande->f_att_im;
                $dossier->f_etude_fai = $demande->f_etude_fai;

                $dossier->f_statuts = $demande->f_statuts;
                $dossier->f_action = $demande->f_action;
                $dossier->f_acf = $demande->f_acf;
                $dossier->f_patente = $demande->f_patente;

                $dossier->f_cni=$demande->f_cni;

                $dossier->demande=$demande->id_dos;
                $dossier->save();

                Source::where('dossier', $dossier->demande)->update(['dossier' => $dossier->id_dos]);

                Session::flash('validation', $dossier->id_dos);
                // ********************* Envoie du mail de validation au promoteur ****************************

                // Mail::to($demandeur->email)->send(new ValidateDemandeEmail($dossier, $demandeur));

            }
            Traitement::NouveauTraitement($demande->id_dos, 'Validation du dossier');
            DB::commit();
            return redirect()->route('/demandes_a_valider')->with('success', 'Validation effectué avec succès');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('danger', $e->getMessage());
        }
    }

    public function printValidation(Request $request){
        // dd($request->all());;
        $dossier= Dossier::find($request->input('dossier'));
        $promoteur= User::getUserinfos($dossier->num_p);

        $html = view('emails.demande_valide', compact('dossier','promoteur'))->render();
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('VALIDATION/'.$dossier->num_d.'.pdf');




    }

    public function printRescipisse($id){
        $demande= Demande::find($id);
        $filesM = array(
            "Demande d'agrément",
            "Numéro d'identifiant unique",
            "Attestion d'immatriculation",
            "Etude de faisabilité",

            "Statut",
            "Patente",
            "Etude de faisabilité",
            "Liste des actionnaires",
        );
        $filesP = array(
            "Demande d'agrément",
            "Numéro d'identifiant unique",
            "Attestion d'immatriculation",
            "Etude de faisabilité",
            "CNI certifiée"
        );
        $demandeur= User::getUserinfos($demande->num_p);
        if($demandeur->genre=="M"){
            $files= $filesM;
        }else{
            $files= $filesP;
        }
        $inscrit=$demandeur;
        // Create a new PDF instance

        $html = view('reports.rescipisse_depot', compact('demande','files', 'inscrit'))->render();
        $pdf = Pdf::loadHTML($html);
        // Set the paper size and orientation
        $pdf->setPaper('A4', 'portrait');
//         $data = 'https://www.guii.com'.$demande->id_dos;
//         $qrCode = new QrCode('Hello, world!');

// // Set the size of the QR code
//         $qrCode->setSize(200);

//         // Set the error correction level
//         $qrCode->setErrorCorrectionLevel(new \Endroid\QrCode\ErrorCorrectionLevel\High());

//         // Generate the QR code image
//         $qrCodeImage = $qrCode->writeString();


        // Traitement::NouveauTraitement($demande->id_dos, 'Impression du rescipisse de dépot');

        // Return the PDF as a response
        return $pdf->download('RECEIPT/'.$demande->num_d.'.pdf');
    }
}
