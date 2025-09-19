@extends('header.auth')
@section('additional-head-content')
    <link rel="preload" as="image" href="{{ asset ('assets/images/auth/register/picture.webp') }}">
@endsection 
@section('content')
    @include('pages.components.pages.auth.registration_css')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="container-fluid div-content">
        <div class="row my-auto h-100">
            <div class="col-12 col-lg-6 d-flex div-first-content">
                <div class="m-auto">
                    <img class="displayed-image" src="{{ asset ('assets/images/auth/register/picture.webp') }}" width="480" height="373" alt="">
                    <h1 class="div-title my-3">
                        <span>Sign up and <br> </span> Join the Movement  
                    </h1>
                    <div class="div-description my-3">
                        Interact and learn with the community, resolve trading disputes, access educational trading resources, and gain from other membership benefits - you can start for free! 
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6  d-flex div-second-content">
                <div class="w-100 d-flex p-3">
                    <a id="go-back-button" type="button" class="ms-auto btn-Goback" onclick="goBack()">Go Back</a>
                </div>
                <div class="m-auto form-div">
                    <a href="/" class="d-flex w-100" aria-label="Home">
                        <svg class="m-auto" width="299" height="63" viewBox="0 0 299 63" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M53.1258 0H9.48286C4.24562 0 0 4.24562 0 9.48286V53.1258C0 58.363 4.24562 62.6086 9.48286 62.6086H53.1258C58.363 62.6086 62.6086 58.363 62.6086 53.1258V9.48286C62.6086 4.24562 58.363 0 53.1258 0Z" fill="#414141"/>
                            <path d="M6.80615 22.7473H17.6946V27.1893H6.80615V22.7473ZM10.5536 43.4302C9.6467 42.4463 9.19325 40.9908 9.19325 39.0638V16.3328H14.526V38.3635C14.526 38.9029 14.6378 39.3171 14.8614 39.606C14.9731 39.7518 15.1214 39.8687 15.2927 39.9459C15.464 40.0232 15.6528 40.0584 15.8421 40.0483H17.6946V44.915H14.8393C12.8891 44.9103 11.4605 44.4154 10.5536 43.4302Z" fill="#E6E7E7"/>
                            <path d="M20.4165 23.436H25.5659V44.9149H20.4165V23.436ZM31.1493 28.1502C30.6132 27.9549 30.0455 27.8604 29.475 27.8716C28.2346 27.8716 27.2727 28.2408 26.5893 28.9792C25.9059 29.7176 25.5642 30.7432 25.5642 32.0559L25.1303 27.1947C25.6722 26.0069 26.5085 24.9773 27.5598 24.2035C28.5186 23.5071 29.6741 23.1342 30.8589 23.1386C31.7254 23.1268 32.587 23.2704 33.4029 23.5625C34.1452 23.8353 34.8217 24.2616 35.3881 24.8137L32.3692 28.9741C32.032 28.6085 31.6144 28.3264 31.1493 28.1502Z" fill="#E6E7E7"/>
                            <path d="M41.7405 36.1884C41.7405 37.4583 42.0806 38.4406 42.761 39.1354C43.4414 39.8301 44.4 40.178 45.6368 40.1792C46.8725 40.1792 47.8237 39.8517 48.4903 39.1969C49.1569 38.542 49.4885 37.6012 49.485 36.3746L49.7776 40.965C49.3634 42.0789 48.641 43.0542 47.6934 43.7788C46.7205 44.5373 45.533 44.916 44.1309 44.9149C41.7835 44.9149 39.9672 44.1637 38.6822 42.6615C37.3972 41.1592 36.753 39.0363 36.7495 36.2926V23.1379H41.7405V36.1884ZM49.485 23.1379H54.4433V44.6056H49.485V23.1379Z" fill="#1681C2"/>
                            <path d="M31.9859 44.915C33.1135 44.915 34.0275 44.0009 34.0275 42.8734C34.0275 41.7458 33.1135 40.8318 31.9859 40.8318C30.8584 40.8318 29.9443 41.7458 29.9443 42.8734C29.9443 44.0009 30.8584 44.915 31.9859 44.915Z" fill="#E7AA2D"/>
                            <path d="M180.865 29.5277C180.194 27.5492 178.533 26.7366 176.131 26.7366C173.34 26.7366 171.785 28.0438 171.785 29.775C171.785 31.3648 172.775 32.2127 175.142 32.778L178.074 33.4492C181.501 34.2618 183.585 35.0037 183.585 38.2894C183.585 42.0696 180.088 43.5535 176.308 43.5535C172.315 43.5535 169.242 41.8576 168.747 38.0067H171.114C171.679 40.6918 173.835 41.575 176.308 41.575C178.887 41.575 181.077 40.5504 181.077 38.2894C181.077 36.3109 179.77 35.8163 177.65 35.3217L174.364 34.5444C171.114 33.7672 169.418 32.2834 169.418 29.7396C169.418 26.6306 172.103 24.7582 176.131 24.7582C179.805 24.7582 182.42 26.3833 183.161 29.5277H180.865Z" fill="#1681C2"/>
                            <path d="M165.946 24.7582C166.335 24.7582 166.723 24.7582 167.183 24.8288V27.0899C166.723 27.0546 166.37 27.0546 166.123 27.0546C162.343 27.0546 160.152 29.1037 159.516 32.4247V43.3061H157.008V24.9348H159.516V29.563C160.046 27.0546 162.272 24.7582 165.946 24.7582Z" fill="#1681C2"/>
                            <path d="M153.787 34.1911C153.787 34.4738 153.787 34.7564 153.752 35.0744H139.655C139.938 39.6319 142.376 41.575 145.873 41.575C148.17 41.575 149.618 41.0097 150.784 39.3492H153.151C151.632 42.3169 149.3 43.5535 145.732 43.5535C141.139 43.5535 137.182 40.5151 137.182 34.1558C137.182 27.7259 141.316 24.7582 145.661 24.7582C150.077 24.7582 153.787 27.7259 153.787 34.1911ZM139.655 33.3079H151.385C151.314 28.9624 148.982 26.7366 145.661 26.7366C142.482 26.7366 139.938 28.8211 139.655 33.3079Z" fill="#1681C2"/>
                            <path d="M125.091 24.7583C127.882 24.7583 130.249 26.1361 131.45 28.5032V18.3636H133.959V43.3063H131.45V39.4553C130.391 41.8224 128.2 43.5536 125.162 43.5536C121.099 43.5536 116.965 40.6565 116.965 34.1206C116.965 27.6553 121.134 24.7583 125.091 24.7583ZM125.515 41.4338C128.659 41.4338 131.556 39.0667 131.556 34.1206C131.556 29.0331 128.659 26.878 125.515 26.878C122.3 26.878 119.403 29.1038 119.403 34.1206C119.403 39.1727 122.3 41.4338 125.515 41.4338Z" fill="#1681C2"/>
                            <path d="M113.737 40.3738C113.737 41.3277 114.09 41.7163 115.115 41.681V43.2708C114.761 43.4121 114.479 43.4475 114.055 43.4475C112.394 43.4475 111.44 42.8115 111.44 40.8684V39.4199C110.946 40.4798 108.826 43.5535 104.304 43.5535C100.877 43.5535 98.333 41.681 98.333 38.1127C98.333 34.9684 100.382 33.3786 104.763 32.7426C106.989 32.3893 109.921 32.036 111.228 31.3295V31.0468C111.228 27.7612 109.674 26.7013 106.565 26.7013C103.597 26.7013 102.184 27.7612 101.901 29.5277H99.4989C99.8875 26.348 102.467 24.7582 106.6 24.7582C111.37 24.7582 113.737 26.5953 113.737 31.6474V40.3738ZM111.228 37.4415V32.9899C110.239 33.5552 107.625 33.9792 105.081 34.3678C101.866 34.8977 100.841 36.0283 100.841 38.0421C100.841 40.2325 102.325 41.6457 104.834 41.6457C108.826 41.6457 110.769 38.4307 111.228 37.4415Z" fill="#1681C2"/>
                            <path d="M95.9764 24.7582C96.3651 24.7582 96.7537 24.7582 97.213 24.8288V27.0899C96.7537 27.0546 96.4004 27.0546 96.1531 27.0546C92.3728 27.0546 90.1824 29.1037 89.5465 32.4247V43.3061H87.0381V24.9348H89.5465V29.563C90.0764 27.0546 92.3022 24.7582 95.9764 24.7582Z" fill="#1681C2"/>
                            <path d="M86.4426 18.5757V20.9074H78.5641V43.3063H75.9498V20.9074H68.0713V18.5757H86.4426Z" fill="#1681C2"/>
                            <path d="M288.216 25.2741C290.715 25.2741 292.494 26.6828 293.076 27.7137V19.0548H298.073V43.3133H293.076V40.5988C293.076 41.0112 291.741 43.5538 288.319 43.5538C284.999 43.5538 280.379 41.0799 280.379 34.3796C280.379 27.8167 284.965 25.2741 288.216 25.2741ZM289.311 39.4993C291.502 39.4993 293.281 37.85 293.281 34.3796C293.281 30.9435 291.502 29.3286 289.311 29.3286C287.018 29.3286 285.204 30.8405 285.204 34.3796C285.204 37.9531 287.018 39.4993 289.311 39.4993Z" fill="#414141"/>
                            <path d="M277.657 35.3055C277.657 35.6381 277.657 35.9042 277.622 36.2035H264.903C265.289 38.8642 266.725 39.9618 269.213 39.9618C271.14 39.9618 272.191 39.3631 272.716 38.3653H277.166C276.115 41.8575 273.347 43.5537 268.932 43.5537C264.798 43.5537 259.963 41.1258 259.963 34.7734C259.963 28.3211 264.763 25.86 268.967 25.86C273.487 25.86 277.657 28.3211 277.657 35.3055ZM264.938 33.2102H272.786C272.716 30.9486 271.385 29.4519 268.967 29.4519C266.725 29.4519 265.324 30.6825 264.938 33.2102Z" fill="#414141"/>
                            <path d="M256.668 39.5682C257.205 39.5682 257.814 39.4977 258.602 39.3213V43.0248C257.814 43.3422 256.596 43.5539 255.199 43.5539C251.976 43.5539 249.433 42.6721 249.433 38.2632V29.0221H246.353V25.0012H249.433V20.4159H254.662V25.0012H258.423V29.0221H254.662V37.6988C254.662 38.8275 255.164 39.5682 256.668 39.5682Z" fill="#414141"/>
                            <path d="M238.187 25.86H243.631V43.5537H238.187V25.86Z" fill="#414141"/>
                            <path d="M228.891 25.86C232.693 25.86 235.464 27.6799 235.464 33.0049V43.5537H230.277V33.2745C230.277 30.8479 228.82 29.938 226.973 29.938C224.379 29.938 223.135 32.0949 222.958 33.2071V43.5537H217.771V26.0285H222.958V29.4998C223.491 28.2866 225.48 25.86 228.891 25.86Z" fill="#414141"/>
                            <path d="M213.688 33.8786C213.688 40.0984 209.513 43.5538 203.498 43.5538C197.412 43.5538 193.272 40.0984 193.272 33.8786V19.0548H198.686V33.6713C198.686 37.265 200.49 38.9927 203.498 38.9927C206.505 38.9927 208.274 37.265 208.274 33.6713V19.0548H213.688V33.8786Z" fill="#414141"/>
                            <path d="M240.909 23.1378C242.412 23.1378 243.631 21.9191 243.631 20.4157C243.631 18.9123 242.412 17.6936 240.909 17.6936C239.405 17.6936 238.187 18.9123 238.187 20.4157C238.187 21.9191 239.405 23.1378 240.909 23.1378Z" fill="#E7AA2D"/>
                        </svg>
                    </a>
                    <div class="input-form my-3 row" id="input-form-name">
                        <div class="col-6">
                            <label for="first-name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first-name" name="first-name" aria-describedby="emailHelp" required autofocus placeholder="first name">
                        </div>

                        <div class="col-6">
                            <label for="last-name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last-name" name="last-name" aria-describedby="emailHelp" required autofocus placeholder="last name">
                        </div>
                    </div>
                    <div class="input-form my-3" id="input-form-email">
                        <label for="email" class="form-label">E-mail address</label>
                        <input type="email" class="form-control email-input" id="email" name="email" aria-describedby="emailHelp" autofocus placeholder="email@company.com" autocomplete="current-password">
                    </div>
                    <div class="input-form my-3" id="input-form-password">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-input-wrapper d-flex">
                            <input type="password" class="form-control" id="password" name="password" placeholder="*********" autocomplete="current-password">
                            <button id="togglePassword" type="button" class="toggle-password">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M10.0001 12.4645C11.3605 12.4645 12.4633 11.3617 12.4633 10.0013C12.4633 8.64091 11.3605 7.53809 10.0001 7.53809C8.63969 7.53809 7.53687 8.64091 7.53687 10.0013C7.53687 11.3617 8.63969 12.4645 10.0001 12.4645Z" fill="#9E9E9E"/>
                                    <path d="M17.7546 9.31908C15.8612 7.03105 12.995 4.82861 10 4.82861C7.00444 4.82861 4.13764 7.03259 2.24548 9.31908C1.91817 9.71443 1.91817 10.2884 2.24548 10.6837C2.72119 11.2586 3.71849 12.3683 5.05048 13.3378C8.40506 15.7799 11.5876 15.7853 14.9496 13.3378C16.2816 12.3683 17.2789 11.2586 17.7546 10.6837C18.0809 10.2891 18.0826 9.71572 17.7546 9.31908ZM10 6.55287C11.9016 6.55287 13.4486 8.09978 13.4486 10.0014C13.4486 11.903 11.9016 13.4499 10 13.4499C8.09842 13.4499 6.55151 11.903 6.55151 10.0014C6.55151 8.09978 8.09842 6.55287 10 6.55287Z" fill="#9E9E9E"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="input-form my-3" id="input-form-validation">
                        <div class="form-validation password-validation">Password must contain at least eight characters and include one uppercase and lowercase letter, special character, and number.</div>
                    </div>
                    <div class="terms my-3">By signing up, you agree to our <a href="/privacy-policy">Privacy Policy</a> and <a href="/terms-of-use">Terms of Use</a></div>
                    <div class="input-form-btn my-3">
                        <!-- <button class="btn btn-verify-email w-100" id="verify-email-btn" onclick="verifyEmail()" disabled>
                            <svg class="spinner" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                            </svg>
                            <div class="btn-text">Continue</div>
                        </button> -->
                        <button class="btn btn-login w-100" id="sign-up-btn" onclick="register()" disabled>
                            <svg class="spinner" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
                            </svg>
                            <div class="btn-text">Be a TRU member</div>
                        </button>
                    </div>
                    <div class="input-form-login-account my-3">
                        <a href="/login" class="login-account">You're Already a TRU Member?</a>
                    </div>
                </div>
            </div>
            <div class="div-description-2 my-3 mx-auto">
                Follow successful traders, share your insights and experiences, and receive advice on CommuniTrade, your dedicated channel for collaborative growth in the trading community.
            </div>
        </div>
    </div>
    <script async defer>
        document.addEventListener("DOMContentLoaded", function() {
            var email = localStorage.getItem('signupEmail');
            if (email) {
                document.getElementById('email').value = email;
            }
        });
        function checkNameInputs() {
            const firstName = document.getElementById("first-name").value;
            const lastName = document.getElementById("last-name").value;
            const firstNameInput = document.getElementById("first-name");
            const lastNameInput = document.getElementById("last-name");
            const isValidFirstName = firstName.trim() !== "";
            const isValidLastName = lastName.trim() !== "";
            if (isValidFirstName && isValidLastName) {
                firstNameInput.style.boxShadow = "0 0 0 1px #569E4C";
                lastNameInput.style.boxShadow = "0 0 0 1px #569E4C";
            } else {
                firstNameInput.style.boxShadow = "0 0 0 1px #F27927";
                lastNameInput.style.boxShadow = "0 0 0 1px #F27927";
            }
            checkVerifyButtonState();
            checkButtonState();
        }
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        function checkEmailInput() {
            const email = document.getElementById("email").value;
            const emailInput = document.getElementById("email");
            if (email.trim() !== "" && isValidEmail(email)) {
                emailInput.style.boxShadow = "0 0 0 1px #569E4C";
            } else {
                emailInput.style.boxShadow = "0 0 0 1px #F27927";
            }
            checkVerifyButtonState();
            checkButtonState();
        }
        function isValidPassword(password) {
            const lengthRegex = /.{8,}/;
            const uppercaseRegex = /[A-Z]/;
            const lowercaseRegex = /[a-z]/;
            // const specialCharRegex = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/;
            const numberRegex = /\d/;
            const hasLength = lengthRegex.test(password);
            const hasUppercase = uppercaseRegex.test(password);
            const hasLowercase = lowercaseRegex.test(password);
            // const hasSpecialChar = specialCharRegex.test(password);
            // hasSpecialChar
            const hasNumber = numberRegex.test(password);
            return hasLength && hasUppercase && hasLowercase && hasNumber;
        }
        function checkPasswordInput() {
            const password = document.getElementById("password").value;
            const passwordInput = document.getElementById("password");
            if (isValidPassword(password)) {
                passwordInput.style.boxShadow = "0 0 0 1px #569E4C";
            } else {
                passwordInput.style.boxShadow = "0 0 0 1px #F27927";
            }
            checkButtonState();
        }
        function updateValidationMessage() {
            const validationElement = document.querySelector(".password-validation");
            const password = document.getElementById("password").value;
            if (isValidPassword(password)) {
                validationElement.style.color = "#569E4C";
            } else {
                validationElement.style.color = "#F27927";
            }
        }
        function checkVerifyButtonState() {
            const firstName = document.getElementById("first-name").value;
            const lastName = document.getElementById("last-name").value;
            const email = document.getElementById("email").value;
            const verifyEmailButton = document.getElementById("verify-email-btn");
            if (firstName.trim() !== "" && lastName.trim() !== "" && isValidEmail(email)) {
                verifyEmailButton.removeAttribute("disabled");
            } else {
                verifyEmailButton.setAttribute("disabled", "true");
            }
        }
        function checkButtonState() {
            const firstName = document.getElementById("first-name").value;
            const lastName = document.getElementById("last-name").value;
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            const signUpButton = document.getElementById("sign-up-btn");
            if (firstName.trim() !== "" && lastName.trim() !== "" && isValidEmail(email) && isValidPassword(password)) {
                signUpButton.removeAttribute("disabled");
            } else {
                signUpButton.setAttribute("disabled", "true");
            }
        }
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById("password");
            const toggleButton = document.getElementById("togglePassword");
            if (passwordInput.type === "password") {
                passwordInput.type = `text`;
                toggleButton.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M15.1162 14.4076L4.88303 4.17482L4.88085 4.17232C4.82545 4.11737 4.75976 4.07387 4.68755 4.04431C4.61534 4.01474 4.53801 3.99969 4.45998 4C4.38195 4.00032 4.30475 4.01601 4.23278 4.04617C4.16081 4.07632 4.09548 4.12036 4.04053 4.17576C3.98558 4.23116 3.94209 4.29684 3.91252 4.36905C3.88295 4.44127 3.8679 4.5186 3.86822 4.59663C3.86886 4.75422 3.93208 4.90509 4.04397 5.01607L4.93991 5.91201C3.85338 6.65615 2.91815 7.59997 2.18397 8.69326C2.06408 8.87027 2 9.07915 2 9.29295C2 9.50674 2.06408 9.71562 2.18397 9.89263C4.05803 12.6664 7.02897 14.2914 9.99991 14.2711C10.9622 14.2746 11.9182 14.1144 12.8268 13.7973L14.2771 15.2476C14.3888 15.3558 14.5385 15.4158 14.694 15.4147C14.8495 15.4136 14.9984 15.3516 15.1087 15.242C15.2189 15.1323 15.2818 14.9838 15.2837 14.8283C15.2856 14.6728 15.2265 14.5228 15.119 14.4104L15.1162 14.4076ZM9.99991 12.6583C9.43703 12.658 8.88318 12.5168 8.38898 12.2474C7.89477 11.9779 7.47597 11.5889 7.17084 11.1159C6.86571 10.6429 6.68399 10.101 6.64229 9.53969C6.60058 8.97836 6.70022 8.41553 6.9321 7.90263L7.86803 8.83857C7.79265 9.19382 7.80721 9.56227 7.91041 9.91046C8.01361 10.2586 8.20218 10.5755 8.45897 10.8323C8.71576 11.0891 9.03264 11.2777 9.38083 11.3809C9.72902 11.4841 10.0975 11.4986 10.4527 11.4233L11.3887 12.3592C10.9524 12.557 10.4789 12.659 9.99991 12.6583Z" fill="#9E9E9E"/>
                <path d="M17.8159 8.69171C15.9418 5.9164 12.9709 4.2914 9.99997 4.31171C9.03764 4.30823 8.08172 4.46843 7.1731 4.78546L8.6106 6.22296C9.23437 5.94067 9.92937 5.8552 10.603 5.97792C11.2765 6.10064 11.8967 6.42573 12.3809 6.90987C12.865 7.39401 13.1901 8.0142 13.3128 8.68779C13.4355 9.36138 13.3501 10.0564 13.0678 10.6801L15.0597 12.672C16.1464 11.928 17.0817 10.9842 17.8159 9.89077C17.9357 9.71379 17.9998 9.50497 17.9998 9.29124C17.9998 9.07752 17.9357 8.86869 17.8159 8.69171Z" fill="#9E9E9E"/>
                <path d="M9.99993 7.11206C9.84775 7.11208 9.69599 7.128 9.54712 7.15956L12.1318 9.74394C12.1992 9.42641 12.1948 9.09783 12.119 8.78221C12.0431 8.46659 11.8977 8.1719 11.6934 7.91967C11.4891 7.66743 11.231 7.46402 10.938 7.3243C10.645 7.18457 10.3245 7.11206 9.99993 7.11206Z" fill="#9E9E9E"/>
                </svg>`;
            } else {
                passwordInput.type = "password";
                toggleButton.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M10.0001 12.4645C11.3605 12.4645 12.4633 11.3617 12.4633 10.0013C12.4633 8.64091 11.3605 7.53809 10.0001 7.53809C8.63969 7.53809 7.53687 8.64091 7.53687 10.0013C7.53687 11.3617 8.63969 12.4645 10.0001 12.4645Z" fill="#9E9E9E"/>
                <path d="M17.7546 9.31908C15.8612 7.03105 12.995 4.82861 10 4.82861C7.00444 4.82861 4.13764 7.03259 2.24548 9.31908C1.91817 9.71443 1.91817 10.2884 2.24548 10.6837C2.72119 11.2586 3.71849 12.3683 5.05048 13.3378C8.40506 15.7799 11.5876 15.7853 14.9496 13.3378C16.2816 12.3683 17.2789 11.2586 17.7546 10.6837C18.0809 10.2891 18.0826 9.71572 17.7546 9.31908ZM10 6.55287C11.9016 6.55287 13.4486 8.09978 13.4486 10.0014C13.4486 11.903 11.9016 13.4499 10 13.4499C8.09842 13.4499 6.55151 11.903 6.55151 10.0014C6.55151 8.09978 8.09842 6.55287 10 6.55287Z" fill="#9E9E9E"/>
                </svg>`;
            }
        }
        document.getElementById("togglePassword").addEventListener("click", togglePasswordVisibility);
        document.getElementById("email").addEventListener("input", checkEmailInput);
        document.getElementById("password").addEventListener("input", checkPasswordInput);
        document.getElementById("password").addEventListener("input", updateValidationMessage);
        document.getElementById("first-name").addEventListener("input", checkNameInputs);   
        document.getElementById("last-name").addEventListener("input", checkNameInputs);   
        function verifyEmail() {
            document.getElementById("first-name").disabled = true;
            document.getElementById("last-name").disabled = true;
            document.getElementById("email").disabled = true;
            document.querySelector('.spinner').style.display = 'block';
            document.querySelector('.btn-text').style.display = 'none';
            document.querySelector('.btn-verify-email').disabled = true;
            const email = document.getElementById("email").value;
            fetch('/api/verify-email', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    email: email
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data == 0) {
                    document.getElementById("input-form-email").style.display = 'none';
                    document.getElementById("input-form-name").style.display = 'none';
                    document.querySelector('.spinner').style.display = 'none';
                    document.querySelector('.btn-text').style.display = 'block';
                    document.querySelector('.btn-verify-email').style.display = 'none';
                    document.getElementById("input-form-password").style.display = 'block';
                    document.getElementById("input-form-validation").style.display = 'block';
                    document.querySelector('.password-validation').style.display = 'block';
                    document.querySelector('.terms').style.display = 'none';
                    document.getElementById('sign-up-btn').style.display = 'inline-flex';
                    localStorage.removeItem('signupEmail');
                } else if(data == 1) {
                    Swal.fire({
                        title: "Verify your Email",
                        text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,
                        footer: 'Can’t find us? We might be in your email spam.',
                        confirmButtonText: 'Okay',
                        imageUrl: "{{ asset ('assets/images/auth/register/alert_1.webp') }}"
                    }).then(() => {
                        localStorage.removeItem('signupEmail');
                        window.location.href = "/login";
                    });
                } else if(data == 2) {
                    Swal.fire({
                        title: "Welcome Back!",
                        text: "You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",
                        footer: 'Forgot your password? <a href="/forgot-password">Reset it here.</a>',
                        confirmButtonText: 'Proceed to Log-In',
                        imageUrl: "{{ asset ('assets/images/auth/register/alert_1.webp') }}",
                        showCloseButton: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            localStorage.removeItem('signupEmail');
                            window.location.href = "/login";
                        } else if (result.dismiss === Swal.DismissReason.close) {
                            localStorage.removeItem('signupEmail');
                            document.getElementById("first-name").disabled = false;
                            document.getElementById("last-name").disabled = false;
                            document.getElementById("email").disabled = false;
                            document.querySelector('.spinner').style.display = 'none';
                            document.querySelector('.btn-text').style.display = 'block';
                            document.querySelector('.btn-verify-email').disabled = false;
                        }
                    });
                } else if(data == 3) {
                    alert("You can't use this Email. Please Provide another email.");
                    localStorage.removeItem('signupEmail');
                    document.getElementById("first-name").disabled = false;
                    document.getElementById("last-name").disabled = false;
                    document.getElementById("email").disabled = false;
                    document.querySelector('.spinner').style.display = 'none';
                    document.querySelector('.btn-text').style.display = 'block';
                    document.querySelector('.btn-verify-email').disabled = false;
                }
            })
            .catch(error => {
                Swal.fire({
                    title: "Please try again",
                    text: "Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",
                    footer: 'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',
                    confirmButtonText: 'Confirm',
                    imageUrl: "{{ asset ('assets/images/auth/error.webp') }}",
                    imageAlt: "Custom image"
                });
                document.getElementById("first-name").disabled = false;
                document.getElementById("last-name").disabled = false;
                document.getElementById("email").disabled = false;
                document.querySelector('.spinner').style.display = 'none';
                document.querySelector('.btn-text').style.display = 'block';
                document.querySelector('.btn-verify-email').disabled = false;
            });
        }
        function register() {
            document.querySelector('.btn-login').disabled = true;
            document.getElementById("password").disabled = true;
            document.querySelector('.spinner').style.display = 'block';
            document.querySelector('.btn-text').style.display = 'none';
            const first_name = document.getElementById("first-name").value;
            const last_name = document.getElementById("last-name").value;
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    first_name: first_name,
                    last_name: last_name,
                    email: email,
                    password: password
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data == 0) {
                    Swal.fire({
                        title: "Verify your Email",
                        text: `We've sent an email to ${email}! Confirm your email address to complete TRU registration.`,
                        footer: 'Can’t find us? We might be in your email spam.',
                        imageUrl: "{{ asset ('assets/images/auth/register/alert_0.webp') }}",
                        confirmButtonText: 'Okay'
                    }).then(() => {
                        window.location.href = "/login";
                    });
                } else if(data == 1) {
                    Swal.fire({
                        title: "Verify your Email",
                        text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,
                        footer: 'Can’t find us? We might be in your email spam.',
                        confirmButtonText: 'Okay',
                        imageUrl: "{{ asset ('assets/images/auth/register/alert_1.webp') }}",
                    }).then(() => {
                        window.location.reload();
                    });
                    document.querySelector('.first-name').disabled = true;
                    document.querySelector('.last-name').disabled = true;
                    document.getElementById("password").disabled = false;
                    document.querySelector('.spinner').style.display = 'none';
                    document.querySelector('.btn-text').style.display = 'block';
                    document.querySelector('.btn-login').disabled = false;
                } else if(data == 2) {
                    Swal.fire({
                        title: "Welcome Back!",
                        text: "You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",
                        footer: 'Forgot your password? <a href="/forgot-password">Reset it here.</a>',
                        confirmButtonText: 'Proceed to Log-In',
                        imageUrl: "{{ asset ('assets/images/auth/register/alert_1.webp') }}",
                        showCloseButton: true
                    }).then((result) => {
                        if (result.value) {
                            window.location.href = "/login";
                        } else {
                            window.location.reload();
                        }
                    })
                }
            })
            .catch(error => {
                document.querySelector('.btn-login').disabled = true;
                document.getElementById("password").disabled = true;
                document.querySelector('.spinner').style.display = 'block';
                document.querySelector('.btn-text').style.display = 'none';
                Swal.fire({
                    title: "Please try again",
                    text: "Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",
                    footer: 'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',
                    confirmButtonText: 'Confirm',
                    imageUrl: "{{ asset ('assets/images/auth/error.webp') }}",
                    imageAlt: "Custom image"
                }).then(() => {
                    window.location.reload();
                });
            });
        }
    </script>
@endsection