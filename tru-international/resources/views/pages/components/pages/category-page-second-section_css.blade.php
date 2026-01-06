<style scoped>
    .blog-category-first-section-container {
        max-width: 1024px;
        height: 100%;
        min-height: 720px;

    }

    .blog-category-first-section-first-div {
        /*  background-color: #E6E7E7;   */
        border-radius: 48px;
        /* padding-left: 92px !important; */
        /* padding-right: 92px !important; */


    }

    .blog-category-first-section-title {
        color: #0C81C1;
        /* font-family: "Articulat CF"; */
        font-size: 48px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        
    }

    .blog-category-first-section-navigation {
        margin-top: 55px;
        margin-bottom: 32px;
        display: flex;
        gap: 46px;
    }

    .content-search {
        border: none;
        color: #747474;
        /* font-family: "Articulat CF"; */
        font-size: 24px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        box-shadow: none !important;
        padding: 0px !important;


    }

    .blog-category-first-section-search-div {
        padding-left: 25px;
        padding-top: 18px;
        padding-bottom: 14px;
        padding-right: 34px;
        border-radius: 9px;
        border: 2px solid #A1A1A1;
        /* max-width: 816px; */
        height: 66px;
        position: relative;
        display: flex;
        width: 100%;
    }

    .search-btn-svg {
        width: 34px;
        height: 35px;
        cursor: pointer;
        height: 100%;
    }


    .blog-category-first-section-search-option {

        display: flex;
        gap: 25px;
        height: 66px;

    }

    .blog-category-first-section-filter-div {
        height: 100%;
        display: flex;
        /* min-width: 174.067px; */
        flex-shrink: 0;
        border-radius: 10px;
        background: #0C81C1;
        justify-items: center;
        align-items: center;
        padding-left: 25px;
        gap: 20px;
        text-decoration: none;
        cursor: pointer;
    }

    .blog-category-first-section-filter-txt {
        color: #FFF;
        /* font-family: "Articulat CF"; */
        font-size: 24px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: 0.48px;
    }

    .blog-category-first-section-sort-div {
        height: 100%;
        display: flex;
        /* min-width: 174.067px; */
        flex-shrink: 0;
        border-radius: 10px;
        background: #E7AA2E;
        justify-items: center;
        align-items: center;
        padding-left: 25px;
        gap: 20px;
        text-decoration: none;
        cursor: pointer;
    }

    /* Contents border-bottom: 3px solid #A1A1A1; */

    .blog-category-first-section-div {

        min-width: 720px;
        display: flex;

        flex-wrap: wrap;


    }

    .blog-category-first-section-first-content {

        margin-bottom: 32px;
        width: 50%;
        padding: 15px;
    }

    .blog-category-first-section-first-content-details {
        /* padding-top: 32px;
    padding-bottom: 46px; */
        width: 65%;
        padding-right: 20px;
    }

    .blog-category-first-section-content-title {
        max-height: 62px;
        color: #000;
        /* font-size: 24px; */
        font-style: normal;
        /* font-weight: 700; */
        line-height: normal;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: 0.3s;
        letter-spacing: 0.5px;
    }

    .blog-category-first-section-content-title:hover {
        text-decoration: underline;
        color: #0C81C1;
    }


    .blog-category-first-section-details-tag {
        gap: 14px;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-items: center;
    }

    .blog-category-first-section-details-tag-txt {
        color: #000;
        /* font-family: "Articulat CF"; */
        font-size: 16px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
    }


    .blog-category-first-section-details-date {
        margin-top: 8px;
        color: #959595;
        /* font-family: "Articulat CF"; */
        font-size: 14px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
    }

    .blog-category-first-section-details-description {
 /* margin-bottom: 14px; */
        margin-top: 14px;
        color: #333;
        /* font-family: "Articulat CF"; */
        font-size: 14px;
        font-style: normal;
        /* font-weight: 400;
        line-height: 24px; */
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        /* number of lines to show */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .blog-category-first-section-details-btn {
        margin-top: 20px;
        display: flex;
        justify-items: center;
        align-items: center;
        gap: 20px;
    }


    .blog-category-first-section-first-content-btn {
        border-radius: 12px;
        background: #414141;
        width: 253.738px;
        height: 51.735px;
        display: flex;
        align-items: center;
        justify-items: center;
        padding: 10px 19px;
        text-decoration: none;
        transition: 0.3s ease-in-out;
        border: 2px solid #414141;
        cursor: pointer;
        box-shadow: rgba(19, 19, 19, 0.15) 14px 14px 24px 0px;

    }

    .blog-category-first-section-first-content-btn:hover {
        border: 2px solid #131313;
        background: #131313;
    }

    .blog-category-first-section-first-content-btn-2:focus {
        border: 2px solid var(--light-grey, #9E9E9E);
        background: var(--navy-grey, #414141);
    }

    .spinner {
        display: none;
        margin: auto;
        /* animation: spin 1s linear infinite; */
    }

    .blog-category-first-section-first-content-btn-txt {
        color: #FFF;
        /* font-family: "Articulat CF"; */
        font-size: 24px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        display: block;
    }

    .blog-category-first-section-first-content-btn .btn-arrow {
        margin-left: auto;
        display: block;
    }


    .blog-category-first-section-details-btn-save {
        cursor: pointer;
    }

    .blog-category-first-section-details-btn-save:hover path {
        fill: #131313 !important;
        transition: 0.3s ease-in;
    }

    .blog-category-first-section-first-content-img img {
        width: 100%;
    }

    .blog-category-first-section-first-content-img {
        overflow: hidden;
        width: 35%;
        display: flex;
        align-items:center;
    }


    .blog-title-link {
        text-decoration: none;
        color: inherit;
    }

    .blog-title-link:hover .blog-third-section-details-title {
        text-decoration: underline;
        color: #0C81C1;
    }

    .pagination-div {
        margin-top: 1rem;
        margin-bottom: 1rem;
    }




    @media (max-width: 991px) {

        .blog-category-first-section-navigation {
            flex-direction: column;
        }

        .blog-category-first-section-search-option {
            justify-content: center;
        }


        .blog-category-first-section-filter-div {
            width: 45%;
        }


        .blog-category-first-section-sort-div {
            width: 45%;
        }

    }

    @media (max-width: 599px) {

        .blog-category-first-section-container {
            margin-top: 32px;
        }

        .blog-category-first-section-title {

            font-size: 32px;
            line-height: 40px;
            /* 125% */
            margin-bottom: 0px;

        }

        .m44aa {
            font-size: 18px !important;
        }
    }



    .category-article-container {
        justify-content: center;
        display: flex;
        flex-direction: row-reverse;
       padding-bottom:20px;
       padding-left:20px; 
       padding-right:20px;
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

    /* Fade-in effect */
    .fade-in {
        animation: fadeIn 0.4s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    /* Layout */

    #article-content {
        flex: 3;
    }

    #toc-container {
        flex: 1;
        border-left: 2px solid #eee;
        padding-left: 15px;
    }

    #toc-container ul {
        list-style: none;
        padding: 0;
    }

    #toc-container li {
        margin-bottom: 8px;
        font-size: 14px;
    }


    @media (max-width: 1110px) {
        .filter-topics-categories-wrap {
            display: none;
        }

        .m-select-category {
            display: block !important;
            width: 180px;
        }

        .btn-filter-category {
            display: flex !important;
            font-weight: 700;
            background-color: #e7aa2d;
            color: #ffffff;
            padding: 12px;
            flex-direction: row;
            align-content: center;
            align-items: center;
            gap: 7px;
            border-radius: 30px;
            animation: click-press 3s ease-in-out infinite;
            animation-delay: 0.2s;
            font-size: 14px;
        }

        .bi-hand-index-thumb-fill {
            display: block !important;
        }
    }

    .btn-filter-category {
        display: none;
    }

    .filter-card-category-dialog {
        background-color: #f0f0f0;
        border-radius: 15px;
        padding: 20px;
    }

    .hand-icon {
        position: absolute;
        font-size: 50px;
        color: #64646494;
        display: inline-block;
        animation: click-press 3s ease-in-out infinite;
        transform-origin: center;
        margin-top: 44px;
        margin: 41px 43px 0 0;
        z-index: 1;
    }

    @keyframes click-press {
        0% {
            transform: scale(1);
        }

        80% {
            transform: scale(1);
            /* lumiliit ng konti parang napindot */
        }

        90% {
            transform: scale(0.9);
            /* lumiliit ng konti parang napindot */
        }

        100% {
            transform: scale(1);
        }
    }

    .bi-hand-index-thumb-fill {
        display: none;
    }


    /* Optional: flip horizontally para nakaturo sa left */
    .hand-left {
        transform: scaleX(-1);
    }


    @media (max-width: 800px) {
        .spinner-container{
             min-width: 0px !important;
        }
            .blog-category-first-section-div {
                min-width: 0px !important;
            }
        .blog-category-first-section-div {
            flex-direction: column !important;
        }

        .blog-category-first-section-first-content {
            width: 100%;
        }

        .blog-category-first-section-first-content {
            padding: 5px;
        }

        .blog-category-first-section-details-description {
            font-size: 14px;
        }

        .blog-category-first-section-details-date {
            font-size: 12px;
        }

        .blog-category-first-section-content-title {
            font-size: 18px;
        }

        .category-article-container {
            display: block !important;
        }

        .m-skeliton-wrap-100 {
            display: none;
        }

        .page-link {
            font-size: 12px !important;
            padding: 7px 10px !important;
        }

        .blog-category-first-section-first-content-details {
            padding-right: 10px;
        }

        .category-article-container {

            padding: 0px !important;

        }

    }

    .m-select-category {
        display: none;
    }

    @media (max-width: 356px) {
        .m-select-category {
            display: none !important;
        }

        .m-blog-category-header-wrap {
            justify-content: flex-end !important;
        }
    }

    .blog-category-first-img-companies {
        width: 100%;
        height: 120px;
        object-fit: cover;
        object-position: center;
        border-radius:5px;
    }

    .m-blog-category-header-wrap {
        width: 100%;
        padding: 5px 15px;
        align-items: center;
        display: flex;
        justify-content: space-between;
    }
.spinner-container{
    display: flex;
     flex-direction: row !important;
    min-width: 720px;
    flex-wrap: wrap;
     
}
.category-button-wrap{
    display: inline-block;
    border: 1px solid #1a7fc88e;
    border-radius: 3px;
    padding: 5px 7px;
    font-size: 12px;
    color: #197cc3ff;
    cursor: pointer;
    transition: transform 0.3s, background-color 0.3s, color 0.3s;
    font-size:9px;
}

.category-button-wrap:hover{
    background-color: #197cc3ff;
    color: #ffffffff;
    transform: scale(1.1);
    border: 1px solid #197cc3ff;
}
.form-label{
    font-size:14px;
}
.form-select{
    font-size:14px;
}
</style>