<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\LoginLog;
use Illuminate\Support\Facades\Auth;

class LogUserLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Enregistrer le log après la connexion réussie
        if (Auth::check() && $request->is('admin/*')) {
            $user = Auth::user();
            
            // Obtenir l'adresse IP
            $ipAddress = $request->ip();
            
            // Obtenir le user agent
            $userAgent = $request->userAgent();
            
            // Obtenir la localisation (simplifié - vous pouvez utiliser un service comme MaxMind GeoIP)
            $location = $this->getLocation($ipAddress);

            LoginLog::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'location' => $location,
                'status' => 'success',
                'logged_in_at' => now(),
            ]);
        }

        return $response;
    }

    /**
     * Obtenir la localisation depuis l'IP (simplifié)
     */
    private function getLocation($ip)
    {
        // Pour une implémentation complète, utilisez un service comme MaxMind GeoIP2
        // Ici, on retourne juste l'IP pour l'instant
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return 'Localhost';
        }
        
        // Vous pouvez utiliser un service API gratuit comme ip-api.com
        try {
            $response = @file_get_contents("http://ip-api.com/json/{$ip}?fields=city,country");
            if ($response) {
                $data = json_decode($response, true);
                if (isset($data['city']) && isset($data['country'])) {
                    return $data['city'] . ', ' . $data['country'];
                }
            }
        } catch (\Exception $e) {
            // Ignorer les erreurs
        }
        
        return $ip;
    }
}
