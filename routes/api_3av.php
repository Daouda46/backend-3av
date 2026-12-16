<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\parametrage\FonctionController;
use App\Http\Controllers\parametrage\LocaliteController;
use App\Http\Controllers\parametrage\AnneeBudgetaireController;
use App\Http\Controllers\parametrage\RoleController;
use App\Http\Controllers\parametrage\EmploiController;
use App\Http\Controllers\parametrage\ImagerieController;
use App\Http\Controllers\parametrage\GradeController;
use App\Http\Controllers\parametrage\ActualiteController;
use App\Http\Controllers\parametrage\StructureControlleController;
use App\Http\Controllers\parametrage\AttestationController;
use App\Http\Controllers\parametrage\ServiceController;
use App\Http\Controllers\rapport\RapportController;
use App\Http\Controllers\parametrage\CaisseController;
use App\Http\Controllers\parametrage\CotisationController;
use App\Http\Controllers\parametrage\TrimestreController;
use App\Http\Controllers\prestation\TypePrestationController;
use App\Http\Controllers\prestation\DemandePrestationController;
use App\Http\Controllers\finance\PretController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresenceController;

Route::get('/ping', function () {
    return response()->json([
        'success' => true,
        'message' => 'API OK'
    ]);
});

Route::post('logout', [AuthController::class, 'logout']);

// Présence des utilisateurs (application mobile)
Route::post('/presence/heartbeat', [PresenceController::class, 'heartbeat']);
Route::get('/presence/users', [PresenceController::class, 'index']);
Route::post('change-password', [AuthController::class, 'changePassword']);
Route::get('/personnel_index', [AuthController::class, 'listePersonnel']);
Route::post('importMutualiste', [AuthController::class, 'importMutualiste']);
Route::post('/fonction_store', [AuthController::class, 'store']); 
Route::post('/update-photo', [AuthController::class, 'update_photo']);
Route::put('/personnel_update/{id}', [AuthController::class, 'updateUser']);
Route::delete('/personnel_delete/{id}', [AuthController::class, 'destroy']);

// Gestion des routes des trimestres
Route::get('/trimestre_index', [TrimestreController::class, 'index']);
Route::post('/trimestre_create', [TrimestreController::class, 'create']);
Route::post('/trimestre_store', [TrimestreController::class, 'store']);
Route::get('/trimestre_show/{id}', [TrimestreController::class, 'show']);
Route::put('/trimestre_edit/{id}', [TrimestreController::class, 'edit']);
Route::put('/trimestre_update/{id}', [TrimestreController::class, 'update']);
Route::put('/activer_trimestre/{id}', [TrimestreController::class, 'activer_trimestre']);
Route::put('/desactiver_trimestre/{id}', [TrimestreController::class, 'desactiver_trimestre']);
Route::delete('/trimestre_delete/{id}', [TrimestreController::class, 'delete']);

// Gestion des routes des annee budgetaire
Route::get('/anneebugetaire_index', [AnneeBudgetaireController::class, 'index']);
Route::post('/anneebugetaire_create', [AnneeBudgetaireController::class, 'create']);
Route::post('/anneebugetaire_store', [AnneeBudgetaireController::class, 'store']);
Route::get('/anneebugetaire_show/{id}', [AnneeBudgetaireController::class, 'show']);
Route::put('/anneebugetaire_edit/{id}', [AnneeBudgetaireController::class, 'edit']);
Route::put('/anneebugetaire_update/{id}', [AnneeBudgetaireController::class, 'update']);
Route::put('/activer_anner/{id}', [AnneeBudgetaireController::class, 'activer_anner']);
Route::put('/desactiver_anner/{id}', [AnneeBudgetaireController::class, 'desactiver_anner']);
Route::delete('/anneebugetaire_delete/{id}', [AnneeBudgetaireController::class, 'delete']);


Route::get('/liste_service ', [ServiceController::class, 'liste_service']);
Route::get('/service_index ', [ServiceController::class, 'index']);
Route::post('/service_store', [ServiceController::class, 'store']);
Route::post('/updateServicePost', [ServiceController::class, 'updateServicePost']);
Route::put('/service_update/{id}', [ServiceController::class, 'update']);
Route::delete('/service_delete/{id}', [ServiceController::class, 'destroy']);

Route::get('/rapportCotisation ', [RapportController::class, 'rapportCotisation']);
Route::post('/cotisation_store', [RapportController::class, 'store']);
Route::put('/cotisation_update/{id}', [RapportController::class, 'update']);
Route::delete('/cotisation_delete/{id}', [RapportController::class, 'destroy']);

Route::get('/cotisation_index ', [CotisationController::class, 'index']);
Route::post('/cotisation_store', [CotisationController::class, 'store']);
Route::put('/cotisation_update/{id}', [CotisationController::class, 'update']);
Route::delete('/cotisation_delete/{id}', [CotisationController::class, 'destroy']);

Route::get('/caisse_index ', [CaisseController::class, 'index']);
Route::post('/caisse_store', [CaisseController::class, 'store']);
Route::put('/caisse_update/{id}', [CaisseController::class, 'update']);
Route::delete('/caisse_delete/{id}', [CaisseController::class, 'destroy']);

