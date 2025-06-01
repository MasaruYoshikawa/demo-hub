<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAccessible
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $user = User::where('id', '=' , Auth::id())->first();

        if($user->email != 'demohub.composer@gmail.com'){
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
