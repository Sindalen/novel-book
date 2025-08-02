<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Enums\UserRole;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendVerificationCodeMail;
use Illuminate\Auth\Events\Registered;

#[Layout('components.layouts.auth')]
class Register extends Component
{
    public string $name = '';
    public string $username = '';
    public string $gender = '';
    public string $contact = ''; // accepts email or phone
    public string $password = '';
    public string $password_confirmation = '';
    public string $dob_day = '';
    public string $dob_month = '';
    public string $dob_year = '';
    public bool $terms = false;

    public function register(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:255', 'unique:users,email', 'unique:users,phone_number'],
            'password' => ['required', 'string', 'confirmed'],
            'dob_day' => ['required'],
            'dob_month' => ['required'],
            'dob_year' => ['required'],
            'gender' => ['required'],
        ]);

        $isEmail = filter_var($this->contact, FILTER_VALIDATE_EMAIL);
        $isPhone = preg_match('/^\+?[0-9]{8,15}$/', $this->contact);

        if (!$isEmail && !$isPhone) {
            $this->addError('contact', 'The contact must be a valid email or phone number.');
            return;
        }

        $monthIndex = array_search($this->dob_month, [
            'January',
            'February',
            'March',
            'April',
            'May',
            'June',
            'July',
            'August',
            'September',
            'October',
            'November',
            'December'
        ]) + 1;

        $dateString = $this->dob_year . '-' . str_pad($monthIndex, 2, '0', STR_PAD_LEFT) . '-' . str_pad($this->dob_day, 2, '0', STR_PAD_LEFT);

        $user = User::create([
            'name' => $this->name,
            'username' => $this->username,
            'email' => $isEmail ? $this->contact : null,
            'phone_number' => $isPhone ? $this->contact : null,
            'password' => Hash::make($this->password),
            'gender' => $this->gender,
            'date_of_birth' => $dateString,
            // 'user_role' => UserRole::READER['id'],
        ]);
        $user->assignRole('reader');


        // event(new Registered($user));
        // Auth::login($user);
        // $this->dispatch('toastr:success', message: 'Registration successful! Welcome!');
        if ($user->email) {
            $verificationCode = rand(100000, 999999);
            session(['verification_code' => $verificationCode]);

            Mail::to($user->email)->send(new SendVerificationCodeMail($verificationCode));
        }

        $this->redirect(route('verification.notice', ['id' => $user->id]), navigate: true);
    }
}
