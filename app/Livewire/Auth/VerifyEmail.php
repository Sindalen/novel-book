<?php

namespace App\Livewire\Auth;

use App\Livewire\Actions\Logout;
use App\Mail\SendVerificationCodeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\User;

#[Layout('components.layouts.auth')]
class VerifyEmail extends Component
{
    public $user;
    public $userId;
    public $code = [];

    public function mount(Request $request)
    {
        $this->userId = $request->route('id');
        $this->user = User::findOrFail($this->userId);
    }

    public function sendVerification(): void
    {
        $this->user = User::findOrFail($this->userId);

        // Generate a 6-digit verification code
        $verificationCode = rand(100000, 999999);

        // Save it in session or DB (for demo: session)
        session(['verification_code' => $verificationCode]);

        // Send code to email
        Mail::to($this->user->email)->send(new SendVerificationCodeMail($verificationCode));

        session()->flash('message', 'Verification code sent to your email.');
    }
    public function verifyCode()
    {

        $enteredCode = implode('', $this->code);
        $correctCode = session('verification_code');

        if ($enteredCode == $correctCode) {
            session()->forget('verification_code');
            session()->flash('message', 'Verification successful!');
            event(new Registered($this->user));
            Auth::login($this->user);
            $this->dispatch('toastr:success', message: 'Registration successful! Welcome!');
            $this->redirect(route('home'));
        } else {
            session()->flash('message', 'Incorrect verification code.');
        }
    }


    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.verify-email');
    }
}
