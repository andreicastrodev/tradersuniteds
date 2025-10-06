@extends('header.subpage')

@section('additional-head-content')
  @include('pages.components.pages.blog_3_css')
  
@endsection

@section('content')
 <!-- <link rel="stylesheet" href="{{ asset ('assets/css/blog/pagination.css') }}"> -->
  <section class="blog-container  " style="background-color:#000000; ">
    <div class="home-page ">
      <!-- <div class="" style=" height:80px;"></div> -->
      <div style="display:flex; width:100%; " class="fadeon">
        <!-- add class to fadeof to start fade and make it on kapag may bago ng data and off ulet to  pag timeout -->
        <!-- Left Side: Image -->
        <div class="section-first-img">
          <div style="background-color:transparent;"> </div>
          <img src="" alt="TED Talk" class="">
        </div>

        <!-- Right Side: Text -->
        <div class=" text-whites section-first-details  p-4">
          <p class="text-uppercase small mb-1"></p>
          <h1 class="fw-bold"></h1><br>
          <p class="fst-italic small"></p><br>
          <p>

          </p>
          <div class="mt-5">

          </div>
        </div>

      </div>
    </div>
  </section>
  <section style="background-color:#fff;">
    <div class="">
      <div style="height:50px;">


      </div>
      <div class="text-center">
        <h1 class="fw-bold text-blue ">TRU Insights</h1>
        <p class="text-muted m44">Your source for what is happening in the market.</p>
      </div>
      <div class="carousel-container" style="display:flex;flex-direction: column;">

        <div class="carousel-track">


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
  <section class="blog-container  " style="background-color:#fff; ">
    <div class="home-page ">
      <!-- <div class="" style="max-width:1020px; margin-left: 100px;"> -->
 
      <div class="" style="display:flex; flex-direction:row;     padding-left: 140px;">
        <!-- Section Title -->


        <!-- Grid Row -->

        <div class="row g-5" style=" width:70%;">
     <h2 class="fw-bold" style="color:#E6A400;">Trending Topics</h2>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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
                      program ...
                    </h5>
                    <div class="" style=" margin-bottom: 20px;">
                      <small class="text-secondary">By TED Staff on Sep 19, 2024</small>
                    </div>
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

        <div style=" width:30%; height: 30px;">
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
          <div style="display:flex; width: 100%; justify-content: center; align-items:center; color:#a4a4a4ff;">
            Advertisment</div>
          <div class="fake-ad">
            <div class="fake-ad-header">2025 Insight Matrix™</div>
            <div class="fake-ad-body">
              <div class="ad-badge">Ad</div>
              <img src="https://linkdood.com/wp-content/uploads/2024/11/cybercriminals-run-server-exploits-768x432.jpg"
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



        <nav aria-label="..." class="pagination-div">
          <ul class="pagination mx-auto">
            <li class="page-item disabled">
              <a class="page-link prevBtn">
               Prev
              </a>
            </li>
            <li class="page-item active"><a class="page-link">1</a></li>
            <li class="page-item"><a class="page-link">2</a></li>
            <li class="page-item"><a class="page-link">3</a></li>
            <li class="page-item"><a class="page-link">4</a></li>
            <li class="page-item"><a class="page-link">5</a></li>

            <li class="page-item">
              <a class="page-link nextBtn">
                Next
              </a>
            </li>
            
          </ul>
        </nav>
 <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
          <button class="view-all-btn">View all</button>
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



  <section class="blog-container  blog-container -last pt-3 blog-container-last " style="background-color:#fff; ">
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
            <div class="news-meta"><span class="h773b">Blake Lawit</span> | Sep 18, 2024</div>
          </div>

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Truworths-Share-Price.avif"
                alt="Responsible AI Principles" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Sharing LinkedIn’s Responsible AI Principles</div>
            <div class="news-meta"><span class="h773b">Blake Lawit</span> | Sep 18, 2024</div>
          </div>

          <div class="news-card">
            <div class="news-image">
              <img src="https://blog.tradersunited.org/wp-content/uploads/2025/09/Truworths-Share-Price.avif"
                alt="Court Ruling Win" />
            </div>
            <div class="category">Trust and safety</div>
            <div class="news-title">Major win for our members in court ruling against personal dat...</div>
            <div class="news-meta"><span class="h773b">Blake Lawit</span> | Sep 18, 2024</div>
          </div>

        </div>

        <div class="d-flex justify-center w-100 align-items-center" style="justify-content: center">
          <button class="view-all-btn">View all</button>
        </div>
      </div>

    </div>
  </section>
  <script>
    document.addEventListener("DOMContentLoaded", async () => {
      const blogContainer = document.querySelector(".fadeon");
      const track = document.querySelector(".carousel-track");
      const prevBtn = document.querySelector(".carousel-btn.prev");
      const nextBtn = document.querySelector(".carousel-btn.next");

      // ====== HERO SECTION (3 featured posts) ======
      const heroUrl = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=3&page=1&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;
      const heroResponse = await fetch(heroUrl);
      const heroPosts = await heroResponse.json();

      // Kunin lahat ng featured post IDs (para ma-exclude)
      const featuredPostIds = heroPosts.map(post => post.id);

      // ====== RECENT ARTICLES (exclude featured) ======
      const url2 = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=7&exclude=${featuredPostIds.join(',')}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;

      let posts = [];       // Hero posts
      let recentPosts = []; // Carousel posts
      let currentIndex = 0;

      function renderPost(post) {
        const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
        const excerpt = post.excerpt.rendered;
        const link = post.link;
        const slug = post.slug;
        const date = new Date(post.date).toLocaleDateString("en-US", {
          year: "numeric", month: "short", day: "numeric"
        });

        const author = post._embedded.author?.[0]?.name ?? "Unknown";
        const image = post._embedded["wp:featuredmedia"]?.[0]?.source_url ?? "https://via.placeholder.com/500x300?text=No+Image";

        return `
          <div class="section-first-img" >
           <div style="background-color:transparent;"></div>
            <img  src="${image}" alt="${title}" />
          </div>
          <div class="text-whites section-first-details p-4">

            <p class="text-uppercase small" style="margin-top:70px">News</p>
            <h1 class="fw-bold">${title}</h1><br>
            <p class="fst-italic small">By ${author} on ${date}</p><br>
            <p>${excerpt}</p>
            <div class="mt-5">
              <a href="/blog/${slug}" class="read-more-btn" target="_blank">Read more</a>
            </div>
          </div>
        `;
      }

      async function loadHeroPosts() {
        try {
          const response = await fetch(heroUrl);
          posts = await response.json();

          if (posts.length) {
            showPost(currentIndex);
            setInterval(() => {
              currentIndex = (currentIndex + 1) % posts.length;
              showPost(currentIndex);
            }, 7000);
          }
        } catch (err) {
          console.error("Error loading Hero posts:", err);
          blogContainer.innerHTML = "<p style='color:white;'>Failed to load latest news.</p>";
        }
      }

      function showPost(index) {
        blogContainer.classList.remove("fadeon");
        blogContainer.classList.add("fadeof");
        setTimeout(() => {
          blogContainer.innerHTML = renderPost(posts[index]);
          blogContainer.classList.remove("fadeof");
          blogContainer.classList.add("fadeon");
        }, 500);
      }

      // ===== RECENT POSTS CAROUSEL =====
      async function loadRecentPosts() {
        try {
          const response = await fetch(url2);
          recentPosts = await response.json();
          renderCarouselItems(recentPosts);
        } catch (err) {
          console.error("Error loading recent posts:", err);
        }
      }

      function renderCarouselItems(items) {
        track.innerHTML = "";
        items.forEach(post => {
          const image = post._embedded?.["wp:featuredmedia"]?.[0]?.source_url || "https://via.placeholder.com/700x400?text=No+Image";
          const title = post.title.rendered.replace("[TRU_current_year]", new Date().getFullYear());
          const slug = post.slug;
          const date = new Date(post.date).toLocaleDateString("en-US", {
            year: "numeric", month: "short", day: "numeric"
          });
          const author = post._embedded?.author?.[0]?.name ?? "Unknown";

          const itemDiv = document.createElement("div");
          itemDiv.classList.add("carousel-item");
          itemDiv.innerHTML = `
          <div class="container my-5" style="max-width: 700px;">
            <div class="card shadow">
              <img src="${image}" class="card-img-top" alt="${title}">
              <div class="card-body">
                <h6 class="text-primary-category mb-2">Trust and safety</h6>
                <h5 class="card-title fw-bold">
                  <a href="/blog/${slug}" target="_blank">${title}</a>
                </h5>
                <p class="text-muted small mb-0 paragraph-carousel-card"><b>${author} </b>&nbsp; | &nbsp; ${date}</p>
              </div>
            </div>
          </div>`;
          track.appendChild(itemDiv);
        });

        initializeInfiniteCarousel();
      }

      // ===== INFINITE CAROUSEL LOGIC =====
      function initializeInfiniteCarousel() {
        const baseItems = Array.from(track.children);
        const visibleItems = 3;
        let index = 0;
        let totalItems = baseItems.length;
        const itemWidth = baseItems[0].offsetWidth;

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

        // Auto-play
        let autoPlay = setInterval(nextSlide, 5000);
        function resetAutoplay() {
          clearInterval(autoPlay);
          autoPlay = setInterval(nextSlide, 5000);
        }

        // Buttons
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

      // ===== INITIAL LOAD =====
      await loadHeroPosts();
      await loadRecentPosts();
    });
  </script>



@endsection