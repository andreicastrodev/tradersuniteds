<script defer>
    document.addEventListener('DOMContentLoaded', async function () {
        const companyDiv = document.querySelector('.rating-second-section-first-div');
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
            return !isNaN(num) && num > 0 ? num.toFixed(2) : 'N/A';
        }
        function renderCompanies(data) {
            companyDiv.innerHTML = '';
            data.items.forEach(company => {
                const details = company.details || {};
                const cor = parseFloat(company.overall_score) || 0;
                const mcr = parseFloat(company.mcr_score) || 0;
                const truRating = ((cor + mcr) / 2).toFixed(2);
                const truColor = getRatingColor(truRating);
                const corColor = getRatingColor(cor);
                const mcrColor = getRatingColor(mcr);
                const countriesHTML = (details.countries || [])
                    .map(c => `
                        <div class="d-flex gap-2" style="background:#FAFAFA;padding:6px;border: 1px solid #131313;color: #131313;font-size: 12px;font-weight:700;border-radius:4px;">
                            <img  class="my-auto" src="${c.flag || `https://flagcdn.com/w40/${c.country_code}.png`}" width="16" height="12" alt="${c.name} flag">
                            ${c.name}
                        </div>
                    `)
                    .join('');
                const regulatoryHTML = (details.regulatory_reputation || [])
                    .map(r => `
                        <div style="padding:6px;border: 1px solid #1681C2;color: #1681C2;font-size: 12px;font-weight:700;border-radius:999px;">
                            ${r.name}
                        </div>
                    `)
                    .join('');
                const overviewText = details.overview || 'No overview provided.';
                const textLength = overviewText.length;
                const showButton = textLength > 180;
                const companyHTML = `
                    <div class="  rating-second-section-subpage-trans-scale rating-second-section-third-content-search-item w-100 row col-12" style="padding: 0px;  ">
                <div class="rating-second-section-third-content-search-item-header-wrap-2">
                    <div class="col-8 rating-second-section-third-content-search-item-header" style="padding: 14px;">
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
                                          <div class="my-auto rating-view-landing-section-first-content-item-tag-name" style="font-weight: 600;font-size: 14px;     color: #333;">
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
                                
                                <div class="d-flex gap-2 wrap-review-btn" style="max-width:130px;">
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
                                <h3 class="text-center tru-shine" style="font-size: 36px;font-weight:700;">${truRating}</h3>
                            </div>
                            <h2 class="text-center" style="font-size: 16px;font-weight: 600;margin-bottom: 0px;">TRU Rating</h2>
                        </div>
                        <div class="d-flex mx-auto m-margin-remover m-w-50p" style="flex-direction: column;">
                            <div class="rating-second-section-third-content-item-member-rating-wrap-con">
                                <div class=" d-flex rating-second-section-third-content-item-member-rating gap-2" style="margin-bottom:6px;">
                                    <span style="font-size:24px;font-weight:700;border-radius:8px;color:${corColor};padding:3px 10px; width:60px;">
                                        ${fmt(cor)}
                                    </span>
                                    <div class="my-auto  ms-auto m-margin-remover" style="width: 110px;">
                                      
                                               <div class="longtext-desc">   Comprehensive Organization Rating </div>
                                    </div>
                                </div>
                                <div class="mx-auto d-flex rating-second-section-third-content-item-member-rating m-margin-remover gap-2"">
                                    <span style="font-size:24px;font-weight:700;border-radius:8px;color:${mcrColor};padding:3px 10px;width:60px;">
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
                    <div class="col-12 rating-second-section-third-content-search-item-description  non-mt-pd" style=" display:none">

                        

                        <div class="wrap-review-btn2">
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

            // Toggle behavior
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

        try {
            const response = await fetch('/get-all-company?page=1&per_page=5');
            const data = await response.json();
            renderCompanies(data);
        } catch (err) {
            console.error('Error fetching companies:', err);
        } finally {
            document.body.style.display = 'block';
        }
    });
</script>


<!-- <div class="rating-second-section-third-content-search-item w-100 row col-12 my-3" style="padding: 0px;">
    <div class="col-8 rating-second-section-third-content-search-item-header" style="padding: 24px;">
    <div class="d-flex gap-2 my-auto">
        <div class="rating-second-section-third-content-search-item-header-img my-auto d-flex">
            <img src="${details.image ? `${details.image}` : '/placeholder.png'}" 
                class="w-100 my-auto" alt="${company.company_name} logo">
        </div>                          
        <div class="rating-second-section-third-content-search-item-header-details my-auto">
            <div class="rating-second-section-third-content-search-item-Name">${details.name || company.company_name}</div>
            <div style="font-size: 18px;">
                ${company.company_website
                    ?.replace(/^https?:\/\//, 'www.')
                    .replace(/\/$/, '') || ''}
            </div>
            <div class="d-flex gap-2">
                <a href="/rating/${details.company_directory || company.company_directory}/review"
                    style="width:100%;margin: 6px 0px;border-radius: 6px;border: none;background: #1681C2;color: #FFF;font-size: 16px;font-weight:600;padding:8px;display:block;text-align:center;text-decoration:none;">Leave&nbsp;Review</a>
                <a href="/rating/${details.company_directory || company.company_directory}"
                    style="width:100%;margin: 6px 0px;border-radius: 6px;border: none;background: #E7AA2D;color: #FFF;font-size: 16px;font-weight:600;padding:8px;display:block;text-align:center;text-decoration:none;">Read&nbsp;Review</a>
            </div>
        </div>
    </div>
    </div>
    <div class="col-4 rating-second-section-third-content-search-item-description d-flex" style="padding: 24px;flex-direction: column;">
    <div class="d-flex mx-auto flex-column">
        <div class="d-flex gap-2 mx-auto">
            <svg width="24" viewBox="0 0 24 24" fill="none">
                <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="${truColor}"></path>
            </svg>
            <h3 class="text-center" style="font-size: 36px;font-weight:700;">${truRating}</h3>
        </div>
        <h2 class="text-center" style="font-size: 16px;font-weight: 600;margin-bottom: 12px;">TRU Rating</h2>
    </div>
    <div class="d-flex mx-auto" style="flex-direction: column;">
        <div>
            <div class="mx-auto d-flex rating-second-section-third-content-item-member-rating gap-2" style="margin-bottom:6px;">
                <span style="font-size:24px;font-weight:700;border-radius:8px;color:${corColor};padding:3px 10px;">
                    ${fmt(cor)}
                </span>
                <div class="my-auto ms-auto" style="width: 110px;">
                    Comprehensive Organization Rating
                </div>
            </div>
            <div class="mx-auto d-flex rating-second-section-third-content-item-member-rating gap-2"">
                <span style="font-size:24px;font-weight:700;border-radius:8px;color:${mcrColor};padding:3px 10px;">
                    ${fmt(mcr)}
                </span>
                <div class="my-auto ms-auto" style="width: 110px;">
                    Members Collective Rating
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="col-12 rating-second-section-third-content-search-item-description" style="padding:24px;border-top: 1px solid #E6E7E7;">
    <ul class="nav nav-pills mb-3 flex-nowrap overflow-auto d-flex" id="pills-tab-${company.id}" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#overview-${company.id}" type="button">Overview</button></li>
        <li class="nav-item"><button  class="nav-link d-flex gap-2" data-bs-toggle="pill" data-bs-target="#countries-${company.id}" type="button"> 
            <svg width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z" stroke="#6E7275" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M12 12C13.1046 12 14 11.1046 14 10C14 8.89543 13.1046 8 12 8C10.8954 8 10 8.89543 10 10C10 11.1046 10.8954 12 12 12Z" stroke="#6E7275" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <div class="my-auto" style="font-size: 14px; font-weight: 600;">Countries</div>
        </button></li>
        <li class="nav-item"><button class="nav-link d-flex gap-2" data-bs-toggle="pill" data-bs-target="#regulatory-${company.id}" type="button">
            <svg width="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 12L11 14L15 9.99999M20 12C20 16.4611 14.54 19.6937 12.6414 20.683C12.4361 20.79 12.3334 20.8435 12.191 20.8712C12.08 20.8928 11.92 20.8928 11.809 20.8712C11.6666 20.8435 11.5639 20.79 11.3586 20.683C9.45996 19.6937 4 16.4611 4 12V8.21759C4 7.41808 4 7.01833 4.13076 6.6747C4.24627 6.37113 4.43398 6.10027 4.67766 5.88552C4.9535 5.64243 5.3278 5.50207 6.0764 5.22134L11.4382 3.21067C11.6461 3.13271 11.75 3.09373 11.857 3.07827C11.9518 3.06457 12.0482 3.06457 12.143 3.07827C12.25 3.09373 12.3539 3.13271 12.5618 3.21067L17.9236 5.22134C18.6722 5.50207 19.0465 5.64243 19.3223 5.88552C19.566 6.10027 19.7537 6.37113 19.8692 6.6747C20 7.01833 20 7.41808 20 8.21759V12Z" stroke="#6E7275" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <div class="my-auto" style="font-size: 14px; font-weight: 600;">Regulatory Body</div>
        </button></li>
    </ul>

    <div class="tab-content" id="pills-tabContent-${company.id}">
        <div class="tab-pane fade show active" id="overview-${company.id}">
            <div class="overview-content" id="overviewText-${company.id}" 
                style="display:-webkit-box; -webkit-box-orient: vertical; overflow:hidden; -webkit-line-clamp: 3;">
                ${overviewText}
            </div>
            <button class="toggleOverviewBtn" data-target="overviewText-${company.id}"
                style="border:none;background:none;color:#1681C2;font-weight:600;padding:4px 0;cursor:pointer;display:${showButton ? 'inline' : 'none'};">
                Show more
            </button>
        </div>

        <div class="tab-pane fade" id="countries-${company.id}">
            <div class="d-flex gap-2 flex-wrap mt-2">${countriesHTML || 'No countries listed.'}</div>
        </div>

        <div class="tab-pane fade" id="regulatory-${company.id}">
            <div class="d-flex gap-2 flex-wrap mt-2">${regulatoryHTML || 'No regulatory data.'}</div>
        </div>
    </div>
    </div>
    </div> -->