<?php

namespace App\Http\Controllers\finance;

use App\Models\finance\Pret;
use App\Models\parametrage\AnneeBudgetaire;
use App\Models\parametrage\Trimestre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Mail\DemandePretNotification;
use Illuminate\Support\Facades\Mail;
use App\Models\Remboursement;
use Carbon\Carbon;
use DB;



class PretController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {         
        $user_role_id = Auth::user()->role_id;
        $user_id = Auth::user()->id;
        if ($user_role_id == 0) {
            $res = DB::select("SELECT  p.id, p.montant,p.trimestre,p.date_adherent,p.encours,p.fichier,
                p.mode_paiement,p.montant_total,p.statut,p.contact,p.date_president,p.payer,p.date_tresorie,
                CONCAT(u.nom, ' ', u.prenom) AS nom_prenom,p.position,
                u.nom, u.prenom, DATE_FORMAT(p.created_at, '%d-%m-%Y') AS date_emprunt
            FROM prets p
            INNER JOIN users u ON p.user_id = u.id
            INNER JOIN annee_budgetaires AS a ON p.annee = a.annee AND a.encours = 1
            ORDER BY p.id DESC;
            ");       
            return response()->json([
                "pret"=>$res,
            ], 200);
        } 
        else{
            $res = DB::select("SELECT  p.id, p.montant,p.trimestre,p.payer,p.date_tresorie,p.fichier,
                p.mode_paiement,p.montant_total,p.statut,p.contact,p.date_adherent,p.position,
                CONCAT(u.nom, ' ', u.prenom) AS nom_prenom,p.date_president,p.encours,
                u.nom, u.prenom, DATE_FORMAT(p.created_at, '%d-%m-%Y') AS date_emprunt
            FROM prets p
            INNER JOIN users u ON p.user_id = u.id
            INNER JOIN annee_budgetaires AS a ON p.annee = a.annee AND a.encours = 1
            WHERE p.user_id = $user_id
            ORDER BY p.id DESC;
            ");       
            return response()->json([
                "pret"=>$res,
            ], 200);
        }
}
 public function listeRemboursement()
{
    $user = Auth::user();
    $user_role_id = $user->role_id;
    $user_id = $user->id;

 if ($user_role_id == null) {
    $res = DB::select(" SELECT 
    p.user_id,
    u.nom, 
    u.prenom, 
    p.contact, 
    p.mode_paiement,
    DATE_FORMAT(p.created_at, '%d-%m-%Y') AS date_emprunt,
    p.id AS pret_id,
    p.montant_total,
    IFNULL(SUM(r.montant), 0) AS montant_rembourser,
    CAST(p.montant_total / 2 AS UNSIGNED) AS montant_a_rembourser,
    COUNT(r.id) AS nombre_remboursements,
    CASE
        WHEN COUNT(r.id) = 0 THEN 1
        WHEN COUNT(r.id) = 1 THEN 2
        ELSE 0
    END AS trimestre,
    CASE
        WHEN COUNT(r.id) = 0 THEN '1er remboursement'
        WHEN COUNT(r.id) = 1 THEN '2e remboursement'
        ELSE 'Remboursement terminé'
    END AS etape_remboursement,
    CASE
        WHEN IFNULL(SUM(r.montant), 0) >= p.montant_total THEN 1
        ELSE 0
    END AS statut
FROM prets p
LEFT JOIN remboursements r  ON r.pret_id = p.id
INNER JOIN users u 
    ON p.user_id = u.id AND p.statut = 2
GROUP BY 
    p.id, p.user_id, p.montant_total, u.nom, u.prenom, p.mode_paiement, p.contact, p.created_at
ORDER BY p.id DESC;

    ");
} else {
   $res = DB::select(" SELECT 
        p.id AS pret_id,
        p.montant_total,
        r.date_remboursement,
        r.montant AS montant_rembourse,
        (p.montant_total - (
            SELECT COALESCE(SUM(r2.montant), 0) 
            FROM remboursements r2 
            WHERE r2.pret_id = p.id 
            AND r2.date_remboursement <= r.date_remboursement
        )) AS montant_restant,
        (
            SELECT COALESCE(SUM(p2.montant_total), 0)
            FROM prets p2
            WHERE p2.user_id = p.user_id
              AND p2.statut = 2
        ) AS cumul_montant_total
    FROM prets p
    INNER JOIN remboursements r ON r.pret_id = p.id
    WHERE p.user_id = ?
    ORDER BY r.date_remboursement DESC
", [$user_id]);
    }

    return response()->json($res, 200);
}


    public function suivi_pret(){
        $user_id = Auth::user()->id;
         $res = DB::select("SELECT  p.id,p.statut,p.montant,
                 DATE_FORMAT(p.date_president, '%d-%m-%Y') AS date_president,
                 DATE_FORMAT(p.date_tresorie, '%d-%m-%Y') AS date_tresorie,
                 DATE_FORMAT(p.date_adherent, '%d-%m-%Y') AS date_adherent,
                  DATE_FORMAT(p.date_paiement, '%d-%m-%Y') AS date_paiement
            FROM prets p
            INNER JOIN users u ON p.user_id = u.id
            INNER JOIN annee_budgetaires AS a ON p.annee = a.annee AND a.encours = 1
            WHERE p.user_id = $user_id
            -- AND p.encours = 1
            ORDER BY p.id DESC;
            ");       
            return response()->json($res,200);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

     //fonction d'ajout des données
    public function store(Request $request)
    {
          $annee = AnneeBudgetaire::where("encours", 1)->first();
          $trimestre=Trimestre::where("encours",1)->first();

        $anneeEncours = $annee->annee; // récupère la valeur du champ "annee"
        $trimestreEncours = $trimestre->id; // récupère l id du trimestre
        
        $user_id = auth()->id();
         $validator = Validator::make($request->all(), [
            'montant' => 'required',
            'trimestre' => 'required',
            'montant_total' => 'required',
            'mode_paiement' => 'required',
            'contact' => 'required',
            'fichier' => 'file|mimes:jpeg,png,jpg,pdf|max:5120',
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
            
                    if ($file->move(public_path('pret'), $filename)) {
                        $facture_file_path = 'pret/' . $filename;
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => 'Erreur lors du téléchargement du fichier'
                        ], 500);
                    }
                }
             $pret = Pret::create([
                'annee' => $anneeEncours,
                'trimestre_id' => $trimestreEncours,
                'montant' => $request->montant,
                'montant_total' => $request->montant_total,
                'trimestre' => $request->trimestre,
                'contact' => $request->contact,
                'encours' => 1,
                'mode_paiement' => $request->mode_paiement,
                'user_id' => $user_id,
                'fichier' => $facture_file_path,
                
                'created_at' => date("d-m-Y H:i:s"),
                'updated_at' => date("d-m-Y H:i:s"),
            ]);
            return response()->json([
            'status' => 'success',
            'message' => 'Enregistrement éffectué',
        ], 201);
        }
    }
     //fonction de remboursement
   public function rembouserPret(Request $request)
{
    $todayFormatted = date('Y-m-d');
    $annee = AnneeBudgetaire::where("encours", 1)->first();
    $user_id = auth()->id();

    $validator = Validator::make($request->all(), [
        'montant_a_rembourser' => 'required',
        'trimestre' => 'required',
        'pret_id' => 'required|exists:prets,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'validation error',
            'errors' => $validator->errors()
        ], 401);
    }

    // Enregistrement du remboursement
    $remboursement = Remboursement::create([
        'annee' => $annee->annee,
        'montant' => $request->montant_a_rembourser,
        'trimestre' => $request->trimestre,
        'pret_id' => $request->pret_id,
        'date_remboursement' => $todayFormatted,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    // Vérifier la somme des remboursements
    $totalRembourse = Remboursement::where('pret_id', $request->pret_id)->sum('montant');

    $pret = Pret::find($request->pret_id);
        
 
    if ($pret && intval($totalRembourse) == intval($pret->montant_total)) {
    $pret->update([
        'encours' => 0,
         'updated_at' => now()
        ]);
}

    return response()->json([
        'status' => 'success',
        'message' => 'Enregistrement effectué',
    ], 201);
}


 //fonction qui permet de changer la decision du pret
   public function decision(Request $request, Pret $pret,$id)
{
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
        $pret = Pret::findOrFail($id);
        Pret::where('id',$id)->update([
            'statut' => $request->status,
            'montant' => $request->montant,
            'position' => $request->positionPret, //postion:1(president), 2(tresorie) 3(adhérent) 4(paiement)
            'payer' => $request->payer,
            'montant_total' => $request->montantTotal,
            // 'date_tresorie' => $request->date_tresorie,
            'date_president' => $request->date_president,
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
 //fonction qui permet de changer la decision du pret par la tresoriere
   public function pret_vise_tresorie(Request $request, Pret $pret,$id)
{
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
        $pret = Pret::findOrFail($id);
        Pret::where('id',$id)->update([
            'statut' => $request->status,
            'montant' => $request->montant,
            'position' => $request->positionPret, //postion:1(president), 2(tresorie) 3(adhérent) 4(paiement)
            'montant_total' => $request->montantTotal,
            'date_tresorie' => $request->date_tresorie,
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
 //fonction qui permet de changer la decision du pret par la tresoriere
   public function vise_adherent(Request $request, Pret $pret,$id)
{
   $todayFormatted = date('Y-m-d');
    try {
        $pret = Pret::findOrFail($id);
        Pret::where('id',$id)->update([
            'position' => 4, //postion:1(president), 2(tresorie) 3(adhérent) 4(paiement)
            'date_adherent' => $todayFormatted,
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
 //fonction qui permet de valider le paiement
   public function paiement_pret(Request $request, Pret $pret,$id)
{
   $todayFormatted = date('Y-m-d');
    try {
        $pret = Pret::findOrFail($id);
        Pret::where('id',$id)->update([
            'position' => 5,
            'date_tresorie' => $todayFormatted,
            'date_paiement' => $todayFormatted,
            'payer' => $request->payer,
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
 //fonction qui active le trimetre de prélèvement
   public function activation_pret(Request $request, Pret $pret,$id)
{
   $todayFormatted = date('Y-m-d');
    try {
        $pret = Pret::findOrFail($id);
        Pret::where('id',$id)->update([
           
            'trimestre' => $request->trimestre,
            'trimestre_id' => $request->trimestre_id,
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
