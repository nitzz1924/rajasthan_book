<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Number extends Model
{
    //
    protected $fillable = ['number', 'one_digit', 'two_digit', 'three_digit_count', 'three_digit_total', 'status'];
}
