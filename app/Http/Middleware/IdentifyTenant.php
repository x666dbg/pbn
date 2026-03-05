<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Site;
use Illuminate\Support\Facades\View;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Debug: Log all requests
        \Log::info('IdentifyTenant middleware - All requests', [
            'uri' => $request->getRequestUri(),
            'method' => $request->getMethod(),
            'host' => $request->getHost(),
            'port' => $request->getPort()
        ]);
        
        // Exclude admin panel routes, filament assets, livewire, and common asset paths
        if ($request->is('admin*') || $request->is('filament*') || $request->is('livewire*') || $request->is('css*') || $request->is('js*') || $request->is('storage*')) {
            return $next($request);
        }

        // Get host with port (e.g., localhost:8001)
        $hostWithPort = $request->getHost();
        if ($request->getPort() != 80 && $request->getPort() != 443) {
            $hostWithPort .= ':' . $request->getPort();
        }
        
        // Try to find site with port first, then without port
        $site = Site::where('domain', $hostWithPort)->first();
        
        if (!$site) {
            // Fallback to just hostname without port
            $host = $request->getHost();
            $site = Site::where('domain', $host)->first();
        }

        if (!$site) {
            // For testing, use the first site if no site is found
            $site = Site::first();
            if (!$site) {
                abort(404, 'No sites configured');
            }
        }

        // Bind the site to the application container
        app()->instance('currentSite', $site);

        // Share the site with all views
        View::share('currentSite', $site);

        return $next($request);
    }
}