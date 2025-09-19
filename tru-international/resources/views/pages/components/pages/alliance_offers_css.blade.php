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
        background-color: #fff;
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
    .alliance-offers-landing-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        background: linear-gradient(180deg, rgba(0, 0, 0, 0.10) -17.26%, rgba(22, 129, 194, 0.10) 104.11%), linear-gradient(0deg, #8ECB86 -16.97%, #65BE58 19.73%, #569E4C 51.67%);
        max-height: 520px;
    }
    .alliance-offers-landing-section-container {
        max-width: 800px;
        height: 100%;
    }
    .alliance-offers-landing-section-first-div {
        margin: auto;
        padding-top: 120px;
    }
    .alliance-offers-landing-section-first-content-title {
        color: #fff;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-landing-section-first-content-description {
        color: rgb(255 255 255 / 0.7);
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-landing-section-first-content {
        padding-bottom: 24px;
    }
   

    .alliance-offers-offers-second-section {
        position: relative;
    }
    .alliance-offers-second-section-container {
        max-width: 100%;
        height: 100%;
    }
    .alliance-offers-second-section-first-div {
        border-radius: 48px;
        padding: 24px;
    }
    /* .alliance-offers-second-section-first-content {
        padding: 48px !important;
    } */
    .alliance-offers-second-section-first-txt {
        color: #131313;
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    
    .alliance-offers-second-section-second-txt {
        color: rgb(13 18 22 / .7);
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .alliance-offers-second-section-select-form {
        border-radius: 24px;
        border: 1px solid #D8D8D8;
        max-width: 400px;
        margin: auto;
        text-align: center;
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .alliance-offers-second-section-select-form option {
        border-radius: 24px;
    }

    .alliance-offers-third-section {
        position: relative;
        padding-bottom: 48px;
    }

    .alliance-offers-third-section-first-div .row > * {
        padding: 0 !important;
    }

    
    .alliance-offers-third-section-cards-div {
        max-width: 1200px;
        margin: auto;
    }
    .alliance-offers-third-section-cards-padding {
        padding: 12px !important;
    }
    .alliance-offers-third-section-card-second-div-standard {
        min-height: 626.4px;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        border-top: none !important;
        border: 2px solid #dab05d;
        background: #fff;
    }
    .alliance-offers-third-section-card-core-benifits-div {
        min-height: 300px;
    }
    .alliance-offers-third-section-card-second-div-prime {
        min-height: 626.4px;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        border-top: none !important;
        border: 2px solid #3b89b5;
        background: #fff;
    }
    .custom-popover {
        --bs-popover-max-width: 300px;
        --bs-popover-border-color: #569E4C;
        --bs-popover-header-bg: #8ECB86;
        --bs-popover-header-color: #131313;
        --bs-popover-body-padding-x: 1rem;
        --bs-popover-body-padding-y: .5rem;
        font-family: "Schibsted Grotesk", sans-serif;
        cursor: pointer;
    }
    .custom-standard-popover {
        --bs-popover-max-width: 400px;
        --bs-popover-border-color: #dab05d;;
        --bs-popover-header-bg: #ffe2a6;
        --bs-popover-header-color: #131313;
        --bs-popover-body-padding-x: 1rem;
        --bs-popover-body-padding-y: .5rem;
        font-family: "Schibsted Grotesk", sans-serif;
        cursor: pointer;
    }
    .custom-prime-popover {
        --bs-popover-max-width: 400px;
        --bs-popover-border-color: #3b89b5;
        --bs-popover-header-bg: #a2deff;
        --bs-popover-header-color: #131313;
        --bs-popover-body-padding-x: 1rem;
        --bs-popover-body-padding-y: .5rem;
        font-family: "Schibsted Grotesk", sans-serif;
        cursor: pointer;
    }
    .custom-pro-popover {
        --bs-popover-max-width: 400px;
        --bs-popover-border-color: #3ec32b;
        --bs-popover-header-bg: #acf7a1;
        --bs-popover-header-color: #131313;
        --bs-popover-body-padding-x: 1rem;
        --bs-popover-body-padding-y: .5rem;
        font-family: "Schibsted Grotesk", sans-serif;
        cursor: pointer;
    }
    .alliance-offers-third-section-card-second-div-pro {
        min-height: 626.4px;
        border-radius: 0 0 16px 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        border-top: none !important;
        border: 2px solid #3ec32b;
        background: #fff;
    }
    .alliance-offers-third-section-card-standard {
        border-radius: 16px 16px 0 0;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 2px solid #dab05d;
        border-bottom: none !important;
        min-height: 350px;
    }
    .alliance-offers-third-section-card-standard {
        border-radius: 16px 16px 0 0;
        background: #ffe2a6;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 2px solid #dab05d;
        border-bottom: none !important;
        min-height: 350px;
    }
    .alliance-offers-third-section-card-prime {
        border-radius: 16px 16px 0 0;
        background: #a2deff;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 2px solid #3b89b5;
        border-bottom: none !important;
        min-height: 350px;
    }
    .alliance-offers-third-section-card-pro {
        border-radius: 16px 16px 0 0;
        background: #acf7a1;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 2px solid #3ec32b;
        border-bottom: none !important;
        min-height: 350px;
    }
    .alliance-offers-third-section-card-standard .alliance-offers-third-section-card-title {
        color: #9b721d;
    }
    .alliance-offers-third-section-card-prime .alliance-offers-third-section-card-title {
        color: #0a72ad;
    }
    .alliance-offers-third-section-card-pro .alliance-offers-third-section-card-title {
        color: #2a981a;
    }
    .alliance-offers-third-section-card-title {
        font-size: 28px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-description {
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-price {
        padding: 24px 0;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-price span {
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-btn-standard {
        border-radius: 12px;
        background: #edb137;
        padding: 12px;
        cursor: pointer;
    }
    .alliance-offers-third-section-card-btn-prime {
        border-radius: 12px;
        background: #2da9ed;
        padding: 12px;
        cursor: pointer;
    }
    .alliance-offers-third-section-card-btn-pro {
        border-radius: 12px;
        background: #3ad024;
        padding: 12px;
        cursor: pointer;
    }
    .alliance-offers-third-section-card-btn-txt {
        color: #fff;
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-second-div-first-txt {
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-second-div-everything-txt {
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-third-section-card-second-div-txt {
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
    
    .alliance-offers-fourth-section {
        position: relative;
        background: #F7F7F7;
    }
    .alliance-offers-fourth-section-container {
        max-width: 900px;
        height: 100%;
    }
    .alliance-offers-fourth-section-first-div {
        margin: auto;
        padding: 24px 0px;
    }
    .alliance-offers-fourth-section-first-content-title {
        color: #2DA9ED;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-fourth-section-first-content-description {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-fourth-section-first-content {
        padding-bottom: 24px;
    }

    .alliance-offers-fifth-section {
        position: relative;
    }
    .alliance-offers-fifth-section-container {
        max-width: 900px;
        height: 100%;
    }
    .alliance-offers-fifth-section-first-div {
        margin: auto;
        padding: 48px 0px;
    }
    .alliance-offers-fifth-section-first-content-title {
        color: #E7AA2E;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-fifth-section-first-content-description {
        color: #fff;
        font-size: 28px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .alliance-offers-fifth-section-first-content {
        padding-bottom: 24px;
    }

    .alliance-offers-fifth-section-contact-input {
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        border-radius: 12px;
        border: 1px solid #D8D8D8;
    }
    
    @media (max-width: 768px) {
        .alliance-offers-third-section-card-standard,
        .alliance-offers-third-section-card-prime,
        .alliance-offers-third-section-card-pro {
            min-height: auto;
        }

        .alliance-offers-second-section-second-txt {
            font-size: 12px;
        }
        .alliance-offers-landing-section-first-content-title {
            font-size: 36px;
        }
        .alliance-offers-landing-section-first-content-description {
            font-size: 14px;
        }
    }
    @media (max-width: 425px) {
        .alliance-offers-second-section-first-content {
            padding: 24px !important;
        }
        .alliance-offers-second-section-first-div {
            padding: 0px !important;
        }
    }
    @media (max-width: 1024px) {
        .main {
            border-radius: 0 0 24px 24px;
        }

        .alliance-offers-fourth-section-first-content-title {
            font-size: 42px;
        }
    }

    @media (max-width: 1200px) {
        .alliance-offers-third-section-card-second-div-standard,
        .alliance-offers-third-section-card-second-div-prime,
        .alliance-offers-third-section-card-second-div-pro {
            min-height: 474px !important;
        }
        .alliance-offers-third-section-card-core-benifits-div {
            min-height: auto;
        }
    }

    @media (max-width: 768px) {
        .alliance-offers-third-section-card-second-div-standard,
        .alliance-offers-third-section-card-second-div-prime,
        .alliance-offers-third-section-card-second-div-pro {
            min-height: 100% !important;
        }
        .alliance-offers-third-section-third-txt {
            font-size: 36px;
        }
        .alliance-offers-third-section-button-txt {
            font-size: 16px;
        }
        .alliance-offers-third-section-button-txt-description {
            font-size: 10px;
        }
        .alliance-offers-third-section-first-content {
            padding: 24px !important;
        }
        .alliance-offers-third-section-first-div {
            padding: 0px !important;
        }
        .alliance-offers-third-section-first-txt,
        .alliance-offers-third-section-second-txt {
            font-size: 12px;
        }
        .offers-landing-section-first-content-title {
            font-size: 36px;
        }
        .offers-landing-section-first-content-description {
            font-size: 14px;
        }
    }

    @media (max-width: 425px) {
        .alliance-offers-third-section-first-content {
            padding: 12px !important;
        }
        .alliance-offers-third-section-first-div {
            padding: 0px !important;
        }
        .alliance-offers-third-section-third-txt {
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


    /*  */
    .about-nineth-section-container {
        max-width: 1024px;
        padding: 48px;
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
    .btn-content {
        cursor: pointer;
        border: none;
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
            padding-top: 48px;
        }
        .about-nineth-section-first-div {
            padding: 48px;
        }
        .about-nineth-section-first-content {
            padding: 24px;
            border-radius: 24px;
        }
        .alliance-offers-landing-section-first-div {
            padding-top: 88px;
            padding-bottom: 32px;
        }
    }
    @media (max-width: 500px) {
        .about-nineth-section-container {
            padding-left: 0px !important;
            padding-right: 0px !important;
        }
        .alliance-offers-fourth-section-first-content-title {
            font-size: 28px;
        }

        .alliance-offers-fourth-section-first-content-description {
            font-size: 14px;
            font-weight: 500;
        }

        .about-nineth-section-first-content {
            border-radius: 0;
        }
        .about-nineth-section-first-div {
            padding: 0px !important;
        }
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
        background: url('{{ asset('assets/images/alliance-images/alliance-modal.png') }}');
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
