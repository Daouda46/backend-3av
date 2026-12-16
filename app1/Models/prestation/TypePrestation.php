<?php

namespace App\Models\prestation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypePrestation extends Model
{
     protected $table = "type_prestations";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['code', 'libelle','montant'];
}
