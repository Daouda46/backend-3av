<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Présence des utilisateurs de l'application mobile.
 *
 * Un utilisateur est « en ligne » si l'application a envoyé un signal
 * (heartbeat) depuis moins de ONLINE_WINDOW minutes ET qu'il ne s'est pas
 * déconnecté depuis sa dernière connexion.
 */
class PresenceController extends Controller
{
    /** Délai (minutes) sans signal au-delà duquel on considère l'utilisateur parti. */
    const ONLINE_WINDOW = 3;

    /**
     * POST /presence/heartbeat
     * Body (optionnel) : since = date ISO de la dernière vérification.
     * Retourne les utilisateurs connectés depuis `since` (pour l'alerte).
     */
    public function heartbeat(Request $request)
    {
        $me = auth()->user();
        $now = Carbon::now();

        DB::table('users')->where('id', $me->id)->update(['last_seen_at' => $now]);

        $newLogins = [];
        if ($request->filled('since')) {
            try {
                $since = Carbon::parse($request->input('since'));
                $newLogins = DB::table('users')
                    ->select('id', 'nom', 'prenom', 'image', 'last_login_at')
                    ->where('id', '<>', $me->id)
                    ->whereNotNull('last_login_at')
                    ->where('last_login_at', '>', $since)
                    ->orderBy('last_login_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(fn ($u) => [
                        'id' => $u->id,
                        'nom' => $u->nom,
                        'prenom' => $u->prenom,
                        'image' => $u->image,
                        'last_login_at' => $this->iso($u->last_login_at),
                    ]);
            } catch (\Exception $e) {
                $newLogins = [];
            }
        }

        return response()->json([
            'server_time' => $now->toIso8601String(),
            'new_logins' => $newLogins,
        ]);
    }

    /**
     * GET /presence/users
     * Liste des utilisateurs qui se sont déjà connectés à l'application :
     * en ligne d'abord, puis les autres par activité la plus récente.
     */
    public function index()
    {
        $now = Carbon::now();
        $limit = $now->copy()->subMinutes(self::ONLINE_WINDOW);

        $users = DB::table('users as u')
            ->leftJoin('services as s', 's.id', '=', 'u.service_id')
            ->select(
                'u.id', 'u.nom', 'u.prenom', 'u.image', 'u.matricule',
                's.libelle as service',
                'u.last_login_at', 'u.last_logout_at', 'u.last_seen_at'
            )
            ->whereNotNull('u.last_login_at')
            ->get()
            ->map(function ($u) use ($limit) {
                $login = $u->last_login_at ? Carbon::parse($u->last_login_at) : null;
                $logout = $u->last_logout_at ? Carbon::parse($u->last_logout_at) : null;
                $seen = $u->last_seen_at ? Carbon::parse($u->last_seen_at) : $login;

                $loggedOut = $logout && $login && $logout->gte($login);
                $online = !$loggedOut && $seen && $seen->gte($limit);

                // Heure de déconnexion : déconnexion explicite, sinon dernier signal
                // (application fermée sans se déconnecter).
                $disconnectedAt = null;
                if (!$online) {
                    $disconnectedAt = $loggedOut ? $logout : $seen;
                }

                return [
                    'id' => $u->id,
                    'nom' => $u->nom,
                    'prenom' => $u->prenom,
                    'image' => $u->image,
                    'matricule' => $u->matricule,
                    'service' => $u->service,
                    'online' => $online,
                    'last_login_at' => $this->iso($login),
                    'disconnected_at' => $this->iso($disconnectedAt),
                    'last_activity' => ($online ? $seen : $disconnectedAt)?->timestamp ?? 0,
                ];
            })
            ->sortBy([
                ['online', 'desc'],
                ['last_activity', 'desc'],
            ])
            ->values();

        return response()->json([
            'server_time' => $now->toIso8601String(),
            'online_count' => $users->where('online', true)->count(),
            'users' => $users,
        ]);
    }

    private function iso($date): ?string
    {
        if (!$date) {
            return null;
        }
        return ($date instanceof Carbon ? $date : Carbon::parse($date))->toIso8601String();
    }
}
