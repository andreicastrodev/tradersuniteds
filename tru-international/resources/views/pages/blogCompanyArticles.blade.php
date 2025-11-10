@extends('header.subpage')

@section('content')
    @include('pages.components.pages.tradegeek.lesson')
    <section id="el-second-section" class="el-second-section" style="background-color:#fff;">
        <div class="el-second-section-container w-100 mx-auto">
            <div class="el-second-section-first-div w-100 mx-auto row"
                style="display:flex;justify-content: center; margin-top:120px;">

                <!-- Sidebar: Table of Contents -->
                <div class="highlight-div d-none d-md-block col-4 col-lg-3" style="max-width:231px;font-size:14px;">
                    <div class="highlight-div-content px q-3">
                        <h3 class="highlight-div-title-text" style="color:#0693e3;">Table of Contents</h3>
                        <div class="highlight-div-lesson-content" id="lesson-toc">
                        </div>
                    </div>
                </div>

                <!-- Main Article Content -->
                <div class="col-12 col-md-7 main-article-content-container" style="max-width:660px;">
                    <div class=" mt-4" style="padding-left:12px;">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/blog" class="blogback">Blog </a></li>

                                @if(!empty($blogBack))
                                    <li class="breadcrumb-item">
                                        <a href="/blog-category/{{ $blogBack['categorySlug'] }}" class="blogback">
                                            {{ $blogBack['categoryName'] }}
                                        </a>
                                    </li>
                                @endif
                                <li class="breadcrumb-item active" aria-current="page">
                                    <span id="content-div22" class="content-div22">
                                        {{ \Illuminate\Support\Str::limit($title, 20, '...') }}
                                    </span>
                                </li>
                            </ol>
                        </nav>


                    </div>
                    <div id="content-div" class="content-div">
                        @if($featuredImage)
                            <img src="{{ $featuredImage }}" class="img-fluid mb-3" alt="{{ $title }}">
                        @endif

                        <h1 class="fw-bold mb-2">{{ $title }}</h1>
                        <p class="text-muted mb-3">By {{ $author }} | Published on {{ $date }}</p>

                        {{-- Main content before FAQ --}}
                        <div id="post-content" class="article-content">
                            {!! $content !!}
                        </div>
                        </strong>
                        {{-- Continue content after FAQ --}}
                        @if(!empty($continueContent22))
                            <div id="continue-content" class="article-content mt-4">
                                {!! $continueContent22 !!}
                            </div>
                        @endif
                        @if(!empty($faqContent22))
                            <div class="faq-wrapper-article">
                                <h2 class="faq-wrapper-article-header">
                                    You may also be asking…
                                </h2>
                                <div class="ct-section-first-div">
                                    <div class="accordion accordion-flush mx-auto p-3" id="accordionFlushExample">

                                        @foreach($faqContent22 as $index => $faq)
                                            <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                                                <h3 id="faq-question-{{ $index }}" class="accordion-header">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#flush-{{ $index }}"
                                                        aria-expanded="false" aria-controls="flush-{{ $index }}">

                                                        <div class="faq-send">
                                                            <div class="faq-name">
                                                                {{ $faq['location'] ?? '' }}
                                                            </div>
                                                            <div class="faq-comment">
                                                                {{ $faq['question'] }}
                                                            </div>
                                                        </div>
                                                    </button>
                                                </h3>

                                                <div id="flush-{{ $index }}" class="accordion-collapse collapse"
                                                    data-bs-parent="#accordionFlushExample">
                                                    <div class="accordion-body d-flex justify-content-end">
                                                        <div class="faq-response faq-response-lg">
                                                            <div class="faq-response-name">
                                                                <span>TradersUnited</span>
                                                            </div>
                                                            <div class="faq-respponse-comment">
                                                                {!! $faq['answer'] !!}
                                                            </div>
                                                        </div>
                                                        <img alt="Decoration Images" loading="lazy" decoding="async" width="60"
                                                            height="60" class="faq-response-img"
                                                            src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>

                </div>

                <!-- Right Sidebar: Latest Articles -->
                <div class="col-12 col-md-3 latest-article-wrap" style="position: relative">
                    <div class="w-100 right-div">
                        <div class="w-100 right-div-content p-3">

                            <h4 class="fw-bold mb-3"
                                style="color:#e7aa2d; border-left:4px solid #e7aa2d; padding-left:10px;">
                                Latest Articles
                            </h4>

                            <div class="latest-articles" id="latest-articles">
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>


                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const contentDiv = document.getElementById('content-div');
            const tocDiv = document.getElementById('lesson-toc');
            const latestArticlesContainer = document.getElementById('latest-articles');
            const div22 = document.getElementById("content-div22");
            const div33 = document.getElementById("test33");

            document.querySelectorAll('.faq-respponse-comment').forEach(el => {
                // replace &nbsp; with normal space
                el.innerHTML = el.innerHTML.replace(/&nbsp;/g, ' ').trim();
            });

            const continueEl = document.getElementById("continue-content");
            const faqContainer =
                document.querySelector(".faq-wrapper-article .ct-section-first-div") ||
                document.querySelector(".faq-wrapper-article") ||
                document.querySelector(".ct-section-first-div");

            if (continueEl && faqContainer) {

                const cleanText = (html) => {
                    const tmp = document.createElement("div");
                    tmp.innerHTML = html || "";
                    let text = tmp.textContent || tmp.innerText || "";
                    text = text.replace(/&nbsp;/gi, " ").replace(/\s+/g, " ").trim();
                    return text.toLowerCase();
                };

                const faqText = cleanText(faqContainer.innerHTML);
                const blocks = continueEl.querySelectorAll("p, div, h2, h3, h4, section, article, strong");
                let removedCount = 0;

                blocks.forEach((el) => {
                    const text = cleanText(el.innerHTML);
                    if (!text) return;
                    const isFaqPattern = /(you\s+may\s+(also\s+)?be\s+asking|faq|frequently\s+asked\s+questions|what\s+is|how\s+does|where\s+can)/i.test(text);

                    const short = text.split(/\s+/).slice(0, 10).join(" ");
                    const isDuplicate = faqText.includes(short);

                    if (isFaqPattern || isDuplicate) {
                        el.remove();
                        removedCount++;
                    }
                });

                let inner = continueEl.innerHTML;

                // remove known FAQ text patterns and leftover headings
                inner = inner
                    .replace(/&nbsp;/gi, " ")
                    .replace(/<(strong|b|i|em)[^>]*>(.*?)<\/\1>/gi, "$2")
                    .replace(/(you\s+may\s+(also\s+)?be\s+asking[\s\S]*?$)/im, "")
                    .replace(/(frequently\s+asked\s+questions[\s\S]*?$)/im, "")
                    .replace(/(what\s+is\s+.*?\?|how\s+does\s+.*?\?|where\s+can\s+.*?\?)/gim, "")
                    .replace(/<p>\s*<\/p>/g, "")
                    .replace(/<h\d[^>]*>\s*<\/h\d>/g, "")
                    .replace(/\s{2,}/g, " ");

                continueEl.innerHTML = inner.trim();
            }



            generateTOC();
            function generateTOC() {
                const tocDiv = document.getElementById("lesson-toc");
                if (!tocDiv) return;

                const containers = [
                    document.getElementById("post-content"),
                    document.getElementById("continue-content"),
                    document.querySelector(".faq-wrapper-article")
                ];

                let headings = [];
                containers.forEach(container => {
                    if (container) {
                        headings = headings.concat(Array.from(container.querySelectorAll("h2, h3, h4")));
                    }
                });

                if (!headings.length) {
                    tocDiv.innerHTML = "<p class='text-muted'>No headings found.</p>";
                    return;
                }

                let tocHtml = "<ul class='list-unstyled'>";
                headings.forEach((heading, index) => {
                    const id = `heading-${index}`;
                    heading.id = id;

                    let indent = '';
                    if (heading.tagName === 'H3') indent = 'ms-3';
                    else if (heading.tagName === 'H4') indent = 'ms-5';

                    tocHtml += `
                        <li class="mb-3 d-flex align-items-start ${indent}">
                            <a href="#${id}" class="text-decoration-none">${heading.textContent}</a>
                        </li>`;
                });
                tocHtml += "</ul>";
                tocDiv.innerHTML = tocHtml;

                // --- Scrollspy ---
                const tocItems = tocDiv.querySelectorAll("li");
                function onScrollSpy() {
                    let indexInView = 0;
                    headings.forEach((heading, index) => {
                        const rect = heading.getBoundingClientRect();
                        if (rect.top <= window.innerHeight / 3) {
                            indexInView = index;
                        }
                    });

                    tocItems.forEach((li, i) => {
                        li.classList.toggle('active', i === indexInView);
                        const oldSvg = li.querySelector("svg");
                        if (oldSvg) oldSvg.remove();
                        if (i === indexInView) {
                            li.insertAdjacentHTML("afterbegin", `
                                <svg class="me-2 mt-1" xmlns="http://www.w3.org/2000/svg" 
                                     width="15" height="18" viewBox="0 0 15 18" fill="none">
                                    <path d="M15 9L0 0.339745L0 17.6603L15 9Z" fill="#0693e3"/>
                                </svg>
                            `);
                        }
                    });
                }
                document.addEventListener("scroll", onScrollSpy);
                window.addEventListener("resize", onScrollSpy);
                onScrollSpy();

                tocDiv.querySelectorAll("a").forEach(link => {
                    link.addEventListener("click", function (e) {
                        e.preventDefault();
                        const targetId = this.getAttribute("href").substring(1);
                        const targetEl = document.getElementById(targetId);
                        if (!targetEl) return;

                        const headerOffset = 120;
                        const elementPosition = targetEl.getBoundingClientRect().top + window.scrollY;
                        const offsetPosition = elementPosition - headerOffset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: "smooth"
                        });
                    });
                });
            }





            // ===== Load Latest Articles =====
            const latestApiUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=5&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,meta,categories,tags,class_list,_links,_embedded`;

            fetch(latestApiUrl)
                .then(res => res.json())
                .then(posts => {
                    latestArticlesContainer.innerHTML = posts.map(post => {
                        const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
                        const slug = post.slug;
                        const thumb = post._embedded?.['wp:featuredmedia']?.[0]?.source_url
                            || "https://via.placeholder.com/80x50";

                        // Use normal href link
                        return `
                          <div class="article-item d-flex mb-12px">
                            <img src="${thumb}" alt="thumb" class="me-2 rounded" style="width:80px;height:55px;object-fit:cover;">
                            <a href="/blog/${slug}" class="article-title text-decoration-none">
                              ${title}
                            </a>
                          </div>
                        `;
                    }).join("");
                })
                .catch(err => {
                    console.error(err);
                    latestArticlesContainer.innerHTML = "<p>Failed to load latest articles.</p>";
                });

        });
    </script>

    <style scoped>
        .right-div {
            border-radius: 35px;
            position: relative;
            /* z-index: 999;
                                top: 100px; */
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
            /* spacing between letters */
            line-height: 1.8;
            /* spacing between lines */
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .main-article-content-container .article-content h2 {
            letter-spacing: 0.5px;
            /* spacing between letters */
            line-height: 1.8;
            /* spacing between lines */
        }

        .main-article-content-container .article-content ul li {
            letter-spacing: 0.5px;
            line-height: 1.8;
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        /* Basic table styling */
        .wp-block-table {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            overflow-x: auto;
            /* allow horizontal scroll if needed */
        }

        /* Make the table scrollable on small screens */
        .wp-block-table table {
            width: 100% !important;
            table-layout: fixed;
            /* evenly distribute columns */
            border-collapse: collapse;
        }

        /* Table cells */
        .wp-block-table td {
            letter-spacing: 0.5px;
            line-height: 1.8;
            color: #181818ff;
            font-size: 14px;
            font-weight: 500;
            padding: 8px;
            /* add padding for mobile readability */
            word-break: break-word;
            /* prevent long text from breaking layout */
        }

        /* Header row */
        .wp-block-table table tr:first-child {
            background-color: #e9e9e9ff !important;
            color: #000;
            font-weight: bold;
            font-size: 16px;
        }

        /* Responsive: smaller font & spacing on small screens */
        @media (max-width: 768px) {
            .wp-block-table td {
                font-size: 12px;
                padding: 6px;
            }

            .wp-block-table table {
                display: block;
                overflow-x: auto;
                /* horizontal scroll */
            }
            .breadcrumb{
                font-size: 14px;
                margin-bottom: 7px !important;
            }
        }

        .main-article-content-container .wp-block-heading {
            /* background-color: red !important; */
            font-size: 22px;
            margin-top: 20px;
            margin-block-end: 1rem;
            margin-block-start: .5rem;
        }

        /* CSS */
        .article-loader {
            display: flex;
            gap: 10px;
            padding: 10px;
            max-width: 400px;
            /* maliit lang for article */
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

        /* shimmer animation */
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

        /* big image placeholder */
        .skeleton-image {
            width: 100%;
            height: 200px;
            /* adjust to match article banner size */
            background: #e0e0e0;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        /* title placeholder */
        .skeleton-title {
            width: 60%;
            height: 24px;
            background: #e0e0e0;
            border-radius: 6px;
            position: relative;
            overflow: hidden;
        }

        /* paragraph lines */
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

        /* shimmer animation */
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
            font-weight:700 !important;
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

        /* Simple continuous scaling */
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

        /* FIFTH SECTION */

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
            /* line-height: normal; */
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
            /* line-height: normal; */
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
            /* figure full width */
            max-width: 100% !important;
            /* override theme limits */
            margin: 0 !important;
            /* remove auto margin */
        }

        .wp-block-table table {
            width: 100% !important;
            /* table full width */
            table-layout: fixed;
            /* evenly distributed columns */
        }

        .entry-content,
        .wp-block {
            max-width: 100% !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .content-div img:first-child{
border-radius: 10px;
        }
        .mb-12px{
            margin-bottom: 12px;
        }
    </style>
    {{-- SEO Structured Data --}}
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "WebPage",
          "name": {!! json_encode($title) !!},
          "url": "{{ url()->current() }}",
          "description": {!! json_encode($meta_description) !!},
          "inLanguage": "en",
          "breadcrumb": {
            "@type": "BreadcrumbList",
            "itemListElement": [
              {
                "@type": "ListItem",
                "position": 1,
                "name": "Blog",
                "item": "{{ url('/blog') }}"
              }
              @if(!empty($blogBack))
                  ,{
                    "@type": "ListItem",
                    "position": 2,
                    "name": {!! json_encode($blogBack['categoryName']) !!},
                    "item": "{{ url('/blog-category/' . $blogBack['categorySlug']) }}"
                  }
              @endif
              ,{
                "@type": "ListItem",
                "position": {{ !empty($blogBack) ? 3 : 2 }},
                "name": {!! json_encode($title) !!},
                "item": "{{ url()->current() }}"
              }
            ]
          }
        }
        </script>

    @if(!empty($faqContent22))
        <script type="application/ld+json">
                {
                  "@context": "https://schema.org",
                  "@type": "FAQPage",
                  "inLanguage": "en",
                  "mainEntity": [
                    @foreach($faqContent22 as $index => $faq)
                          {
                            "@type": "Question",
                            "name": {!! json_encode($faq['question']) !!},
                            "acceptedAnswer": {
                              "@type": "Answer",
                              "text": {!! json_encode(strip_tags($faq['answer'])) !!}
                            }
                          }@if(!$loop->last),@endif
                    @endforeach
                  ]
                }
                </script>
    @endif

@endsection