

<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/document-images/landing-section/picture.webp')); ?>"> 
    <?php echo $__env->make('pages.components.pages.document_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?>
    <div class="main">
        <section id="document-landing-section" class="document-landing-section">
            <div class="document-landing-section-container row mx-auto">
                <div class="document-landing-section-first-div row">
                    <div class="document-landing-section-first-content d-flex col-12 col-md-6">
                        <div class="my-auto document-landing-section-first-content-txt d-flex">
                            <h1 class="document-landing-section-first-content-title my-3">
                                Organizational Documentation 
                            </h1>
                            <div class="document-landing-section-first-content-description my-3">
                                Read the fine print.
                            </div>
                            <?php if(auth()->guard()->guest()): ?>
                            <div class="email-input-section mb-3">
                                <div class="email-input-div">
                                    <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                    <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                        <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="<?php echo e(asset ('assets/images/Home-images/landing-section/spinner.webp')); ?>?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                        <div class="save-email-button-txt m-auto sign-up-input-btn-txt">Sign Up for FREE</div>
                                    </button>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="mb-3 px-2 d-flex">
                                <a class="btn-content" href="/register">
                                    <span class="btn-title my-auto">Hi <?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?>, Explore your TRU Dashboard</span>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="document-landing-section-second-content d-flex col-12 col-md-6">
                        <div class="mx-auto mt-auto">
                            <div class="document-landing-section-first-content-img">
                            <img
                                fetchpriority="high" alt="Dispute Resolution Program" decoding="async" width="350" height="287"
                                src="<?php echo e(asset ('assets/images/document-images/landing-section/picture.webp')); ?>"
                            />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="document-second-section" class="document-second-section">
            <div class="document-section-container row mx-auto">
                <div class="document-second-section-first-div row">
                    <div class="document-section-first-content-padding d-flex col-12 col-xl-6"  data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <a href="/cookie-policy" class="document-section-first-content">
                            <div class="document-section-first-content-svg-container mb-auto">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#131313"><g id="SVGRepo_bgCarrier_1" stroke-width="0"></g><g id="SVGRepo_tracerCarrier_1" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier_1"> <g id="Environment / Cookie"> <g id="Vector"> <path d="M12.1521 4.08723C12.1513 3.71959 12.1001 3.3538 12 3C16.9683 3.00545 20.9944 7.03979 21 12C21.0161 16.9625 16.9705 20.9835 12 20.9997C7.02946 21.0158 3.01615 16.963 3 12.0005C4.11168 12.2363 5.27038 11.9981 6.1499 11.2795C7.0562 10.5452 7.5789 9.43935 7.5702 8.27407C7.56959 8.01195 7.5461 7.75072 7.5 7.49268C8.51784 7.89624 9.67043 7.76409 10.5708 7.14162C11.5696 6.44537 12.161 5.3034 12.1521 4.08723Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M3.00195 7.002V7H3V7.00195L3.00195 7.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M8.00195 3.002V3H8V3.00195L8.00195 3.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M4.00195 3.002V3H4V3.00195L4.00195 3.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M10.002 17.002V17H10V17.002L10.002 17.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M15.002 15.002V15H15V15.002L15.002 15.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M11.002 12.002V12H11V12.002L11.002 12.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M16.002 10.002V10H16V10.002L16.002 10.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M3.00195 7.002V7H3V7.00195L3.00195 7.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M8.00195 3.002V3H8V3.00195L8.00195 3.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M4.00195 3.002V3H4V3.00195L4.00195 3.002Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g> </g></svg>
                            </div>
                            <div class="document-second-section-card-title my-auto">Cookie Policy</div>
                            <div class="document-second-section-card-description mt-auto">
                                We use cookies to improve the website’s performance and provide users with a smooth browsing experience. Learn what cookies we use and how we use them. 
                            </div>
                        </a>
                    </div>
                    <div class="document-section-first-content-padding d-flex col-12 col-xl-6"  data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <a href="/privacy-policy" class="document-section-first-content">
                            <div class="document-section-first-content-svg-container mb-auto">
                                <svg viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" fill="#000000"><g id="SVGRepo_bgCarrier_2" stroke-width="0"></g><g id="SVGRepo_tracerCarrier_2" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier_2"> <g fill="none" stroke="#131313" stroke-width="12"> <path stroke-linecap="round" d="M151.8 144.5a74 74 0 0 1-85.59 19.21A74 74 0 0 1 22.42 87.7a74 74 0 0 1 59.55-64.42m28.03.06a74 74 0 0 1 50.06 35.61 74 74 0 0 1 5.915 61.15"></path> <path d="M76 92h40c4.432 0 8 3.568 8 8v22c0 4.432-3.568 8-8 8H76c-4.432 0-8-3.568-8-8v-22c0-4.432 3.568-8 8-8zm4 0V77.7C80 69.029 87.163 62 96 62s16 7.029 16 15.7V92"></path> </g> </g></svg>
                            </div>
                            <div class="document-second-section-card-title my-auto">Privacy Policy</div>
                            <div class="document-second-section-card-description mt-auto">
                                We value the privacy of all our users and members. Read here to understand how TRU collects your data, what types of data we collect, and what we do with them. 
                            </div>
                        </a>
                    </div>
                    <div class="document-section-first-content-padding d-flex col-12 col-xl-6"  data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <a href="/terms-of-use" class="document-section-first-content">
                            <div class="document-section-first-content-svg-container mb-auto">
                                <svg fill="#131313" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg" stroke="#131313"><g id="SVGRepo_bgCarrier_3" stroke-width="0"></g><g id="SVGRepo_tracerCarrier_3" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier_3"><path d="M263.508 346.359c0-11.782 9.551-21.333 21.333-21.333h303.012c11.78 0 21.333 9.551 21.333 21.333s-9.553 21.333-21.333 21.333H284.841c-11.782 0-21.333-9.551-21.333-21.333zm21.333 92.937c-11.782 0-21.333 9.553-21.333 21.333 0 11.785 9.551 21.333 21.333 21.333h303.012c11.78 0 21.333-9.549 21.333-21.333 0-11.78-9.553-21.333-21.333-21.333H284.841zm-21.333 135.599c0-11.78 9.551-21.333 21.333-21.333h303.012c11.78 0 21.333 9.553 21.333 21.333 0 11.785-9.553 21.333-21.333 21.333H284.841c-11.782 0-21.333-9.549-21.333-21.333zm21.333 92.535c-11.782 0-21.333 9.553-21.333 21.333 0 11.785 9.551 21.333 21.333 21.333h303.012c11.78 0 21.333-9.549 21.333-21.333 0-11.78-9.553-21.333-21.333-21.333H284.841z"></path><path d="M325.731 43.151h15.654c1.387-.283 2.823-.432 4.294-.432s2.907.149 4.294.432H654.22c37.875 0 68.74 30.919 68.74 68.78v649.225c0 37.858-30.865 68.779-68.74 68.779H218.073c-37.873 0-68.741-30.921-68.741-68.779V212.754c0-.922.058-1.831.172-2.722.466-11.074 4.843-22.22 13.986-31.371L285.747 56.306c11.501-11.236 26.231-15.109 39.984-13.155zM193.673 208.819L315.626 86.765c.943-.899 1.808-1.238 2.577-1.366.895-.149 1.968-.049 3.028.39 1.055.437 1.833 1.1 2.312 1.78.366.52.73 1.278.803 2.512v70.051c0 .256.004.511.013.765v38.38c0 9.981-8.243 18.205-18.173 18.205H197.149c-1.328 0-2.141-.36-2.728-.777-.686-.486-1.363-1.285-1.806-2.354s-.529-2.115-.384-2.956c.124-.722.455-1.588 1.441-2.575zm173.34-123.001v3.525c.009.399.013.8.013 1.202v108.731c0 33.512-27.312 60.872-60.839 60.872L192 260.151v501.005c0 14.327 11.799 26.112 26.074 26.112h436.147c14.276 0 26.074-11.785 26.074-26.112V111.931c0-14.33-11.797-26.113-26.074-26.113H367.013z"></path><path d="M777.485 128.521c-11.785 0-21.333 9.551-21.333 21.333s9.549 21.333 21.333 21.333h28.442c14.276 0 26.074 11.783 26.074 26.113v715.254c0 14.332-11.797 26.112-26.074 26.112H369.78c-14.275 0-26.074-11.785-26.074-26.112v-28.075c0-11.78-9.551-21.333-21.333-21.333s-21.333 9.553-21.333 21.333v28.075c0 37.862 30.868 68.779 68.741 68.779h436.147c37.875 0 68.74-30.916 68.74-68.779V197.3c0-37.861-30.865-68.78-68.74-68.78h-28.442z"></path></g></svg>
                            </div>
                            <div class="document-second-section-card-title my-auto">Terms of Use</div>
                            <div class="document-second-section-card-description mt-auto">
                                Website users and TRU members are subject to TRU’s rules regarding the use of the website and other TRU resources. Read about TRU’s Terms and Conditions here. 
                            </div>
                        </a>
                    </div>
                    <div class="document-section-first-content-padding d-flex col-12 col-xl-6"  data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <a href="/disclaimer" class="document-section-first-content">
                            <div class="document-section-first-content-svg-container mb-auto">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier_4" stroke-width="0"></g><g id="SVGRepo_tracerCarrier_4" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier_4"> <path d="M12 7V13" stroke="#131313" stroke-width="1.5" stroke-linecap="round"></path> <circle cx="12" cy="16" r="1" fill="#131313"></circle> <path d="M7 3.33782C8.47087 2.48697 10.1786 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 10.1786 2.48697 8.47087 3.33782 7" stroke="#131313" stroke-width="1.5" stroke-linecap="round"></path> </g></svg>
                            </div>
                            <div class="document-second-section-card-title my-auto">Disclaimers</div>
                            <div class="document-second-section-card-description mt-auto">
                                All information provided by TRU is in good faith; however, users’ reliance on information and its entailing issues are beyond our responsibility. 
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <script>
        function saveEmail(){var email=document.getElementById("landing-email").value;document.querySelector(".sign-up-input-btn").disabled=!0;document.getElementById("landing-email").disabled=!0;document.querySelector(".spinner").style.display="block";document.querySelector(".sign-up-input-btn-txt").style.display="none";if(validateEmail(email)){fetch("/api/user-save-email",{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":"<?php echo e(csrf_token()); ?>"},body:JSON.stringify({email:email})}).then(response=>{if(!response.ok)throw new Error("Network response was not ok");return response.json()}).then(data=>{switch(data){case 0:localStorage.setItem("signupEmail",email);window.location.href="/register";break;case 1:Swal.fire({title: "Verify your Email",text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,footer: 'Can’t find us? We might be in your email spam.',confirmButtonText: 'Okay',imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>"}).then(()=>{window.location.reload()});break;case 2:Swal.fire({title:"Welcome Back!",text:"You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",footer:'Forgot your password? <a href="/forgot-password">Reset it here.</a>',confirmButtonText:"Proceed to Log-In",imageUrl:"<?php echo e(asset('assets/images/auth/register/alert_1.webp')); ?>",showCloseButton:!0}).then(result=>{if(result.value){window.location.href="/login"}else{document.getElementById("landing-email").value="";document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}});break;case 3:alert("You can't use this Email. Please provide another email.");break;default:alert("Unexpected response from the server.")}}).catch(error=>{Swal.fire({title:"Please try again",text:"Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",footer:'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',confirmButtonText:"Confirm",imageUrl:"<?php echo e(asset('assets/images/auth/error.webp')); ?>",imageAlt:"Custom image"});document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"})}else{alert("Please enter a valid email address.");document.querySelector(".sign-up-input-btn").disabled=!1;document.getElementById("landing-email").disabled=!1;document.querySelector(".spinner").style.display="none";document.querySelector(".sign-up-input-btn-txt").style.display="block"}}
        function validateEmail(email){return/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())}
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/legalDocument.blade.php ENDPATH**/ ?>