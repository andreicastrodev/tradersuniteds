{{-- Quiz JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    let questions = [];
    let currentQuestionIndex = 0;
    let attemptId = null;
    let quizId = {{ numhash($quiz->id) }};
    let startTime = null;
    let timerInterval = null;
    let answers = {};

    const startQuizBtn = document.getElementById('start-quiz-btn');
    const quizIntro = document.querySelector('.quiz-intro');
    const quizContent = document.getElementById('quiz-content');
    const questionsContainer = document.getElementById('questions-container');
    const prevBtn = document.getElementById('prev-question-btn');
    const nextBtn = document.getElementById('next-question-btn');
    const submitBtn = document.getElementById('submit-quiz-btn');
    const quizForm = document.getElementById('quiz-form');
    const progressBar = document.getElementById('quiz-progress-bar');
    const currentQuestionNum = document.getElementById('current-question-num');
    const totalQuestionsNum = document.getElementById('total-questions-num');
    const timerDisplay = document.getElementById('quiz-timer-display');

    if (startQuizBtn) {
        startQuizBtn.addEventListener('click', async function() {
            try {
                const response = await fetch('/quiz/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        quiz_id: quizId
                    })
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    alert('Server error occurred. Please refresh the page and try again.');
                    return;
                }

                const data = await response.json();
                
                if (response.ok && data.success) {
                    attemptId = data.attempt_id;
                    questions = data.questions;
                    startTime = Date.now();
                    
                    quizIntro.style.display = 'none';
                    quizContent.style.display = 'block';
                    
                    renderQuestion(0);
                    startTimer();
                } else {
                    // Show error message
                    const errorMsg = data.error || 'Failed to start quiz. Please try again.';
                    if (data.completed !== undefined && data.total !== undefined) {
                        alert(`${errorMsg}\n\nYou have completed ${data.completed} out of ${data.total} lessons.`);
                    } else {
                        alert(errorMsg);
                    }
                }
            } catch (error) {
                console.error('Error starting quiz:', error);
                if (error instanceof SyntaxError) {
                    alert('Server error occurred. Please refresh the page and try again.');
                } else {
                    alert('An error occurred. Please try again.');
                }
            }
        });
    }

    function startTimer() {
        let seconds = 0;
        timerInterval = setInterval(function() {
            seconds++;
            const minutes = Math.floor(seconds / 60);
            const secs = seconds % 60;
            timerDisplay.textContent = `${String(minutes).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        }, 1000);
    }

    // Function to preload image
    function preloadImage(src) {
        return new Promise((resolve, reject) => {
            if (!src) {
                resolve();
                return;
            }
            const img = new Image();
            img.onload = () => resolve();
            img.onerror = () => resolve(); // Continue even if image fails to load
            img.src = src;
        });
    }

    async function renderQuestion(index) {
        if (index < 0 || index >= questions.length) return;

        currentQuestionIndex = index;
        const question = questions[index];
        let questionType = question.type || 'single';
        
        // Normalize question type
        if (questionType === 'single') {
            questionType = 'single_choice';
        } else if (questionType === 'multiple') {
            questionType = 'multiple_choice';
        }
        
        const isMultiple = questionType === 'multiple_choice' || questionType === 'multiple';
        const questionText = question.text || question.question || '';

        let answersHtml = '';
        if (question.answers && Array.isArray(question.answers)) {
            answersHtml = question.answers.map((answer, answerIndex) => {
                const answerId = String(answer.id || answerIndex);
                const answerText = answer.text || '';
                const savedAnswer = answers[index];
                const isSelected = savedAnswer && savedAnswer.selected_ids && 
                    savedAnswer.selected_ids.map(id => String(id)).includes(answerId);
                
                return `
                    <label class="answer-option ${isSelected ? 'selected' : ''}">
                        <input type="${isMultiple ? 'checkbox' : 'radio'}" 
                               name="question_${index}" 
                               value="${answerId}"
                               data-text="${escapeHtml(answerText)}"
                               ${isSelected ? 'checked' : ''}>
                        <span class="answer-label">${escapeHtml(answerText)}</span>
                    </label>
                `;
            }).join('');
        }

        // Add fade-out animation
        const currentQuestion = questionsContainer.querySelector('.question-container');
        
        const renderQuestionContent = () => {
            // Show loading spinner for entire question card if media exists
            if (question.media) {
                questionsContainer.innerHTML = `
                    <div class="question-container active">
                        <div class="question-loading-spinner">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" opacity="0.25"/>
                                <path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"/>
                            </svg>
                        </div>
                    </div>
                `;
                
                // Preload image first
                const img = new Image();
                img.onload = () => {
                    // Image loaded, show full question
                    questionsContainer.innerHTML = `
                        <div class="question-container active fade-in">
                            <div class="question-header">
                                <div class="question-text">${escapeHtml(questionText)}</div>
                                <div class="question-media">
                                    <img src="${question.media}" alt="Question media">
                                </div>
                            </div>
                            <div class="answers-container">
                                ${isMultiple ? '<span class="question-type-badge multiple-choice-badge">Select all that apply</span>' : ''}
                                ${answersHtml}
                            </div>
                        </div>
                    `;
                    
                    // Add event listeners after rendering
                    addAnswerEventListeners();
                };
                
                img.onerror = () => {
                    // Image failed to load, show question without image
                    questionsContainer.innerHTML = `
                        <div class="question-container active fade-in">
                            <div class="question-header">
                                <div class="question-text">${escapeHtml(questionText)}</div>
                            </div>
                            <div class="answers-container">
                                ${isMultiple ? '<span class="question-type-badge multiple-choice-badge">Select all that apply</span>' : ''}
                                ${answersHtml}
                            </div>
                        </div>
                    `;
                    
                    // Add event listeners after rendering
                    addAnswerEventListeners();
                };
                
                // Start loading image
                img.src = question.media;
            } else {
                // No media, show question immediately
                questionsContainer.innerHTML = `
                    <div class="question-container active fade-in">
                        <div class="question-header">
                            <div class="question-text">${escapeHtml(questionText)}</div>
                        </div>
                        <div class="answers-container">
                            ${isMultiple ? '<span class="question-type-badge multiple-choice-badge">Select all that apply</span>' : ''}
                            ${answersHtml}
                        </div>
                    </div>
                `;
                
                // Add event listeners after rendering
                addAnswerEventListeners();
            }
        };
        
        // Function to add answer event listeners
        const addAnswerEventListeners = () => {
            const answerOptions = questionsContainer.querySelectorAll('.answer-option');
            answerOptions.forEach(option => {
                const input = option.querySelector('input[type="radio"], input[type="checkbox"]');
                
                if (!input) return;
                
                // Handle click on the entire option
                option.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (input.type === 'radio') {
                        // For radio buttons, unselect all others first
                        answerOptions.forEach(opt => {
                            opt.classList.remove('selected');
                            const radio = opt.querySelector('input[type="radio"]');
                            if (radio) radio.checked = false;
                        });
                        option.classList.add('selected');
                        input.checked = true;
                    } else {
                        // For checkboxes, toggle selection
                        input.checked = !input.checked;
                        if (input.checked) {
                            option.classList.add('selected');
                        } else {
                            option.classList.remove('selected');
                        }
                    }
                    
                    // Trigger change event to ensure proper state
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    saveAnswer(index);
                });
                
                // Handle input change
                input.addEventListener('change', function(e) {
                    e.stopPropagation();
                    if (input.type === 'radio') {
                        answerOptions.forEach(opt => opt.classList.remove('selected'));
                        option.classList.add('selected');
                    } else {
                        if (input.checked) {
                            option.classList.add('selected');
                        } else {
                            option.classList.remove('selected');
                        }
                    }
                    saveAnswer(index);
                });
            });
        };

        if (currentQuestion) {
            currentQuestion.classList.add('fade-out');
            setTimeout(() => {
                renderQuestionContent();
            }, 150);
        } else {
            renderQuestionContent();
        }

        // Update navigation buttons
        if (prevBtn) {
            // Show previous button if not on first question
            prevBtn.style.display = index > 0 ? 'flex' : 'none';
        }
        if (nextBtn) {
            // Show next button if not on last question
            nextBtn.style.display = index < questions.length - 1 ? 'flex' : 'none';
        }
        if (submitBtn) {
            // Show submit button only on last question
            submitBtn.style.display = index === questions.length - 1 ? 'flex' : 'none';
        }

        // Update progress
        if (currentQuestionNum) currentQuestionNum.textContent = index + 1;
        if (totalQuestionsNum) totalQuestionsNum.textContent = questions.length;
        
        // Scroll to top of quiz content after rendering
        // Use setTimeout to ensure DOM has updated
        setTimeout(() => {
            if (quizContent) {
                quizContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 100);
    }

    function saveAnswer(index) {
        const question = questions[index];
        const inputs = questionsContainer.querySelectorAll(`input[name="question_${index}"]:checked`);
        
        const selectedIds = Array.from(inputs).map(input => {
            // Convert to string for consistent comparison
            return String(input.value);
        });
        
        const selectedTexts = Array.from(inputs).map(input => {
            return input.dataset.text || '';
        });

        answers[index] = {
            selected_ids: selectedIds,
            selected_texts: selectedTexts
        };
        
        // Debug log
        console.log('Saved answer for question', index, ':', answers[index]);
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            if (currentQuestionIndex > 0) {
                saveAnswer(currentQuestionIndex);
                renderQuestion(currentQuestionIndex - 1);
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            if (currentQuestionIndex < questions.length - 1) {
                saveAnswer(currentQuestionIndex);
                renderQuestion(currentQuestionIndex + 1);
            }
        });
    }

    if (quizForm) {
        quizForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Save current answer
            saveAnswer(currentQuestionIndex);
            
            // Calculate time spent
            const timeSpent = Math.floor((Date.now() - startTime) / 1000);
            
            if (timerInterval) {
                clearInterval(timerInterval);
            }

            // Show loading
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span>Submitting...</span>';

            try {
                const response = await fetch('/quiz/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        attempt_id: attemptId,
                        quiz_id: quizId,
                        answers: answers,
                        time_spent_seconds: timeSpent
                    })
                });

                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    const text = await response.text();
                    console.error('Non-JSON response:', text);
                    alert('Server error occurred. Please refresh the page and try again.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg> Submit Quiz';
                    return;
                }

                const data = await response.json();
                
                if (response.ok && data.success) {
                    // Redirect to results page
                    const topic = '{{ $topic->name_topic }}';
                    const course = '{{ $course->course_slug }}';
                    const moduleId = {{ numhash($module->id) }};
                    window.location.href = `/tradegeek/${topic}/${course}/quiz/${moduleId}/results/${data.attempt_id}`;
                } else {
                    const errorMsg = data.error || 'Failed to submit quiz. Please try again.';
                    alert(errorMsg);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg> Submit Quiz';
                }
            } catch (error) {
                console.error('Error submitting quiz:', error);
                if (error instanceof SyntaxError) {
                    alert('Server error occurred. Please refresh the page and try again.');
                } else {
                    alert('An error occurred. Please try again.');
                }
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/></svg> Submit Quiz';
            }
        });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
});
</script>

