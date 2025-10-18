<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\LoginController;

Route::get('/', [LoginController::class,'login'])->name('login.user'); 
Route::post('do-login', [LoginController::class,'doLogin'])->name('do.login'); 

Route::group(['middleware'=>('user_auth')],function()
{
Route::get('logout', [LoginController::class,'logout'])->name('logout'); 
    Route::get('users', [FrontEndController::class,'homePage'])->name('home'); 
     Route::get('new-user', [FrontEndController::class,'create'])->name('create.user'); 
       Route::post('save-user', [FrontEndController::class,'save'])->name('save.user'); 
       Route::get('activate-user/{userId}', [FrontEndController::class,'activate'])->name('activate.user'); 
    Route::get('edit-user/{userId}', [FrontEndController::class,'edit'])->name('edit.user'); 
        Route::get('view-user/{userId}', [FrontEndController::class,'view'])->name('view.user'); 
    Route::post('update-user', [FrontEndController::class,'update'])->name('update.user'); 
    Route::get('delete-user/{userId}', [FrontEndController::class,'delete'])->name('delete.user'); 
    Route::get('force-delete-user/{userId}', [FrontEndController::class,'forceDelete'])->name('force.delete.user'); 
}
);


    Route::group(['prefix'=>'user'], function(){
    Route::get('about-us', [FrontEndController::class, 'aboutUs'])->name('about.us');
    Route::get('contact-us', [FrontEndController::class, 'contactUs'])->name('contact.us');
    });
    