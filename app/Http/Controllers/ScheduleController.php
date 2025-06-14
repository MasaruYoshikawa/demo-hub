<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Schedule;
use App\Models\GroupUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;

class ScheduleController extends Controller
{

    public function getEvents()
    {

        $groupuser = GroupUser::where('user_id', '=', Auth::id())
        ->where('tentative', '<>', true)
        ->first();

        if(!is_null($groupuser)){
            $group_id = $groupuser->group_id;
            $schedules = Schedule::where('group_id', '=', $group_id)->get();
            return response()->json($schedules);
        }
        // $schedules = Schedule::all();
    }

    public function deleteEvent($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        // $groupuser = GroupUser::where('user_id', '=', Auth::id())
        // ->where('tentative', '<>', true)
        // ->first();

        // $selectGroups = Group::Where('owner_user_id', '=' , Auth::Id())
        // ->get();

        // $schedules = Schedule::where('group_id', '=', $id)->get();

        // dd('a');
        // return view('livewire.schedule.index', compact('groupuser', 'selectGroups', 'schedules'));

        return response()->json(['message' => 'Event deleted successfully']);

    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $schedule->update([
            'start' => Carbon::parse($request->input('start_date'))->setTimezone('UTC'),
            'end' => Carbon::parse($request->input('end_date'))->setTimezone('UTC'),
        ]);

        return response()->json(['message' => 'Event moved successfully']);
    }

    public function resize(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $newEndDate = Carbon::parse($request->input('end_date'))->setTimezone('UTC');
        $schedule->update(['end' => $newEndDate]);

        return response()->json(['message' => 'Event resized successfully.']);
    }

    public function search(Request $request)
    {
        $searchKeywords = $request->input('title');

        $matchingEvents = Schedule::where('title', 'like', '%' . $searchKeywords . '%')->get();

        return response()->json($matchingEvents);
    }

    public function add(Request $request)
    {
        $group_id = $request->input('group_id');
        return view('livewire.schedule.add', compact('group_id'));
    }

}
