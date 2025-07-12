<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use HasRoles;
    const NAME = 'name';
    const EMAIL = 'email';
    const PASSWORD = 'password';
    const USER_ROLE = 'user_role';
    const USER_PROFILE = 'user_profile';
    const USER_COVER = 'user_cover';
    const FULL_NAME = 'full_name';
    const PHONE_NUMBER = 'phone_number';
    const BIO = 'bio';
    const GENDER = 'gender';
    const DATE_OF_BIRTH = 'date_of_birth';
    const USER_NAME = 'username';



    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        self::NAME,
        self::EMAIL,
        self::PASSWORD,
        self::USER_ROLE,
        self::USER_PROFILE,
        self::USER_COVER,
        self::FULL_NAME,
        self::PHONE_NUMBER,
        self::BIO,
        self::USER_NAME,
        self::DATE_OF_BIRTH,
        self::GENDER,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
