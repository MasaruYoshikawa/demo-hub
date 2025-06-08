<?php

namespace App\Livewire\DashBoard;

use App\Models\Demo;
use App\Models\Group;
use Livewire\Component;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{

    public function render(): View
    {

        //Information
        if(App::currentLocale() == 'ja')
        {
            $InformationFromAdmin = ['デモハブへようこそ！',
                                    'お問合せフォームより、ご意見、ご感想を',
                                    'ぜひお聞かせください。'];
        }else{
            $InformationFromAdmin = ['Welcome to Demo-Hub！',
                                    'Please give us your feedback',
                                    'from Inquiry'];
        }

        //Inviting Group
        $InvitingGroupID = DB::table('group_user')
        ->where('user_id','=', Auth::Id())
        ->where('tentative', '=', true)
        ->pluck('group_id');

        if (is_null($InvitingGroupID) == false)
        {
            $InvitingGroups = Group::whereIn('id', $InvitingGroupID)
            ->get();
        }

        //Latest Demo
        $BelongingGroupID = DB::table('group_user')
        ->where('user_id','=', Auth::Id())
        ->pluck('group_id');

        //Accessable SongsID
        if (is_null($BelongingGroupID) == false)
            {

                $AccessiableSongsID = DB::table('group_song')
                ->whereIn('group_id', $BelongingGroupID)
                ->pluck('song_id');
            }

        $LatestDemo = Demo::whereIn('song_id', $AccessiableSongsID)->orderByDesc('created_at')->limit(3)->get();

        return view('livewire.dashboard.index', compact('InformationFromAdmin', 'InvitingGroups', 'LatestDemo'));

    }

    public function joinGroup($GroupID, $UserID)
    {

        DB::table('group_user')
        ->where('group_id', $GroupID)
        ->where('user_id', $UserID)
        ->update(['tentative' => false]);

        $this->render();

    }

}
