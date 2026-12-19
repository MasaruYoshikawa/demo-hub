<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Song;
use Illuminate\Support\Facades\Auth;

class SongForm extends Form
{
    public ?Song $songModel;

    public $song_id = '';
    public $song_name = '';
    public $user_id = '';
    public $description = '';
    public $ecd = '';
    public $group_type = '';

    public function rules(): array
    {
        return [
			'song_name' => 'required|string',
            'user_id' => 'required',
            'description' => 'nullable|string',
			'group_type' => '',
            'ecd' => '',
        ];
    }

    public function setSongModel(Song $songModel): void
    {

        $this->songModel = $songModel;
        $this->song_id = $this->songModel->id;
        $this->song_name = $this->songModel->song_name;
        $this->ecd = $this->songModel->ecd;
        $this->user_id = $this->songModel->user_id ?? Auth::Id();
        $this->description = $this->songModel->description;
        $this->group_type = $this->songModel->group_type ?? 0;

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
