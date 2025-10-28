<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quizz extends Model
{
    protected $table = 'quizzes';
    protected $fillable = [
        'quizztitle',
        'starttime',
        'endtime',
        'durationseconds',
        'participationprice',
        'currency',
        'quizzdescription',
        'quizzstatus',
        'quizzcoverimage',
    ];
    public function questions()
    {
        return $this->hasMany(Question::class, 'quiz_id');
    }
}
