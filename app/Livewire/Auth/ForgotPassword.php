<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendVerificationCodeMail;
use Illuminate\Support\Facades\Password;

#[Layout('components.layouts.auth')]
class ForgotPassword extends Component
{
    public string $email = '';
    public array $users = [];

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string'],
        ]);

        $this->users = User::where('email', 'like', "%{$this->email}%")
            ->orWhere('phone_number', 'like', "%{$this->email}%")
            ->orWhere('username', 'like', "%{$this->email}%")
            ->get()
            ->toArray();

        if (empty($this->users)) {
            session()->flash('status', 'No users found with that information.');
        }
    }

    public function confirmUser($userId)
    {
        $userSendEmail = User::find($userId);

        if ($userSendEmail && $userSendEmail->email) {
            $verificationCode = rand(100000, 999999);
            session(['verification_code' => $verificationCode]);

            Mail::to($userSendEmail->email)->send(new SendVerificationCodeMail($verificationCode));

            $this->redirect(route('verification.notice', ['id' => $userSendEmail->id]), navigate: true);
        }
    }


    /**
     * Send password reset link to specific user
     */
    public function sendResetLink($userId): void
    {
        $user = User::find($userId);

        if ($user) {
            $status = Password::sendResetLink(['email' => $user->email]);

            session()->flash('status', __($status));
            $this->users = []; // Clear results
        }
    }
}
