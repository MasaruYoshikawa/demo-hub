<?php

namespace App\Livewire\Settings;

use App\Models\Demo;
use App\Models\Song;
use Livewire\Component;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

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

        $user = Auth::user();
        $ownedSongIds = Song::where('user_id', $user->id)->pluck('id');
        $demoFiles = Demo::where('user_id', $user->id)
            ->orWhereIn('song_id', $ownedSongIds)
            ->get()
            ->flatMap(fn (Demo $demo) => $demo->storedFilePaths())
            ->unique()
            ->all();

        tap($user, $logout(...))->delete();

        if (! empty($demoFiles)) {
            Storage::disk('local')->delete($demoFiles);
        }

        $this->redirect('/', navigate: true);
    }
}
