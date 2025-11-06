{{-- Quiz CSS Styles - Modern Minimal Design --}}
<style>
/* Background */
#el-second-section {
    background: #FFF;
    min-height: calc(100vh - 200px);
    padding: 0 0 2rem 0;
    position: relative;
    border-top: none;
    margin-top: 0;
    box-shadow: none !important;
}

/* Remove top shadow from el-second-section to blend with first section */
#el-second-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 20px;
    background: #FFF;
    z-index: 1;
    pointer-events: none;
}

.el-second-section-first-div {
    margin-top: 0 !important;
    margin-bottom: 0.25rem !important;
}

.el-second-section-first-div.mt-3 {
    margin-top: 0 !important;
}

/* Quiz Content - Centered Card Layout */
.quiz-content {
    background: #ffffff;
    border-radius: 16px;
    padding: 1.25rem;
    margin: 0 auto;
    max-width: 650px;
    width: 100%;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
    position: relative;
    transition: all 0.3s ease;
}

/* Quiz Header - Timer at Top Right */
.quiz-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    position: relative;
}

.quiz-progress {
    flex: 0;
}

.quiz-progress-text {
    font-size: 0.6875rem;
    font-weight: 500;
    margin-bottom: 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
}

.progress-bar-container {
    display: none; /* Hide progress bar for cleaner look */
}

.quiz-timer {
    display: flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.625rem;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.75rem;
}

.quiz-timer svg {
    width: 16px;
    height: 16px;
}

