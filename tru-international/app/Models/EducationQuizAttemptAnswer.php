<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationQuizAttemptAnswer extends Model
{
    protected $table = 'education_quiz_attempt_answers';

    protected $fillable = [
        'quiz_attempt_id',
        'education_quiz_id',
        'question_id',
        'question_text',
        'question_type',
        'selected_answer_ids',
        'selected_answer_texts',
        'correct_answer_ids',
        'correct_answer_texts',
        'is_correct',
        'points_earned',
        'points_possible',
        'time_spent_seconds',
        'answered_at',
        'notes',
        'created_date',
        'updated_date',
    ];

    protected $casts = [
        'selected_answer_ids' => 'array',
        'selected_answer_texts' => 'array',
        'correct_answer_ids' => 'array',
        'correct_answer_texts' => 'array',
        'is_correct' => 'boolean',
        'points_earned' => 'float',
        'points_possible' => 'float',
        'answered_at' => 'datetime',
    ];

    public $timestamps = false;

    public function attempt()
    {
        return $this->belongsTo(EducationQuizAttempt::class, 'quiz_attempt_id');
    }

    public function quiz()
    {
        return $this->belongsTo(EducationQuiz::class, 'education_quiz_id');
    }
}

