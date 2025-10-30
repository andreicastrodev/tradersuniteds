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
        background-color: #fff;
        margin-bottom: 50px;
        transition: background-color 0.5s;
        border-radius: 0 0 48px 48px;
        overflow: hidden;
        position: relative;
    }

    body {

        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    /* FIRST SECTION */

    .rating-view-landing-section {
        background-color: #fff;
        position: relative;
        padding-bottom: 24px;

    }

    .rating-view-landing-section-container {
        max-width: 1200px;
        height: 100%;
        padding-left: 10px;
        padding-right: 10px;
    }

    .pt-120-d {
        padding-top: 120px;
    }

    .rating-view-landing-section-header {
        border: 1px solid #E6E7E7;
        /* min-height: 211.2px; */
        border-radius: 12px;
        --tw-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;
        --tw-shadow-colored: 0px 0px 1px 0px var(--tw-shadow-color), 0px 4px 4px 0px var(--tw-shadow-color);
        box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
    }

    .rating-view-landing-section-header-details {
        padding: 24px;

    }

    .rating-view-landing-section-header-details-img {
        border-radius: 12px;
        border: 2px solid var(--subtle-light, #AFB1B6);
        width: 150px;
        height: 150px;
        overflow: hidden;
        min-width: 150px;
    }

    .rating-view-landing-section-header-details-img-fixed {
        border-radius: 6px;
        border: 2px solid var(--subtle-light, #AFB1B6);
        width: 45px;
        height: 45px;
        overflow: hidden;
    }

    .rating-view-landing-section-header-details-information {
        padding: 0px 16px;
    }

    .rating-view-landing-section-header-details-information-Name {
        color: var(--black, #131313);
        font-size: 36px;
        font-style: normal;
        font-weight: 700;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        min-width: 120px;
        max-width: 100%;

    }

    .rating-view-landing-section-header-rating-content {
        color: var(--black, #131313);
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
    }



    /* .rating-view-landing-section-first-div {
        margin: auto;
        padding-top: 120px;
    }
    .rating-view-landing-section-first-content-item-header-img img{
        border-radius: 5px;
    }
    .rating-view-landing-section-first-content-item-header-details {
        padding: 0px 24px;
    }
    .rating-view-landing-section-first-content-item-Name {
        color: var(--black, #131313);
        font-size: 29px;
        font-style: normal;
        font-weight: 700;
        margin: 6px 0px;
    }
    .rating-view-landing-section-first-content-item-tag-name {
        color: #534949;
        font-size: 14px;
        font-style: normal;
        font-weight: 600;
        line-height: 24px;
    }
    .rating-view-landing-section-first-content-item-description {
        padding: 24px;
    }
    .rating-view-landing-section-first-content-item-leave-review-btn {
        border-radius: 10px;
        border: none;
        background: #1681C2;
        color: #FFF;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        padding: 6px 12px;
    }
    .rating-view-landing-section-first-content-item-visit-website-btn {
        border-radius: 10px;
        background: #fff;
        border: 1px solid #777575;
        color: #777575;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        padding: 6px 12px;
    }
    .rating-view-landing-section-nav .nav-link {
        background: var(--surface, #FAFAFA);
        border-bottom: 1px solid var(--subtle-light, #AFB1B6);
        border-radius: 0;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .rating-view-landing-section-nav .nav-link.active, .nav-pills .show>.nav-link {
        border-bottom: 1px solid #0881C1;
        background: #DDF3FF;
        color: #0881C1;
    }
    .rating-view-landing-section-nav .nav-link:hover {
        background: #f0faff;
        border-bottom: 1px solid #0881C1;
    }
    .rating-view-landing-section-second-content {
        position: relative;
        padding: 0px !important; 
        padding-bottom: 24px !important;
    }
    .rating-view-landing-section-second-content-div {
        border-radius: 10px;
        border: 2px solid #E6E7E7;
        background: var(--white, #FFF);
        box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.25);
        position: sticky;
        top: 100px;
        padding: 24px;
    } */

    /* SECOND SECTION */

    .rating-view-second-section {
        position: relative;
        /* border-radius: 0 0 48px 48px; */
        /* padding-bottom: 24px; */
        background: #fff;
    }

    .rating-view-second-section-container {
        max-width: 1200px;
        height: 100%;
    }

    .rating-view-second-section-first-div {
        margin: auto;
    }

    .rating-view-second-section-first-div-first-content {
        flex-direction: column;
    }

    .rating-view-second-section-first-div-first-content-div {
        padding-top: 24px;
    }

    .rating-view-second-section-first-div-first-content-line {
        color: #878686 !important;
        text-align: center;
        font-size: 30px;
        font-style: normal;
        font-weight: 600;
    }

    .rating-view-second-section-first-div-first-content-title {
        color: #131313;
        font-size: 30px;
        font-style: normal;
        font-weight: 700;
    }

    .rating-view-second-section-first-div-padding {
        padding: 24px;
    }

    .rating-view-second-section-first-div-first-content-about-title {
        color: #1681C2;
        font-size: 25px;
        font-style: normal;
        font-weight: 600;
    }

    .rating-view-second-section-first-div-first-content-overview-txt {
        font-size: 14px;
    }

    .rating-view-second-section-first-div-second-content-title {
        color: #FFC400;
        font-size: 30px;
        font-style: normal;
        font-weight: 600;
    }

    .rating-view-second-section-first-div-second-content-item {
        border-radius: 8px;
        border: 2px solid var(--subtle-light, #AFB1B6);
        background: var(--background, #EFEFF0);
        width: 500px;
        height: 150px;
    }

    .rating-view-landing-section-second-content-div-content {
        width: 100%;
    }

    .rating-view-landing-section-second-content-div-content-header {
        text-align: center;
        font-size: 25px;
        font-style: normal;
        font-weight: 300;
    }

    .rating-view-landing-section-second-content-div-content-rating {
        text-align: center;
        color: #08C165;
        font-size: 50px;
        font-style: normal;
        font-weight: 700;
    }

    .rating-view-landing-section-second-content-div-content-organization-rating {
        color: var(--black, #131313);
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        margin-bottom: 12px;
        text-align: center;
    }

    .rating-view-landing-section-second-content-div-content-member-rating {
        color: var(--black, #131313);
        font-size: 16.5px;
        font-style: normal;
        font-weight: 300;
        text-align: center;
    }

    .rating-view-landing-section-second-content-div-content-rating-2 {
        text-align: center;
        color: #08C165;
        font-size: clamp(32px, 6vw, 64px);
        /* Responsive scaling */
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -1px;
        font-family: 'Inter', sans-serif;
        /* Optional: use clean modern font */
    }

    .rating-view-landing-section-second-content-div-content-sub-header-2 {
        color: var(--black, #131313);
        text-align: center;
        font-size: 16px;
        font-style: normal;
        font-weight: 350;
        margin: auto;
    }

    .cor-sub-header-2 {
        width: 175px;
    }

    .rating-view-landing-section-second-content-div-content-category {
        padding-bottom: 12px;
        border-bottom: 1px solid #DFDCDC;
        margin-top: 12px;
    }

    .rating-view-landing-section-second-content-div-content-title {
        color: var(--black, #131313);
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        width: 65%;
        letter-spacing: 0.5px;
        /* line-height: 1.8; */
    }

    .rating-view-landing-section-second-content-div-content-rate {
        color: #08C165;
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
    }

    .rating-view-second-section-first-div-body {
        font-size: 14px;
    }

    .rating-view-second-section-first-div-slider {
        position: relative;
    }



    /* THIRD SECTION */

    .rating-view-third-section {
        position: relative;
        padding-bottom: 24px;
        background: #fff;
    }

    .rating-view-third-section-container {
        max-width: 1200px;
        height: 100%;
    }

    .rating-view-third-section-first-div {
        margin: auto;
    }

    .rating-view-third-section-first-div-first-content-title {
        color: #131313;
        font-size: 30px;
        font-style: normal;
        font-weight: 700;
    }

    .rating-view-third-section-first-div-first-content {
        margin-bottom: 12px;
    }

    .rating-view-second-section-first-div-first-content-filter-div {
        padding-top: 12px;
        justify-content: space-between;
    }

    .rating-view-second-section-first-div-first-content-filter-label {
        color: #414141;
        font-style: normal;
        font-weight: 600;
        font-size: 14px;
    }

    .rating-search-category {
        border-radius: 20px;
        border: 2px solid var(--subtle-2, #AFB1B6);
        display: flex;
        font-size: 12px;
    }

    .rating-search-sort {
        border: none;
        background-color: transparent;
        font-size: 12px;
    }

    .rating-view-third-section-first-div-first-content-comment-div {
        border-radius: 10px;
        border: 1px solid #D9D9D9;
        background: #FFF;
        margin-bottom: 12px;
    }

    .rating-view-third-section-first-div-first-content-comment-div-header {
        padding: 12px;
    }

    .rating-view-third-section-first-div-first-content-comment-div-header-profile-img img {
        border-radius: 9999px;
        border: 2px solid var(--subtle-light, #AFB1B6);
    }

    .rating-view-third-section-first-div-first-content-comment-div-header-profile-name {
        color: #414141;
        font-size: 24px;
        font-style: normal;
        font-weight: 600;
    }

    .rating-view-third-section-first-div-first-content-comment-div-header-profile-bio {
        color: #878686;
        font-size: 16px;
        font-style: normal;
        font-weight: 300;
    }

    .rating-view-third-section-first-div-first-content-comment-div-header-tags {
        flex-direction: column;
    }

    .rating-view-third-section-first-div-first-content-comment-div-header-tag {
        border-radius: 5px;
        border: 1px solid #E6E7E7;
        background: #FFF;
        font-size: 12px;
        font-style: normal;
        font-weight: 600;
        padding: 3px 6px;
        width: auto;
    }

    .rating-view-third-section-first-div-first-content-comment-div-body {
        padding: 0 12px 12px 12px;
        border-bottom: 1px solid #D9D9D9;
    }

    .rating-view-third-section-first-div-first-content-comment-date {
        color: #534949;
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        line-height: 23px;
        width: 125px;
    }

    .rating-view-third-section-first-div-first-content-comment-header {
        margin-bottom: 12px;
    }

    .rating-view-third-section-first-div-first-content-comment-title {
        color: #534949;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
    }

    .rating-view-third-section-first-div-first-content-comment-description {
        overflow: hidden;
        text-overflow: ellipsis;
        text-align: justify;
        display: -webkit-box;
        -webkit-line-clamp: 5;
        /* Show 4 lines before truncating */
        -webkit-box-orient: vertical;
        transition: max-height 0.3s ease;
        font-size: 14px;
    }

    .rating-view-third-section-first-div-first-content-comment-div-option {
        padding: 12px;

    }

    .rating-view-third-section-first-div-first-content-comment-div-option-txt {
        color: var(--black, #131313);
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
    }

    .rating-view-third-section-first-div-first-content-comment-div-body-response {
        padding: 12px;
        border-top: 1px solid #D9D9D9;
    }

    .rating-view-third-section-first-div-first-content-comment-div-header-profile-company {
        color: #414141;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
    }

    .rating-view-landing-section-second-content-div-content-rating-comment {
        margin-bottom: 24px;
    }

    .rating-view-third-section-rating-comment-txt {
        color: #000;
        font-size: 18px;
        font-style: normal;
        font-weight: 600;
        text-align: center;
        margin: 12px;
    }


    .rating-view-third-section-first-div-first-content-no-comment-text span {
        font-weight: 600;
    }

    /* FOURTH SECTION */

    .rating-view-fourth-section {
        position: relative;
        border-radius: 0 0 48px 48px;
        padding-bottom: 24px;
        background: #fff;
    }

    .rating-view-fourth-section-container {
        max-width: 1200px;
        height: 100%;

    }

    .rating-view-fourth-section-first-div {
        margin: auto;
        padding: 48px;
    }

    .rating-view-fourth-section-first-content-title {
        color: #534949;
        font-size: 46px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 32px;
    }

    .rating-view-fourth-section-first-content-description {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 32px;
    }

    .rating-view-fourth-section-first-content-btn {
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

    @media (max-width: 490px) {
        .d-flx-m {
            flex-direction: column;
            gap: 0px !important;
        }

        .rating-view-landing-section-header-details-information {
            padding: 0px 8px;
        }

        /* .rating-view-landing-section-header-details-information-Name{
            font-size: 24px !important;
        } */
        .rating-view-landing-section-first-content-item-tag-name {
            font-size: 12px !important;
        }

        .rating-view-landing-section-first-content-item-tag-name svg {
            height: 1rem !important;
            width: 1rem !important;
        }

        .claimed-wrap {
            display: flex;
            margin-bottom: 3px !important;
        }

    }


    @media (max-width: 700px) {
        .bg33 {
            display: flex;
            gap: 50px;
        }

        .rating-view-landing-section-header-rating-content {
            display: flex;
            text-align: center;
            gap: 0px !important;
            flex-direction: column;
        }

        .rating-view-landing-section-header-details-information {
            width: fit-content;
        }

        .pt-120-d {
            padding-top: 80px !important;
        }

        .rating-view-landing-section-header-details {
            padding: 12px !important;
        }

        .write-review-btn-2 {
            width: 120px !important;
            padding: 0.4rem 0.8rem !important;
            font-size: 0.7rem !important;
            margin: 3px 0px !important;
        }

        .write-review-btn-2 svg {
            height: 1rem !important;
            width: 1rem !important;
        }

        .visit-website-btn {
            width: 120px !important;
            padding: 0.4rem 0.8rem !important;
            font-size: 0.7rem !important;
            margin: 3px 0px !important;
        }

        .visit-website-btn svg {
            height: 1rem !important;
            width: 1rem !important;
        }

        .m-col-r {
            width: 100% !important;
        }

        .dis {
            display: flex;
            flex-direction: column;
            padding-left: 0px !important;
            padding-right: 0px !important;
        }

        .dis2 {
            display: flex;
            flex-direction: column-reverse;
        }
    }

    .write-review-btn {
        width: fit-content;
        margin: 6px 0px;
        border-radius: 6px;
        border: none;
        background: #1681C2;
        color: #FFF;
        font-size: 16px;
        font-weight: 400;
        padding: 8px;
        display: block;
        text-align: center;
        text-decoration: none;
    }

    .visit-website-btn {
        width: fit-content;
        margin: 6px 0px;
        border-radius: 6px;
        border: none;
        color: #777575;
        border: 1px solid #777575;
        font-size: 16px;
        font-weight: 600;
        padding: 8px;
        display: block;
        text-align: center;
        text-decoration: none;
        display: flex;
        align-items: center
    }

    .write-review-btn-2 {
        width: fit-content;
        margin: 6px 0px;
        border-radius: 6px;
        border: none;
        background: #1681C2;
        color: #FFF;
        font-size: 16px;
        font-weight: 400;
        padding: 8px;
        display: flex;
        text-align: center;
        text-decoration: none;
        align-items: center;
    }

    .claimed-wrap {
        display: flex;
        margin-bottom: 6px;
    }



    .rating-view-landing-section-header-details * {
        letter-spacing: 0.5px;
        line-height: 1.5;
    }