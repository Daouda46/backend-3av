<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class ActualiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $liste=Actualite::all();
        return response()->json($liste);
    }
public function liste_actualites() {
    $res = DB::select(" SELECT  actu.id,actu.title, actu.description,
            im.id AS image_id,im.fichier
        FROM (SELECT  i.*, 
                ROW_NUMBER() OVER (PARTITION BY i.actualite_id ORDER BY i.id DESC) as row_num
            FROM imageries i
            ) im
        JOIN actualites actu ON actu.id = im.actualite_id
        WHERE im.row_num <= 2 AND actu.statut = 1
        ORDER BY actu.id DESC, im.id DESC");
    
        return response()->json($res, 200);
    }
public function detail_actualite($actualite_id)
{
    $res = DB::select("
        SELECT 
            actu.id, 
            actu.title, 
            actu.description, 
            im.fichier
        FROM actualites actu
        LEFT JOIN imageries im ON im.actualite_id = actu.id
        WHERE actu.id = ? AND actu.statut = 1
        ORDER BY im.id DESC
    ", [$actualite_id]);

    return response()->json($res, 200);
}
    /**
     * Store a newly created resource in storage.
     */

     //Actualite d'ajout des données
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
        } else {
             $actualite = Actualite::create([
                'title' => $request->title,
                'description' => $request->description,
                'statut' => 1,
                 'user_id' => Auth::user()->id,
                 'user_id_updated' => Auth::user()->id,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($actualite, 200);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //Actualite de modification des donnée
   public function update(Request $request, Actualite $actualite,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'description' => 'required',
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
        $actualite = Actualite::findOrFail($id);
        Actualite::where('id',$id)->update([
            'title' => $request->title,
            'description' => $request->description,
             'statut' =>$request->statut,
            'user_id_updated' =>Auth::user()->id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $actualite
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

     // Actualite de suppression des donnée
    public function destroy(Actualite $actualite,$id)
{
    try {
        // Attempt to delete the Village instance
        $actualite->where("id",$id)->delete();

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
