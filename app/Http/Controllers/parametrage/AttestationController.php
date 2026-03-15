<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\Attestation;
use App\Models\parametrage\AnneeBudgetaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class AttestationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  
      public function index()
{
    $res = DB::select("SELECT a.id, a.redevance,
    a.montant, DATE_FORMAT(a.created_at, '%d-%m-%Y') AS date_demande,
    u.nom,u.prenom,u.matricule,
    u.telephone,f.libelle AS fonction,
    e.libelle AS emploi
    FROM attestations a
    INNER JOIN users u ON a.personnel_id = u.id
    LEFT JOIN fonctions f ON u.fonction_id = f.id
    LEFT JOIN emplois e ON u.emploi_id = e.id
    INNER JOIN annee_budgetaires AS an ON a.annee = an.annee AND an.encours = 1
    ORDER BY a.id ASC;
    ");       

    return response()->json( $res,200);
}
    /**
     * Store a newly created resource in storage.
     */

     //Role d'ajout des données
    public function store(Request $request)
    {
        $annee=AnneeBudgetaire::where("encours",1)->get();
         $validator = Validator::make($request->all(), [
            'redevance' => 'required',
            'personnel_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
        } else {
             $attestation = Attestation::create([
                'annee' => $annee[0]->annee,
                'redevance' => $request->redevance,
                'personnel_id' => $request->personnel_id,
                'montant' => $request->montant,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($attestation);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //Attestation de modification des donnée
   public function update(Request $request, Attestation $attestation,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
       'redevance' => 'required',
       'personnel_id' => 'required',
    ]);

    // If validation fails, return a 422 response with the validation errors
    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        // Update the Village with the validated data
        $attestation = Attestation::findOrFail($id);
        Attestation::where('id',$id)->update([
            'redevance' => $request->redevance,
            'personnel_id' => $request->personnel_id,
            'montant' => $request->montant,
        // 'user_id_update' =>Auth::user()->id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $attestation
        ], 200);
        
    } catch (\Exception $e) {
        //Handle any errors that occur during the update
        return response()->json([
            'status' => false,
            'message' => 'Update failed',
            'error' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Remove the specified resource from storage.
     */

     // Attestation de suppression des donnée
    public function destroy(Attestation $attestation,$id)
{
    try {
        // Attempt to delete the Village instance
        $attestation->where("id",$id)->delete();

        // Retourner un message de succes de suppression
        return response()->json([
            'status' => true,
            'message' => 'Suppression effectuée'
        ], 200);
    } catch (\Exception $e) {
        // Handle any errors that occur during the deletion
        return response()->json([
            'status' => false,
            'message' => 'Deletion failed',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
