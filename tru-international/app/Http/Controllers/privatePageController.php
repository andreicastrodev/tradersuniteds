<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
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
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\File\Exception\FileNotFoundException;


class PrivatePageController extends Controller
{
    public function dashboard()
    {
        return $this->getUserView('pages.user.dashboard', 'TradersUnited - Dashboard');
    }

    public function notification()
    {
        return $this->getUserView('pages.user.notification', 'TradersUnited - Notification');
    }

    public function techhub()
    {
        return $this->getUserView('pages.user.techhub', 'TradersUnited - TechHub');
    }

    public function accountSettings()
    {
        return $this->getUserView('pages.user.account_settings', 'TradersUnited - Account Settings');
    }

    public function communitrade()
    {
        return $this->getUserView('pages.user.communitrade', 'TradersUnited - Communitrade');
    }

    public function tradegeekLessons($courseId)
    {
        return $this->getUserViewTradegeekLessons('pages.user.tradegeekLessons', 'TradersUnited - TradeGeek Lessons', $courseId);
    }

    public function tradegeekLessons($courseId)
    {
        return $this->getUserViewTradegeekLessons('pages.user.tradegeekLessons', 'TradersUnited - TradeGeek Lessons', $courseId);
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



    // public function download($user_id, $date_time, Request $request)
    // {
    //     $file_name = $request->query('file');
    //     $path = base_path("../www/verification/{$user_id}/{$date_time}/{$file_name}");

    //     // Check if the file exists
    //     if (!file_exists($path)) {
    //         abort(404, "File not found.");
    //     }

    //     // Download the file
    //     return response()->file($path, $file_name);
    // }

    private function getUserView($view, $title)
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
        $cookies = env('COMMUNITRADE_COOKIES');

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

        return view($view, [
            'title' => $title,
            'user_id' => $numhashed_id,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'communityInfo' => $communityInfo,
            'comunitradeGamification' => $comunitradeGamification,
            'verificationFile' => $verificationFile,
            'verificationFileGrouped' => $verificationFileGrouped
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
        $modulesWithLessons = $modules->map(function($module) use ($allLessons, $completedLessons) {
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

            return [
                'id' => $module->id,
                'name' => $module->name_module,
                'slug' => $module->module_slug,
                'order' => $module->id,
                'lessons' => $lessons,
                'lesson_count' => $lessons->count(),
            ];
        });

        return view($view, [
            'title' => $title,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'course' => $course,
            'modules' => $modulesWithLessons,
            'totalLessons' => $totalLessons,
            'completedLessons' => $completedCount,
            'progressPercent' => $progressPercent,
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
        $modulesWithLessons = $modules->map(function($module) use ($allLessons, $completedLessons) {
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

            return [
                'id' => $module->id,
                'name' => $module->name_module,
                'slug' => $module->module_slug,
                'order' => $module->id,
                'lessons' => $lessons,
                'lesson_count' => $lessons->count(),
            ];
        });

        return view($view, [
            'title' => $title,
            'user' => $user_auth,
            'userInfo' => $userInfo,
            'last_loggin' => $user->Loggin_start,
            'course' => $course,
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

