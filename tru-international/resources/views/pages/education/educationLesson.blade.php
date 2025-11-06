@extends('header.subpage')

@section('content')
    @include('pages.components.pages.tradegeek.lesson')
    <section id="el-landing-section" class="el-landing-section">
        <div class="el-landing-section-container w-100 mx-auto mb-3">
            <div class="el-landing-section-first-div">
                <div class="d-flex my-auto ms-2" style="flex-wrap: wrap">
                    <a href="/tradegeek/{{ $Topic->name_topic }}" class="breadcrumb-nav-link topic-nav-link">{{ ucwords($Topic->name_topic) }}</a>
                    <div class="breadcrumb-nav-divider d-flex">
                        <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 9 16" fill="none">
                            <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"></path>
                        </svg>
                    </div>
                    <a href="/tradegeek/{{ $Topic-> name_topic }}" class="breadcrumb-nav-link Difficualty-nav-link">{{ ucwords($difficualty->name_level) }}</a>
                    <div class="breadcrumb-nav-divider d-flex">
                        <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 9 16" fill="none">
                            <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"></path>
                        </svg>
                    </div>
                    <a href="/tradegeek/{{ $Topic-> name_topic }}/{{ $course->course_slug }}" class="breadcrumb-nav-link Course-nav-link">{{ ucwords($course->name_course) }}</a>
                    <div class="breadcrumb-nav-divider d-flex">
                        <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 9 16" fill="none">
                            <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="lesson-title-page mt-2 ms-2">Lesson {{ $lesson->sort_id }}: {{ $lesson->name_lesson }}</h1>
                <p class="lesson-publish-date fw-bold ms-2">Module {{ $module->sort_id }}: {{ $module->name_module }}</p>
                <p class="lesson-publish-date ms-2">Date Published: {{ date('F d, Y', strtotime($lesson->created_date)) }}</p>
                <div class="lesson-update-readTime d-flex ms-2">
                    <p class="lesson-update-date ">Last Updated: {{ date('F d, Y', strtotime($lesson->updated_date)) }}</p>
                    <svg class="my-auto mx-2" xmlns="http://www.w3.org/2000/svg" width="6" height="6" viewBox="0 0 6 6" fill="none">
                        <circle cx="3" cy="3" r="3" fill="#878787"/>
                    </svg>
                    <p class="lesson-reading-time">{{ $lesson->time_lesson }} Minutes</p>
                </div>
            </div>
        </div>
    </section>

    <section id="el-second-section" class="el-second-section">
        <div class="el-second-section-container w-100 mx-auto">
            <div class="el-second-section-first-div w-100 mx-auto row mt-3">
                <div class="highlight-div d-none d-md-block col-4 col-lg-3">
                    <div class="highlight-div-content px q-3">
                        <h3 class="highlight-div-title-text">Lesson Overview</h3>
                        <div class="highlight-div-lesson-highlight d-flex">
                            <svg class="mb-2" xmlns="http://www.w3.org/2000/svg" width="15" height="18" viewBox="0 0 15 18" fill="none">
                                <path d="M15 9L0 0.339745L0 17.6603L15 9Z" fill="#F28E61"/>
                            </svg>
                            <h4 class="highlight-div-lesson-title">{{ $lesson->name_lesson }}</h4>
                        </div>
                        <div class="highlight-div-lesson-content"></div>
                    </div>
                </div>
                <div class="col-12 {{ Auth::check() ? 'col-md-7' : 'col-md-8 col-lg-9' }}">
                    <div id="content-div" class="content-div">{!! $lesson->content_lesson !!}</div>
                </div>

                
                @auth
                    <!-- Expand Button (shown when overlay is minimized) -->
                    <button class="expand-btn" onclick="expandOverlay()" id="expandBtn">
                        +
                    </button>

                    <div class="col-12 col-md-2" style="position: relative; padding-left: 0; padding-right: 0;">
                        <div class="user-overlay" id="userOverlay">
                            <!-- Minimize Button -->
                            <button class="minimize-btn" onclick="minimizeOverlay()" id="minimizeBtn">
                                −
                            </button>
                            
                            <!-- User Profile Section -->
                            <div class="user-profile-section">
                                <img class="user-profile-image" 
                                     src="{{ !empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp') }}" 
                                     alt="User Profile">
                                    </div>
                            
                            <!-- Progress Section -->
                            <div class="progress-section">
                                <div class="progress-info">
                                    <span>Course Progress</span>
                                    <span>{{ $courseProgress ?? 0 }}%</span>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar-fill" style="width: {{ $courseProgress ?? 0 }}%;"></div>
                    </div>
                </div>

                            <!-- Lessons Completed -->
                            <div class="lessons-completed">
                                Lessons Completed: {{ $completedLessons ?? 0 }}/{{ $totalLessons ?? 0 }}
                            </div>
                            
                            <!-- Navigation Buttons -->
                            <div class="navigation-buttons">
                                @if ($Previous_name)
                                    <a href="{{ $Previous_slug }}" class="nav-btn nav-btn-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                                        </svg>
                                        Previous Lesson
                                    </a>
                                @endif

                                <form id="complete-lesson-form" action="{{ route('lesson.complete') }}" method="POST" style="display:none;">
                                    @csrf
                                    <input type="hidden" name="education_topic_id" value="{{ isset($Topic->id) ? numhash($Topic->id) : '' }}">
                                    <input type="hidden" name="education_course_id" value="{{ isset($course->id) ? numhash($course->id) : '' }}">
                                    <input type="hidden" name="education_module_id" value="{{ isset($module->id) ? numhash($module->id) : '' }}">
                                    <input type="hidden" name="education_lesson_id" value="{{ isset($lesson->id) ? numhash($lesson->id) : '' }}">
                                </form>
                                
                                @php 
                                    $completed = isset($isLessonCompleted) && $isLessonCompleted; 
                                    $blocked = isset($hasUnmetPrereqs) && $hasUnmetPrereqs; 
                                @endphp
                                
                                @php
                                    // Show "Take Quiz" button if:
                                    // 1. showTakeQuiz is true (lesson completed, quiz exists, not passed yet) AND
                                    // 2. quizUrl is set
                                    $showTakeQuizButton = isset($showTakeQuiz) && $showTakeQuiz && isset($quizUrl) && $quizUrl;
                                    
                                    // If lesson is completed but quiz hasn't been passed, show "Take Quiz" instead of "Completed"
                                    $hasPassedQuiz = isset($hasPassedQuiz) ? $hasPassedQuiz : false;
                                    $hasQuiz = isset($hasQuiz) ? $hasQuiz : false;
                                    
                                    // Override: If lesson is completed but quiz exists and hasn't been passed, show "Take Quiz"
                                    if ($completed && $hasQuiz && !$hasPassedQuiz && isset($quizUrl) && $quizUrl) {
                                        $showTakeQuizButton = true;
                                    }
                                    
                                    // DEBUG: Uncomment these lines to see what's happening
                                    if (isset($isLastLessonInModule)) {
                                        echo "<!-- DEBUG: isLastLessonInModule = " . ($isLastLessonInModule ? 'YES' : 'NO') . " -->";
                                        echo "<!-- DEBUG: hasQuiz = " . ($hasQuiz ? 'YES' : 'NO') . " -->";
                                        echo "<!-- DEBUG: hasPassedQuiz = " . ($hasPassedQuiz ? 'YES' : 'NO') . " -->";
                                        echo "<!-- DEBUG: completed = " . ($completed ? 'YES' : 'NO') . " -->";
                                        echo "<!-- DEBUG: showTakeQuiz = " . (isset($showTakeQuiz) && $showTakeQuiz ? 'YES' : 'NO') . " -->";
                                        echo "<!-- DEBUG: quizUrl = " . (isset($quizUrl) ? $quizUrl : 'NOT SET') . " -->";
                                        echo "<!-- DEBUG: showTakeQuizButton = " . ($showTakeQuizButton ? 'YES' : 'NO') . " -->";
                                    }
                                @endphp

                                @if($showTakeQuizButton)
                                    <a href="{{ $quizUrl }}" class="nav-btn nav-btn-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                            <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                        </svg>
                                        Take Quiz
                                    </a>
                                @else
                                    <a href="{{ ($completed || $blocked) ? 'javascript:void(0);' : $Next_slug }}" 
                                       class="nav-btn nav-btn-primary complete-lesson-btn {{ ($completed || $blocked) ? 'disabled' : '' }}" 
                                       data-next="{{ $Next_slug }}" 
                                       {{ ($completed || $blocked) ? 'aria-disabled=true' : '' }}>
                                        @if($completed)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                            </svg>
                                            Completed
                                        @elseif($blocked)
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                <path d="M5.354 4.646a.5.5 0 1 0-.708.708L7.293 8l-2.647 2.646a.5.5 0 0 0 .708.708L8 8.707l2.646 2.647a.5.5 0 0 0 .708-.708L8.707 8l2.647-2.646a.5.5 0 0 0-.708-.708L8 7.293 5.354 4.646z"/>
                                            </svg>
                                            Complete Previous Lessons
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                            </svg>
                                            Complete Lesson
                                        @endif
                                    </a>

                                    @php
                                        // Hide "Next Lesson" button if we're on the last lesson of the module and there's a quiz
                                        // BUT only if the quiz hasn't been passed yet
                                        // (Complete Lesson button will redirect to quiz instead)
                                        $hasPassedQuiz = isset($hasPassedQuiz) ? $hasPassedQuiz : false;
                                        $hideNextLesson = isset($isLastLessonInModule) && $isLastLessonInModule && isset($hasQuiz) && $hasQuiz && !$hasPassedQuiz;
                                    @endphp
                                    
                                    @if ($Next_name && !$hideNextLesson)
                                        <a href="{{ $Next_slug }}" class="nav-btn nav-btn-secondary">
                                            Next Lesson
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                            </svg>
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </section>
    @include('components.tradegeek.tradegeek-course.educationLesson')

@endsection