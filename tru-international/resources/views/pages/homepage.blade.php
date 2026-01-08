@extends('header.header')
@section('additional-css')
    @include('pages.components.pages.homepage_css')   
    <style>
        .navbar-dropdown{pointer-events:none}.landing-section-third-card-img{width:100%}@media screen and (max-width:500px){.landing-section-third-card,.landing-section-first-card{height:332px}.landing-section-third-card-img{width:80%}.landing-section-second-card,.landing-section-fourth-card{height:493px}}
    </style>              
    <style>
        .third-section-first-content-img-1 img {
            width: 100%;
            height: 100%;
        }
        .third-section-first-content-img-1 img {
            width: 100%;
            height: 100%;
        }
        .third-section-first-content-img-1 img {
            width: 100%;
            height: 100%;
        }

        .fourth-section-first-content-img img {
            width: 100%;
            height: 100%;
        }
        .sixth-section-first-content-img img {
            width: 100%;
            height: 100%;
        }
        .sixth-section-first-content-img img {
            width: 100%;
            height: 100%;
        }
    </style>

    @if(isset($user))
<script>
    const user = @json($userInfo);
    console.log('Authenticated User:', user);
</script>
@endif

@endsection 
@section('content') 
    <div class="main">
        <a class="eigth-section-fourth-content-button" href="/register">Be a TRU member</a>
        <section id="first-section" class="first-section"></section>
        <section id="landing-section" class="landing-section">
            <!-- <div style="height: 68px;">

            </div> -->
            <div class="lading-section-text-div mx-auto w-100 d-flex" style="flex-direction: column;">
                <div class="d-flex m-auto" style="flex-direction: column;">
                    <div class="mx-auto" style="margin-bottom: 24px;">
                        <a href="" style="-webkit-box-pack: center;
                        justify-content: center;
                        text-decoration: none;
                        -webkit-box-align: stretch;
                        align-items: stretch;
                        border-radius: 100px;
                        border-color: rgb(66, 70, 77);
                        border-style: solid;
                        border-width: 1px;
                        display: flex;
                        padding: 6px 16px 6px 6px;
                        gap: 12px;
                        font-size: 14px;
                        letter-spacing: 0.35px;
                        line-height: 100%;">
                            <div style="-webkit-box-pack: center;
                            justify-content: center;
                            -webkit-box-align: stretch;
                            align-items: stretch;
                            border-radius: 100px;
                            background-color: #1368a6;
                            display: flex;
                            padding: 6px 10px;
                            flex-direction: column;
                            color: var(--white, #FFF);
                            font-weight: 700;
                            white-space: nowrap;">
                                New
                            </div>
                            <div style="color: var(--grey-700, #42464D);
                            font-family: Satoshi, -apple-system, Roboto, Helvetica, sans-serif;
                            font-style: normal;
                            font-weight: 500;
                            margin-top: auto;
                            margin-bottom: auto;">
                                <span>Read the announcement post</span>

                            </div>
                        </a>
                    </div>
                    <div class="mx-auto">
                        <h1 class="text-center h7 landing-title">
                            How do you want to <span class="landing-sub-title">improve</span> your trading today?
                        </h1>
                        <h3 class="h6 landing-card-title text-center">
                        TRU connects and empowers online traders with community tools and resources
                        </h3>
                    </div>
                    @guest
                    <div class="email-input-section mx-auto">
                        <div class="email-input-div">
                            <input type="text" class="form-control landing-section-email-input" id="landing-email" aria-describedby="emailHelp" placeholder="Enter your Email Address">
                            <button class="save-email-button Be_a_TRU d-flex" onclick="saveEmail()">
                                <img loading="lazy" decoding="async" class="spinner m-auto" height="24" width="24" src="{{ asset ('assets/images/Home-images/landing-section/spinner.webp') }}?v=1.0.8" title="Loading spinner for waiting of response" alt="spinner">
                                <span class="save-email-button-txt m-auto">Sign&nbsp;Up&nbsp;for&nbsp;FREE</span>
                            </button>
                        </div>
                    </div>
                    @else
                    <div class="mx-auto px-2 my-2">
                        <a class="btn-content" href="/register">
                            @if(!empty($communityInfo))
                                <span class="btn-title text-center my-auto">
                                    Hi {{ $communityInfo['first_name'] }} {{ $communityInfo['last_name'] }}, Explore your TRU Dashboard
                                </span>
                            @else
                                <span class="btn-title text-center my-auto">
                                    Hi {{ $userInfo['displayed_name'] }}, Explore your TRU Dashboard
                                </span>
                            @endif

                        </a>
                    </div>
                    @endguest
                </div>
            </div>
<!-- 
            <div class="mx-auto d-flex second-title-div" style="height: 54px;">
                <h2 class="mx-auto second-title-container" style="width: 700px;">
                    <span class="h7 second-title second-sub-title text-center">
                        Together,
                    </span>
                    <span class="second-section-traders-txt text-center">we are 
                    </span>
                    <div class="text-center second-section-random-text-div">  
                        <span class="second-section-random-text"></span>
                        <span class="caret"></span>
                    </div>
                </h2>
            </div> -->

            <!-- <div>
                <div class="row justify-content-center second-section-div">
                    <div class="section-section-content col-6 col-sm-4 col-md-3 col-xl-2 my-2" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                        <h4 class="second-section-title second-section-Worldwide text-center" data-count="80000000"></h4>
                        <div class="second-section-description text-center d-flex"><p class="m-auto">Traders Worldwide</p></div> 
                    </div>
                    <div class="section-section-content col-6 col-sm-4 col-md-3 col-xl-2 my-2" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                        <h4 class="second-section-title second-section-Brokers text-center" data-count="60000"></h4>
                        <div class="second-section-description text-center d-flex"><p class="m-auto">Online Brokers</p></div>
                    </div>
                    <div class="section-section-content col-6 col-sm-4 col-md-2 my-2" data-aos="fade-up" data-aos-duration="2000" data-aos-anchor-placement="top-bottom">
                        <h4 class="second-section-title second-section-coutry text-center" data-count="170"></h4>
                        <div class="second-section-description text-center d-flex"><p class="m-auto">Countries</p></div>
                    </div>
                    <div class="section-section-content col-6 col-sm-4 col-md-2 my-2" data-aos="fade-up" data-aos-duration="2500" data-aos-anchor-placement="top-bottom">
                        <h4 class="second-section-title second-section-Continents text-center" data-count="5"></h4>
                        <div class="second-section-description text-center d-flex"><p class="m-auto">Continents</p></div>
                    </div>
                    <div class="section-section-content col-6 col-sm-4 col-md-2 my-2" data-aos="fade-up" data-aos-duration="3000" data-aos-anchor-placement="top-bottom">
                        <h4 class="second-section-title second-section-TRU text-center" data-count="1"></h4>
                        <div class="second-section-description text-center d-flex"><p class="m-auto">TradersUnited</p></div>
                    </div>
                </div>
            </div> -->

            <!-- <div style="height: 440px;">
                <div class="lading-section-card-div mx-auto d-flex">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide m-auto padding-gap-first-div">
                                <div class="landing-section-first-card"  style="padding: 24px;background: #c2e7fe;border-radius: 24px">
                                    <img style="margin-bottom: 24px;width: 100%;height: auto;" title="TradersUnited Online Community" alt="An illustration of people connecting through video calls representing Community, with hands coming together in the cente" fetchpriority="high"  decoding="async" src="{{ asset ('assets/images/Home-images/landing-section/card-2.webp') }}?v=1.09" loading="lazy" width="303" height="193">
                                    <a href="/communitrade" class="community-btn"> <span>Be Part of the Community</span></a>
                                </div>
                            </div>
                            <div class="swiper-slide m-auto padding-gap-first-div">
                                <div class="landing-section-second-card d-flex" style="width:100%;flex-direction: column; padding: 24px;padding-bottom: 0px !important;background: #fff8cb;border-radius: 24px">
                                    <div style="margin-bottom: 24px">
                                        <a href="/dispute-resolution" class="dispute-btn w-auto"> <span>Resolve Disputes</span></a>
                                    </div>
                                    <p style="font-size: 15px;font-weight: 500;color: rgb(13 18 22 / .7);">
                                        Have your back covered when escalating and resolving trading issues with TRU’s Dispute Resolution Service, a trader-oriented service for swift, effective, and equitable resolution of broker disputes.
                                    </p>
                                    <div class="ms-auto" style="padding-top: 24px">
                                        <img style="margin-top: 24px;margin-left: auto;width: 80%;height: auto;"  title="TradersUnited Dispute Resolution System" alt="A cartoon of two people who are solving a puzzle collaboratively representing the two-way dispute resolution system of TRU, with a stack of books and a plant beside them" loading="lazy" fetchpriority="high" decoding="async" src="{{ asset ('assets/images/Home-images/landing-section/card-1.webp') }}?v=1.0.9" width="302" height="310">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide m-auto padding-gap-first-div">
                                <div class="landing-section-third-card" style="padding: 24px;padding-bottom: 0px !important;background: #ddffd9;border-radius: 24px;display: flex; flex-direction: column;">
                                    <a href="/tradegeek/forex" class="education-btn w-auto ms-auto" style="margin-bottom: 24px;"> <span>Learn to Trade</span></a> 
                                    <img class="landing-section-third-card-img mx-auto" style="height: auto;margin-top: 12px;" title="TradersUnited Trading Education" alt="An illustration of a man teaching with a chart and a woman sitting, representing trading education" fetchpriority="high" decoding="async" loading="lazy" src="{{ asset ('assets/images/Home-images/landing-section/card-4.webp') }}?v=1.1.0" width="303" height="275">    
                                </div>
                            </div>
                            <div class="swiper-slide m-auto padding-gap-first-div">
                                <div class="landing-section-fourth-card d-flex" style="width:100%;flex-direction: column; padding: 24px;padding-bottom: 0px !important;background: #E1E6FF;border-radius: 24px">
                                    <div class=" ms-auto mt-auto">
                                        <img  style="width: 100%;height:auto;"title="TradersUnited Profit-sharing" alt="A cartoon figure of people discussing and holding a pie chart and coins representing Profit-sharing" fetchpriority="high" decoding="async" src="{{ asset ('assets/images/Home-images/landing-section/card-3.webp') }}?v=1.0.9" loading="lazy" width="302" height="226">
                                    </div>
                                    <div class="mx-auto" style="margin-top: 24px; margin-bottom: 24px;">
                                        <a href="/unitygains" class="profit-sharing-btn w-auto"> <span>Earn by Being a Member</span></a>
                                    </div>
                                    <p style="font-size: 15px;font-weight: 500;margin-bottom: 24px;color: rgb(13 18 22 / .7);">
                                        Receive a share in the annual profit of the organization 	through UnityGains, a TRU commitment to reward your contributions in a transparent and mutually enriching environment.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div> -->
        </section>
        <section id="second-section" class="second-section">
            <div  class="second-section-content-container">

            
            <div class="landing-section-second-div">
                <div class="landing-section-second-div-container" style="padding-left: 20px;
                    padding-right: 20px;
                    padding-top: 40px;
                    padding-bottom: 60px;
                    margin-top: 0px;
                    min-height: 100px;">
                        <div class="mx-auto" style="background: #131313;min-height: 770px;max-width: 1200px;border-radius: 32px;">
                        </div>
                </div>
            </div>
                <!-- <div class="padding-gap">
                    <div class="row justify-content-center second-section-div">
                        <div class="section-section-content col-6 col-sm-4 col-md-3 col-xl-2 my-2" data-aos="fade-up" data-aos-duration="1000" data-aos-anchor-placement="top-bottom">
                            <h4 class="second-section-title second-section-Worldwide text-center" data-count="80000000"></h4>
                            <div class="second-section-description text-center d-flex"><p class="m-auto">Traders Worldwide</p></div> 
                        </div>
                        <div class="section-section-content col-6 col-sm-4 col-md-3 col-xl-2 my-2" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <h4 class="second-section-title second-section-Brokers text-center" data-count="60000"></h4>
                            <div class="second-section-description text-center d-flex"><p class="m-auto">Online Brokers</p></div>
                        </div>
                        <div class="section-section-content col-6 col-sm-4 col-md-2 my-2" data-aos="fade-up" data-aos-duration="2000" data-aos-anchor-placement="top-bottom">
                            <h4 class="second-section-title second-section-coutry text-center" data-count="170"></h4>
                            <div class="second-section-description text-center d-flex"><p class="m-auto">Countries</p></div>
                        </div>
                        <div class="section-section-content col-6 col-sm-4 col-md-2 my-2" data-aos="fade-up" data-aos-duration="2500" data-aos-anchor-placement="top-bottom">
                            <h4 class="second-section-title second-section-Continents text-center" data-count="5"></h4>
                            <div class="second-section-description text-center d-flex"><p class="m-auto">Continents</p></div>
                        </div>
                        <div class="section-section-content col-6 col-sm-4 col-md-2 my-2" data-aos="fade-up" data-aos-duration="3000" data-aos-anchor-placement="top-bottom">
                            <h4 class="second-section-title second-section-TRU text-center" data-count="1"></h4>
                            <div class="second-section-description text-center d-flex"><p class="m-auto">TradersUnited</p></div>
                        </div>
                    </div>
                </div> -->
            </div>
        </section>
        <section id="third-section" class="third-section">
            <div class="container-fluid mx-auto">
                <div class="third-section-container row mx-auto">
                    <div class="padding-gap col-12 padding-gap-first-div">
                        <div class="third-section-first-div row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="third-section-first-content col-12 col-md-6">
                                <h2 class="third-section-first-content-title my-3">
                                    <span>Your Dispute,</span> <br>
                                    our dedication
                                </h2>
                                <p class="third-section-first-content-description my-3">
                                File disputes and rest assured that the TRU Dispute Resolution Service handles your claim fairly and efficiently. With dedicated support for your dispute, have peace of mind knowing you’re not alone in facing your broker issues.
                                </p>
                            </div>
                            <div class="third-section-second-content col-12 col-md-6 d-flex">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-img-1">
                                        <img title="Analyzing Graph for Dispute Resolution"  alt="A graphic showing a person analyzing a bar graph with a magnifying glass and another person working on a laptop, representing Dispute Resolution" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/Third-section/third_card_1n.webp') }}" width="412" height="233" data-aos="flip-right" data-aos-duration="1250">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-md-6">
                        <div class="third-section-second-div row " data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="third-section-second-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-img-1">
                                        <img title="Discussion on Stock Chart for Success" alt="An illustration of two people virtually discussing a trading chart, representing engaging online discussions on TRU online community" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/Third-section/third_card_2.webp') }}?v=1.0.09" width="336" height="261" data-aos="flip-up" data-aos-duration="1250">
                                    </div>
                                </div>
                            </div>
                            <div class="third-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <h2 class="third-section-first-content-title-2 my-3">
                                        <span>Engage</span> <br>
                                        to succeed.
                                    </h2>
                                    <p class="third-section-first-content-description-2 my-3">
                                        Stimulate thought-provoking exchanges with TRU Forum and General Discussion Board spaces. On CommuniTrade, you're not simply engaging; you're gaining reliable and valuable information for your trading needs.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-md-6">
                        <div class="third-section-third-div-3 row " data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="third-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <h2 class="third-section-first-content-title-3 my-3">
                                        <span>Earn while</span> <br>
                                        you’re at it.
                                    </h2>
                                    <p class="third-section-first-content-description-3 my-3" >
                                        Actively engage with the organization and be rewarded with monetary incentives through UnityGains. This visionary initiative guarantees that you - our valuable asset, are enjoying constant financial growth.
                                    </p>
                                </div>
                            </div>
                            <div class="third-section-second-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="third-section-first-content-img-1">
                                        <img title="Earning Monetary Rewards" alt="A cartoon of a credit card and coins, representing earning monetary incentives through active engagement with TRU" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/Third-section/third_card_3.webp') }}" width="336" height="229" data-aos="flip-down" data-aos-duration="1250">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="fourth-section" class="fourth-section" data-color="#FFCA5D">
            <div class="second-img-background"></div>
            <div class="container-fluid">
                <div class="fourth-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="fourth-section-first-div row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="fourth-section-first-content d-flex col-12 col-md-6">
                                <div class="m-auto">  
                                <h2 class="fourth-section-first-content-title my-3">
                                    Informed and empowered <span>traders</span>
                                </h2>
                                <p class="fourth-section-first-content-description my-3">
                                    At TRU, you can access valuable insights and impartial broker ratings. More importantly, you can tap into the collective knowledge of online traders worldwide. All in one place.
                                </p>
                                </div>
                            </div>
                            <div class="fourth-section-second-content d-flex col-12 col-md-6"> 
                                <div class="m-auto">  
                                <div class="fourth-section-first-content-img">
                                    <img title="Virtual Insightful Interaction" alt="A graphic showing two people discussing while inside of a computer, representing virtual interaction between online traders worldwide" loading="lazy" decoding="async" src="{{ asset('assets/images/Home-images/fourth-section/fourth_card-1.webp') }}" width="384" height="219" data-aos="flip-up" data-aos-duration="1250">
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div  class="padding-gap col-12 col-md-6">
                        <div class="fourth-section-second-div row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom" data-aos-offset="26" >
                            <div class="fourth-section-second-content d-flex col-12" data-aos="flip-down" data-aos-duration="1000">
                                <div class="m-auto">  
                                    <div class="fourth-section-first-content-img">
                                        <img title="Online Trading Growth" alt="An illustration of two people holding hands while treading upwards with a trading chart set in the background, representing the TRU movement of creating a better and safer trading world" loading="lazy"  decoding="async" src="{{ asset ('assets/images/Home-images/fourth-section/fourth_card-2.webp') }}" width="336" height="213" data-aos="fade-down" data-aos-duration="1250">
                                    </div>
                                </div>
                            </div>
                            <div class="fourth-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <h2 class="fourth-section-first-content-title-2 my-3">
                                        <span>About</span><br>
                                        the TRU Movement
                                    </h2>
                                    <p class="fourth-section-first-content-description-2 my-3">
                                        This is not just an organization; it is a movement paving the way for a better environment for online traders everywhere.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-md-6">
                        <div class="fourth-section-third-div-3 row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom" data-aos-offset="26">
                            <div class="fourth-section-first-content-3 d-flex col-12">
                                <div>  
                                    <h2 class="fourth-section-first-content-title-3 my-3">
                                        <span>You</span> are <span-2>TRU<span-2>
                                    </h2>
                                    <p class="fourth-section-first-content-description-3 mt-3">
                                        Our services and initiatives are designed to bolster security and instill confidence in your trading journey.
                                        <br><br>
                                        TRU revolutionizes the online trading world, empowering every member and spurring them to success.
                                    </p>
                                </div>
                            </div>
                            <img title="Diverse TRU Members" alt="An image of a racially diverse set of people having fun together, representing the inclusive community of TradersUnited" loading="lazy"  decoding="async" src="{{ asset ('assets/images/Home-images/fourth-section/fourth_card-3.webp?v=1.0.1') }}" width="480" height="320" class=" mt-auto fourth-section-first-content-description-3-img" data-aos="fade-up" data-aos-duration="1250">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="fifth-section" class="fifth-section" data-color="#fff">
            <div class="container-fluid">
                <div class="fifth-section-container row mx-auto" >
                    <div class="padding-gap col-12">
                        <div class="fifth-section-first-div row col-12  " data-aos="fade-up" data-aos-duration="2000" data-aos-anchor-placement="top-bottom">
                            <div class="fifth-section-first-content d-flex col-12 col-md-6">
                                <div class="m-auto">  
                                    <h2 class="fifth-section-first-content-title my-3">
                                        <span>Collaborate and succeed</span> with 80 million traders worldwide </h2>
                                    <p class="fifth-section-first-content-description my-3">Engage and learn from people with the same goals as you — to earn and succeed in the financial market!</p>
                                    <div>
                                        <div class="btn-conteiner mb-3">
                                            <a class="btn-content" href="/communitrade">
                                                <span class="btn-title my-auto">Be part of the CommuniTrade</span>
                                                <span class="icon-arrow">
                                                <svg width="30px" height="20px" viewBox="0 0 66 43" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                                    <g id="arrow" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <path id="arrow-icon-one" d="M40.1543933,3.89485454 L43.9763149,0.139296592 C44.1708311,-0.0518420739 44.4826329,-0.0518571125 44.6771675,0.139262789 L65.6916134,20.7848311 C66.0855801,21.1718824 66.0911863,21.8050225 65.704135,22.1989893 C65.7000188,22.2031791 65.6958657,22.2073326 65.6916762,22.2114492 L44.677098,42.8607841 C44.4825957,43.0519059 44.1708242,43.0519358 43.9762853,42.8608513 L40.1545186,39.1069479 C39.9575152,38.9134427 39.9546793,38.5968729 40.1481845,38.3998695 C40.1502893,38.3977268 40.1524132,38.395603 40.1545562,38.3934985 L56.9937789,21.8567812 C57.1908028,21.6632968 57.193672,21.3467273 57.0001876,21.1497035 C56.9980647,21.1475418 56.9959223,21.1453995 56.9937605,21.1432767 L40.1545208,4.60825197 C39.9574869,4.41477773 39.9546013,4.09820839 40.1480756,3.90117456 C40.1501626,3.89904911 40.1522686,3.89694235 40.1543933,3.89485454 Z" fill="#FFFFFF"></path>
                                                    <path id="arrow-icon-two" d="M20.1543933,3.89485454 L23.9763149,0.139296592 C24.1708311,-0.0518420739 24.4826329,-0.0518571125 24.6771675,0.139262789 L45.6916134,20.7848311 C46.0855801,21.1718824 46.0911863,21.8050225 45.704135,22.1989893 C45.7000188,22.2031791 45.6958657,22.2073326 45.6916762,22.2114492 L24.677098,42.8607841 C24.4825957,43.0519059 24.1708242,43.0519358 23.9762853,42.8608513 L20.1545186,39.1069479 C19.9575152,38.9134427 19.9546793,38.5968729 20.1481845,38.3998695 C20.1502893,38.3977268 20.1524132,38.395603 20.1545562,38.3934985 L36.9937789,21.8567812 C37.1908028,21.6632968 37.193672,21.3467273 37.0001876,21.1497035 C36.9980647,21.1475418 36.9959223,21.1453995 36.9937605,21.1432767 L20.1545208,4.60825197 C19.9574869,4.41477773 19.9546013,4.09820839 20.1480756,3.90117456 C20.1501626,3.89904911 20.1522686,3.89694235 20.1543933,3.89485454 Z" fill="#FFFFFF"></path>
                                                    <path id="arrow-icon-three" d="M0.154393339,3.89485454 L3.97631488,0.139296592 C4.17083111,-0.0518420739 4.48263286,-0.0518571125 4.67716753,0.139262789 L25.6916134,20.7848311 C26.0855801,21.1718824 26.0911863,21.8050225 25.704135,22.1989893 C25.7000188,22.2031791 25.6958657,22.2073326 25.6916762,22.2114492 L4.67709797,42.8607841 C4.48259567,43.0519059 4.17082418,43.0519358 3.97628526,42.8608513 L0.154518591,39.1069479 C-0.0424848215,38.9134427 -0.0453206733,38.5968729 0.148184538,38.3998695 C0.150289256,38.3977268 0.152413239,38.395603 0.154556228,38.3934985 L16.9937789,21.8567812 C17.1908028,21.6632968 17.193672,21.3467273 17.0001876,21.1497035 C16.9980647,21.1475418 16.9959223,21.1453995 16.9937605,21.1432767 L0.15452076,4.60825197 C-0.0425130651,4.41477773 -0.0453986756,4.09820839 0.148075568,3.90117456 C0.150162624,3.89904911 0.152268631,3.89694235 0.154393339,3.89485454 Z" fill="#FFFFFF"></path>
                                                    </g>
                                                </svg>
                                                </span> 
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="fifth-section-second-content d-flex col-12 col-md-6" >
                                <img title="Ranjeet Kapoor" alt="Comment in Forex Space" loading="lazy" decoding="async" class="image-1 d-none" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Ranjeet.webp') }}" width="60" height="60">
                                <img title="Bakari Ali" alt="Comment in Discussion Board" loading="lazy" decoding="async" class="image-2 d-none" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Bakari.webp') }}">
                                <img title="Prudencio Villanueva" alt="Comment in Discussion Board" loading="lazy" decoding="async" class="image-3 d-none" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Prudencio.webp ') }}">
                                <img title="Maya Utamialt" alt="Comment in Discussion Board" loading="lazy" decoding="async" class="image-4 d-none" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Maya.webp ') }}">
                                <img title="Cristina Nuñezalt" alt="Comment in Community Forum" loading="lazy" decoding="async" class="image-5 d-none" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Christina.webp ') }}">
                                <img title="Shahid Patel"  alt="Comment in Community Forum" loading="lazy" decoding="async" class="image-6 d-none" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Shahid.webp ') }}">
                                <div class="fifth-section-second-content-comment d-flex m-auto" data-aos="flip-down" data-aos-duration="1000" >
                                    <div class="fifth-section-second-content-profile">
                                        <img title="User's Profile Image" alt="Comment in Communitrade" loading="lazy" decoding="async" id="profile-image" src="{{ asset ('assets/images/Home-images/fifth-section/fifth_Mario.webp') }}">
                                    </div>
                                    <div class="fifth-section-second-content-info">
                                        <h5 class="fifth-section-second-content-username">@Mario Kern</h5>
                                        <h6 class="fifth-section-second-content-platform">comment in Community Forum</h6>
                                        <p class="fifth-section-second-content-comments">Saw another post from FB that gives an easy step by step guide on how to build your investment plan.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </section>
        <section id="sixth-section" class="sixth-section">
            <div class="container-fluid">
                <div class="sixth-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="sixth-section-first-div row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="sixth-section-first-content d-flex col-12 col-md-6">
                                <div class="m-auto">  
                                    <h2 class="sixth-section-first-content-title my-3">
                                        <span>Let’s BUILD</span> <br>a better trading world, TOGETHER.
                                    </h2>
                                    <p class="sixth-section-first-content-description my-3">One trader can only do so much. But an entire community? The possibilities are endless.</p>
                                </div>
                            </div>
                            <div class="sixth-section-second-content d-flex col-12 col-md-6">
                                <div class="m-auto">  
                                    <div class="sixth-section-first-content-img">
                                        <img title="Empowering Trading Community" alt="A cartoon image of a person climbing an on an arrow, which is set on a pile of coins and leading on a light bulb, representing a trading empowerment, growth, and financial liberation." loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/sixth-section/sixth_card-1.webp') }}" width="384" height="314" data-aos="flip-down" data-aos-duration="1250">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-12 col-md-6">
                        <div class="sixth-section-second-div row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="sixth-section-second-content d-flex col-12">
                                <div class="m-auto">  
                                    <div class="sixth-section-first-content-img">
                                        <img title="Secure Trading with Dispute Resolution System" alt="An illustration of a person monitoring a trading chart on a smartphone with a protective shield to represent the protection and support provided by the Dispute Resolution System" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/sixth-section/sixth_card-2.webp') }}" width="336" height="237" data-aos="fade-left" data-aos-duration="1250">
                                    </div>
                                </div>
                            </div>
                            <div class="sixth-section-first-content d-flex col-12">
                                <div class="m-auto">  
                                    <h2 class="sixth-section-first-content-title-2 my-3">Tread Safely. <span>Trade Securely.</span></h2>
                                    <p class="sixth-section-first-content-description-2 my-3">70% of forex traders incur losses quarterly. With TRU's Dispute Resolution Service, you need not worry about becoming part of these statistics. <br><br> We guarantee to have your back, so you can trade without holding back.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="padding-gap col-12 col-md-6">
                        <div class="sixth-section-third-div-3 row justify-content-center" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="sixth-section-first-content d-flex col-12">
                                <div class="">  
                                    <h2 class="sixth-section-first-content-title-3 my-3"><span>Growth</span> in Transparency</h2>
                                    <p class="sixth-section-first-content-description-3 my-3">With an increasing number of TRU members, additional revenue streams come in – and you will always be in the loop of the progress. TRU is one of the few certainties in trading. <br><br> TRU is neither operated by any brokerage company nor created to extort money from brokerage companies to keep positive ratings and branding.</p>
                                </div>
                            </div>
                            <img title="Mutual Growth Between TRU and Its Members" alt="An image of a smartphone displaying a screen with TRU rewards and a badge, which will be distributed to active TRU members. " loading="lazy" decoding="async" class="sixth-section-first-content-phone" src="{{ asset ('assets/images/Home-images/sixth-section/sixth_card-3.webp') }}?v=1.0.1" width="225" height="325" data-aos="fade-right" data-aos-duration="1250">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section id="seventh-section" class="seventh-section" data-color="#E6E7E7">
            <div class="container-fluid">
                <div class="seventh-section-container row mx-auto">
                    <div class="padding-gap col-12">
                        <div class="seventh-section-first-div row" data-aos="fade-up" data-aos-duration="1500" data-aos-anchor-placement="top-bottom">
                            <div class="seventh-section-first-content d-flex col-12 col-md-5">
                                <div class="me-auto my-auto">  
                                    <h2 class="seventh-section-first-content-title my-3">Stay ahead of the curve with TRU insights</h2>
                                    <p class="seventh-section-first-content-description my-3">Not just real-time insights. Verified. Relevant. TRUe.</p>
                                   <div>
                                    <a class="seventh-section-btn my-3" href="https://blog.tradersunited.org/">
                                        More TRU Insights
                                            <div class="icon">
                                                <svg
                                                height="24"
                                                width="24"
                                                viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg"
                                                >
                                                <path d="M0 0h24v24H0z" fill="none"></path>
                                                <path
                                                    d="M16.172 11l-5.364-5.364 1.414-1.414L20 12l-7.778 7.778-1.414-1.414L16.172 13H4v-2z"
                                                    fill="currentColor"
                                                ></path>
                                                </svg>
                                            </div>
                                        </a>
                                   </div>
                                </div>
                            </div>
                            <div class="seventh-section-second-content d-flex col-12 col-md-7 row" data-aos="flip-up" data-aos-easing="ease-out-cubic" data-aos-duration="1250">
                                <div class="seventh-section-second-card-div-1 d-flex col-12 col-xl-6 p-2">
                                    <a class="seventh-section-second-card-1" href="https://blog.tradersunited.org/highest-currency-in-the-world/">
                                        <img title="Highest Currencies in the World" alt="US dollar, Euro, Rial, and Dinar rotating around the earth, representing the highest currencies in the world" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Highest-Currencies-in-the-World.webp">
                                        <h4 class="seventh-section-second-description">Exploring the Top 10 Highest Currencies in the World in 2024</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Currencies</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-1" href="https://blog.tradersunited.org/stop-loss-and-take-profit-guide/">
                                        <img title="Forex Trading Charts" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Forex-Trading-Chart-1.webp" alt="A closeup image of a forex trading chart for the blog stop-loss and take profit in forex">
                                        <h4 class="seventh-section-second-description">Stop-Loss and Take Profit in FX: The Definition and How to Use</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Forex Trading</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <div class="seventh-section-second-date">April 25, 2024</div>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-1" href="https://blog.tradersunited.org/signs-of-scam-brokers/">
                                        <img title="Signs of Scam Brokers" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Signs-of-Scam-Brokers.webp" alt="An image of a mysterious and suspicious person in front of a trading device, representing the signs of scam brokers">
                                        <h4 class="seventh-section-second-description">Trading on Eggshells: Tell-tale Signs of Scam Brokers</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Trading Scams</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-1" href="https://blog.tradersunited.org/highest-currency-in-the-world/">
                                        <img title="Highest Currencies in the World" alt="US dollar, Euro, Rial, and Dinar rotating around the earth, representing the highest currencies in the world" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Highest-Currencies-in-the-World.webp">
                                        <h4 class="seventh-section-second-description">Exploring the Top 10 Highest Currencies in the World in 2024</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Currencies</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-1" href="https://blog.tradersunited.org/stop-loss-and-take-profit-guide/">
                                        <img title="Forex Trading Charts" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Forex-Trading-Chart-1.webp" alt="A closeup image of a forex trading chart for the blog stop-loss and take profit in forex">
                                        <h4 class="seventh-section-second-description">Stop-Loss and Take Profit in FX: The Definition and How to Use</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Forex Trading</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-1" href="https://blog.tradersunited.org/signs-of-scam-brokers/">
                                        <img title="Signs of Scam Brokers" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Signs-of-Scam-Brokers.webp" alt="An image of a mysterious and suspicious person in front of a trading device, representing the signs of scam brokers">
                                        <h4 class="seventh-section-second-description">Trading on Eggshells: Tell-tale Signs of Scam Brokers</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Trading Scams</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="seventh-section-second-card-div-2 d-none d-lg-flex col-xl-6 p-2" data-aos="fade-left" data-aos-duration="1250">
                                    <a class="seventh-section-second-card-2" href="https://blog.tradersunited.org/what-is-lot-size-in-forex/">
                                        <img title="Different Lot Sizes" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Different-Lot-Sizes.webp" alt="Different paper houses representing the four major lot sizes in forex">
                                        <h4 class="seventh-section-second-description">What is a Lot and How Do You Calculate Your Lot Size: Forex Trading 101</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Forex Trading</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-2" href="https://blog.tradersunited.org/guide-to-cryptocurrencies/">
                                        <img title="Popular Cryptocurrencies" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Cryptocurrencies.webp" alt="Digital illustrations depicting three cryptocurrencies: Litecoin, Ethereum, and Bitcoin.">
                                        <h4 class="seventh-section-second-description">Decrypting Crypto: A Beginner-Friendly Guide to Cryptocurrencies</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Cryptocurrency, Digital Currencies</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 24, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-2" href="https://blog.tradersunited.org/major-forex-trading-sessions/">
                                        <img title="Multiple Vintage Clocks" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/05/Clocks.jpg" alt="An image of vintage clocks representing the different forex trading sessions">
                                        <h4 class="seventh-section-second-description">The Major Forex Trading Sessions: Everything You Should Know</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Forex Trading</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">May 7, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-2" href="https://blog.tradersunited.org/what-is-lot-size-in-forex/">
                                        <img title="Different Lot Sizes" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Different-Lot-Sizes.webp" alt="Different paper houses representing the four major lot sizes in forex">
                                        <h4 class="seventh-section-second-description">What is a Lot and How Do You Calculate Your Lot Size: Forex Trading 101</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Forex Trading</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 25, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-2" href="https://blog.tradersunited.org/guide-to-cryptocurrencies/">
                                        <img title="Popular Cryptocurrencies" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/04/Cryptocurrencies.webp" alt="Digital illustrations depicting three cryptocurrencies: Litecoin, Ethereum, and Bitcoin.">
                                        <h4 class="seventh-section-second-description">Decrypting Crypto: A Beginner-Friendly Guide to Cryptocurrencies</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Cryptocurrency, Digital Currencies</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">April 24, 2024</p>
                                        </div>
                                    </a>
                                    <a class="seventh-section-second-card-2" href="https://blog.tradersunited.org/major-forex-trading-sessions/">
                                        <img title="Multiple Vintage Clocks" width="168" height="95" loading="lazy" decoding="async" class="seventh-section-second-card-main-img" src="https://blog.tradersunited.org/wp-content/uploads/2024/05/Clocks.jpg" alt="An image of vintage clocks representing the different forex trading sessions">
                                        <h4 class="seventh-section-second-description">The Major Forex Trading Sessions: Everything You Should Know</h4>
                                        <div class="seventh-section-second-tag my-auto">
                                            <p class="seventh-section-second-title">Beginner Guide, Forex Trading</p>
                                        </div>
                                        <div class="seventh-section-second-time mt-auto">
                                            <img  alt="Decoration Images" loading="lazy" decoding="async" src="{{ asset ('assets/images/Home-images/seventh-section/seventh_lets-icons_time-light.webp') }}">
                                            <p class="seventh-section-second-date">May 7, 2024</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>  
                </div>
            </div>
        </section>
        <section id="eigth-section" class="eigth-section">
            <a class="eigth-section-btn" href="/register">Be a TRU Member</a>
            <div class="eigth-section-scroll-section" onclick="Be_a_TRU()">
                <div class="eigth-section-scroll-div" id="scroll-content"></div>
            </div>

            <script id="content-template" type="text/template">
                <div class="d-flex">
                    <div class="eigth-moving-text d-flex">
                        <svg class="eigth-Vector my-auto mx-5" xmlns="http://www.w3.org/2000/svg" width="42" height="77" viewBox="0 0 42 77" fill="none">
                            <path d="M0 38.5C10.6962 34.9584 19.0689 19.6101 21.002 0C22.9311 19.6101 31.3038 34.9584 42 38.5C31.3038 42.0416 22.9311 57.3899 21.002 77C19.0494 57.3899 10.6962 42.0416 0 38.5Z" fill="white"></path>
                        </svg>
                    </div>
                    <h2 class="eigth-moving-text">Join the movement.</h2>
                </div>
            </script>
        </section>
    </div>
@endsection
@section('additional-script')

<script async>
    document.addEventListener("DOMContentLoaded", () => {
        const scrollContent = document.getElementById("scroll-content");
        const template = document.getElementById("content-template").innerHTML;
        const numberOfRepeats = 3;
        for (let i = 0; i < numberOfRepeats; i++) {
            scrollContent.innerHTML += template
        }
    });
    function saveEmail() {
        var email = document.getElementById("landing-email").value;
        document.querySelector(".save-email-button").disabled = !0;
        document.getElementById("landing-email").disabled = !0;
        document.querySelector(".spinner").style.display = "block";
        document.querySelector(".save-email-button-txt").style.display = "none";
        if (validateEmail(email)) {
            fetch("/api/user-save-email", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    email: email
                })
            }).then((response) => {
                if (!response.ok) throw new Error("Network response was not ok");
                return response.json()
            }).then((data) => {
                switch (data) {
                    case 0:
                        localStorage.setItem("signupEmail", email);
                        window.location.href = "/register";
                        break;
                    case 1:
                        Swal.fire({
                            title: "Verify your Email",
                            text: `Please confirm your email address to log into TradersUnited. We've sent the verification link to ${email}.`,
                            footer: "Can’t find us? We might be in your email spam.",
                            confirmButtonText: "Okay",
                            imageUrl: "{{ asset('assets/images/auth/register/alert_1.webp') }}",
                        }).then(() => {
                            window.location.reload()
                        });
                        break;
                    case 2:
                        Swal.fire({
                            title: "Welcome Back!",
                            text: "You've already registered with TradersUnited. Please proceed to log in to get started with TRU.",
                            footer: 'Forgot your password? <a href="/forgot-password">Reset it here.</a>',
                            confirmButtonText: "Proceed to Log-In",
                            imageUrl: "{{ asset('assets/images/auth/register/alert_1.webp') }}",
                            showCloseButton: !0,
                        }).then((result) => {
                            if (result.value) {
                                window.location.href = "/login"
                            } else {
                                document.getElementById("landing-email").value = "";
                                document.querySelector(".save-email-button").disabled = !1;
                                document.getElementById("landing-email").disabled = !1;
                                document.querySelector(".spinner").style.display = "none";
                                document.querySelector(".save-email-button-txt").style.display = "block"
                            }
                        });
                        break;
                    case 3:
                        alert("You can't use this Email. Please provide another email.");
                        break;
                    default:
                        alert("Unexpected response from the server.")
                }
            }).catch((error) => {
                Swal.fire({
                    title: "Please try again",
                    text: "Oh, snap! An unexpected error occurred while we were verifying your registration. Please register again.",
                    footer: 'If this happens again, please try registering again at a later time. Got a question? Contact our Support Team at <a href="mailto:support@tradersunited.org">support@tradersunited.org</a>',
                    confirmButtonText: "Confirm",
                    imageUrl: "{{ asset('assets/images/auth/error.webp') }}",
                    imageAlt: "Custom image",
                });
                document.querySelector(".save-email-button").disabled = !1;
                document.getElementById("landing-email").disabled = !1;
                document.querySelector(".spinner").style.display = "none";
                document.querySelector(".save-email-button-txt").style.display = "block"
            })
        } else {
            Swal.fire({
                title: "Invalid Email Address",
                text: "The email address you entered is not valid. Please double-check the format and ensure it includes a valid domain.",
                confirmButtonText: "Confirm",
                imageUrl: "{{ asset('assets/images/auth/register/alert_0.webp') }}",
                imageAlt: "Custom image",
            });
            document.querySelector(".save-email-button").disabled = !1;
            document.getElementById("landing-email").disabled = !1;
            document.querySelector(".spinner").style.display = "none";
            document.querySelector(".save-email-button-txt").style.display = "block"
        }
    }
    function validateEmail(email) {
        return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(String(email).toLowerCase())
    }
    function Be_a_TRU() {
        window.location.href = "/register"
    } 
</script>
@endsection 