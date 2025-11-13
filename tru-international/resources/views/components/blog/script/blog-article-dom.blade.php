 <script>
        document.addEventListener("DOMContentLoaded", function () {
            const contentDiv = document.getElementById('content-div');
            const tocDiv = document.getElementById('lesson-toc');
            const latestArticlesContainer = document.getElementById('latest-articles');
            const div22 = document.getElementById("content-div22");
            const div33 = document.getElementById("test33");

            document.querySelectorAll('.faq-respponse-comment').forEach(el => {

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

            const latestApiUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=5&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,meta,categories,tags,class_list,_links,_embedded`;

            fetch(latestApiUrl)
                .then(res => res.json())
                .then(posts => {
                    latestArticlesContainer.innerHTML = posts.map(post => {
                        const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
                        const slug = post.slug;
                        const thumb = post._embedded?.['wp:featuredmedia']?.[0]?.source_url
                            || "https://via.placeholder.com/80x50";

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
