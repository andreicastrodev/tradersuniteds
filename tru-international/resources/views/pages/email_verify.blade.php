@extends('header.subpage')
@section('additional-head-content')
    <meta name="robots" content="noindex,follow" />
@endsection 

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .Be-a-TRU-btn {
            border-radius: 64px;
            background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
            display: inline-flex;
            padding: 13px 68px;
            justify-content: center;
            align-items: center;
            gap: 12px;
            color: #FFF;
            text-align: center;
            font-size: 15px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            text-decoration: none;
            cursor: pointer;
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
        }
        .row {
            margin: 0;
        }
        .main {
            background-color: #F7F7F7;
            margin-bottom: 50px;
            transition: background-color 0.5s;
            border-radius: 0 0 48px 48px ;
            overflow: hidden;
        }
        body {
            font-style: normal;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        };
        .maintenance-landing-section {
            position: relative;
            border-radius: 0px 0px 48px 48px;
            background: #fff;
            overflow: hidden;
        }
        .maintenance-landing-section-container {
            max-width: 1000px;
            height: 106vh;
            padding-top: 120px;
        }
        .maintenance-landing-section-second-content {
            flex-direction: column;
        }
        .maintenance-landing-section-second-text {
            color: #414141;
            font-size: 28px;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .maintenance-landing-section-second-title {
            color: #414141;
            font-size: 72px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            margin-bottom: 24px;
        }
        .maintenance-landing-section-second-title span {
            color: #1681C2;
        }
        .maintenance-landing-section-second-sign-up-text {
            color: #414141;
            font-size: 15px;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .email-success {
            margin-bottom: 36px;
        }
        .email-div {
            margin-bottom: 120px;
            margin-top: 39px;
            max-width: 600px;
            display: flex;
            width: 100%;
            height: 60px;
            border-radius: 16px;
            border: 2px solid #D9D9D9;
        }
        .email-div img {
            width: 32px;
            height: 24px;
            margin-left: 16px;
        }
        .email-input {
            width: 100%;
            color: var(--navy-grey, #414141);
            font-size: 15px;
            font-style: normal;
            font-weight: 300;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            box-shadow: none !important;
            border: none !important;
            background-color: #fff !important;
        }
        .line-2 {
            display: none;
        }
        .btn-notify {
            color:  #FFF;
            font-size: 15px;
            font-style: normal;
            font-weight: 700;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            width: 150px;
            height: 40px;
            border-radius: 8px;
            background: #E7AA2E !important;
            margin-left: 16px;
            margin-right: 16px;
            text-align: center;
        }
        .btn-notify:hover {
            background: #E7AA2E;
        }
        .btn-notify:focus {
            background: #E7AA2E;
        }
        .maintenance-landing-section-first-div  {
            padding: 24px;
        }
        .maintenance-landing-section-first-content-img {
            margin-bottom: 24px;
        }
        .maintenance-landing-section-first-content-img object {
            width: 400px;
        }
        .button-login {
            padding: 12.5px 30px;
            border: 0;
            border-radius: 100px;
            background-color: #1368a6;
            color: #ffffff !important;
            font-weight: Bold;
            transition: all 0.5s;
            -webkit-transition: all 0.5s;
            text-decoration: none;
        }
        .button-login:hover {
            background-color: #1368a6;
            box-shadow: 0 0 20px #6fc5ff50;
            transform: scale(1.05);
        }
        .button-login:active {
            background-color: #3d94cf;
            transition: all 0.25s;
            -webkit-transition: all 0.25s;
            box-shadow: none;
            transform: scale(0.98);
        }
        @media (max-width: 1024px) {
            .main {
                border-radius: 0 0 24px 24px ;
            }
        }
        @media (max-width: 768px) {
            .maintenance-landing-section-second-title {
                font-size: 48px ;
            }
        }
        @media (max-width: 500px) {
            .maintenance-landing-section-second-title {
                font-size: 28px ;
            }
            .maintenance-landing-section-first-content-img object {
                width: 100%;
            }
        }
    </style>

    <div class="main">
        <section id="maintenance-landing-section" class="maintenance-landing-section">
            <div class="maintenance-landing-section-container row mx-auto">
                <div class="maintenance-landing-section-first-div m-auto">
                    <div class="maintenance-landing-section-first-content d-flex">
                        <div class="m-auto">
                            <div class="maintenance-landing-section-second-title text-center">Congratulations</div>
                            <div class="maintenance-landing-section-first-content-img d-flex">
                                <object class="mx-auto" data="{{ asset ('assets/images/maintenance-images/Image.webp') }}"> </object>
                            </div>
                        </div>
                    </div>
                    <div class="maintenance-landing-section-second-content d-flex mb-5">
                        <div class="maintenance-landing-section-second-text mx-auto"></div>
                        <div class="maintenance-landing-section-second-sign-up-text line-1 mx-auto text-center">Your email address has been successfully verified. You can now proceed to the login page to access your account and explore our platform further.</div>
                        <a href="/login" class="button-login mx-auto mt-3 d-flex">Continue</a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        const currentUrl = window.location.href;
        const urlParts = currentUrl.split('/');
        const Token = urlParts[urlParts.length - 1];
        document.addEventListener("DOMContentLoaded", () => {
            handleVerifiedData();
        })
        function handleVerifiedData() {
            fetch('/api/verified-email', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    Token: Token
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.result == 0) {
                    alert('Your Email Address is Successfully Verified!');
                } else if(data == 2){
                    alert('Your Email Address is Already Verified!');
                }
            })
            .catch(error => {
                alert('Failed to Verify Email Address.');
                window.location.href = "/login";
            });
        }
    </script>

@endsection