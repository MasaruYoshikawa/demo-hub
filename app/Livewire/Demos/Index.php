<?php

namespace App\Livewire\Demos;

use App\Models\Demo;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {
        $demos = Demo::with('song')->paginate();

        return view('livewire.demo.index', compact('demos'))
            ->with('i', $this->getPage() * $demos->perPage());
    }

    public function delete(Demo $demo)
    {
        $demo->delete();

        return $this->redirectRoute('demos.index', navigate: true);
    }
}
