<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/css/intlTelInput.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="row">

    @if($userInfo->verification_status == 0)
        <div class="Page-Membership-email-div col-12">
            <div><span class="fw-bold">Your account is not yet fully verified.</span> Please update your account information to enjoy all TRU membership benefits. <a href="/user/account-settings" onclick="updateCurrentPage()">Click here to proceed to update your information.</a></div>
        </div>
    @endif

    <div class="col-12">
        <div class="Page-Profile-sub-title mb-3 d-flex">
            <div>Account Details</div>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                <path d="M5 0C6.32608 0 7.59785 0.526784 8.53553 1.46447C9.47322 2.40215 10 3.67392 10 5C10 6.32608 9.47322 7.59785 8.53553 8.53553C7.59785 9.47322 6.32608 10 5 10C3.67392 10 2.40215 9.47322 1.46447 8.53553C0.526784 7.59785 0 6.32608 0 5C0 3.67392 0.526784 2.40215 1.46447 1.46447C2.40215 0.526784 3.67392 0 5 0ZM5.74995 3.06978C6.12135 3.06978 6.42276 2.81194 6.42276 2.42983C6.42276 2.04771 6.12063 1.78987 5.74995 1.78987C5.37854 1.78987 5.07857 2.04771 5.07857 2.42983C5.07857 2.81194 5.37854 3.06978 5.74995 3.06978ZM5.88065 7.08878C5.88065 7.01236 5.90708 6.8138 5.89208 6.70095L5.30498 7.37662C5.18356 7.50446 5.03143 7.59303 4.96 7.56946C4.9276 7.55753 4.90052 7.53443 4.88363 7.50432C4.86674 7.47421 4.86115 7.43905 4.86787 7.40518L5.84637 4.31398C5.92636 3.92186 5.70638 3.56403 5.23998 3.51832C4.74788 3.51832 4.02364 4.01757 3.58296 4.6511C3.58296 4.72681 3.56867 4.91536 3.58367 5.02821L4.17006 4.35183C4.29148 4.22541 4.4329 4.13613 4.50432 4.16042C4.53951 4.17305 4.56835 4.19897 4.58464 4.23262C4.60093 4.26627 4.60338 4.30497 4.59146 4.3404L3.62153 7.41661C3.50939 7.77659 3.72152 8.12942 4.23577 8.20941C4.99286 8.20941 5.43997 7.72231 5.88137 7.08878H5.88065Z" fill="#BCBCBC"/>
            </svg>
        </div>    

        <div class="input-form img-div">
            <div class="profle-img my-3">
                <div class="upload-img d-flex" onclick="document.getElementById('fileInput').click()">
                    <div class="upload-img-txt m-auto">Upload an Image</div>
                </div>
                <input type="file" id="fileInput" accept="image/*" name="profile_img" style="display: none" onchange="previewImage(event)">
                <img src="{{ $user_image }}" alt="" class="w-100 user_profile_img" id="preview">
            </div>
        </div>

        <div class="input-form m-3 row">
            <label for="displayed_name" class="form-label col-12 col-sm-4 my-auto">Displayed Name</label>
            <div class="col-12 col-sm-8">
                <input type="text" class="form-control" id="displayed_name" name="displayed_name" placeholder="Displayed Name" value="{{ $userInfo->displayed_name }}">
                <div class="invalid-feedback">
                    Please provide a Displayed Name.
                </div>
            </div>
        </div>

        <div class="input-form m-3 row">
            <label for="trading_experience" class="form-label my-auto col-12 col-sm-4">Trading Experience</label>
            <div class="col-12 col-sm-8">
                <select class="form-select" id="trading_experience" name="trading_experience">
                    <option value="" selected disabled>Select Trading Experience</option>
                    <option value="1">Less than 1 Month</option>
                    <option value="2">1-3 Months</option>
                    <option value="3">3-6 Months</option>
                    <option value="4">6-12 Months</option>
                    <option value="5">2 Years</option>
                    <option value="6">3 Years</option>
                    <option value="7">4 Years</option>
                    <option value="8">5 Years</option>
                    <option value="9">More than 5 years</option>
                </select>
            </div>
        </div>

    </div>

    <div class="col-12 Address-input-div">
        <div class="Page-Profile-sub-title mb-3 d-flex">
            <div>Personal Information</div>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                <path d="M5 0C6.32608 0 7.59785 0.526784 8.53553 1.46447C9.47322 2.40215 10 3.67392 10 5C10 6.32608 9.47322 7.59785 8.53553 8.53553C7.59785 9.47322 6.32608 10 5 10C3.67392 10 2.40215 9.47322 1.46447 8.53553C0.526784 7.59785 0 6.32608 0 5C0 3.67392 0.526784 2.40215 1.46447 1.46447C2.40215 0.526784 3.67392 0 5 0ZM5.74995 3.06978C6.12135 3.06978 6.42276 2.81194 6.42276 2.42983C6.42276 2.04771 6.12063 1.78987 5.74995 1.78987C5.37854 1.78987 5.07857 2.04771 5.07857 2.42983C5.07857 2.81194 5.37854 3.06978 5.74995 3.06978ZM5.88065 7.08878C5.88065 7.01236 5.90708 6.8138 5.89208 6.70095L5.30498 7.37662C5.18356 7.50446 5.03143 7.59303 4.96 7.56946C4.9276 7.55753 4.90052 7.53443 4.88363 7.50432C4.86674 7.47421 4.86115 7.43905 4.86787 7.40518L5.84637 4.31398C5.92636 3.92186 5.70638 3.56403 5.23998 3.51832C4.74788 3.51832 4.02364 4.01757 3.58296 4.6511C3.58296 4.72681 3.56867 4.91536 3.58367 5.02821L4.17006 4.35183C4.29148 4.22541 4.4329 4.13613 4.50432 4.16042C4.53951 4.17305 4.56835 4.19897 4.58464 4.23262C4.60093 4.26627 4.60338 4.30497 4.59146 4.3404L3.62153 7.41661C3.50939 7.77659 3.72152 8.12942 4.23577 8.20941C4.99286 8.20941 5.43997 7.72231 5.88137 7.08878H5.88065Z" fill="#BCBCBC"/>
            </svg>
        </div>
        <div class="input-form m-3 row">
            <label for="first_name" class="form-label col-12 col-sm-4 my-auto">First Name</label>
            <div class="col-12 col-sm-8">
                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" value="{{ $userInfo->first_name }}">
                <div class="invalid-feedback">
                    Please provide a First Name.
                </div>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="middle_name" class="form-label col-12 col-sm-4 my-auto">Middle Name</label>
            <div class="col-12 col-sm-8">
                <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Middle Name" value="{{ $userInfo->middle_name }}">
                <div class="invalid-feedback">
                    Please provide a Middle Name.
                </div>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="last_name" class="form-label col-12 col-sm-4 my-auto">Last Name</label>
            <div class="col-12 col-sm-8">
                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" value="{{ $userInfo->last_name }}">
                <div class="invalid-feedback">
                    Please provide a Last Name.
                </div>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="birth_date" class="form-label col-12 col-sm-4 my-auto">Birth Date</label>
            <div class="col-12 col-sm-8">
                <input type="date"  class="form-control" id="birth_date" name="birth_date" max="YYYY-MM-DD" value="{{ $userInfo->birth_date }}">
                <div class="invalid-feedback">
                    Please provide your Birth Date.
                </div>
            </div>
        </div>  
        <div class="input-form m-3 row" id="phone_div">
            <label for="phone" class="form-label col-12 col-sm-4 my-auto">Phone Number</label>
            <div class="col-12 col-sm-8">
                <input type="tel" class="form-control" id="phone" name="phone" value="{{ $userInfo->phone_number }}">
            </div>
        </div>
        <!-- <div class="input-form m-3 row">
            <label for="email" class="form-label col-12 col-sm-4 my-auto">Email Address</label>
            <div class="col-12 col-sm-8">
                <input type="text" class="form-control" disabled id="email" name="email" placeholder="Email Address" value="{{ $email }}">
                <div class="invalid-feedback feedback-email" >
                    Please provide a Correct Email.
                </div>
            </div>
        </div> -->
    </div>
    <div class="col-12 Address-input-div">
        <div class="Page-Profile-sub-title mb-3 d-flex">
            <div>Address</div>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                <path d="M5 0C6.32608 0 7.59785 0.526784 8.53553 1.46447C9.47322 2.40215 10 3.67392 10 5C10 6.32608 9.47322 7.59785 8.53553 8.53553C7.59785 9.47322 6.32608 10 5 10C3.67392 10 2.40215 9.47322 1.46447 8.53553C0.526784 7.59785 0 6.32608 0 5C0 3.67392 0.526784 2.40215 1.46447 1.46447C2.40215 0.526784 3.67392 0 5 0ZM5.74995 3.06978C6.12135 3.06978 6.42276 2.81194 6.42276 2.42983C6.42276 2.04771 6.12063 1.78987 5.74995 1.78987C5.37854 1.78987 5.07857 2.04771 5.07857 2.42983C5.07857 2.81194 5.37854 3.06978 5.74995 3.06978ZM5.88065 7.08878C5.88065 7.01236 5.90708 6.8138 5.89208 6.70095L5.30498 7.37662C5.18356 7.50446 5.03143 7.59303 4.96 7.56946C4.9276 7.55753 4.90052 7.53443 4.88363 7.50432C4.86674 7.47421 4.86115 7.43905 4.86787 7.40518L5.84637 4.31398C5.92636 3.92186 5.70638 3.56403 5.23998 3.51832C4.74788 3.51832 4.02364 4.01757 3.58296 4.6511C3.58296 4.72681 3.56867 4.91536 3.58367 5.02821L4.17006 4.35183C4.29148 4.22541 4.4329 4.13613 4.50432 4.16042C4.53951 4.17305 4.56835 4.19897 4.58464 4.23262C4.60093 4.26627 4.60338 4.30497 4.59146 4.3404L3.62153 7.41661C3.50939 7.77659 3.72152 8.12942 4.23577 8.20941C4.99286 8.20941 5.43997 7.72231 5.88137 7.08878H5.88065Z" fill="#BCBCBC"/>
            </svg>
        </div>
        <div class="input-form m-3 row">
            <label for="address_line_1" class="form-label col-12 col-sm-4 my-auto">Address Line 1</label>
            <div class="col-12 col-sm-8 Address-div">
                <input type="text" class="form-control" id="address_line_1" name="address_line_1" placeholder="Enter your primary address" value="{{ $userInfo->address_line_1 }}">
                <div class="invalid-feedback">
                    Please provide a Current Address.
                </div>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="state" class="form-label col-12 col-sm-4 my-auto">State / Region</label>
            <div class="col-12 col-sm-8 Address-div">
                <input type="text" class="form-control" id="state" name="state" placeholder="Enter State here" value="{{ $userInfo->state }}">
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="city" class="form-label col-12 col-sm-4 my-auto">City</label>
            <div class="col-12 col-sm-8 Address-div">
                <input type="text" class="form-control" id="city" name="city" placeholder="City" value="{{ $userInfo->city }}">
                <div class="invalid-feedback">
                    Please provide a City.
                </div>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="address-country" class="form-label col-12 col-sm-4 my-auto">Country</label>
            <div class="col-12 col-sm-6 Address-div">
                <select class="form-select" id="address-country" name="address-country"></select>
            </div>
        </div>
        <div class="input-form m-3 row">
            <label for="zip_code" class="form-label col-12 col-sm-4 my-auto">Zip Code</label>
            <div class="col-12 col-sm-4 Address-div">
                <input type="text" class="form-control" id="zip_code" name="zip_code" placeholder="Zip code" value="{{ $userInfo->zip_code }}">
                <div class="invalid-feedback">
                    Please provide a Zip-Code.
                </div>
            </div>
        </div>
    </div>
    <div class="Update-information-div">
        <button class="btn Update-information-btn d-flex mx-auto">
            <svg class="spinner m-auto" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
            </svg>
            <div class="Update-information-btn-txt m-auto">Update Information</div>
        </button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/intlTelInput.min.js"></script>

