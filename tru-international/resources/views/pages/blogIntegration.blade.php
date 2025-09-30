@extends('header.subpage')

@section('additional-head-content')
    <!-- @include('pages.components.pages.review_companies_css') -->
@endsection

@section('content')
<section class="blog-container">
<div class="home-page container py-5">

    <!-- Loading -->
    <div id="loading" class="text-center my-5">Loading...</div>

    <!-- Carousel wrapper -->
    <div id="carouselContainer" style="display: none;">
        <div id="postsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner" id="carousel-inner">
                <!-- Slides will be inserted here -->
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#postsCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#postsCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Pagination Buttons -->
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button id="prevBtn" class="btn btn-outline-secondary">Prev Page</button>
            <button id="nextBtn" class="btn btn-outline-secondary">Next Page</button>
        </div>
    </div>
</div>
 </section>
<script>
const postsContainer = document.getElementById('carousel-inner');
const loadingEl = document.getElementById('loading');
const carouselEl = document.getElementById('carouselContainer');
const prevBtn = document.getElementById('prevBtn');
const nextBtn = document.getElementById('nextBtn');

let currentPage = 1;
const perPage = 5;
let totalPages = 1;

async function fetchPosts(page = 1) {
    loadingEl.style.display = 'block';
    postsContainer.innerHTML = '';
    carouselEl.style.display = 'none';

    try {
        const url = `https://blog.tradersunited.org/wp-json/wp/v2/posts?per_page=${perPage}&page=${page}&_embed=true&_fields=id,date,date_gmt,guid,modified,modified_gmt,slug,status,type,link,title,excerpt,author,featured_media,comment_status,ping_status,sticky,template,format,meta,categories,tags,class_list,_links,_embedded`;
        const response = await fetch(url);
        const data = await response.json();

        totalPages = parseInt(response.headers.get('x-wp-totalpages'));
        currentPage = page;

        // Build HTML all at once
        let html = '';

        data.forEach((post, index) => {
            const isActive = index === 0 ? 'active' : '';
            const featuredImg = post._embedded?.['wp:featuredmedia']?.[0]?.source_url
                ? `<img src="${post._embedded['wp:featuredmedia'][0].source_url}" class="d-block w-100" alt="Post Image">`
                : '<div class="bg-secondary text-white text-center py-5">No Image</div>';

            const authorName = post._embedded?.author?.[0]?.name || 'Unknown';
            const dateStr = new Date(post.date).toLocaleDateString(undefined, { year:'numeric', month:'long', day:'numeric' });

            html += `
                <div class="carousel-item ${isActive}">
                    ${featuredImg}
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                        <h5><a href="${post.link}" target="_blank" class="text-white text-decoration-none">${post.title.rendered}</a></h5>
                        <small>${dateStr} by ${authorName}</small>
                        <div class="mt-2 text-white">${post.excerpt.rendered}</div>
                    </div>
                </div>
            `;
        });

        postsContainer.innerHTML = html;

        prevBtn.disabled = currentPage <= 1;
        nextBtn.disabled = currentPage >= totalPages;

        carouselEl.style.display = 'block';

    } catch (err) {
        console.error('Error fetching posts:', err);
        postsContainer.innerHTML = `<div class="text-danger text-center">Failed to load posts.</div>`;
    } finally {
        loadingEl.style.display = 'none';
    }
}


prevBtn.addEventListener('click', () => {
    if (currentPage > 1) fetchPosts(currentPage - 1);
});

nextBtn.addEventListener('click', () => {
    if (currentPage < totalPages) fetchPosts(currentPage + 1);
});

// Initial Load
fetchPosts();
</script>

<style scoped>
.home-page {
    background-color: #fff;
}
.carousel-caption {
    bottom: 20px;
}
.blog-container{
  width: 100%;
  background-color:#fff;
}
</style>
@endsection
