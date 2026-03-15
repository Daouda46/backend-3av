<?php

namespace App\Models\prestation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandePrestation extends Model
{
    use HasFactory;
     protected $table = "demande_prestations";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['type_prestation_id', 'fichier','statut','user_id','observation'];
}
