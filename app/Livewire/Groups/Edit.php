<?php

namespace App\Livewire\Groups;

use App\Models\User;
use App\Models\Group;
use Livewire\Component;
use App\Mail\SendToGroup;
use App\Livewire\Forms\GroupForm;
use App\Notifications\InviteUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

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

        if(User::where('email', '=', $this->email)->count() === 0){
            session()->flash('invitaion_message', 'メールアドレスがDemo Hubに登録されていません。');
        }else{

            $register_user = User::where('email', '=', $this->email)->first();
            $user = Auth::user();
            $group_name = $this->form->groupModel->group_name;

            DB::table('group_user')->insert(['group_id' => $this->form->group_id, 'user_id' => $register_user->id, 'tentative' => true]);

            Notification::route('mail', 'cory20th@gmail.com')->notify(new InviteUser($user,$group_name));
            session()->flash('invitaion_message', '送信が完了しました。');

        }

    }


    public function render()
    {
        $group = Group::find($this->form->groupModel->id);
        $users = $group->users;

        if (Group::where('id', '=', $this->form->groupModel->id)->where('owner_user_id','=',Auth::Id())->count() === 0)
        {
            $groupOwner = false;
        }else{
            $groupOwner = true;
        }

        return view('livewire.group.edit', compact('group', 'users', 'groupOwner'));
    }


    public function delete(User $user)
    {

        $user_id = $user->id;
        $group_id = $this->form->group_id;

        $count = Group::where('id', '=', $group_id)->where('owner_user_id', '=', $user_id)->get()->count();

        if ($count === 1){
            session()->flash('message', 'グループのオーナーは削除できません。');
        } else {
            DB::table('group_user')->where('group_id', '=', $group_id)->where('user_id', '=', $user_id)->delete();
        }

        return view('livewire.demo.edit');

    }
}
