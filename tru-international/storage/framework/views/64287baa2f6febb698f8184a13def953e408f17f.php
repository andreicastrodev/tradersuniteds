<style type="text/css"> 
    .h3,.rating-h3{
        font-size:64px;
        line-height:144px;
        font-weight:700
    }
    *,.row{
        margin:0
    }
    .h3,.h8,.rating-h3{
        font-weight:700
    }
    .lading-section-text-div,.landing-section,.preloader,.preloader-content{
        display:flex;
    }
    *{
        padding:0;
        box-sizing:border-box
    }
    @font-face{
        font-family:'Schibsted Grotesk';
        src:url({
            {
                asset('assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2')
            }
        }
        ) format('woff2');
        font-weight:400 900;
        font-style:normal,italic;
        font-display:swap
    }
    .rating-h3{
        color:#e7aa2d
    }
    .h8{
        font-size:32px;
        line-height:40px
    }
    .padding-gap{
        padding:24px 12px
    }
    .main{
        background-color:#fff;
        transition:background-color 1s;
        border-radius:0 0 48px 48px;
        overflow:hidden;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px
    }
    body{
        font-style:normal;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    [data-aos][data-aos][data-aos-duration='4000'],[data-aos][data-aos][data-aos-duration='5000'],[data-aos][data-aos][data-aos-duration='6000'],[data-aos][data-aos][data-aos-duration='7000'],body[data-aos-duration='5000'] [data-aos],body[data-aos-duration='6000'] [data-aos],body[data-aos-duration='7000'] [data-aos]{
        transition-duration:4s,5s,6s,7s
    }
    [data-aos][data-aos][data-aos-delay='4000'],[data-aos][data-aos][data-aos-delay='5000'],[data-aos][data-aos][data-aos-delay='6000'],[data-aos][data-aos][data-aos-delay='7000'],body[data-aos-delay='4000'] [data-aos],body[data-aos-delay='5000'] [data-aos],body[data-aos-delay='6000'] [data-aos],body[data-aos-delay='7000'] [data-aos]{
        transition-delay:4s,5s,6s,7s
    }
    .preloader-content-text{
        color:#fff;
        font-size:160px;
        font-weight:700;
        line-height:normal
    }
    .i,.i:before{
        font-weight:700!important
    }
    .preloader-content-text span{
        color:#1681c2;
        font-size:160px;
        font-weight:400;
        line-height:normal
    }
    .i{
        color:#e7aa2d!important;
        position:relative
    }
    .i:before{
        content:"ı";
        position:absolute;
        color:#fff
    }
    .typed-cursor{
        opacity:0!important
    }
    .preloader{
        background-color:#131313;
        position:fixed;
        width:100%;
        z-index:100;
        height:100vh;
        transition:top 1s;
        top:0;
        justify-items:center;
        align-items:center
    }
    .slide-up{
        top:-100vh
    }
    .preloader-content{
        justify-items:center;
        align-items:center;
        gap:32px;
        flex-wrap:wrap;
        z-index:999999!important
    }
    .landing-section{
        position:relative;
        flex-direction:column
    }
    .first-section{
        background:#131313
    }
    .landing-img-background{
        min-width:1856px;
        top:90px;
        position:absolute;
        left:50%;
        transform:translate(-50%,-50%)
    }
    .background-img-left{
        position:absolute
    }
    .background-img-right{
        position:absolute;
        right:0
    }
    .lading-section-text-div{
        margin-top:150px;
        max-width:1024px;
    }
    .landing-title{
        padding: 0 12px;
        padding-bottom: 24px;
        color:#121212;
        font-size:72px;
        font-weight:700;
        font-style:normal;
        line-height:normal;
        font-family:'Schibsted Grotesk',sans-serif;
        font-optical-sizing:auto
    }
    .second-sub-title{
        color:#131313;
        font-size:42px;
        font-weight:600
    }
    .landing-sub-title{
        background:linear-gradient(90deg,#0c81c1 0,#e6a92d 100%);
        -webkit-background-clip:text;
        -webkit-text-fill-color:#fff0;
        font-size:72px;
        font-weight:700;
        font-style:normal;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto;
    }
    .fourth-section-first-content-title-2 span,.fourth-section-first-content-title-3 span,.second-title span,.third-section-first-content-title-3 span{
        color:#e7aa2d
    }
    .second-section-traders-txt{
        font-weight:600;
        color:#131313;
        font-size:42px;
        line-height:1
    }
    .second-section-random-text{
        color:#b67a2d;
        font-size:42px;
        font-weight:700!important;
        line-height:1.2
    }
    .caret{
        color:#b67a2d!important;
        font-size:42px;
        font-weight:700!important;
        height:42px!important;
        width:3px!important;
        display:inline-block;
        margin:auto
    }
    .second-sub-title span{
        color:#e7aa2d;
        font-size:48px;
        line-height:1
    }
    .second-section-random-text-div{
        height:36px;
        display:inline-flex;
        justify-content:center
    }
    .email-input-div{
        border-radius:32px;
        background:#e7e7e7;
        display:flex;
        padding:6px 0 6px 10px;
        align-items:center;
        height:42px;
        max-width:400px;
        position:relative
    }
    .landing-section-email-input{
        box-shadow:none!important;
        border:none!important;
        color:#414141;
        font-size:15px!important;
        font-weight:600!important;
        background-color:#e7e7e7
    }
    .btn-get-started,.sign-up-input-btn{
        font-weight:700;
        color:#fff;
        text-align:center
    }
    .landing-section-email-input:focus{
        background-color:#e7e7e7
    }
    .email-input-section{
        margin-top:24px;
        padding:0 12px
    }
    .community-btn{
        outline:none;
        cursor:pointer;
        border:none;
        padding:.9rem 2rem;
        margin:0;
        font-family:inherit;
        font-size:inherit;
        position:relative;
        display:inline-block;
        letter-spacing:.05rem;
        font-weight:700;
        font-size:17px;
        border-radius:500px;
        overflow:hidden;
        background:#1368a6;
        color:#131313;
        border:2px solid #131313;
        text-decoration:none
    }
    .community-btn span{
        position:relative;
        z-index:10;
        transition:color 0.4s
    }
    .community-btn:hover span{
        color:#fff
    }
    .community-btn::before,.community-btn::after{
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        z-index:0
    }
    .community-btn::before{
        content:"";
        background:#c2e7fe;
        width:120%;
        left:-10%;
        transform:skew(30deg);
        transition:transform 0.4s cubic-bezier(.3,1,.8,1)
    }
    .community-btn:hover::before{
        transform:translate3d(100%,0,0)
    }
    .dispute-btn{
        outline:none;
        cursor:pointer;
        border:none;
        padding:.9rem 2rem;
        margin:0;
        font-family:inherit;
        font-size:inherit;
        position:relative;
        display:inline-block;
        letter-spacing:.05rem;
        font-weight:700;
        font-size:17px;
        border-radius:500px;
        overflow:hidden;
        background:#f17727;
        color:#131313;
        border:2px solid #131313;
        text-decoration:none
    }
    .dispute-btn span{
        position:relative;
        z-index:10;
        transition:color 0.4s
    }
    .dispute-btn:hover span{
        color:#fff
    }
    .dispute-btn::before,.dispute-btn::after{
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        z-index:0
    }
    .dispute-btn::before{
        content:"";
        background:#fff8cb;
        width:120%;
        left:-10%;
        transform:skew(30deg);
        transition:transform 0.4s cubic-bezier(.3,1,.8,1)
    }
    .dispute-btn:hover::before{
        transform:translate3d(100%,0,0)
    }
    .education-btn{
        outline:none;
        cursor:pointer;
        border:none;
        padding:.9rem 2rem;
        margin:0;
        font-family:inherit;
        font-size:inherit;
        position:relative;
        display:inline-block;
        letter-spacing:.05rem;
        font-weight:700;
        font-size:17px;
        border-radius:500px;
        overflow:hidden;
        background:#569e4c;
        color:#131313;
        border:2px solid #131313;
        text-decoration:none
    }
    .education-btn span{
        position:relative;
        z-index:10;
        transition:color 0.4s
    }
    .education-btn:hover span{
        color:#fff
    }
    .education-btn::before,.education-btn::after{
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        z-index:0
    }
    .education-btn::before{
        content:"";
        background:#ddffd9;
        width:120%;
        left:-10%;
        transform:skew(30deg);
        transition:transform 0.4s cubic-bezier(.3,1,.8,1)
    }
    .education-btn:hover::before{
        transform:translate3d(100%,0,0)
    }
    .profit-sharing-btn{
        outline:none;
        cursor:pointer;
        border:none;
        padding:.9rem 2rem;
        margin:0;
        font-family:inherit;
        font-size:inherit;
        position:relative;
        display:inline-block;
        letter-spacing:.05rem;
        font-weight:700;
        font-size:17px;
        border-radius:500px;
        overflow:hidden;
        background:#3D456D;
        color:#131313;
        border:2px solid #131313;
        text-decoration:none
    }
    .profit-sharing-btn span{
        position:relative;
        z-index:10;
        transition:color 0.4s
    }
    .profit-sharing-btn:hover span{
        color:#fff
    }
    .profit-sharing-btn::before,.profit-sharing-btn::after{
        position:absolute;
        top:0;
        left:0;
        width:100%;
        height:100%;
        z-index:0
    }
    .profit-sharing-btn::before{
        content:"";
        background:#E1E6FF;
        width:120%;
        left:-10%;
        transform:skew(30deg);
        transition:transform 0.4s cubic-bezier(.3,1,.8,1)
    }
    .profit-sharing-btn:hover::before{
        transform:translate3d(100%,0,0)
    }
    .btn-get-started{
        z-index:10;
        margin-top:48px;
        margin-bottom:24px;
        padding:13px 68px;
        justify-content:center;
        align-items:center;
        gap:12px;
        border-radius:64px;
        font-size:15px;
        background-image:linear-gradient(to right,#f17727 0,#ffc400 51%,#f17727 100%);
        transition:.5s;
        background-size:200% auto;
        display:block
    }
    .btn-get-started:hover{
        background-position:right center;
        color:#fff;
        text-decoration:none
    }
    .btn-get-started:focus{
        outline:0;
        color:#fff
    }
    .landing-card-title{
        font-size:20px;
        font-weight:400;
        color:rgb(13 18 22 / .7)
    }
    .lading-section-card-div{
        display:flex;
        flex-direction:column;
        position:absolute;
        overflow:visible;
        left:50%;
        transform:translate(-50%,0)
    }
    .landing-section-first-div-1{
        text-decoration:none;
        display:flex;
        flex-direction:column;
        min-height:100%;
        border-radius:12px;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        background:#c2e7fe;
        overflow:hidden;
        position:absolute;
        transition:.3s ease-in-out;
        cursor:pointer;
        width:350px!important
    }
    .swiper-wrapper{
        width:1800px
    }
    .landing-section-first-div-2,.landing-section-first-div-3{
        flex-direction:column;
        min-height:100%;
        border-radius:12px;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        transition:.3s ease-in-out;
        width:350px!important;
        position:absolute;
        display:flex;
        overflow:hidden;
        cursor:pointer;
        text-decoration:none
    }
    .landing-section-first-div-1:hover,.landing-section-first-div-2:hover,.landing-section-first-div-3:hover,.landing-section-first-div-4:hover{
        scale:1.1;
        animation:2s forwards remove-overflow
    }
    .landing-section-first-div-2{
        background:#E1E6FF
    }
    .landing-section-first-div-3{
        background:#fff8cb
    }
    .landing-section-first-div-4{
        text-decoration:none;
        display:flex;
        flex-direction:column;
        min-height:100%;
        border-radius:12px;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        background:#ddffd9;
        position:absolute;
        overflow:hidden;
        transition:.3s ease-in-out;
        cursor:pointer;
        width:350px!important
    }
    .landing-section-first-content-title{
        color:#131313;
        font-size:24px;
        font-weight:700;
        margin-bottom:24px
    }
    .fourth-section-first-content-title-3 span-2,.landing-section-first-content-title span,.third-section-first-content-title span{
        color:#1681c2
    }
    .landing-section-first-content-description{
        color:#fff;
        font-size:14px;
        font-weight:300;
        line-height:24px;
        margin-top:36px
    }
    .card-data,.card-data-2,.card-data-3,.card-data-4{
        border-radius:1rem;
        width:90%;
        padding:24px;
        background:#f7f7f7;
        margin:auto;
        left:0;
        right:0;
        position:absolute;
        bottom:-9rem;
        opacity:0;
        z-index:999;
        transition:opacity 1s 1s;
        color:#000;
        font-size:14px;
        font-weight:400;
        box-shadow:rgb(50 50 105 / .15) 0 2px 5px 0,rgb(0 0 0 / .05) 0 1px 1px 0
    }
    .landing-section-first-div-1:not(:hover),.landing-section-first-div-2:not(:hover),.landing-section-first-div-3:not(:hover),.landing-section-first-div-4:not(:hover){
        animation:2s forwards show-overflow
    }
    .landing-section-first-div-1:hover .card-data,.landing-section-first-div-2:hover .card-data-2,.landing-section-first-div-3:hover .card-data-3,.landing-section-first-div-4:hover .card-data-4{
        animation:1s forwards show-data;
        opacity:1;
        transition:opacity .3s
    }
    .landing-section-first-div-1:not(:hover) .card-data,.landing-section-first-div-2:not(:hover) .card-data-2,.landing-section-first-div-3:not(:hover) .card-data-3,.landing-section-first-div-4:not(:hover) .card-data-4{
        animation:1s forwards remove-data
    }
    .caret{
        animation:1s infinite blink;
        margin-left:5px;
        background-color:#b67a2d
    }
    .swiper-pagination-bullet{
        width:75px!important;
        height:10px!important;
        border-radius:5px!important
    }
    .swiper-pagination-bullet:first-child{
        background:#1681c2!important
    }
    .swiper-pagination-bullet:nth-child(2){
        background: #f17726 !important;
    }
    .swiper-pagination-bullet:nth-child(3){
        background:#569e4c!important
    }
    .swiper-pagination-bullet:nth-child(4){
        background:#f17726!important
    }
    .second-section-content-container{
        padding-bottom:118px
    }
    .second-section-advertisment-container{
        width:900px;
        height:90px;
        background:#858585;
        margin-top:48px
    }
    .second-section-title{
        color:#e7aa2d;
        height:52px;
        font-size:42px;
        font-weight:700
    }
    .second-section-description{
        color:#fff;
        font-size:14px;
        font-weight:400;
        line-height:36px;
    }
    .second-section-div{
        display:flex;
        justify-content:space-between;
        align-items:center;
        background-color:#131313;
        max-width:1000px;
        margin:auto;
        padding: 24px 12px 32px;
        border-radius:48px;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px
    }
    .fifth-section,.fourth-section,.sixth-section,.third-section{
        position:relative;
        padding-bottom:118px
    }
    .eigth-section-container,.fifth-section-container,.fourth-section-container,.seventh-section-container,.sixth-section-container,.third-section-container{
        max-width:1024px
    }
    .container-fluid,.fourth-section-first-content-description-3-img{
        padding:0!important
    }
    .third-section-first-div{
        margin-top:-118px;
        height:auto;
        padding: 92px 64px;
        border-radius:48px;
        background:#9ad9ff
    }
    .third-section-second-div,.third-section-third-div-3{
        padding:64px;
        min-height:100%;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        border-radius:48px
    }
    .third-section-first-content-title{
        color:#131313;
        font-weight:700;
        font-size:42px
    }
    .fourth-section-first-content-description-3,.sixth-section-first-content-description-3,.third-section-first-content-description{
        color:rgb(13 18 22 / .7);
        font-size:16px;
        font-weight:300
    }
    .third-section-second-div{
        background:#1681c2
    }
    .fourth-section-first-content-title-2,.third-section-first-content-title-2,.third-section-first-content-title-3{
        color:#fff;
        font-size:42px;
        font-weight:600
    }
    .third-section-first-content-title-2 span{
        color:#9ad9ff
    }
    .eigth-section-first-content-description,.fourth-section-first-content-description-2,.sixth-section-first-content-description-2,.third-section-first-content-description-2,.third-section-first-content-description-3{
        color:rgb(255 255 255 / .7);
        font-size:16px;
        font-weight:300
    }
    .third-section-third-div-3{
        background:#131313
    }
    .third-section-ads-1,.third-section-ads-2{
        position:absolute;
        top:480px;
        width:120px;
        height:600px;
        background:#858585
    }
    .second-img-background{
        min-width:1400px;
        position:absolute;
        left:50%;
        transform:translate(-50%,-50%)
    }
    .third-section-ads-1{
        left:56px;
        flex-shrink:0
    }
    .third-section-ads-2{
        right:56px;
        flex-shrink:0
    }
    .fourth-section-first-div{
        margin-top:-118px;
        height:auto;
        padding:92px;
        border-radius:48px;
        background:#ffca5d
    }
    .fifth-section-first-content-title,.fourth-section-first-content-title,.seventh-section-first-content-title,.sixth-section-first-content-title{
        color:#131313;
        font-size:42px;
        font-weight:700
    }
    .fourth-section-first-content-title span{
        color:#b17b0d
    }
    .fourth-section-first-content-description{
        color:rgb(13 18 22 / .7);
        font-size:16px;
        font-weight:400;
        max-width:578px
    }
    .fourth-section-second-div{
        background:#131313;
        padding:64px;
        border-radius:48px;
        min-height:100%;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        overflow:hidden
    }
    .fourth-section-third-div-3{
        background:#fff;
        border-radius:48px;
        min-height:100%;
        position:relative;
        overflow:hidden;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px
    }
    .fourth-section-first-content-title-3{
        color:#414141;
        font-size:42px;
        font-weight:600
    }
    .fourth-section-first-content-3{
        padding:64px;
    }
    .fifth-section-first-div{
        margin-top:-118px;
        height:auto;
        padding:92px 0 92px 64px;
        border-radius:48px;
        background:#fff
    }
    .fifth-button{
        text-decoration:none;
        max-width:325px;
        background:linear-gradient(90deg,#ffc400 -1.92%,#f17727 63.45%);
        color:#fff;
        font-family:inherit;
        padding:.5em;
        padding-left:1.2em;
        font-size:15px;
        font-weight:700;
        border-radius:64px;
        border:none;
        letter-spacing:.05em;
        display:flex;
        align-items:center;
        overflow:hidden;
        position:relative;
        height:2.8em;
        padding-right:3.3em;
        cursor:pointer;
        transition:all 0.6s cubic-bezier(.23,1,.32,1)
    }
    .fifth-button .icon{
        background:#fff;
        margin-left:1em;
        position:absolute;
        display:flex;
        align-items:center;
        justify-content:center;
        height:2.2em;
        width:2.2em;
        border-radius:10em;
        right:.3em;
        transition:all 0.6s cubic-bezier(.23,1,.32,1)
    }
    .fifth-button:hover .icon{
        width:calc(100% - 0.6em)
    }
    .fifth-button:hover{
        color:#fff
    }
    .fifth-button .icon svg{
        width:1.1em;
        transition:transform 0.3s;
        color:#f17727
    }
    .fifth-button:hover .icon svg{
        transform:translateX(.1em)
    }
    .fifth-button:active .icon{
        transform:scale(.9)
    }
    .fifth-section-first-content-title span,.seventh-section-first-content-title span{
        color:#569e4c
    }
    .fifth-section-first-content-description,.sixth-section-first-content-description{
        color:rgb(13 18 22 / .7);
        font-size:16px;
        font-weight:300;
        max-width:578px
    }
    .eigth-section-third-content,.fifth-section-third-content,.fifth-section-third-content-button-2,.swiper-pagination{
        display:none
    }
    .fifth-section-second-content{
        position:relative;
        background-image:url(./assets/images/Home-images/fifth-section/fifth_pictures.webp);
        background-size:contain;
        background-position:center;
        overflow:visible!important;
        background-repeat:no-repeat
    }
    .fifth-section-second-content img{
        border-radius:999px
    }
    .fifth-section-second-content-comment{
        flex-shrink:0;
        border-radius:24px;
        background:#fff;
        box-shadow:0 12px 24px 0 rgb(0 0 0 / .1);
        padding:24px;
        z-index:1;
        max-width:500px
    }
    .fifth-section-second-content-profile,.seventh-section-second-content-profile{
        margin-right:18px
    }
    .fifth-section-second-content-profile img,.seventh-section-second-content-profile img{
        width:60px;
        height:60px;
        flex-shrink:0
    }
    .fifth-section-second-content-username{
        color:#1681c2;
        margin-top:9px;
        font-size:16px;
        font-weight:700
    }
    .fifth-section-second-content-platform{
        color:#414141;
        font-size:15px;
        font-weight:500
    }
    .fifth-section-second-content-comments{
        width:auto;
        margin-top:20px;
        color:#131313;
        font-size:14px;
        font-weight:300
    }
    .fifth-section-advertisment-container{
        width:980px;
        height:90px;
        background:#858585
    }
    .fifth-section-second-content .circle-1{
        width:182px;
        height:182px;
        position:absolute;
        bottom:100px;
        right:-50px
    }
    .fifth-section-second-content .circle-2{
        width:52px;
        height:52px;
        position:absolute;
        top:50px;
        left:-50px
    }
    .fifth-section-second-content .circle-3{
        width:26px;
        height:26px;
        position:absolute;
        bottom:50px;
        left:-25px
    }
    .fifth-section-second-content .circle-4{
        width:26px;
        height:26px;
        position:absolute;
        top:165px;
        right:225px
    }
    .image-1{
        width:168px;
        height:168px;
        position:absolute;
        top:50px;
        right:50px;
        cursor:pointer
    }
    .image-2{
        width:103px;
        height:103px;
        position:absolute;
        bottom:25px;
        right:0;
        cursor:pointer
    }
    .image-3,.image-4{
        bottom:15px;
        position:absolute;
        cursor:pointer
    }
    .image-3{
        width:81px;
        height:81px;
        right:200px
    }
    .image-4{
        width:185px;
        height:185px;
        left:20px
    }
    .image-5{
        width:65px;
        height:65px;
        position:absolute;
        top:100px;
        left:10px;
        cursor:pointer
    }
    .image-6{
        width:132px;
        height:132px;
        position:absolute;
        top:75px;
        left:125px;
        cursor:pointer
    }
    .sixth-section-first-div{
        margin-top:-118px;
        padding:92px 64px;
        border-radius:48px;
        background:#8ecb86
    }
    .sixth-section-second-div,.sixth-section-third-div-3{
        padding:64px;
        min-height:100%;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        border-radius:48px
    }
    .sixth-section-first-content-title span,.sixth-section-first-content-title-2 span{
        color:#fff
    }
    .sixth-section-second-div{
        background:#569e4c
    }
    .sixth-section-first-content-title-2{
        color:#131313;
        font-size:42px;
        font-weight:600
    }
    .sixth-section-third-div-3{
        position:relative;
        background:#fff;
        overflow:hidden
    }
    .sixth-section-first-content-title-3{
        color:#569e4c;
        font-size:42px;
        font-weight:600
    }
    .sixth-section-first-content-title-3 span{
        color:#131313
    }
    .sixth-section-first-content-phone{
        padding:0!important;
        max-width:225px
    }
    .eigth-section-second-content,.footer-section,.seventh-section{
        position:relative
    }
    .seventh-section-first-div{
        margin-top:-118px;
        height:auto;
        padding:92px 64px;
        border-radius:48px;
        background:#e6e7e7
    }
    .seventh-section-first-content-description{
        color:rgb(13 18 22 / .7);
        font-size:16px;
        font-weight:300;
        max-width:578px;
        margin-bottom:18px
    }
    .seventh-section-second-content{
        position:relative;
        max-height:420px;
        overflow:hidden
    }
    .seventh-section-second-content-comment{
        width:584px;
        height:220px;
        flex-shrink:0;
        border-radius:24px;
        background:#fff;
        box-shadow:0 12px 24px 0 rgb(0 0 0 / .1);
        padding:24px
    }
    .seventh-section-second-content-username{
        color:#1681c2;
        margin-top:9px;
        font-size:24px;
        font-weight:700
    }
    .seventh-section-second-content-platform{
        color:#414141;
        font-size:12px;
        font-weight:400
    }
    .seventh-section-second-content-comments{
        width:458px;
        margin-top:20px;
        color:#131313;
        font-size:11px;
        font-weight:300
    }
    .seventh-section-second-card-1,.seventh-section-second-card-2{
        width:220px;
        height:320px;
        border-radius:20px;
        background-color:#fff;
        box-shadow:0 12px 24px 0 rgb(0 0 0 / .1);
        padding:26px;
        margin-bottom:32px!important;
        display:flex;
        flex-direction:column;
        margin:auto;
        text-decoration:none
    }
    .seventh-section-second-card-1 img,.seventh-section-second-card-2 img{
        border-radius:9.7px
    }
    .seventh-section-second-card-div-1{
        height:calc(352px * 3);
        animation:40s linear infinite UptoDown;
        flex-direction:column;
        display:flex
    }
    .seventh-section-second-tag{
        display:flex
    }
    .seventh-section-second-tag svg{
        width:10px;
        margin-top:5px;
        margin-right:5px
    }
    .seventh-section-second-card-div-2{
        height:calc(352px * 3);
        animation:20s linear infinite DowntoUp;
        position:absolute;
        left:250px;
        flex-direction:column
    }
    .seventh-section-second-time{
        margin-top:20px;
        display:flex
    }
    .seventh-section-second-time img{
        width:19.392px;
        height:19.392px
    }
    .seventh-section-second-date{
        color:#131313;
        font-size:10px;
        font-weight:400;
        line-height:19.392px;
        margin-left:3px
    }
    .seventh-section-second-title{
        color:#1681c2;
        font-size:12px;
        font-weight:600;
        line-height:19.392px
    }
    .seventh-section-second-description{
        margin-top:10px;
        margin-bottom:5px;
        color:#131313;
        font-size:13px;
        font-weight:700;
        line-height:19.392px
    }
    .seventh-section-btn{
        width:245px;
        text-decoration:none;
        background:#131313;
        color:#fff;
        font-family:inherit;
        padding:.35em;
        padding-left:1.2em;
        font-size:17px;
        font-weight:500;
        border-radius:.9em;
        border:none;
        letter-spacing:.05em;
        display:flex;
        align-items:center;
        box-shadow:inset 0 0 1.6em -.6em #131313;
        overflow:hidden;
        position:relative;
        height:2.8em;
        padding-right:3.3em;
        cursor:pointer
    }
    .seventh-section-btn .icon{
        background:#fff;
        margin-left:1em;
        position:absolute;
        display:flex;
        align-items:center;
        justify-content:center;
        height:2.2em;
        width:2.2em;
        border-radius:.7em;
        box-shadow:.1em .1em .6em .2em #131313;
        right:.3em;
        transition:all 1s
    }
    .seventh-section-btn:hover{
        color:#fff
    }
    .seventh-section-btn:hover .icon{
        width:calc(100% - 0.6em)
    }
    .seventh-section-btn .icon svg{
        width:1.1em;
        transition:transform 0.5s;
        color:#131313
    }
    .seventh-section-btn:hover .icon svg{
        transform:translateX(.1em)
    }
    .seventh-section-btn:active .icon{
        transform:scale(.95)
    }
    .eigth-section{
        position:relative;
        padding-bottom:48px;
        border-radius:0 0 48px 48px
    }
    .eigth-section-first-div{
        margin-top:-118px;
        height:auto;
        padding:92px;
        border-radius:48px;
        background:#131313
    }
    .eigth-section-first-content-title{
        color:#fff;
        font-size:48px;
        font-weight:700
    }
    .eigth-section-first-content-button{
        display:inline-flex;
        padding:13px 68px;
        justify-content:center;
        align-items:center;
        gap:12px;
        border-radius:64px;
        background:linear-gradient(90deg,#ffc400 -1.92%,#f17727 63.45%);
        color:#fff;
        text-align:center;
        font-size:18px;
        font-weight:700;
        text-decoration:none;
        margin-top:48px
    }
    .eigth-section-second-content-img-1{
        position:absolute;
        width:582.492px;
        height:350px;
        flex-shrink:0;
        z-index:2;
        transform:translate(-50%,-50%)!important;
        left:50%;
        top:75%
    }
    .eigth-section-second-content-img-2,.eigth-section-second-content-img-3{
        position:absolute;
        flex-shrink:0;
        transform:translate(-50%,-50%)!important;
        left:50%
    }
    .eigth-section-second-content-img-2{
        width:494.699px;
        height:316.528px;
        z-index:1;
        top:50%
    }
    .eigth-section-second-content-img-3{
        width:383.644px;
        height:245.471px;
        top:30%
    }
    .eigth-section-scroll-section:hover .eigth-moving-text{
        color:#1681c2!important
    }
    .eigth-section-scroll-section:hover .eigth-Vector path{
        fill:#1681c2!important
    }
    .eigth-section-scroll-section{
        overflow:hidden;
        cursor:pointer;
        position:relative;
        height:180px
    }
    .eigth-Vector path{
        transition:fill .3s ease-in
    }
    .eigth-moving-text{
        font-size:160px;
        font-weight:700;
        line-height:180px;
        transition:color .3s ease-in
    }

    
    .cursor-btn,.eigth-section-fourth-content-button,.eigth-section-third-content-button{
        border-radius:64px;
        background:linear-gradient(90deg,#ffc400 -1.92%,#f17727 63.45%);
        padding:8px 36px;
        font-size:18px;
        font-weight:700;
        line-height:30px;
        min-width:288px;
        text-align:center;
        color:#fff
    }
    .eigth-Vector{
        width:42px;
        height:77px;
        flex-shrink:0
    }
    .eigth-section-fourth-content-button,.eigth-section-third-content-button{
        display:inline-flex;
        justify-content:center;
        align-items:center;
        width:294px;
        text-decoration:none;
        cursor:pointer
    }
    .cursor-btn{
        z-index:1;
        position:absolute;
        overflow:hidden;
        display:none;
        justify-content:center;
        align-items:center;
        gap:12px;
        transform:translate(-50%,-50%)
    }
    .eigth-section-fourth-content-button{
        position:fixed;
        z-index:999;
        top:0;
        left:0;
        transform:translate(-50%,-70%);
        pointer-events:none;
        display:none;
        width:294px
    }
    .main .eigth-section-scroll-section:hover .eigth-section-fourth-content-button{
        display:1!important
    }
    .eigth-section video{
        border-radius:25px
    }
    .carousel-indicators{
        bottom:-75px!important
    }
    .carousel-indicators [data-bs-target]{
        width:200px;
        height:100px;
        margin-left:15px;
        margin-right:15px;
        border:5px solid #fff;
        background-color:rgb(0 0 0 / .8);
        border-radius:10px
    }
    .carousel-indicators .active{
        background:0 0
    }
    .carousel-caption{
        bottom:10%!important
    }
    .eight-section-carousel-caption-paragraph{
        color:#fff;
        background-color:rgb(19 19 19 / .5);
        font-size:14px;
        font-weight:600;
        margin-bottom:18px
    }
    .eigth-section-scroll-div{
        width:calc(1671px * 2);
        animation:20s linear infinite LefttoRight;
        position:absolute;
        transform:translate(-50%,-50%);
        display:flex;
        white-space:nowrap
    }
    .swiper{
        overflow:visible;
        left:50%;
        transform:translate(-50%,-50%);
        top:215px
    }
    .swiper-slide{
        width:426px!important;
        height:320px;
        margin:0 12px
    }
    .swiper-slide img{
        display:block;
        object-fit:cover
    }
    .swiper-horizontal>.swiper-pagination-bullets,.swiper-pagination-bullets.swiper-pagination-horizontal,.swiper-pagination-custom,.swiper-pagination-fraction{
        bottom:-200px!important;
        z-index:-1
    }
    .swal2-title{
        padding:0 1em!important;
        font-weight:700
    }
    .swal2-footer,.swal2-html-container{
        font-weight:400
    }
    .swal2-cancel,.swal2-confirm{
        border:none;
        border-radius:64px!important;
        background-color:#1681c2!important;
        background:#1681c2;
        color:#fff;
        text-align:center;
        font-size:15px!important;
        font-weight:700;
        box-shadow:none
    }
    .swal2-cancel:hover:not(:disabled),.swal2-confirm:hover:not(:disabled){
        background-color:#9ad9ff!important;
        color:#fff
    }
    .swal2-cancel:focus:not(:disabled),.swal2-confirm:focus:not(:disabled){
        background-color:#1681c2!important;
        color:#fff;
        border:2px solid #1681c2;
        box-shadow:none
    }
    .sign-up-input-btn:focus:not(:disabled),.sign-up-input-btn:hover:not(:disabled){
        background:linear-gradient(90deg,#ffc400 -1.92%,#f17727 200.17%);
        color:#fff
    }
    .sign-up-input-btn{
        border:none
    }
    .sign-up-input-btn:focus:not(:disabled){
        border:1px solid #f27927
    }
    .sign-up-input-btn:disabled{
        background:linear-gradient(90deg,#e6e7e7 -126.03%,#9e9e9e 200.17%);
        color:#fff;
        border:1px solid #131313
    }
    .spinner{
        display:none;
        animation:1s linear infinite spin
    }
    @keyframes  spin{
        0%{
            transform:rotate(0)
        }
        100%{
            transform:rotate(360deg)
        }
    }
    @keyframes  show-data{
        50%{
            transform:translateY(-10rem)
        }
        100%{
            transform:translateY(-5rem)
        }
    }
    @keyframes  remove-overflow{
        to{
            overflow:initial
        }
    }
    @keyframes  remove-data{
        0%{
            transform:translateY(-5rem)
        }
        50%{
            transform:translateY(-10rem)
        }
        100%{
            transform:translateY(1.5rem)
        }
    }
    @keyframes  show-overflow{
        0%{
            overflow:initial;
            pointer-events:none
        }
        50%{
            overflow:hidden
        }
    }
    @keyframes  blink{
        0%,100%{
            opacity:1
        }
        50%{
            opacity:0
        }
    }
    @keyframes  UptoDown{
        from{
            transform:translateY(0)
        }
        to{
            transform:translateY(calc(-352px * 3))
        }
    }
    @keyframes  DowntoUp{
        from{
            transform:translateY(calc(-352px * 3))
        }
        to{
            transform:translateY(0)
        }
    }
    @keyframes  LefttoRight{
        from{
            transform:translateX(0)
        }
        to{
            transform:translateX(calc(-1671px * 2))
        }
    }
    @media (max-width:1745px){
        .swiper-wrapper{
            width:1600px
        }
        .swiper-slide{
            width:376px!important
        }
    }
    @media (max-width:1545px){
        .swiper-wrapper{
            width:1500px
        }
        .swiper-slide{
            width:351px!important
        }
    }
    @media (max-width:1440px){
        .landing-img-background{
            min-width:1475px
        }
        .swiper-pagination{
            display:block!important
        }
    }
    @media (max-width:1199px){
        .lading-section-text-div {
            margin-top: 150px;
            max-width: 768px;
            padding: 0 !important;
        }

        .landing-title {
            font-size: 52px;
        }
        .landing-sub-title {
            font-size: 52px;
        }
        .landing-card-title {
            font-size: 16px;
        }

        .second-section-div {
            max-width: 744px;
            padding: 24px 48px 32px 32px;
            border-radius: 32px;
        }
        .second-section-title {
            font-size: 42px;
        }

        .second-section-description {
            font-size: 14px;
        }

        .eigth-section-container, .fifth-section-container, .fourth-section-container, .seventh-section-container, .sixth-section-container, .third-section-container {
            max-width: 768px;
        }

        .third-section-first-div, .fourth-section-first-div, .sixth-section-first-div, .fifth-section-first-div,.seventh-section-first-div {
            padding: 64px 32px;
            border-radius: 32px;
        }

        .third-section-first-content-title, .third-section-first-content-title-2, .third-section-first-content-title-3, .fourth-section-first-content-title, .fourth-section-first-content-title-2, .fourth-section-first-content-title-3, .fifth-section-first-content-title, .sixth-section-first-content-title, .sixth-section-first-content-title-2, .sixth-section-first-content-title-3, .seventh-section-first-content-title {
            font-size: 36px;
        }
       .third-section-first-content-description, .third-section-first-content-description-2, .third-section-first-content-description-3, .fourth-section-first-content-description, .fourth-section-first-content-description-2, .fourth-section-first-content-description-3, .fifth-section-first-content-description, .sixth-section-first-content-description, .sixth-section-first-content-description-2, .sixth-section-first-content-description-3, .seventh-section-first-content-description {
            font-size: 12px;
        }

        .third-section-second-div, .third-section-third-div-3, .fourth-section-second-div, .sixth-section-second-div, .sixth-section-third-div-3 {
            padding: 32px;
            border-radius: 32px;
        }

        .fourth-section-third-div-3 {
            border-radius: 32px;
        }

        .fourth-section-first-content-3 {
            padding: 32px;
            
        }
        .fourth-section-first-content-description-3-img {
            height: auto !important;
        }


        .fifth-section-second-content-comment {
            max-width: 400px;
        }

        .sixth-section-first-content-phone {
            height: auto;
            max-width: 150px;
        }

        .seventh-section-second-card-div-2 {
            display: none !important; 
        }
        .seventh-section-second-content {
            justify-content: center;
        }

        .seventh-section-second-content {
            max-height: 325px;
        }
    }


    @media (max-width: 900px) {

        .lading-section-text-div {
            margin-top: 125px;

        }

        .landing-card-title {
            max-width: 300px;
            margin: auto;
            font-size: 14px;
        }

        .landing-sub-title {
            font-size: 46px;
        }

        .landing-title {
            font-size: 46px;
            padding-bottom: 12px;
        }

        .second-section-div {
            max-width: 674px;
            padding: 24px 24px 32px 32px;
            border-radius: 32px;
        }

        .eigth-section-container, .fifth-section-container, .fourth-section-container, .seventh-section-container, .sixth-section-container, .third-section-container {
            max-width: 700px;
        }

        .third-section-first-div, .fourth-section-first-div, .sixth-section-first-div, .fifth-section-first-div, .seventh-section-first-div {
            padding: 42px 32px;
            border-radius: 24px;
        }

        .third-section-second-div, .third-section-third-div-3, .fourth-section-second-div, .sixth-section-second-div, .sixth-section-third-div-3 {
            padding: 42px 32px;
            border-radius: 24px;
        }

        .fourth-section-third-div-3 {
            border-radius: 24px;
        }

        .fifth-section-second-content-comment {
            max-width: 350px;
        }
        .third-section-first-content-title, .third-section-first-content-title-2, .third-section-first-content-title-3, .fourth-section-first-content-title, .fourth-section-first-content-title-2, .fourth-section-first-content-title-3, .fifth-section-first-content-title, .sixth-section-first-content-title, .sixth-section-first-content-title-2, .sixth-section-first-content-title-3, .seventh-section-first-content-title {
            font-size: 32px;
        }

        .second-title-container {
            text-align: center;
        }

        .second-section-random-text-div {
            display: block;
        }
    }

    @media (max-width: 767px) {
        .second-section-div {
            max-width: 500px;
            padding: 24px;
            border-radius: 24px;
        }

        .eigth-section-container, .fifth-section-container, .fourth-section-container, .seventh-section-container, .sixth-section-container, .third-section-container {
            max-width: 524px;
        }

        .fourth-section-third-div-3 {
            border-radius: 12px;
        }

        .fifth-section-second-content {
            height: 350px;
        }

        .fifth-section-second-content-comment {
            flex-direction: column;
        }

        .sixth-section-first-content-phone {
            height: auto;
            max-width: 225px;
        }

        .lading-section-text-div {
            max-width: 450px;
        }

        .fifth-section-second-content-comment {
            max-width: 100%;
        }

        .eigth-section {
            padding-bottom: 12px;
        }


    }

    @media (max-width: 424px) {
        .second-section-div {
            border-radius: 12px;
        }
        .lading-section-text-div {
            margin-top: 100px;
        }

        .landing-sub-title {
            font-size: 40px;
        }

        .landing-title {
            font-size: 40px;
            padding-bottom: 12px;
        }

        .third-section-first-div, .fourth-section-first-div, .sixth-section-first-div, .fifth-section-first-div, .seventh-section-first-div {
            padding: 24px;
        }
        .third-section-second-div, .third-section-third-div-3, .fourth-section-second-div, .sixth-section-second-div, .sixth-section-third-div-3 {
            padding: 24px;
        }

        .fourth-section-first-content-3 {
            padding-top: 24px;
            padding-right: 24px;
            padding-left: 24px;
        }

        .main {
            border-radius: 0 0 24px 24px;
        }
    }

    @media (max-width: 767px) {
        .third-section-first-div, .fourth-section-first-div, .sixth-section-first-div, .fifth-section-first-div, .seventh-section-first-div {
            border-radius: 12px;
        }
        .third-section-second-div, .third-section-third-div-3, .fourth-section-second-div, .sixth-section-second-div, .sixth-section-third-div-3 {
            border-radius: 12px;
        }


    }
    /* @media (max-width:1024px){
        .fifth-section,.fourth-section,.seventh-section,.sixth-section,.third-section{
            padding-bottom:24px
        }
        .fourth-section-first-content-description-3-img{
            height:auto
        }
        .second-section-div{
            border-radius:24px
        }
        .eigth-section-first-div,.fifth-section-first-div,.fourth-section-first-div,.fourth-section-second-div,.seventh-section-first-div,.sixth-section-first-div,.sixth-section-second-div,.sixth-section-third-div-3,.third-section-first-div,.third-section-second-div,.third-section-third-div-3{
            padding:64px 32px;
            border-radius:24px;
            margin-top:-18px!important
        }
        .eigth-section-first-content-title,.fifth-section-first-content-title,.fourth-section-first-content-title,.fourth-section-first-content-title-2,.fourth-section-first-content-title-3,.seventh-section-first-content-title,.sixth-section-first-content-title,.sixth-section-first-content-title-2,.sixth-section-first-content-title-3,.third-section-first-content-title,.third-section-first-content-title-2,.third-section-first-content-title-3{
            font-size:42px;
            line-height:normal
        }
        .eigth-section-first-content-description,.fifth-section-first-content-description,.fourth-section-first-content-description,.fourth-section-first-content-description-2,.fourth-section-first-content-description-3,.seventh-section-first-content-description,.sixth-section-first-content-description,.sixth-section-first-content-description-2,.sixth-section-first-content-description-3,.third-section-first-content-description,.third-section-first-content-description-2,.third-section-first-content-description-3{
            font-size:14px
        }
        .main{
            border-radius:0 0 24px 24px
        }
        .fourth-section-second-div,.fourth-section-third-div-3,.sixth-section-second-div,.sixth-section-third-div-3,.third-section-second-div,.third-section-third-div-3{
            height:100%
        }
        .fourth-section-third-div-3,.sixth-section-third-div-3{
            border-radius:24px;
            margin-top:-18px!important
        }
        .fourth-section-first-content-3{
            padding-top:64px;
            padding-right:32px;
            padding-left:32px
        }
        .second-section-content-container{
            padding-left:12px;
            padding-right:12px;
            padding-bottom:24px
        }
        .fifth-section-second-content-comment{
            flex-direction:column
        }
    }
    @media (max-width:767px){
        .second-title-div{
            margin-bottom:120px!important
        }
        .second-title-container{
            width:auto!important
        }
        .second-section-traders-txt,.second-sub-title{
            display:block!important
        }
        .fifth-section-first-div,.fourth-section-first-content-3,.fourth-section-first-div,.fourth-section-second-div,.sixth-section-first-div,.sixth-section-second-div,.sixth-section-third-div-3,.third-section-first-div,.third-section-second-div,.third-section-third-div-3{
            padding:48px
        }
        .fourth-section-first-content-3{
            padding-bottom:0!important
        }
        .fifth-section-second-content{
            height:300px;
            background-image:none!important;
            background:#569e4c;
            border-radius:24px
        }
        .fourth-section-second-div,.sixth-section-second-div{
            height:100%
        }
        .footer-socials{
            display:none!important
        }
        .small-screen{
            display:flex
        }
    }
    @media (max-width:624px){
        .carousel-indicators [data-bs-target]{
            width:150px;
            height:75px
        }
        .carousel-indicators{
            bottom:-50px!important
        }
    }
    @media (max-width:500px){
        .carousel-indicators [data-bs-target]{
            width:100px;
            height:50px
        }
        .lading-section-text-div{
            margin-top:100px
        }
        .eigth-section {
            padding-bottom: 24px;
        }
        .eigth-section-scroll-div {
            width: calc(1288px* 2);
        }
        .eigth-moving-text{
            font-size:120px;
            font-weight:700;
            line-height:140px;
            transition:color .3s ease-in
        }
        .eigth-section-scroll-section {
            overflow: hidden;
            cursor: pointer;
            position: relative;
            height: 140px;
        }
        @keyframes  LefttoRight{
            from{
                transform:translateX(0)
            }
            to{
                transform:translateX(calc(-1288px * 2))
            }
        }
    }
    @media (max-width:425px){
        .eigth-section-first-div,.fifth-section-first-div,.fourth-section-first-content-3,.fourth-section-first-div,.fourth-section-second-div,.sixth-section-first-div,.sixth-section-second-div,.sixth-section-third-div-3,.third-section-first-div,.third-section-second-div,.third-section-third-div-3{
            padding:24px
        }
        .fourth-section-first-content-img img,.sixth-section-first-content-img img,.third-section-first-content-img-1 img{
            width:100%;
            height:100%
        }
    }
    @media (max-width:1150px){
        .landing-title{
            font-size:62px
        }
        .landing-sub-title{
            font-size:62px
        }
    }
    @media (max-width:650px){
        .landing-title{
            font-size:48px
        }
        .landing-sub-title{
            font-size:48px
        }
        .lading-section-text-div{
            margin-top:100px
        }
    }
    @media (max-width:530px){
        .lading-section-text-div{
            padding:0 24px
        }
    }
    @media (max-width:480px){
        .landing-title{
            font-size:36px
        }
        .landing-sub-title{
            font-size:36px
        }
        .lading-section-text-div{
            padding:0
        }
    } */
    
    .sixth-section-third-div-3{
        padding-bottom:0 !important;

    }
</style> <?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/homepage_css.blade.php ENDPATH**/ ?>