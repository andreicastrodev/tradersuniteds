@extends('header.subpage')

@section('additional-head-content')
    @include('pages.components.pages.blog_3_css')
@endsection

@section('content')
<section class="blog-container">
  <div class="home-page container-fluid p-0">

      <!-- Hero Section -->
      <div class="hero-section position-relative text-white" 
           style="background: url('https://talkstar-assets.s3.amazonaws.com/production/talks/talk_138990/f0779681-9186-4ac5-94df-1d57211a3d27/NikolausSLang_2024S-stageshot.jpg') center/cover no-repeat; height: 500px;">

        <!-- Overlay -->
        <div class="overlay position-absolute top-0 start-0 w-100 h-100" 
             style="background: rgba(0,0,0,0.6);"></div>

        <!-- Content -->
        <div class="content position-absolute top-50 start-50 translate-middle text-start p-4" style="max-width: 600px;">
          <p class="text-uppercase small mb-1">News</p>
          <h1 class="fw-bold">Dare to discover: The talks of TED@BCG 2024</h1>
          <p class="fst-italic small">By Brian Greene, Maria Ladias and Oliver Friedman on Sep 20, 2024</p>
          <p>
            We can discover new ideas to design the world we want — if we dare to push through boundaries. 
            In a day of talks and performances, 15 speakers explored precisely how we can break through entrenched 
            obstacles in order to invent and innovate a bold future.
          </p>
          <a href="#" class="btn btn-light btn-sm">Read more</a>
        </div>
      </div>

      <!-- Loading -->
      <div id="loading" class="text-center my-5">Loading...</div>

  </div>
</section>
@endsection
