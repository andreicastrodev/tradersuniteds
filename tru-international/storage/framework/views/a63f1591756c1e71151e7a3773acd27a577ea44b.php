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
    .about-landing-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        background: linear-gradient(180deg, rgb(19 19 19 / 0.7) -17.26%, rgb(86 158 76 / 0.7) 104.11%), linear-gradient(0deg, #8ecb86 -16.97%, #569e4c 19.73%, #569e4c 51.67%) !important;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .about-landing-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 120px;
    }
    .about-landing-section-first-div {
        margin-top: auto;
    }
    .about-landing-section-first-content-title {
        color: #fff;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-landing-section-first-content-description {
        color: rgb(255 255 255 / 0.7);
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-second-third-section {
        position: relative;
    }
    .about-second-section-container {
        max-width: 1024px;
        height: 100%;
        padding-top: 120px;
    }
    .about-second-section-first-div {
        border-radius: 48px;
        padding: 0 92px;
    }
    .about-second-section-first-content-title {
        color: #131313;
        max-width: 500px;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-second-section-first-content-description {
        color: rgb(13 18 22 / 0.7);
        font-size: 16px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-third-section {
        position: relative;
    }
    .about-section-container {
        max-width: 1024px !important;
        height: 100%;
        padding-top: 120px;
    }
    .about-fifth-section-title {
        color: #131313;
        text-align: center;
        font-size: 36px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-fifth-section-title span {
        color: #e7aa2d !important;
    }
    .about-section-card {
        padding: 26px;
    }
    .about-section-card-1 {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 48px;
        padding: 64px;
        background-color: #9ad9ff;
        fill: #9ad9ff;
        filter: drop-shadow(0 12px 24px rgb(154 217 255 / 0.48));
        min-height: 250px;
    }
    .about-section-card-title {
        color: #131313;
        font-size: 36px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-title span {
        color: #1681c2;
    }
    .about-section-card-description {
        color: rgb(13 18 22 / 0.7);
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-2 {
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 48px;
        padding: 64px;
        background-color: #8ecb86;
        fill: #8ecb86;
        filter: drop-shadow(0 12px 24px rgb(142 203 134 / 0.48));
        min-height: 250px;
    }
    .mission-title-span {
        color: #569e4c !important;
    }
    .about-section-card-content img {
        height: 100px;
    }
    .about-fourth-section {
        position: relative;
    }
    .about-fourth-section-container {
        height: 100%;
        padding-top: 120px;
    }
    .about-fourth-section-first-div {
        position: relative;
        height: 100%;
    }
    .about-fourth-section-first-content-title {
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
        padding: 92px;
        height: auto;
    }
    .swiper-slide-active {
        background: #bdc8ff !important;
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
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .swiper-slide-description {
        margin-top: 12px;
        color: rgb(13 18 22 / 0.7);
        font-size: 16px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-fifth-section {
        position: relative;
        padding-top: 28px;
    }
    .about-fifth-section-container {
        max-width: 1024px;
        height: 100%;
    }
    .about-fifth-section-title {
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
    .about-fifth-section-title span {
        color: #e7aa2d !important;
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
        margin-left: 5px;
        color: #131313;
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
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
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 24px;
        padding: 36px;
        background-color: #9ad9ff;
        fill: #9ad9ff;
        filter: drop-shadow(0 12px 24px rgb(154 217 255 / 0.48));
        min-height: 380px;
    }
    .about-section-card-fifth-2 {
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 24px;
        padding: 36px;
        background-color: #ffca5d;
        fill: var(--light-gold, #ffca5d);
        filter: drop-shadow(0 12px 24px rgb(255 202 93 / 0.48));
        min-height: 380px;
    }
    .about-section-card-fifth-3 {
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 24px;
        padding: 36px;
        background-color: #8ecb86;
        fill: #8ecb86;
        filter: drop-shadow(0 12px 24px rgb(142 203 134 / 0.48));
        min-height: 380px;
    }
    .about-section-card-fifth-4 {
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 48px;
        padding: 64px;
        background-color: #d9d9d9;
        fill: #d9d9d9;
        filter: drop-shadow(0 12px 24px rgb(217 217 217 / 0.48));
        min-height: 250px;
    }
    .modal-body {
        padding: 34px;
    }
    .about-sixth-third-section {
        position: relative;
    }
    .about-sixth-section-container {
        max-width: 1000px;
        height: 100%;
        padding-top: 120px;
    }
    .about-sixth-section-first-div {
        border-radius: 48px;
        padding: 0 92px !important;
    }
    .about-sixth-section-first-content-img-quote img {
        height: 28px;
        aspect-ratio: 1/1;
    }
    .about-sixth-section-first-content-title {
        margin-top: -18px;
        margin-left: 36px;
        color: rgb(13 18 22 / 0.7);
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-sixth-section-first-content-title i {
        color: #e7aa2d;
    }
    .about-sixth-section-first-content-description {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-seven-section {
        position: relative;
    }
    .about-seven-section-title {
        color: #131313;
        text-align: center;
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-seven-section-title span {
        color: #569e4c !important;
    }
    .about-seven-section-card-title {
        color: #131313;
        font-size: 36px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-seven-section-card-description {
        margin-top: 18px;
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-cards-seven {
        padding-top: 52px;
    }
    .about-section-card-seven {
        padding: 26px;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .about-section-card-seven:hover {
        transition: 0.3s ease-in-out;
        background: #e6e7e7;
        box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
    }
    .about-section-card-seven-title {
        color: #569e4c;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-seven-description {
        color: rgb(13 18 22 / 0.7);
        font-size: 15px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-seven {
        text-decoration: none;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
        border-radius: 24px;
        padding: 32px;
        background: #fff;
    }
    .about-section-card-seven-content {
        margin-bottom: 24px;
    }
    .about-section-card-seven-content img {
        border-radius: 12px;
    }
    .about-section-card-seven-date-text {
        color: #414141;
        font-size: 12px;
        font-style: normal;
        font-weight: 400;
        line-height: 20px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .about-section-card-seven-btn {
        margin-top: auto;
        color: #569e4c;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        font-size: 16px;
        text-decoration-line: underline;
    }
    .Be-a-TRU-btn {
        cursor: pointer;
    }
    .modal-body {
        padding: 34px;
    }
    .about-eight-section {
        position: relative;
    }
    .about-eight-section-container {
        max-width: 1000px;
        padding-top: 120px;
    }
    .about-eight-section-first-div {
        padding: 0 92px;
    }
    .about-eight-section-first-content-title {
        color: #131313;
        max-width: 500px;
        font-size: 48px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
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
        background: #f7f7f7;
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
        background: url(assets/images/about-images/eight-section/modal.webp);
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
    }
    .media-kit-modal-body {
        padding: 0px !important;
    }
    .media-kit-modal-content {
        padding: 0px !important;
    }
    .about-nineth-section {
        position: relative;
    }
    .about-nineth-section-container {
        max-width: 1024px;
        padding-top: 120px;
    }
    .about-nineth-section-first-div {
        padding: 0 92px;
    }
    .about-nineth-section-first-content {
        background: #131313;
        border-radius: 48px;
        padding: 92px;
        box-shadow: rgb(0 0 0 / 0.24) 0 3px 8px;
    }
    .about-nineth-section-first-content-title {
        color: #fff;
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .form-label {
        color: #e6e7e7;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        display: block !important;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .contact-us {
        padding: 12px 16px;
        border-radius: 8px;
        background: #414141;
        color: #fff;
        font-size: 15px;
        font-style: normal;
        font-weight: 300;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        border: none !important;
    }
    .Be-a-TRU-btn:hover {
        color: #fff;
    }
    .contact-us:focus {
        background: #fff !important;
        color: #131313;
    }
    .contact-us::placeholder {
        color: #9e9e9e;
    }
    .iti {
        width: 100%;
    }
    .about-eleventh-section {
        position: relative;
    }
    .about-eleventh-section-container {
        max-width: 1024px;
        height: 100%;
    }
    .about-eleventh-section-first-div {
        padding: 120px 92px;
    }
    .about-eleventh-section-first-content-title {
        color: #131313;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    @media (max-width: 1024px) {
        .about-eleventh-section-first-content-title {
            font-size: 42px;
        }
        .about-eleventh-section-first-div {
            border-radius: 24px;
            padding: 24px;
            padding-bottom: 120px;
        }
    }
    @media (max-width: 767px) {
        .about-eleventh-section-first-div {
            padding: 48px;
            padding-bottom: 24px;
        }
        .Be-a-TRU-btn {
            margin: auto;
        }
    }
    @media (max-width: 425px) {
        .about-section-card-seven-content img {
            width: 100%;
            height: auto;
        }
        .about-eleventh-section-first-div {
            padding: 24px;
        }
    }
    @media (max-width: 1024px) {
        .about-nineth-section-first-div {
            border-radius: 24px;
            padding: 24px;
        }
        .about-nineth-section-container {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
    }
    @media (max-width: 767px) {
        .about-nineth-section-container {
            padding-top: 24px;
        }
        .about-nineth-section-first-div {
            padding: 48px;
        }
        .about-nineth-section-first-content {
            padding: 24px;
            border-radius: 24px;
        }
    }
    @media (max-width: 500px) {
        .about-nineth-section-container {
            padding-left: 0px !important;
            padding-right: 0px !important;
        }
        .about-nineth-section-first-content {
            border-radius: 0;
        }
        .about-nineth-section-first-div {
            padding: 0px !important;
        }
    }
    @media (max-width: 1024px) {
        .about-eight-section-first-content-title {
            font-size: 42px;
        }
        .about-eight-section-first-div {
            border-radius: 24px;
            padding: 24px;
        }
    }
    @media (max-width: 767px) {
        .about-eight-section-first-div {
            padding: 48px;
        }
        .about-eight-section-first-content-img {
            max-width: 425px;
        }
        .about-eight-section-container {
            padding-top: 24px;
        }
    }
    @media (max-width: 425px) {
        .about-eight-section-first-div {
            padding: 24px !important;
        }
    }
    @media (max-width: 1024px) {
        .rpp-fifth-section-title {
            margin-top: 32px;
        }
    }
    @media (max-width: 1024px) {
        .about-section-card-fifth-title {
            font-size: 18px;
        }
        .content-title-no {
            font-size: 16px !important;
            width: 24px !important;
            min-width: 24px !important;
            max-height: 24px !important;
        }
    }
    @media (max-width: 599px) {
        .spotlight-text-div {
            margin-left: 0px !important;
        }
        .about-section-card-title {
            font-size: 24px;
            font-style: normal;
            font-weight: 600;
            line-height: 36px;
        }
        .about-section-card-1,
        .about-section-card-2,
        .about-section-card-3,
        .about-section-card-4 {
            padding: 24px !important;
        }
        .about-fifth-section-title {
            padding-top: 32px;
            max-width: 400px;
            font-size: 32px;
            line-height: 40px;
        }
        .about-section-card-1-title,
        .about-section-card-2-title,
        .about-section-card-3-title,
        .about-section-card-4-title {
            font-size: 24px;
            line-height: 36px;
        }
        .ct-section-card-content {
            margin-top: 12px;
            font-size: 16px;
            line-height: 24px;
        }
        .rpp-section-first-content {
            width: auto !important;
            height: auto !important;
        }
    }
    @media (max-width: 767px) {
        .about-fourth-section-container {
            padding-top: 0;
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
    @media (max-width: 599px) {
        .spotlight-text-div {
            margin-left: 0px !important;
        }
        .ct-section-card-title {
            font-size: 24px;
            font-style: normal;
            font-weight: 600;
            line-height: 36px;
        }
        .ct-section-card-1,
        .ct-section-card-2,
        .ct-section-card-3,
        .ct-section-card-4 {
            padding: 24px !important;
        }
        .ct-fifth-section-title {
            padding-top: 32px;
            max-width: 400px;
            font-size: 32px;
            line-height: 40px;
        }
        .ct-section-card-1-title,
        .ct-section-card-2-title,
        .ct-section-card-3-title,
        .ct-section-card-4-title {
            font-size: 24px;
            line-height: 36px;
        }
        .ct-section-card-content {
            margin-top: 12px;
            font-size: 16px;
            line-height: 24px;
        }
        .rpp-section-first-content {
            width: auto !important;
            height: auto !important;
        }
    }
    @media (max-width: 1024px) {
        .about-second-section-first-content-description {
            font-size: 14px;
            font-style: normal;
        }
        .about-second-section-first-content-title {
            font-size: 42px;
        }
        .about-second-section-first-div {
            border-radius: 24px;
            padding: 24px;
        }
    }
    @media (max-width: 767px) {
        .about-second-section-first-div {
            padding: 48px;
        }
        .about-section-card-content {
            max-width: 425px;
        }
    }
    @media (max-width: 475px) {
        .about-second-section-first-div {
            padding: 48px 24px;
        }
        .about-eight-section-first-div {
            padding: 48px 24px;
        }
        .about-eleventh-section-first-div {
            padding: 48px 24px;
        }
    }
    @media (max-width: 425px) {
        .about-second-section-first-div {
            padding: 24px !important;
        }
        .about-landing-section-first-content-img img {
            width: 100%;
            height: auto;
        }
        .about-second-section-first-content-img img {
            width: 100%;
            height: auto;
        }
        .about-section-card-fifth-content img {
            width: 100%;
            height: auto;
        }
        .about-eight-section-first-content-img img {
            width: 100%;
            height: auto;
        }
        .about-eleventh-section-first-content-img img {
            width: 100%;
            height: auto;
        }
    }
    @media (max-width: 1024px) {
        .about-landing-section {
            border-radius: 0 0 24px 24px;
        }
    }
    @media (max-width: 767px) {
        .about-landing-section-first-content-txt {
            margin: auto;
        }
        .about-landing-section-first-content-description {
            margin: auto;
        }
        .Be-a-TRU-btn {
            margin: auto;
        }
        .about-landing-section-first-content-title {
            font-size: 36px;
        }
        .about-landing-section-first-content-description {
            font-size: 14px;
        }
        .about-landing-section {
            max-height: 450px;
        }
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
</style>
<?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/about_css.blade.php ENDPATH**/ ?>