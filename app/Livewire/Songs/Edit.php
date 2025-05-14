<?php

namespace App\Livewire\Songs;

use App\Models\Demo;
use App\Models\Song;
use App\Models\Group;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Livewire\Forms\SongForm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public SongForm $form;
    public $selectedGroupID;

    public function mount(Song $song)
    {
        $this->form->setSongModel($song);

    }

    public function save()
    {
        $this->form->update();

        return $this->redirectRoute('songs.index', navigate: true);
    }

    public function addGroup()
    {

        DB::table('group_song')->insert(['group_id' => $this->selectedGroupID, 'song_id' => $this->form->songModel->id]);

        $this->render();

    }

    public function remove_group(Group $group)
    {

        DB::table('group_song')->where('group_id', '=', $group->id)->where('song_id', '=', $this->form->songModel->id)->delete();
    }


    public function render()
    {
        $song = Song::find($this->form->songModel->id);
        $demos = Demo::where('song_id', '=', $this->form->songModel->id)->get();
        $groups = $song->groups;
        $selectGroups = Group::Where('owner_user_id', '=' , Auth::Id())->get();

        return view('livewire.song.edit', compact('song', 'demos', 'groups', 'selectGroups'));
    }

    public function delete(Demo $demo)
    {
        $demo->delete();

        $this->render();
    }
}
