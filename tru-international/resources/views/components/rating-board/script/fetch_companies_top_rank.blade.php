<script defer>
document.addEventListener('DOMContentLoaded', async function () {
  const companyContainer = document.querySelector('.company-container');
  const trendingList = document.getElementById('trendingList');

  async function fetchCompanies() {
    try {
      const response = await fetch('/get-rank-company');
      const data = await response.json();

      renderCompanies(data);
      renderTrending(data);
    } catch (err) {
      console.error('Error fetching companies:', err);
      companyContainer.innerHTML = '<p>Failed to load companies.</p>';
    }
  }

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
    companyContainer.innerHTML = '';

    if (!data.items || data.items.length === 0) {
      companyContainer.innerHTML = '<p>No companies found.</p>';
      return;
    }

    data.items.forEach(company => {
      const details = company.details || {};
      const cor = parseFloat(company.overall_score) || 0;
      const mcr = parseFloat(company.mcr_score) || 0;
      const truRating = ((cor + mcr) / 2).toFixed(2);

      const corColor = getRatingColor(cor);
      const mcrColor = getRatingColor(mcr);
      const truColor = getRatingColor(truRating);

      const companyHTML = `
      <div 
        class="cbx-company-card-wrap"
        onclick="window.open('/rating-board/companies/${company.company_directory || '#'}', '_blank')"
        style="cursor:pointer;"
      >
        <div class="cbx-company-card">
          <div class="cbx-card-header">
            <div class="cbx-logo-section">
              <img
                  class="cbx-company-img"
                  alt="${details.name || company.company_name}"
                  src="${details.image ? `{{ env('IMG_PATH_RATING_URL') }}${details.image}` : '{{ env('DEFAULT_RATING_IMG_URL') }}'}"
                  onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';"
              />
            </div>
            <div class="cbx-info-section cbx-info-vertical">
              <div class="cbx-info-content">
                <div class="cbx-rating-row">
                  <svg class="cbx-star-icon" width="22" viewBox="0 0 24 24">
                    <path d="M9.15316 5.40838C10.4198 3.13613 11.0531 2 12 2C12.9469 2 13.5802 3.13612 14.8468 5.40837L15.1745 5.99623C15.5345 6.64193 15.7144 6.96479 15.9951 7.17781C16.2757 7.39083 16.6251 7.4699 17.3241 7.62805L17.9605 7.77203C20.4201 8.32856 21.65 8.60682 21.9426 9.54773C22.2352 10.4886 21.3968 11.4691 19.7199 13.4299L19.2861 13.9372C18.8096 14.4944 18.5713 14.773 18.4641 15.1177C18.357 15.4624 18.393 15.8341 18.465 16.5776L18.5306 17.2544C18.7841 19.8706 18.9109 21.1787 18.1449 21.7602C17.3788 22.3417 16.2273 21.8115 13.9243 20.7512L13.3285 20.4768C12.6741 20.1755 12.3469 20.0248 12 20.0248C11.6531 20.0248 11.3259 20.1755 10.6715 20.4768L10.0757 20.7512C7.77268 21.8115 6.62118 22.3417 5.85515 21.7602C5.08912 21.1787 5.21588 19.8706 5.4694 17.2544L5.53498 16.5776C5.60703 15.8341 5.64305 15.4624 5.53586 15.1177C5.42868 14.773 5.19043 14.4944 4.71392 13.9372L4.2801 13.4299C2.60325 11.4691 1.76482 10.4886 2.05742 9.54773C2.35002 8.60682 3.57986 8.32856 6.03954 7.77203L6.67589 7.62805C7.37485 7.4699 7.72433 7.39083 8.00494 7.17781C8.28555 6.96479 8.46553 6.64194 8.82547 5.99623L9.15316 5.40838Z" fill="${truColor}"></path>
                  </svg>
                  <h3 class="cbx-rating-score">${fmt(truRating)}</h3>
                </div>
                <div class="cbx-rating-label">TRU Rating</div>
              </div>

              <div class="cbx-subrating">
                <div class="cbx-subrating-item">
                  <h3 class="cbx-rating-score-sm" style="color:${corColor}">${fmt(cor)}</h3>
                  <div class="cbx-subrating-label">Comprehensive<br>Organization Rating</div>
                </div>
              </div>

              <div class="cbx-subrating">
                <div class="cbx-subrating-item">
                  <h3 class="cbx-rating-score-sm" style="color:${mcrColor}">${fmt(mcr)}</h3>
                  <div class="cbx-subrating-label">Members Collective<br>Rating</div>
                </div>
              </div>
            </div>
          </div>
          <div class="cbx-company-footer">
            <div class="cbx-company-name">
              <span>${details.name || company.company_name}</span>
            </div>
            <div>
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 23C18.0751 23 23 18.0751 23 12C23 5.92487 18.0751 1 12 1C5.92487 1 1 5.92487 1 12C1 18.0751 5.92487 23 12 23Z" fill="#0F0F0F"></path>
              </svg>
            </div>
          </div>
        </div>
      </div>`;

      companyContainer.insertAdjacentHTML('beforeend', companyHTML);
    });
  }

  function renderTrending(data) {
    if (!trendingList) return;
    trendingList.innerHTML = '';

    data.items.slice(0, 5).forEach(company => {
      const details = company.details || {};
      const rating = parseFloat(company.overall_score) || 0;
      const color = getRatingColor(rating);

      const li = document.createElement('li');
      li.innerHTML = `
        <a href="/rating-board/companies/${company.company_directory || '#'}" class="dropdown-item d-flex gap-3"
           style="padding:6px 24px;font-size:16px;color:#414141;">
          <img 
              style="border-radius:8px" 
              width="50" 
              height="50"
              src="${details.image ? `{{ env('IMG_PATH_RATING_URL') }}${details.image}` : '{{ env('DEFAULT_RATING_IMG_URL') }}'}"
              alt="${details.name || company.company_name}"
              onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';"
          />
          <div class="my-auto">
            <h4 style="color:#1681c2;font-size:20px;font-weight:600;">
              ${details.name || company.company_name}
            </h4>
            <h5 style="font-size:16px;font-weight:400;">
              ${company.company_website ? company.company_website.replace(/^https?:\/\//, '') : 'No website'}
            </h5>
          </div>
          <div class="ms-auto my-auto d-flex align-items-center gap-1"
               style="padding:6px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                       1.058 6.171L12 16.875l-5.539 2.819 
                       1.058-6.171-4.48-4.364 6.192-.901L12 2.25z"
                    fill="${color}"></path>
            </svg>
            <h3 style="color:#000;font-size:16px;font-weight:600;margin:0;">
              ${fmt(rating)}
            </h3>
          </div>
        </a>
      `;
      trendingList.appendChild(li);
    });
  }

  // start
  fetchCompanies();
});
</script>
