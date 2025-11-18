@extends('header.subpage')
@section('title', $title)
@section('additional-head-content')
  @include('pages.components.pages.blog_v3_css')
@endsection
@section('content')
  <section class="blog-container" style="background-color:#fff;">
    <div class="home-page" style="background-color:#000000e8; overflow:hidden;">
      <div style="display:flex; width:100%; min-height:540px;" class="fadeon">
        <div class="section-first-img">
          <div style="background-color:transparent;"></div>
          <img
            src="{{ preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $heroPosts[0]['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '') }}"
            alt="{{ $heroPosts[0]['title']['rendered'] }}"
            onerror="this.onerror=null; this.src='{{ $heroPosts[0]['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/500x300?text=No+Image' }}';">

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
    <div id="hero-posts-container" style="display:none !important;">
      @foreach($heroPosts as $post)
        <div class="hero-post">
          <div class="section-first-img">
            <div style="background-color:transparent;"></div>
            <img
              src="{{ preg_replace('/\.(png|jpg|jpeg|avif)$/i', '.webp', $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '') }}"
              alt="{{ $post['title']['rendered'] }}"
              onerror="this.onerror=null; this.src='{{ $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/500x300?text=No+Image' }}';">


          </div>

          <div class="text-whites section-first-details p-4">
            @foreach($post['class_list'] as $cls)
              @if(str_starts_with($cls, 'category-'))
                <a href="/blog-category/{{ str_replace('category-', '', $cls) }}"
                  class="text-white text-decoration-none hero-category-button">
                  {{ ucwords(str_replace('-', ' ', str_replace('category-', '', $cls))) }}
                </a>
              @endif
            @endforeach

            <h1 class="fw-bold">
              <a href="/blog/{{ $post['slug'] }}" class="hero-title-dir">
                {{ str_replace('[TRU_current_year]', date('Y'), $post['title']['rendered']) }}</a>
            </h1>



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
                  <img
                    src="{{ preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? '') }}"
                    class="card-img-top"
                    alt="{{ str_replace('[TRU_current_year]', date('Y'), $post['title']['rendered']) }}"
                    onerror="this.onerror=null; this.src='{{ $post['_embedded']['wp:featuredmedia'][0]['source_url'] ?? 'https://via.placeholder.com/700x400?text=No+Image' }}';">

                  <div class="card-body">
                    <h6 class="mb-2">
                      @foreach($post['class_list'] as $cls)
                        @if(str_starts_with($cls, 'category-'))
                          <a href="/blog-category/{{ str_replace('category-', '', $cls) }}" class="text-decoration-none">
                            <small
                              style="font-size:12px;">{{ ucwords(str_replace('-', ' ', str_replace('category-', '', $cls))) }}</small>
                          </a>
                        @endif
                      @endforeach
                    </h6>
                    <h5 class="card-title fw-bold">
                      <a
                        href="/blog/{{ $post['slug'] }}">{{ str_replace('[TRU_current_year]', date('Y'), $post['title']['rendered']) }}</a>
                    </h5>
                    <p class="text-muted small mb-0"><b>{{ $post['_embedded']['author'][0]['name'] ?? 'Unknown' }}</b>
                      &nbsp; | &nbsp; {{ date('M d, Y', strtotime($post['date'])) }}</p>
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
      <div class="section-3-trending-wrap" id="section-3-trending-wrap">
        <div class="section-3-trending-wrap-articles">
          <h2 class="fw-bold section-2-trending-topic">Trending Topics</h2>
          <div class="more-articles" id="moreArticlesContainer">
            @if(isset($morePosts) && count($morePosts))
              @foreach($morePosts as $index => $post)
                @if($index === 4)
                  <div class="col-md-6 card-article">
                    <!-- <div class="card-dan border-0 text-center p-3 position-relative"
                      style="background:#f8f9fa; border:1px dashed #ccc; border-radius:8px;">
                      <button class="btn-close position-absolute" style="top:8px; right:10px; opacity:0.6;"
                        aria-label="Close"></button>
                      <h6 class="mt-2">Sponsored Ad</h6>
                      <div>
                        <img
                          src="https://blog-cdn.quarkly.io/2023/02/Hostinger-Review-One-of-the-cheapest-hosting-providers.png"
                          alt="Ad Banner" class="img-fluid rounded mt-2" style="object-fit:cover;">
                      </div>
                      <div class="text-center mt-2">
                        <a href="#" class="text-muted small report-link" style="font-size:12px; text-decoration:none;">Report
                          this ad</a>
                      </div>
                    </div> -->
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
              @for($i = 0; $i < 10; $i++)
                <div class="col-md-6 card-article">
                  <div class="card-dan border-0">
                    <div style="display:flex; flex-direction:row-reverse; gap:10px;">
                      <div style="width:40%">
                        <div class="skeleton-image" style="height:100%;"></div>
                      </div>
                      <div style="width:60%">
                        <small class="text-muted">
                          <div class="skeleton-line short"></div>
                        </small>
                        <h5 class="section-3-h1-title">
                          <div class="skeleton-line long"></div>
                          <div class="skeleton-line long"></div>
                        </h5>
                        <div><small class="text-secondary">
                            <div class="skeleton-line short"></div>
                          </small></div>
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
        <div class="section-3-trending-wrap-ads" id="ad-container">
          <!-- <div class="follow-section">
            <h6 class="h677">Follow TED</h6>
            <div class="follow-icons">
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
              <img src="https://www.hostinger.com/blog/wp-content/uploads/sites/4/2025/06/Blog-cover-1024x576.png"
                alt="Fake Ad">
              <h5>WE PROTECT FUTURE DATA</h5>
              <p>Prevent breaches. Safeguard innovation.</p>
              <button class="btn btn-light btn-sm">Learn More</button>
            </div>
          </div>
          <div class="follow-section">
            <div class="followad-sline"></div>
            <div class="h677">Subscribe to the TED Talks Daily newsletter.</div>
            <button style="margin-top:30px; margin-left:15px;">Sign Up</button>
          </div> -->
        </div>
      </div>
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
      </div>
    </div>
  </section>


  @include('components.blog.script.blog-subpage-animations')
  @include('components.blog.script.seo.blog-subpage-seo')



@endsection