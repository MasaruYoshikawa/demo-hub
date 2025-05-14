<?php

namespace App\Livewire\Groups;

use App\Livewire\Forms\GroupForm;
use App\Models\Group;
use Livewire\Component;

class Create extends Component
{
    public GroupForm $form;

    public function mount(Group $group)
    {
        $this->form->setGroupModel($group);

    }

    public function save()
    {

        $this->form->store();

        return $this->redirectRoute('groups.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.group.create');
    }
}
