<?php

namespace App\Livewire\Songs;

use App\Models\Song;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {
        $songs = Song::paginate();

        return view('livewire.song.index', compact('songs'))
            ->with('i', $this->getPage() * $songs->perPage());
    }

    public function delete(Song $song)
    {
        $song->delete();

        return $this->redirectRoute('songs.index', navigate: true);
    }
}
