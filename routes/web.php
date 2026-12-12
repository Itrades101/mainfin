<?php

use App\Http\Controllers\Admin\ClearCacheController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Models\Settings;
use Laravel\Fortify\Http\Controllers\NewPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__ . '/home.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/user.php';
require __DIR__ . '/botman.php';

// Cron route to process matured investments

Route::get('/cron/process-matured-investments', function () {
    Artisan::call('investments:process-matured');
    return 'Matured investments processed successfully';
});

//activate and deactivate Online Trader
Route::any('/activate', function () {
    return view('activate.index', [
        'settings' => Settings::where('id', '1')->first(),
    ]);
});

Route::get('/offline', function () {
    return view('vendor.laravelpwa.offline');
});

Route::get('register-license', [ClearCacheController::class, 'saveLicense']);

Route::any('/revoke', function () {
    return view('revoke.index');
});

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware(['guest:' . config('fortify.guard')])
    ->name('password.update');

// Banned user route (should be accessible without authentication)
Route::get('/account-banned', [App\Http\Controllers\User\BanController::class, 'bannedPage'])->name('user.banned');
