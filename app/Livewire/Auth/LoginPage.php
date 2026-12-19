<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Login Page - LaOdeStore')]
class LoginPage extends Component
{
    public $email, $password;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate([
            'email' => 'required|email|max:255|exists:users,email',
            'password' => 'required|min:6|max:255',
        ]);
        if (!Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {
            session()->flash('error', 'Invalid email or password');
            return;
        } else {
            session()->flash('success', 'You are logged in successfully');
            return redirect()->intended();
        }
    }
    public function render()
    {
        return view('livewire.auth.login-page');
    }
}
