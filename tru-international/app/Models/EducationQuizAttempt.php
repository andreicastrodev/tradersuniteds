<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationQuizAttempt extends Model
{
    protected $table = 'education_quiz_attempts';

    protected $fillable = [
        'education_quiz_id',
        'user_id',
        'score',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'unanswered',
        'is_passed',
        'passing_grade',
        'started_at',
        'completed_at',
        'time_taken_seconds',
        'status',
        'answers_summary',
        'created_date',
        'updated_date',
    ];

    protected $casts = [
        'score' => 'float',
        'passing_grade' => 'float',
        'is_passed' => 'boolean',
        'answers_summary' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public $timestamps = false;

    public function quiz()
    {
        return $this->belongsTo(EducationQuiz::class, 'education_quiz_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function answers()
    {
        return $this->hasMany(EducationQuizAttemptAnswer::class, 'quiz_attempt_id');
    }
}

