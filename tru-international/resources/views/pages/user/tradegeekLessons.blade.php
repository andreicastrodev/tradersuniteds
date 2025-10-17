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
            </div>
        </div>
        @endforeach
    </div>
</div>

@include('components.tradegeek.dashboard.lessons.lessons')

@endsection