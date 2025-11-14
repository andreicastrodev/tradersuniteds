  <style scoped>
        .right-div {
            border-radius: 35px;
            position: relative;
        }

        .right-div-content {
            min-height: 350px;
            border-radius: 12px;
        }

        html {
            scroll-behavior: smooth;
        }

        #lesson-toc li {
            opacity: 0.5;
            transition: opacity 0.3s;
        }

        #lesson-toc li.active {
            opacity: 1;
            font-weight: bold;
        }

        #post-content {
            max-width: 100%;
            word-wrap: break-word;
        }

        #post-content img,
        #post-content iframe,
        #post-content table {
            max-width: 100% !important;
            height: auto !important;
            display: block;
            margin: 0 auto;
        }

        .latest-articles .article-title {
            font-size: 14px;
            color: #333;
            letter-spacing: 0.5px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .latest-articles .article-title:hover {
            text-decoration: underline;
            color: #0693e3;
        }

        .has-fixed-layout {
            display: flex !important;
            justify-content: center;
        }

        .main-article-content-container {}

        .main-article-content-container .article-content p {
            letter-spacing: 0.5px;
            line-height: 1.8;
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .main-article-content-container .article-content h2 {
            letter-spacing: 0.5px;
            line-height: 1.8;
        }

        .main-article-content-container .article-content ul li {
            letter-spacing: 0.5px;
            line-height: 1.8;
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .wp-block-table {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            overflow-x: auto;
        }

        .wp-block-table table {
            width: 100% !important;
            table-layout: fixed;
            border-collapse: collapse;
        }
        .wp-block-table td {
            letter-spacing: 0.5px;
            line-height: 1.8;
            color: #181818ff;
            font-size: 14px;
            font-weight: 500;
            padding: 8px;
            word-break: break-word;
        }

        .wp-block-table table tr:first-child {
            background-color: #e9e9e9ff !important;
            color: #000;
            font-weight: bold;
            font-size: 16px;
        }
        @media (max-width: 768px) {
            .wp-block-table td {
                font-size: 12px;
                padding: 6px;
            }

            .wp-block-table table {
                display: block;
                overflow-x: auto;
            }

            .breadcrumb {
                font-size: 14px;
                margin-bottom: 7px !important;
            }
        }

        .main-article-content-container .wp-block-heading {
            font-size: 22px;
            margin-top: 20px;
            margin-block-end: 1rem;
            margin-block-start: .5rem;
        }


        .article-loader {
            display: flex;
            gap: 10px;
            padding: 10px;
            max-width: 400px;
            border-radius: 6px;
        }

        .loader-thumbnail {
            width: 50px;
            height: 50px;
            background: #e0e0e0;
            border-radius: 4px;
            position: relative;
            overflow: hidden;
        }

        .loader-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
        }

        .loader-line {
            height: 10px;
            background: #e0e0e0;
            border-radius: 4px;
            position: relative;
            overflow: hidden;
        }

        .loader-line.short {
            width: 40%;
        }

        .loader-line.long {
            width: 80%;
        }
        @keyframes shimmer {
            0% {
                transform: translateX(-150%);
            }

            100% {
                transform: translateX(150%);
            }
        }

        .loader-thumbnail::after,
        .loader-line::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.5) 50%,
                    rgba(255, 255, 255, 0) 100%);
            transform: translateX(-150%);
            animation: shimmer 1.2s infinite;
        }

        .main-article-skeleton {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 10px;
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
            width: 60%;
            height: 24px;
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
        }

        .skeleton-line.short {
            width: 40%;
        }

        .skeleton-line.long {
            width: 90%;
        }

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
        .skeleton-line::after {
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

        .footer-section {
            padding: 24px;
        }

        .blogback {
            text-decoration: none;
            color: #0C81C1;
            font-weight: 500;
        }

        .blogback:hover {
            text-decoration: underline;
            color: rgb(39, 179, 255);
        }

        @media (max-width: 1187px) {
            .latest-article-wrap {
                width: 100% !important;
                padding-top: 25px;
            }

        }

        @media (max-width: 700px) {
            .el-second-section-first-div {
                margin-top: 60px !important;
            }

        }

        .wp-block-button {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .wp-block-button__link {
            padding: 8px 18px;
            border-radius: 32px;
            background: #e7aa2d;
            color: #fff !important;
            font-size: 17px;
            text-decoration: none;
            display: inline-block;
            animation: attention 1.5s infinite alternate;
            animation-delay: 2s;
            border: 2px solid #e7aa2d;
            font-weight: 700 !important;
        }

        .wp-block-button__link:hover {

            border-radius: 32px;
            background: rgb(255, 255, 255);
            color: #e7aa2d !important;
            font-size: 17px;
            text-decoration: none;
            transition: 0.3s ease-in-out;
            border: 2px solid #e7aa2d;
        }

        @keyframes attention {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .article-content p {
            margin-bottom: 1rem;
        }

        .article-content a {
            color: #157AB8;
        }

        .article-content h1 {
            font-weight: 700;
        }

        .article-content h2 {
            font-weight: 600;
        }

        .article-content h3 {
            font-weight: 600;
        }

        .article-content h4 {
            font-weight: 600;
        }

        .article-content h5 {
            font-weight: 600;
        }

        .article-content a:hover {
            color: #46b8feff;
        }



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
            margin-top: 4px;

        }

        .rating-fourth-section-first-content-title {
            color: #131313;
            font-size: 42px;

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
            font-size: 18px;

            font-weight: 400;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
            margin-bottom: 24px;
        }
        .faq-wrapper-article {
            background: #fff;
            position: relative;
            padding: 48px 0px;
        }

        .faq-wrapper-article-container {
            max-width: 1400px;
            margin: auto;
        }

        .faq-wrapper-article-header {
            font-family: "Poppins", sans-serif;
            text-align: center;
            font-size: 40px;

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
            font-size: 17px;

            font-weight: 500;
            line-height: normal;
            font-family: "Poppins", sans-serif;
            font-optical-sizing: auto;
            letter-spacing: 0.5px;

        }

        .faq-wrapper-article-show-more {
            margin-top: 24px;
            color: #1681c2;
            text-align: center;
            font-size: 16px;

            font-weight: 700;
            line-height: normal;
            font-family: "Poppins", sans-serif;
            font-optical-sizing: auto;
            text-decoration-line: underline;
        }

        .faq-wrapper-article .accordion {
            max-width: 750px;
            margin-top: 52px;
        }

        .faq-wrapper-article .accordion-item {
            margin-bottom: 10px;
            border-radius: 24px !important;
            background: #fff !important;
            box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
        }

        .faq-wrapper-article .accordion-button {
            padding: 24px !important;
        }

        .faq-wrapper-article .accordion-button::after {
            background-image: url("{{ asset('assets/images/RPP-images/sixth-section/arrow-down.webp') }}") !important;
            width: 24px;
            height: 24px;
            position: absolute;
            right: 42px;
            top: 26px;
        }

        .faq-wrapper-article .accordion-button:not(.collapsed) {
            background-color: #fff;
            border-radius: 24px 24px 0 0px !important;
            border-bottom: 1px solid rgb(19 19 19 / 0.1);
        }

        .faq-wrapper-article .accordion-button:not(.collapsed)::after {
            background-image: url("{{ asset('assets/images/RPP-images/sixth-section/arrow-up.webp') }}") !important;
            transform: rotate(180deg);
            width: 24px;
            height: 24px;
            position: absolute;
            right: 42px;
            top: 26px;
        }

        .faq-wrapper-article .accordion-button:focus {
            box-shadow: none;
        }

        .faq-wrapper-article .collapsed {
            border-radius: 24px !important;
            background: #fff !important;
            box-shadow: 0 12px 24px 0 rgb(19 19 19 / 0.1);
        }

        .faq-wrapper-article .accordion-body {
            padding: 24px !important;
            justify-content: flex-end;
            display: flex;
        }

        .accordion-body .faq-response {
            margin-right: 18px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 90%;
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

            font-weight: 700;
            line-height: normal;
            font-family: "Poppins", sans-serif;
            font-optical-sizing: auto;
        }

        .faq-respponse-comment {
            text-align: end;
            color: #333;
            font-size: 14px;
            font-weight: 400;
            font-family: "Poppins", sans-serif;
            font-optical-sizing: auto;
            letter-spacing: 0.5px;
            line-height: 1.8;
        }

        .faq-respponse-comment a {
            text-align: end;
            color: #1681c2;
            font-size: 14px;
            text-decoration: none;
            font-weight: 400;
            font-family: "Poppins", sans-serif;
            font-optical-sizing: auto;
            letter-spacing: 0.5px;
            line-height: 1.5;
        }

        .faq-respponse-comment a:hover {
            color: #6ac6ffff;
            text-decoration: underline;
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

        .faq-wrapper-article-show-more {
            cursor: pointer;
        }

        #continue-content {
            margin-bottom: 4px;
        }

        .wp-block-table {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
        }

        .wp-block-table table {
            width: 100% !important;
            table-layout: fixed;
        }

        .entry-content,
        .wp-block {
            max-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .content-div img:first-child {
            border-radius: 10px;
        }

        .mb-12px {
            margin-bottom: 12px;
        }
        .list-unstyled a{
            display: block;       
            width: 100%;        
            word-wrap: break-word; 
            overflow-wrap: break-word;
            white-space: normal;   
            text-decoration: none;
        }
    </style>