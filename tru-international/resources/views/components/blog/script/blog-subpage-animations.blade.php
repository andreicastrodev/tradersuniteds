  <script>
    document.addEventListener("DOMContentLoaded", async () => {
      const blogContainer = document.querySelector(".fadeon");
      const track = document.querySelector(".carousel-track");
      const prevBtn = document.querySelector(".carousel-btn.prev");
      const nextBtn = document.querySelector(".carousel-btn.next");
      const moreArticlesContainer = document.querySelector(".more-articles");
      const paginationDiv2 = document.querySelector(".trending-pagination2");
      const paginationDiv1 = document.querySelector(".trending-pagination1");
      const heroPostsElements = document.querySelectorAll('#hero-posts-container .hero-post');
      const heroUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=3&page=1&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;
      const heroResponse = await fetch(heroUrl);
      const heroPosts = await heroResponse.json();
      const featuredPostIds = heroPosts.map(post => post.id);
      const morePostsLocal = @json($morePosts);
      const adContainer = document.getElementById('ad-container');
      const sectionTrendingWrap = document.getElementById('section-3-trending-wrap');



      const recentUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=7&exclude=${featuredPostIds.join(',')}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;

      let posts = [];
      let recentPosts = [];
      let currentIndex = 0;
      let showAds = false; 


      if (showAds) {
        adContainer.style.display = 'block';
        sectionTrendingWrap.style.paddingLeft = '140px';
      } else {
        adContainer.style.display = 'none';
        sectionTrendingWrap.style.paddingLeft = '0'; 
      }

      function renderPost(post) {
        const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
        const excerpt = post.excerpt.rendered;
        const slug = post.slug;
        const date = new Date(post.date).toLocaleDateString("en-US", {
          year: "numeric",
          month: "short",
          day: "numeric",
        });
        const author = post._embedded?.author?.[0]?.name ?? "Unknown";
        const originalUrl = post._embedded?.["wp:featuredmedia"]?.[0]?.source_url;
        const image = originalUrl 
            ? originalUrl.replace(/\.(png|jpg|jpeg|avif)$/i, ".webp") 
            : "https://via.placeholder.com/700x400?text=No+Image";


        // ✅ Extract all category classes after the first 7
        const heroCategories = post.class_list
          .slice(7)
          .map(cls => cls.replace(/^category-/, ''));
        const categoryHTML = heroCategories.map(cat => {
          const displayText = cat
            .replace(/-/g, ' ')
            .replace(/\b\w/g, c => c.toUpperCase());
          return `<a href="/blog-category/${cat}" class="text-white text-decoration-none hero-category-button" >${displayText}</a>`;
        }).join(' &nbsp;');
        return `
          <div class="section-first-img">
            <div style="background-color:transparent;"></div>
            <img src="${image}" alt="${title}" />
          </div>
          <div class="text-whites section-first-details p-4">
            <p class="text-uppercase small" style="margin-top:70px; margin-bottom:5px">
              ${categoryHTML}
            </p>
            <h1 class="fw-bold">${title}</h1><br>
            <p class="fst-italic small">By ${author} on ${date}</p><br>
            <p>${excerpt}</p>
            <div style="margin-top:20px;">
              <a href="/blog/${slug}" class="read-more-btn">Read more</a>
            </div>
          </div>
        `;
      }


      async function loadHeroPosts() {
        try {
          posts = @json($heroPosts);
       
          if (posts.length) {
            showPost(currentIndex);
            setInterval(() => {
              currentIndex = (currentIndex + 1) % posts.length;
              showPost(currentIndex);
            }, 7000);
          }
        } catch (err) {
          console.error("Error loading Hero posts:", err);
        }
      }
      let isFirstPost = true;
      function showPost(index) {
        if (isFirstPost) {
          blogContainer.innerHTML = heroPostsElements[index].innerHTML;
          isFirstPost = false;
        } else {
          blogContainer.classList.remove("fadeon");
          blogContainer.classList.add("fadeof");

          setTimeout(() => {
            blogContainer.innerHTML = heroPostsElements[index].innerHTML;
            blogContainer.classList.remove("fadeof");
            blogContainer.classList.add("fadeon");
          }, 500);
        }
      }
      setInterval(() => {
        currentIndex = (currentIndex + 1) % heroPostsElements.length;
        showPost(currentIndex);
      }, 7000);

      // RECENT POSTS CAROUSEL
      async function loadRecentPosts() {
        try {
          // const response = await fetch(recentUrl);
          // recentPosts = await response.json();
          recentPosts = @json($recentPosts);

          renderCarouselItems(recentPosts);
        } catch (err) {
          console.error("Error loading recent posts:", err);
        }
      }

      function renderCarouselItems(items) {
        track.innerHTML = "";

        items.forEach(post => {
const originalUrl = post._embedded?.["wp:featuredmedia"]?.[0]?.source_url || "https://via.placeholder.com/700x400?text=No+Image";

// Direktang WebP muna, fallback sa original kapag broken sa HTML img
const image = originalUrl.replace(/\.(png|jpg|jpeg|avif)$/i, ".webp");
          const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
          const slug = post.slug;
          const date = new Date(post.date).toLocaleDateString("en-US", {
            year: "numeric",
            month: "short",
            day: "numeric",
          });
          const author = post._embedded?.author?.[0]?.name ?? "Unknown";

          // ✅ Extract all category classes (skip first 7)
          const carouselCategories = post.class_list
            .slice(7)
            .map(cls => cls.replace(/^category-/, ''));

          // ✅ Build category buttons dynamically
          const categoryHTML = carouselCategories.map(cat => {
            const displayText = cat
              .replace(/-/g, ' ')
              .replace(/\b\w/g, c => c.toUpperCase());


            return `<a href="/blog-category/${cat}" class="text-decoration-none">
                  <small class="category-button-wrap" style="font-size:12px;">${displayText}</small>
                </a>`;
          }).join(' ');

          // ✅ Build the carousel item
          const itemDiv = document.createElement("div");
          itemDiv.classList.add("carousel-item");
          itemDiv.innerHTML = `
                  <div class="container my-5 section-2-card-carousel" style="max-width: 700px;">
                    <div class="card shadow">
                      <img src="${image}" alt="${title}" onerror="this.onerror=null; this.src='${originalUrl}';">
                      <div class="card-body">
                        <h6 class="mb-2">${categoryHTML}</h6>
                        <h5 class="card-title fw-bold">
                          <a href="/blog/${slug}">${title}</a>
                        </h5>
                        <p class="text-muted small mb-0 paragraph-carousel-card">
                          <b>${author}</b> &nbsp; | &nbsp; ${date}
                        </p>
                      </div>
                    </div>
                  </div>
                `;

          track.appendChild(itemDiv);
        });

        initializeInfiniteCarousel();
      }


      // CAROUSEL SETUP
      function initializeInfiniteCarousel() {
        const baseItems = Array.from(track.children);
        const visibleItems = 3;
        let index = 0;
        let totalItems = baseItems.length;

        function appendCycle() {
          baseItems.forEach(item => {
            const clone = item.cloneNode(true);
            track.appendChild(clone);
          });
          totalItems += baseItems.length;
        }

        function updateCarousel() {
          const width = track.children[0]?.offsetWidth || 0;
          track.style.transition = "transform 0.6s ease";
          track.style.transform = `translateX(-${index * width}px)`;
          Array.from(track.children).forEach(item => item.classList.remove("active"));
          const centerIndex = index + Math.floor(visibleItems / 2);
          if (track.children[centerIndex]) {
            track.children[centerIndex].classList.add("active");
          }
        }

        function nextSlide() {
          index++;
          if (index > totalItems - visibleItems) appendCycle();
          updateCarousel();
        }
        function prevSlide() {
          if (index > 0) index--;
          updateCarousel();
        }

        let autoPlay = setInterval(nextSlide, 5000);
        function resetAutoplay() {
          clearInterval(autoPlay);
          autoPlay = setInterval(nextSlide, 5000);
        }

        nextBtn.addEventListener("click", () => { nextSlide(); resetAutoplay(); });
        prevBtn.addEventListener("click", () => { prevSlide(); resetAutoplay(); });

        // Swipe support
        let startX = 0;
        track.addEventListener("touchstart", e => startX = e.touches[0].clientX);
        track.addEventListener("touchend", e => {
          const endX = e.changedTouches[0].clientX;
          if (startX - endX > 50) { nextSlide(); resetAutoplay(); }
          else if (endX - startX > 50) { prevSlide(); resetAutoplay(); }
        });

        // Preload clones and init
        appendCycle();
        updateCarousel();
      }

      // === MORE ARTICLES WITH PAGINATION ===
      let currentPage = 1;
      let totalPages = 1;

      function showSkeletonLoaders() {
        moreArticlesContainer.innerHTML = "";
        for (let i = 0; i < 10; i++) {
          const skeleton = document.createElement("div");
          skeleton.classList.add("col-md-6", "card-article");
          skeleton.innerHTML = `

                      <div class="card-dan border-0">
                        <div style="display:flex; flex-direction:row-reverse; gap:10px;">
                          <div style="width:40%">
                            <div class=" skeleton-image " style="height: 100%;"></div>
                          </div>
                          <div style="width:60%">
                            <small class="text-muted">
                              <div class="skeleton-line short"></div>
                            </small>
                            <h5 class="section-3-h1-title">
                              <div class="skeleton-line long"></div>
                              <div class="skeleton-line long"></div>
                            </h5>
                            <div>
                              <small class="text-secondary">
                                <div class="skeleton-line short"></div>
                              </small>
                            </div>
                          </div>
                        </div>
                        <div class="text-muted pb-2">
                          <p class="mt-2 text-muted">
                          <div class="skeleton-line long"></div>
                          <div class="skeleton-line long"></div>
                          <div class="skeleton-line short"></div>
                          </p>

                        </div>
                      </div>

                `;
          moreArticlesContainer.appendChild(skeleton);
        }
      }

      // === FETCH MORE ARTICLES ===
      async function loadMoreArticles(page = 1) {
        try {
          showSkeletonLoaders(); // ← Show skeletons while loading

          const excludeIds = [...featuredPostIds, ...recentPosts.map(p => p.id)];
          const moreUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=9&page=${page}&exclude=${excludeIds.join(',')}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;
          const res = await fetch(moreUrl);
          const total = res.headers.get("X-WP-TotalPages");
          totalPages = total ? parseInt(total) : 1;

          const morePosts = await res.json();

          // Replace skeletons with real posts
          renderMoreArticles(morePosts);
          renderPagination(page);
        } catch (err) {
          console.error("Error loading more articles:", err);
          moreArticlesContainer.innerHTML = `<p class="text-danger text-center">Failed to load articles. Please try again later.</p>`;
        }
      }

      // === RENDER ARTICLES ===
      function renderMoreArticles(posts) {
        moreArticlesContainer.innerHTML = "";

        posts.forEach((post, index) => {
          // === INSERT AD ON 5TH ITEM ===
          if (index === 4 && showAds) {
            const adDiv = document.createElement("div");
            adDiv.classList.add("col-md-6", "card-article");
            adDiv.innerHTML = `
                <div class="card-dan border-0 text-center p-3 position-relative"
                     style="background:#f8f9fa; border:1px dashed #ccc; border-radius:8px;">
                  <button class="btn-close position-absolute"
                          style="top:8px; right:10px; opacity:0.6;"
                          aria-label="Close"></button>
                  <h6 class="mt-2">Sponsored Ad</h6>
                  <div>
                    <img src="https://blog-cdn.quarkly.io/2023/02/Hostinger-Review-One-of-the-cheapest-hosting-providers.png"
                         alt="Ad Banner" class="img-fluid rounded mt-2" style="object-fit:cover;">
                  </div>
                  <div class="text-center mt-2">
                    <a href="#" class="text-muted small report-link"
                       style="font-size:12px; text-decoration:none;">Report this ad</a>
                  </div>
                </div>`;
            moreArticlesContainer.appendChild(adDiv);
          }


          const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
          const excerpt = post.excerpt.rendered;
          const date = new Date(post.date).toLocaleDateString("en-US", {
            year: "numeric",
            month: "short",
            day: "numeric",
          });
          const author = post._embedded?.author?.[0]?.name ?? "Unknown";
          const originalUrl = post._embedded?.["wp:featuredmedia"]?.[0]?.source_url;
          const image = originalUrl 
              ? originalUrl.replace(/\.(png|jpg|jpeg|avif)$/i, ".webp") 
              : "https://via.placeholder.com/700x400?text=No+Image";


          const trendingCategories = post.class_list
            .slice(7)
            .map(cls => cls.replace(/^category-/, ''));

          const categoryHTML = trendingCategories.map(cat => {
            const displayText = cat
              .replace(/-/g, ' ')
              .replace(/\b\w/g, c => c.toUpperCase());
            return `
                <a href="/blog-category/${cat}" class="text-decoration-none">
                  <small class="category-button-wrap">${displayText}</small>
                </a>
              `;
          }).join(' ');

          const div = document.createElement("div");
          div.classList.add("col-md-6", "card-article");
          div.innerHTML = `
              <div class="card-dan border-0">
                <div style="display:flex; flex-direction:row-reverse; gap:10px;">
                  <div style="width:40%">
                    <img src="${image}" class="card-img-top section-4-card-img-articles" alt="${title}">
                  </div>
                  <div style="width:60%">
                    ${categoryHTML}
                    <h5 class="section-3-h1-title">
                      <a href="/blog/${post.slug}">${title}</a>
                    </h5>
                    <div style="margin-bottom:10px; margin-top:10px;">
                      <small class="text-muted">By ${author} on ${date}</small>
                    </div>
                  </div>
                </div>
                <div class="text-secondary pb-2 exerpt-paragraph">
                  <p class="mt-2 text-secondary">${excerpt}</p>
                </div>
                <div class="line"></div>
              </div>
            `;

          moreArticlesContainer.appendChild(div);
        });
      }

      function renderPagination(page) {
        currentPage = page;
        const createPaginationElement = () => {
          const ul = document.createElement("ul");
          ul.classList.add("pagination", "mx-auto", "pagination-wrap")

          const prev = document.createElement("li");
          prev.className = `page-item ${page === 1 ? "disabled" : ""}`;
          prev.innerHTML = `<a class="page-link" data-action="prev">Prev</a>`;
          ul.appendChild(prev);


          const maxDisplay = 5;
          let start = Math.max(1, page - 2);
          let end = Math.min(totalPages, start + maxDisplay - 1);
          if (end - start < maxDisplay - 1) start = Math.max(1, end - maxDisplay + 1);

          for (let i = start; i <= end; i++) {
            const li = document.createElement("li");
            li.className = `page-item ${i === page ? "active" : ""}`;
            li.innerHTML = `<a class="page-link" data-page="${i}">${i}</a>`;
            ul.appendChild(li);
          }


          if (end < totalPages) {
            const ellipsis = document.createElement("li");
            ellipsis.classList.add("page-item", "disabled");
            ellipsis.innerHTML = `<a class="page-link">...</a>`;
            ul.appendChild(ellipsis);

            const last = document.createElement("li");
            last.className = `page-item ${page === totalPages ? "active" : ""}`;
            last.innerHTML = `<a class="page-link" data-page="${totalPages}">${totalPages}</a>`;
            ul.appendChild(last);
          }


          const next = document.createElement("li");
          next.className = `page-item ${page === totalPages ? "disabled" : ""}`;
          next.innerHTML = `<a class="page-link" data-action="next">Next</a>`;
          ul.appendChild(next);

          return ul;
        };
        const paginationTemplate = createPaginationElement();
        paginationDiv1.innerHTML = "";
        paginationDiv2.innerHTML = "";
        paginationDiv1.appendChild(paginationTemplate.cloneNode(true));
        paginationDiv2.appendChild(paginationTemplate.cloneNode(true));
        attachPaginationEvents();
      }

      function attachPaginationEvents() {
        const allPaginations = document.querySelectorAll(".pagination-wrap");

        allPaginations.forEach(container => {
          container.querySelectorAll(".page-link").forEach(link => {
            link.addEventListener("click", e => {
              e.preventDefault();
              const action = e.target.getAttribute("data-action");
              const targetPage = Number(e.target.getAttribute("data-page"));

              if (action === "prev" && currentPage > 1) {
                loadMoreArticles(currentPage - 1);
              } else if (action === "next" && currentPage < totalPages) {
                loadMoreArticles(currentPage + 1);
              } else if (!isNaN(targetPage)) {
                loadMoreArticles(targetPage);
              }
            });
          });
        });
      }
      function renderInitialMoreArticles() {
  
        renderMoreArticles(morePostsLocal);
        renderPagination(1);
      }
      async function fetchTotalPages() {
        const excludeIds = [...featuredPostIds, ...recentPosts.map(p => p.id)];
        page = 1;
        const url = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=10&page=${page}&exclude=${excludeIds.join(',')}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;

        const res = await fetch(url);
        const total = res.headers.get("X-WP-TotalPages");
        totalPages = total ? parseInt(total) : 1;
      }
      await loadHeroPosts?.();
      await loadRecentPosts?.();
      await fetchTotalPages();

      renderInitialMoreArticles();
    });
  </script>