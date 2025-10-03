@extends('header.subpage')

@section('additional-head-content')
  @include('pages.components.pages.blog_3_css')
@endsection

@section('content')
  <section class="blog-container " style="background-color:#000000; ">
    <div class="home-page ">
      <div class="" style=" height:80px;"></div>
      <div style="display:flex; width:100%; ">
        <!-- Left Side: Image -->
        <div class="">
          <img
            src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
            alt="TED Talk" class="img-fluid w-100 rounded shadow">
        </div>

        <!-- Right Side: Text -->
        <div class=" text-whites  p-4">
          <p class="text-uppercase small mb-1">News</p>
          <h1 class="fw-bold">Dare to discover: The talks of TED@BCG 2024</h1><br>
          <p class="fst-italic small">By Brian Greene, Maria Ladias and Oliver Friedman on Sep 20, 2024</p><br>
          <p>
            We can discover new ideas to design the world we want — if we dare to push through boundaries.
            In a day of talks and performances, 15 speakers explored precisely how we can break through entrenched
            obstacles in order to invent and innovate a bold future.
          </p>
          <div class="mt-5">
            <a href="#" class="read-more-btn">Read more</a>
          </div>
        </div>

      </div>
    </div>
  </section>
  <section style="background-color:#fff;">
    <div class="">
      <div style="height:80px;">


      </div>
      <div class="text-center my-4">
        <h2 class="fw-bold text-blue ">TRU Insights</h2>
        <p class="text-muted">Your source for what is happening in the market.</p>
      </div>
      <div class="carousel-container" style="display:flex;flex-direction: column;">

        <div class="carousel-track">
          <div class="carousel-item" style="">
            <div class="container my-5" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <img
                  src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Jubilee-Metals-Share-Price-Is-It-a-Good-Buy-Today-and-in-the-Future.webp"
                  class="card-img-top" alt="Header Image">
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">Trust and safety</h6>
                  <h5 class="card-title fw-bold">Updates to LinkedIn's Terms of Service</h5>
                  <p class="text-muted small mb-0">Blake Lawit &nbsp; | &nbsp; Sep 18, 2024</p>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item" style="">
            <div class="container my-5" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Italtile-Banner-Cover.webp"
                  class="card-img-top" alt="Header Image">
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">Trust and safety</h6>
                  <h5 class="card-title fw-bold">Updates to LinkedIn's Terms of Service</h5>
                  <p class="text-muted small mb-0">Blake Lawit &nbsp; | &nbsp; Sep 18, 2024</p>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item" style="">
            <div class="container my-5" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/NVIDIA-Stock-News.avif"
                  class="card-img-top" alt="Header Image">
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">Trust and safety</h6>
                  <h5 class="card-title fw-bold">Updates to LinkedIn's Terms of Service</h5>
                  <p class="text-muted small mb-0">Blake Lawit &nbsp; | &nbsp; Sep 18, 2024</p>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item" style="">
            <div class="container my-5" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Telkom-shares-today.webp"
                  class="card-img-top" alt="Header Image">
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">Trust and safety</h6>
                  <h5 class="card-title fw-bold">Updates to LinkedIn's Terms of Service</h5>
                  <p class="text-muted small mb-0">Blake Lawit &nbsp; | &nbsp; Sep 18, 2024</p>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item" style="">
            <div class="container my-5" style="max-width: 700px;">
              <div class="card shadow">
                <!-- Image Header -->
                <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Truworths-Share-Price.avif"
                  class="card-img-top" alt="Header Image">
                <!-- Card Body -->
                <div class="card-body">
                  <h6 class="text-primary mb-2">Trust and safety</h6>
                  <h5 class="card-title fw-bold">Updates to LinkedIn's Terms of Service</h5>
                  <p class="text-muted small mb-0">Blake Lawit &nbsp; | &nbsp; Sep 18, 2024</p>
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
  <section class="blog-container " style="background-color:#fff; ">
    <div class="home-page ">
      <div class="" style="max-width:1020px; margin-left: 100px;">
        <!-- Section Title -->
        <h2 class="fw-bold mb-4" style="color:#E6A400;">Trending Topics</h2>

        <!-- Grid Row -->
        <div class="row g-5">

          <!-- Card 1 -->
          <div class="col-md-6 card-article ">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
              <div class="line"></div>
            </div>
          </div>



          <!-- Card 1 -->
          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
              <div class="line"></div>
            </div>
          </div>



          <!-- Card 1 -->
          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
              <div class="line"></div>
            </div>
          </div>



          <!-- Card 1 -->
          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
              <div class="line"></div>
            </div>
          </div>



          <!-- Card 1 -->
          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
              <div class="line"></div>
            </div>
          </div>



          <!-- Card 1 -->
          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
            </div>
            <div class="line"></div>
          </div>

          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
            </div>
            <div class="line"></div>
          </div>
          <div class="col-md-6 card-article">
            <div class="card border-0">
              <div style=" display: flex; flex-direction: row-reverse ">
                <div style="width:40%">
                  <img
                    src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
                    class="card-img-top" alt="...">
                </div>
                <div class="" style="width:60%">
                  <div style="">
                    <small class="text-muted ">News</small>
                    <h5 class="fw-bold">
                      TED Fellows program supporting the next generation of innovators with $3M investment from Ballmer
                      program supporting the next generation of innovators with $3M investment fromprogram supporting the
                    </h5>
                    <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                  </div>
                </div>
              </div>
              <div style="">
                <p class="mt-2 text-muted">
                  At TED, we’re after big ideas and systemic change. To create the generational impact that we want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to
                  support At TED, we’re after big ideas and systemic change. To create the generational impact that we
                  want to

                  support
                </p>
              </div>
            </div>
            <div class="line"></div>
          </div>

        </div>
      </div>
      <div class="d-flex flex-column w-100 align-items-center justify-content-center mt-4">
        <div class="pagination-container">
          <div class="arrow"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
              class="bi bi-chevron-left" viewBox="0 0 16 16">
              <path fill-rule="evenodd"
                d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0" />
            </svg></div>
          <div class="page-number active">1</div>
          <div class="page-number">2</div>
          <div class="page-number">3</div>
          <div class="page-number">4</div>
          <div class="page-number">5</div>
          <div class="page-number">. . .</div>

          <div class="page-number">100</div>
          <div class="arrow">

            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-chevron-right"
              viewBox="0 0 16 16">
              <path fill-rule="evenodd"
                d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708" />
            </svg>
          </div>
        </div>
        <div class="w-20">
          <button class="view-all-btn">View all</button>
        </div>
      </div>
    </div>
  </section>



  <section class="blog-container pt-3 " style="background-color:#fff; ">
    <div class="sectiion-fourth-home-page">
      <div class="section-fourth">
        <div class="hl-section">
          <div class="hl-text-content">
            <div class="hl-highlight">Learning is Earning</div>
            <div class="hl-title">The ultimate guide to holiday campaign planning</div>
            <div class="hl-description">
              Looking forward to the holiday season? We are too! And now is the perfect time to get started on holiday
              prep for your small business.
              Not sure where to start on your planning? No worries, we’re here to help you kick off your holiday prep the
              right way. From planning your social content calendars to [...]
            </div>
            <button class="hl-btn-learn">Learn More</button>
          </div>

          <div class="hl-image-content">
            <img
              src="https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg"
              alt="Holiday Planning">

          </div>
        </div>
      </div>
    </div>
  </section>



  <section class="blog-container pt-3 " style="background-color:#fff; ">
    <div class="sectiion-fourth-home-page">

      <div class="section-fifth">
        <h2 class="title">TRU Organization News</h2>
        <div class="news-container">

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Truworths-Share-Price.avif"
                alt="Terms of Service Update" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Updates to LinkedIn's Terms of Service</div>
            <div class="news-meta">Blake Lawit | Sep 18, 2024</div>
          </div>

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Truworths-Share-Price.avif"
                alt="Responsible AI Principles" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Sharing LinkedIn’s Responsible AI Principles</div>
            <div class="news-meta">Blake Lawit | Feb 22, 2023</div>
          </div>

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Truworths-Share-Price.avif"
                alt="Court Ruling Win" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Major win for our members in court ruling against personal dat...</div>
            <div class="news-meta">Sarah Wight | Nov 4, 2022</div>
          </div>

        </div>

        <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
          <button class="view-all-btn">View all</button>
        </div>
      </div>

    </div>
  </section>
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const track = document.querySelector(".carousel-track");
      const prevBtn = document.querySelector(".carousel-btn.prev");
      const nextBtn = document.querySelector(".carousel-btn.next");

      const baseItems = Array.from(track.children);
      const visibleItems = 3;
      let index = 0;
      let totalItems = baseItems.length;

      const itemWidth = baseItems[0].offsetWidth;

      // function updateCarousel() {
      //   track.style.transition = "transform 0.6s ease";
      //   track.style.transform = `translateX(-${index * itemWidth}px)`;
      // }
      //no-active

      function updateCarousel() {
        track.style.transition = "transform 0.6s ease";
        track.style.transform = `translateX(-${index * itemWidth}px)`;

        // Remove existing active classes
        Array.from(track.children).forEach(item => item.classList.remove("active"));

        // Hanapin yung center index
        const centerIndex = index + Math.floor(visibleItems / 2);

        // Lagyan ng active yung nasa gitna
        if (track.children[centerIndex]) {
          track.children[centerIndex].classList.add("active");
        }
      }
      //width active

      function nextSlide() {
        index++;

        if (index > totalItems - visibleItems) {
          appendCycle();
        }
        updateCarousel();
      }

      function prevSlide() {
        if (index > 0) {
          index--;
          updateCarousel();
        }

      }

      function appendCycle() {
        baseItems.forEach(item => {
          const clone = item.cloneNode(true);
          track.appendChild(clone);
        });
        totalItems += baseItems.length;
      }

      let autoPlay = setInterval(nextSlide, 5000);
      function resetAutoplay() {
        clearInterval(autoPlay);
        autoPlay = setInterval(nextSlide, 5000);
      }


      nextBtn.addEventListener("click", () => {
        nextSlide();
        resetAutoplay();
      });
      prevBtn.addEventListener("click", () => {
        prevSlide();
        resetAutoplay();
      });


      let startX = 0;
      track.addEventListener("touchstart", e => startX = e.touches[0].clientX);
      track.addEventListener("touchend", e => {
        let endX = e.changedTouches[0].clientX;
        if (startX - endX > 50) {
          nextSlide();
          resetAutoplay();
        } else if (endX - startX > 50) {
          prevSlide();
          resetAutoplay();
        }
      });

      updateCarousel();
    });
  </script>


@endsection