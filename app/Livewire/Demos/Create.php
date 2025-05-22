<?php

namespace App\Livewire\Demos;

use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Forms\DemoForm;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Create extends Component
{

    use WithFileUploads;
    public DemoForm $form;
    public $demo_file;
    public $songid;

    public function mount(Demo $demo, int $songid)
    {
        $this->songid = $songid;
        $this->form->setDemoModel($demo, $songid);

    }

    public function save()
    {

        if(Demo::where('user_id', '=', Auth::Id())->count() >= Auth::user()->maxDemos){
            session()->flash('message', '現在のプランではデモは最大' . Auth::user()->maxDemos . '個までしか保存できません。それ以上保存する場合は、通常プランに切り替えてください。');
        }else{

            $demo_file = $this->demo_file;
            $demo_id = $this->form->store();
            $path = $demo_file->store('/demos/' . $this->songid);
            Demo::where('id', '=', $demo_id)->update(['file_name' => $path]);

        }
        // $demo_file->storeAs('/demos', $demo_id . '.mp3');
        return redirect('/songs/update/' . $this->songid);

    }

    public function render()
    {

        // $song = Song::find($this->songform->songModel->id);

        return view('livewire.demo.create');
    }
}
