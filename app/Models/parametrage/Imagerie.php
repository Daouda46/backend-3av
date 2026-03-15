<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Imagerie extends Model
{
    use HasFactory;
      protected $table = "imageries";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['actualite_id', 'fichier','statut'];
}
