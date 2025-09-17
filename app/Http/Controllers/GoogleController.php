<?php
namespace App\Http\Controllers;

use Exception;
use App\Models\User;  // Pastikan namespace model User sudah benar
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;

class GoogleController extends Controller
{
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try{
            $user = Socialite::driver('google')->user();

            $finduser = User::where('google_id', $user->id)->first();
            if ($finduser) {
                Auth:: login($finduser);
                return redirect()->intended('dashboard');
            }else{
                $newUser = User::updateOrCreate(['email' => $user->email],[
                    'name' => $user->name,
                    'google_id' => $user->id,
                    'password' => hash::make('password'),
                    'role' => ('tendik')
                ]); 
                
                Auth::login($newUser);
                return  redirect()->intended('dashboard');
            }
        } catch (Exception $e) {
            report($e);
            return redirect()->back()->withErrors(['error' => 'An error occurred during authentication.']);
        }
    }
}



