<?php

namespace App\Livewire\Schedule;

use Carbon\Carbon;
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

        if(GroupUser::where('user_id', '=', Auth::id())->count() == 0)
        {
           dd('No Group');
        }

        $groupuser = GroupUser::where('user_id', '=', Auth::id())->first();
        return view('livewire.schedule.index', compact('groupuser'));
    }

    // public function create(Request $request)
    // {
    //     $item = new Schedule();
    //     $item->title = $request->title;
    //     $item->start = $request->start;
    //     $item->end = $request->end;
    //     $item->description = $request->description;
    //     $item->color = $request->color;
    //     $item->save();

    //     return redirect('/fullcalender');
    // }


    // public function getEvents()
    // {
    //     $schedules = Schedule::all();
    //     dd($schedules);
    //     return response()->json($schedules);
    // }

    // public function deleteEvent($id)
    // {
    //     $schedule = Schedule::findOrFail($id);
    //     $schedule->delete();

    //     return response()->json(['message' => 'Event deleted successfully']);
    // }

    // public function update(Request $request, $id)
    // {
    //     $schedule = Schedule::findOrFail($id);

    //     $schedule->update([
    //         'start' => Carbon::parse($request->input('start_date'))->setTimezone('UTC'),
    //         'end' => Carbon::parse($request->input('end_date'))->setTimezone('UTC'),
    //     ]);

    //     return response()->json(['message' => 'Event moved successfully']);
    // }

    // public function resize(Request $request, $id)
    // {
    //     $schedule = Schedule::findOrFail($id);

    //     $newEndDate = Carbon::parse($request->input('end_date'))->setTimezone('UTC');
    //     $schedule->update(['end' => $newEndDate]);

    //     return response()->json(['message' => 'Event resized successfully.']);
    // }

    // public function search(Request $request)
    // {
    //     $searchKeywords = $request->input('title');

    //     $matchingEvents = Schedule::where('title', 'like', '%' . $searchKeywords . '%')->get();

    //     return response()->json($matchingEvents);
    // }

}
