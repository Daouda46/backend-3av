<?php

namespace App\Http\Controllers\prestation;

use App\Models\prestation\TypePrestation;
use App\Models\prestation\DemandePrestation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class DemandePrestationController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index()
{
    $user = Auth::user();

    $query = DB::table('demande_prestations as dp')
        ->join('users as u', 'dp.user_id', '=', 'u.id')
        ->join('type_prestations as tp', 'dp.type_prestation_id', '=', 'tp.id')
        ->select(
            'dp.id',
            'dp.type_prestation_id',
            'dp.fichier',
            'dp.statut',
            'tp.libelle',
            'tp.code',
            'tp.montant',
            'u.telephone',
            'u.nom',
            'u.prenom',
            DB::raw("DATE_FORMAT(dp.created_at, '%d-%m-%Y') AS date_demande")
        )
        ->orderByDesc('dp.id');

    if ($user->role_id != 0) {
        $query->where('dp.user_id', $user->id);
    }

    return response()->json($query->get(), 200);
}

        
    /**
     * Store a newly created resource in storage.
     */

     //Actualite d'ajout des données
public function store(Request $request)
{
    $user_id = auth()->id();
    $validator = Validator::make($request->all(), [
        'type_prestation_id' => 'required',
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

        if ($file->move(public_path('prestation'), $filename)) {
            $facture_file_path = 'prestation/' . $filename;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors du téléchargement du fichier'
            ], 500);
        }
    }

    $img = DemandePrestation::create([
        'type_prestation_id' => $request->type_prestation_id,
        'observation' => $request->observation,
        'user_id' => $user_id,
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


 //fonction qui permet de changer la decision du pret
   public function decisionPrestation(Request $request, DemandePrestation $demandePrestation,$id)
{
    $todayFormatted = date('Y-m-d');
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'statut' => 'required',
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
        $pret = DemandePrestation::findOrFail($id);
        DemandePrestation::where('id',$id)->update([
            'statut' => $request->statut,
            'date_president' => $todayFormatted,
            'observation' => $request->observation,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $pret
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
     * Update the specified resource in storage.
     */

public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'type_prestation_id' => 'required',
    ], [
        'type_prestation_id.required' => 'Le type de prestation est obligatoire',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Erreur de validation',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        $demande = DemandePrestation::findOrFail($id);
        
        $updateData = [
            'type_prestation_id' => $request->type_prestation_id,
            'updated_at' => now()
        ];

        // Gestion du fichier seulement si nouveau fichier est envoyé
        if ($request->hasFile('fichier')) {
            // Suppression ancien fichier si existe
            if ($demande->fichier && file_exists(public_path($demande->fichier))) {
                unlink(public_path($demande->fichier));
            }

            $file = $request->file('fichier');
            $filename = 'prestation_'.time().'_'.$id.'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('prestation', $filename, 'public');
            
            $updateData['fichier'] = 'storage/'.$path;
        }

        $demande->update($updateData);

        return response()->json([
            'status' => true,
            'message' => 'Modification réussie',
            'data' => $demande
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Erreur lors de la modification',
            'error' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Remove the specified resource from storage.
     */

     // Demande Prestation de suppression des donnée
    public function destroy(DemandePrestation $demandePrestation,$id)
{
    try {
        // Attempt to delete the Village instance
        $demandePrestation->where("id",$id)->delete();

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
