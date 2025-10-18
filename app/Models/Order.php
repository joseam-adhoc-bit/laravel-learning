<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function getStatusTextAttribute()
    {
        if($this->status==1) return "Placed";
        else return "Delivered";
        
    }
    protected $appends=['status_text'];
}
