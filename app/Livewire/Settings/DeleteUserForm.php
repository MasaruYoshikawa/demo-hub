<?php

namespace App\Livewire\Settings;

use App\Models\Demo;
use App\Models\Song;
use App\Models\Group;
use Livewire\Component;
use App\Models\GroupUser;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;

class DeleteUserForm extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}
