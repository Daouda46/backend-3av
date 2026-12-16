<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\Actualite;
use App\Models\parametrage\Imagerie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class ImagerieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index() {
    $res = DB::select("
        SELECT im.id, im.actualite_id, im.fichier, actu.title,actu.statut,actu.description
        FROM imageries AS im
        INNER JOIN actualites AS actu ON im.actualite_id = actu.id
        ORDER BY im.id DESC
    ");
    
    return response()->json($res, 200);
}
        
    /**
     * Store a newly created resource in storage.
     */

     //Actualite d'ajout des données
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'actualite_id' => 'required',
        'fichier' => 'file|mimes:jpeg,png,jpg,pdf|max:5120',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'validation error',
            'errors' => $validator->errors()
        ], 422);
    }

    $facture_file_path = null;
    if ($request->hasFile('fichier')) {
        $file = $request->file('fichier');
        $originalName = preg_replace('/[^A-Za-z0-9\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . $originalName . '.' . $extension;

        if ($file->move(public_path('actualite'), $filename)) {
            $facture_file_path = 'actualite/' . $filename;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors du téléchargement du fichier'
            ], 500);
        }
    }

    $img = Imagerie::create([
        'actualite_id' => $request->actualite_id,
        'fichier' => $facture_file_path,
        'statut' => 1,
        'created_at' => date("d-m-Y H:i:s"),
        'updated_at' => date("d-m-Y H:i:s"),
    ]);

    return response()->json([
        'status' => true,
        'data' => $img
    ], 201);
}


    /**
     * Update the specified resource in storage.
     */

 //Imagerie de modification des donnée
   public function update(Request $request, Imagerie $imagerie,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'actualite_id' => 'required',
        //'description' => 'required',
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
         $facture_file_path = null;

    if ($request->hasFile('fichier')) {
        $file = $request->file('fichier');
        $originalName = preg_replace('/[^A-Za-z0-9\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . $originalName . '.' . $extension;

        if ($file->move(public_path('actualite'), $filename)) {
            $facture_file_path = 'actualite/' . $filename;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors du téléchargement du fichier'
            ], 500);
        }
    }
        // Update the Village with the validated data
        $img = Imagerie::findOrFail($id);
        Imagerie::where('id',$id)->update([
            'actualite_id' => $request->actualite_id,
            'fichier' => $facture_file_path,
            // 'statut' => 1,
            'user_id_updated' =>Auth::user()->id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $img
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

     // Imagerie de suppression des donnée
    public function destroy(Imagerie $imagerie,$id)
{
    try {
        // Attempt to delete the Village instance
        $imagerie->where("id",$id)->delete();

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
