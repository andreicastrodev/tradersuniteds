
<?php $__env->startSection('additional-head-content'); ?>
    <link rel="preload" as="image" href="<?php echo e(asset ('assets/images/EP-images/education-course-page/pic.webp')); ?>">
    <?php echo $__env->make('pages.components.pages.tradegeek.course', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <style>
        .form-select{border-radius:10px;color:#131313;font-size:18px;font-style:normal;font-weight:400;line-height:24px;letter-spacing:.32px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}.form-select option[disabled].coming-soon-option{color:#F17727}.email-input-section{margin-top:24px;margin-left:auto;margin-right:auto}.email-input-div{border-radius:32px;background:#e7e7e7;display:flex;padding:6px 0 6px 10px;align-items:center;height:42px;max-width:400px;position:relative}.landing-section-email-input{box-shadow:none!important;border:none!important;color:#414141;font-size:15px!important;font-weight:600!important;background-color:#e7e7e7}.landing-section-email-input:focus{background-color:#e7e7e7}.spinner{display:none;animation:1s linear infinite spin}@media (min-width:768px){.email-input-section{margin-left:0;margin-right:auto}.rpp-landing-section-first-content-title{text-align:start}}@keyframes  spin{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}.swal2-title{padding:0 1em!important;font-weight:700}.swal2-footer,.swal2-html-container{font-weight:400}.swal2-cancel,.swal2-confirm{border:none;border-radius:64px!important;background-color:#1681c2!important;background:#1681c2;color:#fff;text-align:center;font-size:15px!important;font-weight:700;box-shadow:none}.swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){background-color:#9ad9ff!important;color:#fff}.swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){background-color:#1681c2!important;color:#fff;border:2px solid #1681c2;box-shadow:none}
    </style>
<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?>
<div class="main">
<section id="education-landing-section" class="education-landing-section">
            <div class="education-landing-section-container row mx-auto">
            <div class="education-landing-section-first-div row">
                <div class="education-landing-section-first-content d-flex col-12 col-md-6">
                    <div class="m-auto education-landing-section-first-content-txt">
                        <h1 class="education-landing-section-first-content-title my-3">
                            TradeGeek
                        </h1>
                        <h2 class="education-landing-section-first-content-description my-3">
                            Because learning is earning
                        </h2>
                        <?php if(auth()->guard()->guest()): ?>
                        <div class="email-input-section mx-auto mb-3">
                            <div class="email-input-div">
                                <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email">
                                <button class="save-email-button sign-up-input-btn Be_a_TRU d-flex" onclick="saveEmail()">
                                    <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="<?php echo e(asset ('assets/images/Home-images/landing-section/spinner.webp')); ?>?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                    <span class="save-email-button-txt m-auto sign-up-input-btn-txt">Sign Up for FREE</span>
                                </button>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="mx-auto px-2">
                            <a class="btn-content" href="/register">
                                <span class="btn-title my-auto">Hi <?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?>, Explore your TRU Dashboard</span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="education-landing-section-second-content d-flex col-12 col-md-6">
                    <div class="mx-auto mt-auto">
                        <div class="education-landing-section-first-content-img">
                            <img alt="Decoration Image" width="350" fetchpriority="high" decoding="async" src="<?php echo e(asset ('assets/images/EP-images/education-course-page/pic.webp')); ?>"/>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>

    <section id="ep-landing-section" class="ep-landing-section">
        <div class="ep-landing-section-container row mx-auto">
            <div class="ep-landing-section-first-div">
                <h2 class="ep-landing-section-title text-center">TradeGeek</h2>
                <h3 class="ep-landing-section-sub-title text-center">Because learning is <span>earning</span></h3>
                <div class="education-topic mx-auto p-5">
                    <select class="form-select form-select-lg" aria-label="Default select example" id="education-topic-selection">
                        <?php $__currentLoopData = $educationTopics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($topic->name_topic); ?>"><?php echo e($topic->name_topic); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <option class="coming-soon-option" value="" disabled>Cryptocurrency (Coming Soon..)</option>
                        <option class="coming-soon-option" value="" disabled>Commodities (Coming Soon..)</option>
                        <option class="coming-soon-option" value="" disabled>Stocks (Coming Soon..)</option>
                        <option class="coming-soon-option" value="" disabled>Indices (Coming Soon..)</option>
                    </select>
                </div>
                <div class="education-topic-div-btn w-100 d-flex">
                    <a class="btn-content mx-auto" href="/tradegeek/forex">
                        <span class="btn-title my-auto">See Course</span>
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
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/education/education.blade.php ENDPATH**/ ?>