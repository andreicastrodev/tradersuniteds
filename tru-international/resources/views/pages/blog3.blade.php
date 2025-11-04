@extends('header.subpage')

@section('additional-head-content')
  @include('pages.components.pages.blog_3_css')

@endsection

@section('content')
  <meta name="description" content="{{ $metaDescription }}">
  <!-- <link rel="stylesheet" href="{{ asset ('assets/css/blog/pagination.css') }}"> -->
  <section class="blog-container" style="background-color:#fff;">
    <div class="home-page" style="background-color:#000000e8; overflow:hidden;">
        <div style="display:flex; width:100%; min-height:540px;" class="fadeon">
            <div class="section-first-img">
                   <div style="background-color:transparent;"></div>
                <img src="{{ $heroPosts[0]['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/500x300?text=No+Image' }}" 
                     alt="{{ $heroPosts[0]['title']['rendered'] }}">
            </div>

            <div class="text-whites section-first-details p-4">
                <p class="text-uppercase small mb-1">
                    @foreach($heroPosts[0]['class_list'] as $cls)
                        @if(str_starts_with($cls, 'category-'))
                            <a href="/blog-category/{{ str_replace('category-', '', $cls) }}" 
                               class="text-white text-decoration-none hero-category-button">
                                {{ ucwords(str_replace('-', ' ', str_replace('category-', '', $cls))) }}
                            </a>
                        @endif
                    @endforeach
                </p>
               <h1 class="fw-bold">
                  {{ str_replace('[TRU_current_year]', date('Y'), $heroPosts[0]['title']['rendered']) }}
              </h1><br>
                <p class="fst-italic small">
                    By {{ $heroPosts[0]['_embedded']['author'][0]['name'] ?? 'Unknown' }} 
                    on {{ date('M d, Y', strtotime($heroPosts[0]['date'])) }}
                </p><br>
                <p>{!! $heroPosts[0]['excerpt']['rendered'] !!}</p>
                <div class="mt-5">
                    <a href="/blog/{{ $heroPosts[0]['slug'] }}" class="read-more-btn">Read more</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden container for JS slider -->
    <div id="hero-posts-container" style="display:none !important;">
        @foreach($heroPosts as $post)
        <div class="hero-post">
            <div class="section-first-img">
               <div style="background-color:transparent;"></div>
                <img src="{{ $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/500x300?text=No+Image' }}" 
                     alt="{{ $post['title']['rendered'] }}">
            </div>
            <div class="text-whites section-first-details p-4">
                <p class="text-uppercase small mb-1">
                    @foreach($post['class_list'] as $cls)
                        @if(str_starts_with($cls, 'category-'))
                            <a href="/blog-category/{{ str_replace('category-', '', $cls) }}" 
                               class="text-white text-decoration-none hero-category-button">
                                {{ ucwords(str_replace('-', ' ', str_replace('category-', '', $cls))) }}
                            </a>
                        @endif
                    @endforeach
                </p>
                <h1 class="fw-bold">
    {{ str_replace('[TRU_current_year]', date('Y'), $heroPosts[0]['title']['rendered']) }}
