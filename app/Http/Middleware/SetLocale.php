<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Alege limba interfeței pentru fiecare cerere (spec 3.10).
 * Ordinea: limba aleasă în sesiunea curentă -> limba salvată pe contul utilizatorului
 * -> cookie-ul de limbă -> română (implicit).
 */
class SetLocale
{
    public const SUPPORTED = ['ro', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale')
            ?? $request->user()?->locale
            ?? $request->cookie('locale')
            ?? 'ro';

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'ro';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
