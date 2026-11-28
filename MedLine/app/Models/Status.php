<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    protected $guarded = [];
    
    public const NEW = 'новая';
 
    public const TITLES = ['новая', 'подтверждена', 'приём состоялся', 'отменена'];

    public function orders() {
        return $this->hasMany(Order::class);
    }
}
