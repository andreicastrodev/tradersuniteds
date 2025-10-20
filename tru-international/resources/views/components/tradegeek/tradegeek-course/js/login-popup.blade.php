@guest
<script>
    let scrollStartThreshold = 100; // Start showing modal at 100px
    let scrollEndThreshold = 300; // Fully visible at 300px

    function updateModalOpacity() {
        const scrollY = window.scrollY;
        const modal = document.getElementById('loginRequiredModal');
        
        if (scrollY >= scrollStartThreshold) {
            // Show modal container
            modal.style.display = 'flex';
            document.body.classList.add('modal-open');
            
            // Calculate opacity based on scroll progress
            const scrollProgress = Math.min((scrollY - scrollStartThreshold) / (scrollEndThreshold - scrollStartThreshold), 1);
            const opacity = scrollProgress;
            
            // Apply opacity to modal content
            const modalContent = modal.querySelector('.login-required-modal-content');
            modalContent.style.opacity = opacity;
            modalContent.style.transform = `scale(${0.8 + (scrollProgress * 0.2)})`;
            
            // Apply opacity to backdrop (but keep blur at full strength)
            const backdrop = modal.querySelector('.login-required-backdrop');
            backdrop.style.opacity = opacity;
        } else {
            // Hide modal when scrolling back up
            modal.style.display = 'none';
            document.body.classList.remove('modal-open');
        }
    }

    function closeLoginModal() {
        const modal = document.getElementById('loginRequiredModal');
        modal.style.display = 'none';
        document.body.classList.remove('modal-open');
    }

    // Scroll detection with smooth animation
    window.addEventListener('scroll', function() {
        updateModalOpacity();
    });

    // Close modal when clicking outside
    document.getElementById('loginRequiredModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLoginModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLoginModal();
        }
    });
</script>
@endguest
