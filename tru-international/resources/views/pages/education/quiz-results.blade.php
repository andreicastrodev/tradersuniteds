@extends('header.subpage')

@section('additional-head-content')
    @include('pages.components.pages.tradegeek.lesson')
@endsection

@section('content')
    <section id="el-landing-section" class="el-landing-section">
        <div class="el-landing-section-container w-100 mx-auto mb-3">
            <div class="el-landing-section-first-div">
                <div class="d-flex my-auto ms-2" style="flex-wrap: wrap">
                    <a href="/tradegeek/{{ $topic->name_topic }}" class="breadcrumb-nav-link topic-nav-link">{{ ucwords($topic->name_topic) }}</a>
                    <div class="breadcrumb-nav-divider d-flex">
                        <svg class="my-auto" xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewBox="0 0 9 16" fill="none">
                            <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"></path>
                        </svg>
                    </div>
                    <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}" class="breadcrumb-nav-link Course-nav-link">{{ ucwords($course->name_course) }}</a>
                </div>
                <h1 class="lesson-title-page mt-2 ms-2">Quiz Results: {{ $quiz->title }}</h1>
                <p class="lesson-publish-date fw-bold ms-2">Module {{ $module->sort_id }}: {{ $module->name_module }}</p>
            </div>
        </div>
    </section>

    <section id="el-second-section" class="el-second-section">
        <div class="el-second-section-container w-100 mx-auto">
            <div class="el-second-section-first-div w-100 mx-auto row mt-3">
                <div class="col-12 col-lg-8 mx-auto">
                    <div class="quiz-container">
                        <!-- Results Summary -->
                        <div class="quiz-results-summary {{ $attempt->is_passed ? 'passed' : 'failed' }}">
                            <div class="results-icon">
                                @if($attempt->is_passed)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                    </svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                    </svg>
                                @endif
                            </div>
                            <div class="results-content">
                                <h2 class="results-title">{{ $attempt->is_passed ? 'Congratulations! You Passed!' : 'Quiz Failed' }}</h2>
                                <div class="results-score">
                                    <div class="score-circle">
                                        <span class="score-percentage">{{ number_format($attempt->score, 1) }}%</span>
                                        <span class="score-label">Score</span>
                                    </div>
                                    <div class="score-details">
                                        <div class="score-detail-item">
                                            <strong>Correct:</strong> {{ $attempt->correct_answers }}/{{ $attempt->total_questions }}
                                        </div>
                                        <div class="score-detail-item">
                                            <strong>Wrong:</strong> {{ $attempt->wrong_answers }}
                                        </div>
                                        <div class="score-detail-item">
                                            <strong>Unanswered:</strong> {{ $attempt->unanswered }}
                                        </div>
                                        <div class="score-detail-item">
                                            <strong>Passing Grade:</strong> {{ $quiz->passing_grade }}%
                                        </div>
                                        <div class="score-detail-item">
                                            <strong>Time Taken:</strong> {{ gmdate("i:s", $attempt->time_taken_seconds) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Questions Review -->
                        <div class="quiz-questions-review">
                            <h3 class="review-title">Question Review</h3>
                            @foreach($answers as $index => $answer)
                                <div class="question-review-item {{ $answer->is_correct ? 'correct' : 'incorrect' }}">
                                    <div class="question-review-header">
                                        <div class="question-review-number">Question {{ $index + 1 }}</div>
                                        <div class="question-review-status">
                                            @if($answer->is_correct)
                                                <span class="status-badge correct-badge">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                                    </svg>
                                                    Correct
                                                </span>
                                            @else
                                                <span class="status-badge incorrect-badge">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                                        <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"/>
                                                    </svg>
                                                    Incorrect
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="question-review-text">{{ $answer->question_text }}</div>
                                    <div class="question-review-answers">
                                        <div class="answer-section">
                                            <strong>Your Answer:</strong>
                                            @if($answer->selected_answer_texts && count($answer->selected_answer_texts) > 0)
                                                <ul>
                                                    @foreach($answer->selected_answer_texts as $text)
                                                        <li>{{ $text }}</li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <span class="no-answer">No answer provided</span>
                                            @endif
                                        </div>
                                        @if(!$answer->is_correct)
                                            <div class="answer-section">
                                                <strong>Correct Answer:</strong>
                                                @if($answer->correct_answer_texts && count($answer->correct_answer_texts) > 0)
                                                    <ul>
                                                        @foreach($answer->correct_answer_texts as $text)
                                                            <li>{{ $text }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    <div class="question-review-points">
                                        Points: {{ $answer->points_earned }}/{{ $answer->points_possible }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Actions -->
                        <div class="quiz-actions">
                            @if($attempt->is_passed && $nextModuleLesson)
                                <a href="{{ $nextModuleLesson }}" class="nav-btn nav-btn-primary">
                                    Continue to Next Module
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                    </svg>
                                </a>
                            @elseif(!$attempt->is_passed)
                                <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}/quiz/{{ numhash($module->id) }}" class="nav-btn nav-btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                        <path d="M8.354.146a.5.5 0 0 0-.708 0l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 1 0 .708-.708L5.707 4 8.354 1.354a.5.5 0 0 0 0-.708z"/>
                                    </svg>
                                    Retake Quiz
                                </a>
                            @endif
                            <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}" class="nav-btn nav-btn-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                                </svg>
                                Back to Course
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.tradegeek.tradegeek-course.style.quiz-results')
@endsection

