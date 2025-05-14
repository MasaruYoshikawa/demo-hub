<?php

namespace App\Livewire\Groups;

use App\Models\User;
use App\Models\Group;
use Livewire\Component;
use App\Mail\SendToGroup;
use App\Livewire\Forms\GroupForm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class Edit extends Component
{
    public GroupForm $form;
    public $email;

    public function mount(Group $group)
    {
        $this->form->setGroupModel($group);
    }

    public function save()
    {
        $this->form->update();

        return $this->redirectRoute('groups.index', navigate: true);
    }

    public function invitation()
    {

        $count = User::where('email', '=', $this->email)->get()->count();
        if($count === 0){
            return 'メールアドレスがDemo Hubに登録されていません。';
        }

        $subject = 'Demo Hub グループ招待';
        $body = '';

        Mail::to($this->email)->send(new SendToGroup($body, $subject));
        return 'sent successfully';


    }


    public function render()
    {
        $group = Group::find($this->form->groupModel->id);
        $users = $group->users;

        return view('livewire.group.edit', compact('group', 'users'));
    }


    public function delete(User $user)
    {

        $user_id = $user->id;
        $group_id = $this->form->group_id;

        $count = Group::where('id', '=', $group_id)->where('owner_user_id', '=', $user_id)->get()->count();

        if ($count === 1){
            return 'オーナーは削除できません。';
        }

        DB::table('group_user')->where('group_id', '=', $group_id)->where('user_id', '=', $user_id)->delete();

        return view('livewire.demo.edit');

    }
}
