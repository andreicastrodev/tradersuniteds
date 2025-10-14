<div class="course-list-item" onclick="openCourseLessons({{ $course['id'] }})">
    <div class="course-list-item-container">
        <img class="course-list-item-img" src="{{ $course['image'] ?: 'https://img.icons8.com/color/96/teaching.png' }}" alt="{{ $course['name'] }}">
        <div class="course-list-item-block">
            <h1 class="course-list-item-title">{{ $course['name'] }}</h1>
            <p class="course-list-item-description">{{ $course['description'] }}</p>
        </div>
    </div>
    <div class="course-progress">
        <div class="progress" role="progressbar" aria-label="Course progress" aria-valuenow="{{ $course['progress_percent'] }}" aria-valuemin="0" aria-valuemax="100" style="height: 5px">
            <div class="progress-bar" style="width: {{ $course['progress_percent'] }}%"></div>
        </div>
        <div class="course-progress-info">
            <span class="course-progress-text">
                {{ $course['progress_percent'] }}% complete
            </span>
        </div>
    </div>
</div>