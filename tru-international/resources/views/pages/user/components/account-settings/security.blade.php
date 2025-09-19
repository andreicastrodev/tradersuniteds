<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="row">

    @if($userInfo->verification_status == 0)
        <div class="Page-Membership-email-div col-12">
            <div><span class="fw-bold">Your account is not yet fully verified.</span> Please update your account information to enjoy all TRU membership benefits. <a href="/user/account-settings" onclick="updateCurrentPage()">Click here to proceed to update your information.</a></div>
        </div>
    @endif

    <div class="col-12">
        <div class="Page-Profile-sub-title mb-3 d-flex">
            <div>Email</div>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                <path d="M5 0C6.32608 0 7.59785 0.526784 8.53553 1.46447C9.47322 2.40215 10 3.67392 10 5C10 6.32608 9.47322 7.59785 8.53553 8.53553C7.59785 9.47322 6.32608 10 5 10C3.67392 10 2.40215 9.47322 1.46447 8.53553C0.526784 7.59785 0 6.32608 0 5C0 3.67392 0.526784 2.40215 1.46447 1.46447C2.40215 0.526784 3.67392 0 5 0ZM5.74995 3.06978C6.12135 3.06978 6.42276 2.81194 6.42276 2.42983C6.42276 2.04771 6.12063 1.78987 5.74995 1.78987C5.37854 1.78987 5.07857 2.04771 5.07857 2.42983C5.07857 2.81194 5.37854 3.06978 5.74995 3.06978ZM5.88065 7.08878C5.88065 7.01236 5.90708 6.8138 5.89208 6.70095L5.30498 7.37662C5.18356 7.50446 5.03143 7.59303 4.96 7.56946C4.9276 7.55753 4.90052 7.53443 4.88363 7.50432C4.86674 7.47421 4.86115 7.43905 4.86787 7.40518L5.84637 4.31398C5.92636 3.92186 5.70638 3.56403 5.23998 3.51832C4.74788 3.51832 4.02364 4.01757 3.58296 4.6511C3.58296 4.72681 3.56867 4.91536 3.58367 5.02821L4.17006 4.35183C4.29148 4.22541 4.4329 4.13613 4.50432 4.16042C4.53951 4.17305 4.56835 4.19897 4.58464 4.23262C4.60093 4.26627 4.60338 4.30497 4.59146 4.3404L3.62153 7.41661C3.50939 7.77659 3.72152 8.12942 4.23577 8.20941C4.99286 8.20941 5.43997 7.72231 5.88137 7.08878H5.88065Z" fill="#BCBCBC"/>
            </svg>
        </div>
        <div class="input-form m-3 row">
            <label for="email" class="form-label col-12 col-sm-4 my-auto">Email Address</label>
            <div class="col-12 col-sm-8">
                <input type="text" class="form-control" disabled id="email" name="email" placeholder="Email Address" value="{{ $email }}">
                <div class="invalid-feedback feedback-email" >
                    Please provide a Correct Email.
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 Address-input-div">
        <div class="Page-Profile-sub-title mb-3 d-flex">
            <div>Password</div>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                <path d="M5 0C6.32608 0 7.59785 0.526784 8.53553 1.46447C9.47322 2.40215 10 3.67392 10 5C10 6.32608 9.47322 7.59785 8.53553 8.53553C7.59785 9.47322 6.32608 10 5 10C3.67392 10 2.40215 9.47322 1.46447 8.53553C0.526784 7.59785 0 6.32608 0 5C0 3.67392 0.526784 2.40215 1.46447 1.46447C2.40215 0.526784 3.67392 0 5 0ZM5.74995 3.06978C6.12135 3.06978 6.42276 2.81194 6.42276 2.42983C6.42276 2.04771 6.12063 1.78987 5.74995 1.78987C5.37854 1.78987 5.07857 2.04771 5.07857 2.42983C5.07857 2.81194 5.37854 3.06978 5.74995 3.06978ZM5.88065 7.08878C5.88065 7.01236 5.90708 6.8138 5.89208 6.70095L5.30498 7.37662C5.18356 7.50446 5.03143 7.59303 4.96 7.56946C4.9276 7.55753 4.90052 7.53443 4.88363 7.50432C4.86674 7.47421 4.86115 7.43905 4.86787 7.40518L5.84637 4.31398C5.92636 3.92186 5.70638 3.56403 5.23998 3.51832C4.74788 3.51832 4.02364 4.01757 3.58296 4.6511C3.58296 4.72681 3.56867 4.91536 3.58367 5.02821L4.17006 4.35183C4.29148 4.22541 4.4329 4.13613 4.50432 4.16042C4.53951 4.17305 4.56835 4.19897 4.58464 4.23262C4.60093 4.26627 4.60338 4.30497 4.59146 4.3404L3.62153 7.41661C3.50939 7.77659 3.72152 8.12942 4.23577 8.20941C4.99286 8.20941 5.43997 7.72231 5.88137 7.08878H5.88065Z" fill="#BCBCBC"/>
            </svg>
        </div>
        <div class="input-form m-3 row">
            <label for="current_password" class="form-label col-12 col-sm-4 my-auto">Current Password</label>
            <div class="col-12 col-sm-8">
                <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Current Password">
                <div class="invalid-feedback Current-password-feedback"></div>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="new_password" class="form-label col-12 col-sm-4 my-auto">New Password</label>
            <div class="col-12 col-sm-8">
                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="New Password">
                <div class="invalid-feedback New-password-feedback"></div>
            </div>
        </div>
        
        <div class="input-form m-3 row">
            <label for="confirm_password" class="form-label col-12 col-sm-4 my-auto">Confirm Password</label>
            <div class="col-12 col-sm-8">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password">
                <div class="invalid-feedback Confirm-password-feedback"></div>
            </div>
        </div>

        <div class="input-form m-3 row">
            <label class="form-label col-12 col-sm-4 my-auto"></label>
            <div class="col-12 col-sm-8">
                <div class="form-validation validation-lowcase">Atleast one lowercase character</div>
                <div class="form-validation validation-uppercase">Atleast one upper character</div>
                <div class="form-validation validation-special">Atleast one one special character</div>
                <div class="form-validation validation-lenght">Atleast eight character</div>
                <div class="form-validation validation-number">Atleast one number</div>
            </div>
        </div>
    </div>

    <div class="Update-information-div">
        <button class="btn Update-information-btn d-flex mx-auto">
            <svg class="spinner m-auto" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
            </svg>
            <div id="RequestToChangePassword" class="Update-information-btn-txt m-auto">Update Password</div>
        </button>
    </div>

    <!-- <div class="col-12 Address-input-div">
        <div class="Page-Profile-sub-title mb-3 d-flex">
            <div>Security Question</div>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                <path d="M5 0C6.32608 0 7.59785 0.526784 8.53553 1.46447C9.47322 2.40215 10 3.67392 10 5C10 6.32608 9.47322 7.59785 8.53553 8.53553C7.59785 9.47322 6.32608 10 5 10C3.67392 10 2.40215 9.47322 1.46447 8.53553C0.526784 7.59785 0 6.32608 0 5C0 3.67392 0.526784 2.40215 1.46447 1.46447C2.40215 0.526784 3.67392 0 5 0ZM5.74995 3.06978C6.12135 3.06978 6.42276 2.81194 6.42276 2.42983C6.42276 2.04771 6.12063 1.78987 5.74995 1.78987C5.37854 1.78987 5.07857 2.04771 5.07857 2.42983C5.07857 2.81194 5.37854 3.06978 5.74995 3.06978ZM5.88065 7.08878C5.88065 7.01236 5.90708 6.8138 5.89208 6.70095L5.30498 7.37662C5.18356 7.50446 5.03143 7.59303 4.96 7.56946C4.9276 7.55753 4.90052 7.53443 4.88363 7.50432C4.86674 7.47421 4.86115 7.43905 4.86787 7.40518L5.84637 4.31398C5.92636 3.92186 5.70638 3.56403 5.23998 3.51832C4.74788 3.51832 4.02364 4.01757 3.58296 4.6511C3.58296 4.72681 3.56867 4.91536 3.58367 5.02821L4.17006 4.35183C4.29148 4.22541 4.4329 4.13613 4.50432 4.16042C4.53951 4.17305 4.56835 4.19897 4.58464 4.23262C4.60093 4.26627 4.60338 4.30497 4.59146 4.3404L3.62153 7.41661C3.50939 7.77659 3.72152 8.12942 4.23577 8.20941C4.99286 8.20941 5.43997 7.72231 5.88137 7.08878H5.88065Z" fill="#BCBCBC"/>
            </svg>
        </div>
        <div class="input-form my-3 row">
            <label for="address_line_1" class="form-label col-4 my-auto">Security Question 1</label>
            <div class="col-8">
                <select class="form-select" id="address-country" name="address-country"></select>
                <div class="invalid-feedback">
                    Please provide a Current Address.
                </div>
            </div>
        </div>
        <div class="input-form my-3 row">
            <label for="question_1" class="form-label col-4 my-auto"></label>
            <div class="col-8">
                <input type="password" class="form-control" id="question_1" name="question_1" placeholder="Question 1">
                <div class="invalid-feedback">
                    Please provide a Current Address.
                </div>
            </div>
        </div>
        <div class="input-form my-3 row">
            <label for="question_1" class="form-label col-4 my-auto">Security Question 2</label>
            <div class="col-8">
                <select class="form-select" id="address-country" name="address-country"></select>
                <div class="invalid-feedback">
                    Please provide a Current Address.
                </div>
            </div>
        </div>
        <div class="input-form my-3 row">
            <label for="address_line_1" class="form-label col-4 my-auto"></label>
            <div class="col-8">
                <input type="password" class="form-control" id="question_2" name="question_2" placeholder="Question 2">
                <div class="invalid-feedback">
                    Please provide a Current Address.
                </div>
            </div>
        </div>
    </div>
    <div class="Update-information-div">
        <button class="btn Update-information-btn d-flex mx-auto">
            <svg class="spinner m-auto" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
            </svg>
            <div class="Update-information-btn-txt m-auto">Update Security Question</div>
        </button>
    </div> -->