Route::get('/structure_index ', [StructureControlleController::class, 'index']);
Route::post('/structure_store', [StructureControlleController::class, 'store']);
Route::put('/structure_update/{id}', [StructureControlleController::class, 'update']);
Route::delete('/structure_delete/{id}', [StructureControlleController::class, 'destroy']);

Route::get('/attestation_index ', [AttestationController::class, 'index']);
Route::post('/attestation_store', [AttestationController::class, 'store']);
Route::put('/attestation_update/{id}', [AttestationController::class, 'update']);
Route::delete('/attestation_delete/{id}', [AttestationController::class, 'destroy']);


Route::get('/demande_prestation_index ', [DemandePrestationController::class, 'index']);
Route::post('/demande_prestation_store', [DemandePrestationController::class, 'store']);
Route::put('/demande_prestation_update/{id}', [DemandePrestationController::class, 'update']);
Route::put('/demande_prestation_decision/{id}', [DemandePrestationController::class, 'decisionPrestation']);
Route::delete('/demande_prestation_delete/{id}', [DemandePrestationController::class, 'destroy']);

Route::get('/type_prestation_index', [TypePrestationController::class, 'index']);
Route::post('/type_prestation_store', [TypePrestationController::class, 'store']);
Route::put('/type_prestation_update/{id}', [TypePrestationController::class, 'update']);
Route::delete('/type_prestation_delete/{id}', [TypePrestationController::class, 'destroy']);

Route::get('/fonction_index', [FonctionController::class, 'index']);
Route::post('/fonction_store', [FonctionController::class, 'store']);
Route::put('/fonction_update/{id}', [FonctionController::class, 'update']);
Route::delete('/fonction_delete/{id}', [FonctionController::class, 'destroy']);

Route::get('/localite_index', [LocaliteController::class, 'index']);
Route::post('/localite_store', [LocaliteController::class, 'store']);
Route::put('/localite_update/{id}', [LocaliteController::class, 'update']);
Route::delete('/localite_delete/{id}', [LocaliteController::class, 'destroy']);

/* Route pour les images*/
Route::get('/imagerie_index', [ImagerieController::class, 'index']);
Route::post('/imagerie_store', [ImagerieController::class, 'store']);
Route::put('/imagerie_vise/{id}', [ImagerieController::class, 'decision']);
Route::put('/imagerie_update/{id}', [ImagerieController::class, 'update']);
Route::delete('/imagerie_delete/{id}', [ImagerieController::class, 'destroy']);

/* Route pour les actualités*/
Route::get('/detail_actualite/{actualite_id}', [ActualiteController::class, 'detail_actualite']);
Route::get('/liste_actualites', [ActualiteController::class, 'liste_actualites']);
Route::get('/actualite_index', [ActualiteController::class, 'index']);
Route::post('/actualite_store', [ActualiteController::class, 'store']);
Route::put('/actualite_vise/{id}', [ActualiteController::class, 'decision']);
Route::put('/actualite_update/{id}', [ActualiteController::class, 'update']);
Route::delete('/actualite_delete/{id}', [ActualiteController::class, 'destroy']);

/* Route pour les grade*/
Route::get('/grade_index', [GradeController::class, 'index']);
Route::post('/grade_store', [GradeController::class, 'store']);
Route::put('/grade_vise/{id}', [GradeController::class, 'decision']);
Route::put('/grade_update/{id}', [GradeController::class, 'update']);
Route::delete('/grade_delete/{id}', [GradeController::class, 'destroy']);

/* Route pour les emploi*/
Route::get('/emploi_index', [EmploiController::class, 'index']);
Route::post('/emploi_store', [EmploiController::class, 'store']);
Route::put('/emploi_vise/{id}', [EmploiController::class, 'decision']);
Route::put('/emploi_update/{id}', [EmploiController::class, 'update']);
Route::delete('/emploi_delete/{id}', [EmploiController::class, 'destroy']);

/* Route pour les prêts*/
Route::get('/listeRemboursement', [PretController::class, 'listeRemboursement']);
Route::get('/suivi_pret', [PretController::class, 'suivi_pret']);
Route::get('/pret_index', [PretController::class, 'index']);
Route::post('/rembouserPret', [PretController::class, 'rembouserPret']);
Route::post('/pret_store', [PretController::class, 'store']);
Route::put('/pret_vise/{id}', [PretController::class, 'decision']);
Route::put('/pret_vise_tresorie/{id}', [PretController::class, 'pret_vise_tresorie']);
Route::put('/vise_adherent/{id}', [PretController::class, 'vise_adherent']);
Route::put('/paiement_pret/{id}', [PretController::class, 'paiement_pret']);
Route::put('/activation_pret/{id}', [PretController::class, 'activation_pret']);
Route::put('/pret_update/{id}', [PretController::class, 'update']);
Route::delete('/pret_delete/{id}', [PretController::class, 'destroy']);

/* Route pour les rôles*/
Route::get('/role_index', [RoleController::class, 'index']);
Route::post('/role_store', [RoleController::class, 'store']);
Route::put('/role_update/{id}', [RoleController::class, 'update']);
Route::delete('/role_delete/{id}', [RoleController::class, 'destroy']);