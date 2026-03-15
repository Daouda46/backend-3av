<?php

namespace App\Models\finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pret extends Model
{
    use HasFactory;
     protected $table = "prets";
     protected $fillable = [
        'montant', 'trimestre','trimestre_id','annee',
        'user_id','montant_total',
        'mode_paiement','contact','encours'];
}
