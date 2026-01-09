<!-- Login Modal -->
<div id="loginModal" style="display: none !important; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 10000; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: 12px; padding: 0; max-width: 500px; width: 90%; box-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a; overflow: hidden;">
        <div style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h5 style="font-size: 24px; font-weight: 700; margin: 0; color: #131313;">Login to Continue</h5>
                <button type="button" onclick="closeLoginModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #878686; padding: 0; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">&times;</button>
            </div>
            <p style="font-size: 14px; color: #878686; margin-bottom: 24px; text-align: center;">Please login to continue with your request</p>
            
            <form id="loginModalForm" onsubmit="return false;">
                <div class="mb-3">
                    <label for="loginModalEmail" class="form-label" style="font-size: 16px; font-weight: 600; color: #1681C2;">Email address</label>
                    <input type="email" id="loginModalEmail" name="email" class="form-control" required style="font-size: 14px;">
                </div>

                <div class="mb-4">
                    <label for="loginModalPassword" class="form-label" style="font-size: 16px; font-weight: 600; color: #1681C2;">Password</label>
                    <input type="password" id="loginModalPassword" name="password" class="form-control" required style="font-size: 14px;">
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a class="ms-auto" 
                        href="/forgot-password" 
                        target="_blank" 
                        rel="noopener noreferrer" 
                        style="font-size: 14px; color: #1681C2; text-decoration: none;">
                        Forgot password?
                    </a>
                </div>

                <div id="loginModalError" style="display: none; color: #D34343; font-size: 14px; margin-bottom: 16px; padding: 12px; background: #FFF5F5; border-radius: 8px; border: 1px solid #FEE2E2;"></div>

                <div class="d-flex">
                    <button type="button" onclick="handleLoginModal()" class="login-modal-btn d-flex gap-2 m-auto" style="border-radius: 6px; border: none; background: #1681C2; color: #FFF; font-size: 18px; padding: 12px 48px; width: 100%; justify-content: center; cursor: pointer;">
                        <span class="m-auto">Login</span>
                    </button>
                </div>

                <div class="text-center mt-3">
                    <p style="font-size: 14px; color: #878686;">Don't have an account? <a href="/register" target="_blank" rel="noopener noreferrer" style="color: #1681C2; text-decoration: none;">Sign up</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<iframe id="circleLoginFrameModal" style="width:0px; height:0px;opacity:0;"></iframe>

