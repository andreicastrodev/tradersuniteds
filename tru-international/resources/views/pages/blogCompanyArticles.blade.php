@extends('header.subpage')

@section('content')
    @include('pages.components.pages.tradegeek.lesson')
  <meta name="description" content="{{ $metaDescription }}">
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
                    <div class="container mt-4">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item "><a href="/blog" class="blogback">Blog /</a></li>
                                  <div id="test33" style="margin-left:3px;"></div>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <span id="content-div22" class="content-div22"></span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div id="content-div" class="content-div">
    @if($featuredImage)
        <img src="{{ $featuredImage }}" class="img-fluid mb-3" alt="{{ $title }}">
    @endif

    <h2 class="fw-bold mb-2">{{ $title }}</h2>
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

    {{-- FAQ Section --}}
    @if(!empty($faqContent22))
        <div class="faq-section mt-4">
            <h3 style="color:#e7aa2d; font-weight:bold;">Frequently Asked Questions</h3>

            @foreach($faqContent22 as $faq)
                <div class="faq-item mt-3">
                    <p style="font-weight:bold;">{{ $faq['question'] }}</p>
                    <p>{!! $faq['answer'] !!}</p>
                </div>
            @endforeach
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
function generateTOC() {
    const tocDiv = document.getElementById("lesson-toc");
    if (!tocDiv) return;

    // Grab all content containers you want to include
    const containers = [
        document.getElementById("post-content"),
        document.getElementById("continue-content"),
        document.querySelector(".faq-section")
    ];

    // Collect all headings from these containers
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

    // --- Generate TOC HTML ---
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

    // --- Smooth Scroll ---
    tocDiv.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", function(e) {
            e.preventDefault();
            const targetId = this.getAttribute("href").substring(1);
            const targetEl = document.getElementById(targetId);
            if (!targetEl) return;

            const headerOffset = 120; // Adjust if you have a fixed header
            const elementPosition = targetEl.getBoundingClientRect().top + window.scrollY;
            const offsetPosition = elementPosition - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: "smooth"
            });
        });
    });
}

    // ===== Load Article by Slug =====
    function loadArticle(slug) {
        const apiUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?slug=${slug}&_embed=true`;

        contentDiv.innerHTML = `
          <div class="main-article-skeleton">
            <div class="skeleton-image"></div>
            <div class="skeleton-title"></div>
            <div class="skeleton-line long"></div>
            <div class="skeleton-line"></div>
            <div class="skeleton-line"></div>
            <div class="skeleton-line short"></div>
            <div class="skeleton-line long"></div>
          </div>
        `;

        tocDiv.innerHTML = `
          <div class="toc-skeleton">
            <div class="skeleton-line short"></div>
            <div class="skeleton-line long"></div>
            <div class="skeleton-line"></div>
            <div class="skeleton-line short"></div>
            <div class="skeleton-line short"></div>
            <div class="skeleton-line"></div>
          </div>
        `;

        fetch(apiUrl)
            .then(res => res.json())
            .then(posts => {
                if (!posts.length) {
                    window.location.href = "/blog";
                    contentDiv.innerHTML = "";
                    return;
                }

                const post = posts[0];
                const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
                const content = post.content.rendered.replace("[TRU_current_year]", new Date().getFullYear());
                const date = new Date(post.date).toLocaleDateString();
                const author = post._embedded?.author?.[0]?.name || "Unknown";
                const featuredImage = post._embedded?.['wp:featuredmedia']?.[0]?.source_url || "";

                div22.textContent = slug.split("-").map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(" ");

                const firstCategory = post.class_list.slice(7)
                    .map(cls => cls.replace(/^category-/, ''))[0]; // only first

                const displayText = firstCategory
                    .replace(/-/g, ' ')
                    .replace(/\b\w/g, c => c.toUpperCase());

                div33.innerHTML = `
                    <li class="breadcrumb-item">
                        <a href="/blog-category/${firstCategory}" class="blogback" style="margin-right:3px;">
                            ${displayText} /
                        </a>
                    </li>`;

                // Inject Article
                contentDiv.innerHTML = `
                    ${featuredImage ? `<img src="${featuredImage}" class="img-fluid mb-3" alt="${title}">` : ""}
                    <h2 class="fw-bold mb-2">${title}</h2>
                    <p class="text-muted mb-3">By ${author} | Published on ${date}</p>
                    <div id="post-content" class="article-content">${content}</div>
                `;

                // ===== Fix internal blog links =====
                const articleLinks = contentDiv.querySelectorAll("#post-content a[href]");
                articleLinks.forEach(link => {
                    try {
                        const url = new URL(link.href);
                        // If link points to blog.tradersunited.org → make relative (/blog/...)
                        if (url.hostname === 'blog.tradersunited.org') {
                            const cleanPath = url.pathname.replace(/^\/+/, ''); // remove leading slashes
                            link.href = `/blog/${cleanPath}`;
                            link.removeAttribute('target');
                            link.removeAttribute('rel');
                        } else {
                            // external site: open in new tab
                            link.target = "_blank";
                            link.rel = "noopener noreferrer";
                        }
                    } catch (err) {
                        console.warn("Invalid link skipped:", link.href);
                    }
                });

                // ===== Enable AJAX for internal blog links =====
                contentDiv.querySelectorAll("#post-content a[href^='/blog/']").forEach(link => {
                    link.addEventListener("click", function(e) {
                        e.preventDefault();
                        const slug = this.href.split("/blog/")[1].replace(/\/$/, "");
                        history.pushState({ slug }, "", `/blog/${slug}`);
                        loadArticle(slug);
                        window.scrollTo({ top: 0, behavior: "smooth" });
                    });
                });

                // ===== Generate ToC =====
                const headings = contentDiv.querySelectorAll("#post-content h2, #post-content h3, #post-content h4");
                if (headings.length) {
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

                    // Scrollspy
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

                    // Smooth scroll offset
                    tocDiv.querySelectorAll("a").forEach(link => {
                        link.addEventListener("click", function (e) {
                            e.preventDefault();
                            const targetId = this.getAttribute("href").substring(1);
                            const targetEl = document.getElementById(targetId);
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
            })
            .catch(err => {
                console.error(err);
                contentDiv.innerHTML = "<p>Failed to load article.</p>";
            });
    }

    // ===== Get slug from URL =====
    function getSlugFromUrl() {
        const pathParts = window.location.pathname.split("/");
        return pathParts[pathParts.length - 1] || null;
    }

    // ===== Initial load =====
    const initialSlug = getSlugFromUrl();
    if (initialSlug) {
        // loadArticle(initialSlug);
         generateTOC();
    }

    // ===== Load Latest Articles =====
    const latestApiUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=8&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,meta,categories,tags,class_list,_links,_embedded`;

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
              <div class="article-item d-flex mb-3">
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
    // Handle back/forward button
    window.addEventListener("popstate", function (event) {
        const slug = event.state?.slug || getSlugFromUrl();
        if (slug) {
            loadArticle(slug);
        }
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
        .article-content p{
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
        /* .content-div p{
    text-align: justify;
        } */
    </style>
@endsection