<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User; 

class DeleteInactiveUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete:inactive_users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will delete all inactive users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //User::where('status',0)->delete();
        //$name=$this->argument('name');
        //dd($name);
      /*   $name=$this->ask('Your name:?');
        $password=$this->secret('your password');
        if($this->confirm('are you sure?'))
        {
            dd('yes proceed');
        }
        dd($name,$password);  
        User::where('name',$name)->get(); */


       /*  $name=$this->anticipate('Your name',['Imss','Dsss']);
        dd($name);
         User::where('name',$name)->get(); */
           User::where('status',0)->delete();
    }
}
