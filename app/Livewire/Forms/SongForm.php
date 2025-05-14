<?php

namespace App\Livewire\Forms;

use App\Models\Song;
use Livewire\Form;

class SongForm extends Form
{
    public ?Song $songModel;

    public $song_id = '';
    public $song_name = '';

    public function rules(): array
    {
        return [
			'song_name' => 'required|string',
        ];
    }

    public function setSongModel(Song $songModel): void
    {

        $this->songModel = $songModel;
        $this->song_id = $this->songModel->id;
        $this->song_name = $this->songModel->song_name;
    }

    public function store(): void
    {
        $this->songModel->create($this->validate());

        $this->reset();
    }

    public function update(): void
    {
        $this->songModel->update($this->validate());

        $this->reset();
    }
}
