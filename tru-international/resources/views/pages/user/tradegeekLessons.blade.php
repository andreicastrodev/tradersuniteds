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
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 5px 5px 0 0;
        transition: background 0.3s ease;
    }

    .course-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .course-description {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 1.5rem;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: white;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 1rem;
        transition: opacity 0.3s ease;
    }

    .back-button:hover {
        opacity: 0.8;
        color: white;
    }

    .progress-section {
        padding: 2rem;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }

    .progress-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 1rem;
    }

    .progress-stats {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .progress-text {
        font-size: 1rem;
        color: #666;
    }

    .progress-percentage {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
    }

    .progress-bar-container {
        width: 100%;
        height: 8px;
        background-color: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #28a745, #20c997);
        transition: width 0.3s ease;
    }

    .content-section {
        padding: 2rem;
    }

    .content-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 1rem;
    }

    .content-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .content-stats {
        font-size: 1rem;
        color: #666;
    }

    .collapse-all {
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .collapse-all:hover {
        color: #0056b3;
    }

    .module {
        margin-bottom: 1rem;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
    }

    .module-header {
        background-color: #f8f9fa;
        padding: 1rem 1.5rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background-color 0.3s ease;
    }

    .module-header:hover {
        background-color: #e9ecef;
    }

    .module-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .module-stats {
        font-size: 0.9rem;
        color: #666;
    }

    .module-toggle {
        font-size: 1.2rem;
        color: #666;
        transition: transform 0.3s ease;
    }

    .module-toggle.expanded {
        transform: rotate(90deg);
    }

    .module-content {
        display: none;
        background-color: white;
    }

    .module-content.expanded {
        display: block;
    }

    .lesson {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f8f9fa;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: background-color 0.3s ease;
    }

    .lesson:last-child {
        border-bottom: none;
    }

    .lesson:hover {
        background-color: #f8f9fa;
    }

    .lesson-checkbox {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .lesson-checkbox.completed {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }

    .lesson-checkbox.completed::after {
        content: '✓';
        font-size: 12px;
        font-weight: bold;
    }

    .lesson-name {
        font-size: 1rem;
        color: #333;
        flex: 1;
    }

    .lesson-link {
        color: #007bff;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .lesson-link:hover {
        color: #0056b3;
    }
</style>

<div class="wrapper">
    <!-- Course Header -->
    <div class="course-header">
        <a href="{{ route('tradegeek') }}" class="back-button">
            ← Back to Courses
        </a>
        <h1 class="course-title">{{ $course->name_course }}</h1>
        <p class="course-description">{{ $course->description_course }}</p>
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

<script>
// Complementary gradient generator
function generateComplementaryGradient(courseId) {
    // Use course ID as seed for consistent randomization
    const seed = courseId || 1;
    
    // Complementary color pairs that work well together
    const gradientPairs = [
        ['#667eea', '#764ba2'], // Purple-Blue
        ['#f093fb', '#f5576c'], // Pink-Red
        ['#4facfe', '#00f2fe'], // Blue-Cyan
        ['#43e97b', '#38f9d7'], // Green-Turquoise
        ['#fa709a', '#fee140'], // Pink-Yellow
        ['#a8edea', '#fed6e3'], // Mint-Pink
        ['#ff9a9e', '#fecfef'], // Coral-Pink
        ['#ffecd2', '#fcb69f'], // Peach-Orange
        ['#a18cd1', '#fbc2eb'], // Lavender-Pink
        ['#fad0c4', '#ffd1ff'], // Cream-Pink
        ['#ff8a80', '#ffb74d'], // Red-Orange
        ['#81c784', '#aed581'], // Green-Light Green
        ['#64b5f6', '#42a5f5'], // Blue-Light Blue
        ['#f48fb1', '#ce93d8'], // Pink-Purple
        ['#ffab91', '#ffcc80']  // Orange-Yellow
    ];
    
    // Use course ID to select a consistent gradient
    const gradientIndex = seed % gradientPairs.length;
    const [color1, color2] = gradientPairs[gradientIndex];
    
    return `linear-gradient(135deg, ${color1} 0%, ${color2} 100%)`;
}

// Set random gradient on page load
document.addEventListener('DOMContentLoaded', function() {
    const courseId = {{ $course->id ?? 1 }};
    const gradient = generateComplementaryGradient(courseId);
    
    // Apply gradient directly to the course header
    const courseHeader = document.querySelector('.course-header');
    if (courseHeader) {
        courseHeader.style.background = gradient;
        console.log('Applied gradient:', gradient, 'for course ID:', courseId);
    } else {
        console.log('Course header not found');
    }
});

function toggleModule(moduleId) {
    const content = document.getElementById(`content-${moduleId}`);
    const toggle = document.getElementById(`toggle-${moduleId}`);
    
    if (content.classList.contains('expanded')) {
        content.classList.remove('expanded');
        toggle.classList.remove('expanded');
    } else {
        content.classList.add('expanded');
        toggle.classList.add('expanded');
    }
}

function toggleAllModules() {
    const allContents = document.querySelectorAll('.module-content');
    const allToggles = document.querySelectorAll('.module-toggle');
    const collapseLink = document.querySelector('.collapse-all');
    
    const isExpanded = allContents[0].classList.contains('expanded');
    
    allContents.forEach(content => {
        if (isExpanded) {
            content.classList.remove('expanded');
        } else {
            content.classList.add('expanded');
        }
    });
    
    allToggles.forEach(toggle => {
        if (isExpanded) {
            toggle.classList.remove('expanded');
        } else {
            toggle.classList.add('expanded');
        }
    });
    
    collapseLink.textContent = isExpanded ? 'Expand all sections' : 'Collapse all sections';
}

// Expand first module by default
document.addEventListener('DOMContentLoaded', function() {
    const firstModule = document.querySelector('.module');
    if (firstModule) {
        const firstContent = firstModule.querySelector('.module-content');
        const firstToggle = firstModule.querySelector('.module-toggle');
        firstContent.classList.add('expanded');
        firstToggle.classList.add('expanded');
    }
});
</script>

@endsection