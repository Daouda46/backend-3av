<?php

namespace App\Http\Controllers\parametrage;

use App\Models\parametrage\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $liste=Service::all();
        return response()->json($liste);
    }
  public function liste_service() {
    $res = DB::select(" SELECT  s.id, s.libelle, s.localite,s.couleur, s.image,
            sc.libelle as structure_controlle
        FROM services s
        LEFT JOIN structure_controllers sc ON s.structure_controllers_id = sc.id
        WHERE s.isActive = 1
        ORDER BY 
            CASE 
                WHEN s.libelle = \"N'DA Kacou Joseph Ange\" THEN 0
                ELSE 1
            END,
            s.libelle ASC
        ");

    return response()->json($res, 200);
}

    /**
     * Store a newly created resource in storage.
     */

     //Service d'ajout des données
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
             $facture_file_path = null;
    if ($request->hasFile('fichier')) {
        $file = $request->file('fichier');
        $originalName = preg_replace('/[^A-Za-z0-9\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . $originalName . '.' . $extension;

        if ($file->move(public_path('photo'), $filename)) {
            $facture_file_path = 'photo/' . $filename;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors du téléchargement du fichier'
            ], 500);
        }
    }
             $service = Service::create([
                'image' => $facture_file_path,
                'code' => $request->code,
                'libelle' => $request->libelle,
                'localite' => $request->localite,
                'structure_controllers_id' => $request->structure_controllers_id,
                'couleur' => $request->couleur,
                // 'user_id' => Auth::user()->id,
                // 'user_id_update' => Auth::user()->id,
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);

            return response()->json($service);
        }
    }

    /**
     * Update the specified resource in storage.
     */

 //Service de modification des donnée
   public function update(Request $request, Service $service,$id)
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
         $facture_file_path = null;
    if ($request->hasFile('fichier')) {
        $file = $request->file('fichier');
        $originalName = preg_replace('/[^A-Za-z0-9\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . $originalName . '.' . $extension;

        if ($file->move(public_path('photo'), $filename)) {
            $facture_file_path = 'photo/' . $filename;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors du téléchargement du fichier'
            ], 500);
        }
    }

        $service = Service::findOrFail($id);
        Service::where('id',$id)->update([
            'image' => $facture_file_path,
            'code' => $request->code,
            'libelle' => $request->libelle,
            'localite' => $request->localite,
            'structure_controllers_id' => $request->structure_controllers_id,
            'couleur' => $request->couleur,
        // 'user_id_update' =>Auth::user()->id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $service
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

     // Service de suppression des donnée
    public function destroy(Service $service,$id)
{
    try {
        // Attempt to delete the Village instance
        $service->where("id",$id)->delete();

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
