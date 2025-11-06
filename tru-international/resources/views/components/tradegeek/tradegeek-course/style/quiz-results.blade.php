{{-- Quiz Results CSS Styles - Modern Minimal Design --}}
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
}

/* Quiz Results Page Header Styles - Center title section like quiz page */
.el-landing-section-container {
    max-width: 800px !important;
    margin-left: auto !important;
    margin-right: auto !important;
}

.el-landing-section-first-div {
    text-align: center !important;
}

.el-landing-section .lesson-title-page {
    font-size: 1.5rem !important;
    font-weight: 700 !important;
    color: #0C81C1 !important;
    line-height: 1.2 !important;
    margin-bottom: 0.75rem !important;
    text-align: center !important;
}

.el-landing-section .lesson-publish-date {
    text-align: center !important;
}

.el-landing-section .lesson-publish-date.fw-bold {
    text-align: left !important;
}

.quiz-container {
    max-width: 550px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* Results Summary Card */
.quiz-results-summary {
    background: #ffffff;
    border-radius: 16px;
    padding: 1.5rem 1.25rem;
    margin-bottom: 1.5rem;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
    border: 1px solid #e6e8eb;
    margin-top: 1.5rem;
}


.results-icon {
    margin-bottom: 1rem;
}


.quiz-results-summary.failed .results-icon svg {
    color: #dc3545;
}

/* Hide check icon for passed quizzes */
.quiz-results-summary.passed .results-icon {
    display: none;
}

.results-title {
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #000000;
}

.results-score {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.25rem;
    margin-top: 1.25rem;
}

.score-circle {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 100px;
    height: 100px;
}

.score-percentage {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1;
}

.score-label {
    font-size: 0.75rem;
    font-weight: 500;
    opacity: 0.9;
}

.score-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 0.75rem;
    width: 100%;
    max-width: 550px;
}

.score-detail-item {
    padding: 0.75rem 0.5rem;
    background: #ffffff;
    border-radius: 10px;
    text-align: center;
    border: 1px solid #e6e8eb;
}

.score-detail-item strong {
    display: block;
    font-size: 0.75rem;
    margin-bottom: 0.375rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.score-detail-item span,
.score-detail-item {
    color: #000000;
    font-size: 0.9375rem;
    font-weight: 600;
}

/* Questions Review */
.quiz-questions-review {
    background: #ffffff;
    border-radius: 16px;
    padding: 1.5rem 1.25rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
    border: 1px solid #e6e8eb;
}

.review-title {
    font-size: 1rem;
    font-weight: 700;
    margin-bottom: 1.25rem;
    color: #000000;
}

.question-review-item {
    background: #ffffff;
    border: 1.5px solid #e6e8eb;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.2s ease;
}

.question-review-item:hover {
    border-color: #cbd5e0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.question-review-item.correct {
    border-color: #28a745;
    background: #f0fff4;
}

.question-review-item.incorrect {
    border-color: #dc3545;
    background: #fff5f5;
}

.question-review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.question-review-number {
    font-weight: 500;
    font-size: 0.75rem;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.75rem;
}

.correct-badge {
    background: #28a745;
    color: white;
}

.incorrect-badge {
    background: #dc3545;
    color: white;
}

.question-review-text {
    font-size: 1rem;
    font-weight: 700;
    color: #000000;
    margin-bottom: 1rem;
    line-height: 1.4;
}

.question-review-answers {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 0.75rem;
}

.answer-section {
    padding: 0.875rem;
    background: #ffffff;
    border-radius: 10px;
    border: 1.5px solid #e6e8eb;
}

.answer-section strong {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.answer-section ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.answer-section li {
    padding: 0.625rem 0.875rem;
    color: #000000;
    font-size: 0.875rem;
    line-height: 1.4;
    background: #ffffff;
    border: 1.5px solid #e6e8eb;
    border-radius: 10px;
    margin-bottom: 0.375rem;
    position: relative;
}

.answer-section li:before {
    content: '';
    position: absolute;
    right: 1rem;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid #d1d5db;
    background: #ffffff;
    flex-shrink: 0;
}

.no-answer {
    color: #dc3545;
    font-style: italic;
    padding: 0.75rem 1rem;
    background: #fff5f5;
    border-radius: 12px;
    border: 1.5px solid #dc3545;
}

.question-review-points {
    text-align: right;
    font-size: 0.75rem;
    font-weight: 600;
    margin-top: 0.375rem;
}

/* Quiz Actions Navigation Buttons */
.quiz-actions {
    display: flex;
    flex-direction: column;
    gap: 0.875rem;
    margin-top: 1.5rem;
}

.quiz-actions .nav-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.875rem 1.25rem;
    font-size: 0.9375rem;
    font-weight: 600;
    text-decoration: none;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    transition: all 0.2s ease;
    width: 100%;
}

.quiz-actions .nav-btn svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

/* Primary Button - Continue to Next Module / Retake Quiz */
.quiz-actions .nav-btn-primary {
    background: #000000;
    color: white;
}

.quiz-actions .nav-btn-primary:hover {
    background: #1a1a1a;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    color: white;
}

/* Secondary Button - Back to Course */
.quiz-actions .nav-btn-secondary {
    background: #ffffff;
    color: #000000;
    border: 1.5px solid #e6e8eb;
}

.quiz-actions .nav-btn-secondary:hover {
    background: #f8f9fa;
    border-color: #cbd5e0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

@media (max-width: 768px) {
    .quiz-container {
        padding: 0 1rem;
    }

    .quiz-results-summary {
        padding: 2rem 1.5rem;
    }

    .quiz-questions-review {
        padding: 2rem 1.5rem;
    }

    .results-score {
        flex-direction: column;
    }

    .score-details {
        grid-template-columns: 1fr;
    }

    .question-review-answers {
        flex-direction: column;
    }

    .question-review-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .question-review-text {
        font-size: 1.1rem;
    }
}
</style>
