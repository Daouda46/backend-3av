<?php

namespace App\Models\parametrage;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnneeBudgetaire extends Model
{
    use HasFactory;
    protected $table = "annee_budgetaires";
    public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = ['annee', 'date_debut','date_fin', 'encours'];
}
