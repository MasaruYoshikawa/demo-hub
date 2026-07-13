<?php

namespace App\Livewire\Schedule;

use Carbon\Carbon;
use App\Models\Group;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {

        if(GroupUser::where('user_id', '=', Auth::id())->where('tentative', '<>', true)->count() == 0) {
            session()->flash('no_group', '所属しているグループがありません。');

            $groupuser = null;
            $selectGroups = collect();
            $schedules = [];

        }else{
            session()->forget('no_group');

            $groupuser = GroupUser::where('user_id', '=', Auth::id())
            ->where('tentative', '<>', true)
            ->first();

            $selectGroups = Group::Where('owner_user_id', '=' , Auth::Id())
            ->get();

            $schedules = Schedule::where('group_id', '=', $groupuser->group_id)->get()->toArray();

        }


        return view('livewire.schedule.index', compact('groupuser', 'selectGroups', 'schedules'));
    }

}
