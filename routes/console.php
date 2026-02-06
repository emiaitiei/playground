<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('users:reset-password {password=12345}', function (string $password) {
    $users = User::all();
    $users->each(function (User $user) use ($password) {
        $user->password = $password;
        $user->save();
    });
    $this->info('Password ' . $users->count() . ' user telah diubah menjadi: ' . $password);
})->purpose('Set password semua user (default: 12345)');
