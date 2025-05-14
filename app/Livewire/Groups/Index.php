<?php

namespace App\Livewire\Groups;

use App\Models\Group;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {
        $groups = Group::paginate();

        return view('livewire.group.index', compact('groups'))
            ->with('i', $this->getPage() * $groups->perPage());
    }

    public function delete(Group $group)
    {
        $group->delete();

        return $this->redirectRoute('groups.index', navigate: true);
    }
}
