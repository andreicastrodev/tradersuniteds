<iframe id="circleLoginFrame" style="width:0px; height:0px;opacity:0;"></iframe>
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

        const submitButton = document.querySelector('.login-btn');
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");

        // Save original button text
        const originalButtonText = submitButton.innerText;

        submitButton.disabled = true;
        submitButton.innerText = "Loading...";
        emailInput.disabled = true;
        passwordInput.disabled = true;

        try {
            const data = await postData('/login', { email, password });
            console.log(data);

            if (data.test_env && data.redirect) {
                window.location.reload();
            } else if (data.access_token) {
                const callbackUrl = encodeURIComponent('https://communitrade.tradersunited.org/circle-auth/callback');
                const loginUrl = `https://login.circle.so/sign_in?request_host=communitrade.tradersunited.org&token=${data.access_token}`;

                const iframe = document.getElementById("circleLoginFrame");

                // Set iframe onload to refresh page
                iframe.onload = function() {
                    // Page inside iframe finished loading
                    window.location.reload(); // Refresh parent page
                };

                iframe.src = loginUrl; // load Circle login into hidden iframe

            } else if ([1, 2].includes(data)) {
                alert("Wrong email or password");

                // Restore button
                submitButton.innerText = originalButtonText;
                submitButton.disabled = false;
                passwordInput.disabled = false;

            } else if (data === 3) {
                alert(`Please confirm your email address. Verification link sent to ${email}`);

                // Restore button
                submitButton.innerText = originalButtonText;
                submitButton.disabled = false;
                passwordInput.disabled = false;
            }

        } catch (error) {
            console.error('Login failed:', error);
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