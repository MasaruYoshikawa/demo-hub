<?php

namespace App\Livewire\Tns;

use Livewire\Component;
use App\Mail\SendToGroup;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;

class Index extends Component
{
    use WithPagination;

    public $email;
    public $subject;
    public $body;

    public function render(): View
    {

        return view('livewire.tns.index');
    }

    public function consented()
    {

        $email = $this->email;
        $subject = $this->subject;
        $body = $this->body;

        Mail::to(config('app.admin_email'))->send(new SendToGroup($body . ' mail address:' . $email, $subject));
        return 'sent successfully';

    }
}
