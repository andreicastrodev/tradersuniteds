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
    const completeBtn = document.querySelector('.complete-lesson-btn');
    if (completeBtn) {
        if (completeBtn.classList.contains('disabled')) {
            completeBtn.addEventListener('click', (e) => e.preventDefault());
            return; // already completed, no submission
        }
        
        // Disable button initially until user scrolls to bottom
        completeBtn.style.opacity = '0.5';
        completeBtn.style.cursor = 'not-allowed';
        completeBtn.style.pointerEvents = 'none';
        let hasScrolledToBottom = false;
        
        // Function to check if user has scrolled to bottom
        function checkScrollToBottom() {
            // Check if we've scrolled to the bottom of the page
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight;
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop || document.body.scrollTop;
            
            // Allow a small threshold (50px) to account for rounding differences
            const threshold = 50;
            const isAtBottom = (windowHeight + scrollTop) >= (documentHeight - threshold);
            
            if (isAtBottom && !hasScrolledToBottom) {
                hasScrolledToBottom = true;
                completeBtn.style.opacity = '1';
                completeBtn.style.cursor = 'pointer';
                completeBtn.style.pointerEvents = 'auto';
                
                // Optional: Add a visual indicator that button is now enabled
                completeBtn.style.transition = 'opacity 0.3s ease';
            } else if (!isAtBottom && hasScrolledToBottom) {
                // If user scrolls back up, disable again (optional - remove if you want it to stay enabled)
                // hasScrolledToBottom = false;
                // completeBtn.style.opacity = '0.5';
                // completeBtn.style.cursor = 'not-allowed';
                // completeBtn.style.pointerEvents = 'none';
            }
        }
        
        // Listen for scroll events
        window.addEventListener('scroll', checkScrollToBottom, { passive: true });
        
        // Also listen for resize events in case content height changes
        window.addEventListener('resize', checkScrollToBottom, { passive: true });
        
        // Check immediately in case page is already at bottom or content is short
        setTimeout(checkScrollToBottom, 100);
        
        // Add click event listener
        completeBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            
            // Double check that user has scrolled to bottom
            if (!hasScrolledToBottom) {
                alert('Please scroll to the bottom of the lesson to complete it.');
                return;
            }
            
            const form = document.getElementById('complete-lesson-form');
            const nextUrl = completeBtn.getAttribute('data-next');
            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                if (response.ok) {
                    const data = await response.json();
                    // Use redirect URL from response if provided (for quiz), otherwise use nextUrl
                    const redirectUrl = data.redirect || nextUrl;
                    window.location.href = redirectUrl;
                } else if (response.status === 401) {
                    window.location.reload();
                } else {
                    // Fallback redirect even if API fails
                    window.location.href = nextUrl;
                }
            } catch (err) {
                // Fallback redirect on error
                window.location.href = nextUrl;
            }
        });
    }
});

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
