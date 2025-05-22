<?php

namespace App\Livewire\Demos;

use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use App\Models\GroupSong;
use App\Models\GroupUser;
use Illuminate\View\View;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {

        //Get GroupIDs belong to User
        $groupIDs = GroupUser::where('user_id', '=', Auth::Id())
        ->where('tentative', '<>', true)
        ->pluck('group_id')->toarray();

        //Get SongIDs belong to GroupIDs
        $songIDs = GroupSong::whereIn('group_id', $groupIDs)->pluck('song_id')->toarray();

        //Owning songs ID
        $ownerSongIDs = Song::where('user_id', '=', Auth::Id())->pluck('id')->toarray();

        $songIDs = array_merge($songIDs, $ownerSongIDs);

        $demos = Demo::with('song')->whereIn('song_id', $songIDs)->paginate();

        return view('livewire.demo.index', compact('demos'))
            ->with('i', $this->getPage() * $demos->perPage());
    }

    public function playDemo(Demo $demo)
    {

        // $path = Storage::path('/demos/' . $demo->id . '.mp3');
        // dd($path);
        // dd(Storage::url($demo->file_name));
        // Storage::download($demo->file_name);
        return redirect(Storage::url($demo->file_name));

    }

    public function delete(Demo $demo)
    {
        $demo->delete();

        return $this->redirectRoute('demos.index', navigate: true);
    }
}
