<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\EducationQuiz;
use App\Models\EducationQuizAttempt;
use App\Models\EducationQuizAttemptAnswer;
use App\Models\EducationTopic;
use App\Models\EducationCourse;
use App\Models\EducationModule;
use App\Models\EducationLesson;
use App\Models\User;
use Carbon\Carbon;

class EducationQuizController extends Controller
{
    public function show($topic, $course_slug, $module_id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $educationTopic = EducationTopic::whereRaw('BINARY name_topic = ?', [$topic])->first();
        if (!$educationTopic) {
            return redirect('/tradegeek');
        }

        $educationCourse = EducationCourse::whereRaw('BINARY course_slug = ?', $course_slug)
            ->where('delete_flg', 0)
            ->first();
        if (!$educationCourse) {
            return redirect("/tradegeek/{$topic}");
        }

        $hashedModuleId = numhash($module_id);
        $educationModule = EducationModule::where('id', $hashedModuleId)
            ->where('delete_flg', 0)
            ->first();
        if (!$educationModule) {
            return redirect("/tradegeek/{$topic}/{$course_slug}");
        }

        // Get quiz for this module
        $quiz = EducationQuiz::where('education_module_id', $hashedModuleId)
            ->where('education_course_id', $educationCourse->id)
            ->where('education_topic_id', $educationTopic->id)
            ->where('delete_flg', 0)
            ->first();

        if (!$quiz) {
            return redirect("/tradegeek/{$topic}/{$course_slug}")
                ->with('error', 'No quiz available for this module.');
        }

        // Check if all lessons in module are completed
        $allLessons = EducationLesson::where('education_module_id', $hashedModuleId)
            ->where('delete_flg', 0)
            ->orderBy('sort_id', 'asc')
            ->get();

        $completedLessons = DB::table('user_course_progress')
            ->where('user_id', $user->id)
            ->where('education_module_id', $hashedModuleId)
            ->where('education_course_id', $educationCourse->id)
            ->where('is_completed', 1)
            ->where('delete_flg', 0)
            ->pluck('education_lesson_id')
            ->toArray();
        
        // Ensure $completedLessons is always an array
        if (!is_array($completedLessons)) {
            $completedLessons = [];
        }

        $allLessonsCount = $allLessons->count();
        $completedCount = count($completedLessons);
        $allLessonsCompleted = $allLessonsCount > 0 && $completedCount === $allLessonsCount;
        
        // Require all lessons to be completed before taking the quiz
        if (!$allLessonsCompleted) {
            return redirect("/tradegeek/{$topic}/{$course_slug}")
                ->with('error', 'Please complete all lessons in this module before taking the quiz.');
        }
        
        $showCompletionWarning = false;

        // Get user's latest attempt
        $latestAttempt = EducationQuizAttempt::where('education_quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->orderBy('created_date', 'desc')
            ->first();

        // Check if user has passed
        $hasPassed = $latestAttempt && $latestAttempt->is_passed;
        
        // Ensure questions is decoded properly
        $questions = is_array($quiz->questions) ? $quiz->questions : json_decode($quiz->questions, true);
        $questions = $questions ?? [];
        $totalQuestions = count($questions);

        // Fetch user information and community info (similar to lesson page)
        $user_auth = User::with('userInformation')->find($user->id);
        $numhashed_id = numhash($user->id);
        $userInfo = $user_auth->userInformation;
        $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
        $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
        $public_uid = basename($parsedUrl);
        $user_communitrade_id = $user_auth->CommuniTrade_ID;

        // Fetch community info with required cookies
        $cookies = env('COMMUNITRADE_COOKIES');
        $responseCommunity = Http::withHeaders([
            'Cookie' => $cookies
        ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

        $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

        // Fetch gamification info
        $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
        $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

        return view('pages.education.quiz', [
            'title' => "TradersUnited - {$quiz->title}",
            'meta_description' => $quiz->description ?? "Take the quiz for {$educationModule->name_module}",
            'user_id' => $numhashed_id,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'communityInfo' => $communityInfo,
            'comunitradeGamification' => $comunitradeGamification,
            'quiz' => $quiz,
            'topic' => $educationTopic,
            'course' => $educationCourse,
            'module' => $educationModule,
            'latestAttempt' => $latestAttempt,
            'hasPassed' => $hasPassed,
            'allLessonsCompleted' => $allLessonsCompleted,
            'showCompletionWarning' => $showCompletionWarning ?? false,
            'allLessons' => $allLessons,
            'completedLessons' => $completedLessons,
            'totalLessons' => $allLessonsCount,
            'completedCount' => $completedCount,
            'totalQuestions' => $totalQuestions,
        ]);
    }

    public function start(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $quizIdInput = $request->input('quiz_id');
            if (!$quizIdInput) {
                return response()->json(['error' => 'Quiz ID is required'], 400);
            }

            // The quiz_id is hashed from JavaScript, so we need to unhash it (numhash is its own inverse)
            // Since numhash is reversible (bitwise swap), applying it again gives us the original ID
            $quizId = numhash($quizIdInput);
            $quiz = EducationQuiz::find($quizId);

            if (!$quiz || $quiz->delete_flg == 1) {
                return response()->json(['error' => 'Quiz not found'], 404);
            }
        
            // Check if all lessons in module are completed before allowing quiz to start
            $allLessons = EducationLesson::where('education_module_id', $quiz->education_module_id)
                ->where('delete_flg', 0)
                ->get();

            $completedLessons = DB::table('user_course_progress')
                ->where('user_id', $user->id)
                ->where('education_module_id', $quiz->education_module_id)
                ->where('education_course_id', $quiz->education_course_id)
                ->where('is_completed', 1)
                ->where('delete_flg', 0)
                ->pluck('education_lesson_id')
                ->toArray();

            $allLessonsCompleted = $allLessons->count() > 0 && 
                count($completedLessons) === $allLessons->count();
                
            if (!$allLessonsCompleted) {
                return response()->json([
                    'error' => 'Please complete all lessons in this module before starting the quiz.',
                    'completed' => count($completedLessons),
                    'total' => $allLessons->count()
                ], 400);
            }

            // Decode questions properly
            $questions = is_array($quiz->questions) ? $quiz->questions : json_decode($quiz->questions, true);
            $questions = $questions ?? [];
            $totalQuestions = count($questions);

            // Create new attempt
            $attempt = new EducationQuizAttempt();
            $attempt->education_quiz_id = $quizId;
            $attempt->user_id = $user->id;
            $attempt->total_questions = $totalQuestions;
            $attempt->status = 'in_progress';
            $attempt->started_at = Carbon::now();
            $attempt->passing_grade = $quiz->passing_grade;
            $attempt->created_date = Carbon::now();
            $attempt->save();

            return response()->json([
                'success' => true,
                'attempt_id' => numhash($attempt->id),
                'questions' => $questions,
            ]);
        } catch (\Exception $e) {
            Log::error('Quiz start error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'quiz_id' => $request->input('quiz_id')
            ]);
            return response()->json([
                'error' => 'An error occurred while starting the quiz. Please try again.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function submit(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $attemptId = numhash($request->input('attempt_id'));
            $quizId = numhash($request->input('quiz_id'));
            $answers = $request->input('answers', []);
            $timeSpent = $request->input('time_spent_seconds', 0);

            $attempt = EducationQuizAttempt::find($attemptId);
            if (!$attempt || $attempt->user_id != $user->id) {
                return response()->json(['error' => 'Invalid attempt'], 404);
            }

            $quiz = EducationQuiz::find($quizId);
            if (!$quiz) {
                return response()->json(['error' => 'Quiz not found'], 404);
            }

            $questions = is_array($quiz->questions) ? $quiz->questions : json_decode($quiz->questions, true);
            $questions = $questions ?? [];
            $totalQuestions = count($questions);
            
            if ($totalQuestions === 0) {
                return response()->json(['error' => 'Quiz has no questions'], 400);
            }
            
            $correctAnswers = 0;
            $wrongAnswers = 0;
            $unanswered = 0;
            $totalPoints = 0;
            $earnedPoints = 0;

            // Process each answer
            foreach ($questions as $questionIndex => $question) {
                if (!is_array($question)) {
                    Log::warning('Invalid question format', ['question_index' => $questionIndex, 'question' => $question]);
                    continue;
                }
                
                $questionId = isset($question['id']) ? $question['id'] : $questionIndex;
                // Ensure questionId is a string or integer
                $questionId = is_scalar($questionId) ? (string)$questionId : (string)$questionIndex;
                $questionType = $question['type'] ?? 'multiple';
                
                // Normalize question type to database-compatible values
                // Database column is likely VARCHAR or ENUM with shorter values
                if ($questionType === 'single_choice' || $questionType === 'single') {
                    $questionType = 'single';
                } elseif ($questionType === 'multiple_choice' || $questionType === 'multiple') {
                    $questionType = 'multiple';
                } else {
                    // Default to 'multiple' if unknown type
                    $questionType = 'multiple';
                }
                
                // Extract correct answer IDs from answers array where isCorrect is true
                $correctAnswerIds = [];
                $correctAnswerTexts = [];
                if (isset($question['answers']) && is_array($question['answers'])) {
                    foreach ($question['answers'] as $ans) {
                        if (isset($ans['isCorrect']) && $ans['isCorrect'] === true) {
                            // Normalize ID to string to match JavaScript format
                            $answerId = isset($ans['id']) ? strval($ans['id']) : '';
                            if (!empty($answerId)) {
                                $correctAnswerIds[] = $answerId;
                                $correctAnswerTexts[] = $ans['text'] ?? '';
                            }
                        }
                    }
                } elseif (isset($question['correct_answer_ids'])) {
                    $correctAnswerIds = is_array($question['correct_answer_ids']) 
                        ? array_map('strval', $question['correct_answer_ids']) 
                        : [];
                    $correctAnswerTexts = isset($question['correct_answer_texts']) 
                        ? (is_array($question['correct_answer_texts']) ? $question['correct_answer_texts'] : [])
                        : [];
                }
                
                $points = floatval($question['points'] ?? 1);

                $userAnswer = $answers[$questionIndex] ?? null;
                $selectedAnswerIds = isset($userAnswer['selected_ids']) && is_array($userAnswer['selected_ids']) 
                    ? $userAnswer['selected_ids'] 
                    : [];
                $selectedAnswerTexts = isset($userAnswer['selected_texts']) && is_array($userAnswer['selected_texts']) 
                    ? $userAnswer['selected_texts'] 
                    : [];

                $isCorrect = false;
                $pointsEarned = 0;

                if (empty($selectedAnswerIds)) {
                    $unanswered++;
                } else {
                    // Check if answer is correct
                    if ($questionType === 'multiple' || $questionType === 'single') {
                        // Normalize all IDs to strings for comparison (JavaScript sends strings)
                        $selectedAnswerIds = array_map('strval', $selectedAnswerIds);
                        $correctAnswerIds = array_map('strval', $correctAnswerIds);
                        
                        // Sort arrays for comparison
                        sort($selectedAnswerIds);
                        sort($correctAnswerIds);
                        
                        // Compare arrays (both should be sorted and have same values)
                        $isCorrect = count($selectedAnswerIds) === count($correctAnswerIds) && 
                                     $selectedAnswerIds === $correctAnswerIds;
                    } elseif ($questionType === 'true_false') {
                        // Normalize to strings for comparison
                        $selectedId = strval($selectedAnswerIds[0]);
                        $correctAnswerIds = array_map('strval', $correctAnswerIds);
                        $isCorrect = !empty($selectedAnswerIds) && 
                            in_array($selectedId, $correctAnswerIds, true);
                    }

                    if ($isCorrect) {
                        $correctAnswers++;
                        $pointsEarned = $points;
                    } else {
                        $wrongAnswers++;
                    }
                }

                $totalPoints += $points;
                $earnedPoints += $pointsEarned;

                // Save answer - ensure arrays are properly formatted
                try {
                    $answer = new EducationQuizAttemptAnswer();
                    $answer->quiz_attempt_id = $attempt->id;
                    $answer->education_quiz_id = $quizId;
                    $answer->question_id = $questionId;
                    $answer->question_text = $question['text'] ?? $question['question'] ?? '';
                    $answer->question_type = $questionType;
                    $answer->selected_answer_ids = is_array($selectedAnswerIds) ? $selectedAnswerIds : [];
                    $answer->selected_answer_texts = is_array($selectedAnswerTexts) ? $selectedAnswerTexts : [];
                    $answer->correct_answer_ids = is_array($correctAnswerIds) ? $correctAnswerIds : [];
                    $answer->correct_answer_texts = is_array($correctAnswerTexts) ? $correctAnswerTexts : [];
                    $answer->is_correct = (bool) $isCorrect;
                    $answer->points_earned = floatval($pointsEarned);
                    $answer->points_possible = floatval($points);
                    $answer->time_spent_seconds = $totalQuestions > 0 ? ($timeSpent / $totalQuestions) : 0; // Approximate per question
                    $answer->answered_at = Carbon::now();
                    $answer->created_date = Carbon::now();
                    $answer->save();
                } catch (\Exception $saveError) {
                    Log::error('Error saving quiz answer', [
                        'error' => $saveError->getMessage(),
                        'trace' => $saveError->getTraceAsString(),
                        'question_id' => $questionId,
                        'question_index' => $questionIndex
                    ]);
                    throw $saveError;
                }
            }

            // Calculate score percentage
            $score = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
            $isPassed = $score >= $quiz->passing_grade;

            // Update attempt
            $attempt->score = floatval($score);
            $attempt->correct_answers = intval($correctAnswers);
            $attempt->wrong_answers = intval($wrongAnswers);
            $attempt->unanswered = intval($unanswered);
            $attempt->is_passed = (bool) $isPassed;
            $attempt->completed_at = Carbon::now();
            $attempt->time_taken_seconds = intval($timeSpent);
            $attempt->status = 'completed';
            $attempt->answers_summary = [
                'total_points' => floatval($totalPoints),
                'earned_points' => floatval($earnedPoints),
                'score_percentage' => floatval($score),
            ];
            $attempt->updated_date = Carbon::now();
            $attempt->save();

            // If quiz is passed, unlock the first lesson of the next module
            if ($isPassed) {
                $currentModule = EducationModule::find($quiz->education_module_id);
                if ($currentModule) {
                    // Get the next module in the same course
                    $nextModule = EducationModule::where('education_course_id', $currentModule->education_course_id)
                        ->where('sort_id', $currentModule->sort_id + 1)
                        ->where('delete_flg', 0)
                        ->first();

                    if ($nextModule) {
                        // Get the first lesson of the next module
                        $nextModuleFirstLesson = EducationLesson::where('education_module_id', $nextModule->id)
                            ->where('delete_flg', 0)
                            ->orderBy('sort_id', 'asc')
                            ->first();

                        if ($nextModuleFirstLesson) {
                            // Check if progress entry already exists
                            $existingProgress = DB::table('user_course_progress')
                                ->where('user_id', $user->id)
                                ->where('education_course_id', $quiz->education_course_id)
                                ->where('education_module_id', $nextModule->id)
                                ->where('education_lesson_id', $nextModuleFirstLesson->id)
                                ->where('education_topic_id', $quiz->education_topic_id)
                                ->first();

                            $now = Carbon::now();
                            
                            if (!$existingProgress) {
                                // Create progress entry to unlock the next module's first lesson
                                DB::table('user_course_progress')->insert([
                                    'user_id' => $user->id,
                                    'education_course_id' => $quiz->education_course_id,
                                    'education_module_id' => $nextModule->id,
                                    'education_lesson_id' => $nextModuleFirstLesson->id,
                                    'education_topic_id' => $quiz->education_topic_id,
                                    'first_accessed_date' => $now,
                                    'last_accessed_date' => $now,
                                    'is_completed' => 0, // Not completed, just unlocked
                                    'progress_percent' => 0.00,
                                    'delete_flg' => 0,
                                    'created_date' => $now,
                                    'updated_date' => $now,
                                ]);
                            }
                        }
                    }
                }
            }

            return response()->json([
                'success' => true,
                'score' => round($score, 2),
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $wrongAnswers,
                'unanswered' => $unanswered,
                'is_passed' => $isPassed,
                'passing_grade' => $quiz->passing_grade,
                'attempt_id' => numhash($attempt->id),
            ]);
        } catch (\Exception $e) {
            Log::error('Quiz submit error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'attempt_id' => $request->input('attempt_id'),
                'quiz_id' => $request->input('quiz_id')
            ]);
            return response()->json([
                'error' => 'An error occurred while submitting the quiz. Please try again.',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function results($topic, $course_slug, $module_id, $attempt_id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $hashedAttemptId = numhash($attempt_id);
        $attempt = EducationQuizAttempt::find($hashedAttemptId);

        if (!$attempt || $attempt->user_id != $user->id) {
            return redirect("/tradegeek/{$topic}/{$course_slug}");
        }

        $quiz = $attempt->quiz;
        
        // Get next module and first lesson if quiz is passed
        $nextModuleLesson = null;
        $nextModuleLessonName = null;
        if ($attempt->is_passed && $quiz) {
            $currentModule = EducationModule::find($quiz->education_module_id);
            if ($currentModule) {
                // Get the next module in the same course
                $nextModule = EducationModule::where('education_course_id', $currentModule->education_course_id)
                    ->where('sort_id', $currentModule->sort_id + 1)
                    ->where('delete_flg', 0)
                    ->first();

                if ($nextModule) {
                    // Get the first lesson of the next module
                    $nextModuleFirstLesson = EducationLesson::where('education_module_id', $nextModule->id)
                        ->where('delete_flg', 0)
                        ->orderBy('sort_id', 'asc')
                        ->first();

                    if ($nextModuleFirstLesson) {
                        $nextModuleLesson = "/tradegeek/{$topic}/{$course_slug}/{$nextModuleFirstLesson->slug_lesson}";
                        $nextModuleLessonName = $nextModuleFirstLesson->name_lesson;
                    }
                }
            }
        }
        $educationTopic = EducationTopic::find($quiz->education_topic_id);
        $educationCourse = EducationCourse::find($quiz->education_course_id);
        $educationModule = EducationModule::find($quiz->education_module_id);

        $answers = EducationQuizAttemptAnswer::where('quiz_attempt_id', $attempt->id)
            ->orderBy('created_date', 'asc')
            ->get();

        // Fetch user information and community info (similar to lesson page)
        $user_auth = User::with('userInformation')->find($user->id);
        $numhashed_id = numhash($user->id);
        $userInfo = $user_auth->userInformation;
        $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
        $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
        $public_uid = basename($parsedUrl);
        $user_communitrade_id = $user_auth->CommuniTrade_ID;

        // Fetch community info with required cookies
        $cookies = env('COMMUNITRADE_COOKIES');
        $responseCommunity = Http::withHeaders([
            'Cookie' => $cookies
        ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");

        $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

        // Fetch gamification info
        $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
        $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

        return view('pages.education.quiz-results', [
            'title' => "TradersUnited - Quiz Results: {$quiz->title}",
            'meta_description' => "Quiz results for {$quiz->title}",
            'user_id' => $numhashed_id,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'communityInfo' => $communityInfo,
            'comunitradeGamification' => $comunitradeGamification,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'answers' => $answers,
            'topic' => $educationTopic,
            'course' => $educationCourse,
            'module' => $educationModule,
            'nextModuleLesson' => $nextModuleLesson,
            'nextModuleLessonName' => $nextModuleLessonName,
        ]);
    }
}

