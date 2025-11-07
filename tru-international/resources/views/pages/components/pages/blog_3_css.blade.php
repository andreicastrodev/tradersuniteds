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

  .text-whites {
    color: #fff;
  }

  .read-more-btn {
    background: linear-gradient(#555, #333);
    border: 1px solid #222;
    border-radius: 4px;
    color: #fff;
    padding: 11px 20px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2),
      0 1px 2px rgba(0, 0, 0, 0.5);
    transition: background 0.3s ease;
    text-decoration: none;
  }

  .read-more-btn:hover {
    background: linear-gradient(#666, #444);
    transform: scale(1.1);
    color: #fff !important;
  }


  /* PAGINATION */


  .pagination-div {
    width: 100%;
    display: flex;
  }

  .disabled .page-link svg path {
    fill: #414141;

  }

  .pagination {
    --bs-pagination-disabled-color: none;
    --bs-pagination-disabled-bg: none;
    --bs-pagination-disabled-border-color: none;
  }

  .active>.page-link,
  .page-link.active {
    border-radius: 6px !important;
    background: #0C81C1 !important;
  }

  .page-link {
    cursor: pointer;
    color: #414141;
    background-color: #e9e9e98c;
    /* font-family: "Articulat CF"; */
    border: none;
    font-size: 18px;
    font-style: normal;
    font-weight: 600;
    line-height: 125%;
    /* 40px */
    transition: 0.3s ease-in-out;
    margin-left: 5px;
    margin-right: 5px;
  }

  .page-link:hover {
    border-radius: 6px !important;
    color: #fff;
    background: #414141;

  }

  .page-link:hover path {
    fill: #863b3bff !important;

  }




  /* FIRST SECTION */
  .carousel-container {

    justify-content: center;
    display: flex;
    position: relative;
    width: 99.9%;
    height: auto;
    overflow: hidden;
  }

  .carousel-track {
    display: flex;
    width: 100%;
    transition: transform 0.6s ease;
    align-items: flex-start;
  }

  .carousel-item {
    width: 33.3%;
    /* min-width: 200px; */
    height: auto;
    margin: 0px !important;
    border-radius: 12px;
    flex-shrink: 0;
    transition: transform 0.4s, opacity 0.4s;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 2rem;
    color: #fff;
    opacity: 0.4;
    transform: scale(0.9);
    transition: 0.7s;
  }


  .card-title {
    color: #000;
  }

  .text-primary {
    color: #000 !important;
  }

  .text-blue {
    background: linear-gradient(90deg, #0c81c1 0, #e6a92d 100%);
    font-size: 48px;
    -webkit-background-clip: text;
    -webkit-text-fill-color: #fff0;
  }



  /* .carousel-item {
        transform: scale(0.9);
        opacity: 0.6;
    } */

  .carousel-item.active {
    transform: scale(1);
    opacity: 1;
    /* box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        z-index: 2; */
  }

  .carousel-btn {

    transform: translateY(-50%);
    border: 2px solid #e7aa2d !important;
    background: #FFF;
    border: none;
    padding: 12px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
    color: #333;
    font-size: 30px;
    height: 70px;
    width: 70px;
    display: flex;
    align-items: center;
    justify-content: center
  }

  .btn-next-prev-wrap {
    /* background-color: red; */
    height: 0px;
    width: 100%;
    display: flex;
    justify-content: space-around;
    position: absolute;

  }

  .card-article {

    /* padding:40px; */

  }

  .line {
    margin-top: 30px;
    border-bottom: solid 1px gray;
    width: 100%;
  }

  /* .carousel-btn.prev { left: -50px; }
  .carousel-btn.next { right: -50px; } */
  .pagination-container {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: sans-serif;
  }

  .page-number {
    padding: 5px 10px;
    cursor: pointer;
    color: black;
  }

  .page-number.active {
    font-weight: bold;
    color: #d19a00;
  }

  .arrow {
    font-size: 1.2rem;
    cursor: pointer;
    font-weight: bold;
    color: black;
  }

  .view-all-btn {
    margin-top: 20px;
    background-color: #e7aa2d;
    color: #fff;
    font-weight: bold;
    border: none;
    padding: 10px 30px;
    cursor: pointer;
    border-radius: 25px;
    transition: 0.2s;
    border: solid 2px #e7aa2d;
  }

  .view-all-btn:hover {
    background-color: #fff;
    color: #e0aa00;
    transform: scale(1.1);
  }


  .view-all-btn-green {
    margin-top: 20px;
    background: linear-gradient(to bottom, #13a200ff, #02720fff);
    ;
    color: #fff;
    font-weight: bold;
    border: none;
    padding: 10px 30px;
    cursor: pointer;
    border-radius: 25px;
    transition: 0.2s;
  }

  .view-all-btn-green:hover {
    background: linear-gradient(to top, #13a200ff, #02720fff);
    ;
    transform: scale(1.1);
  }

  .view-all-btn-blue {
    margin-top: 20px;
    background: linear-gradient(to bottom, #006ca2ff, #0f5894ff);
    ;
    color: #fff;
    font-weight: bold;
    border: none;
    padding: 10px 30px;
    cursor: pointer;
    border-radius: 25px;
    transition: 0.2s;
    /* border:solid 2px #0073b1; */
  }

  .view-all-btn-blue:hover {
    background-color: #fff;
    background: linear-gradient(to top, #006ca2ff, #0f5894ff);
    ;
    transform: scale(1.1);
  }

  .arrow {
    font-weight: 600;
  }

  .sectiion-fourth-home-page {
    display: flex;
    justify-content: center;
    align-items: center;

  }

  .section-fourth {
    padding: 40px;
    background-color: #fff;
    max-width: 1024px;
    border-radius: 20px;
    border: 2px solid #dcdcdcff;

  }

  .section-fourth .hl-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #fff;
    border-radius: 12px;
    gap: 30px;
  }

  .section-fourth .hl-text-content {
    max-width: 50%;
  }

  .section-fourth .hl-highlight {
    color: #f4aa1c;
    font-weight: bold;
    font-size: 2.5rem;
    margin-bottom: 10px;
  }

  .section-fourth .hl-title {
    font-size: 1.8rem;
    font-weight: bold;
    margin-bottom: 15px;
  }

  .section-fourth .hl-description {
    font-size: 1rem;
    color: #333;
    line-height: 1.5;
    margin-bottom: 20px;
  }

  .section-fourth .hl-btn-learn {
    background-color: #e7aa2d;
    color: black;
    font-weight: bold;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    border: solid 2px #e7aa2d;
    transition: 0.2s;
  }

  .section-fourth .hl-btn-learn:hover {
    background-color: #fff;
    color: #e0aa00;
    transform: scale(1.1);
  }

  .section-fourth .hl-image-content img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
  }

  .section-fifth {
    max-width: 1024px;
    margin: 0 auto;
    padding: 20px;
    padding-bottom: 80px;
  }

  .section-fifth .title {
    font-size: 1.8rem;
    font-weight: bold;
    color: #0073b1;
    /* TRU blue-ish */
    margin-bottom: 30px;
  }

  .section-fifth .news-container {
    display: flex;
    gap: 20px;
    justify-content: space-between;
    margin-bottom: 30px;
    flex-wrap: nowrap;
  }

  .section-fifth .news-card {
    flex: 1 1 calc(33% - 20px);
    box-sizing: border-box;
    display: flex;
    flex-direction: column;
    gap: 15px;
    cursor: pointer;
  }

  .section-fifth .news-image img {
    width: 100%;
    /* height: 160px; */
    object-fit: cover;
    border-radius: 8px;
  }

  .section-fifth .category {
    color: #0073b1;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 5px;
  }

  .section-fifth .news-title {
    font-weight: bold;
    font-size: 1.1rem;
    margin-bottom: 5px;
    color: #000;
  }

  .section-fifth .news-meta {
    font-size: 0.85rem;
    color: #555;
  }

  .section-fifth .view-more-btn {
    display: block;
    margin: 0 auto;
    background-color: #d19a00;
    color: black;
    font-weight: bold;
    border: none;
    padding: 12px 30px;
    border-radius: 6px;
    cursor: pointer;
    text-align: center;
    max-width: 200px;
  }

  .section-fifth .view-more-btn:hover {
    background-color: #e0aa00;
  }

  /* Responsive */
  @media (max-width: 900px) {
    .section-fifth .news-card {
      flex: 1 1 48%;
    }
  }

  @media (max-width: 600px) {
    .section-fifth .news-card {
      flex: 1 1 100%;
    }
  }

  @media (max-width: 768px) {
    .more-articles {
      flex-direction: column !important;
    }

    .section-fourth .hl-section {
      flex-direction: column;
      text-align: center;
    }

    .section-fourth .hl-text-content,
    .section-fourth .hl-image-content {
      max-width: 100%;
    }

    .section-fourth .hl-text-content {
      margin-bottom: 20px;
    }
  }

  .blog-container-last {
    border-radius: 0 0 48px 48px !important;
  }

  /* 
     .section-first-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  overflow: hidden;
} */

  .section-first-img {
    position: relative;
    /* para gumana yung absolute sa loob */
    /* border-radius: 0 0 48px 48px !important; */
    overflow: hidden;
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    height: auto;

  }

  /* yung unang div sa loob gagawin nating overlay */
  .section-first-img>div {
    position: absolute;
    inset: 0;
    /* top:0; right:0; bottom:0; left:0 */
    background: radial-gradient(circle, rgba(0, 0, 0, 0.12) 13%, #000000e8 100%);
    z-index: 2;
    pointer-events: none;
    /* para clickable pa rin image */
  }

  .section-first-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;

    /* una fade-in, tapos zoom */
    animation: fadeZoom 9s ease-out forwards;
    transform: scale(1.1);
    opacity: 0;
  }

  @keyframes fadeZoom {
    0% {
      opacity: 0;
      transform: scale(1.2);
    }

    8% {
      opacity: 1;
      transform: scale(1);
    }

    100% {
      opacity: 1;
      transform: scale(1.1);
    }
  }

  .section-first-details {
    animation: slideFadeIn 0.7s ease-out forwards;
    transform: translateX(100px);
    opacity: 0;
    width: 50%;
    padding-top: 7rem !important;
  }

  .section-first-details h1 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    /* limit to 2 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .section-first-details p {
    display: -webkit-box;
    -webkit-line-clamp: 4;
    /* limit to 4 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;

    /* para hindi gumalaw ang layout */
    line-height: 1.5em;
    /* adjust based on your font size */
    max-height: calc(1.5em * 4);
    /* fixed height for 4 lines */
  }


  @keyframes slideFadeIn {
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }

  .fadeon {
    opacity: 1;
    transition: opacity 0.5s ease-in;

  }

  .fadeof {
    opacity: 0;

    transition: opacity 0.5s ease-out;
  }

  a {
    text-decoration: none;
    color: inherit;
    /* para hindi agad maging blue */
    transition: color 0.3s ease, text-decoration 0.3s ease;
  }

  a:hover {
    color: #1368a6;
    text-decoration: underline;
  }

  .paragraph-carousel-card {
    font-size: 15px;
    margin-top: 30px;
  }

  .paragraph-carousel-card b {
    color: #000;
  }

  .text-primary-category {
    color: #1368a6;
    margin-bottom: 10px;
  }

  .follow-section {
    text-align: center;
    margin-bottom: 50px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;


    text-align: left;

  }

  .followad-sline {
    margin-top: 20px;
    border-bottom: 2px solid #afadadff;
    width: 90%;
  }

  .h677 {
    font-size: 30px;
    margin-left: 10px;
    font-weight: 100;
  }


  .follow-icons a {
    display: inline-block;
    margin: 0 8px;
    color: #333;
    font-size: 20px;
    transition: color 0.3s;
  }

  .follow-icons a:hover {
    color: #e62b1e;
    /* red hover */
  }

  .fake-ad {
    border: 1px solid #ddd;
    border-radius: 4px;
    overflow: hidden;
    /* max-width: 400px; */
    margin-top: 10px !important;
    /* margin: 20px auto; */
    width: 90%;
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
  }

  .fake-ad-header {
    background: #fafafa;
    padding: 10px;
    font-weight: bold;
    color: #333;
    font-size: 1rem;
  }

  .fake-ad-body {
    background: linear-gradient(135deg, #4402dfff, #4c00afff);
    color: #fff;
    padding: 20px;
    text-align: center;
    position: relative;
  }

  .fake-ad-body h5 {
    font-weight: bold;
    font-size: 1.2rem;
    margin-bottom: 5px;
  }

  .fake-ad-body p {
    color: #f8d7da;
    font-size: 0.9rem;
    margin-bottom: 15px;
  }

  .fake-ad-body img {
    max-width: 100%;
    border-radius: 3px;
    margin-bottom: 10px;
  }

  .ad-badge {
    position: absolute;
    top: 5px;
    right: 8px;
    background: #eee;
    color: #555;
    font-size: 0.7rem;
    padding: 2px 5px;
    border-radius: 3px;
  }

  .newsletter {
    text-align: center;
    margin-top: 25px;
  }

  .newsletter button {
    background-color: #e62b1e;
    color: #fff;
    border: none;
    padding: 6px 16px;
    border-radius: 4px;
    font-size: 0.9rem;
    transition: 0.3s;
  }

  .newsletter button:hover {
    background-color: #c92214;
  }

  .text-muted {
    letter-spacing: 0.5px;

  }

  /* .text-secondary {
    margin-bottom: 30px !important;
  } */

  .fw-bold {
    padding-right: 10px;

  }

  .h773b {
    color: #000;
    font-weight: 600;
  }

  .more-articles {
    display: flex;
    flex-wrap: wrap;
    /* background-color: red; */
    row-gap: 10px;
    min-height: 724px;

  }

  .card-dan.border-0 {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    /* lahat sa taas */
    background-color: white;
    padding: 27px;
    border-radius: 7px;
    /* margin: 5px; */
    height: 100%;
  }

  .card-dan .line {
    margin-top: auto;

    height: 1px;
    background-color: #ddd;
    width: 100%;
  }

  @media (max-width: 700px) {
    .m-pagination-wrap {
      display: flex !important;
    }

    .d-pagination-wrap {
      display: none !important;
    }

    .section-fifth .news-container {
      flex-direction: column;
    }

    .section-2-trending-topic {
      padding: 0px !important;
      padding-top: 18px !important;
      padding-left: 18px !important;
    }

    .section-3-h1-title {
      font-size: 15px;
    }

    .card-dan.border-0 {
      padding: 13px !important;
    }

    .section-fourth {
      padding: 20px;
      margin: 20px
    }

    .page-link {
      font-size: 12px;
      padding: 7px 10px;
    }

    .follow-section {
      padding-left: 36px;
      width: 100%;
      margin-bottom: 20px;
    }

    .section-3-trending-wrap-ads {
      width: 100% !important;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      margin-top: 3rem;
    }

    .section-3-trending-wrap {
      display: flex;
      flex-direction: column !important;
      padding-left: 0px !important;
    }

    .section-3-trending-wrap-articles {
      width: 100% !important;
    }

    .carousel-item {
      width: 100%;
      transform: scale(0.9);
      opacity: 1;
      padding: 30px;

    }

    .btn-next-prev-wrap {
      opacity: 0.5;
      justify-content: space-between;

    }

    .carousel-btn {
      transform: scale(0.8);
      border: 0px !important;
      background-color: transparent !important;
      width: 0px;
      padding: 21px;
    }


    .section-first-details {
      position: absolute;
      z-index: 111;
      width: 100%;
      padding: 15px !important;
      font-size: 14px;
      margin-top: 5rem;
    }

    .section-first-img {
      width: 100%;
      opacity: 0.3;
      min-height: 550px;

    }

    .text-blue {
      font-size: 32px;
    }

    .text-muted {
      font-size: 14px !important;
    }

    .fw-bold {
      font-size: 25px;
    }

    .section-2-card-carousel {
      /* background-color: red; */
      margin: 0px !important;
      padding: 0px !important;
    }

    .carousel-item.active {
      transform: scale(0.9);
      opacity: 1;
      /* box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        z-index: 2; */
    }
  }

  .pagination-wrap {
    display: flex;
    justify-content: center;
  }

  .section-3-trending-wrap {
    display: flex;
    flex-direction: row;
        display: flex;
    flex-direction: row;
    width: 100%;
    justify-content: center;

  }

  .section-3-trending-wrap-ads {
    width: 30%;
    padding-top: 22px;
    /* height: 30px;  */
    /* background-color: red; */
  }

  .section-3-trending-wrap-articles {
    width: 70%;
  }

  .trending-pagination {
    padding-top: 22px;
  }

  .section-4-card-img-articles {
    width: 100%;
    height: 120px;
    object-fit: cover;
    object-position: center;
    border-radius: 5px;
  }

  @media (max-width: 1220px) {
    .section-3-trending-wrap {
      padding-left: 0px !important;
    }
  }

  .section-2-trending-topic {
    color: #E6A400;
    padding: 22px;
  }

  /* --- Skeleton Loader Styles --- */
  .main-article-skeleton {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 10px;
    gap: 20px;
  }

  .skeleton-image {
    width: 100%;
    height: 200px;
    background: #e0e0e0;
    border-radius: 8px;
    position: relative;
    overflow: hidden;
  }

  .skeleton-title {
    width: 94px;
    height: 64px;
    background: #e0e0e0;
    border-radius: 6px;
    position: relative;
    overflow: hidden;
  }

  .skeleton-line {
    height: 14px;
    background: #e0e0e0;
    border-radius: 6px;
    position: relative;
    overflow: hidden;
    margin-top: 15px;
  }

  .skeleton-line.short {
    width: 40%;
  }

  .skeleton-line.long {
    width: 90%;
  }

  /* ToC Skeleton */
  .toc-skeleton {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding-top: 5px;
  }

  .toc-skeleton .skeleton-line {
    height: 12px;
    background: #e0e0e0;
    border-radius: 4px;
    position: relative;
    overflow: hidden;
  }

  .toc-skeleton .skeleton-line.short {
    width: 40%;
  }

  .toc-skeleton .skeleton-line.long {
    width: 70%;
  }

  /* Shimmer Animation */
  @keyframes shimmer {
    0% {
      transform: translateX(-150%);
    }

    100% {
      transform: translateX(150%);
    }
  }

  .skeleton-image::after,
  .skeleton-title::after,
  .skeleton-line::after,
  .toc-skeleton .skeleton-line::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to right,
        rgba(255, 255, 255, 0) 0%,
        rgba(255, 255, 255, 0.6) 50%,
        rgba(255, 255, 255, 0) 100%);
    transform: translateX(-150%);
    animation: shimmer 1.3s infinite;
  }

  .m-pagination-wrap {
    display: none;
  }

  .d-pagination-wrap {
    display: flex;
  }

  .exerpt-paragraph p {

    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: 14px;
    letter-spacing: 0.5px;
    line-height: 1.2;
    color:#333;
  }

  .section-3-h1-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 5px;
  }

  .category-button-wrap {
    display: inline-block;
    border: 1px solid #1a7fc88e;
    border-radius: 3px;
    padding: 5px 7px;
    font-size: 12px;
    color: #197cc3ff;
    cursor: pointer;
    transition: transform 0.3s, background-color 0.3s, color 0.3s;
    font-size: 9px;
    margin-right: 3px;
    margin-bottom: 3px;
  }

  .category-button-wrap:hover {
    background-color: #197cc3ff;
    color: #ffffffff;
    transform: scale(1.1);
    border: 1px solid #197cc3ff;
  }

  .hero-category-button {
    display: inline-block;
    border: 1px solid #ffffff8e;
    border-radius: 5px;
    padding: 3px 5px;
    font-size: 14px;
    color: #ffffffff;
    cursor: pointer;
    transition: transform 0.3s, background-color 0.3s, color 0.3s;
    font-size: 10px;
    padding: 7px 11px;
    margin-bottom: 5px;
  }

  .hero-category-button:hover {
    background-color: #ffffffff;
    color: #222222ff !important;
    transform: scale(1);
    border: 1px solid #ffffffff;
  }
   .hero-title-dir{
transition:0.2s;
text-decoration: none;
  }
  .hero-title-dir:hover{
color: #c4c4c4ff;
text-decoration: none;
  }

</style>