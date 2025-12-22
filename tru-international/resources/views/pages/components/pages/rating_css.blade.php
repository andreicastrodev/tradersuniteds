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
        border-radius: 0 0 48px 48px;
    }

    body {
        /* background-color: #fff !important; */
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        display: none;
    }

    /* FIRST SECTION */

    .rating-landing-section {
        margin-bottom: 24px;
        position: relative;
        border-radius: 0 0 48px 48px;
        background: linear-gradient(0deg, #E7AA2D -29.76%, #F8D07D 24.17%, #FFEFCD 104.42%);
        max-height: 520px;
        box-shadow: rgb(0 0 0 / .24) 0 3px 8px;
    }

    .rating-landing-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .rating-landing-section-first-div {
        margin: auto;
        padding-top: 120px;
    }

    .rating-landing-section-first-content-title {
        color: #534949;
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .rating-second-section-subpage-trans-scale {
        transform: scale(0.9) !important;
    }

    .sort-padding-wrap {
        margin-right: 40px !important;
    }

    .rating-landing-section-first-content-description {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .section-remover {
        display: none;
    }

    .rating-landing-section-first-content-sub-description {
        color: #534949;
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .rating-landing-section-first-content-sub-description a {
        color: #0881C1;
        font-weight: 600;
        text-decoration: none;
    }

    .rating-landing-section-first-content {
        padding-bottom: 24px;
    }

    .rating-landing-section-search-div {
        border-radius: 28px;
        width: 100%;
        background: #fff;
        margin: 36px 0px;
        z-index: 1045;
        flex-direction: column;
        position: relative;
        max-width: 768px;
    }

    .rating-landing-section-search-btn-div {
        padding: 6px 6px 0 6px;
    }

    .rating-landing-section-search-div-dropdown {
        display: none;
        position: absolute;
        top: 0;
        background: #fff;
        width: 100%;
        padding-bottom: 6px;
        /* height: 350px; */
        border-radius: 28px;
        opacity: 0;
        /* transform: translateY(-10px);
        transition: all 0.3s ease; */
        padding-top: 56px;
        z-index: 1;
        overflow: hidden;
    }

    .rating-landing-section-search-div-dropdown[style*="display: block"] {
        opacity: 1;
        /* transform: translateY(0); */
    }

    .rating-landing-section-show-all-btn {
        border-radius: 9999px;
        background: #1681C2;
        border: none;
        padding: 12px 24px;
        font-weight: 400;
        color: #fff !important;
    }

    .darker-background {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.3);
        z-index: 2;
        opacity: 0;
        /* transition: opacity 0.3s ease; */
    }

    .darker-background[style*="display: block"] {
        opacity: 1;
    }


    .rating-landing-section-search-input {
        color: #414141;
        font-size: 16px;
        font-style: normal;
        font-weight: 500;
        line-height: normal;
        border: none;
        outline: none;
        height: 100%;
        width: 100%;
        padding: 0px 18px;
    }

    .rating-landing-section-search-btn {
        border-radius: 9999px;
        background: #1681C2;
        border: none;
        padding: 12px 24px;
        font-weight: 400;
        color: #fff !important;
    }

    .rating-landing-section-add-btn-company {
        border-radius: 9999px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        border: none;
        padding: 12px 24px;
        font-weight: 400;
        color: #fff !important;
    }


    .rating-landing-section-all-search-btn {
        display: none;
    }

    .dropdown-item.active,
    .dropdown-item:active {
        background-color: var(--bs-dropdown-link-hover-bg);
    }

    .nav-pills .nav-link svg path {
        stroke: #131313;
        /* default */
        transition: stroke 0.3s ease;
    }

    .nav-pills .nav-link.active svg path {
        stroke: #0881C1;
        /* active state color */
    }


    /* SECOND SECTION */

    .rating-second-section {
        /* background: #fff; */
        position: relative;
        padding: 24px 0px;
    }

    .rating-second-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .rating-second-section-first-content {
        gap: 22px;
        flex-direction: row;
        flex-wrap: wrap;
    }

    .rating-search-category {
        border-radius: 20px;
        border: 2px solid var(--subtle-2, #AFB1B6);
        display: flex;
        margin-bottom: 12px;
        padding-right: 42px;
    }

    .rating-search-category-btn {
        color: #ffffffff;
        text-align: center;
        font-style: normal;
        font-weight: 600;
        border-radius: 5px;
        border: 2px solid #1681C2;
        background: var(--white, #1681C2);
        padding: 10px 12px;
        transition: 0.3s;
    }

    .rating-search-category-btn:hover {
        background: var(--white, #0e5581ff);

    }


    .rating-search-sort {
        border: none;
        background-color: transparent;
        padding-right: 42px;
    }

    .rating-second-section-third-content-item {
        border-radius: 5px;
        border: 1px solid #E6E7E7;
        background: var(--white, #FFF);
        box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.25);
    }

    .rating-second-section-third-content-item-header {
        border-right: 1px solid #E6E7E7;
    }

    .rating-second-section-third-content-item-header-img img {
        border-radius: 5px;
    }

    .rating-second-section-third-content-item-header-details {
        padding: 12px;
    }

    .rating-second-section-third-content-item-Name {
        color: var(--black, #131313);
        font-size: 27px;
        font-style: normal;
        font-weight: 700;
    }

    .rating-second-section-third-content-item-Rating {
        color: var(--black, #131313);
        font-size: 20px;
        font-style: normal;
        font-weight: 300;
        margin: 6px 0px;
    }

    .rating-second-section-third-content-item-Rating span {
        font-weight: 700;
        font-size: 24px;
    }

    .rating-second-section-third-content-item-member-rating {
        color: var(--black, #131313);
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
        /* margin: 6px 0px; */
    }

    .rating-second-section-third-content-item-Ratings {
        margin: 12px 0px;
    }

    .rating-second-section-third-content-item-member-rating span {
        font-weight: 600;
    }

    .rating-second-section-third-content-item-organization-Rating {
        color: var(--black, #131313);
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
        /* margin: 12px 0px; */
    }

    .rating-second-section-third-content-item-organization-Rating span {
        font-weight: 700;
    }

    .rating-second-section-third-content-item-description {
        padding: 24px;
    }

    .rating-second-section-third-content-item-leave-review-btn {
        border-radius: 12px;
        border: none;
        background: #1681C2;
        color: #FFF !important;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        padding: 6px 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .info-icon {
  display: inline-block;
  vertical-align: middle;
  margin-left: 4px;
}

    .rating-second-section-third-content-item-read-review-btn {
        border-radius: 12px;
        border: none;
        background: #E7AA2D;
        color: #FFF !important;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        padding: 6px 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;

    }

    .nav-pills .nav-link {
        background: var(--surface, #FAFAFA);
        border-bottom: 1px solid var(--subtle-light, #AFB1B6);
        border-radius: 0;
        font-size: 14px;
        font-weight: 600;
    }

    .nav-pills .nav-link.active,
    .nav-pills .show>.nav-link {
        border-bottom: 1px solid #0881C1;
        background: #DDF3FF;
        color: #0881C1;
    }

    .tab-pane {
        font-size: 14px;
    }

    .rating-second-section-content-title {
        color: var(--black, #131313);
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
    }

    .rating-second-section-content-title span {
        color: var(--navy-grey, #414141);
    }

    .rating-second-section-second-div-content-company-list {}

    .rating-second-section-second-div-content-company {
        padding: 12px 0px;
        border-bottom: 2px solid #E6E7E7;
    }

    .rating-second-section-third-content-item-website,
    .rating-second-section-third-content-item-location {
        color: var(--black, #131313);
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
    }

    .pagination {
        margin: auto;
    }

    .page-link {
        cursor: pointer;
        background-color: #e9e9e98c
    }

    .rating-second-section-second-div-content-company-filter-section {
        position: sticky;
        top: 100px;
    }

    .rating-second-section-second-div-content-company-filter-div {
        border-radius: 8px;
        border: 2px solid #E6E7E7;
        background: #FFF;
        padding: 24px;

        flex-direction: column;
    }

    .rating-second-section-second-div-content-company-filter-title {
        color: var(--black, #131313);
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .rating-second-section-third-content-search-item {
        border-radius: 5px;
        background-color: #fff;
        border: 1px solid #E6E7E7;
        min-height: fit-content;
        border-radius: 12px;
        padding: 0;
        --tw-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;
        --tw-shadow-colored: 0px 0px 1px 0px var(--tw-shadow-color), 0px 4px 4px 0px var(--tw-shadow-color);
        box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
        animation: fadeUp2 0.6s ease forwards;
        opacity: 0;
        /* start hidden */
        transform: translateY(20px);
        /* start slightly lower */
        max-height: fit-content;
    }

    .rating-second-section-third-content-search-item-header {
        border-right: 1px solid #E6E7E7;
        padding: 12px;
    }

    .rating-second-section-third-content-search-item-description {
        padding: 24px;
    }

    .rating-second-section-third-content-search-item-header-img img {
        border-radius: 12px;
        border: 2px solid var(--subtle-light, #AFB1B6);
        max-width: 150px;
        max-height: 150px;
        overflow: hidden;
        transform: scale(0.9);
    }

    .rating-second-section-third-content-search-item-header-details {
        padding: 0px 16px;
        /* max-width: 274.19px; */
    }

    .rating-second-section-third-content-search-item-Name {
        color: var(--black, #131313);
        font-size: 36px;
        font-style: normal;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        display: block;
    }

    .rating-second-section-third-content-search-item-Rating {
        color: var(--black, #131313);
        font-size: 20px;
        font-style: normal;
        font-weight: 300;
        margin: 6px 0px;
    }

    .rating-second-section-third-content-search-item-Rating span {
        font-weight: 700;
        font-size: 24px;
    }

    .rating-second-section-third-content-search-item-member-rating {
        color: var(--black, #131313);
        font-size: 13.8px;
        font-style: normal;
        font-weight: 300;
        margin: 6px 0px;
    }

    .rating-second-section-third-content-search-item-member-rating span {
        font-weight: 700;
    }

    .rating-second-section-third-content-search-item-organization-Rating {
        color: var(--black, #131313);
        font-size: 11.5px;
        font-style: normal;
        font-weight: 300;
        margin: 12px 0px;
    }

    .rating-second-section-third-content-search-item-organization-Rating span {
        font-weight: 700;
    }

    .rating-second-section-third-content-search-item-leave-review-btn {
        border-radius: 10px;
        border: none;
        background: #1681C2;
        color: #FFF;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        padding: 6px 12px;
    }

    .rating-second-section-third-content-search-item-read-review-btn {
        border-radius: 10px;
        border: none;
        background: #E7AA2D;
        color: #FFF;
        font-size: 14px;
        font-style: normal;
        font-weight: 500;
        padding: 6px 12px;
    }


    /* THIRD SECTION */

    .rating-third-section {
        background: #fff;
        position: relative;
    }

    .rating-third-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .rating-third-section-first-div {
        margin: auto;
        padding: 48px;
    }

    .rating-third-section-first-content-title {
        color: #534949;
        font-size: 46px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 32px;
    }

    .rating-third-section-first-content-description {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 32px;
    }

    .rating-third-section-first-content-btn {
        border-radius: 64px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        background-size: 200% 200%;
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
        transition: 0.4s;
    }

    /* On hover – start moving the gradient smoothly */
    .rating-third-section-first-content-btn:hover {
        animation: gradientMove 2s ease infinite;
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(241, 119, 39, 0.4);
    }

    /* Gradient animation keyframes */
    @keyframes gradientMove {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }



    .rating-third-section-first-content-btn-modal {
        border-radius: 64px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        background-size: 200% 200%;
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
        transition: 0.4s;
    }

    .rating-third-section-first-content-btn-modal:hover {
        animation: gradientMove 2s ease infinite;
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(241, 119, 39, 0.4);
    }

    /* FOURTH SECTION */

    .rating-fourth-section {
        position: relative;
        background: #FAFAFA;
    }

    .rating-fourth-section-container {
        max-width: 1000px;
        height: 100%;
        padding: 20px;
    }

    .rating-fourth-section-first-div {
        margin: auto;
        padding: 48px 0px;

    }

    .rating-fourth-section-first-content-title {
        color: #131313;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }

    .rating-fourth-section-first-content {
        flex: 0 0 auto;
        width: 58.33333333%;
    }

    .rating-fourth-section-content-description {
        color: #131313;
        font-size: 16px;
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

    .rating-sixth-section {
        background: #fff;
        position: relative;
        /* margin-bottom: 50px; */
        border-radius: 0 0 48px 48px;
    }

    .rating-sixth-section-container {
        max-width: 1000px;
        height: 100%;
    }

    .rating-sixth-section-first-div {
        margin: auto;
        padding: 48px 0px;
    }

    .rating-sixth-section-first-content-title {
        color: #131313;
        font-size: 42px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }

    .rating-sixth-section-content-description {
        color: #131313;
        font-size: 18px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        margin-bottom: 24px;
    }













    .offers-second-third-section {
        background: #fff;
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

    .offers-second-section-first-div .row>* {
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

        .cbx-company-card-wrap {
            width: 50% !important;
        }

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
        @media (max-width: 768px) {
            .search-name-website-con {
                flex: 1;
                /* para hindi matulak */
                min-width: 0;
                /* required for ellipsis */
                max-width: 500px !important;
            }

            .search-name-website-con h4 {
                font-size: 14px;
                /* lumiit muna */
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .search-name-website-con h5 {
                font-size: 12px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }



        /* main anchor */
        .dropdown-item.d-flex {
            padding: 6px 12px !important;
        }

        /* text container */
        .trending-text-con,
        .dropdown-item>.my-auto {

            min-width: 0;
            /* required for ellipsis */
        }

        /* company name */
        .trending-text-con h4,
        .dropdown-item>.my-auto h4 {
            font-size: 16px !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 0;
        }

        /* website */
        .trending-text-con h5,
        .dropdown-item>.my-auto h5 {
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin: 0;
        }

        /* rating box */
        .dropdown-item>.ms-auto {
            flex-shrink: 0;
        }


        .m-w-50p {
            /* background-color: red; */
            width: 70%;
        }

        .mt-12p {
            margin-top: 12px;
        }

        .featured-container {
            padding: 22px 8px 16px 7px !important;
            gap: 0px !important;
        }

        .m-pd-15 {
            padding: 15px !important;
        }

        .wrap-review-btn2 {
            display: block !important;

            width: 100%;
        }

        .longtext-desc {
            text-align: left;
            text-decoration: none;
        }

        .rating-second-section-third-content-item-member-rating-wrap-con {
            display: flex;
            margin: 10px;
            flex-direction: column;
            gap: 7px;
        }

        .ct-seventh-section-first-div {
            padding: 48px;
        }

        .ct-seventh-section-first-div {
            padding-bottom: 24px;
        }

        .Be-a-TRU-btn {
            margin: auto;
        }

        .rating-fourth-section-first-div {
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

        .rating-fourth-section-second-content-img img {
            width: 300% !important;
        }

        .m-btn-learnmore {
            display: none !important;
        }

        .w-btn-learnmore {
            display: flex !important;
        }

        .rating-fourth-section-first-content {
            flex: none !important;
            width: 100% !important;
        }

        ratingboard_newrevision .m-w-100p {
            width: 100% !important;
        }
    }

    @media (max-width: 425px) {
        .longtext-desc {
            font-size: 12px !important;
        }

        .col-form-label {
            display: none !important;
        }

        .leave-btn-review {
            padding: 10px !important;
        }

        .read-btn-review {
            padding: 10px !important;
        }

        /* .m-btn-wrap {
            gap: 3px !important;
            flex-direction: column;
        } */

        .rating-second-section-third-content-search-item-description-num h3 {
            font-size: 30px !important;
        }

        .rating-second-section-third-content-search-item-description-num h2 {
            font-size: 14px !important;
        }

        .rating-second-section-third-content-search-item-header-img img {

            max-width: 100px;
            max-height: 100px;
            transform: scale(1);
        }

        .ct-seventh-section-first-div {
            padding: 24px;
        }

        /* .rating-second-section-third-content-search-item-header-img {
            transform: scale(0.9);
        } */

        .m1 {
            padding-left: 0px !important;
            padding-right: 0px !important;
            ;
        }

        .rating-landing-section-search-input {
            font-size: 14px;
            padding: 0px 13px;
        }

        .rating-landing-section-search-btn {
            border-radius: 9999px;
            background: #1681C2;
            border: none;
            padding: 12px 24px;
            font-weight: 400;
            color: #fff !important;
            /* display: none; */
        }

    }

    @media (max-width: 769px) {
        .featured-company-more-wrap {
            width: 100% !important;
            padding-left: 9px !important;
            padding-right: 9px !important;
        }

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
            display: flex;
            flex-direction: column;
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
            /* display: none !important; */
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

        .featured-item h4 {
            font-size: 14px !important;
        }

        .filter-sort-wrap {
            align-items: flex-end;
        }

        .ct-sixth-section-title {
            padding-top: 32px;
            font-size: 32px;
            line-height: 40px;
            max-width: 350px;
        }
    }

    @media (max-width: 599px) {
        .page-link {
            font-size: 12px !important;
            padding: 7px 10px;
        }

        .short-desc {
            display: block !important;
            text-align: center;
        }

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

    @media (max-width: 766px) {

        .non-mt-pd {
            padding: 0 15px 15px 15px !important;
        }

        .rating-second-section-third-content-item-member-rating span {
            padding: 0px !important;
            text-align: center;
            font-size: 26px !important;
        }

        .m-margin-remover {
            margin-left: 0px !important;
            margin-right: 0px !important;
            justify-content: center !important;
        }

        .rating-second-section-third-content-item-member-rating {
            flex-direction: row !important;
            gap: 8px !important;
            justify-content: center;

        }

        .rating-second-section-third-content-search-item-description-num {
            /* background-color: yellow !important; */
            width: 100%;
        }

        .rating-second-section-third-content-search-item-header-wrap-2 {
            display: flex;
            flex-direction: column !important;
        }

        .rating-second-section-third-content-search-item-description {
            display: block !important;

            /* background-color: green; */
            width: 100%;
            /* padding: 0px 15px 15px 15px !important; */

        }

        .rating-second-section-third-content-search-item-description-num {
            padding: 15px !important;
            border-top: 1px solid #E6E7E7;
            transform: scale(1) !important;
            flex-direction: row !important;
            justify-content: space-around;

        }

        .rating-second-section-third-content-search-item-header {
            border-right: none;
            /* background-color: red; */
            width: 100%;
            padding: 15px !important;
            /* padding-top:  15px !important; */
        }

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

    @media (max-width: 767px) {
        .cbx-company-card-wrap {
            width: 100% !important;
        }

        .wrap-review-btn {
            display: none !important;
        }

        .ct-third-section-first-div {
            padding: 20px;
        }

        .ct-third-section {
            background-color: #fff;
        }
    }

    @media (max-width: 599px) {
        .rating-landing-section-first-content-sub-description {
            font-size: 14px;
            display: flex;
            flex-direction: column;
        }

        .fifth-section-header {
            font-size: 36px;
        }

        .rating-fourth-section-first-content-title {
            font-size: 36px;
        }

        .rating-fourth-section-content-description {
            font-size: 14px;
        }

        .rating-third-section-first-content-title {
            font-size: 36px;
        }

        .rating-third-section-first-content-description {
            font-size: 14px;
        }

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

    @media (max-width: 767px) {


        .job-item {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 12px !important;
            width: 100% !important;
        }

        .job-left {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            flex: 1 1 auto !important;
        }

        .job-info {
            display: flex !important;
            flex-direction: column !important;
            overflow: hidden !important;
            word-break: break-word !important;
        }

        .job-info h4,
        .job-info p {
            margin: 0 !important;
            padding: 0 !important;
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: clip !important;
        }

        .job-right {
            flex-shrink: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            min-width: 100px !important;
        }

        .hover-info .btn-group button {
            font-size: 12px !important;
            padding: 4px 6px !important;
        }


        .job-left img {
            width: 50px !important;
            height: 50px !important;
            border-radius: 8px !important;
            object-fit: cover !important;
        }

        .sort-padding-wrap {
            margin-right: 0px !important;
        }

        .rating-second-section-subpage-trans-scale {
            transform: scale(1) !important;
            margin-top: 6px !important;
            margin-bottom: 6px !important;
        }

        #featuredWrapper {
            width: 100% !important;
        }

        .m-pad-3 {
            padding: 5px !important;
        }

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

        .rating-landing-section-first-content-title {
            font-size: 36px;
        }

        .rating-landing-section-first-content-description {
            font-size: 14px;
        }

        /* 
        .rating-second-section-third-content-search-item-header {
            width: 40%;
        }

        .rating-second-section-third-content-search-item-description {
            width: 60%;
        } */

        .m1 {
            flex-direction: column;
            padding-top: 20px;
        }

        .m-rating-companies-wrap {
            display: none !important;
        }

        /* .wrap-review-btn {
            margin-top: 20px;
            display: flex !important;
            gap: 3px;
        } */




        .rating-second-section-third-content-item-leave-review-btn {
            /* border-radius: 20px;
            font-size: 13px; */
            padding: 12px;
        }

        .rating-second-section-third-content-item-read-review-btn {
            /* border-radius: 20px;
            font-size: 13px; */
            padding: 12px;

        }

        .rating-second-section-third-content-search-item-Name {
            font-size: 28px;
        }

        .rating-second-section-third-content-item-Rating {
            font-size: 15px;
        }
    }

    @media (max-width: 375px) {
        .rating-second-section-third-content-search-item-Name {
            font-size: 22px;
        }
    }

    @media (max-width: 475px) {

        .claimed-status {
            padding: 2px 4px !important;
            margin-bottom: 3px !important;
        }

        .rating-view-landing-section-first-content-item-tag-name {
            font-size: 12px !important;
        }

        .claimed-status svg {
            width: 16px;
            height: 16px;
        }

        .rating-second-section-third-content-search-item-website-link {
            font-size: 14px !important;
            margin-bottom: 0px !important;
        }

        /* .wrap-review-btn {
            flex-direction: column !important;
        } */

        .fl3333d {
            flex-direction: column !important;
            align-items: flex-end;
        }

        .wrap-review-btn {
            flex-direction: column !important;
            gap: 3px !important;
        }

        .ct-seventh-section-first-div {
            padding: 48px 24px;
        }

        .rating-second-section-third-content-search-item-header-details {
            padding: 11px;
        }

        .nav-pills .nav-link {
            font-size: 12px !important;
            padding: 7px !important;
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

        .rating-landing-section-first-content-title {
            font-size: 24px;
        }

        .ct-seventh-section-first-content-img img {
            width: 100%;
            height: auto;
        }
    }

    @media (max-width: 1024px) {
        .rating-landing-section {
            border-radius: 0 0 24px 24px;
        }

        .rating-second-section-third-content-item-Ratings {
            flex-wrap: wrap;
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


    /* .wrap-review-btn {
        display: none;
    } */

    .img-m2 img {
        width: 100%;
    }

    .read-btn-review {
        width: 100%;
        border-radius: 6px;
        border: 1px solid #E7AA2D;
        background: #E7AA2D;
        color: #FFF;
        font-size: 14px;
        font-weight: 600;
        padding: 8px 12px;
        display: block;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;

    }

    .read-btn-review:hover {

        background-color: #fff5dcff;
        color: #E7AA2D;
        transform: scale(1.03);
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
    }

    .leave-btn-review {
        width: 100%;
        border-radius: 6px;
        border: 1px solid #1681C2;
        background: #1681C2;
        color: #FFF;
        font-size: 14px;
        font-weight: 600;
        padding: 8px 12px;
        display: block;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s ease;


    }

    .leave-btn-review:hover {
        background-color: #e9f4ffff;
        color: #1681c2;
        transform: scale(1.03);
        box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
        border: 1px solid #1681C2;

    }

    .rating-second-section-third-content-search-item-header-wrap-2 {
        display: flex;
        justify-content: row;
        padding-left: 0px !important;
        padding-right: 0px !important;
    }

    .rating-second-section-third-content-search-item-description-num {
        padding: 18px;
        flex-direction: column;
        transform: scale(0.9);
        gap: 7px;
    }

    .short-desc {
        display: none;
    }

    .wrap-review-btn2 {
        display: none;
    }

    #AddCompany_modal {
        z-index: 11111;
        background-color: #0000004d;
    }

    .rating-search-category-btn334 {
        color: rgb(59, 59, 59);
        text-align: center;
        font-style: normal;
        border-radius: 5px;
        border: 1px solid #ced4da;
        background: none;
        padding: 8px 12px;
        width: 100px;
        display: flex;
        justify-content: space-around;
        align-items: center;

    }

    .rating-search-sort {
        border: 1px solid #ced4da !important;
        background-color: transparent;
        padding-right: 42px;
    }

    #filterModal {
        z-index: 11111;
        background-color: #0000004d;
    }

    /* #filterModal .modal-dialog{
        background-color: red;
    } */





    /* for board but temporary */


    .rating-second-company-section-container {
        max-width: 1000px;
        height: 100%;
        width: 100%;
        display: flex;
        flex-direction:column;
    }

    .cbx-company-card-wrap.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .cbx-company-card-wrap {
        padding: 10px;
        width: 33.3%;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.6s ease forwards;
    }

    /* fade-up animation keyframes */
    @keyframes fadeUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .cbx-company-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }


    @keyframes fadeUp2 {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .rating-second-section-third-content-search-item:nth-child(1) {
        animation-delay: 0.1s;
    }

    .rating-second-section-third-content-search-item:nth-child(2) {
        animation-delay: 0.2s;
    }

    .rating-second-section-third-content-search-item:nth-child(3) {
        animation-delay: 0.3s;
    }

    .rating-second-section-third-content-search-item:nth-child(4) {
        animation-delay: 0.4s;
    }

    .rating-second-section-third-content-search-item:nth-child(5) {
        animation-delay: 0.5s;
    }

    .rating-second-section-third-content-search-item:nth-child(6) {
        animation-delay: 0.6s;
    }

    .rating-second-section-third-content-search-item:nth-child(7) {
        animation-delay: 0.7s;
    }

    .rating-second-section-third-content-search-item:nth-child(8) {
        animation-delay: 0.8s;
    }

    .rating-second-section-third-content-search-item:nth-child(9) {
        animation-delay: 0.9s;
    }

    .rating-second-section-third-content-search-item:nth-child(10) {
        animation-delay: 1s;
    }

    .rating-second-section-third-content-search-item:nth-child(11) {
        animation-delay: 1.1s;
    }

    .rating-second-section-third-content-search-item:nth-child(12) {
        animation-delay: 1.2s;
    }

    .rating-second-section-third-content-search-item:nth-child(13) {
        animation-delay: 1.3s;
    }

    .rating-second-section-third-content-search-item:nth-child(14) {
        animation-delay: 1.4s;
    }

    .rating-second-section-third-content-search-item:nth-child(15) {
        animation-delay: 1.5s;
    }

    .rating-second-section-third-content-search-item:nth-child(16) {
        animation-delay: 1.6s;
    }

    .rating-second-section-third-content-search-item:nth-child(17) {
        animation-delay: 1.7s;
    }

    .rating-second-section-third-content-search-item:nth-child(18) {
        animation-delay: 1.8s;
    }

    .rating-second-section-third-content-search-item:nth-child(19) {
        animation-delay: 1.9s;
    }

    .rating-second-section-third-content-search-item:nth-child(20) {
        animation-delay: 2s;
    }


    .job-item:nth-child(1) {
        animation-delay: 0.1s;
    }

    .job-item:nth-child(2) {
        animation-delay: 0.2s;
    }

    .job-item:nth-child(3) {
        animation-delay: 0.3s;
    }

    .job-item:nth-child(4) {
        animation-delay: 0.4s;
    }

    .job-item:nth-child(5) {
        animation-delay: 0.5s;
    }

    .job-item:nth-child(6) {
        animation-delay: 0.6s;
    }

    .job-item:nth-child(7) {
        animation-delay: 0.7s;
    }

    .job-item:nth-child(8) {
        animation-delay: 0.8s;
    }

    .job-item:nth-child(9) {
        animation-delay: 0.9s;
    }

    .job-item:nth-child(10) {
        animation-delay: 1s;
    }

    .job-item:nth-child(11) {
        animation-delay: 1.1s;
    }

    .job-item:nth-child(12) {
        animation-delay: 1.2s;
    }

    .job-item:nth-child(13) {
        animation-delay: 1.3s;
    }

    .job-item:nth-child(14) {
        animation-delay: 1.4s;
    }

    .job-item:nth-child(15) {
        animation-delay: 1.5s;
    }

    .job-item:nth-child(16) {
        animation-delay: 1.6s;
    }

    .job-item:nth-child(17) {
        animation-delay: 1.7s;
    }

    .job-item:nth-child(18) {
        animation-delay: 1.8s;
    }

    .job-item:nth-child(19) {
        animation-delay: 1.9s;
    }

    .job-item:nth-child(20) {
        animation-delay: 2s;
    }

    .cbx-company-card {
        border-radius: 7px;
        /* padding: 22px; */
        padding: 22px 26px 18px 26px;
        /* border: 1px solid #E6E7E7; */
        background-color: #fff;
        /* box-shadow: 5px 10px; */
        box-shadow: 5px 5px 8px rgb(0 0 0 / 4%);
        transition: 0.5s;
        cursor: pointer;
    }

    .cbx-card-header {
        display: flex;
        gap: 33px;
        border-bottom: 1px solid #E6E7E7;
        padding-bottom: 5px;
        width: 100%;
    }

    .cbx-logo-section {
        border-radius: 7px;
        border: 1px solid #d7d7d7;
        width: 103px;
        height: 103px;
        overflow: hidden;
    }

    .cbx-company-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cbx-info-section {
        flex: 1;
        display: flex;
        justify-content: center;

        align-items: flex-start;
    }

    .cbx-info-content {
        display: flex;
        flex-direction: column;
        /* gap: 8px; */
        padding-left: 50px;
    }

    .cbx-rating-row {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-direction: row;
        justify-content: flex-end;
    }

    .cbx-rating-score {
        font-size: 28px;
        font-weight: 700;
        margin: 0;

    }

    .cbx-rating-score-sm {
        font-size: 19px;
        font-weight: 700;
        margin: 0;
        max-width: 31px;
    }

    /* .cbx-company-name {
    font-weight: 600;
}

.cbx-company-website {
    font-size: 14px;
    color: #555;
} */
    .cbx-company-name {
        font-weight: 600;

    }

    .cbx-company-website {
        font-size: 14px;
        color: #555;
        max-width: 140px;
        /* match the name width */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .cbx-claimed-status-text span {
        font-weight: 600;
    }

    .cbx-claimed {
        color: #E7AA2D;
    }

    .cbx-unclaimed {
        color: #878686;
    }

    .cbx-overview-text {
        font-size: 12px;
        color: #8a8a8a !important;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 0.3rem;
        letter-spacing: 0.5px;
    }

    .cbx-company-name a {
        font-weight: 600;
        /* height: 14px; */
        font-size: 18px;
        text-decoration: none;

        /* display: inline-block;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis; */
    }

    .cbx-company-name a:hover {
        color: #1681C2;
        text-decoration: underline;
    }

    .cbx-info-vertical {
        flex-direction: column;
        padding-bottom: 7px;
        padding-left: 1px;
    }

    .cbx-rating-label {
        font-size: 12px;
        text-align: right;
        font-weight: 600;
    }

    .cbx-subrating {
        width: 100%;
        margin-top: 8px;
    }

    /* .cbx-subrating:nth-child(3){
        margin-top: 0px;
    } */

    .cbx-subrating-item {
        display: flex;
        flex-direction: row;
        gap: 14px;
        align-items: flex-start;
        margin-left: 10px;
        align-items: center;
        justify-content: flex-start;
    }

    .cbx-subrating-label {
        font-size: 11px;
        text-align: left;
        line-height: 1.2;
        margin-left: 12px;
        color: #adadad;

    }

    .cbx-company-footer {
        margin-top: 8px;
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 4px;
        width: 100%;
        padding: 4px;
        color: #333;
    }

    .cbx-claimed-box,
    .cbx-unclaimed-box {
        display: flex;
        align-items: center;
        gap: 4px;
        border: 1px solid #E6E7E7;
        padding: 3px 6px;
        border-radius: 6px;
        max-width: fit-content;
    }

    .cbx-claimed-text {
        font-weight: 600;
        font-size: 10px;
        /* color: #E7AA2D; */
    }

    .cbx-unclaimed-text {
        font-weight: 600;
        font-size: 10px;
        opacity: 0.6;

        color: #878686;
    }

    /* @font-face {
    font-family: 'Schibsted Grotesk';
    src: url('../../font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2') format('woff2');
    font-weight: 400 900;
    font-style: normal, italic;
    font-display: swap;
} */


    #customSortSelect {
        display: block;
        width: 100%;
        padding: .375rem 2.25rem .375rem .75rem;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.5;
        color: #212529;
        background-color: #fff;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right .75rem center;
        background-size: 16px 12px;
        border: 1px solid #ced4da;
        border-radius: .375rem;
        transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        min-width: 200px;
    }

    #customSortOptions .dropdown-item {
        cursor: pointer;
        background-color: #fff;
        max-width: 200px;
    }

    #customSortOptions .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    /* Container */
    .featured-container {
        display: flex;
        flex-direction: column;
        padding: 24px;
        gap: 16px;
        box-sizing: border-box;
    }

    /* Title */
    .featured-title {
        font-size: 20px;
        font-weight: 700;
        color: #222;
        margin-bottom: 8px;
    }

    /* List wrapper */
    .featured-list {
        /* overflow: hidden; */
        transition: max-height 300ms ease;
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 12px;
    }

    /* Each item */
    .featured-item {
        display: flex;
        gap: 12px;
        align-items: center;
        padding: 10px 12px;
        border-radius: 8px;
        transition: 0.3s;
    }

    .featured-item:hover {
        background: #f0f0f0ff;
        transform: translateY(-2px) !important;
    }

    .featured-item a {
        display: flex;
        gap: 12px;
        align-items: center;
        text-decoration: none;
        color: inherit;
        width: 100%;
    }

    /* Image */
    .featured-item img {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        flex: 0 0 44px;
    }

    /* Name + site */
    .featured-name {
        font-size: 16px;
        font-weight: 600;
        color: #1681c2;
        white-space: nowrap;
        /* overflow: hidden; */
        text-overflow: ellipsis;
    }

    .featured-site {
        font-size: 14px;
        color: #6b6b6b;
        white-space: nowrap;
        /* overflow: hidden; */
        text-overflow: ellipsis;
    }

    /* Rating box */
    .featured-rating {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px;
        height: 36px;
        border-radius: 6px;
        border: 1px solid #e0e0e0;
        flex: 0 0 auto;
    }

    .featured-rating span {
        font-weight: 600;
        font-size: 15px;
        color: #000;
    }

    /* Controls */
    .featured-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-right: 10px;
    }

    .featured-note {
        font-size: 13px;
        color: #6b6b6b;
    }

    .featured-btn {
        padding: 8px 12px;
        border: none;
        border-radius: 8px;
        background-color: #1681c2;
        color: #fff;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: 0.2s;
    }

    .featured-btn:hover {
        background-color: #e9f4ffff;
        color: #1681c2;
        transform: scale(1.1);

    }

    .featured-toggle:hover {
        background-color: #b1b1b1ff;
    }

    @keyframes fadeUpElegant {
        0% {
            opacity: 0;
            transform: translateY(30px) scale(0.98);
        }

        60% {
            opacity: 1;
            transform: translateY(-4px) scale(1.01);
        }

        80% {
            transform: translateY(2px) scale(0.995);
        }

        100% {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    .fade-up-animation-elegant {
        animation: fadeUpElegant 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .rating-second-section-first-div {
        /* min-height: 700px; */
    }

    .top-brokers-wrap {
        width: 45%;
    }

    .top-brokers-con {
        display: flex;
    }




    .job-list {
        /* display: flex;
        flex-direction: column;
        gap: 14px; */
    }

    .job-item {
        /* width: 50%; */
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.25s ease;
        background: #fff;
        position: relative;
        overflow: hidden;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.6s ease forwards;
        box-shadow: 0 0px 3px rgba(0, 0, 0, 0.049);
    }

    .job-item:hover {
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.049);
    }

    .job-left {
        display: flex;
        align-items: center;
        gap: 14px;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .job-left h4 {
        color: #1681C2;
    }

    .job-left img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: contain;
        background: #fafafa;
        border: 1px solid #f0f0f0;
    }

    .job-info h4 {
        font-size: 1rem;
        margin: 0;
        font-weight: 600;
    }

    .job-info p {
        font-size: 0.88rem;
        color: #4b4b4b;
    }

    .job-right {
        text-align: right;
        font-size: 13px;
        color: #1f1f1f;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .job-right strong {
        font-size: 18px;
    }

    .star {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .star svg {
        width: 18px;
        height: 18px;
    }

    .hover-info {
        letter-spacing: 0.5px;
        line-height: 1.2;
        cursor: pointer;
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: flex-end;
        padding: 10px;
        font-size: 0.85rem;
        color: #000;
        background: rgba(255, 255, 255);
        -webkit-mask-image: linear-gradient(to right, rgba(0, 0, 0, 0), rgba(0, 0, 0, 1));
        -webkit-mask-repeat: no-repeat;
        -webkit-mask-size: 100% 100%;
        mask-image: linear-gradient(to right,
                rgba(0, 0, 0, 0) 0%,
                rgba(0, 0, 0, 0) 40%,
                rgba(0, 0, 0, 1) 40%,
                rgba(0, 0, 0, 1) 100%);
        mask-repeat: no-repeat;
        mask-size: 100% 100%;

        opacity: 0;
        transition: all 0.2s ease;
    }

    .job-item:hover .hover-info {
        opacity: 1;
        background: linear-gradient(to right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0) 40%,
                rgba(255, 255, 255, 1) 70%,
                rgba(255, 255, 255, 1) 100%) !important;
    }


    .btn-group {
        display: flex;
        gap: 10px;
        padding-right: 12px;
    }

    .btn-outline {
        font-family: 'TUFont', Arial, sans-serif;
        font-size: 12px;
        font-weight: 600;
        color: #2d2d2d;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 50px;
        padding: 6px 17px;
        cursor: pointer;
        transition: all 0.2s ease;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .featured-broker-section-con {
        display: flex;
        justify-content: center;
        align-items: center;
        /* padding: 93px 12px; */
        /* min-height: 500px; */
        /* background-color: red; */
        right: 5px;
        margin-bottom: 2rem;
    }

    .rating-second-section-third-content-search-item-header-img {
        width: 30%;
        max-width: fit-content;
    }

    .rating-second-section-third-content-search-item-header-details {
        width: 70%;
    }

    .rating-second-section-third-content-search-item-website-link {
        font-size: 18px;
        margin-bottom: 10px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .accordion-body a {
        text-decoration: none;
        color: #007dc9;
    }

    .accordion-body a:hover {
        text-decoration: underline;
        color: #65b5ffff;
    }

    .featured-company-more-wrap {
        padding: 6px;
        width: 50%;
    }

    .companywebsite-link-blank {
        text-decoration: none;
        color: #000;
        transition: 0.3s;
        width: fit-content !important;
    }

    .companywebsite-link-blank:hover {
        color: #5395ffff;
        /* text-decoration: underline; */
    }

    .tru-shine {
        position: relative;
        display: inline-block;
        overflow: hidden;

        /* Black to gray shine */
        background: linear-gradient(120deg,
                /* same slant as shimmer-box */
                #000 0%,
                #000 40%,
                #555 50%,
                /* gray shine highlight */
                #000 60%,
                #000 100%);

        background-size: 200% auto;

        -webkit-background-clip: text;
        color: transparent;

        /* sabay sa jumping star (3s) */
        animation: shineText 5s infinite ease-in-out;
    }

    /* same timing as shineMove + starBounce */
    @keyframes shineText {
        0% {
            background-position: 200% center;
        }

        100% {
            background-position: -200% center;
        }
    }

    @keyframes skeletonShimmer {
        0% {
            background-position: -200px 0;
        }

        100% {
            background-position: calc(200px + 100%) 0;
        }
    }

    /* Wrapper of entire skeleton item */
    .skeleton-item {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    /* Gray animated block with shimmer */
    .skeleton-box {
        position: relative;
        overflow: hidden;
        background: #e0e0e0;
        border-radius: 6px;
    }

    .skeleton-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.4) 50%, rgba(255, 255, 255, 0) 100%);
        background-size: 200px 100%;
        animation: skeletonShimmer 1.3s infinite;
    }

    /* Image square */
    .skeleton-img {
        width: 50px;
        height: 50px;
        border-radius: 8px;
    }

    /* Text lines container grows */
    .skeleton-text-wrapper {
        flex-grow: 1;
    }

    /* Text line with shimmer */
    .skeleton-text {
        height: 14px;
        border-radius: 4px;
        position: relative;
        overflow: hidden;
        background: #e0e0e0;
    }

    .skeleton-text::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.4) 50%, rgba(255, 255, 255, 0) 100%);
        background-size: 200px 100%;
        animation: skeletonShimmer 1.5s infinite;
    }

    /* First text line */
    .skeleton-text.line-1 {
        width: 180px;
        margin-bottom: 8px;
    }

    /* Second text line */
    .skeleton-text.line-2 {
        width: 130px;
    }

    /* Right rating box */
    .skeleton-rating-box {
        width: 60px;
        height: 35px;
        border-radius: 6px;
        position: relative;
        overflow: hidden;
        background: #e0e0e0;
    }

    .skeleton-rating-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 100%;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.4) 50%, rgba(255, 255, 255, 0) 100%);
        background-size: 200px 100%;
        animation: skeletonShimmer 1.5s infinite;
    }
</style>