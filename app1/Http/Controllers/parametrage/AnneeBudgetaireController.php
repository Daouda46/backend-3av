<?php

namespace App\Http\Controllers\parametrage;
use App\Models\parametrage\AnneeBudgetaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AnneeBudgetaireController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return AnneeBudgetaire::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'annee' => 'required',
            'date_debut' => 'required',
            'date_fin' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
        } else {
            
             $user = AnneeBudgetaire::create([
                'annee' => $request->annee,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);

            return response()->json($user);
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
    public function update(Request $request, $id)
    {
         $validator = Validator::make($request->all(), [
            'annee' => 'required',
            'date_debut' => 'required',
            'date_fin' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 401);
            }
             
        else {
            $user = AnneeBudgetaire::where('id', $id)->first();
             $user_status = AnneeBudgetaire::where('id', $id)->update([
                'annee' => $request->annee,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'updated_at' => date("Y-m-d H:i:s"),
            ]);

            return response()->json([
                'status' => $user_status,
                'message' => 'modifié success',
                'user' => $user
                ]);
        }
    }


     public function activer_anner(Request $request, $id)
    {
        
            $annee = AnneeBudgetaire::where('encours', 1)->first();
            if($annee){
                return response()->json([
                'message' => "vous devez desactiver l'annéé en cours ",
                'user' => $annee
                ],400);
            }else{
                 $user_status = AnneeBudgetaire::where('id', $id)->update([
                'encours' => 1,
                ]);

            return response()->json([
                'status' => $user_status,
                'message' => 'changer success',
                'user' => $annee
                ]);
            }
            
    }



      public function desactiver_anner(Request $request, $id)
    {
        
            $annee = AnneeBudgetaire::where('id', $id)->first();
            
                 $user_status = AnneeBudgetaire::where('id', $id)->update([
                'encours' => 0,
                ]);

            return response()->json([
                'status' => $user_status,
                'message' => 'changer success',
                'user' => $annee
                ]);

    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id)
    {
        $user = AnneeBudgetaire::where('id', $id)->first();
        $delete_user = AnneeBudgetaire::where('id', $id)->delete();
        return response()->json([
                'status' => $delete_user,
                'message' => 'supprimé success',
                'user' => $user
                ]);
    }
}
