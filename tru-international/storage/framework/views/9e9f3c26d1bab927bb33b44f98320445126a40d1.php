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
    .Be-a-TRU-btn:hover {
        color: #fff;
        background: #ffc400;
    }
    -show-more {
        cursor: pointer;
    }.ct-sixth-section
    .row {
        margin: 0;
    }
    .main {
        background-color: #FFF;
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
    @media (max-width: 1024px) {
        .main {
            border-radius: 0 0 24px 24px;
        }
    }
    .alliance-landing-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        /* background: linear-gradient(180deg, rgb(0 0 0 / 0.7) -17.26%, rgb(22 129 194 / 0.7) 104.11%), linear-gradient(0deg, #9ad9ff -16.97%, #45a0d8 19.73%, #1681c2 51.67%); */
        background: url('<?php echo e(asset('assets/images/alliance-images/alliance-hero.png')); ?>');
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
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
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
    @media (max-width: 1024px) {
        .alliance-landing-section {
            border-radius: 0 0 24px 24px;
        }
    }
    @media (max-width: 767px) {
        .alliance-landing-section-first-content-txt {
            margin: auto;
        }
        .alliance-landing-section-first-content-description {
            margin: auto;
        }
        .Be-a-TRU-btn {
            margin: auto;
        }
        .alliance-landing-section-first-content-title {
            font-size: 36px;
            text-align: center;
        }
        .alliance-landing-section-first-content-description {
            font-size: 14px;
        }
        .alliance-landing-section {
            max-height: 450px;
        }
        .alliance-landing-section-first-content-img img {
            max-height: 250px;
            width: 300px !important;
        }
    }
    .ct-second-third-section {
        position: relative;
    }
    .alliance-second-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 60px;
    }
    .alliance-second-section-first-div {

        border-radius: 48px;
        /* padding: 0 92px; */
    }
    .alliance-second-section-first-content-title {
        color: #131313;

        font-size: 48px;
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
    @media (max-width: 1024px) {

        .alliance-fourth-section-first-title {
            font-size: 42px;
        }
        .about-fifth-section-title {
            font-size: 42px;
        }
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
    .alliance-third-section {
        position: relative;
    }
    .alliance-third-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 60px;
    }
    .alliance-third-section-first-div {
        border-radius: 48px;
        /* padding: 92px 92px; */
        /* background-color: #fff; */
        /* box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px; */
        overflow: hidden;
    }
    .alliance-third-section-first-content-title {
        color: #131313;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 48px;
    }
    .alliance-third-section-first-content-title span {
        color: #F17727;
    }
    .alliance-third-section-first-content-img img,
    .alliance-second-section-first-content-img img,
    .alliance-second-section-first-content-img-2 img {
        box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
    }
    .alliance-third-section .accordion-button {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-third-section .accordion-button:not(.collapsed) {
        background-color: #fff !important;
        color: #63a859 !important;
    }
    .alliance-third-section .accordion-button:focus {
        box-shadow: none;
        border-bottom: 1px solid #414141;
    }
    .alliance-third-section .accordion-body {
        font-size: 15px;
        font-style: normal;
        font-weight: 300;
        color: rgb(13 18 22 / 0.7);
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-third-section .accordion-button:focus {
        z-index: 3;
        border-color: #fff;
        outline: 0;

    }
    .alliance-third-section .accordion-button::after {
        background-image: url("<?php echo e(asset("assets/images/CT-images/third-section/plus.webp")); ?>") !important;
        width: 24px !important;
        height: 24px !important;
    }
    .alliance-third-section .accordion-button:not(.collapsed)::after {
        background-image: url("<?php echo e(asset("assets/images/CT-images/third-section/minus.webp")); ?>") !important;
        transform: rotate(180deg);
        width: 24px !important;
        height: 24px !important;
    }
    .alliance-fourth-section {
        position: relative;
    }
    .alliance-fourth-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 60px;
    }
    .alliance-fourth-section-first-div {
        padding: 24px;
        overflow: hidden;
    }
    .alliance-fourth-section-first-title {
        color: #569E4C;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }
    .alliance-fourth-section-first-content {
        border-radius: 24px;
        border: 1px solid #D8D8D8;
        background: #F7F7F7;
        padding: 24px;
        
    }
    .alliance-fourth-section-first-content-title {
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-fourth-section-first-content-description {
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-fifth-section {
        position: relative;
        padding: 24px;
        background: #f7f7f7;
    }
    .about-fifth-section-container {
        max-width: 1024px;
        height: 100%;
    }
    .about-fifth-section-title {
        max-width: 900px;
        color: #131313;
        text-align: center;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-fifth-section-title span {
        color: #e7aa2d !important;
    }
    .about-fifth-section-description {
        max-width: 900px;
        color: #131313;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        
    }
    .about-fifth-section-card-title {
        color: #131313;
        font-size: 46px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-fifth-section-card-description {
        color: #131313;
        font-size: 16px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-fifth {
        padding: 26px;
    }
    .about-section-card-fifth-title {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-fifth-description {
        color: rgb(13 18 22 / 0.7);
        font-size: 15px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-fifth-1 {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        border-radius: 24px;
        padding: 24px;
        background-color: #9ad9ff;
        fill: #9ad9ff;
        filter: drop-shadow(0 12px 24px rgb(154 217 255 / 0.48));
        min-height: 323px;
    }
    .about-section-card-fifth-2 {
        display: flex;
        flex-direction: column;
        border-radius: 24px;
        padding: 24px;
        background-color: #ffca5d;
        fill: var(--light-gold, #ffca5d);
        filter: drop-shadow(0 12px 24px rgb(255 202 93 / 0.48));
        min-height: 323px;
        height: 100%;
    }
    .about-section-card-fifth-3 {
        display: flex;
        flex-direction: column;
        border-radius: 24px;
        padding: 24px;
        background-color: #8ecb86;
        fill: #8ecb86;
        filter: drop-shadow(0 12px 24px rgb(142 203 134 / 0.48));
        min-height: 323px;

    }

    .alliance-sixth-section-first-content-description {
        color: rgb(13 18 22 / 0.7);
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        border-left: dashed 2px #131313;
        margin: 24px 0px;

    }
   
    @media (max-width: 1024px) {

        .alliance-third-section .accordion-button {
            font-size: 14px;
        }
        .alliance-third-section .accordion-body {
            font-size: 12px;
        }
    }
    @media (max-width: 1024px) {
        .alliance-third-section-container {
            padding-top: 24px;
        }

        .alliance-third-section-first-content-title {
            font-size: 42px;
        }
        .alliance-third-section-first-div {
            border-radius: 24px;
            padding: 48px 24px;
        }
        .alliance-third-section-first-content-img video {
            max-width: 350px;
        }
    }
    @media (max-width: 767px) {
        .alliance-second-section-first-content-img {
            max-width: 425px;
        }
        
        .alliance-second-section-container,
        .alliance-third-section-container,
        .alliance-fourth-section-container {
            padding-top: 0px;
        }

        .alliance-landing-section-first-content-description {
            margin-bottom: 24px !important; 
        }

        .btn-content {
            margin: auto;
        }
        .accordion {
            margin-top: 24px !important;
        }
        .row {
            margin-left: 0px !important;
            margin-right: 0px !important;
        }

    }
    @media (max-width: 500px) {
        .alliance-second-section-first-div,
        .alliance-third-section-first-div {
            padding: 24px;
        }
        .alliance-fourth-section-first-title {
            font-size: 28px;
        }

        .about-fifth-section-title {
            font-size: 28px;
            width: 275px;
        }

        .alliance-second-section-first-content-title {
            font-size: 28px;
            text-align: center !important;
            width: 250px;
            margin: auto;
        }
        .alliance-third-section-first-content-title {
            font-size: 28px;
            text-align: center !important;
            margin-bottom: 24px;
            max-width: 300px;
        }

        .alliance-second-section-first-content-description,
        .alliance-fourth-section-first-content-description,
        .about-fifth-section-description {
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

        .alliance-third-section-first-content-img img {
            width: 100% !important;
            height: auto;
        }

        .alliance-second-section-first-content-img-3 img{
            margin-top: 24px;
            width: 100% !important;
            height: auto;
        }
    }
   
    @media (max-width: 769px) {
        .accordion-button {
            display: block;
        }
        .faq-name {
            margin-top: 14px;
        }
        .accordion-body {
            display: block !important;
        }
        .faq-response-img {
            display: flex;
            margin-left: auto;
            width: 60px;
            height: 60px;
        }
        .faq-send {
            margin-left: 0px !important;
            margin-top: 14px;
        }
        .faq-response-lg {
            display: none !important;
        }
        .faq-response-sm {
            display: block !important;
        }
        .faq-response {
            margin-right: 0px !important;
            margin-top: 14px;
        }
    }
    @media (max-width: 599px) {
        .ct-sixth-section-title {
            padding-top: 32px;
            font-size: 32px;
            line-height: 40px;
            max-width: 350px;
        }
    }
    .ct-seventh-section {
        position: relative;
    }
    .ct-seventh-section-container {
        max-width: 1024px;
        height: 100%;
    }
    .ct-seventh-section-first-div {
        padding: 120px 92px;
    }
    .ct-seventh-section-first-content-title {
        color: #131313;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    @media (max-width: 1024px) {
        .ct-seventh-section-first-content-title {
            font-size: 42px;
        }
        .ct-seventh-section-first-div {
            border-radius: 24px;
            padding: 24px;
            padding-bottom: 120px;
        }
    }
    @media (max-width: 767px) {
        .ct-seventh-section-first-div {
            padding: 48px;
        }
        .ct-seventh-section-first-div {
            padding-bottom: 24px;
        }
        .Be-a-TRU-btn {
            margin: auto;
        }
    }
    @media (max-width: 425px) {
        .ct-seventh-section-first-div {
            padding: 24px;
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
</style>
<?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/alliance_css.blade.php ENDPATH**/ ?>