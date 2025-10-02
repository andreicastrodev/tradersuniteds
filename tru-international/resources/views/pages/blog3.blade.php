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
      <!-- <div style="height:80px;"></div> -->

      <div class="carousel-container" style="display:flex;flex-direction: column;">

        <div class="carousel-track">
          <div class="carousel-item" style="background:red;">1</div>
          <div class="carousel-item" style="background:blue;">2</div>
          <div class="carousel-item" style="background:green;">3</div>
          <div class="carousel-item" style="background:orange;">4</div>
          <div class="carousel-item" style="background:purple;">5</div>
          <div class="carousel-item" style="background:pink;">6</div>
        </div>
    
          <div style="background-color:red; width:100%; display:flex;     justify-content: space-around;">  
              <button class="carousel-btn prev">&#10094;</button>
          <button class="carousel-btn next">&#10095;</button>
     
       
        </div>
      </div>
    </div>
  </section>

 <script>
document.addEventListener("DOMContentLoaded", () => {
  const track = document.querySelector(".carousel-track");
  const prevBtn = document.querySelector(".carousel-btn.prev");
  const nextBtn = document.querySelector(".carousel-btn.next");

  const baseItems = Array.from(track.children); // original 6
  const visibleItems = 3;
  let index = 0;
  let totalItems = baseItems.length;

  // width ng item (dapat flex basis: calc(100%/3) para sakto 3 items visible)
  const itemWidth = baseItems[0].offsetWidth;

  function updateCarousel() {
    track.style.transition = "transform 0.6s ease";
    track.style.transform = `translateX(-${index * itemWidth}px)`;
  }

  function nextSlide() {
    index++;
    // kapag umabot tayo malapit sa dulo, mag-append ng panibagong cycle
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
    // note: kung ayaw mo nang bumalik totally, pwede mong alisin ang prev
  }

  function appendCycle() {
    baseItems.forEach(item => {
      const clone = item.cloneNode(true);
      track.appendChild(clone);
    });
    totalItems += baseItems.length;
  }

  // autoplay
  let autoPlay = setInterval(nextSlide, 5000);
  function resetAutoplay() {
    clearInterval(autoPlay);
    autoPlay = setInterval(nextSlide, 5000);
  }

  // button controls
  nextBtn.addEventListener("click", () => {
    nextSlide();
    resetAutoplay();
  });
  prevBtn.addEventListener("click", () => {
    prevSlide();
    resetAutoplay();
  });

  // swipe support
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