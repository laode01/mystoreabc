<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Register Page - LaOdeStore')]

class RegisterPage extends Component
{
    public $name,$email,$password;

    //register user function
    public function save(){
        $this->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|max:100',
        ]);
        //save user to database
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        //login user
        Auth::login($user);
        
        //redirect to home page
        return redirect()->intended();

    }
    public function render()
    {
        return view('livewire.auth.register-page');
    }
}
