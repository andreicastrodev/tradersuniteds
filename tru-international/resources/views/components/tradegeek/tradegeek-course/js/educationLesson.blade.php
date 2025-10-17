{{-- Education Lesson JavaScript --}}
<script>
// Education Lesson JavaScript Functions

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

// Initialize lesson functionality
document.addEventListener("DOMContentLoaded", () => {
    OverviewContent();
    initializeScrollBasedCompletion();
});

// Initialize scroll-based completion functionality
function initializeScrollBasedCompletion() {
    const completeBtn = document.querySelector('.complete-lesson-btn');
    if (!completeBtn) return;
    
    // If already completed or blocked, no need for scroll detection
    if (completeBtn.classList.contains('disabled')) {
        completeBtn.addEventListener('click', (e) => e.preventDefault());
        return;
    }
    
    // Initially disable the button
    disableCompleteButton(completeBtn);
    
    // Add scroll listener to detect when user reaches bottom
    let scrollTimeout;
    window.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            checkScrollPosition(completeBtn);
        }, 100); // Debounce scroll events
    });
    
    // Check initial scroll position
    checkScrollPosition(completeBtn);
    
    // Add click handler for complete button
    completeBtn.addEventListener('click', async (e) => {
        // Prevent click if button is disabled
        if (completeBtn.classList.contains('scroll-disabled')) {
            e.preventDefault();
            return;
        }
        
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

// Check if user has scrolled to bottom of lesson content
function checkScrollPosition(completeBtn) {
    const contentDiv = document.getElementById('content-div');
    if (!contentDiv) return;
    
    const contentRect = contentDiv.getBoundingClientRect();
    const windowHeight = window.innerHeight;
    
    // Check if the bottom of the content is visible (with some tolerance)
    const isAtBottom = contentRect.bottom <= windowHeight + 50; // 50px tolerance
    
    if (isAtBottom) {
        enableCompleteButton(completeBtn);
    } else {
        disableCompleteButton(completeBtn);
    }
}

// Disable complete button
function disableCompleteButton(completeBtn) {
    completeBtn.classList.add('scroll-disabled');
    completeBtn.style.opacity = '0.5';
    completeBtn.style.cursor = 'not-allowed';
    completeBtn.title = 'Please scroll to the bottom of the lesson to complete it';
}

// Enable complete button
function enableCompleteButton(completeBtn) {
    completeBtn.classList.remove('scroll-disabled');
    completeBtn.style.opacity = '1';
    completeBtn.style.cursor = 'pointer';
    completeBtn.title = 'Complete Lesson';
}

// Generate lesson overview content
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

// Create div element for overview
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

// Get index of element in parent
function getIndexInParent(node) {
    let index = 0;
    while ((node = node.previousElementSibling)) {
        index++;
    }
    return index;
}
</script>
