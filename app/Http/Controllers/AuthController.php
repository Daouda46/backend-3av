<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\parametrage\Fonction;
use App\Models\parametrage\Grade;
use App\Models\parametrage\Emploi;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login','register']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $credentials = request(['matricule', 'password']);
        //$credentials = $request->only(['matricule', 'password']);

        if (! $token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
         $user = User::where('matricule', $request->get('matricule'))->first();
         if (!$access_token = Auth::attempt($credentials)) {
                return response()->json(['message' => 'Ces identifiants ne corespondent à aucun enregistrement'], 400);
            }
         // Présence : heure de connexion (voir PresenceController)
         DB::table('users')->where('id', $user->id)->update([
             'last_login_at' => now(),
             'last_seen_at' => now(),
         ]);
        return $this->respondWithToken(
            ['access_token'=>$access_token, 'user'=>$user, 'status'=> 200]);
        //return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        // Présence : heure de déconnexion (voir PresenceController)
        if ($current = auth()->user()) {
            DB::table('users')->where('id', $current->id)->update(['last_logout_at' => now()]);
        }
        auth()->logout();

        return response()->json([
            'message' => 'Successfully logged out', 
            'status'=>200]);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json($token  );
        // return response()->json([
        //     'access_token' => $token,
        //     'token_type' => 'bearer',
        //     'expires_in' => auth()->factory()->getTTL() * 60
        // ]);
    }

        public function register(Request $request)
    {
        $pwd= 'password';
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required',
            // 'email' => 'required|string|email|max:255|unique:users',
           // 'password' => 'required|string|min:6',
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
            $user = User::create([
                'image' => $facture_file_path,
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'section' => $request->section,
                'telephone' => $request->telephone,
                'email' => $request->email,
                'role_id' => $request->role_id,
                'fonction_id' => $request->fonction_id,
                'matricule' => $request->matricule,
                'service_id' => $request->service_id,
                'emploi_id' => $request->emploi_id,
                'grade_id' => $request->grade_id,
                'password' => Hash::make($pwd),
                'first_connexion' => 0,
            ]);

             $token = Auth::login($user);
            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully',
                'user' => $user,
                 'access_token' => $token,
                'type' => 'bearer',
            ]);
        }
    }
     //fonction de modification des donnée
   public function updateUser(Request $request, User $user,$id)
{
    // Validate the request data
    $validator = Validator::make($request->all(), [
        'nom' => 'required',
        'prenom' => 'required',
        'matricule' => 'required',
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
        $user = User::findOrFail($id);
        User::where('id',$id)->update([
           'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'section' => $request->section,
            'role_id' => $request->role_id,
            'first_connexion' => 0,
            // 'first_connexion' => $request->first_connexion,
            'localite_id' => $request->localite_id,
            'matricule' => $request->matricule,
            'service_id' => $request->service_id,
            'emploi_id' => $request->emploi_id,
            'fonction_id' => $request->fonction_id,
            'grade_id' => $request->grade_id,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);

        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $user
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
    public function update_photo(Request $request,){

        $validator = Validator::make($request->all(), [
        'image' => 'file|mimes:jpeg,png,jpg,pdf|max:5120',
    ]);
           if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
    $facture_file_path = null;
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $originalName = preg_replace('/[^A-Za-z0-9\-]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . $originalName . '.' . $extension;
        if ($file->move(public_path('profile'), $filename)) {
            $facture_file_path = 'profile/' . $filename;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Erreur lors du téléchargement du fichier'
            ], 500);
        }
    }
    $user_id = Auth::user()->id;
        $user = User::findOrFail($user_id);
        User::where('id',$user_id)->update([
           
            'image' => $facture_file_path,
            'updated_at' => date("Y-m-d H:i:s"),
        ]);
        $user->refresh();
        // Retourner un message de succes de modification
        return response()->json([
            'status' => true,
            'message' => 'Modification éffectué',
            'data' => $user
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
  public function listePersonnel()
{
    $res = DB::select("SELECT  u.id, 
            u.nom, 
            u.prenom,
            u.email,
            u.service_id,
            s.couleur,
            u.matricule,
            u.section,
            u.telephone, 
            u.fonction_id, 
            u.emploi_id, 
            u.grade_id, 
            u.image, 
            u.role_id, 
            s.libelle AS libelle_service,
            r.libelle AS libelle_role,
            f.libelle AS fonction,
            e.libelle AS emploi,
            g.libelle AS grade
        FROM users u
        LEFT JOIN roles r ON u.role_id = r.id
        LEFT JOIN services s ON u.service_id = s.id
        LEFT JOIN fonctions f ON u.fonction_id = f.id
        LEFT JOIN emplois e ON u.emploi_id = e.id
        LEFT JOIN grades g ON u.grade_id = g.id
        ORDER BY u.nom ASC
    ");       

    return response()->json([
        "user" => $res,
    ], 200);
}
 /**
     * Modifier le mot de passe de l'utilisateur connecté
     */
    public function changePassword(Request $request)
    {
        // Validation des champs
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required',
        ]);

        $user = Auth::user();

        // Vérifier le mot de passe actuel
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Le mot de passe actuel est incorrect.'
            ], 400);
        }

        // Mettre à jour le nouveau mot de passe
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'message' => 'Mot de passe modifié avec succès.'
        ], 200);
    }

         // User de suppression des donnée
    public function destroy(User $user,$id)
{
    try {
        // Attempt to delete the Village instance
        $user->where("id",$id)->delete();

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
public function importMutualiste1(Request $request)
{
    $pwd = 'password';
   
    $roleId = 3;

    try {
        $data = $request->all();

        foreach ($data as $index => $item) {
            // Nettoyer et séparer le champ NOM
            $fullName = trim($item['NOM'] ?? '');
            $parts = explode(' ', $fullName, 2);
            $nom = $parts[0] ?? 'Inconnu';
            $prenom = $parts[1] ?? '';

          
       
            // Créer l'utilisateur
            User::create([
                'matricule' => $item['MATRICULE'] ?? 'MATRICULE-'. $index,
                'section' => $item['SECTION'] ?? 'SECTION-'. $index,
                'nom' => $nom,
                'prenom' => $prenom,
              'first_connexion' => 0,
                'role_id' => $roleId,
                'password' => Hash::make($pwd),
            ]);
        }

        return response()->json(['message' => 'Importation réussie !'], 200);

    } catch (\Exception $e) {
        \Log::error('Erreur importMutualiste : ' . $e->getMessage());
        return response()->json(['message' => 'Erreur serveur', 'error' => $e->getMessage()], 500);
    }
}

public function importMutualiste(Request $request)
{
    $pwd = 'password';
    $roleId = 3;
    $first_connexion = 0;

    try {
        $data = $request->all();

        foreach ($data as $index => $item) {
            // Nettoyer et séparer le champ NOM
            $fullName = trim($item['NOM'] ?? '');
            $parts = explode(' ', $fullName, 2);
            $nom = $parts[0] ?? 'Inconnu';
            $prenom = $parts[1] ?? '';

            // Extraire le code de la fonction
            $fonctionRaw = trim($item['FONCTION'] ?? '');
            $fonctionParts = explode(' ', $fonctionRaw, 2); 
            $codeFonction = $fonctionParts[0] ?? null; // Ex: DIRE1

            // Chercher l'ID correspondant dans la table Fonction
            $fonctionId = null;
            if ($codeFonction) {
                $fonction =Fonction::where('code', $codeFonction)->first();
                $fonctionId = $fonction?->id;
            }
            // Extraire le code de la grade
            $gradeRaw = trim($item['GRADE'] ?? '');
            $gradeParts = explode(' ', $gradeRaw, 2); 
            $codegrade = $gradeParts[0] ?? null; // Ex: DIRE1

            // Chercher l'ID correspondant dans la table grade
            $gradeId = null;
            if ($codegrade) {
                $grade =Grade::where('code', $codegrade)->first();
                $gradeId = $grade?->id;
            }
            // Extraire le code de la grade
            $emploiRaw = trim($item['EMPLOI'] ?? '');
            $emploiParts = explode(' ', $emploiRaw, 2); 
            $codeemploi = $emploiParts[0] ?? null; // Ex: DIRE1

            // Chercher l'ID correspondant dans la table emploi
            $emploiId = null;
            if ($codeemploi) {
                $emploi =Emploi::where('code', $codeemploi)->first();
                $emploiId = $emploi?->id;
            }

            // Créer l'utilisateur
            User::create([
                'matricule'    => $item['MATRICULE'] ?? 'MATRICULE-' . $index,
                'telephone'    => $item['NUMERO'] ?? 'NUMERO-'. $index,
                'section' => $item['SECTION'] ?? 'SECTION-'. $index,
                'nom'          => $nom,
                'prenom'       => $prenom,
                'role_id'      => $roleId,
                'fonction_id'  => $fonctionId,
                'grade_id'  => $gradeId,
                'emploi_id'  => $emploiId,
                'first_connexion' => $first_connexion,
                'password'     => Hash::make($pwd),
            ]);
        }

        return response()->json(['message' => 'Importation réussie !'], 200);

    } catch (\Exception $e) {
        \Log::error('Erreur importMutualiste : ' . $e->getMessage());
        return response()->json(['message' => 'Erreur serveur', 'error' => $e->getMessage()], 500);
    }
}


}