<script>
    function updateCurrentPage() {
        localStorage.setItem('currentPage', 'Verification');
    }
    function validateInput(inputField) {
        if (!inputField.value.trim()) {
            inputField.classList.add('is-invalid');
            inputField.classList.remove('is-valid');
            return false;
        } else {
            inputField.classList.remove('is-invalid');
            inputField.classList.add('is-valid');
            return true;
        }
    }
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("birth_date").setAttribute("max", new Date().toISOString().split("T")[0]);
        const countryData = window.intlTelInputGlobals.getCountryData();
        const phoneInput = document.querySelector("#phone");
        const addressDropdown = document.querySelector("#address-country");
        @php
            $phone_code = !empty($userInfo->phone_code) ? $userInfo->phone_code : 'auto';
        @endphp
        const iti = window.intlTelInput(phoneInput, {
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/utils.js",
            initialCountry: '{{ $phone_code }}',
            formatAsYouType: true,
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return res.json();
                })
                .then(data => callback(data.country_code))
                .catch((error) => {
                    console.error('Error fetching country code:', error);
                    callback("za"); // Default to 'za' if there's an error
                });
            }
        });  
        const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];
        phoneInput.addEventListener("input", function(event) {
            reset();
            if (!phoneInput.value.trim()) {
                showError("Required");
                phoneInput.classList.add("is-invalid"); 
            } else if (iti.isValidNumber()) {

                phoneInput.classList.add("is-valid"); 
            } else {
                const errorCode = iti.getValidationError();
                const msg = errorMap[errorCode] || "Invalid number";
                showError(msg);
                phoneInput.classList.add("is-invalid"); 
            }
        });
        const reset = () => {
            phoneInput.classList.remove("error");
            phoneInput.classList.remove("is-valid", "is-invalid");
        };
        const showError = (msg) => {
            phoneInput.classList.add("is-invalid");
        };
        for (let i = 0; i < countryData.length; i++) {
            const country = countryData[i];
            const optionNode = document.createElement("option");
            optionNode.value = country.iso2;
            const textNode = document.createTextNode(country.name);
            optionNode.appendChild(textNode);
            addressDropdown.appendChild(optionNode);
        }
        var countryCode = "{{ $userInfo->country_code }}";
        if (!countryCode) {
            countryCode = "za";
        }
        addressDropdown.value = countryCode;
        phoneInput.addEventListener('countrychange', () => {
            phoneInput.value = '';
            phoneInput.classList.remove("is-valid", "is-invalid");
        });
        addressDropdown.addEventListener('change', () => {
            iti.setCountry(this.value);
        });
        const requiredInputIds = ['first_name', 'last_name', 'birth_date', 'address_line_1', 'zip_code', 'city', 'address-country'];
        const inputFields = {};
        requiredInputIds.forEach(function (id) {
            inputFields[id] = document.getElementById(id);
            inputFields[id].addEventListener('input', function () {
                validateInput(inputFields[id]);
            });
        });
        const button = document.querySelector(".Update-information-btn");
        button.addEventListener("click", function () {
            const trading_experience = document.getElementById('trading_experience').value;
            const displayed_name = document.getElementById('displayed_name').value;
            const first_name = document.getElementById('first_name').value;
            const middle_name = document.getElementById('middle_name').value;
            const last_name = document.getElementById('last_name').value;
            const birth_date = document.getElementById('birth_date').value;
            const phone_number = document.getElementById('phone').value;
            const address_line_1 = document.getElementById('address_line_1').value;
            const state = document.getElementById('state').value;
            const city = document.getElementById('city').value;
            const country_code = document.getElementById('address-country').value;
            const countryElement = document.getElementById('address-country');
            const country = countryElement.options[countryElement.selectedIndex].text;
            const zip_code = document.getElementById('zip_code').value;
            
            const itiFlagElement = document.querySelector("#phone_div .iti__flag");
            const classList = itiFlagElement.className.split(' ');
            const lastClass = classList[classList.length - 1];
            const phone_code = lastClass.substring(lastClass.length - 2);
            
            let allInputsValid = true;
            requiredInputIds.forEach(function (id) {
                const inputField = document.getElementById(id);
                if (!validateInput(inputField)) {
                    allInputsValid = false;
                }
            });
            if (!allInputsValid) {
                return;
            }
            reset();
            if (!phoneInput.value.trim()) {
                showError("Required");
                phoneInput.classList.add("is-invalid"); 
                phoneInput.focus();
                return;
            } else if (!iti.isValidNumber()) {
                const errorCode = iti.getValidationError();
                const msg = errorMap[errorCode] || "Invalid number";
                showError(msg);
                phoneInput.classList.add("is-invalid"); 
                phoneInput.focus();
                return;
            }
            let formData = new FormData();

            formData.append('trading_experience', trading_experience);
            formData.append('displayed_name', displayed_name);
            formData.append('first_name', first_name);
            formData.append('middle_name', middle_name);
            formData.append('last_name', last_name);
            formData.append('birth_date', birth_date);
            formData.append('phone_code', phone_code);
            formData.append('phone_number', phone_number);
            formData.append('address_line_1', address_line_1);
            formData.append('state', state);
            formData.append('city', city);
            formData.append('country_code', country_code);
            formData.append('country', country);
            formData.append('zip_code', zip_code);
            fetch('/user_information_update', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log(data);
                if (data == 0) {
                    alert('Your Information is Updated.');
                    window.location.reload();
                }
            })
            .catch(error => {
                alert('Something Went Wrong. Please Try Again Later');
            });
        });
    });

</script>