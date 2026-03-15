<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\Caisse;
use App\Models\parametrage\AnneeBudgetaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class CaisseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index() {
    $res = DB::select("
        SELECT
            c.id,
            c.libelle,
            c.annee,
            CAST(c.frais AS UNSIGNED) AS frais,
            CAST(c.montant AS UNSIGNED) AS montant
        FROM caisses c
        ORDER BY c.id DESC
    ");

    return response()->json($res, 200);
}

    /**
     * Store a newly created resource in storage.
     */

     //Caisse d'ajout des données
    public function store(Request $request)
    {
        $annee=AnneeBudgetaire::where("encours",1)->get();
         $validator = Validator::make($request->all(), [
            'montant' => 'required',
            'libelle' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
        } else {
             $caisse = Caisse::create([
                'annee' => $annee[0]->annee,
                'montant' => $request->montant,
                'frais' => $request->frais,
                'libelle' => $request->libelle,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($caisse);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //Caisse de modification des donnée
   public function update(Request $request, Caisse $caisse,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'montant' => 'required',
        'libelle' => 'required',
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
        $caisse = Caisse::findOrFail($id);
        Caisse::where('id',$id)->update([
            'montant' => $request->montant,
            'frais' => $request->frais,
            'libelle' => $request->libelle,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $caisse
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

     // Caisse de suppression des donnée
    public function destroy(Caisse $caisse,$id)
{
    try {
        // Attempt to delete the Village instance
        $caisse->where("id",$id)->delete();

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
