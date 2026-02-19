<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavigationMenu extends Model
{
    use HasFactory;
      use HasFactory;
    protected $table = 'navigation_menus';
    protected $fillable = ['name', 'url', 'parent_id', 'order', 'is_active','icon'];

    public function flight_menu(){
        return $this->hasMany(FlightMenu::class,'parent_id');
    }
}
