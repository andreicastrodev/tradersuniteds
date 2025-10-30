<script>
    async function postData(url = '', data = {}) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(data)
            });
            return await response.json();
        } catch (error) {
            console.error('Error:', error);
            throw error;
        }
    }

    async function handleLogin() {
        const email = document.getElementById("email").value;
        const password = document.getElementById("password").value;
        const remember = document.getElementById("remember").checked;

        // Disable form elements while submitting
        const submitButton = document.querySelector('.login-btn');
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        
        submitButton.disabled = true;
        emailInput.disabled = true;
        passwordInput.disabled = true;

        try {
            const data = await postData('/login', {
                email: email,
                password: password,
                remember: remember
            });

            if (data.access_token) {
                // Get current domain and full URL for redirect
                const currentUrl = window.location.href;
                const redirectParam = encodeURIComponent(currentUrl);
                const loginUrl = `https://login.circle.so/sign_in?request_host=communitrade.tradersunited.org&token=${data.access_token}&redirect=${redirectParam}`;
                window.location.href = loginUrl;
            } else if (data === 1) {
                console.log("Wrong email or password");
            } else if (data === 2) {
                console.log("Email doesn't exist");
            } else if (data === 3) {
                console.log(`Please confirm your email address. Verification link sent to ${email}`);
            }
        } catch (error) {
            console.error('Login failed:', error);
            // Re-enable form elements on error
            submitButton.disabled = false;
            emailInput.disabled = false;
            passwordInput.disabled = false;
        }
    }

    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function checkEmailInput() {
        const email = document.getElementById("email").value;
        if (email.trim() !== "" && isValidEmail(email)) {
            document.getElementById("email").style.boxShadow = "0 0 0 1px #569E4C";
        } else {
            document.getElementById("email").style.boxShadow = "0 0 0 1px #F27927";
        }
        checkButtonState();
    }

    function checkButtonState() {
        const email = document.getElementById("email").value;
        const loginButton = document.querySelector('button[type="submit"]');
        if (email.trim() !== "" && isValidEmail(email)) {
            loginButton.removeAttribute("disabled");
        } else {
            loginButton.setAttribute("disabled", "true");
        }
    }

    document.getElementById("email").addEventListener("input", checkEmailInput);

    // Enable the login button initially
    document.addEventListener('DOMContentLoaded', function() {
        const loginButton = document.querySelector('.login-btn');
        if (loginButton) {
            loginButton.disabled = false;
        }
    });
</script>