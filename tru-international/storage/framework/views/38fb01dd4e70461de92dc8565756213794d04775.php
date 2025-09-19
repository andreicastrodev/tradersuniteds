<style>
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
    .main {
        background-color: #f7f7f7;
        margin-bottom: 50px;
        transition: background-color 0.5s;
        border-radius: 0 0 48px 48px;
        overflow: hidden;
    }
    body {
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .pp-landing-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        background: linear-gradient(0deg, #FFCA5D -1.91%, #1681C2 101.2%);
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .pp-landing-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 120px;
    }
    .pp-landing-section-first-div {
        margin-top: auto;
    }
    .pp-landing-section-first-content-title {
        color: #fff;
        font-size: 36px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .pp-landing-section-first-content-description {
        color: rgb(255 255 255 / 0.7);
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .pp-landing-section-first-content-title span {
        color: #FFCA5D;  
    }
    .pp-second-section {
        position: relative;
    }
    .pp-second-section-container {
        height: 100%;
        padding-top: 120px;
        max-width: 95%;
    }
    .pp-second-section-first-div {
        position: relative;
        height: 100%;
    }
    .pp-second-section-first-content-title {
        color: #131313;
        font-size: 50px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .swiper {
        height: 100%;
    }
    .swiper-wrapper {
        padding: 48px 40px;
        height: auto;
    }
    .swiper-slide-active {
        transition: 0.3s ease-in-out;
    }
    .swiper-slide-active .swiper-slide-no {
        color: #494c9a;
        transition: 0.3s ease-in-out;
    }
    .swiper-slide {
        width: 325px !important;
        height: auto;
        display: flex;
        flex-direction: column;
        padding: 32px;
        align-items: flex-start;
        border-radius: 48px;
        box-shadow: 0 12px 24px 0 rgb(189 200 255 / 0.48);
        background: #fff;
        min-height: 100%;
    }
    .swiper-slide-no {
        color: #787878;
        text-align: end;
        font-size: 40px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .swiper-slide-title {
        margin-top: 12px;
        color: #131313;
        font-size: 24px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-align: center; 
    }
    .swiper-slide-description {
        margin-top: 12px;
        color: rgb(13 18 22 / 0.7);
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .ct-sixth-section-show-more {
        cursor: pointer;
    }
    .faq-hidden{display:none}
    .faq-profiles{border-radius: 60px;}
    .eigth-section {
        position: relative;
        padding: 0px 80px;
        border-radius: 0 0 48px 48px;
    }
    .eigth-section-first-div {
        margin-top: -118px;
        height: auto;
        padding: 92px;
        border-radius: 48px;
        background: #131313;
    }
    .eigth-section-first-content-title {
        color: #fff;
        font-size: 48px;
        font-weight: 700;
    }
    .eigth-section-first-content-button {
        display: inline-flex;
        padding: 13px 68px;
        justify-content: center;
        align-items: center;
        gap: 12px;
        border-radius: 64px;
        background: linear-gradient(90deg, #ffc400 -1.92%, #f17727 63.45%);
        color: #fff;
        text-align: center;
        font-size: 18px;
        font-weight: 700;
        text-decoration: none;
        margin-top: 48px;
    }
    .eigth-section-second-content-img-1 {
        position: absolute;
        width: 582.492px;
        height: 350px;
        flex-shrink: 0;
        z-index: 2;
        transform: translate(-50%, -50%) !important;
        left: 50%;
        top: 75%;
    }
    .eigth-section-second-content-img-2,
    .eigth-section-second-content-img-3 {
        position: absolute;
        flex-shrink: 0;
        transform: translate(-50%, -50%) !important;
        left: 50%;
    }
    .eigth-section-second-content-img-2 {
        width: 494.699px;
        height: 316.528px;
        z-index: 1;
        top: 50%;
    }
    .eigth-section-second-content-img-3 {
        width: 383.644px;
        height: 245.471px;
        top: 30%;
    }
    .eigth-section-scroll-section:hover .eigth-moving-text {
        color: #1681c2 !important;
    }
    .eigth-section-scroll-section:hover .eigth-Vector path {
        fill: #1681c2 !important;
    }
    .eigth-section-scroll-section {
        overflow: hidden;
        cursor: pointer;
        position: relative;
        height: 180px;
    }
    .eigth-Vector path {
        transition: fill 0.3s ease-in;
    }
    .eigth-moving-text {
        font-size: 92px;
        font-weight: 700;
        line-height: 180px;
        transition: color 0.3s ease-in;
    }
    .cursor-btn,
    .eigth-section-fourth-content-button,
    .eigth-section-third-content-button {
        border-radius: 64px;
        background: linear-gradient(90deg, #ffc400 -1.92%, #f17727 63.45%);
        padding: 8px 36px;
        font-size: 18px;
        font-weight: 700;
        line-height: 30px;
        min-width: 288px;
        text-align: center;
        color: #fff;
    }
    .eigth-Vector {
        width: 42px;
        height: 77px;
        flex-shrink: 0;
    }
    .eigth-section-fourth-content-button,
    .eigth-section-third-content-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        width: 294px;
        text-decoration: none;
        cursor: pointer;
    }
    .cursor-btn {
        z-index: 1;
        position: absolute;
        overflow: hidden;
        display: none;
        justify-content: center;
        align-items: center;
        gap: 12px;
        transform: translate(-50%, -50%);
    }
    .eigth-section-fourth-content-button {
        position: fixed;
        z-index: 999;
        top: 0;
        left: 0;
        transform: translate(-50%, -70%);
        pointer-events: none;
        display: none;
        width: 294px;
    }
    .main .eigth-section-scroll-section:hover .eigth-section-fourth-content-button {
        display: 1 !important;
    }
    .eigth-section video {
        border-radius: 25px;
    }
    .carousel-indicators {
        bottom: -75px !important;
    }
    .carousel-indicators [data-bs-target] {
        width: 200px;
        height: 100px;
        margin-left: 15px;
        margin-right: 15px;
        border: 5px solid #fff;
        background-color: rgb(0 0 0 / 0.8);
        border-radius: 10px;
    }
    .carousel-indicators .active {
        background: 0 0;
    }
    .carousel-caption {
        bottom: 10% !important;
    }
    .eight-section-carousel-caption-paragraph {
        color: #fff;
        background-color: rgb(19 19 19 / 0.5);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 18px;
    }
    .eigth-section-scroll-div {
        width: calc(1778 * 2);
        animation: 40s linear infinite LefttoRight;
        position: absolute;
        transform: translate(-50%, -50%);
        display: flex;
        white-space: nowrap;
    }
    @keyframes  LefttoRight {
        from {
            transform: translateX(0);
        }
        to {
            transform: translateX(calc(-1778px * 2));
        }
    }
    @media (max-width: 1800px) {
        .modal-content {
            padding: 24px;
        }
        .modal-body {
            padding: 0px !important;
        }
    }
    .ct-sixth-section {
        position: relative;
        padding: 0px 0px 120px 0px; 
    }
    .ct-section-container {
        max-width: 1024px;
        height: 100%;
    }
    .ct-sixth-section-title {
        max-width: 900px;
        color: #131313;
        text-align: center;
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .faq-send {
        margin-left: 18px;
        margin-right: 48px;
    }
    .faq-name {
        color: #414141;
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .faq-name span {
        color: #1681c2;
    }
    .faq-comment {
        max-width: 600px;
        color: #131313;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .ct-sixth-section-show-more {
        margin-top: 24px;
        color: #1681c2;
        text-align: center;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-decoration-line: underline;
    }
    .ct-sixth-section .accordion {
        max-width: 800px;
        margin-top: 52px;
    }
    .ct-sixth-section .accordion-item {
        margin-bottom: 10px;
        border-radius: 24px !important;
        background: #fff !important;
        box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
    }
    .ct-sixth-section .accordion-button {
        padding: 24px !important;
    }
    .ct-sixth-section .accordion-button::after {
        background-image: url("<?php echo e(asset("assets/images/RPP-images/sixth-section/arrow-down.webp")); ?>") !important;
        width: 24px;
        height: 24px;
        position: absolute;
        right: 42px;
    }
    .ct-sixth-section .accordion-button:not(.collapsed) {
        background-color: #fff;
        border-radius: 24px 24px 0 0px !important;
        border-bottom: 1px solid rgb(19 19 19 / 0.1);
    }
    .ct-sixth-section .accordion-button:not(.collapsed)::after {
        background-image: url("<?php echo e(asset("assets/images/RPP-images/sixth-section/arrow-up.webp")); ?>") !important;
        transform: rotate(180deg);
        width: 24px;
        height: 24px;
        position: absolute;
        right: 42px;
    }
    .ct-sixth-section .accordion-button:focus {
        box-shadow: none;
    }
    .ct-sixth-section .collapsed {
        border-radius: 24px !important;
        background: #fff !important;
        box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
    }
    .ct-sixth-section .accordion-body {
        padding: 24px !important;
        justify-content: flex-end;
        display: flex;
    }
    .accordion-body .faq-response {
        margin-right: 18px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .faq-response {
        margin-right: 18px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        max-width: 710px;
    }
    .faq-response-name {
        text-align: end;
        color: #414141;
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .faq-respponse-comment {
        text-align: end;
        color: #131313;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .faq-response-name span {
        color: #1681c2;
    }
    .faq-response-sm {
        display: none !important;
    }
    @media (max-width: 767px) {
        .pp-second-section-container {
            padding-top: 0;
        }
        .eigth-section {
            padding: 0px;
        }
    }
    @media (max-width: 500px) {
        .swiper-wrapper {
            padding: 24px !important;
        }
    }
    @media (max-width: 767px) {
        .about-section-container {
            padding-top: 0;
        }
        .modal-body {
            padding: 12px !important;
        }
    }
    @media (max-width: 425px) {
        .pp-landing-section-first-content-img img {
            width: 100%;
            height: auto;
        }
    }
    @media (max-width: 1024px) {
        .pp-landing-section {
            border-radius: 0 0 24px 24px;
        }
    }
    @media (max-width: 767px) {
        .pp-landing-section-first-content-txt {
            margin: auto;
        }
        .pp-landing-section-first-content-description {
            margin: auto;
        }
        .Be-a-TRU-btn {
            margin: auto;
        }
        .pp-landing-section-first-content-title {
            font-size: 36px;
        }
        .pp-landing-section-first-content-description {
            font-size: 14px;
        }
        /* .pp-landing-section {
            max-height: 450px;
        } */
    }
    @media (max-width: 1024px) {
        .main {
            border-radius: 0 0 24px 24px;
        }
    }
    .content-title-no {
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        width: 32px;
        min-width: 32px;
        max-height: 32px;
        text-align: center;
        border-radius: 50%;
    }
    @media (max-width: 599px) {
        .ct-sixth-section-title {
            padding-top: 32px;
            font-size: 32px;
            line-height: 40px;
            max-width: 350px;
        }
    }
</style>

<style>
    .alliance-second-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 60px;
    }
    .alliance-second-section-first-div {
        border-radius: 48px;
    }
    .alliance-second-section-first-content-title {
        color: #131313;
        font-size: 36px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-second-section-first-content-title span {
        color: #1681c2;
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
    .alliance-sixth-section-first-content-description {
        color: #131313;
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;


    }
    .alliance-sixth-section-first-content-title-description {
        color: rgb(13 18 22 / 0.7);
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }
    @media (max-width: 1024px) {
        .alliance-second-section-first-div {
            border-radius: 24px;
            padding: 48px 24px;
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
            padding: 24px !important;
            padding-bottom: 0px !important;
        }
    }
    .alliance-second-section-first-content-img img,
    .alliance-second-section-first-content-img-2 img {
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }
    @media (max-width: 767px) {
        .alliance-second-section-first-content-img {
            max-width: 425px;
        }
        .alliance-second-section-container {
            padding-top: 0px;
        }
    }
    @media (max-width: 500px) {
        .alliance-second-section-first-div {
            padding: 24px;
        }
        .alliance-sixth-section-first-content-description {
            font-size: 12px;
        }
        .alliance-second-section-first-content-title {
            font-size: 28px;
            text-align: center !important;

            margin: auto;
        }
        .alliance-sixth-section-first-content-title-description {
            text-align: center !important;
            font-size: 14px;
            
        }
        .alliance-second-section-first-content-description{
            font-size: 14px;
            font-weight: 500;
        }
        .alliance-sixth-section-first-content-description {
            font-size: 12px;
        }
        .alliance-second-section-first-content-description {
            text-align: center !important;
        }
        .alliance-second-section-first-content-img-2 img {
            margin-top: 24px;
            width: 100% !important;
            height: auto;
        }
        .alliance-second-section-first-content-img-3 img{
            margin-top: 24px;
            width: 100% !important;
            height: auto;
        }
    }

    /* modal */
    #media_kit_Modal {
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .media_kit_submit_btn {
        display: flex;
        padding: 10px;
        width: 100%;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #e7aa2d;
        color: #fff;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        transition: 0.5s ease-in-out;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-decoration: none;
        cursor: pointer;
    }
    .media_kit_submit_btn:hover {
        background: #e7aa2d !important;
        color: #fff !important;
    }
    .media_kit_submit_btn:focus {
        background: #e7aa2d !important;
        color: #fff !important;
    }
    .media_kit_exit_btn {
        display: flex;
        padding: 10px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #f17727;
        color: #fff !important;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        transition: 0.5s ease-in-out;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-decoration: none;
        cursor: pointer;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .media_kit_exit_btn:hover {
        background: #f17727;
        color: #fff !important;
    }
    .media_kit_exit_btn:focus {
        background: #f17727 !important;
        color: #fff !important;
    }
    .media_kit_img_content {
        width: 100%;
        display: flex;
        flex-direction: column;
    }
    .media_kit_label {
        color: #adadad;
        font-size: 12px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .media_kit_form_control {
        display: block;
        border-radius: 8px;
        border: 1px solid #b8b8b8;
        background: #f7f7f7;
        color: rgb(13 18 22 / 0.7);
        font-size: 15px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        border: none;
    }
    .media_kit_form_control:focus {
        color: rgb(13 18 22 / 0.7);
        background: #f7f7f7;
    }
    .media_kit_form_control::placeholder {
        color: #9e9e9e !important;
        font-weight: 400;
    }
    .media-kit-modal-content {
        background: #fff;
    }
    .media_kit_title {
        color: #131313;
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .media_kit_description {
        color: rgb(13 18 22 / 0.7);
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .media_kit_form_div {
        border-radius: 10px;
        background-color: #fff;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .media_kit_img_content {
        background: url('<?php echo e(asset('assets/images/alliance-images/alliance-modal.png')); ?>');
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        border-radius: var(--bs-modal-border-radius);
    }

    /* .media-kit-modal-body .row>* {
        flex-shrink: 0;

        padding-right: 0px !important;
        padding-left: 0px !important;

    } */
    .media-kit-modal-body {
        padding: 0px !important;
    }

    .media-kit-modal-content {
        padding: 0px !important;
    }
</style><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/partnershipProgram_css.blade.php ENDPATH**/ ?>