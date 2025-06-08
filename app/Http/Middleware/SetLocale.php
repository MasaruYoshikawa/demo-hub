<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Stevebauman\Location\Facades\Location;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if (Session::has('applocale')){
            App::setLocale(Session::get('applocale'));
        }else{
            if ($position = Location::get()) {
                if($position->countryName != 'Japan' and $position->countryName != 'New Zealand'){
                    App::setLocale('en');
                }else{
                    App::setLocale('ja');
                };
            } else {
                App::setLocale('ja');
            }
        }

        return $next($request);
    }
}
