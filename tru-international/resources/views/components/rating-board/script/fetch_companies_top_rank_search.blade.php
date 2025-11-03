<script defer>
document.addEventListener('DOMContentLoaded', async function () {
  const trendingList = document.getElementById('trendingList');
  const featuredBox = document.getElementById('featuredBox'); 
  if (!trendingList || !featuredBox) {
    console.warn('Missing trendingList or featuredBox element.');
    return;
  }

  async function fetchTrending() {
    try {
      const response = await fetch('/get-rank-company');
      const data = await response.json();
      if (!data || !data.items) {
        throw new Error('No data received');
      }
      renderTrending(data);
    } catch (err) {
      console.error('Error fetching trending companies:', err);
      trendingList.innerHTML =
        '<p style="padding:10px;">Failed to load trending companies.</p>';
      featuredBox.innerHTML =
        '<div style="padding:20px;text-align:center;">Failed to load featured companies.</div>';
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
    // ✅ render featured first
    renderFeaturedList(data);
    trendingList.innerHTML = '';

    if (!data.items || data.items.length === 0) {
      trendingList.innerHTML =
        '<p style="padding:10px;">No trending companies found.</p>';
      return;
    }

    // 🔹 Limit to top 5
    data.items.slice(0, 5).forEach((company) => {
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

  function renderFeaturedList(data) {
    featuredBox.innerHTML = '';
    if (!data || !data.items || !data.items.length) {
      featuredBox.innerHTML =
        '<div style="padding:20px;text-align:center;">No featured companies found.</div>';
      return;
    }

    const items = data.items;
    const topCount = 5;

    const container = document.createElement('div');
    container.className = 'featured-container';

    const title = document.createElement('div');
    title.className = 'featured-title';
    title.textContent = 'Featured Brokers';
    container.appendChild(title);

    const listWrapper = document.createElement('div');
    listWrapper.className = 'featured-list';

    items.forEach((c) => {
      const div = document.createElement('div');
      div.className = 'featured-item';
      div.innerHTML = createItemHtml(c);
      listWrapper.appendChild(div);
    });
    container.appendChild(listWrapper);

    const controls = document.createElement('div');
    controls.className = 'featured-controls';

    const note = document.createElement('div');
    note.className = 'featured-note';
    note.textContent = `${items.length} broker${items.length > 1 ? 's' : ''} listed`;
    controls.appendChild(note);

    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'featured-btn';
    toggleBtn.textContent = 'Show more';
    controls.appendChild(toggleBtn);

    container.appendChild(controls);
    featuredBox.appendChild(container);

    requestAnimationFrame(() => {
      const allItems = Array.from(listWrapper.children);
      const collapsedMaxHeight = allItems
        .slice(0, topCount)
        .reduce((h, el) => h + el.getBoundingClientRect().height + 8, 0);
      const fullHeight = allItems.reduce(
        (h, el) => h + el.getBoundingClientRect().height + 8,
        0
      );
      listWrapper.style.maxHeight = `${collapsedMaxHeight}px`;
      listWrapper.style.overflow = 'hidden';
      listWrapper.style.transition = 'max-height 0.2s ease';

      let expanded = false;
      toggleBtn.addEventListener('click', () => {
        expanded = !expanded;
        if (expanded) {
          listWrapper.style.maxHeight = `${fullHeight}px`;
          toggleBtn.textContent = 'Show less';
        } else {
          listWrapper.style.maxHeight = `${collapsedMaxHeight}px`;
          toggleBtn.textContent = 'Show more';
        }
      });

      if (items.length <= topCount) toggleBtn.style.display = 'none';
    });
  }

  // ✅ Helper: Create Featured Item HTML
  function createItemHtml(company) {
    const details = company.details || {};
    const rating = parseFloat(company.overall_score) || 0;
    const color = getRatingColor(rating);
    return `
      <a href="/rating-board/companies/${company.company_directory || '#'}"
         class="featured-item-link d-flex align-items-center gap-3"
         style="color:#414141;text-decoration:none;">
        <img src="${details.image ? `{{ env('IMG_PATH_RATING_URL') }}${details.image}` : '{{ env('DEFAULT_RATING_IMG_URL') }}'}"
             width="50" height="50" style="border-radius:8px"
             alt="${details.name || company.company_name}"
             onerror="this.onerror=null;this.src='{{ env('DEFAULT_RATING_IMG_URL') }}';" />
        <div class="my-auto">
          <h4 style="font-size:18px;font-weight:600;color:#1681c2;">${details.name || company.company_name}</h4>
          <p style="font-size:14px;color:#666;margin:0;">
            ${company.company_website ? company.company_website.replace(/^https?:\/\//, '') : 'No website'}
          </p>
        </div>
        <div class="ms-auto d-flex align-items-center gap-1" 
             style="padding:6px;height:35px;border-radius:6px;border:1px solid #adb5bd;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <path d="M12 2.25l2.769 5.608 6.192.901-4.48 4.364 
                     1.058 6.171L12 16.875l-5.539 2.819 
                     1.058-6.171-4.48-4.364 6.192-.901L12 2.25z"
                  fill="${color}"></path>
          </svg>
          <strong style="font-size:14px;">${fmt(rating)}</strong>
        </div>
      </a>
    `;
  }

  // 🔹 Run
  fetchTrending();
});
</script>
