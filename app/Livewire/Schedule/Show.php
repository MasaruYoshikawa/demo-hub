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

        $schedule = Schedule::find($this->group);

        $groupuser = GroupUser::where('group_id', '=', $this->group)->first();

        $selectGroups = Group::Where('owner_user_id', '=' , Auth::Id())
        ->get();

        $schedules = Schedule::where('group_id', '=', $groupuser->group_id)->get();

        return view('livewire.schedule.index', compact('groupuser', 'selectGroups', 'schedules'));

        // return view('livewire.group.show', ['group' => $this->form->groupModel]);

    }


}
