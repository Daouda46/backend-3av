<?php

namespace App\Http\Controllers\rapport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use DB;


class RapportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function rapportCotisation()
{
    $res = DB::select(" SELECT
    u.id,
    CONCAT(u.nom, ' ', u.prenom) AS nom_prenom,
    u.matricule,
    u.section,
    u.telephone,
    s.libelle AS libelle_service,

    -- Total montant sans intérêts
    COALESCE(SUM(p.montant), 0) AS total_montant,

    -- Total montant avec intérêts
    COALESCE(SUM(p.montant_total), 0) AS montant_total_avec_interet,

    -- Montant déjà remboursé
    COALESCE(SUM(remb.total_rembourse), 0) AS montant_rembourser,

    -- Reste à payer
    (COALESCE(SUM(p.montant_total), 0) - COALESCE(SUM(remb.total_rembourse), 0)) AS reste_a_payer,

    -- Somme des prêts du trimestre en cours
    COALESCE(SUM(
        CASE WHEN t.encours = 1 THEN p.montant_total ELSE 0 END
    ), 0) AS montant_trimestre_encours,

    -- Somme des prêts du trimestre encours divisée par nombre de trimestres
    CAST(COALESCE(SUM(
        CASE 
            WHEN t.encours = 1 THEN p.montant_total / NULLIF(p.trimestre, 0) 
            ELSE 0 
        END
    ), 0) AS UNSIGNED) AS montant_trimestre_encours_divise,

    -- Cotisation du trimestre actif
    COALESCE(c.cotisation_trimestre, 0) AS cotisation_trimestre

FROM users u
LEFT JOIN services s ON u.service_id = s.id
LEFT JOIN prets p 
    ON u.id = p.user_id 
    AND p.statut = 2
    AND p.encours = 1    -- ✅ uniquement les prêts encore en cours
LEFT JOIN trimestres t 
    ON t.id = p.trimestre_id
LEFT JOIN (
    SELECT pret_id, SUM(montant) AS total_rembourse
    FROM remboursements
    GROUP BY pret_id
) remb ON remb.pret_id = p.id

-- Sous-requête pour récupérer la cotisation du trimestre actif
LEFT JOIN (
    SELECT 
        (c.nbre_retraite + c.nbre_deces) * c.montant + c.cotisation AS cotisation_trimestre
    FROM trimestres tr
    INNER JOIN cotisations c ON c.trimestre_id = tr.id
    WHERE tr.encours = 1
    LIMIT 1
) c ON 1=1  -- cross join

GROUP BY 
    u.id, u.nom, u.prenom, u.matricule, u.section, u.telephone, s.libelle, c.cotisation_trimestre
ORDER BY u.nom ASC;

    ");       

    return response()->json( $res, 200);
}


}
