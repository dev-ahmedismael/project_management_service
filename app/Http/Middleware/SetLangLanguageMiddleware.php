<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLangLanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         $lang = $request->header('Accept-Language');

        // قائمة اللغات المسموح بها
        $supportedLanguages = ['en', 'ar'];

        // التحقق من اللغة وضبطها، أو اللغة الافتراضية
        if ($lang && in_array($lang, $supportedLanguages)) {
            App::setLocale($lang);
        } else {
            App::setLocale(config('app.locale')); // اللغة الافتراضية
        }
        return $next($request);
    }
}
