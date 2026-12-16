<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remboursement extends Model
{
    use HasFactory;
     protected $table = "remboursements";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['montant', 'pret_id', 'date_remboursement','trimestre','annee'];
}
