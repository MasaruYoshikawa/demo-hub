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
        $groupIDs = GroupUser::where('user_id', '=', Auth::id())->pluck('group_id');
        $schedule = Schedule::whereIn('group_id', $groupIDs)->findOrFail($id);
        $schedule->delete();

        return response()->json(['message' => 'Event deleted successfully']);
    }

    public function update(Request $request, $id)
    {
        $groupIDs = GroupUser::where('user_id', '=', Auth::id())->pluck('group_id');
        $schedule = Schedule::whereIn('group_id', $groupIDs)->findOrFail($id);

        if ($request->has('title')) {
            $schedule->update([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'color' => $request->input('color'),
                'start' => Carbon::parse($request->input('start'))->setTimezone('UTC'),
                'end' => $request->input('end') ? Carbon::parse($request->input('end'))->setTimezone('UTC') : null,
            ]);

            return response()->json(['message' => 'Event updated successfully']);
        }

        $schedule->update([
            'start' => Carbon::parse($request->input('start_date'))->setTimezone('UTC'),
            'end' => Carbon::parse($request->input('end_date'))->setTimezone('UTC'),
        ]);

        return response()->json(['message' => 'Event moved successfully']);
    }

    public function resize(Request $request, $id)
    {
        $groupIDs = GroupUser::where('user_id', '=', Auth::id())->pluck('group_id');
        $schedule = Schedule::whereIn('group_id', $groupIDs)->findOrFail($id);

        $newEndDate = Carbon::parse($request->input('end_date'))->setTimezone('UTC');
        $schedule->update(['end' => $newEndDate]);

        return response()->json(['message' => 'Event resized successfully.']);
    }

    public function search(Request $request)
    {
        $searchKeywords = $request->input('title');
        $groupIDs = GroupUser::where('user_id', '=', Auth::id())->pluck('group_id');

        $matchingEvents = Schedule::whereIn('group_id', $groupIDs)
            ->where('title', 'like', '%' . $searchKeywords . '%')
            ->get();

        return response()->json($matchingEvents);
    }

    public function add(Request $request)
    {
        $group_id = $request->input('group_id');
        return view('livewire.schedule.add', compact('group_id'));
    }

}
