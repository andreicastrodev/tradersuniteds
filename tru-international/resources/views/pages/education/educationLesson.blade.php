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
                <div class="col-12 col-md-7">
                    <div id="content-div" class="content-div">{!! $lesson->content_lesson !!}</div>
                </div>

                <style>
                    .user-overlay {
                        position: fixed;
                        top: 95px;
                        right: 31px;
                        z-index: 999;
                        background: white;
                        border-radius: 12px;
                        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
                        padding: 1.5rem;
                        width: 280px;
                        transition: transform 0.3s ease, opacity 0.3s ease;
                    }
                    
                    .user-overlay.hidden {
                        transform: translateX(100%);
                        opacity: 0;
                        pointer-events: none;
                    }
                    
                    .minimize-btn {
                        position: absolute;
                        top: 10px;
                        right: 10px;
                        width: 30px;
                        height: 30px;
                        background: #6c757d;
                        border: none;
                        border-radius: 50%;
                        color: white;
                        font-size: 1rem;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: all 0.3s ease;
                    }
                    
                    .minimize-btn:hover {
                        background: #5a6268;
                        transform: scale(1.1);
                    }
                    
                    .expand-btn {
                        position: fixed;
                        top: 95px;
                        right: 31px;
                        z-index: 1001;
                        width: 50px;
                        height: 50px;
                        background: #007bff;
                        border: none;
                        border-radius: 50%;
                        color: white;
                        font-size: 1.5rem;
                        cursor: pointer;
                        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
                        transition: all 0.3s ease;
                        display: none;
                        align-items: center;
                        justify-content: center;
                    }
                    
                    .expand-btn:hover {
                        background: #0056b3;
                        transform: scale(1.1);
                    }
                    
                    
                    .user-profile-section {
                        text-align: center;
                        margin-bottom: 1.5rem;
                    }
                    
                    .user-profile-image {
                        width: 80px;
                        height: 80px;
                        border-radius: 50%;
                        object-fit: cover;
                        margin: 0 auto;
                        border: 3px solid #e9ecef;
                    }
                    
                    .progress-section {
                        margin-bottom: 1.5rem;
                    }
                    
                    .progress-info {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 0.5rem;
                        font-size: 0.9rem;
                        color: #666;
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
                        background: linear-gradient(90deg, #007bff, #0056b3);
                        border-radius: 4px;
                        transition: width 0.3s ease;
                    }
                    
                    .lessons-completed {
                        text-align: center;
                        font-size: 0.9rem;
                        color: #666;
                        margin-bottom: 1.5rem;
                        padding: 0.75rem;
                        background-color: #f8f9fa;
                        border-radius: 8px;
                    }
                    
                    .navigation-buttons {
                        display: flex;
                        flex-direction: column;
                        gap: 0.75rem;
                    }
                    
                    .nav-btn {
                        padding: 0.75rem 1rem;
                        border: none;
                        border-radius: 8px;
                        font-size: 0.9rem;
                        font-weight: 500;
                        text-decoration: none;
                        text-align: center;
                        transition: all 0.3s ease;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 0.5rem;
                    }
                    
                    .nav-btn-primary {
                        background: linear-gradient(135deg, #007bff, #0056b3);
                        color: white;
                    }
                    
                    .nav-btn-primary:hover {
                        background: linear-gradient(135deg, #0056b3, #004085);
                        color: white;
                        transform: translateY(-1px);
                    }
                    
                    .nav-btn-secondary {
                        background-color: #f8f9fa;
                        color: #495057;
                        border: 1px solid #dee2e6;
                    }
                    
                    .nav-btn-secondary:hover {
                        background-color: #e9ecef;
                        color: #495057;
                        transform: translateY(-1px);
                    }
                    
                    .nav-btn:disabled,
                    .nav-btn.disabled {
                        opacity: 0.5;
                        cursor: not-allowed;
                        transform: none !important;
                    }
                    
                    @media (max-width: 768px) {
                        .user-overlay {
                            position: fixed;
                            top: 80px;
                            right: 15px;
                            width: 250px;
                            padding: 1rem;
                        }
                        
                        .expand-btn {
                            top: 80px;
                            right: 15px;
                            width: 45px;
                            height: 45px;
                            font-size: 1.2rem;
                        }
                        
                        .user-profile-image {
                            width: 60px;
                            height: 60px;
                        }
                        
                        .nav-btn {
                            padding: 0.6rem 0.8rem;
                            font-size: 0.85rem;
                        }
                    }
                </style>
                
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
                            @auth
                                <img class="user-profile-image" 
                                     src="{{ !empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp') }}" 
                                     alt="User Profile">
                            @else
                                <img src="{{ asset('assets/images/user/user/default_person.webp') }}" alt="Guest" class="user-profile-image">
                            @endauth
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
                            @guest
                                @if ($Previous_name)
                                    <a href="{{ $Previous_slug }}" class="nav-btn nav-btn-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                                        </svg>
                                        Previous Lesson
                                    </a>
                                @endif
                                @if ($Next_name)
                                    <a href="{{ $Next_slug }}" class="nav-btn nav-btn-primary">
                                        Next Lesson
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                        </svg>
                                    </a>
                                @endif
                            @else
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

                                @if ($Next_name)
                                    <a href="{{ $Next_slug }}" class="nav-btn nav-btn-secondary">
                                        Next Lesson
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                                        </svg>
                                    </a>
                                @endif
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script async defer>
        // Minimize overlay function
        function minimizeOverlay() {
            const overlay = document.getElementById('userOverlay');
            const expandBtn = document.getElementById('expandBtn');
            
            overlay.classList.add('hidden');
            expandBtn.style.display = 'flex';
        }

        // Expand overlay function
        function expandOverlay() {
            const overlay = document.getElementById('userOverlay');
            const expandBtn = document.getElementById('expandBtn');
            
            overlay.classList.remove('hidden');
            expandBtn.style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", () => {
            OverviewContent();
            const completeBtn = document.querySelector('.complete-lesson-btn');
            if (completeBtn) {
                if (completeBtn.classList.contains('disabled')) {
                    completeBtn.addEventListener('click', (e) => e.preventDefault());
                    return; // already completed, no submission
                }
                completeBtn.addEventListener('click', async (e) => {
                    e.preventDefault();
                    const form = document.getElementById('complete-lesson-form');
                    const nextUrl = completeBtn.getAttribute('data-next');
                    try {
                        const formData = new FormData(form);
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: formData
                        });
                        if (response.ok) {
                            window.location.href = nextUrl;
                        } else if (response.status === 401) {
                            window.location.reload();
                        } else {
                            // Fallback redirect even if API fails
                            window.location.href = nextUrl;
                        }
                    } catch (err) {
                        window.location.href = nextUrl;
                    }
                });
            }
        });
        function OverviewContent() {
            const lessonContent = document.querySelector('.highlight-div-lesson-content');
            const h2Elements = Array.from(document.querySelectorAll('.content-div h2'));
            const h3Elements = Array.from(document.querySelectorAll('.content-div h3'));
            const allElements = [...h2Elements, ...h3Elements];
            const sortedElements = allElements.sort((a, b) => {
                const aIndex = getIndexInParent(a);
                const bIndex = getIndexInParent(b);
                return aIndex - bIndex;
            });
            sortedElements.forEach(element => {
                const newDiv = createDivForElement(element);
                lessonContent.appendChild(newDiv);
            });
        }
        function createDivForElement(element) {
            const newDiv = document.createElement('div');
            newDiv.classList.add('highlight-div-lesson-content-text', 'mb-3');
            if (element.tagName.toLowerCase() === 'h3') {
                newDiv.classList.add('highlight-div-lesson-content-text-h3');
            }
            newDiv.textContent = element.textContent;
            newDiv.addEventListener('click', () => {
                element.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
            return newDiv;
        }
        function getIndexInParent(node) {
            let index = 0;
            while ((node = node.previousElementSibling)) {
                index++;
            }
            return index;
        }
    </script>
@endsection