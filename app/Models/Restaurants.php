<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Restaurants extends Model
{
    use HasFactory;
    protected $table = 'restraunt';
    public $timestamps = false;

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItems::class, 'restaurant_id' , 'restaurant_id');
    }

}
