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
                <h1 class="lesson-title-page mt-2 ms-2">{{ $quiz->title }}</h1>
                <p class="lesson-publish-date fw-bold ms-2 quiz-module-title">Quiz • Module {{ $module->sort_id }}: {{ $module->name_module }}</p>
                @if($quiz->description)
                    <div class="lesson-publish-date ms-2 quiz-description">{!! $quiz->description !!}</div>
                @endif
            </div>
        </div>
    </section>

    <section id="el-second-section" class="el-second-section">
        <div class="el-second-section-container w-100 mx-auto">
            <div class="el-second-section-first-div w-100 mx-auto row mt-3">
                <div class="col-12 col-lg-8 mx-auto">
                    <div class="quiz-container">
                        @if($hasPassed)
                            <div class="quiz-passed-alert alert alert-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                                </svg>
                                <div>
                                    <strong>Congratulations!</strong>
                                    <p>You have already passed this quiz with a score of {{ number_format($latestAttempt->score, 2) }}%.</p>
                                </div>
                            </div>
                            <div class="quiz-actions">
                                <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}" class="nav-btn nav-btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                                    </svg>
                                    Back to Course
                                </a>
                                @if($latestAttempt)
                                    <a href="/tradegeek/{{ $topic->name_topic }}/{{ $course->course_slug }}/quiz/{{ numhash($module->id) }}/results/{{ numhash($latestAttempt->id) }}" class="nav-btn nav-btn-secondary">
                                        View Results
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        @else
                            @if(isset($showCompletionWarning) && $showCompletionWarning)
                                <div class="alert alert-warning" style="margin-bottom: 2rem; padding: 1.5rem; border-radius: 8px; background: #f6f9fc; border: 1px solid #e6e8eb; border-left: 3px solid #F28E61; color: #697386;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle; margin-right: 0.5rem;">
                                        <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                    </svg>
                                    <strong>Note:</strong> Please complete all lessons in this module before starting the quiz. You currently have {{ $completedCount ?? 0 }}/{{ $totalLessons ?? 0 }} lessons completed.
                                </div>
                            @endif
                            <div class="quiz-intro">
                                <div class="quiz-info">
                                    <div class="quiz-info-item">
                                        <strong>Questions:</strong> <span id="total-questions">{{ $totalQuestions ?? 0 }}</span>
                                    </div>
                                    <div class="quiz-info-item">
                                        <strong>Passing Grade:</strong> <span>{{ $quiz->passing_grade }}%</span>
                                    </div>
                                    <div class="quiz-info-item">
                                        <strong>Time Limit:</strong> <span>No limit</span>
                                    </div>
                                </div>
                                <div class="quiz-instructions">
                                    <h3>Instructions:</h3>
                                    <ul>
                                        <li>Read each question carefully before answering</li>
                                        <li>Select all correct answers for multiple choice questions</li>
                                        <li>You must score at least {{ $quiz->passing_grade }}% to pass</li>
                                        <li>You can retake the quiz if you fail</li>
                                    </ul>
                                </div>
                                <button id="start-quiz-btn" class="nav-btn nav-btn-primary btn-lg">
                                    Start Quiz
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                    </svg>
                                </button>
                            </div>

                            <div id="quiz-content" class="quiz-content" style="display: none;">
                                <div class="quiz-header">
                                    <div class="quiz-progress">
                                        <div class="quiz-progress-text">
                                            Question <span id="current-question-num">1</span> of <span id="total-questions-num">{{ $totalQuestions ?? 0 }}</span>
                                        </div>
                                    </div>
                                    <div class="quiz-timer">
                                        <span id="quiz-timer-display">2:00</span>
                                    </div>
                                </div>

                                <form id="quiz-form">
                                    <div id="questions-container"></div>
                                    
                                    <div class="quiz-actions">
                                        <button type="button" id="prev-question-btn" class="nav-btn nav-btn-secondary" style="display: none;">
                                            ← Previous
                                        </button>
                                        <button type="button" id="next-question-btn" class="nav-btn nav-btn-primary" style="display: none;">
                                            Next →
                                        </button>
                                        <button type="submit" id="submit-quiz-btn" class="nav-btn nav-btn-primary" style="display: none;">
                                            Submit Quiz →
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('components.tradegeek.tradegeek-course.quiz')
@endsection

