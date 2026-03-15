<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attestation extends Model
{
    use HasFactory;
    protected $table = "attestations";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['redevance', 'personnel_id','montant','annee'];
}
