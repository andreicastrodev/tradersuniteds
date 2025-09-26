@extends('header.subpage')
@section('additional-head-content')
    @include('pages.components.pages.review_companies_css')

@endsection
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/fuse.js@6.6.2"></script>

    <div class="main">
        <section id="review-landing-section" class="review-landing-section">
            <div class="review-landing-section-container row mx-auto">
                <div class="review-landing-section-first-div row">
                    <div class="review-landing-section-first-content  d-flex justify-content-center ">
                            <div class="review-landing-section-first-content-sub-description my-3 text-center"style=" gap:20px;">
                               <!-- <div> Have an experience to share? </div> <div> <a href="">Write a review now</a> </div> -->
                                <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex " >
                                     
                                            <img width="120" src="https://consumersiteimages.trustpilot.net/business-units/60d34823b6c75b0001a37a44-198x149-1x.jpg">
                                            
                                       
                                        </div>
                                <h3 class="review-landing-section-first-content-title my-3 text-center">
                               Ava Trade
                            </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
<section style="background-color:#fff; width:100%;">

<div class="w-100 pb-10" style="padding-bottom:50px">
    <div class=" p-4 mx-auto" style="max-width: 700px;">
      <h5 class="text-center">How would you rate your experience with this company?</h5>
      
      <!-- Star Rating -->
      <div class="text-center mb-3">
        <span class="star-rating" data-value="1">&#9733;</span>
        <span class="star-rating" data-value="2">&#9733;</span>
        <span class="star-rating" data-value="3">&#9733;</span>
        <span class="star-rating" data-value="4">&#9733;</span>
        <span class="star-rating" data-value="5">&#9733;</span>
      </div>
      <style>
      </style>
      <!-- Textarea -->
      <div class="mb-3">
        <label class="form-label">Share more details about your experience</label>
        <textarea class="form-control" rows="4"></textarea>
      </div>
      
      <!-- Title -->
      <div class="mb-3">
        <label class="form-label">Provide a title that summarizes your review</label>
        <input type="text" class="form-control">
      </div>
      
      <!-- Ongoing -->
      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="ongoing">
        <label class="form-check-label" for="ongoing">Is this experience ongoing?</label>
      </div>
      
      <!-- Dates -->
      <div class="row mb-3">
        <div class="col">
          <label class="form-label">Experience Start Date</label>
          <input type="date" class="form-control">
        </div>
        <div class="col">
          <label class="form-label">Experience End Date</label>
          <input type="date" class="form-control">
        </div>
      </div>
      
      <!-- Checkboxes -->
      <div class="form-check mb-2">
        <input type="checkbox" class="form-check-input" id="dispute" checked>
        <label class="form-check-label" for="dispute">File a Dispute together with this review</label>
      </div>
      <div class="form-check mb-2">
        <input type="checkbox" class="form-check-input" id="anonymous">
        <label class="form-check-label" for="anonymous">Keep your identity anonymous publicly</label>
      </div>
      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="agree">
        <label class="form-check-label" for="agree">
          By submitting this review, you agree to our <a href="#" class=" text-decoration-underline" style="color: #007bff;">Privacy Policy and Terms of Use</a>.
        </label>
      </div>
      
      <!-- Submit -->
      <div class=" d-flex justify-content-center ">
        <div class="review-submit-btn d-flex justify-content-center">Submit</div>
      </div>
    </div>
  </div>

</section>
    <section id="review-third-section" class="review-third-section">
        
    </section>


    <div class="modal fade" id="AddCompany_modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="staticBackdropLabel">Add a Company</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <div class="input-form m-3">
                            <!-- <label for="company_website" class="modal-Input-title mb-2">Can't find a company?
                                        It might not be listed on Rating Board yet. Add it and be the first to write a review.</label> -->
                            <input type="text" class="modal-Input" id="company_website" name="company_website"
                                placeholder="Enter website URL">
                            <div class="invalid-feedback" id="company_website_error">
                                Enter a valid URL
                            </div>
                        </div>

                        <div class="input-form mt-3 d-flex">
                            <div class="mx-auto review-third-section-first-content-btn-modal" onclick="submit_company()">
                                Sumbit</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

  <script>
    const stars = document.querySelectorAll('.star-rating');
    stars.forEach(star => {
      star.addEventListener('click', () => {
        stars.forEach(s => s.classList.remove('activexx'));
        star.classList.add('activexx');
        let val = star.getAttribute('data-value');
        for (let i = 0; i < val; i++) {
          stars[i].classList.add('activexx');
        }
      });
    });
  </script>

@endsection