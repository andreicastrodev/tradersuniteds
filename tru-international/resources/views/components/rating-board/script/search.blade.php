<script>
    const searchDiv = document.querySelector('.rating-landing-section-search-div');
    const dropdown = document.querySelector('.rating-landing-section-search-div-dropdown');
    const overlay = document.querySelector('.darker-background');
    const input = document.getElementById('search-company-value');
    const addCompanyBtn = document.getElementById('add-company-button');
    const searchLoader = document.getElementById('search-loader');

    function showLoader() {
        searchLoader.style.display = 'block';
    }

    function hideLoader() {
        searchLoader.style.display = 'none';
    }

    function showDropdown() {
        dropdown.style.display = 'block';
        overlay.style.display = 'block';
    }
    function hideDropdown() {
        dropdown.style.display = 'none';
        overlay.style.display = 'none';
    }
  searchDiv.addEventListener('click', (e) => {
    e.stopPropagation();
    showDropdown();
    });
    // searchDiv.addEventListener('mouseleave', () => {
    //     const inputValue = input.value.trim();

    //     if (inputValue === "") {
    //         hideDropdown();
    //     }
    // });

    document.addEventListener('click', (e) => {
        if (!searchDiv.contains(e.target) && !dropdown.contains(e.target)) {
            hideDropdown();
        }
    });
    overlay.addEventListener('click', hideDropdown);
    input.addEventListener('input', () => {
        showDropdown();
    });
</script>

<script defer>
    function searchRedirect() {
        const inputValue = document.getElementById('search-company-value').value.trim();
        const query = encodeURIComponent(inputValue);
        const url = query ? '/rating-board/companies?query=' + query : '/rating-board/companies';
        window.location.href = url;
    }
</script>

<script>
    const searchInput = document.getElementById('search-company-value');
    const searchDropdown = document.querySelector('.dropdown-related-search');
    let searchTimeout = null;

    searchInput.addEventListener('input', function () {
        const query = this.value.trim();
        clearTimeout(searchTimeout);
            if (query === '') {
            searchDropdown.innerHTML = '';
            hideLoader();
            return;
        }

        searchTimeout = setTimeout(() => fetchCompanies(query), 300);
    });

async function fetchCompanies(query = '') {
    try {
        showLoader(); // <-- start loading
        searchDropdown.innerHTML = ''; // clear old results para visible loader

        const url = `/get-search-company?query=${encodeURIComponent(query)}`;
        const response = await fetch(url);
        const data = await response.json();

        hideLoader(); // <-- stop loading
        renderCompanies(data.items || []);
    } catch (error) {
        console.error('Search error:', error);
        hideLoader();
    }
}


    function normalizeWebsite(url) {
        if (!url) return '—';
        url = url.replace(/^https?:\/\//i, '').trim();
        url = url.replace(/\/$/, '');
        if (!url.startsWith('www.')) {
            url = 'www.' + url;
        }
        return url;
    }

function renderCompanies(companies) {
    if (!searchDropdown) return;
    searchDropdown.innerHTML = ''; // clear old results

    const showAllBtn = document.querySelector('.rating-landing-section-all-search-btn');


    showAllBtn.style.display = 'none';
    if (addCompanyBtn) addCompanyBtn.style.display = 'none'; // <--- reset here

    if (companies.length === 0) {
        searchDropdown.innerHTML = `
            <div class="p-3 text-muted text-center" style="font-size:16px;">
                No matching companies found
            </div>
        `;
        if (addCompanyBtn) addCompanyBtn.style.display = 'block';
        return;
    }

    // Show only the first 3 companies in the dropdown
    const maxDisplay = 3;
    const companiesToShow = companies.slice(0, maxDisplay);
console.log(companiesToShow);
    companiesToShow.forEach(company => {
        const details = company.details || {};
        const imageUrl = details.image ? details.image : '/default-company-logo.png';
        const name = details.name || 'Unnamed Company';
        const website = normalizeWebsite(details.website || company.company_website);
    const cor = isNaN(parseFloat(company.overall_score)) ? null : parseFloat(company.overall_score);
        const mcr = isNaN(parseFloat(company.mcr_score)) ? null : parseFloat(company.mcr_score);
        const truRating = cor !== null && mcr !== null
                ? (Math.round((mcr + cor) / 2 * 100) / 100).toFixed(2)
                : null;
        const truColor = getRatingColor(truRating);
        const companyHTML = `
            <a href="/rating-board/companies/${company.company_directory}" 
            class="dropdown-item d-flex align-items-center gap-3 dropdown-related-search-item"
            style="padding:6px 24px;font-size:16px;color:#414141;">
                <div class="d-flex" style="width:50px;height:50px;border-radius:8px;border:1px solid #adb5bd;overflow:hidden;">
                  <img 
                    class="m-auto" 
                    style="width:100%;" 
                    src="{{ env('IMG_PATH_RATING_URL') }}${imageUrl}" 
                    alt="${name}" 
                    onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';"
                />

                </div>

                <div class="d-flex flex-column justify-content-center search-name-website-con">
                    <h4 style="color:#1681c2;font-size:20px;font-weight:600;margin:0;">${name}</h4>
                    <h5 style="font-size:16px;font-weight:400;margin:0;">${website}</h5>
                </div>

                <div class="ms-auto my-auto d-flex align-items-center gap-1" 
                    style="padding:6px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
                    <svg width="18" viewBox="0 0 24 24" fill="none">
                        <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="${truColor}"></path>
                    </svg>
                    <h3 style="color:#000;font-size:16px;font-weight:600;margin:0;">${truRating}</h3>
                </div>
            </a>
        `;
        searchDropdown.insertAdjacentHTML('beforeend', companyHTML);
    });

    if (companies.length > maxDisplay) {
        showAllBtn.style.display = 'block';
    }
}

</script>
