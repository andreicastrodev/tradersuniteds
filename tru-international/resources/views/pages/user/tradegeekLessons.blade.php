@extends('header.user_header')

@section('content')

<div class="wrapper">
    <!-- Course Header -->
    <div class="course-header">
        <a href="{{ route('tradegeek') }}" class="back-button">
            ← Back to Courses
        </a>
        <div class="course-header-content">
            <h1 class="course-title">{{ $course->name_course }}</h1>
            <p class="course-description">{{ $course->description_course }}</p>
        </div>
    </div>

    <!-- Progress Section -->
    <div class="progress-section">
        <h2 class="progress-title">Progress</h2>
        <div class="progress-stats">
            <span class="progress-text">Completed {{ $completedLessons }} of {{ $totalLessons }} lessons</span>
            <span class="progress-percentage">{{ $progressPercent }}%</span>
        </div>
        <div class="progress-bar-container">
            <div class="progress-bar-fill" style="width: {{ $progressPercent }}%"></div>
        </div>
    </div>

    <!-- Content Section -->
    <div class="content-section">
        <h2 class="content-title">Content</h2>
        <div class="content-summary">
            <span class="content-stats">{{ $modules->count() }} sections • {{ $totalLessons }} lessons</span>
            <a href="#" class="collapse-all" onclick="toggleAllModules()">Collapse all sections</a>
        </div>

        <!-- Modules -->
        @foreach($modules as $module)
        <div class="module">
            <div class="module-header" onclick="toggleModule({{ $module['id'] }})">
                <div>
                    <h3 class="module-title">{{ $module['name'] }}</h3>
                    <span class="module-stats">{{ $module['lesson_count'] }} lessons</span>
                </div>
                <span class="module-toggle" id="toggle-{{ $module['id'] }}">▶</span>
            </div>
            <div class="module-content" id="content-{{ $module['id'] }}">
                @foreach($module['lessons'] as $lesson)
                <div class="lesson">
                    <div class="lesson-checkbox {{ $lesson['is_completed'] ? 'completed' : '' }}"></div>
                    <span class="lesson-name">{{ $lesson['name'] }}</span>
                    @if(!$lesson['is_completed'])
                        <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}/{{ $lesson['slug'] }}" class="lesson-link">Start Lesson</a>
                    @else
                        <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}/{{ $lesson['slug'] }}" class="lesson-link">Review</a>
                    @endif
                </div>
                @endforeach
                
                @if(isset($module['quiz']) && $module['quiz'] && $module['quiz']['exists'])
                    <div class="quiz-section">
                        @if($module['quiz']['all_lessons_completed'])
                            @if($module['quiz']['has_passed'] && $module['quiz']['results_url'])
                                <a href="{{ $module['quiz']['results_url'] }}" class="quiz-link quiz-review">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                        <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                    </svg>
                                    Review Quiz
                                </a>
                            @elseif(isset($module['quiz']['has_failed']) && $module['quiz']['has_failed'])
                                <a href="{{ $module['quiz']['url'] }}" class="quiz-link quiz-retake">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                        <path d="M8.354.146a.5.5 0 0 0-.708 0l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 1 0 .708-.708L5.707 4 8.354 1.354a.5.5 0 0 0 0-.708z"/>
                                    </svg>
                                    Retake Quiz
                                </a>
                            @else
                                <a href="{{ $module['quiz']['url'] }}" class="quiz-link quiz-take">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                        <path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.061L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
                                    </svg>
                                    Take Quiz
                                </a>
                            @endif
                        @endif
                    </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

@include('components.tradegeek.dashboard.lessons.lessons')

@endsection