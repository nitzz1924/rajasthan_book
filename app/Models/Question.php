<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';
    protected $casts = [
        'options' => 'array', // Automatically decode JSON
    ];
    protected $fillable = [
        'quiz_id',
        'question_text',
        'question_type',
        'media_url',
        'marks_positive',
        'options',
    ];
    public function quiz()
    {
        return $this->belongsTo(Quizz::class, 'quiz_id');
    }
}
