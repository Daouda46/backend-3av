<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\Cotisation;
use App\Models\parametrage\AnneeBudgetaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class CotisationController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index() {
    $res = DB::select("SELECT  
    c.id,
    CAST(c.cotisation AS UNSIGNED) AS cotisation,
    CAST(c.nbre_retraite AS UNSIGNED) AS nbre_retraite,
    CAST(c.montant AS UNSIGNED) AS montant,
    CAST(c.nbre_deces AS UNSIGNED) AS nbre_deces,
    t.encours,
    ab.annee,
    CONCAT(t.trimestre, ' ', ab.annee) AS trimestre,
    CAST(((c.nbre_retraite + c.nbre_deces) * c.montant + c.cotisation) AS UNSIGNED) AS total
    FROM cotisations c
    INNER JOIN annee_budgetaires ab ON ab.id = c.annee_id
    INNER JOIN trimestres t ON t.id = c.trimestre_id
   -- WHERE t.encours = 1
    ORDER BY c.id DESC;
    ");
    
        return response()->json($res, 200);
    }
    /**
     * Store a newly created resource in storage.
     */

     //Cotisation d'ajout des données
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'trimestre_id' => 'required',
            'annee_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
        } else {
            $montant=2000;
             $cotisation = Cotisation::create([
                'trimestre_id' => $request->trimestre_id,
                'cotisation' => $request->cotisation,
                'annee_id' => $request->annee_id,
                'nbre_retraite' => $request->nbre_retraite,
                'nbre_deces' => $request->nbre_deces,
                'montant' => $montant,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($cotisation);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //Cotisation de modification des donnée
   public function update(Request $request, Cotisation $cotisation,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'trimestre_id' => 'required',
        'annee_id' => 'required',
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
        $cotisation = Cotisation::findOrFail($id);
        Cotisation::where('id',$id)->update([
            'trimestre_id' => $request->trimestre_id,
            'annee_id' => $request->annee_id,
            'nbre_retraite' => $request->nbre_retraite,
            'nbre_deces' => $request->nbre_deces,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $cotisation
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

     // Cotisation de suppression des donnée
    public function destroy(Cotisation $cotisation,$id)
{
    try {
        // Attempt to delete the Village instance
        $cotisation->where("id",$id)->delete();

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
