<?php

namespace App\Livewire\Demos;

use App\Jobs\GenerateDemoAudioPreview;
use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Forms\DemoForm;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use App\Models\AllowUploadExtension;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Create extends Component
{

    use WithFileUploads;
    public DemoForm $form;

    public $demo_file;
    #[Locked]
    public $songid;

    public function mount(Demo $demo, int $songid)
    {
        $song = Song::findOrFail($songid);
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $this->songid = $songid;
        $this->form->setDemoModel($demo, $songid);

    }

    public function save()
    {
        $song = Song::findOrFail($this->songid);
        abort_unless($song->isEditableBy(Auth::id()), 403);

        $demo_file = $this->demo_file;

        if(is_null($demo_file)){
            session()->flash('message', 'ファイルが正しく添付されていません。添付後、「アップロードしています・・」のメッセージが消えてから追加ボタンを押してください。');
            return redirect('/songs/update/' . $this->songid);
        }

        if(Demo::where('user_id', '=', Auth::Id())->count() >= Auth::user()->maxDemos){
            session()->flash('message', '現在のプランではデモは最大' . Auth::user()->maxDemos . '個までしか保存できません。それ以上保存する場合は、通常プランに切り替えてください。');
            return redirect('/songs/update/' . $this->songid);
        }

        $size = $demo_file->getSize();

        if ($size === 0 || $size === false) {
            session()->flash('message', 'ファイルサイズが0バイトです。ファイルを確認して下さい。');
            return redirect('/songs/update/' . $this->songid);
        } elseif ($size / 1024 / 1024 > Auth::user()->maxFileSize) {
            session()->flash('message', '現在のプランで保存できるファイルの最大サイズは' . Auth::user()->maxFileSize . 'MBです。それ以上大きいファイルを保存する場合は、通常プランに切り替えてください。');
            return redirect('/songs/update/' . $this->songid);
        }

        $extension = $demo_file->extension();
        $allowedExtensionString = AllowUploadExtension::where('id', '=', Auth::user()->allowUploadExtension_id)->first();
        $allowedExtensions = $allowedExtensionString
            ? explode(',', $allowedExtensionString->extensions)
            : ['mp3'];

        if (! in_array($extension, $allowedExtensions)) {
            session()->flash('message', '現在のプランではファイル拡張子'. $extension . 'は保存出来ません。フリープランはmp3のみアップロード可能です。また、通常プランではmp3,aac,mp4,m4a,flac,wma,aiff,alacがアップロード可能ですので、必要に応じてプランの変更をご検討ください。');
            return redirect('/songs/update/' . $this->songid);
        }

        $this->form->validate();
        $path = $demo_file->store('demos/' . $this->songid, 'local');

        try {
            $demo_id = $this->form->store();
            Demo::where('id', '=', $demo_id)->update(['file_name' => $path]);
            GenerateDemoAudioPreview::dispatch($demo_id);
        } catch (\Throwable $th) {
            Storage::disk('local')->delete($path);
            throw $th;
        }

        return redirect('/songs/update/' . $this->songid);

    }

    public function render()
    {

        // $song = Song::find($this->songform->songModel->id);

        return view('livewire.demo.create');
    }
}
