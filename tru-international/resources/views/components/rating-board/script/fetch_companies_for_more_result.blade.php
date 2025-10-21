<script defer>
document.addEventListener('DOMContentLoaded', async function () {
    const companyDiv = document.querySelector('.rating-second-section-first-div');
    const searchInput = document.getElementById('search-company-value');

    // ✅ Utility: Get query parameter from URL
    function getQueryParam(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name) || '';
    }

    // ✅ Set input value from URL query if present
    const initialQuery = getQueryParam('query');
    if (searchInput) {
        searchInput.value = initialQuery;
    }

    function getRatingColor(rating) {
        const value = parseFloat(rating);
        if (isNaN(value) || value <= 0) return '#CCCCCC'; // N/A or 0
        if (value >= 9) return '#08C165';
        if (value >= 7) return '#7FE100';
        if (value >= 5) return '#D9E600';
        if (value >= 3) return '#F3A600';
        if (value >= 1) return '#D12020';
        return '#CCCCCC';
    }

    function fmt(val) {
        const num = parseFloat(val);
        return !isNaN(num) && num > 0 ? num.toFixed(2) : 'N/A';
    }

    // ✅ Fetch companies with optional query
    async function fetchCompanies(query = '') {
        console.log("worked");
        try {
            let url = '/get-all-company?';
            if (query) url += `?query=${encodeURIComponent(query)}`;
            const response = await fetch(url);
            const data = await response.json();
            renderCompanies(data);
        } catch (err) {
            console.error('Error fetching companies:', err);
        }
    }

    // ✅ Render company list
    function renderCompanies(data) {
        companyDiv.innerHTML = '';

        data.items.forEach(company => {
            const details = company.details || {};
            const cor = parseFloat(company.overall_score) || 0;
            const mcr = parseFloat(details.company_mcr_rating) || 0;
            const truRating = ((cor + mcr) / 2).toFixed(2);

            const truColor = getRatingColor(truRating);
            const corColor = getRatingColor(cor);
            const mcrColor = getRatingColor(mcr);

            const countriesHTML = (details.countries || [])
                .map(c => `
                <div class="d-flex gap-2" style="background:#FAFAFA;padding:6px;border: 1px solid #131313;color: #131313;font-size: 12px;font-weight:700;border-radius:4px;">
                    <img class="my-auto" src="${c.flag || `https://flagcdn.com/w40/${c.country_code}.png`}" width="16" height="12" alt="${c.name} flag">
                    ${c.name}
                </div>
            `).join('');

            const regulatoryHTML = (details.regulatory_reputation || [])
                .map(r => `
                <div style="padding:6px;border: 1px solid #1681C2;color: #1681C2;font-size: 12px;font-weight:700;border-radius:999px;">
                    ${r.name}
                </div>
            `).join('');

            const overviewText = details.overview || 'No overview provided.';
            const textLength = overviewText.length;
            const showButton = textLength > 180;

            const companyHTML = `
            <div class="rating-second-section-third-content-search-item w-100 row col-12 my-3" style="padding: 0px;">
                <!-- Header & Logo -->
                <div class="rating-second-section-third-content-search-item-header-wrap-2">
                    <div class="col-8 rating-second-section-third-content-search-item-header" style="padding: 24px;">
                        <div class="d-flex gap-2 my-auto">
                            <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex">
                                <img src="${details.image ? `http://192.168.202.86:8001${details.image}` : '/placeholder.png'}" 
                                    class="w-100 my-auto" alt="${company.company_name} logo">
                            </div>
                            <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                <div class="rating-second-section-third-content-search-item-Name">${details.name || company.company_name}</div>
                                <div style="font-size: 18px;">
                                    ${company.company_website
                                        ?.replace(/^https?:\/\//, 'www.')
                                        .replace(/\/$/, '') || ''}
                                </div>
                                <div class="d-flex gap-2 wrap-review-btn">
                                    <a href="/rating/${details.company_directory || company.company_directory}/review" class="leave-btn-review">Leave&nbsp;Review</a>
                                    <a href="/rating/${details.company_directory || company.company_directory}" class="read-btn-review">Read&nbsp;Review</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Ratings -->
                    <div class="col-4 rating-second-section-third-content-search-item-description-num d-flex">
                        <div class="d-flex mx-auto flex-column">
                            <div class="d-flex gap-2 mx-auto">
                               
    <svg width="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="${truColor}"></path>
                                </svg>


                                <h3 class="text-center" style="font-size: 36px;font-weight:700;">${truRating}</h3>
                            </div>
                            <h2 class="text-center" style="font-size: 16px;font-weight: 600;margin-bottom: 12px;">TRU Rating</h2>
                        </div>
                        <div class="d-flex mx-auto m-margin-remover" style="flex-direction: column;">
                            <div class="rating-second-section-third-content-item-member-rating-wrap-con">
                                <div class="d-flex rating-second-section-third-content-item-member-rating gap-2" style="margin-bottom:6px;">
                                    <span style="font-size:24px;font-weight:700;border-radius:8px;color:${corColor};padding:3px 10px;">
                                        ${fmt(cor)}
                                    </span>
                                    <div class="my-auto ms-auto" style="width: 110px;">
                                        <div class="longtext-desc">Comprehensive Organization Rating</div>
                                    </div>
                                </div>
                                <div class="d-flex rating-second-section-third-content-item-member-rating gap-2">
                                    <span style="font-size:24px;font-weight:700;border-radius:8px;color:${mcrColor};padding:3px 10px;">
                                        ${fmt(mcr)}
                                    </span>
                                    <div class="my-auto ms-auto" style="width: 110px;">
                                        <div class="longtext-desc">Members Collective Rating</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Overview -->
                <div class="col-12 rating-second-section-third-content-search-item-description" style="padding:24px;border-top: 1px solid #E6E7E7;">
                    <h3 style="font-size: 18px;font-weight: 600;">Overview</h3>
                    <div class="overview-content" id="overviewText-${company.id}" 
                        style="display:-webkit-box; -webkit-box-orient: vertical; overflow:hidden; -webkit-line-clamp: 3;font-size:14px;margin-top: 6px;">
                        ${overviewText}
                    </div>
                    <div class="wrap-review-btn2">
                        <div class="d-flex gap-2 m-btn-wrap">
                            <a href="/rating/${details.company_directory || company.company_directory}/review" class="leave-btn-review">Leave&nbsp;Review</a>
                            <a href="/rating/${details.company_directory || company.company_directory}" class="read-btn-review">Read&nbsp;Review</a>
                        </div>
                    </div>
                    <button class="wrap-review-btn toggleOverviewBtn" data-target="overviewText-${company.id}"
                        style="font-size:14px;border:none;background:none;color:#1681C2;font-weight:600;padding:4px 0;cursor:pointer;display:${showButton ? 'inline' : 'none'};">
                        Show more
                    </button>
                </div>
            </div>
            `;
            companyDiv.insertAdjacentHTML('beforeend', companyHTML);
        });

        // Toggle overview
        document.querySelectorAll('.toggleOverviewBtn').forEach(btn => {
            btn.addEventListener('click', function () {
                const target = document.getElementById(this.dataset.target);
                if (target.style['-webkit-line-clamp']) {
                    target.style['-webkit-line-clamp'] = '';
                    target.style.overflow = 'visible';
                    this.textContent = 'Show less';
                } else {
                    target.style['-webkit-line-clamp'] = '3';
                    target.style.overflow = 'hidden';
                    this.textContent = 'Show more';
                }
            });
        });
    }

    // ✅ Initial fetch from URL query
    fetchCompanies(initialQuery);

    // ✅ Fetch on input change
    // if (searchInput) {
    //     searchInput.addEventListener('input', (e) => {
    //         fetchCompanies(e.target.value);
    //     });
    // }

    document.body.style.display = 'block';
});
</script>





      