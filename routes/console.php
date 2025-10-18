<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Schedule::command('delete:inactive_users')
->before (function(){
//do this
})
->after (function(){
//do this
})
->everyMinute();
//{
   //    User::withTrashed()->where('status',0)->restore();
   //$ts->command('delete:inactive_users')->everyMinute();
//});