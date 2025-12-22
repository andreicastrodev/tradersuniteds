<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Models\userActivityLog;
use App\Models\userInformation;
use App\Models\verification_view_log;
use App\Models\verification_file;

use App\Models\User;
use App\Models\EducationCourse;
use App\Models\EducationModule;
use App\Models\EducationLesson;
use App\Models\Transaction;
use App\Models\rating_board_companies_reviews;
use App\Models\rating_board_companies;
use App\Models\rating_board_companies_details;
use App\Models\rating_board_companies_reviews_likes;
use App\Models\rating_board_companies_reviews_shares;
use App\Models\rating_board_companies_reviews_history;
use App\Models\rating_board_companies_reviews_replies_history;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;


class PrivatePageController extends Controller
{
    public function dashboard()
    {
        return $this->getUserViewDashboard('pages.user.dashboard', 'TradersUnited - Dashboard');
    }

    public function reviews()
    {
        return $this->getUserViewDashboard('pages.user.reviews', 'TradersUnited - Reviews');
    }

    public function getReview($reviewId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $reviewId = numhash($reviewId);
        $review = rating_board_companies_reviews::where('id', $reviewId)
            ->where('user_id', $user->id)
            ->where('delete_flg', 0)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'review' => [
                'id' => $review->id,
                'review_title' => $review->review_title,
                'review_body' => $review->review_body,
                'rating' => $review->rating,
                'is_ongoing' => $review->is_ongoing,
                'experience_start' => $review->experience_start,
                'experience_end' => $review->experience_end,
                'file_dispute' => $review->file_dispute,
                'is_anonymous' => $review->is_anonymous
            ]
        ]);
    }

    public function updateReview(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $reviewId = numhash($request->review_id);
        $review = rating_board_companies_reviews::where('id', $reviewId)
            ->where('user_id', $user->id)
            ->where('delete_flg', 0)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        // ✅ Save current state to history before updating
        rating_board_companies_reviews_history::create([
            'review_id' => $review->id,
            'user_id' => $review->user_id,
            'review_title' => $review->review_title,
            'review_body' => $review->review_body,
            'rating' => $review->rating,
            'is_ongoing' => $review->is_ongoing,
            'experience_start' => $review->experience_start,
            'experience_end' => $review->experience_end,
            'file_dispute' => $review->file_dispute,
            'is_anonymous' => $review->is_anonymous,
            'edited_date' => Carbon::now('UTC'),
            'edited_by_user_id' => $user->id,
        ]);

        // Update the review
        $review->review_title = $request->review_title;
        $review->review_body = $request->review_body;
        $review->rating = $request->rating;
        $review->is_ongoing = $request->is_ongoing;
        $review->experience_start = $request->experience_start;
        $review->experience_end = $request->experience_end ?? null;
        $review->file_dispute = $request->file_dispute;
        $review->is_anonymous = $request->is_anonymous;
        $review->updated_date = Carbon::now('UTC');
        $review->updated_user = $user->id;
        $review->save();

        return response()->json([
            'success' => true,
            'message' => 'Review updated successfully'
        ]);
    }

    public function getReviewHistory($reviewId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $originalReviewId = numhash($reviewId);
        
        // Verify the review belongs to the user
        $review = rating_board_companies_reviews::where('id', $originalReviewId)
            ->where('user_id', $user->id)
            ->where('delete_flg', 0)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        // Get history entries
        $history = rating_board_companies_reviews_history::where('review_id', $originalReviewId)
            ->orderBy('edited_date', 'desc')
            ->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'review_title' => $entry->review_title,
                    'review_body' => $entry->review_body,
                    'rating' => $entry->rating,
                    'is_ongoing' => $entry->is_ongoing,
                    'experience_start' => $entry->experience_start,
                    'experience_end' => $entry->experience_end,
                    'file_dispute' => $entry->file_dispute,
                    'is_anonymous' => $entry->is_anonymous,
                    'edited_date' => $entry->edited_date,
                    'edited_by_user_id' => $entry->edited_by_user_id,
                ];
            });

        return response()->json([
            'success' => true,
            'history' => $history
        ]);
    }

    public function deleteReview($reviewId)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $reviewId = numhash($reviewId);
        $review = rating_board_companies_reviews::where('id', $reviewId)
            ->where('user_id', $user->id)
            ->where('delete_flg', 0)
            ->first();

        if (!$review) {
            return response()->json([
                'success' => false,
                'message' => 'Review not found'
            ], 404);
        }

        $review->delete_flg = 1;
        $review->updated_date = Carbon::now('UTC');
        $review->updated_user = $user->id;
        $review->save();

        return response()->json([
            'success' => true,
            'message' => 'Review deleted successfully'
        ]);
    }

    public function toggleLike($reviewId)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User needs to log in to like reviews.'
                ], 401);
            }

            // Convert hashed ID back to original ID
            $originalReviewId = numhash((int)$reviewId);
            $review = rating_board_companies_reviews::where('id', $originalReviewId)
                ->where('delete_flg', 0)
                ->first();

            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Review not found'
                ], 404);
            }

            // Check if user already liked this review (regardless of delete_flg)
            $existingLike = rating_board_companies_reviews_likes::where('review_id', $originalReviewId)
                ->where('user_id', $user->id)
                ->first();

            if ($existingLike) {
                if ($existingLike->delete_flg == 0) {
                    // Unlike: soft delete
                    $existingLike->delete_flg = 1;
                    $existingLike->updated_date = Carbon::now('UTC');
                    $existingLike->updated_user = $user->id;
                    $existingLike->save();
                    $liked = false;
                } else {
                    // Re-like: restore the existing like
                    $existingLike->delete_flg = 0;
                    $existingLike->updated_date = Carbon::now('UTC');
                    $existingLike->updated_user = $user->id;
                    $existingLike->save();
                    $liked = true;
                }
            } else {
                // Like: create new like
                rating_board_companies_reviews_likes::create([
                    'review_id' => $originalReviewId,
                    'user_id' => $user->id,
                    'created_date' => Carbon::now('UTC'),
                    'created_user' => $user->id,
                    'updated_date' => Carbon::now('UTC'),
                    'updated_user' => $user->id,
                    'delete_flg' => 0
                ]);
                $liked = true;
            }

            // Get updated like count
            $likeCount = rating_board_companies_reviews_likes::where('review_id', $originalReviewId)
                ->where('delete_flg', 0)
                ->count();

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'like_count' => $likeCount
            ]);
        } catch (\Exception $e) {
            Log::error('Error in toggleLike: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function shareReview($reviewId, Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User needs to log in to share reviews.'
                ], 401);
            }

            // Convert hashed ID back to original ID
            $originalReviewId = numhash((int)$reviewId);
            $review = rating_board_companies_reviews::where('id', $originalReviewId)
                ->where('delete_flg', 0)
                ->first();

            if (!$review) {
                return response()->json([
                    'success' => false,
                    'message' => 'Review not found'
                ], 404);
            }

            // Check if user already shared this review (prevent duplicate shares)
            $existingShare = rating_board_companies_reviews_shares::where('review_id', $originalReviewId)
                ->where('user_id', $user->id)
                ->where('share_type', $request->share_type ?? 'link')
                ->where('delete_flg', 0)
                ->first();

            if (!$existingShare) {
                // Create share record only if it doesn't exist
                rating_board_companies_reviews_shares::create([
                    'review_id' => $originalReviewId,
                    'user_id' => $user->id,
                    'share_type' => $request->share_type ?? 'link',
                    'created_date' => Carbon::now('UTC'),
                    'created_user' => $user->id,
                    'updated_date' => Carbon::now('UTC'),
                    'updated_user' => $user->id,
                    'delete_flg' => 0
                ]);
            }

            // Get updated share count
            $shareCount = rating_board_companies_reviews_shares::where('review_id', $originalReviewId)
                ->where('delete_flg', 0)
                ->count();

            return response()->json([
                'success' => true,
                'share_count' => $shareCount
            ]);
        } catch (\Exception $e) {
            Log::error('Error in shareReview: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function tradegeek()
    {
        return $this->getUserViewTradegeek('pages.user.tradegeek', 'TradersUnited - User Tradegeek');
    }

    public function tradegeekLessons($courseId)
    {
        return $this->getUserViewTradegeekLessons('pages.user.tradegeekLessons', 'TradersUnited - TradeGeek Lessons', $courseId);
    }

    public function verification(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            abort(403, "Unauthorized access.");
        }

        $file_name = $request->query('file');

        if (!$file_name) {
            abort(403, "File name is missing in the request.");
        }

        // Check if the file name exists in the verification_file table
        $verificationFile = verification_file::where('file_name', $file_name)->first();

        if (!$verificationFile) {
            abort(403, "File not found in the verification records.");
        }

        
        
        $verification_log = verification_view_log::create([
            'user_id' => $user->id,
            'file_name' => $file_name,
            'file_url' => "/user/verification/?file={$file_name}",
            'view_date' => Carbon::now()
        ]);

        if ($verificationFile->user_id == $user->id || $user->user_flg == 1) {
            return $this->viewFile($request);
        } else {
            abort(403, "Unauthorized access.");
        }
    }


    public function viewFile(Request $request)
    {
        $file_name = $request->query('file');
        $path = base_path("../www/verification_file/{$file_name}");

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
            'Content-Disposition' => 'inline; filename="' . $file_name . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate', // Prevent caching
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }

    private function getUserViewDashboard($view, $title)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $user_auth = User::with('userInformation')->find($user->id);
        if (!$user_auth || !$user_auth->userInformation) {
            return abort(404);
        }

        $numhashed_id = numhash($user->id);
        $userInfo = $user_auth->userInformation;
        $user_communitrade_profile_url = $user_auth->CommuniTrade_Profile;
        $parsedUrl = parse_url($user_communitrade_profile_url, PHP_URL_PATH);
        $public_uid = basename($parsedUrl);
        $user_communitrade_id = $user_auth->CommuniTrade_ID;

        // ✅ Add your session cookies here
        $cookies = config('services.communitytrade.cookies');

        // 🔧 Fetch community info with required cookies (authenticated request)
        $responseCommunity = Http::withHeaders([
            'Cookie' => $cookies
        ])->get("https://communitrade.tradersunited.org/internal_api/profiles/$public_uid?page_name=profile_view");


        $communityInfo = $responseCommunity->successful() ? $responseCommunity->json() : null;

        // Fetch gamification info directly without caching
        $responseGamification = Http::get("https://communitrade.tradersunited.org/internal_api/gamification/members?member_ids[]=$user_communitrade_id");
        $comunitradeGamification = $responseGamification->successful() ? $responseGamification->json() : null;

        // Fetch verification file based on user id
        $verificationFile = verification_file::where('user_id', $user->id)->get();

        $verificationFileGrouped = $verificationFile->groupBy(function($date) {
            return \Carbon\Carbon::parse($date->file_upload_date)->toDateString(); // Get only the date (YYYY-MM-DD)
        })->sortKeysDesc(); // Sort the groups by date in descending order (newest first)

        // Fetch user transactions
        $transactions = Transaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Fetch user reviews with replies
        $reviews = rating_board_companies_reviews::where('user_id', $user->id)
            ->where('delete_flg', 0)
            ->with(['replies.createdBy'])
            ->orderBy('created_date', 'desc')
            ->get()
            ->map(function ($review) use ($user) {
                $company = rating_board_companies::find($review->company_id);
                $companyDetails = rating_board_companies_details::where('company_id', $review->company_id)->first();
                
                // Get like count
                $likeCount = rating_board_companies_reviews_likes::where('review_id', $review->id)
                    ->where('delete_flg', 0)
                    ->count();
                
                // Get share count
                $shareCount = rating_board_companies_reviews_shares::where('review_id', $review->id)
                    ->where('delete_flg', 0)
                    ->count();
                
                // Check if current user liked this review
                $userLiked = rating_board_companies_reviews_likes::where('review_id', $review->id)
                    ->where('user_id', $user->id)
                    ->where('delete_flg', 0)
                    ->exists();
                
                $review->company = [
                    'id' => numhash($company->id ?? 0),
                    'name' => $companyDetails->name ?? ($company->company_name ?? 'Unknown Company'),
                    'directory' => $company->company_directory ?? null,
                    'image' => $companyDetails->image_url ?? null,
                ];
                
                $review->like_count = $likeCount;
                $review->share_count = $shareCount;
                $review->user_liked = $userLiked;
                
                // Check review history count
                $reviewHistoryCount = rating_board_companies_reviews_history::where('review_id', $review->id)->count();
                $review->has_history = $reviewHistoryCount > 0;
                
                // Process replies similar to company listing page
                $review->replies = $review->replies->map(function ($reply) {
                    $replyHistoryCount = rating_board_companies_reviews_replies_history::where('reply_id', $reply->id)->count();
                    return [
                        'id' => $reply->id,
                        'reply_text' => $reply->reply_text,
                        'created_date' => $reply->created_date,
                        'has_history' => $replyHistoryCount > 0,
                    ];
                });
                
                return $review;
            });

        return view($view, [
            'title' => $title,
            'user_id' => $numhashed_id,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'communityInfo' => $communityInfo,
            'comunitradeGamification' => $comunitradeGamification,
            'verificationFile' => $verificationFile,
            'verificationFileGrouped' => $verificationFileGrouped,
            'transactions' => $transactions,
            'reviews' => $reviews
        ]);

        
    }

    private function getUserViewTradegeek($view, $title)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $user_auth = User::with('userInformation')->find($user->id);
        if (!$user_auth || !$user_auth->userInformation) {
            return abort(404);
        }

        $numhashed_id = numhash($user->id);
        $userInfo = $user_auth->userInformation;
       
        // Get filter parameters from request
        $filter = request()->get('filter', 'all');
        $perPage = 6;
        
        // Build query based on filter
        $query = EducationCourse::where('delete_flg', 0);
        
        if ($filter === 'mine') {
            // Only courses where user has progress - using subquery
            $query->whereIn('id', function($subquery) use ($user) {
                $subquery->select('education_course_id')
                    ->from('user_course_progress')
                    ->where('user_id', $user->id)
                    ->where('delete_flg', 0);
            });
        } elseif (in_array($filter, ['beginner', 'intermediate', 'expert'])) {
            $levelMap = [
                'beginner' => 1,
                'intermediate' => 2,
                'expert' => 3
            ];
            $query->where('education_level_id', $levelMap[$filter]);
        }
        
        // Fetch courses with pagination
        $courses = $query->paginate($perPage);

        // Preload modules and lessons counts per course
        $courseProgressData = [];
        foreach ($courses as $course) {
            // Total lessons in the course
            $moduleIds = EducationModule::where('education_course_id', $course->id)
                ->where('delete_flg', 0)
                ->pluck('id');

            $totalLessons = 0;
            if ($moduleIds->isNotEmpty()) {
                $totalLessons = EducationLesson::whereIn('education_module_id', $moduleIds)
                    ->where('delete_flg', 0)
                    ->count();
            }

            // Completed lessons for this user in this course
            $completedLessons = DB::table('user_course_progress')
                ->where('user_id', $user->id)
                ->where('education_course_id', $course->id)
                ->where('is_completed', 1)
                ->where('delete_flg', 0)
                ->count();

            $progressPercent = $totalLessons > 0
                ? round(($completedLessons / $totalLessons) * 100, 2)
                : 0.0;

            // Determine if this course is in user's list (any progress rows)
            $hasAnyProgress = DB::table('user_course_progress')
                ->where('user_id', $user->id)
                ->where('education_course_id', $course->id)
                ->where('delete_flg', 0)
                ->exists();

            $courseProgressData[] = [
                'id' => $course->id,
                'name' => $course->name_course ?? 'Untitled Course',
                'slug' => $course->course_slug ?? null,
                'description' => $course->description_course ?? '',
                'image' => $course->course_thumbnail ?? '',
                'progress_percent' => $progressPercent,
                'is_mine' => $hasAnyProgress,
                'education_level_id' => $course->education_level_id,
            ];
        }

        // Check if this is an AJAX request
        if (request()->ajax()) {
            // Generate courses HTML
            $coursesHtml = '';
            foreach ($courseProgressData as $course) {
                $coursesHtml .= view('partials.course-item', ['course' => $course])->render();
            }
            
            return response()->json([
                'courses_html' => $coursesHtml,
                'current_page' => $courses->currentPage(),
                'last_page' => $courses->lastPage(),
                'first_item' => $courses->firstItem(),
                'last_item' => $courses->lastItem(),
                'total' => $courses->total(),
                'filter' => $filter,
            ]);
        }

        return view($view, [
            'title' => $title,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'courses' => $courseProgressData,
            'courses_pagination' => $courses,
            'current_filter' => $filter,
        ]);
    }

    private function getUserViewTradegeekLessons($view, $title, $courseId)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $user_auth = User::with('userInformation')->find($user->id);
        if (!$user_auth || !$user_auth->userInformation) {
            return abort(404);
        }

        $userInfo = $user_auth->userInformation;

        // Fetch course data
        $course = EducationCourse::where('id', $courseId)
            ->where('delete_flg', 0)
            ->first();

        if (!$course) {
            return abort(404);
        }

        // Fetch topic data
        $topic = DB::table('education_topic')
            ->where('id', $course->education_topic_id)
            ->where('delete_flg', 0)
            ->first();

        // Fetch modules for this course
        $modules = EducationModule::where('education_course_id', $courseId)
            ->where('delete_flg', 0)
            ->orderBy('id', 'asc')
            ->get();

        // Fetch all lessons for this course
        $allLessons = EducationLesson::whereIn('education_module_id', $modules->pluck('id'))
            ->where('delete_flg', 0)
            ->orderBy('id', 'asc')
            ->get();

        // Get user's completed lessons for this course
        $completedLessons = DB::table('user_course_progress')
            ->where('user_id', $user->id)
            ->where('education_course_id', $courseId)
            ->where('is_completed', 1)
            ->where('delete_flg', 0)
            ->pluck('education_lesson_id')
            ->toArray();

        // Calculate progress
        $totalLessons = $allLessons->count();
        $completedCount = count($completedLessons);
        $progressPercent = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100, 2) : 0;

        // Organize lessons by module
        $modulesWithLessons = $modules->map(function($module) use ($allLessons, $completedLessons, $courseId, $course, $topic, $user) {
            $moduleLessons = $allLessons->where('education_module_id', $module->id);
            
            $lessons = $moduleLessons->map(function($lesson) use ($completedLessons) {
                return [
                    'id' => $lesson->id,
                    'name' => $lesson->name_lesson,
                    'slug' => $lesson->lesson_slug,
                    'order' => $lesson->id,
                    'is_completed' => in_array($lesson->id, $completedLessons),
                ];
            });

            // Check if module has a quiz
            $quiz = \App\Models\EducationQuiz::where('education_module_id', $module->id)
                ->where('education_course_id', $courseId)
                ->where('delete_flg', 0)
                ->first();
            
            if (!$quiz) {
                // Try with just module_id
                $quiz = \App\Models\EducationQuiz::where('education_module_id', $module->id)
                    ->where('delete_flg', 0)
                    ->first();
            }

            $quizInfo = null;
            if ($quiz) {
                // Check if all lessons in module are completed
                $allModuleLessonsCompleted = $moduleLessons->count() > 0 && 
                    $moduleLessons->every(function($lesson) use ($completedLessons) {
                        return in_array($lesson->id, $completedLessons);
                    });

                // Check if user has attempted the quiz
                $latestAttempt = \App\Models\EducationQuizAttempt::where('education_quiz_id', $quiz->id)
                    ->where('user_id', $user->id)
                    ->orderBy('created_date', 'desc')
                    ->first();

                $hasAttempted = $latestAttempt !== null;
                $hasPassedQuiz = $latestAttempt && $latestAttempt->is_passed;
                $hasFailedQuiz = $hasAttempted && !$hasPassedQuiz;
                
                $quizUrl = "/tradegeek/{$topic->name_topic}/{$course->course_slug}/quiz/" . numhash($module->id);
                
                // Get results URL if quiz was attempted (for both passed and failed)
                $quizResultsUrl = null;
                if ($hasAttempted && $latestAttempt) {
                    $quizResultsUrl = "/tradegeek/{$topic->name_topic}/{$course->course_slug}/quiz/" . numhash($module->id) . "/results/" . numhash($latestAttempt->id);
                }

                $quizInfo = [
                    'exists' => true,
                    'url' => $quizUrl,
                    'results_url' => $quizResultsUrl,
                    'all_lessons_completed' => $allModuleLessonsCompleted,
                    'has_passed' => $hasPassedQuiz,
                    'has_attempted' => $hasAttempted,
                    'has_failed' => $hasFailedQuiz,
                ];
            }

            return [
                'id' => $module->id,
                'name' => $module->name_module,
                'slug' => $module->module_slug,
                'order' => $module->id,
                'lessons' => $lessons,
                'lesson_count' => $lessons->count(),
                'quiz' => $quizInfo,
            ];
        });

        return view($view, [
            'title' => $title,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'course' => $course,
            'topic' => $topic,
            'modules' => $modulesWithLessons,
            'totalLessons' => $totalLessons,
            'completedLessons' => $completedCount,
            'progressPercent' => $progressPercent,
        ]);
    }

    private function shouldShowModal($user)
    {
        if (!$user->Loggin_start) {
            return true;
        }
        return Carbon::parse($user->Loggin_start)->addHours(24)->isPast();
    }
}

