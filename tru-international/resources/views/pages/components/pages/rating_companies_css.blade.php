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
        background: #FAFAFA;
        border-radius: 0 0 48px 48px;
    }

    body {
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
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

    .rating-landing-section-first-content-description {
        color: #534949;
        font-size: 24px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .rating-landing-section-first-content-sub-description {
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

    .rating-landing-section-first-content-sub-description a {
        color: #0881C1;
        font-weight: 600;
        text-decoration: none;
    }

    .rating-landing-section-first-content {
        padding-bottom: 24px;
    }

    .rating-landing-section-search-div {
        border-radius: 9999px;
        height: 56px;
        width: 100%;
        padding-right: 6px;
        padding-left: 18px;
        background: #fff;
        margin: 36px 0px;
    }

    .rating-landing-section-search-input {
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

    .rating-landing-section-search-btn {
        border-radius: 9999px;
        background: #1681C2;
        border: none;
        padding: 12px 24px;
        font-weight: 400;
        color: #fff !important;
    }

    /* SECOND SECTION */

    .rating-second-section {
    background: #fff;
    position: relative;
    padding: 24px 0px;
    display: flex;
    flex-direction: column;
    align-items: center;

      
    }

    .rating-second-section-container {
        max-width: 1300px;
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
        border: 2px solid #183c88ff;
        background: var(--white, #4171daff);
        padding: 10px 12px;
    }

    .rating-search-category-btn334{
            color:rgb(59, 59, 59);
        text-align: center;
        font-style: normal;
        border-radius: 5px;
        border: 1px solid #ced4da;
        background:none;
        padding: 7px 12px;
        width: 100px;
        display:flex;
        justify-content: space-around;
        align-items:center;

    }

    .rating-search-sort {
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
        line-height: 1;
        white-space: nowrap;
    }

    .rating-second-section-third-content-item-Rating span {
        font-weight: 700;
        font-size: 24px;
        line-height: 1;
        white-space: nowrap;
    }

    .rating-second-section-third-content-item-member-rating {
        color: var(--black, #131313);
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
    }

    .rating-second-section-third-content-item-Ratings22 {
        margin-bottom: 12px;
        display: flex;
        flex-wrap: wrap;
   
        gap: 8px;
    }

    .rating-second-section-third-content-item-Ratings {
               margin-top: 12px;
        margin-bottom: 12px;
        display: flex;
        flex-wrap: nowrap;
        gap: 8px;
    }

    .rating-second-section-third-content-item-Ratings>* {
        flex: 0 0 auto;
    }

    .rating-second-section-third-content-item-member-rating span {
        font-weight: 700;
    }

    .rating-second-section-third-content-item-organization-Rating {
        color: var(--black, #131313);
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
    }

    .rating-second-section-third-content-item-organization-Rating span {
        font-weight: 700;
    }

    .rating-second-section-third-content-item-description {
        padding: 24px;
    }

    .rating-second-section-third-content-item-leave-review-btn {
        border-radius: 20px;
        border: none;
        background: #1681C2;
        color: #FFF;
        font-size: 10px;
        font-style: normal;
        font-weight: 500;
         padding: 12px 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .rating-second-section-third-content-item-read-review-btn {
        border-radius: 20px;
        border: none;
        background: #E7AA2D;
        color: #FFF;
        font-size: 10px;
        font-style: normal;
        font-weight: 500;
         padding: 12px 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;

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

    .overview-content {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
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
        border: 1px solid #E6E7E7;
        background: var(--white, #FFF);
        box-shadow: 0px 4px 10px 0px rgba(0, 0, 0, 0.25);
    }

    .rating-second-section-third-content-search-item-header {
        border-right: 1px solid #E6E7E7;


    }

    .rating-second-section-third-content-search-item-description {
        padding: 24px;
    }

    .rating-second-section-third-content-search-item-header-img img {
        border-radius: 8px;
width: 70px;
    }

    .rating-second-section-third-content-search-item-header-details {
        padding: 14px;
        max-width: 274.19px;
    }

  .rating-second-section-third-content-search-item-Name {
    color: var(--black, #131313);
    font-size: 24px;
    font-style: normal;
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 160px;
    display: inline-block; /* or block depende sa layout */
    vertical-align: middle; /* para hindi umusod ibang element */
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

    .rating-third-section-first-content-btn-modal {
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

        .rating-second-section-third-content-search-item-Name {
            font-size: 19px;
            max-width: 80% !important;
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

        .m-w-100p {
            width: 100% !important;
        }
    }

    @media (max-width: 475px) {
        .ct-seventh-section-first-div {
            padding: 24px;
        }

        .rating-second-section-third-content-search-item-header-img {
            transform: scale(0.9);
        }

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
        }


        .m-rating-companies-wrap {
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
        .rating-third-section-first-content-title{
            font-size:33px;
            width: 70%;
            align-items:center;
        }
        .rating-third-section-first-content-description{
                font-size: 24px;
                width: 70%;
                 align-items:center;
        }
        .rating-third-section-first-content-btn {
                font-size: 15px;
                padding: 10px 44px;
        }
        .rating-landing-section-first-content-sub-description {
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

        .rating-companies-main-wrap {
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
          .m-rating-companies-wrap-container-buttons{
        display:block !important;
    }
     .m-rating-companies-wrap-container-buttons-bottom{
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

    @media (max-width: 1200px) {

        .offers-second-section-card-second-div-free,
        .offers-second-section-card-second-div-standard,
        .offers-second-section-card-second-div-prime,
        .offers-second-section-card-second-div-pro {
            min-height: 356px !important;
        }
    }

    @media (max-width: 1109px) {
        .offers-second-section-button-txt {
            font-size: 20px;
        }

        .offers-second-section-button-txt-description {
            font-size: 14px;
        }
    }

    @media (max-width: 1109px) {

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

        .rating-second-section-third-content-search-item-header {
            width: 40%;
        }

        .rating-second-section-third-content-search-item-description {
            width: 60%;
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

        .rating-second-section-third-content-item-leave-review-btn {
            border-radius: 20px;
        }

        .rating-second-section-third-content-item-read-review-btn {
            border-radius: 20px;
        }

        .rating-second-section-third-content-search-item-Name {
            font-size: 18px;
        }

        .rating-second-section-third-content-item-Rating {
            font-size: 15px;
        }

        .rating-second-section-third-content-search-item-header-details {
            padding: 5%;
            min-width: 0;
            width: 100%;
        }
        .rating-second-section-third-content-search-item-header-img img{
            width: 100% !important;
        }
        .rating-second-section-third-content-search-item-header-img{
           padding: 12px;
        }
    }
      @media (max-width:    375px) {
            .rating-second-section-third-content-search-item-Name {
            font-size: 22px;
        }
    }

    @media (max-width: 475px) {
            .rating-second-section-third-content-search-item-website-link {
            font-size: 14px !important;
        }
        .wrap-review-btn {
            flex-direction: column !important;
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
                .m-rating-companies-wrap {
            flex-direction: row !important;
        }
        .rating-second-section{
                padding: 0px 0px !important;
        }
    .rating-second-section-container-wrap {
        padding: 4px !important;
        padding-top: 28px !important;
    }
    .fl3333d{
              flex-direction: column !important;
              align-items: flex-end;
    }
    }
.rating-second-section-container-wrap{
    max-width: 1109px;
    /* display: flex;
  
    flex-direction:column; */
}
    @media (max-width: 475px) {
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

        .rating-companies-main-wrap {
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
        .rating-landing-section {
            border-radius: 0 0 24px 24px;
        }

        .rating-second-section-third-content-item-Ratings {
            flex-wrap: wrap;

        }

        .rating-second-section-third-content-item-Rating {
            color: var(--black, #131313);
            font-size: 17px;
            font-weight: 500;
            line-height: 1;
            white-space: nowrap;
        }

        .rating-second-section-third-content-item-Rating span {
            font-weight: 700;
            font-size:24px;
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
        max-width: 100px;
    }

    .img-m2 img {
        width: 100%;
    }

    .rating-second-section-containers {
        max-width: 1300px;
        height: 100%;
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

    .rating-companies-main-wrap {
        width: 33%;
    }
    .m-rating-companies-wrap-container-buttons{
        display:none;
    }
     .m-rating-companies-wrap-container-buttons-bottom{
        display:block;
    }
    .rating-second-section-third-content-search-item-header-img{
    width: 30%;
    max-width: fit-content;
    }
    .rating-second-section-third-content-search-item-header-details{
        width: 70%;
    }
    .rating-second-section-third-content-search-item-website-link
    {
        font-size: 18px; margin-bottom:10px;     white-space: nowrap;overflow: hidden;text-overflow: ellipsis;
    }
</style>