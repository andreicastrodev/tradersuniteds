 
<?php $__env->startSection('additional-head-content'); ?>

<style>
    .toolbarElement {
        display: none !important;
    }
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .Be-a-TRU-btn {
        border-radius: 64px;
        background: linear-gradient(90deg, #ffc400 -1.92%, #f17727 63.45%);
        display: inline-flex;
        padding: 13px 68px;
        justify-content: center;
        align-items: center;
        gap: 12px;
        color: #fff;
        text-align: center;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-decoration: none;
        cursor: pointer;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .row {
        margin: 0;
    }
    body {
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-landing-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        background: linear-gradient(180deg, #1681C2 21.02%, #E7AA2D 111.23%);
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .alliance-landing-section-container {
        max-width: 1200px;
        height: 100%;
    }
    .alliance-landing-section-first-div {
        margin: auto;
        padding-top: 88px;
        padding-bottom: 32px;
    }
    .alliance-landing-section-first-content-txt {
        flex-direction: column;
    }
    .alliance-landing-section-first-content-title {
        color: #fff;
        font-size: 56px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    @media (max-width: 991px){
        .alliance-landing-section-first-content-txt {
            margin: auto;
        }
        .alliance-landing-section-first-content-description {
            text-align: center;
        }
    }
    @media (max-width: 767px) {
        .alliance-landing-section-first-content-title {
            font-size: 48;
            text-align: center;
            width: 250px;
        }
        .alliance-landing-section-first-content-description {
            font-size: 18px !important;
        }
    }
    .alliance-landing-section-first-content-description {
        color: rgb(255 255 255 / 0.7);
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-landing-section-first-content-img img {
        max-height: 330px;
    }
    .el-second-section {
        position: relative;
        background-color: #FFF;
    }
    .el-second-section-container {
        max-width: 1400px;
        display: flex;
    }
    .highlight-div-content {
        position: sticky;
        top: 100px;
        padding-bottom: 18px;
    }
    .content-div-main {
        overflow-y: scroll;
    }
    .send-message-title {
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
</style>

<?php $__env->stopSection(); ?> 
<?php $__env->startSection('content'); ?> 
    <div style="background: #fff;padding-bottom: 24px;">
        <section id="alliance-landing-section" class="alliance-landing-section">
            <div class="alliance-landing-section-container row mx-auto">
                <div class="alliance-landing-section-first-div row">
                    <div class="alliance-landing-section-first-content d-flex col-12">
                        <div class="my-auto alliance-landing-section-first-content-txt d-flex">
                            <h1 class="alliance-landing-section-first-content-title mt-3">Connect with us</h1>
                            <h2 class="alliance-landing-section-first-content-description mb-5">Let us know how we can help.</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <style>
        .sent-message-label {
            color: #8D8D8D;
            font-size: 14px;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
        }
        .sent-message-input {
            border: none;
            border-bottom: 1px solid #8D8D8D;
            border-radius: 0px !important;
        }
        .sent-message-check-label {
            font-style: normal;
            font-weight: 600;
            line-height: normal;
        }
        .sent-message-btn {
            border-radius: 5px;
            background: #E7AA2D !important;
            box-shadow: 0px 0px 14px 0px rgba(0, 0, 0, 0.12);
            color: #FFF !important;
            text-align: center;
            font-size: 16px;
            font-style: normal;
            font-weight: 500;
            line-height: normal;
            padding: 15px 48px;
            margin: auto;
        }   
        .contact-div {
            padding: 24px 38px;
            border-radius: 14px;
            background: #FFF;
            box-shadow: 0px 0px 60px 30px rgba(0, 0, 0, 0.03);
            margin-bottom: 48px;
        }
        .contact-content {
            margin-top: 24px;
        }
        .contact-info-title {
            color: #E7AA2D;
            font-size: 18px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
        }
        .contact-info-description {
            color: #000;
            font-size: 18px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
        }
        .contact-info-description a {
            color: #1681C2;
        }
        .send-location-div {
            margin-bottom: 48px;
        }
        .send-location-div-2 {
            margin-bottom: 18px;
        }
        .send-location-title {
            font-size: 56px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            max-width: 476px;
        }
        .send-location-description {
            color: var(--black, #131313);
            font-size: 20px;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
            max-width: 225px;
            margin-bottom: 24px;
        }
        .form-control.is-invalid:focus, .was-validated .form-control:invalid:focus {
            box-shadow: none;
        }
        .zsiq-float {
            display: block;
        }
        @media (min-width: 992px) {
            .zsiq-float {
                display: none;
            }
        }
        .form-control:focus {
            border-color: #000;
            box-shadow: none;
        }
        @media (max-width: 767px) {
            .send-location-title {
                font-size: 48px ;
                text-align: center;
                margin: auto;
            }
            .send-location-description {
                text-align: center;
                margin: 24px auto;
            }
            .alliance-second-section-first-content {
                display: none !important;
            }
        }

        @media (max-width: 574px) {
            .contact-div {
                padding: 24px !important;
            }
        }
    </style>
    
    <section id="el-second-section" class="el-second-section">
        <div class="el-second-section-container w-100 mx-auto">
            <div class="el-second-section-first-div w-100 mx-auto row mt-3">
                <div class="col-12 col-lg-6" style="padding: 24px;">
                    <div class="contact-div">
                        <h2 class="text-center send-message-title">Send us a Message</h2>
                        <div>
                            <div class="row">
                                <div class="col-12 col-sm-6 mb-3">
                                    <label for="first_name" class="form-label sent-message-label">First Name:</label>
                                    <input id="first_name" type="text" class="form-control sent-message-input" placeholder="Joe" aria-label="First name">
                                </div>
                                <div class="col-12 col-sm-6 mb-3">
                                    <label for="inputEmail4" class="form-label sent-message-label">Last Name:</label>
                                    <input id="last_name" type="text" class="form-control sent-message-input" placeholder="Doe" aria-label="Last name">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-sm-6 mb-3">
                                    <label for="inputEmail4" class="form-label sent-message-label">Email:</label>
                                    <input id="email" type="text" class="form-control sent-message-input" placeholder="email@company.com" aria-label="First name">
                                </div>
                                <div class="col-12 col-sm-6 mb-3">
                                    <label for="inputEmail4" class="form-label sent-message-label">Phone:</label>
                                    <input id="phone" type="text" class="form-control sent-message-input" placeholder="+63 905 486 9320" aria-label="Last name">
                                </div>
                            </div>
                            <div class="row">
                                <label for="inputEmail4" class="form-label sent-message-label">Select Subject:</label>
                                <div class="col-12 mb-3">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="subject" id="inlineRadio1" value="1" checked>
                                        <label class="form-check-label sent-message-check-label" for="inlineRadio1">Membership</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="subject" id="inlineRadio2" value="2">
                                        <label class="form-check-label sent-message-check-label" for="inlineRadio2">Dispute Resolution Service</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input " type="radio" name="subject" id="inlineRadio3" value="3">
                                        <label class="form-check-label sent-message-check-label" for="inlineRadio3">General Inquiry</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="inputEmail4" class="form-label sent-message-label">Message:</label>
                                    <input id="message" type="text" class="form-control sent-message-input" placeholder="Write your message.." aria-label="First name">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 d-flex ">
                                    <button id="submitButton" class="btn sent-message-btn" onclick="submitForm()">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="send-message-div">
                        <h2 class="text-center send-message-title">
                            Contact Information
                        </h2>
                        <div class="contact-div mt-3">
                            <div class="contact-content">
                                <h3 class="contact-info-title text-center mb-2">Support Email:</h3>
                                <div class="contact-info-description text-center"> <a href="mailto:support@tradersunited.org">support@tradersunited.org</a></div>
                            </div>
                            <div class="contact-content">
                                <h3 class="contact-info-title text-center mb-2">Data Protection Officer:</h3>
                                <div class="contact-info-description text-center"> <a href="mailto:dpo@tradersunited.org">dpo@tradersunited.org</a></div>
                            </div>
                            <div class="contact-content">
                                <div class="contact-info-title text-center mb-2">Social Media:</div>
                                <div class=" d-flex gap-4 justify-content-center">
                                    <div class="contact-info-description text-center"> 
                                        <a href="https://www.facebook.com/TradersUnitedOrg" target="_blank" style="cursor: pointer;">
                                            <img class="mx-auto mb-2" loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/contact-img/facebook_logo.png')); ?>?v=1.0.1" width="30"/>
                                        </a>
                                    </div>
                                    <div class="contact-info-description text-center"> 
                                        <a href="https://www.instagram.com/tradersunitedorg" target="_blank" style="cursor: pointer;">
                                            <img class="mx-auto mb-2" loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/contact-img/instagram_logo.png')); ?>?v=1.0.1" width="30"/>
                                        </a>
                                    </div>
                                    <div class="contact-info-description text-center">
                                        <a href="https://www.linkedin.com/company/tradersunitedorg" target="_blank" style="cursor: pointer;">
                                            <img class="mx-auto mb-2" loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/contact-img/linken_logo.png')); ?>?v=1.0.1" width="30"/>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="send-location-div">
                        <h2 class="send-location-title mb-2">
                            Corporate Headquarters
                        </h2>
                        <p class="send-location-description">
                        7500A Beach Road #09-324 The Plaza SINGAPORE 199591
                        </p>
                        <div>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15955.167162404065!2d103.860815!3d1.299739!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da19b1c7ff1ef5%3A0xd6bbfc39eaed8804!2sThe%20Plaza!5e0!3m2!1sen!2sph!4v1733978589934!5m2!1sen!2sph" height="350" style="width: 100%;border:0;border-radius: 32px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    <div class="send-location-div-2">
                        <h2 class="send-location-title mb-2">
                            Africa Office
                            </h2>
                        <p class="send-location-description">
                        Plot 55509, Segodi Park, Phakalane, Gaborone, BOTSWANA
                        </p>
                        <div>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14515.738242205212!2d25.974620733467855!3d-24.556923397715863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1ebb42fd87353d49%3A0x68764d3f398a5b3f!2sSegodi%20Park%2C%20Gaborone%2C%20Botswana!5e0!3m2!1sen!2sph!4v1733819906189!5m2!1sen!2sph" height="350" style="width: 100%;border:0;border-radius: 32px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
                <div class="highlight-div d-none d-md-block col-12 col-lg-6">
                    <div class="highlight-div-content ps-5">
                        <div class="alliance-second-section-first-content-img-3 d-flex" style="margin-top: -225px;">
                            <div style="top:0;position: relative;height: 600px;width: 85%" id="zsiq_chat_wrap" class="chat-iframe-wrap zsiq-medium-size">
                                 <span class="seasonal-cw-bg"></span>    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .alliance-second-section {
            background: #fff;
            border-radius: 0 0 48px 48px;
            padding-bottom: 48px;
            margin-bottom: 50px;
        }
        .alliance-second-section-container {
            max-width: 1400px;
            height: 100%;
        }
        .alliance-second-section-first-div {
            border-radius: 48px;
        }
        .alliance-second-section-first-content-title {
            color: #000;
            font-size: 56px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .alliance-second-section-first-content-description {
            color: rgb(13 18 22 / 0.7);
            font-size: 16px;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .alliance-second-section-first-content-img-3 {
            position: relative;
        }
        .alliance-second-section-first-content-img-2 {
            position: relative;
            display: none;
            margin-bottom: 24px;
        }
        .alliance-second-section-first-message-1 {
            position: absolute;
            right: -50px;
            bottom: 10px;
        }
        .alliance-second-section-first-message-2 {
            position: absolute;
            right: -50px;
            bottom: 120px;
        }
        .alliance-second-section-first-message-3 {
            position: absolute;
            right: -50px;
            bottom: 215px;
        }
        .btn-content-login {
            display: flex;
            align-items: center;
            padding: 13px 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            color: #fff !important;
            background: linear-gradient(90deg, #1681C2 -0.62%, #E7AA2D 63.45%);
            transition: 1s;
            border-radius: 100px;
            box-shadow: 0 0 0.2em 0 #FFC400;
        }
        @media (max-width: 1024px) {
            .alliance-fourth-section-first-title {
                font-size: 42px;
            }
            .about-fifth-section-title {
                font-size: 42px;
            }
        }
        @media (max-width: 767px) {
            .alliance-second-section-first-content-img-3 {
                max-width: 425px;
            }
            .alliance-second-section-first-content-img {
                max-width: 425px;
                display: none;
            }
            .alliance-second-section-first-content-img-2 {
                position: relative;
                display: flex;
                max-width: 425px;
                margin: auto;
            } 
        }
        @media (max-width: 425px) {
            .alliance-second-section-first-div {
                /* padding: 24px !important; */
                padding-bottom: 0px !important;
            }
        }
        .btn-content-login,
        .btn-content {
            width: 210px;
        }
        div[data-id="zsalesiq"] {
            display: block;
        }
        @media (min-width: 992px) {
            div[data-id="zsalesiq"] {
                display: none;
            }
        }
        @media (max-width: 1400px) {
            .alliance-second-section-first-content-title {
                font-size: 48px;
            }
        }
        @media (max-width: 1200px) {
            .btn-content-login,
            .btn-content  {
                margin: auto;
            }
            .alliance-second-section-first-content-title {
                text-align: center;
                max-width: 450px;
                margin: auto;
            }
            .alliance-second-section-first-content-description {
                text-align: center;
            }
        }
    </style>

    <section id="alliance-second-section" class="alliance-second-section" >
        <div class="alliance-second-section-container mx-auto">
            <div class="alliance-second-section-first-div row">
                <div class="alliance-second-section-second-content d-flex col-12 col-xl-6">
                    <div class="m-auto">
                        <h2 class="alliance-second-section-first-content-title my-3">Questions to ask? Insights to share?</h2>
                        <p class="alliance-second-section-first-content-description my-3">
                            Login to your TRU Account now and connect with other TRU Members. 
                        </p>
                        <div class="d-flex">
                            <a class="btn-content-login " style="border: none;" href="/login">
                                <span class="btn-title my-auto">Login to TRU Account</span>
                            </a>
                        </div>
                        <p class="alliance-second-section-first-content-description my-3">
                            Not a TRU Member yet?
                        </p>
                        <div class="d-flex mb-3">
                            <a class="btn-content " style="border: none;" href="/register">
                                <span class="btn-title my-auto">Be a TRU Member</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="alliance-second-section-first-content d-flex col-12 col-xl-6">
                    <div class="mx-auto">
                        <div class="alliance-second-section-first-content-img-3" style="padding: 24px;">
                            <img style="width: 100%;" loading="lazy" fetchpriority="high" decoding="async" src="<?php echo e(asset('assets/images/contact-img/fifth-section-img.png')); ?>"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function checkScreenWidth() {
            const highlightDiv = document.querySelector('.highlight-div');
            if (window.innerWidth < 992) {
                highlightDiv.innerHTML = '';
            }
        }
        checkScreenWidth();
        window.addEventListener('resize', checkScreenWidth);
    </script>

    <script>
        window.$zoho = window.$zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            ready: function () {
                if (window.innerWidth > 992) {
                    $zoho.salesiq.chatwindow.visible("show");
                    $zoho.salesiq.chat.defaultdepartment("Traders United");
                }
                $zoho.salesiq.chat.logo("https://css.zohocdn.com/salesiq/RESOURCE_BUNDLES/embedcw/ASSETS_V6/images/svg/siq_bot_DDiWYKIS3DYGjSxjjm3NMlCun86jdk9o992-hdDGGonDGcZv6z0-4DW-8-Gk57FG_.svg");
            }
        };
    </script>
    <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script>

    <script>
        function submitForm () {
            const CurrentURL = window.location.href;
            const firstName = document.getElementById("first_name");
            const lastName = document.getElementById("last_name");
            const email = document.getElementById("email");
            const phone = document.getElementById("phone");
            const message = document.getElementById("message");
            const selectedSubject = document.querySelector('input[name="subject"]:checked').value;
            const submitButton = document.getElementById("submitButton");
            firstName.classList.remove("is-invalid");
            lastName.classList.remove("is-invalid");
            email.classList.remove("is-invalid");
            phone.classList.remove("is-invalid");
            message.classList.remove("is-invalid");
            let valid = true;
            if (!firstName.value.trim()) {
                firstName.classList.add("is-invalid");
                firstName.focus();
                valid = false;
            }
            if (!lastName.value.trim()) {
                lastName.classList.add("is-invalid");
                if (valid) {
                    lastName.focus();
                    valid = false;
                }
            }
            if (!email.value.trim()) {
                email.classList.add("is-invalid");
                if (valid) {
                    email.focus();
                    valid = false;
                }
            }
            if (!phone.value.trim()) {
                phone.classList.add("is-invalid");
                if (valid) {
                    phone.focus();
                    valid = false;
                }
            }
            if (!message.value.trim()) {
                message.classList.add("is-invalid");
                if (valid) {
                    message.focus();
                    valid = false;
                }
            }
            if (valid) {
                submitButton.disabled = true;
                submitButton.innerHTML = "Loading...";
                fetch("/submit-form", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>",
                    },
                    body: JSON.stringify({
                        company_name: "No Company Name",
                        first_name: firstName.value,
                        last_name: lastName.value,
                        email: email.value,
                        phone: phone.value,
                        message: message.value,
                        subject: selectedSubject,
                        tracking_link: CurrentURL,
                        social_media_account: "none"
                    }),
                })
                .then((response) => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then((data) => {
                    if (data == 0) {
                        firstName.value = "";
                        lastName.value = "";
                        email.value = "";
                        phone.value = "";
                        message.value = "";
                        document.getElementById("inlineRadio1").checked = true;

                        submitButton.innerHTML = "Message has been Sent";

                        setTimeout(() => {
                            submitButton.disabled = false;
                            submitButton.innerHTML = "Send Message";
                        }, 3000);
                    } else if (data == 1) {
                        alert("You can't use this Email, Kindly try it again with another one.");
                        email.classList.add("is-invalid");
                        email.focus();     // Set focus on the email input
                        submitButton.disabled = false;  // Enable the submit button
                        submitButton.innerHTML = "Send Message";
                    } else {
                        alert("Failed to send this Request, Kindly try it again later.");
                        submitButton.disabled = false;  // Enable the submit button
                        submitButton.innerHTML = "Send Message";
                    }
                })
                .catch((error) => {
                    console.error("There was a problem with the fetch operation:", error);
                    alert("Failed to send this Request, Kindly try it again later.");
                    submitButton.disabled = !1;
                    submitButton.innerHTML = "Send";
                });
            } else {
                submitButton.disabled = false;
                submitButton.innerHTML = "Submit";
            }
            return valid;
        }
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('additional-alliance-script'); ?>

<?php $__env->stopSection(); ?> 
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/contact.blade.php ENDPATH**/ ?>