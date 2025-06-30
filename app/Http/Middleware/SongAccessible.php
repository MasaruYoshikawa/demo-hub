<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Song;
use App\Models\Group;
use App\Models\GroupSong;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SongAccessible
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $songID = $request->route()->parameter('song')->id;

        //Get GroupIDs belong to User
        $groupIDs = GroupUser::where('user_id', '=', Auth::Id())->pluck('group_id');

        //Get Only Artist Group
        $groupIDs = Group::whereIn('id', $groupIDs)->where('group_type', '=', 1)->pluck('id')->toarray();

        //Get Song belong to GroupIDs
        $SongBelonging = GroupSong::whereIn('group_id', $groupIDs)->where('song_id', '=', $songID)->count();

        //Owning songs ID
        $Owning = Song::where('id', '=', $songID)->where('user_id', '=', Auth::Id())->count();

        if ($SongBelonging + $Owning === 0){
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
