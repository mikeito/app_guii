<?php

use App\Http\Controllers\AvenantController;
use App\Http\Controllers\ControleController;
use App\Http\Controllers\ConventionController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\DossierController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\NoteServiceController;
use App\Http\Controllers\EquipementController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MinfiController;
use App\Http\Controllers\ReunionController;
use App\Http\Controllers\ParamController;
use App\Http\Controllers\RapportAnnuelController;
use App\Http\Controllers\RecetteController;
use App\Http\Controllers\RelanceController;
use App\Http\Controllers\TraitementController;
use App\Models\Dossier;
use App\Models\Promoteur;
use App\Models\Plat_Param;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;



// ******************************** AUTHENTIFICATION **************************************************
Route::get('/inscription',[InscriptionController::class, 'index'])->name('/inscription');
Route::post('/inscription/store',[InscriptionController::class, 'store'])->name('/inscription/store');

Route::get('/login',[LoginController::class, 'index'])->name('/login');
Route::post('/login/store',[LoginController::class, 'login'])->name('/login/store');


Route::get('/', [LoginController::class, 'index'])->name('/');
Route::get('to_home', [LoginController::class, 'toHome'])->name('to_home');
Route::get('lang/{lang}', [LoginController::class, 'changeLanguage'])->name('lang/{lang}');
Route::get('edit_logout', [LoginController::class, 'editLogout'])->name('edit_logout');
Route::get('change_logout', [LoginController::class, 'changeLogout'])->name('change_logout');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::post('check_session', [LoginController::class, 'checkSession']);


Route::prefix('user')->group(function () {
    Route::post('reset', [UserController::class, 'reset'])->name('user/reset');
    Route::post('change', [UserController::class, 'change'])->name('user/change');
});
// ****************************** ACCEUIL DE LA PLATEFORME ************************************************

Route::get('/home',[HomeController::class, 'index'])->name('/home');
Route::get('/getDash',[HomeController::class, 'getDash'])->name('/getDash');


// ************************* GESTION DES UTILISATEURS **********************************************************
Route::get('/logout',[LoginController::class, 'logout'])->name('/logout');



// *************************** GESTION DES DEMANDES D'AGREMENT *****************************************

// _____ Demande d'agrément
Route::get('/demande', [DemandeController::class, 'index'])->name('/demande');
Route::post('/demande/store', [DemandeController::class, 'store'])->name('/demande/store');
Route::get('/demandes', [DemandeController::class, 'DemandesPromoteurs'])->name('/demandes');
Route::get('/demande/{id}/preview', [DemandeController::class, 'preview']);

// _____ Conformité de la demande
Route::get('/demandes_a_conformer', [DemandeController::class, 'DemandesConformite'])->name('/demandes_a_conformer');
Route::post('/demande/conformite', [DemandeController::class, 'conformite'])->name('/demande/conformite');

// _____ Validation de la demande
Route::get('/demandes_a_valider', [DemandeController::class, 'DemandesValidation'])->name('/demandes_a_valider');
Route::post('/demande/validation', [DemandeController::class, 'validateDemande'])->name('/demande/validation');
Route::post('/demande/print_validation', [DemandeController::class, 'printValidation'])->name('/demande/print_validation');


// _____ Impression rescipisse de dépôt
Route::get('/demande/{id}/rescipisse', [DemandeController::class, 'printRescipisse']);

// ***************************** GESTION DES DOSSIERS *******************************************

// _____ Distribution des dossiers
Route::get('/distribution', [DistributionController::class, 'index'])->name('/distribution');
Route::post('/distribution/store', [DistributionController::class, 'distribution'])->name('/distribution/store');

// _____ Gestion des équipements
Route::get('/ajouter_equipement', [EquipementController::class, 'index'])->name('/ajouter_equipement');
Route::post('/equipement/store', [EquipementController::class, 'store'])->name('/equipement/store');

// _____ Gestion des rapports annuels
Route::get('/rapport_annuel', [RapportAnnuelController::class, 'index'])->name('/rapport_annuel');
Route::post('/rapport_annuel/store', [RapportAnnuelController::class, 'store'])->name('/rapport_annuel/store');

// _____ Traitement des dossiers
Route::get('/dossiers/dossiers_a_traiter', [DossierController::class, 'DossiersTraitement'])->name('/dossiers_a_traiter');
Route::get('/dossier/{id}/traitement', [TraitementController::class, 'index']);
Route::get('/dossier/{id}/fiche_synthetique', [TraitementController::class, 'printFiche']);
Route::post('/dossier/traitement', [TraitementController::class, 'traitement'])->name('/dossier/traitement');

// _____ Avis MINFI
Route::get('/dossiers/dossier_minfi', [DossierController::class, 'DossiersMinfi'])->name('/dossiers_minfi');
Route::get('/dossier/{id}/avis_minfi', [MinfiController::class, 'index']);
Route::post('/dossier/avis_minfi', [MinfiController::class, 'avisMinfi'])->name('/dossier/avis_minfi');

