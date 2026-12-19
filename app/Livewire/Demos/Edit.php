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
        $canEdit = $demo->user_id === Auth::id() || ($demo->song && $demo->song->isEditableBy(Auth::id()));
        abort_unless($canEdit, 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    // public function save()
    // {

    //     $this->form->update();

    //     return $this->redirectRoute('demos.index', navigate: true);
    // }

    public function addComment()
    {
        $demo = $this->form->demoModel;
        $canEdit = $demo && ($demo->user_id === Auth::id() || ($demo->song && $demo->song->isEditableBy(Auth::id())));
        abort_unless($canEdit, 403);

        $this->validate([
            'form.comment' => ['required', 'string', 'max:255'],
        ]);

        $comment = $this->form->comment;
        Comment::create(['comment' => $comment, 'demo_id' => $demo->id, 'user_id' => Auth::Id()]);
        $this->form->comment = '';
    }

    public function commentDelete($commentId)
    {
        Comment::where('id', '=', $commentId)
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->where('user_id', '=', Auth::Id())
            ->delete();
    }

    public function render()
    {

        $comments = Comment::with('user')->where('demo_id', '=', $this->form->demoModel->id)->orderByDesc('created_at')->get();
        return view('livewire.demo.edit', compact('comments'));
    }


}
