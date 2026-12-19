<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('Reset Password - LaOdeStore')]
class ResetPasswordPage extends Component
{
    #[Url]
    public $token, $email, $password, $password_confirmation;
    #[On('check-token')]
    public function checkToken()
    {
        $this->dispatch('check-token');
    }
    #[On('reset-password')]
    public function resetPassword()
    {
        $validated = $this->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required|same:password',
        ]);

        $status = Password::reset(
            [
                'email' => $this->email,
                'token' => $this->token,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
            ],
            function (User $user, string $password) {
                $password = $this->password;
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );
        return $status === Password::PASSWORD_RESET ? redirect()->route('login') : session()->flash('error', 'Invalid Something Went wrong');
    }
    public function render()
    {
        return view('livewire.auth.reset-password-page');
    }
}
