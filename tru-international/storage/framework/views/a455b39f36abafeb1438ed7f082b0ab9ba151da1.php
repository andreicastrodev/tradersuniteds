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
    .offers-landing-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        background: linear-gradient(180deg, rgb(0 0 0 / 0.1) -17.26%, rgb(22 129 194 / 0.1) 104.11%), linear-gradient(0deg, #9ad9ff -16.97%, #45a0d8 19.73%, #1681c2 51.67%);
        max-height: 520px;
    }
    .offers-landing-section-container {
        max-width: 1000px;
        height: 100%;
    }
    .offers-landing-section-first-div {
        margin: auto;
        padding-top: 120px;
    }
    .offers-landing-section-first-content-title {
        color: #fff;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-landing-section-first-content-description {
        color: rgb(255 255 255 / 0.7);
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-landing-section-first-content {
        padding-bottom: 24px;
    }
    .offer-landing-section-button {
        border-radius: 24px 24px 0 0;
        border-top: 5px solid #0c81c1;
        background: #e7e7e7;
        padding: 12px 0;
        cursor: pointer;
    }
    .offer-landing-section-button-txt {
        color: rgb(13 18 22 / 0.7);
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offer-landing-active-btn {
        background-color: #f7f7f7;
        color: #131313;
        border-top: 5px solid #e7aa2e;
    }
    .offer-landing-active-btn .offer-landing-section-button-txt {
        font-weight: 700 !important;
    }
    .offers-second-third-section {
        position: relative;
    }
    .offers-second-section-container {
        max-width: 1000px;
        height: 100%;
    }
    .offers-second-section-first-div {
        border-radius: 48px;
        padding: 0 92px;
    }
    .offers-second-section-first-content {
        padding: 48px !important;
    }
    .offers-second-section-first-txt {
        color: #b48c00;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-button-div {
        margin: 24px 0;
        border-radius: 36px;
        background: #e7e7e7;
    }
    .offers-second-section-first-div .row > * {
        padding: 0 !important;
    }
    .offers-second-section-button {
        border-radius: 36px;
        background: #e7e7e7;
        cursor: pointer;
        padding: 12px;
        width: 100%;
    }
    .offers-second-section-button-txt {
        color: #555;
        text-align: center;
        font-size: 24px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-button-txt-description {
        color: #555;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-active-btn {
        background-color: #0a6ca0;
        border-radius: 36px;
        height: 100%;
    }
    .offers-second-active-btn .offers-second-section-button-txt {
        font-weight: 600 !important;
        color: #fff;
    }
    .offers-second-active-btn .offers-second-section-button-txt-description {
        font-weight: 500 !important;
        color: #fff;
    }
    .offers-second-section-second-txt {
        color: #0064a1;
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-third-txt {
        margin-top: 24px;
        color: #131313;
        text-align: center;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-cards-div {
        max-width: 1200px;
        margin: auto;
    }
    .offers-second-section-cards-padding {
        padding: 12px !important;
    }
    .offers-second-section-card-second-div-free {
        min-height: 470px;
        border: 2px solid #c2c2c2;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border-top: none !important;
        background: #fff;
    }
    .offers-second-section-card-second-div-standard {
        min-height: 470px;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border-top: none !important;
        border: 2px solid #dab05d;
        background: #fff;
    }
    .offers-second-section-card-second-div-prime {
        min-height: 470px;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border-top: none !important;
        border: 2px solid #3b89b5;
        background: #fff;
    }
    .offers-second-section-card-second-div-pro {
        min-height: 470px;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border-top: none !important;
        border: 2px solid #3ec32b;
        background: #fff;
    }
    .offers-second-section-card-free {
        border-radius: 16px 16px 0 0;
        background: #eee;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border: 2px solid #c2c2c2;
        border-bottom: none !important;
        min-height: 350px;
    }
    .offers-second-section-card-standard {
        border-radius: 16px 16px 0 0;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border: 2px solid #dab05d;
        border-bottom: none !important;
        min-height: 350px;
    }
    .offers-second-section-card-standard {
        border-radius: 16px 16px 0 0;
        background: #ffe2a6;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border: 2px solid #dab05d;
        border-bottom: none !important;
        min-height: 350px;
    }
    .offers-second-section-card-prime {
        border-radius: 16px 16px 0 0;
        background: #a2deff;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border: 2px solid #3b89b5;
        border-bottom: none !important;
        min-height: 350px;
    }
    .offers-second-section-card-pro {
        border-radius: 16px 16px 0 0;
        background: #acf7a1;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        cursor: pointer;
        border: 2px solid #3ec32b;
        border-bottom: none !important;
        min-height: 350px;
    }
    .offers-second-section-card-free .offers-second-section-card-title {
        color: #131313;
    }
    .offers-second-section-card-standard .offers-second-section-card-title {
        color: #9b721d;
    }
    .offers-second-section-card-prime .offers-second-section-card-title {
        color: #0a72ad;
    }
    .offers-second-section-card-pro .offers-second-section-card-title {
        color: #2a981a;
    }
    .offers-second-section-card-title {
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-card-description {
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-card-price {
        padding: 24px 0;
        font-size: 62px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-card-price span {
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-card-btn-free {
        border-radius: 12px;
        background: #b8b8b8;
        padding: 12px;
    }
    .offers-second-section-card-btn-standard {
        border-radius: 12px;
        background: #edb137;
        padding: 12px;
    }
    .offers-second-section-card-btn-prime {
        border-radius: 12px;
        background: #2da9ed;
        padding: 12px;
    }
    .offers-second-section-card-btn-pro {
        border-radius: 12px;
        background: #3ad024;
        padding: 12px;
    }
    .offers-second-section-card-btn-txt {
        color: #fff;
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-card-second-div-first-txt {
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .offers-second-section-card-second-div-txt {
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-left: 20px;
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
    .swiper-horizontal > .swiper-pagination-bullets,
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
    }
    @media (max-width: 599px) {
        .ct-sixth-section-title {
            padding-top: 32px;
            font-size: 32px;
            line-height: 40px;
            max-width: 350px;
        }
    }
    @media (max-width: 599px) {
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
    }
    @media (max-width: 768px) {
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
        .ct-third-section-second-content {
            margin-top: 32px;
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
    @media (max-width: 599px) {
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
    @media (max-width: 1200px) {
        .offers-second-section-card-second-div-free,
        .offers-second-section-card-second-div-standard,
        .offers-second-section-card-second-div-prime,
        .offers-second-section-card-second-div-pro {
            min-height: 356px !important;
        }
    }
    @media (max-width: 1024px) {
        .offers-second-section-button-txt {
            font-size: 20px;
        }
        .offers-second-section-button-txt-description {
            font-size: 14px;
        }
    }
    @media (max-width: 768px) {
        .offers-second-section-card-second-div-free,
        .offers-second-section-card-second-div-standard,
        .offers-second-section-card-second-div-prime,
        .offers-second-section-card-second-div-pro {
            min-height: 100% !important;
        }
        .offers-second-section-third-txt {
            font-size: 36px;
        }
        .offers-second-section-button-txt {
            font-size: 16px;
        }
        .offers-second-section-button-txt-description {
            font-size: 10px;
        }
        .offers-second-section-first-content {
            padding: 24px !important;
        }
        .offers-second-section-first-div {
            padding: 0px !important;
        }
        .offers-second-section-first-txt,
        .offers-second-section-second-txt {
            font-size: 12px;
        }
        .offers-landing-section-first-content-title {
            font-size: 36px;
        }
        .offers-landing-section-first-content-description {
            font-size: 14px;
        }
    }
    @media (max-width: 475px) {
        .ct-seventh-section-first-div {
            padding: 48px 24px;
        }
    }
    @media (max-width: 425px) {
        .offers-second-section-first-content {
            padding: 12px !important;
        }
        .offers-second-section-first-div {
            padding: 0px !important;
        }
        .offers-second-section-third-txt {
            font-size: 24px;
        }
        .offers-landing-section-first-content-title {
            font-size: 24px;
        }
        .ct-seventh-section-first-content-img img {
            width: 100%;
            height: auto;
        }
    }
    @media (max-width: 1024px) {
        .main {
            border-radius: 0 0 24px 24px;
        }
    }
</style>
<?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/offers_css.blade.php ENDPATH**/ ?>