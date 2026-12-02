<?php

use App\Http\Controllers\PagesController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/key/{command}', function($command){
     Artisan::call($command);
     return 'success';
});
Route::get('/', [PagesController::class, 'welcome']);
Route::get('about', [PagesController::class, 'about']);
Route::get('history', [PagesController::class, 'history']);
Route::get('original', [PagesController::class, 'original']);
Route::get('blogs', [PagesController::class, 'blog']);
Route::get('all-members', [PagesController::class, 'member']);
Route::get('member/{id}', [PagesController::class, 'memberDetail'])->name('memberDetail');
Route::get('contact', [PagesController::class, 'contact']);
Route::get('test', [PagesController::class, 'ttest']);
Route::get('import', [PagesController::class, 'import']);

Route::get('countries', [PagesController::class, 'countries'])->name('countries');
Route::get('countries/{name}', [PagesController::class, 'countryName'])->name('countries.name');
Route::get('country/{member}', [PagesController::class, 'cmember'])->name('cmember');

Route::get('states/{name}', [PagesController::class, 'stateName'])->name('states.name');
Route::get('state/{member}', [PagesController::class, 'smember'])->name('smember');

Route::get('local-govt/{name}', [PagesController::class, 'lmember'])->name('lmember');

Route::get('guilds/{guild}', [PagesController::class, 'guild'])->name('guilds');

Route::get('Administrators/{admin}', [PagesController::class, 'administrator'])->name('Administrators');

Route::post('search', [PagesController::class, 'search']);

Route::post('admin', [PagesController::class, 'admin']);

Route::get('u/members', [MemberController::class, 'index'])->name('members.index');
Route::get('u/members/{id}', [MemberController::class, 'show'])->name('members.show');
Route::post('u/members', [MemberController::class, 'store'])->name('members.store');
Route::get('u/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
Route::put('u/members/{id}', [MemberController::class, 'update'])->name('members.update');
Route::delete('u/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    
Route::view('management', 'management')
    ->middleware('auth')
    ->name('management');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
