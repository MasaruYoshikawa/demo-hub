<?php

namespace App\Livewire\Demos;

use App\Models\Demo;
use App\Models\Comment;
use Livewire\Component;
use App\Livewire\Forms\DemoForm;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public DemoForm $form;

    public function mount(Demo $demo)
    {
        $this->form->setDemoModel($demo, $demo->song_id);
    }

    // public function save()
    // {

    //     $this->form->update();

    //     return $this->redirectRoute('demos.index', navigate: true);
    // }

    public function addComment()
    {

        $comment = $this->form->comment;
        Comment::insert(['comment' => $comment, 'demo_id' => $this->form->demo_id, 'user_id' => Auth::Id()]);
        return view('livewire.demo.edit');

    }

    public function render()
    {

        $comments = Comment::where('demo_id', '=', $this->form->demo_id)->get();
        return view('livewire.demo.edit', compact('comments'));
    }


}
