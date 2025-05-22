<?php

namespace App\Livewire\Demos;

use App\Models\Demo;
use App\Models\Song;
use App\Models\User;
use Livewire\Component;
use App\Livewire\Forms\DemoForm;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    public DemoForm $form;
    public String $attachement;

    public function mount(Demo $demo, int $songid)
    {

        $this->form->setDemoModel($demo, $songid, $this->attachement);
    }

    public function save()
    {

        $this->form->update();

        return $this->redirectRoute('demos.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.demo.edit');
    }


}
