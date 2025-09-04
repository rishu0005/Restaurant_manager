<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuItems extends Model
{
    use HasFactory;
    protected $table = 'menu-items';

    public $timestamps = false;

    function restaurant()
    {
        return $this->belongsTo(Restaurants::class, 'restaurant_id' , 'restaurant_id');
    }
}
