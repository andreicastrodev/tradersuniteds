<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Models\EducationModule;
// use App\Models\EducationCourse;
use App\Models\EducationLesson;
use App\Models\EducationModule;
use App\Models\EducationQuiz;
use App\Models\EducationTopic;
use App\Models\EducationCourse;
use Illuminate\Support\Carbon; // Import Carbon
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class EducationLessonController extends Controller
{

    public function page($id)
    {

         // Find the education level by ID
        $hashedID = numhash($id);
        $educationLesson = EducationLesson::findOrFail($hashedID);


        return response()->json($educationLesson);

       
    }

    public function RetrieveID($name)
    {

        $educationLesson = EducationLesson::where('slug_lesson', $name)->first();

        if ($educationLesson) {
            // Hash the ID using numhash()
            $hashedID = numhash($educationLesson->id);

            // Return the hashed ID
            return response()->json(['hashed_id' => $hashedID]);
        } else {
            // If no record was found, return an error response
            return response()->json(['error' => 'Education topic not found.'], 404);
        }


    }

    public function index($module_id) {

        $hashed_Module_id = numhash($module_id);


        $educationCourseLessons = EducationLesson::where('delete_flg', 0)
        ->where('education_module_id', $hashed_Module_id)
        ->get(); // Fetch blocked users

        $hashedEducationLesson = $educationCourseLessons->map(function ($educationCourseLesson) {
            $educationCourseLesson->id = numhash($educationCourseLesson->id);

            $educationCourseLesson->education_module_id = numhash($educationCourseLesson->education_module_id);

            return $educationCourseLesson;
        });

        

        return response()->json($hashedEducationLesson);
    }

    public function store(Request $request) {

        $Hashed_lesson_id = $request->id_course_module;
        $time_lesson = $request->time_lesson;
        $name_lesson = $request->name_lesson;
        $content_lesson = $request->content_lesson;

        $Module_id = numhash($Hashed_lesson_id);

        // return $content_lesson;

        

        // Check if the name_level already exists and delete_flg is 0
        $existingLesson = EducationLesson::where('name_lesson', $request->name_lesson)
            ->where('delete_flg', 0)
            ->exists();
        
        if ($existingLesson) {
            // Return 1 if name_level already exists
            echo 1;
            return;
        }

        // Validate incoming request data
        $validatedData = $request->validate([
            'name_lesson' => 'required|string|max:255'
            // Add other validation rules here if needed
        ]);

        // // Create a new EducationLevel instance
        $educationLesson = new EducationLesson();
        $educationLesson->name_lesson = $validatedData['name_lesson'];

        // // Set the current date and time for created_date and updated_date
        $now = Carbon::now();
        $educationLesson->created_date = $now;
        $educationLesson->updated_date = $now;

        // // Set other attributes here if needed
        $educationLesson->education_module_id = $Module_id;
        $educationLesson->time_lesson = $time_lesson;
        $educationLesson->content_lesson = $content_lesson;


        
        // // Save the EducationLevel instance
        $educationLesson->save();

        // Return a success message or perform any other action
        return 0;
    }

    public function update(Request $request, $id) {
        // Find the education level by ID
        $hashedID = numhash($id);

        $Hashed_lesson_id = $request->id_course_module;
        $time_lesson = $request->time_lesson;
        $name_lesson = $request->name_lesson;
        $content_lesson = $request->content_lesson;

        $Module_id = numhash($Hashed_lesson_id);

        $educationLesson = EducationLesson::findOrFail($hashedID);


        $existingLesson = EducationLesson::where('name_lesson', $request->name_lesson)
            ->where('delete_flg', 0)
            ->where('id', '!=', $hashedID) // Exclude the current education level being updated
            ->exists();
        
        if ($existingLesson) {
            // Return 1 if name_level already exists
            echo 1;
            return;
        }

        // Validate incoming request data
        $validatedData = $request->validate([
            'name_lesson' => 'required|string|max:255'
            // Add other validation rules here if needed
        ]);

        // // Create a new EducationLevel instance
        $educationLesson->name_lesson = $validatedData['name_lesson'];

        // // Set the current date and time for created_date and updated_date
        $now = Carbon::now();
        $educationLesson->updated_date = $now;

        // // Set other attributes here if needed
        $educationLesson->education_module_id = $Module_id;
        $educationLesson->time_lesson = $time_lesson;
        $educationLesson->content_lesson = $content_lesson;

        // // Save the EducationLevel instance
        $educationLesson->save();

        // Return a success message or perform any other action
        return 0;
    }   

    public function delete($id) {
        // Find the education level by ID
        $hashedID = numhash($id);
        $educationCourseLesson = EducationLesson::findOrFail($hashedID);

        // Update delete_flg to mark as deleted (soft delete)
        $educationCourseLesson->delete_flg = 1;
        $educationCourseLesson->save();

        // Return a success message or perform any other action
        return 0;
    }

    public function completeLesson(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $courseIdHashed = $request->input('education_course_id');
        $moduleIdHashed = $request->input('education_module_id');
        $lessonIdHashed = $request->input('education_lesson_id');
        $topicIdHashed  = $request->input('education_topic_id');

        if (!$courseIdHashed || !$lessonIdHashed) {
            return response()->json(['message' => 'education_course_id and education_lesson_id are required'], 422);
        }

        $courseId = numhash($courseIdHashed);
        $moduleId = $moduleIdHashed ? numhash($moduleIdHashed) : null;
        $lessonId = numhash($lessonIdHashed);
        $topicId  = $topicIdHashed ? numhash($topicIdHashed) : null;

        $now = Carbon::now();

        $where = [
            'user_id' => $user->id,
            'education_course_id' => $courseId,
            'education_module_id' => $moduleId,
            'education_lesson_id' => $lessonId,
            'education_topic_id' => $topicId,
        ];

        $existing = DB::table('user_course_progress')->where($where)->first();

        if ($existing) {
            DB::table('user_course_progress')->where('id', $existing->id)->update([
                'last_accessed_date' => $now,
                'is_completed' => 1,
                'progress_percent' => 100.00,
                'completion_date' => $existing->completion_date ?: $now,
                'delete_flg' => 0,
                'updated_date' => $now,
            ]);
        } else {
            DB::table('user_course_progress')->insert([
                'user_id' => $user->id,
                'education_course_id' => $courseId,
                'education_module_id' => $moduleId,
                'education_lesson_id' => $lessonId,
                'education_topic_id' => $topicId,
                'first_accessed_date' => $now,
                'last_accessed_date' => $now,
                'is_completed' => 1,
                'progress_percent' => 100.00,
                'start_date' => $now,
                'completion_date' => $now,
                'delete_flg' => 0,
                'created_date' => $now,
                'updated_date' => $now,
            ]);
        }

        // Check if this is the last lesson in the module and redirect to quiz if available
        if ($moduleId) {
            $module = EducationModule::find($moduleId);
            if ($module) {
                // Get all lessons in this module
                $allLessonsInModule = EducationLesson::where('education_module_id', $moduleId)
                    ->where('delete_flg', 0)
                    ->orderBy('sort_id', 'asc')
                    ->get();
                
                // Check if this is the last lesson
                $lastLesson = $allLessonsInModule->last();
                if ($lastLesson && $lastLesson->id == $lessonId) {
                    // Check if all lessons in module are now completed
                    $completedLessonsInModule = DB::table('user_course_progress')
                        ->where('user_id', $user->id)
                        ->where('education_module_id', $moduleId)
                        ->where('education_course_id', $courseId)
                        ->where('is_completed', 1)
                        ->where('delete_flg', 0)
                        ->pluck('education_lesson_id')
                        ->toArray();
                    
                    $allLessonsCompleted = $allLessonsInModule->count() > 0 && 
                        count($completedLessonsInModule) === $allLessonsInModule->count();
                    
                    // If all lessons completed, check for quiz
                    if ($allLessonsCompleted) {
                        $quiz = EducationQuiz::where('education_module_id', $moduleId)
                            ->where('education_course_id', $courseId)
                            ->where('delete_flg', 0)
                            ->first();
                        
                        if (!$quiz) {
                            // Try with just module_id
                            $quiz = EducationQuiz::where('education_module_id', $moduleId)
                                ->where('delete_flg', 0)
                                ->first();
                        }
                        
                        if ($quiz) {
                            // Get topic and course slugs for redirect
                            $topic = EducationTopic::find($topicId);
                            $course = EducationCourse::find($courseId);
                            
                            if ($topic && $course) {
                                $quizUrl = "/tradegeek/{$topic->name_topic}/{$course->course_slug}/quiz/" . numhash($moduleId);
                                return response()->json([
                                    'message' => 'Lesson progress saved',
                                    'redirect' => $quizUrl
                                ]);
                            }
                        }
                    }
                }
            }
        }

        return response()->json(['message' => 'Lesson progress saved']);
    }

}



