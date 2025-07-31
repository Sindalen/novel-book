<?php

use App\Livewire\Home;
use App\Livewire\Partials\Books\BookDetails;
use App\Livewire\Partials\Setting\ChangeLanguage;
use App\Livewire\Partials\Setting\ReaderSetting;
use App\Livewire\Partials\Setting\SettingPrivacy;
use App\Livewire\Partials\UserProfile\PasswordSecurity;
use App\Livewire\Partials\UserProfile\PersonalDetail;
use App\Livewire\Partials\UserProfile\Reader;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;


Route::get('/', Home::class)
    ->middleware(['auth', 'verified'])
    ->name('home');

Route::middleware(['auth'])->group(function () {

    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

Route::group([], function(){
    Route::get('/book_details', BookDetails::class)->name('book-details');
});

Route::group([], function () {
    Route::get('/reader_profile', Reader::class)->name('reader');
    Route::get('/personal_detail', PersonalDetail::class)->name('personal_detail');
    Route::get('/password_security', PasswordSecurity::class)->name('password-security');
});

Route::group([], function () {
    Route::get('/change_language', ChangeLanguage::class)->name('change_language');
    Route::get('/reader_setting', ReaderSetting::class)->name('reader_setting');
    Route::get('/setting_privacy', SettingPrivacy::class)->name('setting_privacy');
});

require __DIR__ . '/auth.php';
