<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    // fillable
    protected $fillable = ['name', 'color', 'image', 'icon'];
}
