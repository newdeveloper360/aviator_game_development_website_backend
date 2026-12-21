<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $setting = Setting::query()->first();

        if ($setting?->maintenance_mode) {
            return response()->view('frontend.pages.maintenance', [
                'message' => $setting->maintenance_message ?: 'We are currently upgrading the website.',
            ], 503);
        }

        return $next($request);
    }
}
