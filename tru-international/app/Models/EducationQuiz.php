<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationQuiz extends Model
{
    protected $table = 'education_quiz';

    protected $fillable = [
        'title',
        'description',
        'passing_grade',
        'questions',
        'education_module_id',
        'education_course_id',
        'education_topic_id',
        'education_level_id',
        'sort_id',
        'delete_flg',
        'created_date',
        'created_user',
        'updated_date',
        'updated_user',
    ];

    protected $casts = [
        'questions' => 'array',
        'passing_grade' => 'float',
    ];

    public $timestamps = false;

    public function module()
    {
        return $this->belongsTo(EducationModule::class, 'education_module_id');
    }

    public function course()
    {
        return $this->belongsTo(EducationCourse::class, 'education_course_id');
    }

    public function attempts()
    {
        return $this->hasMany(EducationQuizAttempt::class, 'education_quiz_id');
    }
}

