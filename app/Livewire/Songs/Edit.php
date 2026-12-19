<?php

namespace App\Livewire\Songs;

use App\Models\Demo;
use App\Models\Song;
use App\Models\Group;
use Livewire\Component;
use App\Livewire\Forms\SongForm;
use App\Models\GroupSong;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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
        abort_unless($this->form->songModel->user_id === Auth::id(), 403);

        if($this->form->ecd == ''){
            $this->form->ecd = null;
            $update['ecd'] = null;
            Song::where('id', '=', $this->form->song_id)->update($update);
        };

        $this->form->update();

        return $this->redirectRoute('songs.index', navigate: true);
    }

    public function addGroup()
    {
        abort_unless($this->form->songModel->user_id === Auth::id(), 403);

        $this->validate([
            'selectedGroupID' => ['required', 'integer'],
        ]);

        abort_unless(
            Group::where('id', $this->selectedGroupID)->where('owner_user_id', Auth::id())->exists(),
            403
        );

        GroupSong::firstOrCreate([
            'group_id' => $this->selectedGroupID,
            'song_id' => $this->form->songModel->id,
        ]);

        $this->selectedGroupID = '';
    }

    public function remove_group(Group $group)
    {
        abort_unless($this->form->songModel->user_id === Auth::id(), 403);

        GroupSong::where('group_id', '=', $group->id)->where('song_id', '=', $this->form->songModel->id)->delete();
    }


    public function render()
    {
        $song = Song::find($this->form->songModel->id);
        $demos = Demo::with('user')->where('song_id', '=', $this->form->songModel->id)->orderByDesc('created_at')->get();
        $groups = $song->groups()->with('group_types')->get();
        $alreadyAddedGroups = GroupSong::where('song_id', '=', $this->form->songModel->id)->pluck('group_id');
        $selectGroups = Group::Where('owner_user_id', '=' , Auth::Id())
        ->whereNotIn('id', $alreadyAddedGroups)
        ->get();

        $maxDemosReached = Demo::where('user_id', '=', Auth::Id())->count() >= Auth::user()->maxDemos;

        if (Song::where('id', '=', $this->form->songModel->id)->where('user_id','=',Auth::Id())->count() === 0)
        {
            $songOwner = false;
        }else{
            $songOwner = true;
        }

        return view('livewire.song.edit', compact('song', 'demos', 'groups', 'selectGroups', 'songOwner', 'maxDemosReached'));
    }

    public function downloadDemo(Demo $demo)
    {
        abort_unless(
            $demo->song_id === $this->form->songModel->id && $this->form->songModel->isEditableBy(Auth::id()),
            403
        );

        return Storage::disk('local')->download($demo->file_name, $demo->demo_name);
    }

    public function delete(Demo $demo)
    {
        abort_unless(
            $demo->song_id === $this->form->songModel->id
            && ($demo->user_id === Auth::id() || $this->form->songModel->user_id === Auth::id()),
            403
        );

        if ($demo->file_name) {
            Storage::disk('local')->delete([$demo->file_name]);
        }
        $demo->delete();
        $this->render();
    }

}
