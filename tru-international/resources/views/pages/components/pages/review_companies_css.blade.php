<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .row {
        margin: 0;
    }

    .main {
        background: #fff;

    }

    body {
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    /* FIRST SECTION */

    .review-landing-section {

        position: relative;
        /* border-radius: 0 0 48px 48px; */
        background: #FFFAEF;
        max-height: 520px;
        /* box-shadow: rgb(0 0 0 / .24) 0 3px 8px; */
    }

    .review-landing-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .review-landing-section-first-div {
        margin: auto;
        padding-top: 120px;
    }

    .review-landing-section-first-content-title {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .review-landing-section-first-content-description {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .review-landing-section-first-content-sub-description {
        color: #534949;
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap:5px;
    }

    .review-landing-section-first-content-sub-description a {
        color: #0881C1;
        font-weight: 600;
        text-decoration: none;
    }

    .review-landing-section-first-content {
        padding-bottom: 24px;
    }

    .review-landing-section-search-div {
        border-radius: 9999px;
        height: 56px;
        width: 100%;
        padding-right: 6px;
        padding-left: 18px;
        background: #fff;
        margin: 36px 0px;
    }

    .review-landing-section-search-input {
        color: #414141;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        border: none;
        outline: none;
        height: 100%;
        width: 100%;
        padding: 0px 18px;
    }

    .review-landing-section-search-btn {
        border-radius: 9999px;
        background: #1681C2;
        border: none;
        padding: 12px 24px;
        font-weight: 400;
        color: #fff !important;
    }


    /* THIRD SECTION */

    .review-third-section {
        background: #fff;
        position: relative;
    }

    .review-third-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .review-third-section-first-div {
        margin: auto;
        padding: 48px;
    }

    .review-third-section-first-content-title {
        color: #534949;
        font-size: 46px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 32px;
    }

    .review-third-section-first-content-description {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 32px;
    }

    .review-third-section-first-content-btn {
        border-radius: 64px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        padding: 13px 68px;
        justify-content: center;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #FFF !important;
        text-align: center;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        cursor: pointer;
    }

    .review-third-section-first-content-btn-modal {
        border-radius: 64px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        padding: 13px 68px;
        justify-content: center;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: #FFF !important;
        text-align: center;
        font-size: 15px;
        font-style: normal;
        font-weight: 600;
        cursor: pointer;
    }

    /* FOURTH SECTION */

    .review-fourth-section {
        position: relative;
        background: #FAFAFA;
    }

    .review-fourth-section-container {
        max-width: 1000px;
        height: 100%;
        padding: 20px;
    }

    .review-fourth-section-first-div {
        margin: auto;
        padding: 48px 0px;

    }

    .review-fourth-section-first-content-title {
        color: #131313;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }

    .review-fourth-section-first-content {
        flex: 0 0 auto;
        width: 58.33333333%;
    }

    .review-fourth-section-content-description {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }

    /* FIFTH SECTION */

    .fifth-section {
        background: #fff;
        position: relative;
        padding: 48px 0px;
    }

    .fifth-section-container {
        max-width: 1400px;
        margin: auto;
    }

    .fifth-section-header {
        font-family: "Poppins", sans-serif;
        text-align: center;
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        letter-spacing: 0.9px;
    }

    .faq-send {
        margin-left: 18px;
    }

    .faq-profiles {
        border-radius: 60px;
    }

    .faq-name {
        color: #414141;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Poppins", sans-serif;
        font-optical-sizing: auto;
    }

    .faq-name span {
        color: #1681c2;
    }

    .faq-comment {
        color: #131313;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Poppins", sans-serif;
        font-optical-sizing: auto;
    }

    .fifth-section-show-more {
        margin-top: 24px;
        color: #1681c2;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Poppins", sans-serif;
        font-optical-sizing: auto;
        text-decoration-line: underline;
    }

    .fifth-section .accordion {
        max-width: 750px;
        margin-top: 52px;
    }

    .fifth-section .accordion-item {
        margin-bottom: 10px;
        border-radius: 24px !important;
        background: #fff !important;
        box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
    }

    .fifth-section .accordion-button {
        padding: 24px !important;
    }

    .fifth-section .accordion-button::after {
        background-image: url("{{ asset('assets/images/RPP-images/sixth-section/arrow-down.webp') }}") !important;
        width: 24px;
        height: 24px;
        position: absolute;
        right: 42px;
        top: 42px;
    }

    .fifth-section .accordion-button:not(.collapsed) {
        background-color: #fff;
        border-radius: 24px 24px 0 0px !important;
        border-bottom: 1px solid rgb(19 19 19 / 0.1);
    }

    .fifth-section .accordion-button:not(.collapsed)::after {
        background-image: url("{{ asset('assets/images/RPP-images/sixth-section/arrow-up.webp') }}") !important;
        transform: rotate(180deg);
        width: 24px;
        height: 24px;
        position: absolute;
        right: 42px;
        top: 42px;
    }

    .fifth-section .accordion-button:focus {
        box-shadow: none;
    }

    .fifth-section .collapsed {
        border-radius: 24px !important;
        background: #fff !important;
        box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
    }

    .fifth-section .accordion-body {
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
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Poppins", sans-serif;
        font-optical-sizing: auto;
    }

    .faq-respponse-comment {
        text-align: end;
        color: #131313;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Poppins", sans-serif;
        font-optical-sizing: auto;
    }

    .faq-response-name span {
        color: #1681c2;
    }

    .faq-response-sm {
        display: none !important;
    }

    .faq-hidden {
        display: none;
    }

    .fifth-section-show-more {
        cursor: pointer;
    }


    /* SIXTH SECTION */

    .review-sixth-section {
        background: #fff;
        position: relative;
        margin-bottom: 50px;
        border-radius: 0 0 48px 48px;
        */
    }

    .review-sixth-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .review-sixth-section-first-div {
        margin: auto;
        padding: 48px 0px;
    }

    .review-sixth-section-first-content-title {
        color: #131313;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }

    .review-sixth-section-content-description {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }


    .check {
        display: flex;
    }

    .check svg {
        margin-top: 5px;
    }

    #two-year-price-standard {
        display: none;
    }

    #two-year-price-prime {
        display: none;
    }

    #two-year-price-pro {
        display: none;
    }

    .ct-third-third-section {
        position: relative;
    }

    .ct-third-section-container {
        max-width: 1000px;
        height: 100%;
        padding-top: 120px;
    }

    .ct-third-section-first-div {
        border-radius: 48px;
        padding: 36px 92px;
    }

    .ct-third-section-first-content-title {
        color: #131313;
        max-width: 900px;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-third-section-first-content-title span {
        color: #63a859;
    }

    .ct-third-section .accordion-button {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-third-section .accordion-button:not(.collapsed) {
        background-color: #fff !important;
        color: #63a859 !important;
    }

    .ct-third-section .accordion-button:focus {
        box-shadow: none;
        border-bottom: 1px solid #414141;
    }

    .ct-third-section .accordion-body {
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        color: rgb(13 18 22 / 0.7);
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-third-section .accordion-button:focus {
        z-index: 3;
        border-color: var(--bs-accordion-btn-focus-border-color);
        outline: 0;
        box-shadow: var(--bs-accordion-btn-focus-box-shadow);
    }

    .ct-third-section .accordion-button::after {
        background-image: url(/assets/images/CT-images/third-section/plus.webp) !important;
        width: 24px !important;
        height: 24px !important;
    }

    .ct-third-section .accordion-button:not(.collapsed)::after {
        background-image: url(/assets/images/CT-images/third-section/minus.webp) !important;
        transform: rotate(180deg);
        width: 24px !important;
        height: 24px !important;
    }

    .ct-fourth-section {
        background-image: url(/assets/images/RPP-images/fifth-section/background.webp);
        background-position-x: center;
        background-repeat: no-repeat;
        position: relative;
        padding-bottom: 350px;
    }

    .ct-fourth-section-title {
        padding-top: 120px;
        max-width: 900px;
        color: #131313;
        text-align: center;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .rpp-landing-section-first-div {
        margin-top: auto;
    }

    .ct-fourth-section-container {
        position: relative;
    }

    .swiper {
        width: 1920px;
        padding-top: 50px;
        padding-bottom: 50px;
        position: absolute;
        left: 50%;
        transform: translate(-50%, -50%);
        top: 200px;
        overflow: visible !important;
    }

    .swiper-pagination {
        bottom: -50px;
    }

    .swiper-horizontal>.swiper-pagination-bullets,
    .swiper-pagination-bullets.swiper-pagination-horizontal,
    .swiper-pagination-custom,
    .swiper-pagination-fraction {
        bottom: -50px !important;
    }

    .swiper-pagination-bullet-active {
        background: #e7aa2d !important;
        scale: 1.5;
    }

    .swiper-slide {
        background-position: center;
        background-size: cover;
        width: 500px !important;
        border-radius: 24px;
        background: linear-gradient(0deg, var(--white, #fff) 0%, var(--white, #fff) 100%), linear-gradient(0deg, rgb(0 0 0 / 0.5) 0%, rgb(0 0 0 / 0.5) 100%), linear-gradient(180deg, #1681c2 -20.18%, #9ad9ff 154.97%);
        padding: 24px;
        box-shadow: 0 12px 24px 0 rgb(0 0 0 / 0.1);
        align-self: center;
    }

    .swiper-button-prev,
    .swiper-button-next {
        position: absolute;
        top: 50%;
        width: auto;
        z-index: 10;
        cursor: pointer;
        border-radius: 10px;
    }

    .swiper-button-prev {
        left: 99px;
    }

    .swiper-button-next {
        right: 99px;
    }

    .spotlight-name {
        color: #414141;
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .spotlight-name span {
        color: #1681c2;
    }

    .spotlight-comment {
        color: #131313;
        margin-top: 12px;
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .spotlight-img-div img {
        margin-bottom: 14px;
        border-radius: 50%;
    }

    .spotlight-text-div {
        margin-left: 18px;
    }

    .swiper-slide-div {
        display: flex;
    }

    .ct-fifth-section {
        position: relative;
    }

    .ct-fifth-section-container {
        max-width: 1000px;
        height: 100%;
        margin-top: -120px;
    }

    .ct-fifth-section-title {
        max-width: 600px;
        color: #131313;
        text-align: center;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 36px;
    }

    .ct-fifth-section-title span {
        color: #e7aa2d !important;
    }

    .ct-fifth-section-card-title {
        width: 334px;
        color: #131313;
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-fifth-section-card-description {
        margin-top: 18px;
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-section-card {
        padding: 12px;
    }

    .ct-section-card-1 {
        text-decoration: none;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 32px;
        padding: 64px;
        background-color: #9ad9ff;
        fill: #9ad9ff;
        filter: drop-shadow(0 12px 24px rgb(154 217 255 / 0.48));
        min-height: 250px;
    }

    .ct-section-card-title {
        margin-bottom: 32px;
        color: #131313;
        font-size: 32px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-section-card-2 {
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 32px;
        padding: 64px;
        background-color: #ffca5d;
        fill: var(--light-gold, #ffca5d);
        filter: drop-shadow(0 12px 24px rgb(255 202 93 / 0.48));
        min-height: 250px;
    }

    .ct-section-card-2-title {
        color: #b17b0d;
        font-size: 32px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-section-card-3 {
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 32px;
        padding: 64px;
        background-color: #8ecb86;
        fill: #8ecb86;
        filter: drop-shadow(0 12px 24px rgb(142 203 134 / 0.48));
        min-height: 250px;
    }

    .ct-section-card-3-title {
        color: #569e4c;
        font-size: 32px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-section-card-4 {
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 32px;
        padding: 64px;
        background-color: #d9d9d9;
        fill: #d9d9d9;
        filter: drop-shadow(0 12px 24px rgb(217 217 217 / 0.48));
        min-height: 250px;
    }

    .ct-section-card-4-title {
        color: dimgray;
        font-size: 32px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-section-card-content {
        max-width: 448px;
    }

    .modal-content {
        display: flex;
        padding: 30px;
        border: none;
    }

    .modal-body {
        padding: 34px !important;
    }

    .ct-section-card-description {
        margin-top: 32px;
        color: #131313;
        color: rgb(13 18 22 / 0.7);
        font-size: 18px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .ct-sixth-section {
        position: relative;
    }

    .ct-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .ct-sixth-section-title {
        padding-top: 120px;
        max-width: 900px;
        color: #131313;
        text-align: center;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .faq-send {
        margin-left: 18px;
    }

    .faq-name {
        color: #414141;
        font-size: 14px;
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
        font-size: 14px;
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
        font-size: 18px;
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
        background-image: url(../../images/RPP-images/sixth-section/arrow-down.png) !important;
        width: 24px;
        height: 24px;
        position: absolute;
        right: 42px;
        top: 42px;
    }

    .ct-sixth-section .accordion-button:not(.collapsed) {
        background-color: #fff;
        border-radius: 24px 24px 0 0px !important;
        border-bottom: 1px solid rgb(19 19 19 / 0.1);
    }

    .ct-sixth-section .accordion-button:not(.collapsed)::after {
        background-image: url(../../images/RPP-images/sixth-section/arrow-up.png) !important;
        transform: rotate(180deg);
        width: 24px;
        height: 24px;
        position: absolute;
        right: 42px;
        top: 42px;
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
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .faq-respponse-comment {
        text-align: end;
        color: #131313;
        font-size: 14px;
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

    .ct-seventh-section {
        position: relative;
    }

    .ct-seventh-section-container {
        max-width: 1109px;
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

    @media (max-width: 1109px) {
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

        .review-fourth-section-first-div {
            display: flex !important;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            align-content: center;
            text-align: center;
        }

        .wrap-learn-more {
            justify-content: center;
            padding: 10px;
        }


        .m-btn-learnmore {
            display: none !important;
        }

        .w-btn-learnmore {
            display: flex !important;
        }

        .review-fourth-section-first-content {
            flex: none !important;
            width: 100% !important;
        }

        .m-w-100p {
            width: 100% !important;
        }
    }

    @media (max-width: 475px) {
        .ct-seventh-section-first-div {
            padding: 24px;
        }


        .m1 {
            padding-left: 0px !important;
            padding-right: 0px !important;
            ;
        }

        .review-landing-section-search-input {
            font-size: 14px;
            padding: 0px 13px;
        }

        .review-landing-section-search-btn {
            border-radius: 9999px;
            background: #1681C2;
            border: none;
            padding: 12px 24px;
            font-weight: 400;
            color: #fff !important;
        }


        .m-review-companies-wrap {
            flex-direction: row !important;
        }

        .m1 {
            padding-top: 0px !important;
        }

    }

    @media (max-width: 769px) {
        .ct-sixth-section {
            background-color: #fff;
        }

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
        .review-third-section-first-content-title{
            font-size:33px;
            width: 70%;
            align-items:center;
        }
        .review-third-section-first-content-description{
                font-size: 24px;
                width: 70%;
                 align-items:center;
        }
        .review-third-section-first-content-btn {
                font-size: 15px;
                padding: 10px 44px;
        }
        .review-landing-section-first-content-sub-description {
            font-size: 15px;
            flex-direction:column !important;
        }
    }
  

    @media (max-width: 680px) {
        .ct-sixth-section-title {
            padding-top: 32px;
            font-size: 32px;
            line-height: 40px;
            max-width: 350px;
        }

        .review-companies-main-wrap {
            width: 50% !important;
        }
    }

    @media (max-width: 680px) {
        .swiper-slide-div {
            display: block;
        }

        .swiper-slide {
            width: 350px !important;
        }

        .swiper {
            top: 350px;
        }

        .ct-fourth-section-title {
            color: #131313;
            text-align: center;
            font-size: 32px;
            font-style: normal;
            font-weight: 700;
            line-height: 40px;
        }
          .m-review-companies-wrap-container-buttons{
        display:block !important;
    }
     .m-review-companies-wrap-container-buttons-bottom{
        display:none !important;
    }
    }

    @media (max-width: 868px) {
        .ct-fourth-section {
            background-color: #fff;
        }
    }

    @media (max-width: 1440px) {
        .ct-third-section-first-div {
            border-radius: 0px !important;
        }

    }

    @media (max-width: 1199px) {
        .ct-third-section-first-content {
            margin-top: 12px;
        }


        .ct-third-section .rpp-section-first-content {
            padding-left: 0px !important;
        }


    }


    @media (max-width: 769px) {
        .ct-third-section-first-div {
            padding: 20px;
        }

        .ct-third-section {
            background-color: #fff;
        }
    }

    @media (max-width: 670px) {
        .ct-third-section-container {
            padding-top: 32px;
        }

        .ct-third-section-first-content-title {
            font-size: 32px;
            line-height: 40px;
        }

        .ct-third-section-first-content-description {
            margin-top: 14px;
            font-size: 16px;
            font-weight: 300;
            line-height: 24px;
        }

        .ct-third-section .accordion-button {
            font-size: 20px;
            font-style: normal;
            font-weight: 600;
            line-height: 56px;
        }

        .ct-third-section .accordion-body {
            font-size: 16px;
            font-style: normal;
            font-weight: 300;
            line-height: 24px;
        }
    }



    @media (max-width: 1109px) {

        

        .review-landing-section-first-content-title {
            font-size: 24px;
        }

        .review-landing-section-first-content-description {
            font-size: 14px;
        }

        .m1 {
            flex-direction: column;
            padding-top: 20px;
        }


        .wrap-review-btn {
            margin-top: 20px;
            display: flex !important;
            gap: 3px;
        }

    }
    

    @media (max-width: 475px) {
          .review-landing-section-first-div {
      
        padding-top: 80px;
    }
    .review-landing-section-first-content{
        padding-bottom: 0px;
    }
        .star-rating{
     font-size: 3rem !important;
}

        .wrap-review-btn {
            flex-direction: column !important;
        }

        .ct-seventh-section-first-div {
            padding: 48px 24px;
        }


        .nav-pills .nav-link {
            font-size: 12px !important;
            padding: 7px !important;
        }
                .m-review-companies-wrap {
            flex-direction: row !important;
        }
      
    
    .fl33{
              flex-direction: column !important;
              align-items: flex-end;
    }
    }

    @media (max-width: 475px) {
      

        .review-landing-section-first-content-title {
            font-size: 24px;
        }

        .ct-seventh-section-first-content-img img {
            width: 100%;
            height: auto;
        }

        .review-companies-main-wrap {
            width: 100% !important;
        }

        .m1 {
            flex-direction: row !important;
        }
        .filter-sort-wrap{
            align-items: flex-end;
    }
    }

    @media (max-width: 1110px) {
        .review-landing-section {
            border-radius: 0 0 24px 24px;
        }

      
    }

    /* MODAL */
    .modal-title {
        color: #19283a;
        font-size: 1.25rem;
        line-height: 1.75rem;
        font-style: normal;
        font-weight: 700;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .btn-close {
        width: 20px;
        height: 20px;
    }

    .modal-content {
        padding: 0 !important;
    }

    .modal-header {
        /* padding-top: 1.5rem !important;
        padding-bottom: 0.5rem !important;
        padding-left: 2rem !important;
        padding-right: 2rem !important; */
        border-bottom: 1px solid #E4E7EB;
    }

    .modal-Input-title {
        color: #19283a;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        line-height: normal;
    }

    .Input-title {
        color: #19283a;
        font-size: 1.25rem;
        font-style: normal;
        font-weight: 700;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        line-height: normal;
    }

    .modal-Input {
        appearance: none;
        display: block;
        width: 100%;
        border-width: 1px;
        border-radius: 8px;
        padding-left: 1rem;
        padding-right: 1rem;
        line-height: 1.25;
        font-size: 1rem;
        font-family: "Schibsted Grotesk", sans-serif;
        padding-top: 12px;
        padding-bottom: 12px;
        transition: ease .2s border;
        background-color: #FFFFFF;
        color: #19283a;
        border: #E4E7EB 1px solid;
        font-weight: 500;

    }

    .modal-Input:focus {
        --border-dark: hsl(0, 0%, 60.8%);
        outline: 2px solid rgba(0, 0, 0, 0);
        outline-offset: 2px;
        border: 1px solid var(--border-dark);
        box-shadow: none;
    }

    .modal-body {
        padding: 1rem !important;
    }

    .w-btn-learnmore {
        display: none;
    }


    .wrap-review-btn {
        display: none;
    }

    .img-m2 img {
        width: 100%;
    }


    .container {
        width: 150px;
        overflow: hidden;
        white-space: nowrap;
        text-align: center;
        border: 1px solid #ccc;
        position: relative;
    }

    .text {
        display: inline-block;
        white-space: nowrap;
    }

    .review-companies-main-wrap {
        width: 33%;
    }
    .m-review-companies-wrap-container-buttons{
        display:none;
    }
     .m-review-companies-wrap-container-buttons-bottom{
        display:block;
    }
 
.review-submit-btn {
  border-radius: 64px;
  background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
  background-size: 200% auto; 
  background-position: left center;
  padding: 13px 68px;
  justify-content: center;
  align-items: center;
  gap: 12px;
  text-decoration: none;
  color: #FFF !important;
  text-align: center;
  font-size: 18px;
  font-style: normal;
  font-weight: 600;
  cursor: pointer;
  transition: background-position 0.3s ease, transform 0.3s ease;
  display: inline-block; 
}

.review-submit-btn:hover {
  background-position: right center; 
 
}
    

.star-rating {
  font-size: 5rem;
  color: #ccc; /* start gray */
  cursor: pointer;
  display: inline-block;
  transition: transform 0.2s ease;
}

.star-rating:hover {
  transform: scale(1.3);
}

.activexx {
  background: linear-gradient(90deg, #FFC400 4.08%, #df820d 64.45%);
  background-size: 200% 100%;
  background-position: -200% 0;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: fillStar 0.6s ease forwards;
}



</style>