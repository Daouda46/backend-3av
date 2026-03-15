<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $table = "roles";
    
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['code', 'libelle'];
}