/* Question Container */
.question-container {
    background: transparent;
    border: none;
    padding: 0;
    margin-bottom: 1.25rem;
    opacity: 1;
    transform: translateY(0);
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.question-container.fade-out {
    opacity: 0;
    transform: translateY(-10px);
}

.question-container.fade-in {
    opacity: 1;
    transform: translateY(0);
}

.question-header {
    margin-bottom: 1.25rem;
}

.question-text-wrapper {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.question-number {
    display: block;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 1rem;
    text-transform: none;
}

.question-text {
    font-size: 1.125rem;
    font-weight: 700;
    color: #000000;
    line-height: 1.4;
    margin-bottom: 0;
    padding: 0;
}

/* Multiple choice badge indicator */
.question-type-badge {
    display: inline-block;
    padding: 0.375rem 0.75rem;
    border-radius: 8px;
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.multiple-choice-badge {
    background: transparent;
    color: #000000;
    border: none;
}

.question-media {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 2rem 0;
    width: 100%;
    position: relative;
}

/* Loading spinner for entire question card */
.question-loading-spinner {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 400px;
    padding: 4rem 2rem;
}

.question-loading-spinner svg {
    color: #0C81C1;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

.question-media img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    display: block;
    margin: 0 auto;
}

.question-points {
    display: none; /* Hide points for cleaner look */
}

/* Answers - Rounded White Cards */
.answers-container {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-bottom: 2rem;
}

.answers-container .multiple-choice-badge {
    margin-bottom: 0.5rem;
    order: -1; /* Place at the top */
}

.answer-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.875rem 1rem;
    border: 1.5px solid #e6e8eb;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #ffffff;
    position: relative;
}

.answer-option:hover {
    border-color: #cbd5e0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.answer-option input[type="radio"],
.answer-option input[type="checkbox"] {
    display: none;
}

/* Selected Answer - Blue Gradient */
.answer-option.selected {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.answer-option.selected .answer-label {
    color: #000000;
    font-weight: 500;
}

/* Check Icon on Right for Selected */
.answer-option.selected::after {
    content: '';
    position: absolute;
    right: 1.5rem;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #000000;
    display: flex;
    align-items: center;
    justify-content: center;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' fill='white' viewBox='0 0 16 16'%3E%3Cpath d='M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z'/%3E%3C/svg%3E");
    background-size: 14px;
    background-position: center;
    background-repeat: no-repeat;
    flex-shrink: 0;
}

/* Unselected Answer - Gray Circle on Right */
.answer-option:not(.selected)::after {
    content: '';
    position: absolute;
    right: 1.5rem;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid #d1d5db;
    background: #ffffff;
    flex-shrink: 0;
}

.answer-label {
    flex: 1;
    color: #000000;
    font-size: 0.875rem;
    font-weight: 400;
    line-height: 1.4;
    cursor: pointer;
    padding-right: 2.25rem;
}

/* Next Button - Full Width, Dark Background */
.quiz-actions {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
    gap: 0.875rem;
    margin-top: 1.25rem;
    flex-wrap: wrap;
}

.quiz-actions .nav-btn {
    flex: 1;
    min-width: 130px;
    font-size: 0.9375rem;
    padding: 0.875rem 1.5rem;
}

.quiz-actions .nav-btn:only-child {
    max-width: 450px;
    margin-left: auto;
    margin-right: auto;
}

.quiz-navigation {
    display: none; /* Hide old navigation */
}

.nav-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 1rem 1.5rem;
    border: none;
    border-radius: 16px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    width: 100%;
}

.nav-btn-primary {
    background: #000000;
    color: #ffffff;
}

.nav-btn-primary:hover {
    background: #1a1a1a;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    color: #ffffff;
}

.nav-btn-secondary {
    background: #ffffff;
    color: #000000;
    border: 1.5px solid #e6e8eb;
}

.nav-btn-secondary:hover {
    background: #f8f9fa;
    border-color: #cbd5e0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* Quiz Intro Section */
.quiz-intro {
    background: #ffffff;
    border-radius: 16px;
    padding: 1.5rem 1.25rem;
    margin-bottom: 1.5rem;
    margin-top: 0.25rem;
    max-width: 650px;
    margin-left: auto;
    margin-right: auto;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
}

.quiz-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
    gap: 0.875rem;
    margin-bottom: 1.25rem;
    padding: 0.875rem;
    border-radius: 12px;
    border: 1.5px solid #e6e8eb;
    margin-top: 1.25rem;
}

.quiz-info-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.quiz-info-item strong {
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.quiz-info-item span {
    color: #000000;
    font-size: 0.9375rem;
    font-weight: 600;
}

.quiz-instructions {
    margin-bottom: 1.25rem;
    padding: 1rem;
    border-radius: 12px;
}

.quiz-instructions h3 {
    color: #000000;
    font-size: 0.8125rem;
    font-weight: 600;
    margin-bottom: 0.625rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.quiz-instructions ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.quiz-instructions li {
    padding: 0.3125rem 0;
    padding-left: 1rem;
    position: relative;
    color: #000000;
    font-size: 0.8125rem;
    line-height: 1.4;
}

.quiz-instructions li:before {
    content: "•";
    position: absolute;
    left: 0;
    font-weight: bold;
    font-size: 1.2rem;
}

.start-quiz-btn {
    background: #0C81C1;
    color: white;
    padding: 1rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 16px;
    width: 100%;
    justify-content: center;
}

.start-quiz-btn:hover {
    background: #0a6ba5;
    box-shadow: 0 6px 20px rgba(12, 129, 193, 0.25);
    transform: translateY(-2px);
    color: white;
}

/* Quiz Passed Alert */
.quiz-passed-alert {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    border-radius: 16px;
    margin-bottom: 1.5rem;
    background: #f0fdf4;
    border: 1px solid #86efac;
    border-left: 3px solid #00d97e;
}

.quiz-passed-alert svg {
    flex-shrink: 0;
    margin-top: 0.25rem;
    color: #00d97e;
}

.quiz-passed-alert strong {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 1rem;
    color: #000000;
    font-weight: 600;
}

.quiz-passed-alert p {
    color: #000000;
    margin: 0;
}

/* Warning Alert */
.alert-warning {
    margin-bottom: 2rem;
    padding: 1.5rem;
    border-radius: 16px;
    background: #fffbf0;
    border: 1px solid #fde68a;
    border-left: 3px solid #fbbf24;
}

.alert-warning svg {
    vertical-align: middle;
    margin-right: 0.5rem;
    color: #fbbf24;
}

.alert-warning strong {
    color: #000000;
}

/* Responsive Design - Mobile */
@media (max-width: 768px) {
    #el-second-section {
        padding: 1rem 0;
    }

    .el-landing-section-container {
        max-width: 100% !important;
        padding: 0 1rem !important;
    }

    .el-landing-section-first-div {
        padding: 0 !important;
    }

    .el-landing-section .lesson-title-page {
        font-size: 1.75rem !important;
        margin-bottom: 0.5rem !important;
    }

    .el-landing-section .quiz-module-title {
        font-size: 1rem !important;
        margin-bottom: 0.5rem !important;
    }

    .el-landing-section .quiz-description {
        font-size: 0.9375rem !important;
        line-height: 1.4 !important;
        margin-bottom: 0.5rem !important;
        max-width: 100% !important;
    }

    .quiz-content {
        padding: 2rem 1.5rem;
        border-radius: 16px;
        margin: 0 1rem;
        max-width: calc(100% - 2rem);
    }

    .quiz-header {
        flex-direction: column;
        gap: 1rem;
    }

    .quiz-timer {
        align-self: flex-end;
    }

    .question-text {
        font-size: 1.25rem;
    }

    .answer-option {
        padding: 1rem 1.25rem;
    }

    .answer-label {
        font-size: 0.9375rem;
        padding-right: 2.5rem;
    }

    .quiz-intro {
        padding: 2rem 1.5rem;
        margin: 0 1rem 2rem;
        max-width: calc(100% - 2rem);
    }
}

/* Responsive Design - Desktop */
@media (min-width: 769px) {
    .quiz-content {
        position: relative;
        top: 50%;
        transform: translateY(0);
        margin-top: 2rem;
        margin-bottom: 2rem;
    }

    #el-second-section {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 400px);
    }
}

/* Smooth Transitions */
.question-container {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Quiz Page Header Styles */
.el-landing-section-container {
    max-width: 800px !important;
    margin-left: auto !important;
    margin-right: auto !important;
}

.el-landing-section-first-div {
    text-align: left !important;
}

.el-landing-section .lesson-title-page {
    font-size: 2.5rem !important;
    font-weight: 700 !important;
    color: #0C81C1 !important;
    line-height: 1.2 !important;
    margin-bottom: 0.75rem !important;
    text-align: left !important;
}

.el-landing-section .quiz-module-title {
    font-size: 1.125rem !important;
    font-weight: 600 !important;
    color: #0a2540 !important;
    margin-bottom: 0.75rem !important;
    text-align: left !important;
}

.el-landing-section .quiz-description {
    font-size: 1rem !important;
    color: #697386 !important;
    line-height: 1.8 !important;
    margin-bottom: 0.25rem !important;
    text-align: left !important;
    max-width: 800px !important;
}

/* Style CKEditor content */
.el-landing-section .quiz-description p {
    margin-bottom: 1em;
    line-height: 1.8;
}

.el-landing-section .quiz-description p:last-child {
    margin-bottom: 0;
}

.el-landing-section .quiz-description strong {
    font-weight: 600;
    color: #0a2540;
}

.el-landing-section .quiz-description blockquote {
    margin: 1.5em 0;
    padding: 1em 1.5em;
    border-left: 4px solid #0C81C1;
    background: #f8f9fa;
    border-radius: 4px;
}

.el-landing-section .quiz-description blockquote ol,
.el-landing-section .quiz-description blockquote ul {
    margin: 0.5em 0;
    padding-left: 1.5em;
}

.el-landing-section .quiz-description blockquote li {
    margin-bottom: 0.5em;
    line-height: 1.8;
}

.el-landing-section .quiz-description ol,
.el-landing-section .quiz-description ul {
    margin: 1em 0;
    padding-left: 1.5em;
}

.el-landing-section .quiz-description li {
    margin-bottom: 0.5em;
    line-height: 1.8;
}

/* Hide progress bar */
.progress-bar-container {
    display: none;
}
</style>
