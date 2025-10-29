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
      const mcr = parseFloat(details.company_mcr_rating) || 0;
      const truRating = ((cor + mcr) / 2).toFixed(2);

      const corColor = getRatingColor(cor);
      const mcrColor = getRatingColor(mcr);
      const truColor = getRatingColor(truRating);

      const companyHTML = `
        <div class="cbx-company-card-wrap">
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
                    <svg class="cbx-star-icon" width="20" viewBox="0 0 24 24">
                      <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                               1.058 6.171L12 16.875l-5.539 2.819 
                               1.058-6.171-4.48-4.364 6.192-.901L12 2.25z"
                            fill="${truColor}"></path>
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
                <a href="/rating-board/companies/${company.company_directory || '#'}" target="_blank">
                  ${details.name || company.company_name}
                </a>
              </div>
              <div class="cbx-overview-text">
                ${details.overview || 'No overview provided.'}
              </div>
            </div>
          </div>
        </div>`;
      
      companyContainer.insertAdjacentHTML('beforeend', companyHTML);
    });
  }

  function renderTrending(data) {
    if (!trendingList) return;
    trendingList.innerHTML = ''; // clear old

    // 🔹 Limit to top 5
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

  // 🔥 start
  fetchCompanies();
});
</script>
