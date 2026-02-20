<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavigationMenuu extends Model
{
    use HasFactory;
    protected $table='navigation_menuus';
    protected $fillable = ['name',
    'parent_id',
    'url',
    'order_id',
    'is_active'];
    public function flight_menuu(){
        return $this->hasMany(FlightMenuu::class,'parent_id');
    }
}
