@extends('header.user_header')

@section('content')

<style>
    .wrapper {
        min-height: 100vh;
        width: 100%;
        background-color: #fff;
        display: flex;
        flex-direction: column;
        border-radius: 5px 5px 0px 0px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
        font-family: "Schibsted Grotesk", sans-serif;
    }

    .course-header {
        padding: 2rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .course-title {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.5rem;
    }

    .course-description {
        font-size: 1rem;
        color: #6b7280;
        margin-bottom: 2rem;
    }

    .progress-section {
        padding: 2rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 1rem;
    }

    .progress-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .progress-text {
        font-size: 1rem;
        color: #374151;
    }

    .progress-bar-container {
        flex: 1;
        height: 8px;
        background-color: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background-color: #10b981;
        transition: width 0.3s ease;
    }

    .progress-percentage {
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
    }

    .content-section {
        padding: 2rem;
    }

    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .content-info {
        font-size: 1rem;
        color: #6b7280;
    }

    .collapse-all {
        height: 40px;
        text-transform: uppercase;
        font-weight: 600;
        color: #414141;
        text-decoration: none;
        cursor: pointer;
        font-family: "Schibsted Grotesk", sans-serif;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
    }

    .collapse-all:hover {
        background-color: #e0e0e0;
        text-decoration: none;
    }

    .module {
        margin-bottom: 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .module-header {
        background-color: #f9fafb;
        padding: 1rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background-color 0.2s ease;
    }

    .module-header:hover {
        background-color: #f3f4f6;
    }

    .module-title {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 1rem;
        font-weight: 600;
        color: #111827;
    }

    .module-arrow {
        transition: transform 0.2s ease;
    }

    .module-arrow.expanded {
        transform: rotate(90deg);
    }

    .module-lesson-count {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .module-content {
        display: none;
        padding: 0;
    }

    .module-content.expanded {
        display: block;
    }

    .lesson {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: background-color 0.2s ease;
    }

    .lesson:last-child {
        border-bottom: none;
    }

    .lesson:hover {
        background-color: #f9fafb;
    }

    .lesson-checkmark {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: bold;
    }

    .lesson-checkmark.completed {
        background-color: #10b981;
        color: white;
    }

    .lesson-checkmark.not-completed {
        background-color: #e5e7eb;
        color: #9ca3af;
    }

    .lesson-name {
        flex: 1;
        font-size: 0.875rem;
        color: #374151;
        cursor: pointer;
    }

    .lesson-name:hover {
        color: #111827;
    }

    .back-button {
        margin-bottom: 1rem;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        height: 40px;
        text-transform: uppercase;
        font-weight: 600;
        color: #414141;
        text-decoration: none;
        cursor: pointer;
        font-family: "Schibsted Grotesk", sans-serif;
        padding: 0.5rem 1rem;
        border-radius: 5px;
        transition: all 0.3s ease;
    }

    .back-link:hover {
        background-color: #e0e0e0;
        text-decoration: none;
    }
</style>

<div class="wrapper">
    <div class="course-header">
        <div class="back-button">
            <a href="{{ route('tradegeek') }}" class="back-link">
                Back to Courses
            </a>
        </div>
        <h1 class="course-title">{{ $course->name_course }}</h1>
        <p class="course-description">{{ $course->description_course }}</p>
    </div>

    <!-- Progress Section -->
    <div class="progress-section">
        <h2 class="section-title">Progress</h2>
        <div class="progress-info">
            <span class="progress-text">Completed {{ $completedLessons }} of {{ $totalLessons }} lessons</span>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" style="width: {{ $progressPercent }}%"></div>
            </div>
            <span class="progress-percentage">{{ $progressPercent }}%</span>
        </div>
    </div>

    <!-- Content Section -->
    <div class="content-section">
        <div class="content-header">
            <h2 class="section-title">Content</h2>
            <div class="content-info">
                {{ $modules->count() }} sections • {{ $totalLessons }} lessons
            </div>
            <a href="#" class="collapse-all" onclick="toggleAllModules()">Collapse all sections</a>
        </div>

        @foreach($modules as $module)
        <div class="module">
            <div class="module-header" onclick="toggleModule({{ $module['id'] }})">
                <div class="module-title">
                    <span class="module-arrow" id="arrow-{{ $module['id'] }}">▶</span>
                    {{ $module['name'] }}
                </div>
                <span class="module-lesson-count">{{ $module['lesson_count'] }} lessons</span>
            </div>
            <div class="module-content" id="content-{{ $module['id'] }}">
                @foreach($module['lessons'] as $lesson)
                <div class="lesson">
                    <div class="lesson-checkmark {{ $lesson['is_completed'] ? 'completed' : 'not-completed' }}">
                        @if($lesson['is_completed'])
                            ✓
                        @else
                            ○
                        @endif
                    </div>
                    <div class="lesson-name" onclick="openLesson({{ $lesson['id'] }})">
                        {{ $lesson['name'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
function toggleModule(moduleId) {
    const content = document.getElementById(`content-${moduleId}`);
    const arrow = document.getElementById(`arrow-${moduleId}`);
    
    if (content.classList.contains('expanded')) {
        content.classList.remove('expanded');
        arrow.classList.remove('expanded');
    } else {
        content.classList.add('expanded');
        arrow.classList.add('expanded');
    }
}

function toggleAllModules() {
    const allContents = document.querySelectorAll('.module-content');
    const allArrows = document.querySelectorAll('.module-arrow');
    const collapseLink = document.querySelector('.collapse-all');
    
    const isExpanded = allContents[0]?.classList.contains('expanded');
    
    allContents.forEach(content => {
        if (isExpanded) {
            content.classList.remove('expanded');
        } else {
            content.classList.add('expanded');
        }
    });
    
    allArrows.forEach(arrow => {
        if (isExpanded) {
            arrow.classList.remove('expanded');
        } else {
            arrow.classList.add('expanded');
        }
    });
    
    collapseLink.textContent = isExpanded ? 'Expand all sections' : 'Collapse all sections';
}

function openLesson(lessonId) {
    // You can implement lesson opening logic here
    // For now, we'll just show an alert
    alert(`Opening lesson ${lessonId}`);
    // window.location.href = `/lesson/${lessonId}`;
}

// Expand first module by default
document.addEventListener('DOMContentLoaded', () => {
    const firstModule = document.querySelector('.module');
    if (firstModule) {
        const moduleId = firstModule.querySelector('.module-header').onclick.toString().match(/\d+/)[0];
        toggleModule(moduleId);
    }
});
</script>

@endsection