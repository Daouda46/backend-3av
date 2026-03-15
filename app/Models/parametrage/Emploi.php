<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emploi extends Model
{
    use HasFactory;

    protected $table = "emplois";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['code', 'libelle', 'user_id', 'user_updated_id'];
}
