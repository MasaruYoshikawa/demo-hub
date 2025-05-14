<?php

namespace App\Livewire\Demos;

use App\Livewire\Forms\DemoForm;
use App\Models\Demo;
use Livewire\Component;

class Show extends Component
{
    public DemoForm $form;

    public function mount(Demo $demo)
    {
        $this->form->setDemoModel($demo);
    }

    public function render()
    {
        return view('livewire.demo.show', ['demo' => $this->form->demoModel]);
    }
}
