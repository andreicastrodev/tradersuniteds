{{-- TradeGeek Lessons JavaScript --}}
<script>
    // Complementary gradient generator
    function generateComplementaryGradient(courseId) {
        // Use course ID as seed for consistent randomization
        const seed = courseId || 1;
        
        // Darker complementary color pairs that work well together
        const gradientPairs = [
            ['#4c63d2', '#5a4fcf'], // Dark Purple-Blue
            ['#d63384', '#dc2626'], // Dark Pink-Red
            ['#2563eb', '#0891b2'], // Dark Blue-Cyan
            ['#16a34a', '#059669'], // Dark Green-Turquoise
            ['#dc2626', '#d97706'], // Dark Red-Orange
            ['#7c3aed', '#c026d3'], // Dark Purple-Pink
            ['#be185d', '#be123c'], // Dark Rose-Red
            ['#ea580c', '#dc2626'], // Dark Orange-Red
            ['#7c2d12', '#991b1b'], // Dark Brown-Red
            ['#1e40af', '#7c2d12'], // Dark Blue-Brown
            ['#059669', '#0d9488'], // Dark Green-Teal
            ['#7c3aed', '#9333ea'], // Dark Purple-Violet
            ['#dc2626', '#b91c1c'], // Dark Red-Crimson
            ['#1d4ed8', '#1e40af'], // Dark Blue-Navy
            ['#16a34a', '#15803d']  // Dark Green-Forest
        ];

        // Use course ID to select a consistent gradient
        const gradientIndex = seed % gradientPairs.length;
        const [color1, color2] = gradientPairs[gradientIndex];
        
        return `linear-gradient(135deg, ${color1} 0%, ${color2} 100%)`;
    }

    // Set random gradient on page load
    document.addEventListener('DOMContentLoaded', function() {
        const courseId = {{ $course->id ?? 1 }};
        const gradient = generateComplementaryGradient(courseId);
        
        // Apply gradient directly to the course header
        const courseHeader = document.querySelector('.course-header');
        if (courseHeader) {
            courseHeader.style.background = gradient;
            console.log('Applied gradient:', gradient, 'for course ID:', courseId);
        } else {
            console.log('Course header not found');
        }
    });

    function toggleModule(moduleId) {
        const content = document.getElementById(`content-${moduleId}`);
        const toggle = document.getElementById(`toggle-${moduleId}`);
        
        if (content.classList.contains('expanded')) {
            content.classList.remove('expanded');
            toggle.classList.remove('expanded');
        } else {
            content.classList.add('expanded');
            toggle.classList.add('expanded');
        }
    }

    function toggleAllModules() {
        const allContents = document.querySelectorAll('.module-content');
        const allToggles = document.querySelectorAll('.module-toggle');
        const collapseLink = document.querySelector('.collapse-all');
        
        const isExpanded = allContents[0].classList.contains('expanded');
        
        allContents.forEach(content => {
            if (isExpanded) {
                content.classList.remove('expanded');
            } else {
                content.classList.add('expanded');
            }
        });
        
        allToggles.forEach(toggle => {
            if (isExpanded) {
                toggle.classList.remove('expanded');
            } else {
                toggle.classList.add('expanded');
            }
        });
        
        collapseLink.textContent = isExpanded ? 'Expand all sections' : 'Collapse all sections';
    }

    // Expand first module by default
    document.addEventListener('DOMContentLoaded', function() {
        const firstModule = document.querySelector('.module');
        if (firstModule) {
            const firstContent = firstModule.querySelector('.module-content');
            const firstToggle = firstModule.querySelector('.module-toggle');
            firstContent.classList.add('expanded');
            firstToggle.classList.add('expanded');
        }
    });
</script>
