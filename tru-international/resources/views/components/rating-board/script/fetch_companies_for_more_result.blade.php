<script defer>
document.addEventListener('DOMContentLoaded', async function () {
    const companyDiv = document.querySelector('.rating-second-section-first-div');
    const searchInput = document.getElementById('search-company-value');
    const paginationContainer = document.createElement('div');
    paginationContainer.className = 'd-flex flex-column align-items-center my-4';
    companyDiv.insertAdjacentElement('afterend', paginationContainer);

    let currentPage = 1;
    let perPage = parseInt(localStorage.getItem('perPage')) || 5; 
    let totalItems = 0;

    const params = new URLSearchParams(window.location.search);
    const claimed = params.get('claimed');
    const regulatoryBody = params.get('regulatory_body');
    const country = params.get('country');
    const query = params.get('query');
    const sort = params.get('sort_by');
    if (searchInput && query) searchInput.value = query;

    function getRatingColor(rating) {
        const value = parseFloat(rating);
        if (isNaN(value) || value <= 0) return '#CCCCCC';
        if (value >= 9) return '#08C165';
        if (value >= 7) return '#7FE100';
        if (value >= 5) return '#D9E600';
        if (value >= 3) return '#F3A600';
        if (value >= 1) return '#D12020';
        return '#CCCCCC';
    }

    function fmt(val) {
        const num = parseFloat(val);
        return !isNaN(num) && num > 0 ? num.toFixed(2) : '0.00';
    }
async function fetchCompanies(page = 1) {
    renderSkeletons(companyDiv, perPage);

    // Scroll sa top ng companyDiv
    companyDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });

    try {
        let url = '/get-all-company';
        const queryParams = [`page=${page}`, `per_page=${perPage}`];
        if (sort) queryParams.push(`sort_by=${encodeURIComponent(sort)}`);
        if (claimed) queryParams.push(`claimed=${encodeURIComponent(claimed)}`);
        if (regulatoryBody) queryParams.push(`regulatory_body=${encodeURIComponent(regulatoryBody)}`);
        if (country) queryParams.push(`country=${encodeURIComponent(country)}`);
        if (query) queryParams.push(`query=${encodeURIComponent(query)}`);
        url += `?${queryParams.join('&')}`;

        const response = await fetch(url);
        const data = await response.json();
        totalItems = data.total || data.items.length || 0;
        renderCompanies(data.items || []);
        renderPagination(totalItems, page);
    } catch (err) {
        console.error('Error fetching companies:', err);
    }
}

    function renderPagination(total, page) {
        const totalPages = Math.ceil(total / perPage);
        if (totalPages <= 1) {
            paginationContainer.innerHTML = '';
            return;
        }
        let html = `<ul class="pagination justify-content-center mb-3">`;
        html += `<li class="page-item ${page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${page - 1}">Prev</a>
                 </li>`;

        const delta = 2;
        let range = [];
        let left = page - delta;
        let right = page + delta;
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= left && i <= right)) range.push(i);
        }

        let last = 0;
        range.forEach(i => {
            if (last && i - last > 1) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            html += `<li class="page-item ${page === i ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                     </li>`;
            last = i;
        });

        html += `<li class="page-item ${page === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${page + 1}">Next</a>
                 </li>`;
        html += `</ul>`;

        let perPageHTML = `
            <div class="d-flex justify-content-center align-items-center">
                <label for="perPageSelect" class="me-2 fw-bold">Show:</label>
                <select id="perPageSelect" class="form-select form-select-sm" style="width:auto;">
                    ${[5, 10, 20, 30, 50, 100]
                        .map(n => `<option value="${n}" ${n === perPage ? 'selected' : ''}>${n}</option>`)
                        .join('')}
                </select>
               
            </div>
        `;

        paginationContainer.innerHTML = html + perPageHTML;

        paginationContainer.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();
                const selectedPage = parseInt(link.dataset.page);
                if (!isNaN(selectedPage) && selectedPage >= 1 && selectedPage <= totalPages) {
                    currentPage = selectedPage;
                    fetchCompanies(currentPage);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });

        const perPageSelect = document.getElementById('perPageSelect');
        perPageSelect.addEventListener('change', () => {
            perPage = parseInt(perPageSelect.value);
            localStorage.setItem('perPage', perPage); // ✅ save
            currentPage = 1;
            fetchCompanies(currentPage);
        });
    }

    function renderCompanies(items) {
        companyDiv.innerHTML = '';
        if (!items.length) {
            companyDiv.innerHTML = `
            
            <div class="empty-div m-auto d-flex flex-column justify-content-center align-items-center" style="height:100%; text-align:center;padding:24px;">

                            <svg width="92px" height="92px" viewBox="0 -0.5 25 25" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M5.5 11.493C5.50364 8.39226 7.69698 5.72579 10.7388 5.12416C13.7807 4.52253 16.8239 6.15327 18.0077 9.0192C19.1915 11.8851 18.186 15.1881 15.6063 16.9085C13.0265 18.6288 9.59077 18.2874 7.4 16.093C6.18148 14.8725 5.49799 13.2177 5.5 11.493Z" stroke="#1681C2" stroke-width="2.425" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M16.062 16.568L19.5 19.993" stroke="#1681C2" stroke-width="2.425" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M10.5303 8.96271C10.2374 8.66982 9.76256 8.66982 9.46967 8.96271C9.17678 9.25561 9.17678 9.73048 9.46967 10.0234L10.5303 8.96271ZM11.4697 12.0234C11.7626 12.3163 12.2374 12.3163 12.5303 12.0234C12.8232 11.7305 12.8232 11.2556 12.5303 10.9627L11.4697 12.0234ZM12.5303 10.9627C12.2374 10.6698 11.7626 10.6698 11.4697 10.9627C11.1768 11.2556 11.1768 11.7305 11.4697 12.0234L12.5303 10.9627ZM13.4697 14.0234C13.7626 14.3163 14.2374 14.3163 14.5303 14.0234C14.8232 13.7305 14.8232 13.2556 14.5303 12.9627L13.4697 14.0234ZM12.5303 12.0234C12.8232 11.7305 12.8232 11.2556 12.5303 10.9627C12.2374 10.6698 11.7626 10.6698 11.4697 10.9627L12.5303 12.0234ZM9.46967 12.9627C9.17678 13.2556 9.17678 13.7305 9.46967 14.0234C9.76256 14.3163 10.2374 14.3163 10.5303 14.0234L9.46967 12.9627ZM11.4697 10.9627C11.1768 11.2556 11.1768 11.7305 11.4697 12.0234C11.7626 12.3163 12.2374 12.3163 12.5303 12.0234L11.4697 10.9627ZM14.5303 10.0234C14.8232 9.73048 14.8232 9.25561 14.5303 8.96271C14.2374 8.66982 13.7626 8.66982 13.4697 8.96271L14.5303 10.0234ZM9.46967 10.0234L11.4697 12.0234L12.5303 10.9627L10.5303 8.96271L9.46967 10.0234ZM11.4697 12.0234L13.4697 14.0234L14.5303 12.9627L12.5303 10.9627L11.4697 12.0234ZM11.4697 10.9627L9.46967 12.9627L10.5303 14.0234L12.5303 12.0234L11.4697 10.9627ZM12.5303 12.0234L14.5303 10.0234L13.4697 8.96271L11.4697 10.9627L12.5303 12.0234Z" fill="#1681C2"></path> </g></svg>
                              <p style="font-size:14px; font-weight:400; color:#131313; margin-top:12px; max-width:300px;">
                            No results found. 
                            <span style="color:#1a73e8; cursor:pointer; text-decoration:underline;" 
                                onclick="AddaCompany()">
                                Would you like to add Broker and share your feedback?
                            </span>
                        </p>


                            </div>`;
            return;
        }
        items.forEach(company => {
            const details = company.details || {};
            const cor = parseFloat(company.overall_score) || 0;
            const mcr = parseFloat(company.mcr_score) || 0;
            const truRating = ((cor + mcr) / 2).toFixed(2);
            const truColor = getRatingColor(truRating);
            const corColor = getRatingColor(cor);
            const mcrColor = getRatingColor(mcr);
            const overviewText = details.overview || 'No overview provided.';
            const showButton = overviewText.length > 180;

            const companyHTML = `
                
                 <div class="rating-second-section-third-content-search-item w-100 row col-12 my-3" style="padding: 0px; ">
                    <div class="rating-second-section-third-content-search-item-header-wrap-2">
                        <div class="col-8 rating-second-section-third-content-search-item-header" style="padding: 24px;">
                            <div class="d-flex gap-2 my-auto">
                                <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex">
                                    <img 
                                        src="${details.image ? `{{ env('IMG_PATH_RATING_URL') }}${details.image}` : '{{ env('DEFAULT_RATING_IMG_URL') }}'}" 
                                        class="w-100 my-auto" 
                                        alt="${company.company_name} logo"
                                        onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';"
                                    />
                                </div>
                                <div class="rating-second-section-third-content-search-item-header-details my-auto">
                                   

                                <div class="claimed-status d-flex align-items-center gap-1" style="border: 1px solid #E6E7E7;padding: 3px 6px;border-radius: 6px;  max-width: fit-content;">
                                ${details.claimed 
                                    ? ` <svg class="rating-view-landing-section-first-content-item-tag" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <mask id="mask0_6122_3768" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00024 2.0004H20.9671V22.356H4.00024V2.0004Z" fill="white"/>
                                            </mask>
                                            <g mask="url(#mask0_6122_3768)">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z" fill="#E7AA2D"/>
                                            </g>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z" fill="#E7AA2D"/>
                                        </svg>
                                          <div class="my-auto rating-view-landing-section-first-content-item-tag-name" style="font-weight: 600;font-size: 14px; color: #333;">
                                            Claimed
                                        </div>`
                                    : `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <mask id="mask0_6157_4206" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="4" y="2" width="17" height="21">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.00024 2.00037H20.9671V22.356H4.00024V2.00037Z" fill="white"/>
                                            </mask>
                                            <g mask="url(#mask0_6157_4206)">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.4837 3.5C11.6357 3.5 6.28566 5.384 5.66866 5.899C5.48666 6.082 5.47966 6.4 5.51866 8.529C5.53666 9.555 5.56166 10.949 5.56166 12.879C5.56166 18.08 11.2837 20.389 12.4827 20.814C13.6807 20.387 19.4057 18.065 19.4057 12.879C19.4057 10.947 19.4307 9.552 19.4497 8.526C19.4877 6.399 19.4807 6.081 19.2877 5.889C18.6827 5.384 13.3317 3.5 12.4837 3.5ZM12.4837 22.356C12.4107 22.356 12.3377 22.346 12.2667 22.324C11.9317 22.223 4.06166 19.761 4.06166 12.879C4.06166 10.962 4.03666 9.575 4.01866 8.557C3.97266 6.014 3.96266 5.484 4.61966 4.828C5.40466 4.041 11.3497 2 12.4837 2C13.6167 2 19.5617 4.041 20.3487 4.828C21.0047 5.484 20.9947 6.014 20.9487 8.554C20.9307 9.572 20.9057 10.959 20.9057 12.879C20.9057 19.761 13.0357 22.223 12.7007 22.324C12.6297 22.346 12.5567 22.356 12.4837 22.356Z" fill="#878686"/>
                                            </g>
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7771 14.5195C11.5781 14.5195 11.3871 14.4405 11.2461 14.2995L9.35413 12.4055C9.06213 12.1125 9.06213 11.6365 9.35513 11.3445C9.64713 11.0515 10.1231 11.0515 10.4161 11.3445L11.7771 12.7075L15.1451 9.3395C15.4381 9.0465 15.9121 9.0465 16.2051 9.3395C16.4981 9.6325 16.4981 10.1075 16.2051 10.4005L12.3071 14.2995C12.1671 14.4405 11.9761 14.5195 11.7771 14.5195Z" fill="#878686"/>
                                        </svg>  <div class="my-auto rating-view-landing-section-first-content-item-tag-name" style="font-weight: 600;font-size: 14px; opacity:0.6;">
                                            Unclaimed
                                        </div>`
                                }
                                </div>
                                    <div class="rating-second-section-third-content-search-item-Name">${details.name || company.company_name}</div>
                                
                                <a href="${company.company_website}" class="companywebsite-link-blank" target="blank">
                                    <div class="rating-second-section-third-content-search-item-website-link" >
                                        ${company.company_website
                                            ?.replace(/^https?:\/\//, '')
                                            .replace(/\/$/, '') || ''}
                                    </div>
                                </a>
                                <div class="d-flex gap-2 wrap-review-btn" style="max-width: 130px;">
                                    <a href="/rating-board/companies/review/${details.company_directory || company.company_directory}"
                                      class="leave-btn-review"
                                        style="">Leave&nbsp;Review</a>
                                    <a href="/rating-board/companies/${details.company_directory || company.company_directory}"
                                    class="read-btn-review"
                                        style="">Read&nbsp;Review</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 rating-second-section-third-content-search-item-description-num d-flex" style="">
                        <div class="d-flex mx-auto flex-column m-margin-remover m-w-50p mb-1">
                            <div class="d-flex gap-2 mx-auto ">
                                <svg width="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="${truColor}"></path>
                                </svg>
                                <h3 class="text-center" style="font-size: 33px;font-weight:600;">${truRating}</h3>
                            </div>
                            <h2 class="text-center" style="font-size: 16px;font-weight: 600;margin-bottom: 0px;">TRU Rating</h2>
                        </div>
                        <div class="d-flex mx-auto m-margin-remover m-w-50p" style="flex-direction: column;">
                            <div class="rating-second-section-third-content-item-member-rating-wrap-con">
                                <div class=" d-flex rating-second-section-third-content-item-member-rating gap-3" style="margin-bottom:6px;">
                                    <span style="font-size:22px;font-weight:600;border-radius:8px;color:${corColor};padding:3px 10px; width:60px;">
                                        ${fmt(cor)}
                                    </span>
                                    <div class="my-auto  ms-auto m-margin-remover" style="width: 110px;">
                                      
                                               <div class="longtext-desc">   Comprehensive Organization Rating </div>
                                    </div>
                                </div>
                                <div class="mx-auto d-flex rating-second-section-third-content-item-member-rating m-margin-remover gap-2"">
                                    <span style="font-size:22px;font-weight:600;border-radius:8px;color:${mcrColor};padding:3px 10px;width:60px;">
                                        ${fmt(mcr)}
                                    </span>
                                    <div class="my-auto ms-auto m-margin-remover" style="width: 110px;">
                                          <div class="longtext-desc">   Members Collective Rating </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="col-12 rating-second-section-third-content-search-item-description m-pd-15" style="padding:24px;border-top: 1px solid #E6E7E7;">
                        
                        <h3 style="font-size: 18px;font-weight: 600;">About ${company.company_name || details.company_name}</h3>

                        <div class="overview-content" id="overviewText-${company.id}" 
                            style="display:-webkit-box; -webkit-box-orient: vertical; overflow:hidden; -webkit-line-clamp: 3;font-size:14px;margin-top: 6px;">
                            ${overviewText}
                        </div>

                        <div class="wrap-review-btn2 mt-12p">
                        <div class="d-flex gap-2 m-btn-wrap ">
                                    <a href="/rating-board/companies/review/${details.company_directory || company.company_directory}"
                                      class="leave-btn-review"
                                        style="">Leave&nbsp;Review</a>
                                    <a href="/rating-board/companies/${details.company_directory || company.company_directory}"
                                    class="read-btn-review"
                                        style="">Read&nbsp;Review</a>
                                </div>
                                </div>
                        <button class=" wrap-review-btn toggleOverviewBtn" data-target="overviewText-${company.id}"
                            style="font-size:14px;border:none;background:none;color:#1681C2;font-weight:600;padding:4px 0;cursor:pointer;display:${showButton ? 'inline' : 'none'};">
                            Show more
                        </button>
                    </div>
                </div>
            `;
            companyDiv.insertAdjacentHTML('beforeend', companyHTML);
        });

        // ✅ Toggle overview show/hide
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
    fetchCompanies();

    document.body.style.display = 'block';
});       

    // if (searchInput) {
    //     searchInput.addEventListener('input', (e) => {
    //         fetchCompanies(e.target.value);
    //     });
    // }

  function renderSkeletons(companyDiv, count = 3) {
    companyDiv.innerHTML = '';

    for (let i = 0; i < count; i++) {
        const skeletonHTML = `
        <div class="rating-second-section-third-content-search-item w-100 row col-12 my-3" style="padding:0;">
            <div class="rating-second-section-third-content-search-item-header-wrap-2">

                <div class="col-8 rating-second-section-third-content-search-item-header" style="padding:24px;">
                    <div class="d-flex gap-2 my-auto">

                        <!-- IMAGE -->
                        <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex">
                            <div class="loader-skeleton loader-skeleton-img"></div>
                        </div>

                        <!-- DETAILS -->
                        <div class="rating-second-section-third-content-search-item-header-details my-auto">

                            <!-- CLAIMED -->
                            <div class="claimed-status mb-2">
                                <div class="loader-skeleton loader-skeleton-claimed"></div>
                            </div>

                            <!-- NAME -->
                            <div class="rating-second-section-third-content-search-item-Name">
                                <div class="loader-skeleton loader-skeleton-title"></div>
                            </div>

                            <!-- WEBSITE -->
                            <div class="rating-second-section-third-content-search-item-website-link mt-1">
                                <div class="loader-skeleton loader-skeleton-website"></div>
                            </div>

                            <!-- BUTTONS -->
                            <div class="d-flex gap-2 wrap-review-btn mt-2" style="max-width:130px;">
                                <div class="loader-skeleton loader-skeleton-btn"></div>
                                <div class="loader-skeleton loader-skeleton-btn"></div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- RIGHT SIDE -->
                <div class="col-4 rating-second-section-third-content-search-item-description-num d-flex">

                    <!-- TRU -->
                    <div class="d-flex mx-auto flex-column m-margin-remover m-w-50p mb-1">
                        <div class="d-flex gap-2 mx-auto">
                            <div class="loader-skeleton loader-skeleton-star"></div>
                            <div class="loader-skeleton loader-skeleton-tru"></div>
                        </div>
                        <div class="loader-skeleton loader-skeleton-tru-label mx-auto mt-1"></div>
                    </div>

                    <!-- MINI RATINGS -->
                    <div class="d-flex mx-auto m-margin-remover m-w-50p" style="flex-direction:column;">
                        <div class="rating-second-section-third-content-item-member-rating-wrap-con">
                            <div class="loader-skeleton loader-skeleton-mini-rating mb-2"></div>
                            <div class="loader-skeleton loader-skeleton-mini-rating"></div>
                        </div>
                    </div>

                </div>

                

            </div>
            <!-- ABOUT -->
                <div class="col-12 rating-second-section-third-content-search-item-description m-pd-15"
                     style="padding:24px;border-top:1px solid #E6E7E7;">
                    <div class="loader-skeleton loader-skeleton-about-title mb-3"></div>
                    <div class="loader-skeleton loader-skeleton-line w-70"></div>
                    <div class="wrap-review-btn2 mt-12p">
                        <div class="d-flex gap-2 m-btn-wrap">
                            <div class="loader-skeleton loader-skeleton-btn"></div>
                         
                        </div>
                    </div>

                </div>
        </div>
        `;
        companyDiv.insertAdjacentHTML('beforeend', skeletonHTML);
    }
}



</script>
<style>
    .loader-skeleton {
    background: #e2e2e2;
    border-radius: 6px;
    position: relative;
    overflow: hidden;
}

.loader-skeleton::after {
    content: "";
    position: absolute;
    inset: 0;
    transform: translateX(-100%);
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent);
    animation: shimmer 1.4s infinite;
}

@keyframes shimmer {
    100% { transform: translateX(100%); }
}

/* sizes based on YOUR layout */
.loader-skeleton-img { width: 100px; height: 100px; }
.loader-skeleton-claimed { width: 90px; height: 20px; }
.loader-skeleton-title { width: 200px; height: 18px; }
.loader-skeleton-website { width: 150px; height: 14px; }

.loader-skeleton-btn { width: 110px; height: 25px; }

.loader-skeleton-star { width: 24px; height: 24px; }
.loader-skeleton-tru { width: 45px; height: 32px; }
.loader-skeleton-tru-label { width: 90px; height: 14px; }

.loader-skeleton-mini-rating { width: 180px; height: 28px; }

.loader-skeleton-about-title { width: 220px; height: 18px; }
.loader-skeleton-line { width: 100%; height: 14px; }
.w-70 { width: 70%; }

</style>