<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotisation extends Model
{
    use HasFactory;
    protected $table = "cotisations";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['trimestre_id', 'annee_id', 'nbre_retraite', 'nbre_deces','montant','cotisation'];
}
