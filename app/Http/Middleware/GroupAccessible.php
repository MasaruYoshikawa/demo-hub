<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Group;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GroupAccessible
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $groupID = $request->route()->parameter('group')->id;

        //Get GroupIDs belong to User
        $GroupBelonging = GroupUser::where('user_id', '=', Auth::Id())->where('group_id', '=', $groupID)->count();

        //Owning Group ID
        $Owning = Group::where('owner_user_id', '=', Auth::Id())->where('id', '=', $groupID)->count();

        if ($GroupBelonging + $Owning === 0){
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
