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

    /* Fixed Banner */
    .fixed-banner {
        position: fixed;
        top: 70px;
        z-index: 10;
        padding: 12px 0;
        display: none;
        left: 50%;
        transform: translateX(-50%);
        max-width: 1224px;
        width: 100%;
        pointer-events: none;
        /* <— allows clicks to pass through */
    }

    .fixed-banner * {
        pointer-events: auto;
        /* <— re-enables clicks only inside banner */
    }

    .rating-view-landing-section-header-details-img-fixed {
        border-radius: 6px;
        border: 1px solid #E6E7E7;
        width: 60px;
        height: 60px;
        overflow: hidden;
        background: #fff;
    }

    .fixed-banner-div {
         background:   rgb(255 255 255 / 30%);
        /* very light */
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #E6E7E7;
        backdrop-filter: blur(6px);
        /* subtle blur */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        margin-right: -15px;
        margin-right: 23px;
        display: flex;
    }

    /* Rating View Landing Section */
    .rating-view-landing-section {
        background-color: #fff;
        position: relative;
        padding-top: 69px;

    }

    .rating-view-landing-section-container {
        max-width: 1200px;
        padding: 24px 24px 48px;

    }

    .rating-view-landing-section-header {
        border: 1px solid #E6E7E7;
        border-radius: 12px;
        --tw-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;
        --tw-shadow-colored: 0px 0px 1px 0px var(--tw-shadow-color), 0px 4px 4px 0px var(--tw-shadow-color);
        box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
    }

    .rating-view-landing-section-header-details {
        padding: 24px !important;
        overflow: hidden;
        position: relative;
    }

    .rating-view-landing-section-header-details-img {
        border-radius: 12px;
        border: 1px solid #E6E7E7;
        width: 150px;
        height: 150px;
        max-width: 150px;
        max-height: 150px;
        min-width: 150px;
        min-height: 150px;
        overflow: hidden;
    }

    .rating-view-landing-section-header-details-information {
        display: flex;
        flex-direction: column;
    }

    .rating-view-landing-section-header-details-information-Name {
        color: var(--black, #131313);
        font-size: 32px;
        font-style: normal;
        font-weight: 700;
        margin: 6px 0px;
    }

    .company-information.expanded {
        max-height: 100%;
        padding-bottom: 70px !important;
    }

    .rating-view-landing-section-header-rating {
        border-left: 1px solid #E6E7E7;
    }

    .rating-view-landing-section-header-rating-content {
        color: var(--black, #131313);
        font-size: 10px;
        font-style: normal;
        font-weight: 300;

    }

    .rainbow-border {
        display: inline-block;
        padding: 7px 9px;
        font-weight: 700;
        border: 3px solid transparent;
        border-radius: 10px;
        background:
            linear-gradient(#fff, #fff) padding-box,
            /* linear-gradient(90deg,
      #2a78c9 0%,   
      #5ea89f 25%, 
      #a0c272 50%,  
      #d4b348 75%,   
      #e3a332 100%   
    ) border-box; */
            margin-bottom: 12px;
    }

        .write-review-btn {
        width: fit-content;
        margin: 6px 0px;
        border-radius: 6px;
        border: none;
        background: #1681C2;
        color: #FFF;
        font-size: 14px;
        font-weight: 400;
        padding: 8px;
        display: block;
        text-align: center;
        text-decoration: none;
        width: 100%;
        align-items: center;
        justify-content: center;
    }

    .visit-website-btn {
        width: 100%;
        margin: 6px 0;
        border: none;
        border-radius: 6px;
        background: #ffffff; /* white */
        color: #6c757d !important;
        font-size: 14px;
        font-weight: 600;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
        transition: 0.3s;
        height: 36px;
    }

    /* default text & icons */
    .visit-website-btn * {
        color: #6c757d !important;
        fill: #6c757d !important;
    }

    /* hover text & icons */
    .visit-website-btn:hover * {
        color: #FFF !important;
        fill: #FFF !important;
    }

    /* hover background */
    .visit-website-btn:hover {
        background: #6c757d; /* darker gray */
        box-shadow: 0 .125rem .25rem rgba(177, 177, 177, 0.07);
    }


    .visit-website-btn {
        width: fit-content;
        margin: 6px 0px;
        border-radius: 6px;
        border: none;
        color: #777575;
        border: 1px solid #777575;
        font-size: 14px;
        font-weight: 500;
        padding: 8px;
        display: block;
        text-align: center;
        text-decoration: none;
        display: flex;
        align-items: center
    }

   .write-review-btn-2 {
    height: 36px;
    width: fit-content;
    margin: 6px 0;
    border: 1px #fff solid;
    border-radius: 6px;
    background: #1681C2;
    color: #FFF !important;
    font-size: 14px;
    font-weight: 500;
    padding: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    text-align: center;
    transition: 0.3s;
    cursor: pointer;
}

/* Default color ng text at SVG */
.write-review-btn-2 * {
    color: #FFF !important;
    fill: #FFF !important;
}

/* Hover effect para sa buong content ng button */
.write-review-btn-2:hover * {
    color: #1681C2 !important;
    fill: #1681C2 !important;
}

/* Hover sa mismong button */
.write-review-btn-2:hover {
    background-color: #e9f4ff;
    box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
    border: 1px solid #1681C2;
}


    .claimed-wrap {
        display: flex;
        margin-bottom: 6px;
    }

    .company-information.collapsed {
        max-height: 300px;
        padding-bottom: 75px;
    }


    /* COR Section Styles */
    .rating-view-cor-section {
        background-color: #fff;
        position: relative;
    }

    .rating-view-cor-section-container {
        max-width: 1200px;
        padding: 0 24px 48px;
    }



    .rating-view-landing-section-header-details * {
        letter-spacing: 0.6px;
        line-height: 1.5;
    }
       .rating-view-landing-section-header-details h3 {
        border-right: 0px !important;
    }

    .rating-view-mcr-section-header * {
        letter-spacing: 0.6px;
        line-height: 1.5;
    }

  .rating-view-cor-section-container span,
.rating-view-cor-section-container p,
.rating-view-landing-section-header-details span,
.rating-view-landing-section-header-details p,
.rating-view-mcr-section-header span,
.rating-view-mcr-section-header p {
    color: #333;
    letter-spacing: 0.6px;
    line-height: 1.5;
}

    .cor-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .cor-ratio {
        background: #fff;
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        margin-top: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .cor-ratio.active {
        background-color: #e8f4f8 !important;
        box-shadow: 0 4px 12px rgba(22, 129, 194, 0.2) !important;
    }

    .rating-view-cor-section-header-rating {
        border-left: 1px solid #E6E7E7;
        position: relative;
        background: #fafafa;
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
        padding: 0px !important;
    }

    .rating-view-cor-section-header-rating-content {
        padding: 24px 0px;
        position: sticky;
        top: 150px;
        max-height: 700.87px;
    }

    .cor-section {
        padding-bottom: 75px;
    }

    .cor-section.expanded {
        max-height: 100%;
        padding-bottom: 70px !important;
    }

    .cor-section.collapsed {
        max-height: 700.87px;
    }




  .cor-content h2 {
    font-size: 20px;
    font-weight: 700;
    color: #1681C2;
    /* margin-bottom: 12px; */
       font-size: 1.6rem;
       
            margin-top: 3rem;
  }
  .cor-content h2:first-of-type {
    margin-top: 0;
}

  /* Remove borders from accordion buttons */
  #corAccordion .accordion-button {
    border: none !important;
    outline: none !important;
  }

  #corAccordion .accordion-button:focus {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
  }

  #corAccordion .accordion-button:not(.collapsed) {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
  }

  #corAccordion .accordion-item {
    border: none !important;
  }

  .cor-content h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 1.7rem !important;
        margin-top: 2.5rem !important;

  }


    .cor-content h3 span {
        font-size: 18px;
        font-weight: 600 !important;
    }

    .cor-content p {
        font-size: 14px;
        margin-bottom: 20px;
    }

    /* MCR Section Styles */
    .rating-view-mcr-section {
        scroll-margin-top: 120px;
        background-color: #fff;
        position: relative;
    }

    .rating-view-mcr-section-container {
        max-width: 1200px;
        padding: 0 24px 48px;

    }

    .rating-view-mcr-section-header-details {
        /* padding: 0px 24px; */
        padding-right: 24px;
        /* overflow: hidden; */
        position: relative;
        width: 100%;
    }

    .rating-view-mcr-section-header-rating-content {
        padding: 24px;
        position: sticky;
        top: 145px;
        max-height: 343px;
        width: 100%;
        border: 1px solid #E6E7E7;
        border-radius: 12px;
        --tw-shadow: 0px 0px 1px 0px #201f2352, 0px 4px 4px 0px #201f230a;
        --tw-shadow-colored: 0px 0px 1px 0px var(--tw-shadow-color), 0px 4px 4px 0px var(--tw-shadow-color);
        box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow);
        background: #fafafa;
    }

    .rating-row {
        transition: all 0.2s ease;
        transform-origin: center;
        opacity: 1;
    }

    .rating-row:hover {
        transform: scale(1.03);
        background-color: #f9f9f9;
        border-radius: 8px;
    }

    .rating-row.dimmed {
        opacity: 0.6;
        transform: scale(1);
    }

    .rating-row.selected {
        opacity: 1;
        transform: scale(1.03);
        background-color: #f5f8ff;
        border-radius: 8px;
    }


    /* Show More Overlay */
    .show-more-overlay {
        background: linear-gradient(to top,
                rgba(255, 255, 255, 1) 30%,
                rgba(255, 255, 255, 0.7) 80%,
                rgba(255, 255, 255, 0) 100%);
        display: none;
        border-radius: 0 0 12px 12px;
        padding: 24px;
        width: 100%;
        height: 75px;
        position: absolute;
        bottom: 0;
        left: 0;
        z-index: 1;
    }

    .show-button.rotate svg {
        transform: rotate(180deg);
    }


    @media (max-width: 991.98px) {

        /* Bootstrap 'lg' breakpoint */
        .rating-view-landing-section-header-details-content {
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .rating-view-landing-section-header-details {
            border-bottom: 1px solid #E6E7E7;
            border-right: none;
        }

        .rating-view-landing-section-header-rating {
            margin: auto;
            border-left: none;
        }

        /* COR Section Styles */
        .rating-view-cor-section-header-rating {
            border-bottom: 1px solid #E6E7E7;
            border-left: none;
            border-top-right-radius: 12px;
            border-top-left-radius: 12px;
            border-bottom-right-radius: 0px;
        }

        .cor-ratio-div {
            display: flex;
            gap: 12px;
            overflow: scroll;
            padding: 12px;
            scrollbar-width: thin;
            /* For Firefox */
            scrollbar-color: #ccc #f1f1f1;
            /* For Firefox */
        }

        /* For WebKit browsers (Chrome, Safari, iOS, Android) */
        .cor-ratio-div::-webkit-scrollbar {
            height: 8px;
            /* horizontal scrollbar height */
            background-color: #f1f1f1;
            display: block;
            /* Force visibility */
        }

        .cor-ratio-div::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        .cor-ratio {
            min-width: 175px;
        }

        .rating-view-cor-section-header-rating-content {
            overflow-x: auto;
            padding: 0px !important;
            padding-top: 24px !important;
        }

        /* MCR Section Style */
        .rating-view-mcr-section-header-rating-content {
            display: flex;
            gap: 24px;
        }

        .rating-container {
            width: 240px;
            min-width: 240px;
            margin: auto;
        }

        .rating-view-mcr-section-header-details {
            padding: 0px;
            padding-top: 24px;
        }
    }


    @media (max-width: 991.98px) {
        .fixed-pageup {
        bottom: 176px !important;
        transition: 0.3s;
        }
        .m-d-n{
            display: flex !important;
            
        }
        /* below sm breakpoint */
        .rating-view-landing-section-container {
            padding: 12px;
        }

        .claimed-wrap {
            margin: auto;
        }

        .rating-view-landing-section-header-details {
            padding: 24px 12px !important;
        }

        .rating-view-landing-section-header-details-content.d-flex {
            gap: 12px !important;
            flex-direction: column !important;
            align-items: center !important;
            text-align: center !important;
        }

        .rating-view-landing-section-header-details-img {
            width: 200px;
            height: 200px;
            max-width: 200px;
            max-height: 200px;
        }

        .fixed-banner {
            top: auto;
            /* remove top positioning */
            bottom: 12px;
            /* place 70px above bottom */
            left: 50%;
            /* keep centered horizontally */
            transform: translateX(-50%);
            /* maintain center alignment */
        }

        .fixed-banner-div {
            margin-right: 12px;
                margin-right: 0px !important;
            display: block;
        }

        .rating-view-landing-section-header-details-img-fixed {
            width: 75px;
            height: 75px;
        }

        .rating-view-cor-section-container {
            padding: 24px 12px;
        }

        .cor-title {
            text-align: center;
        }

        /* MCR Section Style */

        .rating-view-mcr-section-container {
            padding: 24px 12px;
        }

        .rating-view-mcr-section-header-rating-content {
            display: block;
        }

    }

    @media (max-height: 810px) {
        .rating-view-cor-section-header-rating-content {
            max-height: 400px;
            overflow-y: auto;
            padding: 24px;
        }
    }

    .shimmer-box::after,
    .jumping-star {
        animation-delay: 0s;
        /* magsimula sabay */
    }

    .shimmer-box {
        position: relative;
        overflow: hidden;
        background: #fafafa;
        z-index: 1;
    }

    /* Shine Layer */
    .shimmer-box::after {
        content: "";
        position: absolute;
        top: 0;
        left: -150%;
        width: 50%;
        height: 100%;

        /* SLANTED shine effect */
        background: linear-gradient(120deg,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 1) 50%,
                rgba(255, 255, 255, 0) 100%);
        transform: skewX(-20deg);

        animation: shineMove 3s infinite ease-in-out;

        /* Para hindi maapektuhan ang text */
        pointer-events: none;
        z-index: 0;
    }

    /* Make sure content (text, icons) stays on top */
    .shimmer-box>* {
        position: relative;
        z-index: 2;
    }

    @keyframes shineMove {
        0% {
            left: -150%;
        }

        100% {
            left: 150%;
        }
    }

    .jumping-star {
        display: inline-block;
        transform-origin: center;
        animation: starBounce 3s ease-in-out infinite;
    }

    @keyframes starBounce {
        0% {
            transform: translateY(0) rotateY(0deg);
        }

        35% {
            transform: translateY(0) rotateY(0deg);
        }

        55% {
            transform: translateY(-3px) rotateY(360deg);
            /* pataas jump + side flip */
        }

        65% {
            transform: translateY(0) rotateY(360deg);
            /* balik sa pwesto */
        }

        100% {
            transform: translateY(0) rotateY(360deg);
            /* balik sa pwesto */
        }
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

    .bg33 {
        gap: 5px;
        display: flex !important;
        flex-direction: column;
    }
    .show-text{
        color: #e7aa2d !important;
    }
    @keyframes upDown {
  0% { transform: translateY(0); }
  50% { transform: translateY(-2px); }
  100% { transform: translateY(0); }
}

.animate-updown {
  animation: upDown 1.5s ease-in-out infinite;
}
.m-d-n{
    display: none ;
}
.fixed-pageup{
  position: fixed;
    bottom: 20px;  
    right: 20px;      
    z-index: 10;
    padding: 12px;
    pointer-events: auto;  
    max-width: unset;     
    width: auto;
    left: auto;
    top: auto;
    transform: none;        
}
.page-up-button{
    /* background: rgba(255, 255, 255, 0.05); */
    background:   rgb(255 255 255 / 30%);
    padding: 8px 8px;
    border-radius: 50%;
    border: 1px solid #E6E7E7;
    backdrop-filter: blur(6px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-right: -15px;
    display: flex;
}
.cor-content ul {
    list-style-type: disc !important; /* siguruhin may bullet */
    padding-left: 40px !important;    /* default left padding */
    margin: 0 0 1em 0 !important;
}
 .cor-content  ul, ol {
    list-style-position: outside !important; /* bullet sa labas ng text */
}
.BulletListStyle1 {
    list-style-type: disc !important; /* siguraduhing bilog ang bullet */
    padding-left: 40px !important;    /* space para lumabas ang bullet sa left */
    margin: 0 0 1em 0 !important;
}

.BulletListStyle1 li {
    display: list-item !important;    /* pinipilit lumabas bilang list item */
    margin: 0.2em 0 !important;
    font-family: Aptos, Verdana, sans-serif !important; /* siguraduhing readable */
}

.BulletListStyle1 li p {
    display: inline !important; /* para hindi mawala ang bullet kapag may <p> */
    margin: 0 !important;
}
.editor-spacer{
    opacity: 0 !important;
}
      #tablePopup {
              position: absolute;
              top: 150px;
              left: 200px;
              width: 260px;
              background: white;
              border: 1px solid #ddd;
              border-radius: 12px;
              padding: 15px;
              display: none;
              z-index: 999999;
              box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            }

      #tableGrid {
        display: grid;
        grid-template-columns: repeat(10, 20px);
        grid-gap: 4px;
        margin-bottom: 15px;
      }

      .grid-cell {
        width: 20px;
        height: 20px;
        background: #eee;
        border-radius: 3px;
        cursor: pointer;
      }

      .grid-cell.active {
        background: #007bff;
      }

      #tablePopup input {
        margin-bottom: 8px;
      }
              #tablePopup {
              position: absolute;
              top: 150px;
              left: 200px;
              width: 260px;
              background: white;
              border: 1px solid #ddd;
              border-radius: 12px;
              padding: 15px;
              display: none;
              z-index: 999999;
              box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            }

      #tableGrid {
        display: grid;
        grid-template-columns: repeat(10, 20px);
        grid-gap: 4px;
        margin-bottom: 15px;
      }

      .grid-cell {
        width: 20px;
        height: 20px;
        background: #eee;
        border-radius: 3px;
        cursor: pointer;
      }

      .grid-cell.active {
        background: #007bff;
      }

      #tablePopup input {
        margin-bottom: 8px;
      }
      .image-wrapper img{
        border: solid 1px #d2d2d2;
    border-radius: 9px;
    padding: 9px;
  } 
      table{
            width: 100% !important;
      }
        tbody{
            width: 100%;
        }
            .editor-separator {
      border: none;
      border-top: 2px solid #bfbfbfff;
      margin: 15px 0 25px 0;
      border-radius: 2px;
      background: transparent;
      cursor: pointer;
      transition: 0.3s;
      margin-bottom: 2rem;
    }
    .cor-table {
        overflow: auto;
    }
    .cor-table table{
        width: 100%;
        min-width: 500px;
    }
      .reviews-id:hover{
   box-shadow: 0 0px 7px rgba(0, 0, 0, 0.16); 

    }
    .reviews-id {
    transition: box-shadow 0.3s ease; 
}
.move-right-svg {
  display: inline-block; /* para ma-apply ang transform */
  animation: moveRight 1s infinite;
}

@keyframes moveRight {
  0% {
    transform: translateX(0);
  }
  40% {
    transform: translateX(10px); /* slide right */
  }
  100% {
    transform: translateX(0); /* balik sa original */
  }
}
</style>