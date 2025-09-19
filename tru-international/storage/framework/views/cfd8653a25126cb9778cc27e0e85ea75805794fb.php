<style> 
    *{
        margin:0;
        padding:0;
        box-sizing:border-box
    }
    .Be-a-TRU-btn{
        border-radius:64px;
        background:linear-gradient(90deg,#ffc400 -1.92%,#f17727 63.45%);
        display:inline-flex;
        padding:13px 68px;
        justify-content:center;
        align-items:center;
        gap:12px;
        color:#fff;
        text-align:center;
        font-size:15px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto;
        text-decoration:none;
        cursor:pointer;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px
    }
    .Be-a-TRU-btn:hover{
        color:#fff;
        background:#ffc400
    }
    -show-more{
        cursor:pointer
    }
    .ct-sixth-section .row{
        margin:0
    }
    .ct-sixth-section-container{
        max-width: 1024px;
        padding: 24px 12px;
    }
    .ct-sixth-section-first-div {
        padding: 0px 64px;
    }
    .main{
        background-color:#f7f7f7;
        transition:background-color 0.5s;
        border-radius:0 0 48px 48px;
        overflow:hidden
    }
    body{
        font-style:normal;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    @media (max-width: 1024px){
        .main{
            border-radius:0 0 24px 24px
        }
    }
    .ct-landing-section {
        display: flex;
        position: relative;
        border-radius: 0 0 48px 48px;
        min-height: 825px;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-2560.webp')); ?>');
        
    }
    @media (max-width: 2000px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-2000.webp')); ?>');
            min-height: 650px;
        }
    }
    @media (max-width: 1800px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-1800.webp')); ?>');
            min-height: 575px;
        }
    }
    @media (max-width: 1600px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-1600.webp')); ?>');
            min-height: 500px;
            
        }
    }
    @media (max-width: 1400px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-1400.webp')); ?>');
            min-height: 450px;
        }
    }
    @media (max-width: 1200px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-1200.webp')); ?>');
            min-height: 375px;
        }
    }
    @media (max-width: 1000px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-1000.webp')); ?>');
            min-height: 325px;
        }
    }
    @media (max-width: 800px) {
        .ct-landing-section {
            background-image: url('<?php echo e(asset('assets/images/CT-images/landing-section/background-800.webp')); ?>');
            min-height: 250px;
        }
    }
    .ct-landing-section-container{
        max-width:1024px;
        height: 100%;
        margin: auto !important;    
        width: 100%;
        padding: 24px;
    }
    .ct-landing-section-first-div{
        margin:auto;
        width: 100%;
    }
    .ct-landing-section-first-content-txt{
        flex-direction:column
    }
    .ct-landing-section-first-content-title{
        color:#FDB607;
        font-size:48px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-landing-section-first-content-description{
        color:rgb(255 255 255 / .7);
        font-size:24px;
        font-style:normal;
        font-weight:400;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-landing-section-first-content-img img{
        max-height:330px
    }
    @media (max-width:1024px){
        .ct-landing-section{
            border-radius:0 0 24px 24px
        }
    }
    @media (max-width:767px){
        .ct-landing-section-first-content-txt{
            margin:auto
        }
        .ct-landing-section-first-content-description{
            margin:auto
        }
        .Be-a-TRU-btn{
            margin:auto
        }
        .ct-landing-section-first-content-title{
            font-size:36px;
            text-align:center
        }
        .ct-landing-section-first-content-description{
            font-size:14px
        }
        .ct-landing-section{
            max-height:450px
        }
        .ct-landing-section-first-content-img img{
            max-height:250px;
            width:300px!important
        }
    }
    .ct-second-third-section{
        position:relative
    }
    .ct-second-section-container{
        max-width:1024px;
        height:100%;
        padding: 24px 12px;
    }
    .ct-second-section-first-div{
        background-color:#f7f7f7;
        border-radius:48px;
        padding: 0px 64px !important;
    }
    .ct-second-section-first-content-title{
        color:#131313;
        max-width:400px;
        font-size:42px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-second-section-first-content-title span{
        color:#1681c2
    }
    .ct-second-section-first-content-description{
        color:rgb(13 18 22 / .7);
        font-size:16px;
        font-style:normal;
        font-weight:300;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-second-section-first-content-img{
        position:relative
    }
    .ct-second-section-first-message-1{
        position:absolute;
        right:-50px;
        bottom:10px
    }
    .ct-second-section-first-message-2{
        position:absolute;
        right:-50px;
        bottom:120px
    }
    .ct-second-section-first-message-3{
        position:absolute;
        right:-50px;
        bottom:215px
    }
    @media (max-width:1024px){
        .ct-second-section-first-content-description{
            font-size:14px;
            font-style:normal
        }
        .ct-second-section-first-content-title{
            font-size:42px
        }
        .ct-second-section-first-div{
            border-radius:24px;
            padding:48px 24px
        }
    }
    @media (max-width:767px){
        .ct-second-section-first-content-img{
            max-width:425px
        }
    }
    @media (max-width:425px){
        .ct-second-section-first-div{
            padding:24px!important
        }
    }
    .ct-third-third-section{
        position:relative
    }
    .ct-third-section-container{
        max-width:1024px;
        height:100%;
        padding: 24px 12px;
    }
    .ct-third-section-first-div{
        border-radius:48px;
        padding:92px 64px !important;
        background-color:#fff;
        box-shadow:rgb(0 0 0 / .24) 0 3px 8px;
        overflow:hidden
    }
    .ct-third-section-first-content-title{
        color:#131313;
        font-size:42px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto;
        margin-bottom:20px
    }
    .ct-third-section-first-content-title span{
        color:#63a859
    }
    .ct-third-section .accordion-button{
        color:#131313;
        font-size:18px;
        font-style:normal;
        font-weight:600;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-third-section .accordion-button:not(.collapsed){
        background-color:#fff!important;
        color:#63a859!important
    }
    .ct-third-section .accordion-button:focus{
        box-shadow:none;
        border-bottom:1px solid #414141
    }
    .ct-third-section .accordion-body{
        font-size:15px;
        font-style:normal;
        font-weight:300;
        color:rgb(13 18 22 / .7);
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-third-section .accordion-button:focus{
        z-index:3;
        border-color:var(--bs-accordion-btn-focus-border-color);
        outline:0;
        box-shadow:var(--bs-accordion-btn-focus-box-shadow)
    }
    .ct-third-section .accordion-button::after{
        background-image:url("<?php echo e(asset("assets/images/CT-images/third-section/plus.webp")); ?>") !important;
        width:24px!important;
        height:24px!important
    }
    .ct-third-section .accordion-button:not(.collapsed)::after{
        background-image:url("<?php echo e(asset("assets/images/CT-images/third-section/minus.webp")); ?>") !important;
        transform:rotate(180deg);
        width:24px!important;
        height:24px!important
    }
    @media (max-width:1024px){
        .ct-third-section-container{
            padding-left:12px;
            padding-right:12px
        }
        .ct-third-section .accordion-button{
            font-size:14px
        }
        .ct-third-section .accordion-body{
            font-size:12px
        }
    }
    @media (max-width:1024px){
        .ct-third-section-container{
            padding-top:24px
        }
        .ct-second-section-first-content-description{
            font-size:14px;
            font-style:normal
        }
        .ct-third-section-first-content-title{
            font-size:42px
        }
        .ct-third-section-first-div{
            border-radius:24px;
            padding:48px 24px
        }
        .ct-third-section-first-content-img video{
            max-width:350px
        }
    }
    @media (max-width:767px){
        .ct-second-section-first-content-img{
            max-width:425px
        }
    }
    @media (max-width:500px){
        .ct-third-section-first-content-title{
            font-size:28px
        }
        .ct-third-section-first-content-img img{
            width:200px;
            height:200px
        }
    }
    .ct-fourth-section{
        background-image:url("<?php echo e(asset("assets/images/RPP-images/fifth-section/background.webp")); ?>");
        background-position-x:center;
        background-repeat:no-repeat;
        position:relative;
        background-size:cover;
        padding-bottom:524px;
    }
    .ct-fourth-section-title{
        padding-top:41px;
        color:#131313;
        text-align:center;
        font-size:42px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .rpp-landing-section-first-div{
        margin-top:auto
    }
    .ct-fourth-section-container{
        position:relative
    }
    .swiper{
        width:1920px;
 
        position:absolute;
        left:50%;
        transform:translate(-50%,-50%);
        top:200px;
        overflow:visible!important
    }
    .swiper-pagination{
        bottom:-50px
    }
    .swiper-horizontal>.swiper-pagination-bullets,.swiper-pagination-bullets.swiper-pagination-horizontal,.swiper-pagination-custom,.swiper-pagination-fraction{
        bottom:-50px!important
    }
    .swiper-pagination-bullet-active{
        background:#e7aa2d!important;
        scale:1.5
    }
    .swiper-slide{
        background-position:center;
        background-size:cover;
        width:500px!important;
        border-radius:24px;
        background:linear-gradient(0deg,var(--white,#fff) 0%,var(--white,#fff) 100%),linear-gradient(0deg,rgb(0 0 0 / .5) 0%,rgb(0 0 0 / .5) 100%),linear-gradient(180deg,#1681c2 -20.18%,#9ad9ff 154.97%);
        padding:24px;
        box-shadow:0 12px 24px 0 rgb(0 0 0 / .1);
        align-self:center
    }
    .swiper-button-prev,.swiper-button-next{
        position:absolute;
        top:50%;
        width:auto;
        z-index:10;
        cursor:pointer;
        border-radius:10px
    }
    .swiper-button-prev{
        left:99px
    }
    .swiper-button-next{
        right:99px
    }
    .spotlight-name{
        color:#414141;
        font-size:16px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .spotlight-name span{
        color:#1681c2
    }
    .spotlight-comment{
        color:#131313;
        margin-top:12px;
        font-size:15px;
        font-style:normal;
        font-weight:400;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .spotlight-img-div img{
        margin-bottom:14px;
        border-radius:50%
    }
    .spotlight-text-div{
        margin-left:18px
    }
    .swiper-slide-div{
        display:flex
    }
    @media (max-width:1024px){
        .ct-fourth-section-title{
            font-size:42px
        }
    }
    @media (max-width:520px){
        .ct-fourth-section-title{
            font-size:36px
        }
        .swiper-slide{
            width:350px!important
        }
        .swiper-slide-div{
            display:block
        }
        .swiper{
            top:225px
        }
    }
    .ct-fifth-section{
        position:relative
    }
    .ct-fifth-section-container{
        max-width:1024px;
        height:100%;
        padding: 24px 12px;
    }
    .ct-fifth-section-div {
        padding: 0px 64px;
    }
    .ct-fifth-section-title{
        max-width:600px;
        color:#131313;
        text-align:center;
        font-size:40px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto;
        margin-bottom:24px
    }
    .ct-fifth-section-title span{
        color:#e7aa2d!important
    }
    .ct-fifth-section-card-title{
        width:334px;
        color:#131313;
        font-size:36px;
        font-style:normal;
        font-weight:600;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-fifth-section-card-description{
        margin-top:18px;
        color:#131313;
        font-size:16px;
        font-style:normal;
        font-weight:300;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card{
        padding:12px
    }
    .view-button{
        cursor:pointer
    }
    .ct-section-card-1{
        text-decoration:none;
        display:flex;
        flex-direction:column;
        height:100%;
        border-radius:32px;
        padding:32px;
        background-color:#9ad9ff;
        fill:#9ad9ff;
        filter:drop-shadow(0 12px 24px rgb(154 217 255 / .48));
        min-height:450px
    }
    .ct-section-card-title{
        color:#414141;
        text-align:center;
        font-size:28px;
        font-style:normal;
        font-weight:600;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card-2{
        display:flex;
        flex-direction:column;
        height:100%;
        border-radius:32px;
        padding:32px;
        background-color:#ffca5d;
        fill:var(--light-gold,#ffca5d);
        filter:drop-shadow(0 12px 24px rgb(255 202 93 / .48));
        min-height:450px
    }
    .ct-section-card-2-title{
        color:#b17b0d;
        font-size:32px;
        font-style:normal;
        font-weight:600;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card-3{
        display:flex;
        flex-direction:column;
        height:100%;
        border-radius:32px;
        padding:32px;
        background-color:#8ecb86;
        fill:#8ecb86;
        filter:drop-shadow(0 12px 24px rgb(142 203 134 / .48));
        min-height:450px
    }
    .ct-section-card-3-title{
        color:#569e4c;
        font-size:32px;
        font-style:normal;
        font-weight:600;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card-4{
        display:flex;
        flex-direction:column;
        height:100%;
        border-radius:32px;
        padding:32px;
        background-color:#d9d9d9;
        fill:#d9d9d9;
        filter:drop-shadow(0 12px 24px rgb(217 217 217 / .48));
        min-height:450px
    }
    .ct-section-card-4-title{
        color:dimgray;
        font-size:32px;
        font-style:normal;
        font-weight:600;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card-content{
        max-width:350px;
        height:200px
    }
    .modal-content{
        display:flex;
        padding:30px;
        border:none
    }
    .modal-body{
        padding:34px!important
    }
    .ct-section-card-description{
        margin-top:32px;
        color:#131313;
        color:rgb(13 18 22 / .7);
        font-size:18px;
        font-style:normal;
        font-weight:300;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card-content-description{
        color:#131313;
        color:rgb(13 18 22 / .7);
        font-size:16px;
        font-style:normal;
        font-weight:300;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-section-card-content-description-div{
        display:flex;
        flex-direction:column
    }
    @media (max-width:1800px){
        .modal-content{
            padding:24px
        }
        .modal-body{
            padding:0px!important
        }
    }
    .ct-sixth-section{
        position:relative
    }
    .ct-section-container{
        max-width:1024px;
        height:100%
    }
    .ct-sixth-section-title{
        max-width:900px;
        color:#131313;
        text-align:center;
        font-size:40px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .faq-send{
        margin-left:18px
    }
    .faq-name{
        color:#414141;
        font-size:15px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .faq-name span{
        color:#1681c2
    }
    .faq-comment{
        max-width:600px;
        color:#131313;
        font-size:15px;
        font-style:normal;
        font-weight:400;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .ct-sixth-section-show-more{
        margin-top:24px;
        color:#1681c2;
        text-align:center;
        font-size:15px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto;
        text-decoration-line:underline
    }
    .ct-sixth-section .accordion{
        margin-top:24px;
    }
    .ct-sixth-section .accordion-item{
        margin-bottom:10px;
        border-radius:24px!important;
        background:#fff!important;
        box-shadow:0 12px 24px 0 rgb(19 19 19 / .1)
    }
    .ct-sixth-section .accordion-button{
        padding:24px!important
    }
    .ct-sixth-section .accordion-button::after{
        background-image:url("<?php echo e(asset("assets/images/RPP-images/sixth-section/arrow-down.webp")); ?>") !important;
        width:24px;
        height:24px;
        position:absolute;
        right:42px;
        top:42px
    }
    .ct-sixth-section .accordion-button:not(.collapsed){
        background-color:#fff;
        border-radius:24px 24px 0 0px!important;
        border-bottom:1px solid rgb(19 19 19 / .1)
    }
    .ct-sixth-section .accordion-button:not(.collapsed)::after{
        background-image: url("<?php echo e(asset("assets/images/RPP-images/sixth-section/arrow-up.webp")); ?>") !important;
        transform:rotate(180deg);
        width:24px;
        height:24px;
        position:absolute;
        right:42px;
        top:42px
    }
    .ct-sixth-section .accordion-button:focus{
        box-shadow:none
    }
    .ct-sixth-section .collapsed{
        border-radius:24px!important;
        background:#fff!important;
        box-shadow:0 12px 24px 0 rgb(19 19 19 / .1)
    }
    .ct-sixth-section .accordion-body{
        padding:24px!important;
        justify-content:flex-end;
        display:flex
    }
    .accordion-body .faq-response{
        margin-right:18px;
        display:flex;
        flex-direction:column;
        justify-content:center
    }
    .faq-response{
        margin-right:18px;
        display:flex;
        flex-direction:column;
        justify-content:center;
        max-width:710px
    }
    .faq-response-name{
        text-align:end;
        color:#414141;
        font-size:16px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .faq-respponse-comment{
        text-align:end;
        color:#131313;
        font-size:15px;
        font-style:normal;
        font-weight:400;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    .faq-response-name span{
        color:#1681c2
    }
    .faq-response-sm{
        display:none!important
    }
    @media (max-width:769px){
        .accordion-button{
            display:block
        }
        .faq-name{
            margin-top:14px
        }
        .accordion-body{
            display:block!important
        }
        .faq-response-img{
            display:flex;
            margin-left:auto;
            width:60px;
            height:60px
        }
        .faq-send{
            margin-left:0px!important;
            margin-top:14px
        }
        .faq-response-lg{
            display:none!important
        }
        .faq-response-sm{
            display:block!important
        }
        .faq-response{
            margin-right:0px!important;
            margin-top:14px
        }
    }
    @media (max-width:599px){
        .ct-sixth-section-title{
            padding-top:32px;
            font-size:32px;
            line-height:40px;
            max-width:350px
        }
    }
    .ct-seventh-section{
        position:relative
    }
    .ct-seventh-section-container{
        max-width:1024px;
        height:100%;
        padding: 24px 12px;
    }
    .ct-seventh-section-first-div{
        padding: 41px 64px;
    }
    .ct-seventh-section-first-content-title{
        color:#131313;
        font-size:42px;
        font-style:normal;
        font-weight:700;
        line-height:normal;
        font-family:"Schibsted Grotesk",sans-serif;
        font-optical-sizing:auto
    }
    @media (max-width:1024px){
        .ct-seventh-section-first-content-title{
            font-size:42px
        }
        .ct-seventh-section-first-div{
            border-radius:24px;
            padding:24px;
            padding-bottom:120px
        }
    }
    @media (max-width:767px){
        .ct-seventh-section-first-div{
            padding:48px
        }
        .ct-seventh-section-first-div{
            padding-bottom:24px
        }
        .Be-a-TRU-btn{
            margin:auto
        }
    }
    @media (max-width:425px){
        .ct-seventh-section-first-div{
            padding:24px
        }
    }
</style> <?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/communitrade_css.blade.php ENDPATH**/ ?>