// _____ validation de la convention
Route::get('/dossiers/convention', [DossierController::class, 'DossiersConvention'])->name('/convention');
Route::get('/dossier/{id}/convention', [ConventionController::class, 'index']);
Route::get('/dossier/{id}/draft', [ConventionController::class, 'draft']);
Route::get('/dossiers/convention_generes', [ConventionController::class, 'ConventionsGeneres'])->name('/convention_generes');
Route::get('/dossier/{id}/notification', [ConventionController::class, 'notification']);
Route::post('/dossier/storeConvention', [ConventionController::class, 'storeConvention'])->name('/dossier/storeConvention');
Route::get('/dossier/{id}/imprimer', [ConventionController::class, 'imprimer']);
Route::post('/dossier/printConvention', [ConventionController::class, 'printConvention'])->name('/dossier/printConvention');
Route::post('/dossier/updateConvention', [ConventionController::class, 'updateConvention'])->name('/dossier/updateConvention');
Route::get('/convention/{id}/update', [ConventionController::class, 'duree']);
Route::post('/dossier/printDraft', [ConventionController::class, 'printDraft'])->name('/dossier/printDraft');
Route::get('/dossier/{id}/archiver', [ConventionController::class, 'archivage']);
Route::post('/dossier/archiverConvention', [ConventionController::class, 'archiverConvention'])->name('/dossier/archiverConvention');

// _____ Gestion des relances
Route::get('/dossier/{id}/relance', [RelanceController::class, 'index']);
Route::post('/dossiers/relance/store', [RelanceController::class, 'relance'])->name('/dossiers/relance/store');
Route::get('/dossiers/dossiers_a_relancer', [RelanceController::class, 'DossiersRelance'])->name('/dossiers_a_relancer');
Route::post('/dossier/print_relance', [RelanceController::class, 'printRelance'])->name('dossier/print_relance');
Route::get('/dossier/{id}/relancer', [RelanceController::class, 'relancer']);
Route::post('/dossiers/relancer/store', [RelanceController::class, 'store'])->name('/dossiers/relancer/store');

// ********************************* GESTION DES RECETTES *******************************************

Route::get('/dossiers/recette', [RecetteController::class, 'index'])->name('/recette');
Route::get('/dossiers/recettes_a_valider', [RecetteController::class, 'recettesAttente'])->name('/recettes_a_valider');
Route::post('/dossiers/recette/store', [RecetteController::class, 'store'])->name('/recette/store');
Route::get('/recette/{id}/validation', [RecetteController::class, 'validation']);
Route::post('/dossiers/recette/valider', [RecetteController::class, 'valider'])->name('/recette/valider');

// ******************************** GESTION DES CONTROLES ********************************************

Route::get('/dossiers/planifier_controle', [ControleController::class, 'index'])->name('/planifier_controle');
Route::post('/dossiers/planifier/store', [ControleController::class, 'planification'])->name('/dossiers/planifier/store');
Route::get('/dossiers/controles_planifies', [ControleController::class, 'controlesPlanifies'])->name('/controles_planifies');
Route::get('/dossier/{id}/controle', [ControleController::class, 'controle']);
Route::post('/dossier/controle/store', [ControleController::class, 'controleStore'])->name('/dossier/controle/store');

// ******************************** GESTION DES EVALUATIONS ********************************************

Route::get('/dossiers/planifier_evaluation', [EvaluationController::class, 'index'])->name('/planifier_evaluation');
Route::post('/dossiers/planifier_eval/store', [EvaluationController::class, 'planification'])->name('/dossiers/planifier_eval/store');
Route::get('/dossiers/evaluations_planifies', [EvaluationController::class, 'evaluationsPlanifies'])->name('/evaluations_planifies');
Route::get('/dossier/{id}/evaluation', [EvaluationController::class, 'evaluation']);
Route::post('/dossier/evaluation/store', [EvaluationController::class, 'evaluationStore'])->name('/dossier/evaluation/store');

// ******************************* GESTION DES AVENANTS *******************************************

Route::get('/avenant/demande', [AvenantController::class, 'index'])->name('/demande_avenant');
Route::post('/avenant/store', [AvenantController::class, 'store'])->name('/avenant/store');
Route::get('/avenant/avenant_a_valider', [AvenantController::class, 'avenantAvalider'])->name('/avenant_a_valider');
Route::get('/avenant/{id}/valider', [AvenantController::class, 'previewAvenant']);
Route::post('/avenant/validation/store', [AvenantController::class, 'validation'])->name('/avenant/validation/store');
Route::get('/avenant/avenant_a_generer', [AvenantController::class, 'AvenantGeneres'])->name('/avenant_a_generer');
Route::get('/avenant/{id}/generer', [AvenantController::class, 'preview']);
Route::post('/avenant/printAvenant', [AvenantController::class, 'print'])->name('/avenant/printAvenant');
Route::post('/avenant/print_avenant', [AvenantController::class, 'printValidation'])->name('/dossier/print_avenant');

