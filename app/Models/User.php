<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $primaryKey='user_id';
     protected $Dates=['date_of_birth'];
     //protected $fillable=['name','email','date_of _birth','status'];
     protected $guarded=[];
     //protected $hidden=['user_id'];
    
    public function getDateOfBirthFormattedAttribute()
    {
        return date('d-M-Y',strtotime($this->date_of_birth));
    }


    public function setDateOfBirthAttribute($value)
    {
        $this->attributes['date_of _birth']=date('Y-m-d',strtotime($value));
    }
     public function getStatusTextAttribute()
    {
        if($this->status==1) return "Active";
        else return "Inactive";
        
    }
    public function scopeActive($query)
    {
        return $query->where('status',1);
    }
    protected $appends=['date_of_birth_formatted','status_text'];
 /*    protected $fillable = [
        'name',
        'email',
        'password',
    ]; */

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    // protected $hidden = [
    //     'password',
    //     'remember_token',
    // ];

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

    public function address()
    {
        return $this->hasOne(UserAddress::class,'user_id','user_id');
    }

     public function orders()
    {
        return $this->hasMany(Order::class,'user_id','user_id');
    }
}
