<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Caisse extends Model
{
    use HasFactory;
    protected $table = "caisses";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['montant', 'libelle', 'frais', 'annee'];
}
