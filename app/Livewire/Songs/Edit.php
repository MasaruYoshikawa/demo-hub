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

        GroupSong::insert(['group_id' => $this->selectedGroupID, 'song_id' => $this->form->songModel->id]);

        $this->render();

    }

    public function remove_group(Group $group)
    {

        GroupSong::where('group_id', '=', $group->id)->where('song_id', '=', $this->form->songModel->id)->delete();
    }


    public function render()
    {
        $song = Song::find($this->form->songModel->id);
        $demos = Demo::where('song_id', '=', $this->form->songModel->id)->orderByDesc('created_at')->get();
        $groups = $song->groups;
        $alreadyAddedGroups = GroupSong::where('song_id', '=', $this->form->songModel->id)->pluck('group_id');
        $selectGroups = Group::Where('owner_user_id', '=' , Auth::Id())
        ->whereNotIn('id', $alreadyAddedGroups)
        ->get();

        if(Demo::where('user_id', '=', Auth::Id())->count() >= Auth::user()->maxDemos){
            session()->flash('message', '現在のプランではデモは最大' . Auth::user()->maxDemos . '個までしか保存できません。それ以上保存する場合は、通常プランに切り替えてください。');
        }

        if (Song::where('id', '=', $this->form->songModel->id)->where('user_id','=',Auth::Id())->count() === 0)
        {
            $songOwner = false;
        }else{
            $songOwner = true;
        }

        return view('livewire.song.edit', compact('song', 'demos', 'groups', 'selectGroups', 'songOwner'));
    }

    public function downloadDemo(Demo $demo)
    {

        $path = Storage::path($demo->file_name);
        return Storage::download($demo->file_name, $demo->demo_name);

    }

    public function delete(Demo $demo)
    {

        Storage::delete([$demo->file_name]);
        $demo->delete();
        $this->render();
    }

}
