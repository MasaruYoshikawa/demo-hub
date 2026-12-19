<?php

namespace App\Livewire\Demos;

use App\Livewire\Forms\DemoForm;
use App\Models\Comment;
use App\Models\Demo;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    public DemoForm $form;

    public function mount(Demo $demo)
    {
        $canView = $demo->user_id === Auth::id() || ($demo->song && $demo->song->isAccessibleBy(Auth::id()));
        abort_unless($canView, 403);

        $this->form->setDemoModel($demo, $demo->song_id);
    }

    public function addComment(): void
    {
        $demo = $this->form->demoModel;
        $canView = $demo && ($demo->user_id === Auth::id() || ($demo->song && $demo->song->isAccessibleBy(Auth::id())));
        abort_unless($canView, 403);

        $this->validate([
            'form.comment' => ['required', 'string', 'max:255'],
        ]);

        Comment::create([
            'comment' => $this->form->comment,
            'demo_id' => $demo->id,
            'user_id' => Auth::id(),
        ]);

        $this->form->comment = '';
    }

    public function commentDelete($commentId): void
    {
        Comment::where('id', '=', $commentId)
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->where('user_id', '=', Auth::id())
            ->delete();
    }

    public function render()
    {
        $comments = Comment::with('user')
            ->where('demo_id', '=', $this->form->demoModel->id)
            ->orderByDesc('created_at')
            ->get();

        $backRoute = $this->form->song_id
            ? route('songs.show', $this->form->song_id)
            : route('demos.index');

        return view('livewire.demo.show', compact('comments', 'backRoute'));
    }
}