</div>

<script>
    function updateCurrentPage() {
        localStorage.setItem('currentPage', 'Verification');
    }
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Find the button by its id
        const RequestBtn = document.getElementById("RequestToChangePassword");

        // Find the input fields by their ids
        const currentPasswordInput = document.getElementById("current_password");
        const newPasswordInput = document.getElementById("new_password");
        const confirmPasswordInput = document.getElementById("confirm_password");

        // Find the divs for displaying error messages
        const errorMessageCurrentPass = document.querySelector(".invalid-feedback.Current-password-feedback");
        const errorMessageNewPass = document.querySelector(".invalid-feedback.New-password-feedback");
        const errorMessageConfirmPass = document.querySelector(".invalid-feedback.Confirm-password-feedback");

        // Add event listener to the new password input for real-time validation
        newPasswordInput.addEventListener("input", function () {
            const newPassword = newPasswordInput.value;

            // Validate the new password
            const isValid = validatePassword(newPassword);

            // Update the color and class of the new password input based on validation
            if (isValid) {
                newPasswordInput.classList.add("is-valid");
                newPasswordInput.classList.remove("is-invalid");
            } else {
                newPasswordInput.classList.add("is-invalid");
                newPasswordInput.classList.remove("is-valid");
            }
        });

        // Add event listener to the button
        RequestBtn.addEventListener("click", function () {
            // Get the values of the input fields
            const currentPassword = currentPasswordInput.value;
            const newPassword = newPasswordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            // Reset any previous error states
            currentPasswordInput.classList.remove("is-invalid");
            newPasswordInput.classList.remove("is-invalid");
            confirmPasswordInput.classList.remove("is-invalid");
            errorMessageCurrentPass.innerHTML = "";
            errorMessageNewPass.innerHTML = "";
            errorMessageConfirmPass.innerHTML = "";

            // Check if the current password is empty
            if (currentPassword === "") {
                currentPasswordInput.classList.add("is-invalid");
                errorMessageCurrentPass.innerHTML = "Please provide the current password.";
                return; // Exit the function
            }

            // Check if the new password is empty
            if (newPassword === "") {
                newPasswordInput.classList.add("is-invalid");
                errorMessageNewPass.innerHTML = "Please provide a new password.";
                return; // Exit the function
            }

            // Check if the confirm password is empty
            if (confirmPassword === "") {
                confirmPasswordInput.classList.add("is-invalid");
                errorMessageConfirmPass.innerHTML = "Please confirm the new password.";
                return; // Exit the function
            }

            // Check if the new password passes validation
            const isNewPasswordValid = validatePassword(newPassword);

            if (!isNewPasswordValid) {
                // If new password doesn't pass validation, display error message
                newPasswordInput.classList.add("is-invalid");
                errorMessageNewPass.innerHTML = "Please provide a correct new password.";
                return; // Exit the function
            }

            // Check if the new password and confirm password match
            if (newPassword !== confirmPassword) {
                // newPasswordInput.classList.add("is-invalid");
                confirmPasswordInput.classList.add("is-invalid");
                errorMessageConfirmPass.innerHTML = "Passwords do not match.";
                return; // Exit the function
            }

            // If all validations pass, continue with your code
            fetch('/update_user_password', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json' // Set content type to JSON
                },
                body: JSON.stringify({
                    currentPassword: currentPassword,
                    newPassword: newPassword
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                
                console.log(data);
                // if (data == 0) {
                //     alert('Your Information is Updated.');
                //     get_user_info_account_setings();
                //     window.location.reload();
                // }
            })
            .catch(error => {
                alert('Something Went Wrong. Please Try Again Later');
            });
        });

        // Function to validate the new password
        function validatePassword(password) {
            // Define the regular expressions for validation
            const lowercaseRegex = /[a-z]/;
            const uppercaseRegex = /[A-Z]/;
            const specialCharRegex = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;
            const lengthRegex = /.{8,}/;
            const numberRegex = /[0-9]/;

            // Perform individual validations
            const hasLowercase = lowercaseRegex.test(password);
            const hasUppercase = uppercaseRegex.test(password);
            const hasSpecialChar = specialCharRegex.test(password);
            const hasLength = lengthRegex.test(password);
            const hasNumber = numberRegex.test(password);
            updateValidationMessage('validation-lenght', hasLength);
            updateValidationMessage('validation-uppercase', hasUppercase);
            updateValidationMessage('validation-lowcase', hasLowercase);
            updateValidationMessage('validation-special', hasSpecialChar);
            updateValidationMessage('validation-number', hasNumber);

            // Return true if all conditions are met, otherwise false
            return hasLowercase && hasUppercase && hasSpecialChar && hasLength && hasNumber;
        }

        function updateValidationMessage(validationClass, isValid) {
            const validationElement = document.querySelector(`.${validationClass}`);
            if (isValid) {
                validationElement.style.color = '#68D25A';
            } else {
                validationElement.style.color = '';
            }
        }
    });
</script>
