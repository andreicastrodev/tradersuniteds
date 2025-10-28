<script defer>
document.addEventListener('DOMContentLoaded', async function () {
  const trendingList = document.getElementById('trendingList');
  if (!trendingList) return;

  async function fetchTrending() {
    try {
      const response = await fetch('/get-rank-company');
      const data = await response.json();
      renderTrending(data);
    } catch (err) {
      console.error('Error fetching trending companies:', err);
      trendingList.innerHTML = '<p style="padding:10px;">Failed to load trending companies.</p>';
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

  function renderTrending(data) {
    trendingList.innerHTML = '';

    if (!data.items || data.items.length === 0) {
      trendingList.innerHTML = '<p style="padding:10px;">No trending companies found.</p>';
      return;
    }

    // 🔹 Limit to top 5
    data.items.slice(0, 5).forEach(company => {
      const details = company.details || {};
      const rating = parseFloat(company.overall_score) || 0;
      const color = getRatingColor(rating);

      const li = document.createElement('li');
      li.innerHTML = `
        <a href="/rating-board/companies/${company.company_directory || '#'}" 
           class="dropdown-item d-flex gap-3"
           style="padding:6px 24px;font-size:16px;color:#414141;">
           
          <img 
              style="border-radius:8px" 
              width="50" 
              height="50"
              src="${details.image ? `https://cor.tradersunited.org${details.image}` : '{{ env('DEFAULT_RATING_IMG_URL') }}'}"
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

  // 🔥 Start fetching
  fetchTrending();
});
</script>
