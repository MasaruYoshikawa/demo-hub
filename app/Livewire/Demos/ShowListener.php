<?php

namespace App\Livewire\Demos;

use App\Models\Demo;
use App\Models\Comment;
use Livewire\Component;
use App\Livewire\Forms\DemoForm;
use Illuminate\Support\Facades\Auth;

class ShowListener extends Component
{
    public DemoForm $form;

    public function mount(Demo $demo)
    {
        abort_unless($demo->song && $demo->song->isReadableByListener(Auth::id()), 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    public function addComment()
    {
        $demo = $this->form->demoModel;
        abort_unless($demo && $demo->song && $demo->song->isReadableByListener(Auth::id()), 403);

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
        $comments = Comment::with('user')
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->orderByDesc('created_at')
            ->get();

        $backRoute = $this->form->song_id
            ? route('songs.listener.show', $this->form->song_id)
            : route('songs.listener.index');

        return view('livewire.demo.show', compact('comments', 'backRoute'));
    }


}
