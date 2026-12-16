<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Localite extends Model
{
    use HasFactory;
     protected $table = "localites";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['code', 'libelle', 'user_id', 'user_id_updated'];
}
