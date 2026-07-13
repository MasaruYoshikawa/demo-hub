<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try{

            $google_user = Socialite::driver('google')->user();

            $user = User::where('google_id', $google_user->getID())->first();

            if (!$user) {

                $new_user = User::create([
                    'name' => $google_user->getName(),
                    'email' => $google_user->getEmail(),
                    'google_id' => $google_user->getId()
                ]);

                $new_user->email_verified_at = now();
                $new_user->save();

                Auth::login($new_user);

                if(Auth::user()->tnsConsented){
                    return redirect()->intended(route('dashboard'));
                }else{
                    return redirect()->intended(route('tns.index'));
                }

                // return redirect()->intended('dashboard');

            } else {

                Auth::login($user);

                if(Auth::user()->tnsConsented){
                    return redirect()->intended(route('dashboard'));
                }else{
                    return redirect()->intended(route('tns.index'));
                }

                // return redirect()->intended('dashboard');

            }

        } catch (\Throwable $th) {
            // dd('something went wrong' . $th->getMessage());
        }
    }
}
