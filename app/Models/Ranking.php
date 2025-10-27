<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ranking extends Model
{
    protected $fillable = [
        'quizz_id',
        'rank',
        'rank_price',
        'description',
    ];
}
