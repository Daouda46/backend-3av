<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trimestre extends Model
{
    use HasFactory;
    protected $table = "trimestres";
    public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['annee', 'date_debut','date_fin','encours','trimestre'];
}
