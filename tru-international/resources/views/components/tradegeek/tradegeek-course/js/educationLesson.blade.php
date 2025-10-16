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
