@extends('header.subpage')
@section('title', $title)
@section('content')
    @include('pages.components.pages.blog_article_css')
    @include('pages.components.pages.tradegeek.lesson')
    <section id="el-second-section" class="el-second-section" style="background-color:#fff;">
        <div class="el-second-section-container w-100 mx-auto">
            <div class="el-second-section-first-div w-100 mx-auto row"
                style="display:flex;justify-content: center; margin-top:120px; gap:8px;">

                <!-- Sidebar: Table of Contents -->
                <div class="highlight-div d-none d-md-block col-4 col-lg-3" style="max-width:231px;font-size:14px;">
                    <div class="highlight-div-content px q-3">
                        <h3 class="highlight-div-title-text" style="color:#0693e3;">Table of Contents</h3>
                        <div class="highlight-div-lesson-content" id="lesson-toc">
                        </div>
                    </div>
                </div>

                <!-- Main Article Content -->
                <div class="col-12 col-md-7 main-article-content-container" style="max-width:660px;">
                    <div class=" mt-4" style="padding-left:12px;">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/blog" class="blogback">Blog </a></li>

                                @if(!empty($blogBack))
                                    <li class="breadcrumb-item">
                                        <a href="/blog-category/{{ $blogBack['categorySlug'] }}" class="blogback">
                                            {{ $blogBack['categoryName'] }}
                                        </a>
                                    </li>
                                @endif
                                <li class="breadcrumb-item active" aria-current="page">
                                    <span id="content-div22" class="content-div22">
                                        {{ \Illuminate\Support\Str::limit($title, 20, '...') }}
                                    </span>
                                </li>
                            </ol>
                        </nav>


                    </div>
                    <div id="content-div" class="content-div">
                        @if($featuredImage)
                          <img 
                            src="{{ preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $featuredImage) }}" 
                            class="img-fluid mb-3" 
                            alt="{{ $title }}"
                            onerror="this.onerror=null; this.src='{{ $featuredImage }}';">

                        @endif

                        <h1 class="fw-bold mb-2">{{ $title }}</h1>
                        <p class="text-muted mb-3">By {{ $author }} | Published on {{ $date }}</p>

                        {{-- Main content before FAQ --}}
                        <div id="post-content" class="article-content">
                            {!! $content !!}
                        </div>
                        </strong>
                        {{-- Continue content after FAQ --}}
                        @if(!empty($continueContent22))
                            <div id="continue-content" class="article-content mt-4">
                                {!! $continueContent22 !!}
                            </div>
                        @endif
                        @if(!empty($faqContent22))
                            <div class="faq-wrapper-article">
                                <h2 class="faq-wrapper-article-header">
                                    You may also be asking…
                                </h2>
                                <div class="ct-section-first-div">
                                    <div class="accordion accordion-flush mx-auto p-3" id="accordionFlushExample">

                                        @foreach($faqContent22 as $index => $faq)
                                            <div class="accordion-item" data-aos="fade-right" data-aos-duration="1000">
                                                <h3 id="faq-question-{{ $index }}" class="accordion-header">
                                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-{{ $index }}" aria-expanded="true"
                                                        aria-controls="flush-{{ $index }}">

                                                        <div class="faq-send">
                                                            <div class="faq-name">
                                                                {{ $faq['location'] ?? '' }}
                                                            </div>
                                                            <div class="faq-comment">
                                                                {{ $faq['question'] }}
                                                            </div>
                                                        </div>
                                                    </button>
                                                </h3>

                                                <div id="flush-{{ $index }}" class="accordion-collapse collapse show">
                                                    <!-- added 'show' -->
                                                    <div class="accordion-body d-flex justify-content-end">
                                                        <div class="faq-response faq-response-lg">
                                                            <div class="faq-response-name">
                                                                <span>TradersUnited</span>
                                                            </div>
                                                            <div class="faq-respponse-comment">
                                                                {!! $faq['answer'] !!}
                                                            </div>
                                                        </div>
                                                        <img alt="Decoration Images" loading="lazy" decoding="async" width="60"
                                                            height="60" class="faq-response-img"
                                                            src="https://promo.tradersunited.org/assets/dispute_images/fifth-section/logo.webp?v=5.0.0">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            </div>
                        @endif


                    </div>

                </div>

                <!-- Right Sidebar: Latest Articles -->
                <div class="col-12 col-md-3 latest-article-wrap" style="position: relative">
                    <div class="w-100 right-div">
                        <div class="w-100 right-div-content p-3">

                            <h4 class="fw-bold mb-3"
                                style="color:#e7aa2d; border-left:4px solid #e7aa2d; padding-left:10px;">
                                Latest Articles
                            </h4>

                            <div class="latest-articles" id="latest-articles">
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>


                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                                <div class="article-loader">
                                    <div class="loader-thumbnail"></div>
                                    <div class="loader-content">
                                        <div class="loader-line short"></div>
                                        <div class="loader-line"></div>
                                        <div class="loader-line long"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
 @include('components.blog.script.blog-article-dom')
    @include('components.blog.script.seo.blog-article-seo')



@endsection