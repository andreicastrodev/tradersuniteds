{{-- TradeGeek Lessons CSS Styles --}}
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
        position: relative;
        z-index: 1;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .course-description {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 0;
        position: relative;
        z-index: 1;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
    }

    .course-header-content {
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.1);
        padding: 1.5rem 2rem;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.2);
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
        transition: all 0.3s ease;
        position: relative;
        z-index: 1;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        backdrop-filter: blur(8px);
        background: rgba(255, 255, 255, 0.08);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .back-button:hover {
        opacity: 0.9;
        color: white;
        background: rgba(255, 255, 255, 0.12);
        transform: translateY(-1px);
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

    /* Quiz Section Styles */
    .quiz-section {
        padding: 1rem 1.5rem;
        border-top: 2px solid #e9ecef;
        margin-top: 0.5rem;
        background-color: #f8f9fa;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .quiz-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.25rem;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .quiz-link svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .quiz-take {
        background: linear-gradient(135deg, #F28E61 0%, #ff9f73 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(242, 142, 97, 0.25);
    }

    .quiz-take:hover {
        background: linear-gradient(135deg, #e67e51 0%, #F28E61 100%);
        box-shadow: 0 4px 12px rgba(242, 142, 97, 0.35);
        transform: translateY(-1px);
        color: white;
    }

    .quiz-review {
        background: #28a745;
        color: white;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.25);
    }

    .quiz-review:hover {
        background: #218838;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.35);
        transform: translateY(-1px);
        color: white;
    }

    .quiz-retake {
        background: linear-gradient(135deg, #dc3545 0%, #ff4757 100%);
        color: white;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.25);
    }

    .quiz-retake:hover {
        background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.35);
        transform: translateY(-1px);
        color: white;
    }
</style>
