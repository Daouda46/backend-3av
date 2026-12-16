<?php

namespace App\Http\Controllers\prestation;

use App\Models\prestation\TypePrestation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class TypePrestationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $liste=TypePrestation::all();
        return response()->json($liste);
    }
    /**
     * Store a newly created resource in storage.
     */

     //TypePrestation d'ajout des données
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'code' => 'required',
            'libelle' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
        } else {
             $typePrestation = TypePrestation::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                'montant' => $request->montant,
                // 'user_id' => Auth::user()->id,
                // 'user_id_update' => Auth::user()->id,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($typePrestation);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //TypePrestation de modification des donnée
   public function update(Request $request, TypePrestation $typePrestation,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'code' => 'required',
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
        $typePrestation = TypePrestation::findOrFail($id);
        TypePrestation::where('id',$id)->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
            'montant' => $request->montant,
        // 'user_id_update' =>Auth::user()->id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $typePrestation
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

     // TypePrestation de suppression des donnée
    public function destroy(TypePrestation $typePrestation,$id)
{
    try {
        // Attempt to delete the Village instance
        $typePrestation->where("id",$id)->delete();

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