<script>
    // Store callback function for after login
    let loginSuccessCallback = null;

    function openLoginModal(callback) {
        const modal = document.getElementById('loginModal');
        if (!modal) return;
        
        // Store callback to execute after successful login
        loginSuccessCallback = callback;
        
        modal.style.display = 'flex';
        modal.classList.add('d-flex');
        
        // Reset form
        const form = document.getElementById('loginModalForm');
        if (form) {
            form.reset();
        }
        
        // Clear error
        const errorDiv = document.getElementById('loginModalError');
        if (errorDiv) {
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        }
        
        // Focus email input
        const emailInput = document.getElementById('loginModalEmail');
        if (emailInput) {
            setTimeout(() => emailInput.focus(), 100);
        }
    }

    function closeLoginModal() {
        const modal = document.getElementById('loginModal');
        if (!modal) return;
        
        modal.style.display = 'none';
        modal.classList.remove('d-flex');
        
        // Clear callback
        loginSuccessCallback = null;
        
        // Reset form
        const form = document.getElementById('loginModalForm');
        if (form) {
            form.reset();
        }
        
        // Clear error
        const errorDiv = document.getElementById('loginModalError');
        if (errorDiv) {
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        }
    }

    async function postDataModal(url = '', data = {}) {
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(data)
            });
            return await response.json();
        } catch (error) {
            console.error('Error:', error);
            throw error;
        }
    }

    async function handleLoginModal() {
        const email = document.getElementById("loginModalEmail").value;
        const password = document.getElementById("loginModalPassword").value;
        const errorDiv = document.getElementById('loginModalError');
        const submitButton = document.querySelector('.login-modal-btn');
        const emailInput = document.getElementById("loginModalEmail");
        const passwordInput = document.getElementById("loginModalPassword");

        // Validate inputs
        if (!email || !password) {
            if (errorDiv) {
                errorDiv.textContent = 'Please enter both email and password';
                errorDiv.style.display = 'block';
            }
            return;
        }

        // Save original button text
        const originalButtonText = submitButton ? submitButton.innerText : 'Login';

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 1rem; height: 1rem; border-width: 2px; margin: auto;"></span>';
        }
        if (emailInput) emailInput.disabled = true;
        if (passwordInput) passwordInput.disabled = true;
        if (errorDiv) errorDiv.style.display = 'none';

        try {
            const data = await postDataModal('/login', { email, password });

            // Execute callback if provided (before any page reload)
            if (loginSuccessCallback && typeof loginSuccessCallback === 'function') {
                loginSuccessCallback();
            }

            if (data.test_env && data.redirect) {
                // Close login modal
                closeLoginModal();
                // Reload page to reflect login state
                window.location.reload();
            } else if (data.access_token) {
                const callbackUrl = encodeURIComponent('https://communitrade.tradersunited.org/circle-auth/callback');
                const loginUrl = `https://login.circle.so/sign_in?request_host=communitrade.tradersunited.org&token=${data.access_token}`;

                const iframe = document.getElementById("circleLoginFrameModal");
                
                // Set iframe onload to handle successful login
                iframe.onload = function() {
                    // Close login modal
                    closeLoginModal();
                    
                    // Reload page to reflect login state
                    window.location.reload();
                };

                iframe.src = loginUrl; // load Circle login into hidden iframe

            } else if ([1, 2].includes(data)) {
                if (errorDiv) {
                    errorDiv.textContent = "Wrong email or password";
                    errorDiv.style.display = 'block';
                }

                // Restore button
                if (submitButton) {
                    submitButton.innerText = originalButtonText;
                    submitButton.disabled = false;
                }
                if (passwordInput) passwordInput.disabled = false;
                if (emailInput) emailInput.disabled = false;

            } else if (data === 3) {
                if (errorDiv) {
                    errorDiv.textContent = `Please confirm your email address. Verification link sent to ${email}`;
                    errorDiv.style.display = 'block';
                }

                // Restore button
                if (submitButton) {
                    submitButton.innerText = originalButtonText;
                    submitButton.disabled = false;
                }
                if (passwordInput) passwordInput.disabled = false;
                if (emailInput) emailInput.disabled = false;
            } else {
                if (errorDiv) {
                    errorDiv.textContent = "An error occurred. Please try again.";
                    errorDiv.style.display = 'block';
                }

                // Restore button
                if (submitButton) {
                    submitButton.innerText = originalButtonText;
                    submitButton.disabled = false;
                }
                if (passwordInput) passwordInput.disabled = false;
                if (emailInput) emailInput.disabled = false;
            }

        } catch (error) {
            console.error('Login failed:', error);
            if (errorDiv) {
                errorDiv.textContent = "An error occurred. Please try again.";
                errorDiv.style.display = 'block';
            }

            // Restore button
            if (submitButton) {
                submitButton.innerText = originalButtonText;
                submitButton.disabled = false;
            }
            if (passwordInput) passwordInput.disabled = false;
            if (emailInput) emailInput.disabled = false;
        }
    }

    // Email validation
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function checkEmailInputModal() {
        const email = document.getElementById("loginModalEmail").value;
        const emailInput = document.getElementById("loginModalEmail");
        if (emailInput) {
            if (email.trim() !== "" && isValidEmail(email)) {
                emailInput.style.boxShadow = "0 0 0 1px #569E4C";
            } else {
                emailInput.style.boxShadow = "0 0 0 1px #F27927";
            }
        }
    }

    // Attach email input listener
    document.addEventListener('DOMContentLoaded', function() {
        const emailInput = document.getElementById("loginModalEmail");
        if (emailInput) {
            emailInput.addEventListener("input", checkEmailInputModal);
        }
        
        const loginButton = document.querySelector('.login-modal-btn');
        if (loginButton) {
            loginButton.disabled = false;
        }
    });

    // Close modal when clicking outside
    document.addEventListener('DOMContentLoaded', function() {
        const loginModal = document.getElementById('loginModal');
        if (loginModal) {
            loginModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeLoginModal();
                }
            });
        }
    });
</script>

