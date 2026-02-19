<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlightMenu extends Model
{
    use HasFactory;
    protected $table='flight_menus';

    protected $fillable = ['name',
    'url',
    'parent_id',
    'order',
    'is_active',
    'icon'];
}
