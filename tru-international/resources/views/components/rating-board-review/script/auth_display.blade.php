<script>
document.addEventListener('DOMContentLoaded', function() {
    const reviewForm = document.getElementById('reviewForm');
    const loginForm = document.getElementById('loginForm');
    
    @auth
        if (reviewForm) reviewForm.style.display = 'flex';
        if (loginForm) loginForm.style.display = 'none';
    @else
        if (reviewForm) reviewForm.style.display = 'none';
        if (loginForm) loginForm.style.display = 'flex';
    @endauth

    // Handle login form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(loginForm);
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            fetch('/login', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Refresh the page on successful login
                    window.location.reload();
                } else {
                    // Show error message
                    alert(data.message || 'Login failed. Please try again.');
                }
            })
            .catch(error => {
                console.error('Login error:', error);
                alert('An error occurred during login. Please try again.');
            });
        });
    }
});
</script>