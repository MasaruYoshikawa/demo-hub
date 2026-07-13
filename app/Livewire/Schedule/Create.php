<?php

namespace App\Livewire\Schedule;

use Carbon\Carbon;
use App\Models\Group;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{

    public $group;
    public $title;
    public $start;
    public $end;
    public $startTime;
    public $endTime;
    public $description;
    public $color;

    public function mount(Request $request)
    {
        $this->group = $request->input('group_id');
    }

    public function render()
    {

        $group_id = $this->group;
        $this->start = date('Y-m-d');
        $this->end = date('Y-m-d');
        $this->color = "#f6b73c";
        return view('livewire.schedule.create', compact('group_id'));

    }

    public function save()
    {
        $group_id = $this->group;

        // Authorize that user belongs to the group
        $isMember = GroupUser::where('user_id', '=', Auth::id())
            ->where('group_id', '=', $group_id)
            ->where('tentative', '<>', true)
            ->exists();

        if (!$isMember) {
            abort(403, 'Unauthorized action.');
        }

        $item = new Schedule();
        $item->group_id = $group_id;
        $item->user_id = Auth::id();
        $item->title = $this->title;

        if (is_null($this->startTime)) {
            $startTime = '00:00:00';
        } else {
            $startTime = $this->startTime . ':00';
        }

        $item->start = $this->start . ' ' . $startTime;

        if (is_null($this->endTime)) {
            $endTime = '00:00:00';
        } else {
            $endTime = $this->endTime . ':00';
        }

        if (!is_null($this->startTime) || !is_null($this->endTime)) {
            $item->end = $this->end . ' ' . $endTime;
        }

        // $item->description = $this->description;

        $item->color = $this->color;
        $item->save();

        session()->flash('schedule_added', 'スケジュールを追加しました。');
    }

}
