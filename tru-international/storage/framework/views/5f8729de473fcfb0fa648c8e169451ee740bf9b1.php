<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .Be-a-TRU-btn {
        border-radius: 64px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        display: inline-flex;
        padding: 13px 68px;
        justify-content: center;
        align-items: center;
        gap: 12px;
        color: #FFF;
        text-align: center;
        font-size: 15px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-decoration: none;
        cursor: pointer;
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    }
    .row {
        margin: 0;
    }
    .main {
        background-color: #F7F7F7;
        margin-bottom: 50px;
        transition: background-color 0.5s;
        border-radius: 0 0 48px 48px ;
        overflow: hidden;
    }
    body {
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .ec-landing-section {
        position: relative;
        background: radial-gradient(50% 50% at 50% 50%, #44AEE8 0%, #0C78B1 92%);
        box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.20);
        padding-top: 120px;
        display: flex;
    }
    .ec-landing-section-container {
        max-width: 1200px;
        display: flex;
        padding: 0px 12px;
    }
    .row>* {
        padding-right: 0 !important;
        padding-left: 0 !important;
    }
    .breadcrumb-nav-link {
        color: #131313;
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        text-decoration: none;
        cursor: pointer;
    }
    .breadcrumb-nav-divider {
        margin: 0px 12px;
    }
    .course-title-page {
        color: #FFF;
        font-size: 28px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .placeholder-Course-breadcrumb {
        height: 24px !important;
    }
    .placeholder-Course-Title {
        height: 68.8px !important;
    }
    .ec-second-section {
        position: relative;
        box-shadow: 0px 8px 24px rgba(0, 0, 0, 0.20);
        background-color: #F7F7F7;
        min-height: calc(105vh - 200px);
        border-radius: 0px 0px 48px 48px;
    }
    .ec-second-section-container {
        max-width: 1024px;
        display: flex;
    }
    .ec-second-section-loader {
        display: block;
    }
    .ec-second-section-first-div{
        margin-top: 24px;
        max-width: 1200px;
    }
    .Module-item-title {
        color: #565656;
        font-size: 18px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Module-item-description {
        color: #565656;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .accordion-button {
        background-color: #F7F7F7 !important;
    }
    .accordion {
        --bs-accordion-btn-icon: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='28' height='28' viewBox='0 0 28 28' fill='none'%3e%3cpath d='M2 14L26 14' stroke='%23565656' stroke-width='4' stroke-linecap='round'/%3e%3cpath d='M14 26L14 2' stroke='%23565656' stroke-width='4' stroke-linecap='round'/%3e%3c/svg%3e");
        --bs-accordion-btn-active-icon: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='6' viewBox='0 0 30 6' fill='none'%3e%3cpath d='M3 3L27 3' stroke='black' stroke-width='5' stroke-linecap='round'/%3e%3c/svg%3e");
        background-position: center;
        --bs-accordion-btn-focus-border-color: none;
        --bs-accordion-btn-focus-box-shadow: none !important;
    }
    .accordion-button:not(.collapsed) .Module-item-title {
        color: #0C81C1;
    }
    .accordion-button:focus {
        box-shadow: none;
    }
    .accordion-button.collapsed {
        border-bottom: 1px solid #9B9B9B !important;
        padding-bottom: 12px;
    }
    .accordion-button::after {
        width: 24px !important;
        height: 24px !important;
    }
    .accordion-body {
        background-color: #F7F7F7;
    }
    .lesson-div {
        padding-top: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #9B9B9B;
        text-decoration: none;
    }
    .lesson-div circle {
        fill: #131313;
    }
    .lesson-div path {
        fill: #000;
    }
    .lesson-div svg {
        filter: drop-shadow(0px 8px 24px rgba(0, 0, 0, 0.20));
    }
    .lesson-div {
        cursor: pointer;
    }
    .Lesson-title {
        color: #565656;
        margin-left: 12px;
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Lesson-time {
        color: #565656;
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        min-width: 100px;
        text-align: end;
    }
    .lesson-div:hover .Lesson-time {
        color: #E7AA2E;
        transition: 0.3s ease-in-out;
    }
    .lesson-div:hover .Lesson-title {
        color: #E7AA2E;
        transition: 0.3s ease-in-out;
    }
    .lesson-div:hover circle {
        fill: #FFCA5D;
        transition: 0.3s ease-in-out;
    }
    .lesson-div:hover path {
        fill: #E7AA2D;
        transition: 0.3s ease-in-out;
    }
    .lesson-ads {
        margin-top: 24px;
        width: 900px;
        height: 90px;
        background: #858585;
    }
    .ec-second-section-Next {
        margin-top: 28px;
        margin-bottom: 64px;
        color: #000;
        font-size: 14px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        padding: 0px 12px;
    }
    .ec-second-section-Next-text {
        background-color: #fff;
        text-decoration: none;
        color: #131313;
        border-radius: 15px;
        box-shadow: 0px 12px 24px 0px rgba(189, 200, 255, 0.48);
        padding: 14px 28px;
        transition: 0.3s ease-in-out;
    }
    .ec-second-section-Next-text:hover {
        scale: 1.1;
    }
    .ec-second-section-Next-text svg {
        margin-left: 28px;
    }
    .ec-second-section-Previous-text {
        background-color: #fff;
        text-decoration: none;
        color: #131313;
        border-radius: 15px;
        box-shadow: 0px 12px 24px 0px rgba(189, 200, 255, 0.48);
        padding: 14px 28px;
        transition: 0.3s ease-in-out;
    }
    .ec-second-section-Previous-text:hover {
        scale: 1.1;
    }
    .ec-second-section-Previous-text svg {
        margin-right: 28px;
    }
    .section-divider {
        height: 14px;
        background: linear-gradient(270deg, #FFCA5D -1.92%, #E7AA2D 63.45%);
        border: none;
    }
    @media (max-width: 1024px) {
        .lesson-ads {
            width: 100%;
            height: 45px;
        }    
    }
    @media (max-width: 600px) {
        .Lesson-title {
                width: 200px;
        }
    }
    @media (max-width: 1024px) {
        .main {
            border-radius: 0 0 24px 24px ;
        }
    }
</style><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/tradegeek/module.blade.php ENDPATH**/ ?>