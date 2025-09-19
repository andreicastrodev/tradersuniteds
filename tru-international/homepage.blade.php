@extends('header.header')

@section('content')



<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/index.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/landing-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/second-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/third-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/fourth-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/fifth-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/sixth-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/seventh-section.css') }}">
<link rel="stylesheet" href="{{ asset ('assets/css/Homepage/eigth-section.css') }}">



<div class="preloader" id="preloader">
    <div class="preloader-content m-auto">
        <img src="{{ asset ('assets/images/pre-loader-logo.png') }}" alt="" class="m-auto"/>
        <div class="preloader-content-text m-auto"></div>
    </div>
</div>

<div class="main">
        <!-- Section for Landing  Page Start -->
        <section id="landing-section" class="landing-section">
            <!-- Background  Images -->
            <div class="landing-img-background m-auto" >
                <img src="{{ asset ('assets/images/Home-images/hero_image_left.png') }}" alt="" class=" background-img-left" data-aos="fade-right" data-aos-offset="500" data-aos-easing="ease-in-sine" data-aos-duration="1000"/>
                <img src="{{ asset ('assets/images/Home-images/hero_image_right.png') }}" alt="" class="background-img-right" data-aos="fade-left" data-aos-offset="500"data-aos-easing="ease-in-sine" data-aos-duration="1000"/>
            </div>

            <!-- Landing Text Division -->
            <div class="lading-section-text-div mx-auto d-flex" data-aos="zoom-in-up" data-aos-duration="500">
                <div class="h4 landing-title text-center">The <span>world’s first</span> <br>independent community-based protection provider for traders</div>
                <div class="h7 landing-sub-title text-center">Solidified network of <span>undeceivable traders.</span></div>
                <button type="button" class="btn btn-get-started text-center mx-auto" data-aos="zoom-in" data-aos-duration="1000">Be a TRU member</button>
            </div>

            <!-- Landing Card Division -->
            <div class="lading-section-card-div mx-auto d-flex container-fluid" style="max-width: 1400px" >
                <!-- Card Section Title -->
                <div class="h6 landing-card-title text-center text-white"data-aos="zoom-in-up" data-aos-duration="500">Experience unbiased resources in the Financial Markets</div>
                <!-- Card Row -->
                <div class="card-div row" style="margin-top: 48px;margin-bottom: 52px;">
                    <!-- First Card -->
                    <div class="col-4 px-3" data-aos="flip-right" data-aos-duration="1000">
                        <div class="landing-card" style="min-height: 490px;border-radius: 48px;border: 2px solid #9AD9FF;background: #1681C2;background-image: url({{ asset ('assets/images/Home-images/card-1.png') }});display: flex;mix-blend-mode: plus-darker;">
                            <div class="m-auto">
                                <div class="landing-card-title text-white text-center mx-auto my-5" style="max-width: 334px;">CommuniTrade</div>
                                <div class="landing-card-description text-white text-center" style="max-width: 366px;">Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have
                                    a guarantee to navigate your trading career confidently.</div>
                            </div>
                        </div>
                    </div>
                    <!-- Second Card -->
                    <div class="col-4 px-3" data-aos="flip-up" data-aos-duration="1000">
                        <div class="landing-card" style="min-height: 490px;border-radius: 48px;border: 2px solid #E7AA2D;background: #817B0D;background-image: url({{ asset ('assets/images/Home-images/card-2.png') }});display: flex;mix-blend-mode: plus-darker;">
                            <div class="m-auto">
                                <div class="landing-card-title text-white text-center mx-auto my-5" style="max-width: 334px;">CommuniTrade</div>
                                <div class="landing-card-description text-white text-center" style="max-width: 366px;">Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have
                                    a guarantee to navigate your trading career confidently.</div>
                            </div>
                        </div>
                    </div>
                    <!-- Third Card -->
                    <div class="col-4 px-3" data-aos="flip-left" data-aos-duration="1000">
                        <div class="landing-card" style="min-height: 490px;border-radius: 48px;border: 2px solid #8ECB86;background: #569E4C;background-image: url({{ asset ('assets/images/Home-images/card-3.png') }});display: flex;mix-blend-mode: plus-darker;">
                            <div class="m-auto" style="max-width: 339px;">
                                
                                <div class="landing-card-title text-white text-center mx-auto my-4" style="max-width: 334px;;">Profit-Sharing Program</div>
                                <div class="landing-card-description text-white text-center" style="max-width: 366px;">Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have
                                    a guarantee to navigate your trading career confidently.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Card Row -->
                <div class="card-div-2 justify-content-center" style="margin-top: 48px;margin-bottom: 52px;">
                    <!-- First Card -->
                    <div class="">
                        <div class="landing-card-sm-1">
                            <div>
                                <div class="landing-card-sm-title text-center">CommuniTrade</div>
                                <div class="landing-card-sm-content text-center">Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have a guarantee to navigate your trading career confidently.</div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="landing-card-sm-2">
                            <div>
                                <div class="landing-card-sm-title text-center">Risk Protection Program</div>
                                <div class="landing-card-sm-content text-center">Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have a guarantee to navigate your trading career confidently.</div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="landing-card-sm-3">
                            <div>
                                <div class="landing-card-sm-title text-center">CommuniTrade</div>
                                <div class="landing-card-sm-content text-center">Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have a guarantee to navigate your trading career confidently.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="second-section" class="second-section" data-color="" >
            <!-- Second Section Container -->
            <div  class="second-section-content-container container-fluid" >
                <!-- Second Section Division -->
                <div class="row second-section-div px-3">
                    <!-- First Content-->
                    <div class="section-section-content col-2 px-2" data-aos="fade-down" data-aos-duration="3000">
                        <!-- <div class="second-section-title text-center">80M+</div> -->
                        <div class="second-section-title text-center" data-count="80000000">0</div>
                        <div class="second-section-description text-center">Traders <br> Worldwide</div> 
                    </div>
                    <!-- Second Content-->
                    <div class="section-section-content col-2 px-2" data-aos="fade-down" data-aos-delay="200" data-aos-duration="3000">
                        <!-- <div class="second-section-title text-center">60k+</div> -->
                        <div class="second-section-title text-center" data-count="60000">0</div>
                        <div class="second-section-description text-center">Online <br> Brokers</div>
                    </div>
                    <!-- Third Content-->
                    <div class="section-section-content col-2 px-2" data-aos="fade-down" data-aos-delay="400" data-aos-duration="3000">
                        <!-- <div class="second-section-title text-center">170</div> -->
                        <div class="second-section-title text-center" data-count="170">0</div>
                        <div class="second-section-description text-center">Countries</div>
                    </div>
                    <!-- Forth Content-->
                    <div class="section-section-content col-2 px-2" data-aos="fade-down" data-aos-delay="600" data-aos-duration="3000">
                        <!-- <div class="second-section-title text-center">5</div> -->
                        <div class="second-section-title text-center" data-count="5">0</div>
                        <div class="second-section-description text-center">Continents</div>
                    </div>
                    <!-- Fifth Content-->
                    <div class="section-section-content col-2 px-2" data-aos="fade-down" data-aos-delay="800" data-aos-duration="3000">
                        <!-- <div class="second-section-title text-center">1</div> -->
                        <div class="second-section-title text-center" data-count="1">0</div>
                        <div class="second-section-description text-center">TradersUnited</div>
                    </div>
                </div>
            </div>
            <!-- Second Section Ads Division -->
            <div class="second-section-advertisment-container container-fluid mx-auto" data-aos="fade-up" data-aos-duration="500"></div>
        </section>
        <!-- Second Section End -->     

        <!-- Third Section Start -->
        <section id="third-section" class="third-section" data-color="#9AD9FF" >

            <div class="second-img-background" style="min-width: 1920px;position: absolute;left:50%;
                transform: translate(-50%,-50%);">
                        <div class="third-section-ads-1" data-aos="fade-right" data-aos-duration="500"></div>
                        <div class="third-section-ads-2" data-aos="fade-left" data-aos-duration="500"></div>
                </div>

            <style>

                .third-section-ads-1 {
                    position: absolute;
                    top: 138px;
                    left: 56px;
                    width: 120px;
                    height: 600px;
                    flex-shrink: 0;
                    background: #858585;
                }

                .third-section-ads-2 {
                    position: absolute;
                    top: 138px;
                    right: 56px;
                    width: 120px;
                    height: 600px;
                    flex-shrink: 0;
                    background: #858585;
                }
            </style>


            <div class="container-fluid mx-auto">

                <div class="third-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="third-section-first-div row" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <div class="third-section-first-content d-flex col-12 col-xl-6" data-aos="fade-down" data-aos-duration="500">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-title">
                                        <span>Protect</span> <br> your trading <br> account.
                                    </div>
                                    <div class="third-section-first-content-description">
                                        Get up to 100% coverage of your trading losses through the Risk Protection Plan. Reassure to experience fair trading practices and have a guarantee to navigate your trading career confidently.
                                    </div>
                                </div>
                            </div>
                            <div class="third-section-second-content d-flex col-12 col-xl-6"  data-aos="fade-down" data-aos-duration="500">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/Third-section/card-1.png') }}" alt="" style="width: 100%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-xl-6">
                        <div class="third-section-second-div row " data-aos="fade-up-right" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <div class="third-section-second-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/Third-section/card-2.png') }}" alt="" style="width: 100%;" data-aos="flip-up" data-aos-duration="500">
                                    </div>
                                </div>
                            </div>
                            <div class="third-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-title-2" data-aos="flip-left" data-aos-duration="500">
                                        <span>Engage</span> <br> to succeed.
                                    </div>
                                    <div class="third-section-first-content-description-2" data-aos="flip-down" data-aos-duration="500">
                                        Follow successful traders, share your insights and experiences, and receive advice on CommuniTrade, your dedicated channel for collaborative growth in the trading community.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="padding-gap col-12 col-xl-6">
                        <div class="third-section-third-div-3 row " data-aos="fade-up-left" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <div class="third-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-title-3"  data-aos="flip-right" data-aos-duration="500">
                                        <span>Earn while</span>  <br> you’re at it.
                                    </div>
                
                                    <div class="third-section-first-content-description-3"  data-aos="flip-up" data-aos-duration="500">
                                        Follow successful traders, share your insights and experiences, and receive advice on CommuniTrade, your dedicated channel for collaborative growth in the trading community.
                                    </div>
                                </div>
                            </div>
                            <div class="third-section-second-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/Third-section/card-3.png') }}" alt="" style="width: 100%;" data-aos="flip-down" data-aos-duration="500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Third Section End -->
                        
        <!-- Fourth Section Start -->
        <section id="fourth-section" class="fourth-section" data-color="#FFCA5D" >
            <div class="container-fluid">
                <div class="fourth-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="fourth-section-first-div row" data-aos="zoom-in" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
                            <div class="fourth-section-first-content d-flex col-12 col-xl-6" data-aos="flip-down" data-aos-duration="1000">
                                <div class="m-auto">  
                                    <div class="fourth-section-first-content-title">
                                        The first <br> community <span>- <br> TradersUnited</span>
                                    </div>
                                    <div class="fourth-section-first-content-description">
                                        is a commitment to a transformative trading experience where every member is empowered to succeed.
                                    </div>
                                </div>
                            </div>
                            <div class="fourth-section-second-content d-flex col-12 col-xl-6" data-aos="flip-down" data-aos-duration="1000"> 
                                <div class="m-auto">  
                                    <div class="fourth-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/fourth-section/card-1.png') }}" alt="" style="width: 100%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="padding-gap col-12 col-xl-6">
                        <div class="fourth-section-second-div row" data-aos="fade-left" data-aos-duration="500" data-aos-anchor-placement="top-bottom" data-aos-offset="26">
                            <div class="fourth-section-second-content d-flex col-12" data-aos="fade-down" data-aos-duration="1000">
                                <div class="m-auto">  
                                    <div class="fourth-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/fourth-section/card-2.png') }}" alt="" style="width: 100%;">
                                    </div>
                                </div>
                            </div>
                            <div class="fourth-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="fourth-section-first-content-title-2">
                                        <span>About</span> <br> our community
                                    </div>
                                    <div class="fourth-section-first-content-description-2">
                                        Follow successful traders, share your insights and experiences, and receive advice on CommuniTrade, your dedicated channel for collaborative growth in the trading community.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="padding-gap col-12 col-xl-6">
                        <div class="fourth-section-third-div-3 row" style="position: relative;" data-aos="fade-right" data-aos-duration="500" data-aos-anchor-placement="top-bottom" data-aos-offset="26">
                            <div class="fourth-section-first-content d-flex col-12">
                                <div class="">  
                                    <div class="fourth-section-first-content-title-3">
                                        <span>You</span> are <span-2>TRU</span-2>
                                    </div>
                
                                    <div class="fourth-section-first-content-description-3">
                                        Follow successful traders, share your insights and experiences, and receive advice on CommuniTrade, your dedicated channel for collaborative growth in the trading community.
                                    </div>
                                </div>
                            </div>
                            <img src="{{ asset ('assets/images/Home-images/fourth-section/card-3.png') }}" alt="" style="position: absolute;left: 0;bottom: 0;padding: 0 !important;" data-aos="fade-up" data-aos-duration="1000">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Fourth Section End -->

        <!-- Fifth Section Start -->
        <section id="fifth-section" class="fifth-section" data-color="#fff">
            <div class="container-fluid">
                <div class="fifth-section-container row mx-auto" >
                    <div class="padding-gap col-12">
                        <div class="fifth-section-first-div row col-12" data-aos="zoom-in" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
                            <div class="fifth-section-first-content d-flex col-12 col-xl-6">
                                <div class="m-auto">  
                                    <div class="fifth-section-first-content-title" data-aos="zoom-in-right" data-aos-duration="1000">
                                        <span>Engage and <br> learn </span> together  <br> with others
                                    </div>
                                    <div class="fifth-section-first-content-description" data-aos="zoom-in-left" data-aos-duration="1000"> 
                                        CommuniTrade evolved the concept of social media into an indispensable reservoir of shared and collaborative wisdom.
                                    </div>
                                    <a class="fifth-section-first-content-button" data-aos="zoom-in" data-aos-duration="1000">Be part of the CommUNITRADE</a>
                                </div>
                            </div>
                            <div class="fifth-section-second-content d-flex col-12 col-xl-6">

                                <img class="circle-1" src="{{ asset ('assets/images/Home-images/fifth-section/circle-1.png') }}" data-aos="zoom-in" data-aos-duration="1000">
                                <img class="circle-2" src="{{ asset ('assets/images/Home-images/fifth-section/circle-1.png') }}" data-aos="zoom-in" data-aos-duration="1000">
                                <img class="circle-3" src="{{ asset ('assets/images/Home-images/fifth-section/circle-1.png') }}" data-aos="zoom-in" data-aos-duration="1000">
                                <img class="circle-4" src="{{ asset ('assets/images/Home-images/fifth-section/circle-1.png') }}" data-aos="zoom-in" data-aos-duration="1000">

                                <img class="image-1" src="{{ asset ('assets/images/Home-images/fifth-section/ava1.png') }}" style="width: 168px;height: 168px;position: absolute;top: 50px;right: 50px;cursor: pointer;" data-aos="zoom-out" data-aos-duration="1000">
                                <img class="image-2" src="{{ asset ('assets/images/Home-images/fifth-section/ava2.png ') }}" style="width: 103px;height: 103px;position: absolute;bottom: 25px;right: 0px;cursor: pointer;" data-aos="zoom-out" data-aos-duration="1000">
                                <img class="image-3" src="{{ asset ('assets/images/Home-images/fifth-section/Vector.png ') }}" style="width: 81px;height: 81px;position: absolute;bottom: 15px;right: 200px;cursor: pointer;" data-aos="zoom-out" data-aos-duration="1000">
                                <img class="image-4" src="{{ asset ('assets/images/Home-images/fifth-section/ava4.png ') }}" style="width: 185px;height: 185px;position: absolute;bottom: 15px;left: 20px;cursor: pointer;" data-aos="zoom-out" data-aos-duration="1000">
                                <img class="image-5" src="{{ asset ('assets/images/Home-images/fifth-section/ava5.png ') }}" style="width: 65px;height: 65px;position: absolute;top: 100px;left: 10px;cursor: pointer;" data-aos="zoom-out" data-aos-duration="1000">
                                <img class="image-6" src="{{ asset ('assets/images/Home-images/fifth-section/ava6.png ') }}" style="width: 132px;height: 132px;position: absolute;top: 75px;left: 125px;cursor: pointer;" data-aos="zoom-out" data-aos-duration="1000">


                                <!-- <div class="m-auto" style="z-index: 1;">  --> 
                                    <div class="fifth-section-second-content-comment d-flex m-auto" data-aos="flip-down" data-aos-duration="1000" >
                                        <div class="fifth-section-second-content-profile">
                                            <img src="{{ asset ('assets/images/Home-images/fifth-section/profile.png ') }}">
                                        </div>
                                        <div class="fifth-section-second-content-info">
                                            <div class="fifth-section-second-content-username">@Gulam Ambiya</div>
                                            <div class="fifth-section-second-content-platform">comment in Telegram</div>

                                            <div class="fifth-section-second-content-comments">
                                                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                                            </div>
                                        </div>
                                    </div>
                                <!-- </div> -->
                            </div>

                            <a class="fifth-section-third-content-button-2 mx-auto">Be part of the CommUNITRADE</a>

                        </div>
                    </div> 
                </div>
            </div>

            <!-- Second Section Ads Division -->
            <div class="fifth-section-advertisment-container container-fluid mx-auto" data-aos="fade-up" data-aos-duration="500"></div>
        </section>
        <!-- Fifth Section End -->

        <!-- Sixth Section Start -->
        <section id="sixth-section" class="sixth-section" data-color="#8ECB86">
            <div class="container-fluid">
                <div class="sixth-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="sixth-section-first-div row" data-aos="zoom-in-up" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
                            <div class="sixth-section-first-content d-flex col-12 col-xl-6" data-aos="flip-down" data-aos-duration="1000">
                                <div class="m-auto">  
                                    <div class="sixth-section-first-content-title">
                                        Let’s Forge <span>a <br>better trading <br>world</span>
                                    </div>
                                    <div class="sixth-section-first-content-description">
                                        70% of forex traders incur losses each quarter, and the vast majority deplete their investment capital within just a year.
                                    </div>
                                </div>
                            </div>
                            <div class="sixth-section-second-content d-flex col-12 col-xl-6" data-aos="flip-down" data-aos-duration="1000">
                                <div class="m-auto">  
                                    <div class="sixth-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/sixth-section/card-1.png ') }}" alt="" style="width: 100%;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-xl-6">
                        <div class="sixth-section-second-div row" data-aos="zoom-out-right" data-aos-duration="500">
                            <div class="sixth-section-second-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="sixth-section-first-content-img">
                                        <img src="{{ asset ('assets/images/Home-images/sixth-section/card-2.png ') }}" alt="" style="width: 100%;" data-aos="fade-left" data-aos-duration="1000">
                                    </div>
                                </div>
                            </div>
                            <div class="sixth-section-first-content d-flex col-12" data-aos="zoom-in-left" data-aos-duration="1000">
                                <div class="m-auto">  
                                    <div class="sixth-section-first-content-title-2">
                                        Trade, <br> <span>Protected</span>
                                    </div>
                                    <div class="sixth-section-first-content-description-2">
                                        Eliminate doubts about your broker or exchange and relieve anxiety from being cheated on. Focus on the opportunities and growth of your investments.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-xl-6">
                        <div class="sixth-section-third-div-3 row justify-content-center" style="position: relative;" data-aos="zoom-out-left" data-aos-duration="500">
                            <div class="sixth-section-first-content d-flex col-12" data-aos="zoom-in-right" data-aos-duration="1000">
                                <div class="">  
                                    <div class="sixth-section-first-content-title-3">
                                        Growth <span>in Transparency</span>
                                    </div>
                
                                    <div class="sixth-section-first-content-description-3">
                                        With an increasing number of TRU members, additional revenue streams come in – and you will always be in the loop of the progress. TRU is one of the few certainties in trading. <br> <br>TRU is neither operated by any brokerage company nor created to extort money from brokerage companies to keep positive ratings and branding.
                                    </div>
                                </div>
                            </div>
                            <img class="sixth-section-first-content-phone" src="{{ asset ('assets/images/Home-images/sixth-section/card-3.png ') }}" alt="" style="position: absolute;bottom: 0;padding: 0 !important;max-width: 354px;" data-aos="fade-right" data-aos-duration="1000">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Sixth Section End -->

            
        <!-- Seventh Section Start -->
        <section id="seventh-section" class="seventh-section" data-color="#E6E7E7">
            <div class="container-fluid">
                <div class="seventh-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="seventh-section-first-div row" data-aos="zoom-in" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
                            <div class="seventh-section-first-content d-flex col-12 col-xl-4">
                                <div class="me-auto my-auto">  
                                    <div class="seventh-section-first-content-title" data-aos="zoom-in-right" data-aos-duration="1000">
                                        What do <br> you need <br> to know
                                    </div>
                                    <div class="seventh-section-first-content-description" data-aos="zoom-in-left" data-aos-duration="1000">
                                        Stay updated, learn from the experts.
                                    </div>
                                    <a class="seventh-section-first-content-button" data-aos="zoom-in" data-aos-duration="1000">More news</a>
                                </div>
                            </div>
                            <div class="seventh-section-second-content d-flex col-12 col-xl-8 row" data-aos="flip-up"
     data-aos-easing="ease-out-cubic"
     data-aos-duration="500">
                                <div class="seventh-section-second-card-div-1 col-6 p-2">
                                    <div class="seventh-section-second-card-1">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-1.png ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-1">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-2.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-1">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-1.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-1">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-2.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-1" >
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-1.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-1" >
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-2.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="seventh-section-second-card-div-2 col-6 p-2" data-aos="fade-left" data-aos-duration="1000">
                                    <div class="seventh-section-second-card-2">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-3.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-2">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-4.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-2">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-3.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-2">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-4.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-2">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-3.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                    <div class="seventh-section-second-card-2">
                                        <img class="seventh-section-second-card-main-img" src="{{ asset ('assets/images/Home-images/seventh-section/card-4.png  ') }}">
                                        <div class="seventh-section-second-title">Tag title</div>
                                        <div class="seventh-section-second-description">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod...</div>    
                                        <div class="seventh-section-second-time">
                                            <img src="{{ asset ('assets/images/Home-images/seventh-section/lets-icons_time-light.png  ') }}" alt="">
                                            <div class="seventh-section-second-date">November 29, 2023</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <a class="seventh-section-first-content-button-2" data-aos="zoom-in" data-aos-duration="1000">More news</a>
                        </div>
                    </div>  
                </div>
            </div>
        </section>
        <!-- Seventh Section End -->



        <!-- Eigth Section Start -->
        <section id="eigth-section" class="eigth-section" style="position: relative;" data-color="#131313">
            <div class="container-fluid">
                <div class="eigth-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="eigth-section-first-div row" data-aos="zoom-in" data-aos-duration="500" data-aos-anchor-placement="top-bottom">
                            <div class="eigth-section-first-content d-flex col-12 col-xl-7" data-aos="fade-right" data-aos-duration="1000">
                                <div class="me-auto ">  
                                    <div class="eigth-section-first-content-title">
                                        Achieve <br> the TRU triumph <br> and share <br> experiences
                                        <a class="eigth-section-first-content-button"  data-aos="zoom-in" data-aos-duration="1000">Be a TRU member</a>
                                    </div>
                                </div>
                            </div>
                            <div class="eigth-section-second-content d-flex col-12 col-xl-5">
                                <img src="{{ asset ('assets/images/Home-images/eigth-section/card-1.png  ') }}" alt="" class="eigth-section-second-content-img-1" data-aos="flip-up" data-aos-duration="1000" data-aos-delay="500">
                                <img src="{{ asset ('assets/images/Home-images/eigth-section/card-2.png  ') }}" alt="" class="eigth-section-second-content-img-2" data-aos="fade-down" data-aos-duration="1000" data-aos-delay="1000">
                                <img src="{{ asset ('assets/images/Home-images/eigth-section/card-3.png  ') }}" alt="" class="eigth-section-second-content-img-3" data-aos="fade-down" data-aos-duration="1000" data-aos-delay="1500">
                            </div>
                            <!-- <div class="eigth-section-third-content d-flex col-12 col-xl-7">
                                <a class="eigth-section-first-content-button">Be a TRU member</a>
                            </div> -->

                            <div class="eigth-section-third-content col-12 col-xl-7">
                                <div class="m-auto">  
                                    <a class="eigth-section-third-content-button"  data-aos="zoom-in" data-aos-duration="1000">Be a TRU member</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="eigth-section-scroll-section">


                <a class="eigth-section-fourth-content-button" >Be a TRU member</a>

                
                <div class="eigth-section-scroll-div">
                    <div class="d-flex">
                        <div class="eigth-moving-text">
                            <svg class="eigth-Vector mx-5" xmlns="http://www.w3.org/2000/svg" width="42" height="77" viewBox="0 0 42 77" fill="none">
                                <path d="M0 38.5C10.6962 34.9584 19.0689 19.6101 21.002 0C22.9311 19.6101 31.3038 34.9584 42 38.5C31.3038 42.0416 22.9311 57.3899 21.002 77C19.0494 57.3899 10.6962 42.0416 0 38.5Z" fill="white"/>
                            </svg>
                        </div>
                        <div class="eigth-moving-text">Join the movement.</div>
                    </div>
            
                    <div class="d-flex">
                        <div class="eigth-moving-text">
                            <svg class="eigth-Vector mx-5" xmlns="http://www.w3.org/2000/svg" width="42" height="77" viewBox="0 0 42 77" fill="none">
                                <path d="M0 38.5C10.6962 34.9584 19.0689 19.6101 21.002 0C22.9311 19.6101 31.3038 34.9584 42 38.5C31.3038 42.0416 22.9311 57.3899 21.002 77C19.0494 57.3899 10.6962 42.0416 0 38.5Z" fill="white"/>
                            </svg>
                        </div>
                        <div class="eigth-moving-text">Join the movement.</div>
                    </div>
                    <div class="d-flex">
                        <div class="eigth-moving-text">
                            <svg class="eigth-Vector mx-5" xmlns="http://www.w3.org/2000/svg" width="42" height="77" viewBox="0 0 42 77" fill="none">
                                <path d="M0 38.5C10.6962 34.9584 19.0689 19.6101 21.002 0C22.9311 19.6101 31.3038 34.9584 42 38.5C31.3038 42.0416 22.9311 57.3899 21.002 77C19.0494 57.3899 10.6962 42.0416 0 38.5Z" fill="white"/>
                            </svg>
                        </div>
                        <div class="eigth-moving-text">Join the movement.</div>
                    </div>
                </div>
            </div>
        </section>
            <!-- Eigth Section End -->
    </div>
</div>

<script src="{{ asset ('assets/js/index.js') }}"></script>



@endsection