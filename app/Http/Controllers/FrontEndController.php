<?php

namespace App\Http\Controllers;

use App\Events\NewUserCreated;
use App\Mail\UserCreatedmMail;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserAddress;
//use App\Http\Controllers\Artisan;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
//use Illuminate\Support\Facades\Log;

class FrontEndController extends Controller
{
    public function homePage(){
        $a=5;
        $b=10;
        $c=$a*$b;   
        $age=30;
        $record=[];
        $status=3;
        $colors=['red','green','blue','yellow','orange'];
                $users=User::find(43);
/*                 $users=User::where('user_id','=',43)->first();
                 $users=User::where('email','rogers35@example.com')->first();
                $users=User::whereIn('user_id',[23,43])->get(); */
               
                if(cache()->has('users'))
                {
                    $users=cache()->get('users');
                }
                else {
                       $users=User::doesntHave('orders')->withCount('orders')->withTrashed()->active()->paginate(10);
                      cache()->put('users',$users);
                }

                      
                     
                Log::info('query executed');  
                return view('welcome',compact('users'));

              
               
                
        //return $users;
  
/*       $name='ims nitc';
        $newName=strtoupper($name);  */
        //return view('welcome',compact('c','newName','age','record','status','colors'));
        //session()->put('user_name','ims');
        //session()->put('user_id',45);
        //session()->get('date',date('d-M-Y'));
        

    }

    public function create()
    {
       //return session()->get('user_id');
       Artisan::call('delete:inactive_users');
       session()->increment('user_id');
        return view('users.create');
    }

       public function save()
    {
        
       /*  $name=request('name');
        $email=request('email');
        $dob=request('date_of_birth');
        $status=request('status'); */
        
/* User::create(
            [
                'name'=>request('name'),
                'email'=>request('email'),
                'date_of _birth'=>request('date_of_birth'),
                'status'=>request('status')    

            ]   
            ); */ 

            // $user=User::firstOrCreate(
            //     [
            //         'email'=>request('email')
            //     ],
            //     [
            //         'name'=>request('name'),    
            //     'date_of _birth'=>request('date_of_birth'),
            //     'status'=>request('status') 
            //     ]
            //     );

            request()->validate(
                [
                    'name'=>'required|min:2|max:15',
                    'email'=>'required'
                ]
                );

                  $user=User::updateOrCreate(
                [
                    'email'=>request('email')
                ],
                [
                    'name'=>request('name'),    
                'date_of _birth'=>request('date_of_birth'),
                'status'=>request('status') 
                ]
                );

                //Mail::to('joseam_adhoc@nitc.ac.in')->cc('abc@gmail.com')->bcc('xyz@gmail.com')->send(new UserCreatedmMail($user));
                NewUserCreated::dispatch($user);
                 cache()->forget('users');
                return redirect()->route('home')->with ('message','User created successfully!!!');
/* 
            $user=new User;
            $user->name=$name;
             $user->email=$email;
              $user->date_of _birth=$dob;
               $user->status=$status  ;

            $user->save(); */
            return "1 row inserted";
    }

      public function edit($userId)
    {
        
        $user=User::find(decrypt($userId));
        //return $user;
       // return ('edit page');
       return view('users.edit',compact('user'));
    }

    public function view($userId)
    {
        
        $user=User::has('address')->find(decrypt($userId));
        //$address=UserAddress::find(1);
        //return $address;
       // return ('edit page');
       return view('users.view',compact('user'));
    }

       public function update()
    {
        $userId= decrypt(request('user_id'));
        //$userId= decrypt(request('user_id'));
        $user=User::find($userId);
        //return $user;
        $user->update(
        
            [
            'name'=>request('name'),
                'email'=>request('email'),
                'date_of _birth'=>request('date_of_birth'),
                'status'=>request('status') 
            ]
        
            );
            session()->flush();
            session()->flash('date',date('d-M-Y'));
           return redirect()->route('home')->with('message','Updated successfully!!!');
    }
    public function delete($userId)
    {
        User::find(decrypt($userId))->delete();;

      return redirect()->route('home')->with('message','Deleted successfully!!!');
    }

       public function forceDelete($userId)
    {
        User::find(decrypt($userId))->forceDelete();;

      return redirect()->route('home')->with('message','Force Deleted successfully!!!');
    }
   public function activate($userId)
    { 
        $user=User::withTrashed()->find(decrypt($userId));
         $user->restore();
         return redirect()->route('home')->with('message','User Activated successfully!!!');

    }
    public function aboutUs(){
        return view('about_Us');    
    }
       public function contactUs(){
        return view('contact_Us');
    }
}
