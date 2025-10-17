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
                    <div class="d-flex justify-content-center navigation-div gap-3">
                        @guest
                            @if ($Previous_name)
                                <a href="{{ $Previous_slug }}" class="previous navigation-btn d-flex me-auto mx-2" >
                                    <svg  class="my-auto  " xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 36 36" fill="none">
                                        <circle opacity="0.2" cx="18" cy="18" r="18" transform="matrix(0 1 1 0 0 0)" fill="white"/>
                                        <path d="M21.6504 28.1755C22.2064 28.6528 23.0506 28.597 23.5365 28.0515C24.022 27.5055 23.9652 26.6764 23.4098 26.1991L13.8686 18.0002L23.4103 9.80088C23.9662 9.3236 24.0225 8.49448 23.537 7.94895C23.0511 7.40294 22.2069 7.34718 21.6509 7.82446L10.9602 17.012C10.6699 17.261 10.5036 17.6215 10.5036 18.0002C10.5036 18.379 10.6699 18.739 10.9602 18.9884L21.6504 28.1755Z" fill="white"/>
                                    </svg>
                                    <div class="navigation-txt m-auto text-center">
                                        <span class="fw-bold">Previous Lesson:</span> <br> {{ $Previous_name }} <br>
                                    </div>
                                </a>
                            @endif
                            @if ($Next_name)
                            <a href="{{ $Next_slug }}" class="next navigation-btn d-flex ms-auto mx-2">
                                <div class="navigation-txt text-center m-auto">
                                    <span class="fw-bold">Next Lesson:</span> <br> {{ $Next_name }} <br>
                                </div>
                                <svg class="my-auto ms-auto" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 36 36" fill="none">
                                    <circle opacity="0.2" cx="18" cy="18" r="18" transform="rotate(90 18 18)" fill="white"/>
                                    <path d="M14.3496 28.1755C13.7936 28.6528 12.9494 28.597 12.4635 28.0515C11.978 27.5055 12.0348 26.6764 12.5902 26.1991L22.1314 18.0002L12.5897 9.80088C12.0338 9.3236 11.9775 8.49448 12.463 7.94895C12.9489 7.40294 13.7931 7.34718 14.3491 7.82446L25.0398 17.012C25.3301 17.261 25.4964 17.6215 25.4964 18.0002C25.4964 18.379 25.3301 18.739 25.0398 18.9884L14.3496 28.1755Z" fill="white"/>
                                </svg>
                            </a>
                            @endif
                        @else
                        @if ($Previous_name)
                        
                                <a href="{{ $Previous_slug }}" class="previous navigation-btn d-flex me-auto" >
                                    <svg  class="my-auto  " xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 36 36" fill="none">
                                        <circle opacity="0.2" cx="18" cy="18" r="18" transform="matrix(0 1 1 0 0 0)" fill="white"/>
                                        <path d="M21.6504 28.1755C22.2064 28.6528 23.0506 28.597 23.5365 28.0515C24.022 27.5055 23.9652 26.6764 23.4098 26.1991L13.8686 18.0002L23.4103 9.80088C23.9662 9.3236 24.0225 8.49448 23.537 7.94895C23.0511 7.40294 22.2069 7.34718 21.6509 7.82446L10.9602 17.012C10.6699 17.261 10.5036 17.6215 10.5036 18.0002C10.5036 18.379 10.6699 18.739 10.9602 18.9884L21.6504 28.1755Z" fill="white"/>
                                    </svg>
                                    <div class="navigation-txt m-auto text-center">
                                        <span class="fw-bold">Previous Lesson:</span> <br> {{ $Previous_name }} <br>
                                    </div>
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
                            <a href="{{ ($completed || $blocked) ? 'javascript:void(0);' : $Next_slug }}" class="next navigation-btn d-flex mx-auto mx-2 complete-lesson-btn {{ ($completed || $blocked) ? 'disabled opacity-50' : '' }}" data-next="{{ $Next_slug }}" {{ ($completed || $blocked) ? 'aria-disabled=true' : '' }}>
                                <div class="navigation-txt text-center m-auto">
                                    <span class="fw-bold"> {{ $completed ? 'Completed' : ($blocked ? 'Complete Previous Lessons' : 'Complete Lesson') }}<br>
                                </div>
                            </a>

                            @if ($Next_name)
                            <a href="{{ $Next_slug }}" class="next navigation-btn d-flex ms-auto ">
                                <div class="navigation-txt text-center m-auto">
                                    <span class="fw-bold">Next Lesson:</span> <br> {{ $Next_name }} <br>
                                </div>
                                <svg class="my-auto ms-auto" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 36 36" fill="none">
                                    <circle opacity="0.2" cx="18" cy="18" r="18" transform="rotate(90 18 18)" fill="white"/>
                                    <path d="M14.3496 28.1755C13.7936 28.6528 12.9494 28.597 12.4635 28.0515C11.978 27.5055 12.0348 26.6764 12.5902 26.1991L22.1314 18.0002L12.5897 9.80088C12.0338 9.3236 11.9775 8.49448 12.463 7.94895C12.9489 7.40294 13.7931 7.34718 14.3491 7.82446L25.0398 17.012C25.3301 17.261 25.4964 17.6215 25.4964 18.0002C25.4964 18.379 25.3301 18.739 25.0398 18.9884L14.3496 28.1755Z" fill="white"/>
                                </svg>
                            </a>
                            @endif
                        @endguest
                    </div>
                </div>

                <style>
                    .right-div {
                        border-radius: 35px;
                        position: sticky;
                        z-index: 999px;
                        top: 100px;
                    }
                    .right-div-content {
                        /* background: #131313; */
                        min-height: 350px;
                        border-radius: 12px;
                    }
                </style>
                
                <div class="col-12 col-md-2"style="position: relative">
                    <div class="w-100 right-div">
                        <div class="w-100 right-div-content p-3">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script async defer>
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