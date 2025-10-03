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
          <!-- <div class="carousel-item" style="background:blue;">2</div>
              <div class="carousel-item" style="background:green;">3</div>
              <div class="carousel-item" style="background:orange;">4</div>
              <div class="carousel-item" style="background:purple;">5</div>
              <div class="carousel-item" style="background:pink;">6</div> -->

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
          </div><div class="col-md-6 card-article">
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

      function updateCarousel() {
        track.style.transition = "transform 0.6s ease";
        track.style.transform = `translateX(-${index * itemWidth}px)`;
      }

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