<?php

namespace App\Livewire\Schedule;

use App\Models\Group;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{

    public $group;

    public function mount(Request $request)
    {
        $this->group = $request->input('selectedGroupID');
    }

    public function render()
    {
        $groupuser = GroupUser::where('group_id', '=', $this->group)
            ->where('user_id', '=', Auth::id())
            ->first();

        if (!$groupuser) {
            return redirect('/dashboard');
        }

        $selectGroups = Group::where('owner_user_id', '=', Auth::id())->get();
        $schedules = Schedule::where('group_id', '=', $this->group)->get()->toArray();

        return view('livewire.schedule.index', compact('groupuser', 'selectGroups', 'schedules'));
    }


}