Route::get('/avenant/{id}/imprimer', [AvenantController::class, 'imprimer']);
Route::get('/avenant/{id}/archiver', [AvenantController::class, 'archivage']);
Route::post('/avenant/archiverAvenant', [AvenantController::class, 'archiverAvenant'])->name('/avenant/archiverAvenant');


// ***************************** GESTION DES NOTES DE SERRVICE ************************************

Route::get('/note_de_service', [NoteServiceController::class, 'index'])->name('/note_de_service');
Route::post('/note_de_service/store', [NoteServiceController::class, 'store'])->name('/note_de_service/store');
Route::get('/note_de_service/liste', [NoteServiceController::class, 'liste'])->name('/note_de_service/liste');
Route::get('/note_de_service/{id}/imprimer', [NoteServiceController::class, 'imprimer']);
Route::post('/note_de_service/impression', [NoteServiceController::class, 'impression'])->name('/note_de_service/impression');
Route::get('/note_de_service/{id}/archiver', [NoteServiceController::class, 'archiver']);
Route::post('/note_de_service/archivage', [NoteServiceController::class, 'impression'])->name('/note_de_service/archivage');

// *************************** GESTION DES REUNIONS ************************************************
Route::get('/planifier_reunion', [ReunionController::class, 'index'])->name('/planifier_reunion');
Route::post('/planifier_reunion/store', [ReunionController::class, 'store'])->name('/planifier_reunion/store');
Route::get('/reunions_planifiees', [ReunionController::class, 'planifies'])->name('/reunions_planifiees');
Route::get('/reunion/{id}/valider', [ReunionController::class, 'validation']);
Route::post('/valider_reunion/store', [ReunionController::class, 'valider'])->name('/valider_reunion/store');


// ************************** GESTION DES UTILISATEURS *******************************************
Route::get('/liste_utilisateur', [UserController::class, 'index'])->name('/liste_utilisateur');
Route::get('/ajouter_utilisateur', [UserController::class, 'ajouter'])->name('/ajouter_utilisateur');
Route::get('/inscrit/{id}/update', [InscriptionController::class, 'updateInscrit']);
Route::post('/inscription/update', [InscriptionController::class, 'update'])->name('/inscription/update');

// ************************** GESTION DES RAPPORTS *******************************************

Route::get('/rapport/inscrits', [RapportController::class, 'index'])->name('/rapport/inscrits');
Route::get('/rapport/investisseurs', [RapportController::class, 'index'])->name('/rapport/investisseurs');
Route::get('/rapport/avenants', [RapportController::class, 'index'])->name('/rapport/avenants');
Route::get('/rapport/conventions', [RapportController::class, 'conventions'])->name('/rapport/conventions');
Route::get('/rapport/utilisateurs', [RapportController::class, 'index'])->name('/rapport/utilisateurs');
Route::get('/rapport/agrements', [RapportController::class, 'index'])->name('/rapport/agrements');
Route::get('/rapport/redevances', [RapportController::class, 'recettes'])->name('/rapport/redevances');
Route::get('/rapport/controles', [RapportController::class, 'controles'])->name('/rapport/controles');
Route::get('/rapport/evaluations', [RapportController::class, 'index'])->name('/rapport/evaluations');
Route::get('/rapport/rapports_annuel', [RapportController::class, 'index'])->name('/rapport/rapports_annuel');
Route::get('/rapport/notes_service', [RapportController::class, 'index'])->name('/rapport/notes_service');
Route::get('/rapport/reunions', [RapportController::class, 'index'])->name('/rapport/reunions');


// ******************************** PARAMETRE DU SYSTEME ******************************************

Route::get('/settings',[ParamController::class, 'index'])->name('/settings');
Route::post('/settings/store',[ParamController::class, 'store'])->name('/settings/store');

// *************************************************************************************************
// ********************************* AJAX QUERIES **************************************************
// *************************************************************************************************

Route::get('/recette_info',[RecetteController::class, 'recetteinfos'])->name('/recette_info');

Route::get('/convention_info',[ConventionController::class, 'conventioninfos'])->name('/convention_info');

// get Plaform Param
Route::get('getPlatParam', static function () {
    return Plat_Param::getPlatParam();
});

// get Dossier
Route::get('getDossier', static function () {
    return Dossier::find(Request::input('dossier'));
});

// get Promoteur
Route::get('getPromoteur', static function () {
    return Promoteur::find(Request::input('promoteur'));
});

// get Equipements

Route::get('/get_equipements',[EquipementController::class, 'getEquipements'])->name('/get_equipements');

Route::get('/toXAF',[EquipementController::class, 'toXAF'])->name('/toXAF');
