<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAnswer extends Model
{
    protected $table = 'user_answers';

    protected $fillable = [
        'user_id',
        'quizz_id',
        'answers',
    ];

    protected $casts = [
        'answers' => 'array',
    ];
}