</h1><br>
                <p class="fst-italic small">
                    By {{ $post['_embedded']['author'][0]['name'] ?? 'Unknown' }} 
                    on {{ date('M d, Y', strtotime($post['date'])) }}
                </p><br>
                <p>{!! $post['excerpt']['rendered'] !!}</p>
                <div class="mt-5">
                    <a href="/blog/{{ $post['slug'] }}" class="read-more-btn">Read more</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

  <section id="section2" style="background-color:#fff;">
    <div class="">
      <div style="height:50px;">


      </div>
      <div class="text-center">
        <span class="fw-bold text-blue ">TRU Insights</span>
        <p class="text-muted m44">Your source for what is happening in the market.</p>
      </div>
      <div class="carousel-container" style="display:flex;flex-direction: column;">

        <div class="carousel-track">
    @foreach($recentPosts as $post)
    <div class="carousel-item">
        <div class="container my-5 section-2-card-carousel" style="max-width: 700px;">
            <div class="card shadow">
                <img src="{{ $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/700x400?text=No+Image' }}"
                     class="card-img-top"
                     alt="{{ str_replace('[TRU_current_year]', date('Y'), $post['title']['rendered']) }}">
                <div class="card-body">
                    <h6 class="mb-2">
                        @foreach($post['class_list'] as $cls)
                            @if(str_starts_with($cls, 'category-'))
                                <a href="/blog-category/{{ str_replace('category-', '', $cls) }}" class="text-decoration-none">
                                    <small style="font-size:12px;">{{ ucwords(str_replace('-', ' ', str_replace('category-', '', $cls))) }}</small>
                                </a>
                            @endif
                        @endforeach
                    </h6>
                    <h5 class="card-title fw-bold">
                        <a href="/blog/{{ $post['slug'] }}">{{ str_replace('[TRU_current_year]', date('Y'), $post['title']['rendered']) }}</a>
                    </h5>
                    <p class="text-muted small mb-0"><b>{{ $post['_embedded']['author'][0]['name'] ?? 'Unknown' }}</b> &nbsp; | &nbsp; {{ date('M d, Y', strtotime($post['date'])) }}</p>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>  

        <div class="btn-next-prev-wrap">
          <button class="carousel-btn prev">&#10094;</button>
          <button class="carousel-btn next">&#10095;</button>
        </div>
      </div>
    </div>
  </section>
  <section class="blog-container" style="background-color:#fff;">
    <div class="home-page">
        <div class="section-3-trending-wrap">
            <!-- Section Title -->
            <div class="section-3-trending-wrap-articles">
                <h2 class="fw-bold section-2-trending-topic">Trending Topics</h2>

                <div class="more-articles" id="moreArticlesContainer">
                    @if(isset($morePosts) && count($morePosts))
                        @foreach($morePosts as $index => $post)
                            @if($index === 4)
                                <!-- Insert Ad on 5th post -->
                                <div class="col-md-6 card-article">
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
                                    </div>
                                </div>
                            @endif

                            @php
                                $title = $post['title']['rendered'] ?? 'No Title';
                                $excerpt = $post['excerpt']['rendered'] ?? '';
                                $image = $post['_embedded']['wp:featuredmedia'][0]['source_url'] 
                                          ?? 'https://via.placeholder.com/500x300?text=No+Image';
                                $author = $post['_embedded']['author'][0]['name'] ?? 'Unknown';
                                $date = isset($post['date']) ? \Carbon\Carbon::parse($post['date'])->format('M d, Y') : '';
                                $categories = array_slice($post['class_list'] ?? [], 7);
                            @endphp

                            <div class="col-md-6 card-article">
                                <div class="card-dan border-0">
                                    <div style="display:flex; flex-direction:row-reverse; gap:10px;">
                                        <div style="width:40%">
                                            <img src="{{ $image }}" class="card-img-top section-4-card-img-articles" alt="{{ $title }}">
                                        </div>
                                        <div style="width:60%">
                                            @if($categories)
                                                @foreach($categories as $cat)
                                                    @php
                                                        $catText = ucfirst(str_replace('-', ' ', $cat));
                                                    @endphp
                                                    <a href="/blog-category/{{ $cat }}" class="text-decoration-none">
                                                        <small class="category-button-wrap">{{ $catText }}</small>
                                                    </a>
                                                @endforeach
                                            @endif
                                            <h5 class="section-3-h1-title">
                                                <a href="/blog/{{ $post['slug'] }}">{{ $title }}</a>
                                            </h5>
                                            <div style="margin-bottom:10px; margin-top:10px;">
                                                <small class="text-muted">By {{ $author }} on {{ $date }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-secondary pb-2 exerpt-paragraph">
                                        <p class="mt-2 text-secondary">{!! $excerpt !!}</p>
                                    </div>
                                    <div class="line"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Skeleton placeholders for initial load -->
                        @for($i=0; $i<10; $i++)
                            <div class="col-md-6 card-article">
                                <div class="card-dan border-0">
                                    <div style="display:flex; flex-direction:row-reverse; gap:10px;">
                                        <div style="width:40%">
                                            <div class="skeleton-image" style="height:100%;"></div>
                                        </div>
                                        <div style="width:60%">
                                            <small class="text-muted"><div class="skeleton-line short"></div></small>
                                            <h5 class="section-3-h1-title">
                                                <div class="skeleton-line long"></div>
                                                <div class="skeleton-line long"></div>
                                            </h5>
                                            <div><small class="text-secondary"><div class="skeleton-line short"></div></small></div>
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
                            </div>
                        @endfor
                    @endif
                </div>

                <nav aria-label="..." class="m-pagination-wrap trending-pagination2" id="paginationDiv1"></nav>
                <div class="m-pagination-wrap justify-center w-100 align-items-center" style="justify-content: center">
                    <a href="/blog-category"><button class="view-all-btn">View all</button></a>
                </div>
            </div>

            <!-- Sidebar / Ads / Newsletter -->
            <div class="section-3-trending-wrap-ads">
                <div class="follow-section">
                    <h6 class="h677">Follow TED</h6>
                    <div class="follow-icons">
                        <!-- Your social SVGs here -->
                    </div>
                    <div class="followad-sline"></div>
                </div>

                <div style="display:flex; width:90%; justify-content:center; align-items:center; color:#a4a4a4ff;">
                    Advertisment
                </div>
                <div class="fake-ad">
                    <div class="fake-ad-header">2025 Insight Matrix™</div>
                    <div class="fake-ad-body">
                        <div class="ad-badge">Ad</div>
                        <img src="https://www.hostinger.com/blog/wp-content/uploads/sites/4/2025/06/Blog-cover-1024x576.png" alt="Fake Ad">
                        <h5>WE PROTECT FUTURE DATA</h5>
                        <p>Prevent breaches. Safeguard innovation.</p>
                        <button class="btn btn-light btn-sm">Learn More</button>
                    </div>
                </div>

                <div class="follow-section">
                    <div class="followad-sline"></div>
                    <div class="h677">Subscribe to the TED Talks Daily newsletter.</div>
                    <button style="margin-top:30px; margin-left:15px;">Sign Up</button>
                </div>
            </div>

        </div>

        <!-- Bottom Pagination -->
        <div class="d-flex flex-column w-100 align-items-center justify-content-center mt-5 pb-5">
            <nav aria-label="..." class="d-pagination-wrap trending-pagination1" id="paginationDiv2"></nav>
            <div class="d-flex d-pagination-wrap justify-center w-100 align-items-center" style="justify-content: center">
                <a href="/blog-category"><button class="view-all-btn">View all</button></a>
            </div>
        </div>
    </div>
</section>




  <section class="blog-container  pt-3 " style="background-color:#fff; ">
    <div class="sectiion-fourth-home-page">
      <div class="section-fourth">
        <div class="hl-section">
          <div class="hl-text-content">
            <div class="hl-highlight">Learning is Earning</div>
            <div class="hl-title">Elevate Your Forex Trading Skills Today</div>
            <div class="hl-description">
              Discover how TradeGeek by TradersUnited can help you become a more confident and successful Forex trader.
              With courses designed for all experience levels, you’ll learn key strategies, market analysis techniques,
              and risk management essentials—all taught by industry experts. Equip yourself with the knowledge you need to
              trade smarter and make informed decisions.
            </div>
            <a href="/tradegeek/forex"><button class="hl-btn-learn">Join TradeGeek</button> </a>
          </div>

          <div class="hl-image-content">
            <img src="	https://blog.tradersunited.org/wp-content/uploads/2024/10/banner3.png" alt="Holiday Planning">

          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="blog-container  blog-container -last pt-3 blog-container-last " style="background-color:#fff; ">
    <div class="sectiion-fourth-home-page">

      <div class="section-fifth">
        <h2 class="title">TRU Organization News</h2>
        <div class="news-container">

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2024/10/drs3.png"
                alt="Terms of Service Update" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Dispute Resolution System</div>

            <div class="news-meta">Have your back covered when escalating and resolving trading issues with TRU’s Dispute
              Resolution System, a trader-oriented service for swift, effective, and equitable resolution of broker
              disputes.</div>
            <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
              <a href="/dispute-resolution"><button class="view-all-btn-blue"> Resolve Disputes</button> </a>
            </div>
          </div>

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2024/10/c3t3.png"
                alt="Responsible AI Principles" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Sharing LinkedIn’s Responsible AI Principles</div>
            <div class="news-meta">Join 80 million traders worldwide and collaborate for success. Connect with others who
              share your financial goals, exchange insights, and grow together in the financial markets!</div>
            <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
              <a href="/communitrade"><button class="view-all-btn-blue">Be part of the communiTrade</button> </a>
            </div>
          </div>

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2024/10/ug3.png" alt="Court Ruling Win" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Major win for our members in court ruling against personal dat...</div>
            <div class="news-meta">Receive a share in the annual profit of the organization through UnityGains, a TRU
              commitment to reward your contributions in a transparent and mutually enriching environment.</div>

            <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
              <a href="/unitygains"><button class="view-all-btn-green">Earn by Being a Member</button> </a>
            </div>
          </div>

        </div>

        <!-- <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
                    <button class="view-all-btn">View all</button>
                  </div> -->
      </div>

    </div>
  </section>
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

      const recentUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=7&exclude=${featuredPostIds.join(',')}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;

      let posts = [];
      let recentPosts = [];
      let currentIndex = 0;

      // HERO RENDER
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
        const image =
          post._embedded?.["wp:featuredmedia"]?.[0]?.source_url ??
          "https://via.placeholder.com/500x300?text=No+Image";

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
          // const response = await fetch(heroUrl);
          // posts2 = await response.json();
          // console.log(posts2);
             posts = @json($heroPosts);
            // const recentPosts2 = @json($recentPosts);
            // const morePosts2 = @json($morePosts);
          console.log(posts)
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
        // Direktang ipakita ang unang post, walang animation/delay
        blogContainer.innerHTML = heroPostsElements[index].innerHTML;
        isFirstPost = false; // Susunod na posts, may animation na
    } else {
        // Animation out
        blogContainer.classList.remove("fadeon");
        blogContainer.classList.add("fadeof");

        setTimeout(() => {
            // Replace content with next post
            blogContainer.innerHTML = heroPostsElements[index].innerHTML;

            // Animation in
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
           recentPosts =   @json($recentPosts);
        
          renderCarouselItems(recentPosts);
        } catch (err) {
          console.error("Error loading recent posts:", err);
        }
      }

      function renderCarouselItems(items) {
        track.innerHTML = "";

        items.forEach(post => {
          const image = post._embedded?.["wp:featuredmedia"]?.[0]?.source_url ||
            "https://via.placeholder.com/700x400?text=No+Image";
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
                  <img src="${image}" class="card-img-top" alt="${title}">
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
          if (index === 4) {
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
          const image =
            post._embedded?.["wp:featuredmedia"]?.[0]?.source_url ||
            "https://via.placeholder.com/500x300?text=No+Image";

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
        console.log("Rendering SEO preloaded articles...");
        renderMoreArticles(morePostsLocal);
        renderPagination(1);
      }
      async function fetchTotalPages() {
        const excludeIds = [...featuredPostIds, ...recentPosts.map(p => p.id)];
        page = 1;
        const url = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=9&page=${page}&exclude=${excludeIds.join(',')}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;
        
        const res = await fetch(url);
        const total = res.headers.get("X-WP-TotalPages");
        totalPages = total ? parseInt(total) : 1;
      }
          await loadHeroPosts?.();
      await loadRecentPosts?.();
      await fetchTotalPages();  
      // Render SEO-first content muna
      renderInitialMoreArticles();
          });
        </script>



@endsection