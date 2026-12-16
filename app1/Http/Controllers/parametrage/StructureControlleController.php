<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\StructureController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class StructureControlleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $liste=StructureController::all();
        return response()->json($liste);
    }
    /**
     * Store a newly created resource in storage.
     */

     //StructureController d'ajout des données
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
             $structureController = StructureController::create([
                'code' => $request->code,
                'libelle' => $request->libelle,
                // 'user_id' => Auth::user()->id,
                // 'user_id_update' => Auth::user()->id,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($structureController);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //StructureController de modification des donnée
   public function update(Request $request, StructureController $structureController,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
       // 'code' => 'required',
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
        $structureController = StructureController::findOrFail($id);
        StructureController::where('id',$id)->update([
            'code' => $request->code,
            'libelle' => $request->libelle,
        // 'user_id_update' =>Auth::user()->id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $structureController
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

     // StructureController de suppression des donnée
    public function destroy(StructureController $structureController,$id)
{
    try {
        // Attempt to delete the Village instance
        $structureController->where("id",$id)->delete();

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
