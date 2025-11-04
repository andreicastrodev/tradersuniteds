@extends('header.subpage')

@section('additional-head-content')
  @include('pages.components.pages.blog_3_css')

@endsection

@section('content')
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


          <div class="carousel-item" style="">
            <div class="container my-5 section-2-card-carousel" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <div class="card-img-top skeleton-image"></div>
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">
                    <div class="skeleton-line short"></div>
                  </h6>
                  <h5 class="card-title fw-bold">
                    <div class="skeleton-line long">
                  </h5>
                  <p class="text-muted small mb-0">
                  <div class="skeleton-line short"></div>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item" style="">
            <div class="container my-5 section-2-card-carousel" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <div class="card-img-top skeleton-image"></div>
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">
                    <div class="skeleton-line short"></div>
                  </h6>
                  <h5 class="card-title fw-bold">
                    <div class="skeleton-line long">
                  </h5>
                  <p class="text-muted small mb-0">
                  <div class="skeleton-line short"></div>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item" style="">
            <div class="container my-5 section-2-card-carousel" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <!-- <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Telkom-shares-today.webp"
                        class="card-img-top" alt="Header Image"> -->
                <div class="card-img-top skeleton-image"></div>
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">
                    <div class="skeleton-line short"></div>
                  </h6>
                  <h5 class="card-title fw-bold">
                    <div class="skeleton-line long">
                  </h5>
                  <p class="text-muted small mb-0">
                  <div class="skeleton-line short"></div>
                  </p>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item" style="">
            <div class="container my-5 section-2-card-carousel" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <div class="card-img-top skeleton-image"></div>
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">
                    <div class="skeleton-line short"></div>
                  </h6>
                  <h5 class="card-title fw-bold">
                    <div class="skeleton-line long">
                  </h5>
                  <p class="text-muted small mb-0">
                  <div class="skeleton-line short"></div>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="btn-next-prev-wrap">
          <button class="carousel-btn prev">&#10094;</button>
          <button class="carousel-btn next">&#10095;</button>
        </div>
      </div>
    </div>
  </section>
  <section class="blog-container  " style="background-color:#fff; ">
    <div class="home-page ">
      <!-- <div class="" style="max-width:1020px; margin-left: 100px;"> -->

      <div class="section-3-trending-wrap">
        <!-- Section Title -->


        <!-- Grid Row -->

        <div class=" g-5 section-3-trending-wrap-articles">
          <h2 class="fw-bold section-2-trending-topic">Trending Topics</h2>

          <div class="more-articles">
            <div class="col-md-6 card-article">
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

            </div>

            <div class="col-md-6 card-article">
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

            </div>

            <div class="col-md-6 card-article">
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

            </div>

            <div class="col-md-6 card-article">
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

            </div>

            <div class="col-md-6 card-article">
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

            </div>

            <div class="col-md-6 card-article">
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

            </div>
            <div class="col-md-6 card-article">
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

            </div>

            <div class="col-md-6 card-article">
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

            </div>
            <div class="col-md-6 card-article">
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

            </div>
            <div class="col-md-6 card-article">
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

            </div>


          </div>

          <nav aria-label="..." class=" m-pagination-wrap trending-pagination2"></nav>
          <div class=" m-pagination-wrap  justify-center w-100 align-items-center" style="justify-content: center">
            <a href="/blog-category"> <button class="view-all-btn">View all</button> </a>
          </div>


        </div>

        <div class="section-3-trending-wrap-ads">
          <div class="follow-section">
            <h6 class="h677">Follow TED</h6>
            <div class="follow-icons">
              <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                  class="bi bi-twitter" viewBox="0 0 16 16">
                  <path
                    d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334q.002-.211-.006-.422A6.7 6.7 0 0 0 16 3.542a6.7 6.7 0 0 1-1.889.518 3.3 3.3 0 0 0 1.447-1.817 6.5 6.5 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.32 9.32 0 0 1-6.767-3.429 3.29 3.29 0 0 0 1.018 4.382A3.3 3.3 0 0 1 .64 6.575v.045a3.29 3.29 0 0 0 2.632 3.218 3.2 3.2 0 0 1-.865.115 3 3 0 0 1-.614-.057 3.28 3.28 0 0 0 3.067 2.277A6.6 6.6 0 0 1 .78 13.58a6 6 0 0 1-.78-.045A9.34 9.34 0 0 0 5.026 15" />
                </svg></a>
              <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                  class="bi bi-facebook" viewBox="0 0 16 16">
                  <path
                    d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                </svg></a>
              <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                  class="bi bi-youtube" viewBox="0 0 16 16">
                  <path
                    d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z" />
                </svg></a>
              <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                  class="bi bi-envelope" viewBox="0 0 16 16">
                  <path
                    d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                </svg></a>
            </div>
            <div class="followad-sline"></div>
          </div>

          <!-- Fake Ad -->
          <div style="display:flex; width: 90%; justify-content: center; align-items:center; color:#a4a4a4ff;">
            Advertisment</div>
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

          <!-- Newsletter -->
          <div class="follow-section">
            <div class="followad-sline"></div>
            <div class="h677">Subscribe to the TED Talks Daily newsletter.</div>
            <button style="margin-top:30px; margin-left:15px;">Sign Up</button>
          </div>
        </div>
      </div>
      <div class="d-flex flex-column w-100 align-items-center justify-content-center mt-5 pb-5">




        <nav aria-label="..." class=" d-pagination-wrap trending-pagination1"></nav>
        <div class="d-flex d-pagination-wrap justify-center w-100 align-items-center" style="justify-content: center">
          <a href="/blog-category"> <button class="view-all-btn">View all</button> </a>
        </div>

        <!-- <div class="w-20">
                        <button class="view-all-btn">View all</button>
                      </div> -->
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