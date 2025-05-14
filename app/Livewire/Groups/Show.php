<?php

namespace App\Livewire\Groups;

use App\Models\User;
use App\Models\Group;
use Livewire\Component;
use App\Mail\SendToGroup;
use Illuminate\Http\Request;
use App\Livewire\Forms\GroupForm;
use Illuminate\Support\Facades\Mail;

class Show extends Component
{
    public GroupForm $form;

    public function mount(Group $group)
    {
        $this->form->setGroupModel($group);


    }

    public function render()
    {
        $group = Group::find($this->form->groupModel->id);
        $users = $group->users;

        return view('livewire.group.show', compact('group', 'users'));

        // return view('livewire.group.show', ['group' => $this->form->groupModel]);

    }


    public function sendmail()
    {

        $group = Group::find($this->form->groupModel->id);

        $users = $group->users;

        $subject = $this->form->groupModel->group_name . 'への連絡';
        $body = $this->form->mailbody;

        Mail::to($users->first()->email)->send(new SendToGroup($body, $subject));
        return 'sent successfully';

        // Notification::send($users, new SendToGroup());

    }

}
