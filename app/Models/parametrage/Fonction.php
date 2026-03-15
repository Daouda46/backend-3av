<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{
    use HasFactory;
    protected $table = "fonctions";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['code', 'libelle', 'user_id', 'user_id_update'];
}
