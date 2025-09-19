const toggler = document.getElementById('offcanvasToggler');
const searchInputs = document.querySelectorAll('.nav-search');
const suggestionsBoxes = document.querySelectorAll('.dropdown-suggestions');
const sampleData = [
    "CommuniTrade",
    "UnityGains",
    "Dispute Resolution",
    "TradeGeek",
    "About TRU",
    "Terms of Use",
    "Legal Documents",
    "Cookie Policy",
    "Privacy Policy",
    "Disclaimer",
    "Blog",
    "Offers"
];
window.addEventListener("load", initialize);
toggler.addEventListener('click', toggleMenu);
searchInputs.forEach((searchInput, index) => {
    const suggestionsBox = suggestionsBoxes[index];
    searchInput.addEventListener('input', () => handleSearchInput(searchInput, suggestionsBox));
    searchInput.addEventListener('click', () => handleSearchInput(searchInput, suggestionsBox));
    document.addEventListener('click', (event) => hideSuggestions(event, suggestionsBox));
});
function initialize() {
    AOS.init({ once: true });
    requestAnimationFrame(checkCookie);
    var dropdowns = document.querySelectorAll('.nav-item.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('mouseenter', showDropdownMenu);
        dropdown.addEventListener('mouseleave', hideDropdownMenu);
    });
}
function showDropdownMenu(event) {
    event.currentTarget.querySelector('.dropdown-menu').classList.add('show');
}
function hideDropdownMenu(event) {
    event.currentTarget.querySelector('.dropdown-menu').classList.remove('show');
}
function handleSearchInput(searchInput, suggestionsBox) {
    const query = searchInput.value.toLowerCase();
    if (query.length > 0) {
        fetchSuggestions(query, suggestionsBox);
    } else {
        suggestionsBox.innerHTML = '';
        suggestionsBox.style.display = 'none';
    }
}
function fetchSuggestions(query, suggestionsBox) {
    const filteredSuggestions = sampleData.filter(item => item.toLowerCase().startsWith(query));
    displaySuggestions(filteredSuggestions, suggestionsBox);
}
function displaySuggestions(suggestions, suggestionsBox) {
    suggestionsBox.innerHTML = '';
    if (suggestions.length > 0) {
        suggestions.forEach(suggestion => {
            const suggestionItem = document.createElement('div');
            suggestionItem.textContent = suggestion;
            suggestionItem.classList.add('suggestion-item');
            suggestionItem.addEventListener('click', () => navigateToLink(suggestion));
            suggestionsBox.appendChild(suggestionItem);
        });
        suggestionsBox.style.display = 'block';
    } else {
        const noResultItem = document.createElement('div');
        noResultItem.textContent = 'No matching results.';
        noResultItem.classList.add('no-result');
        noResultItem.addEventListener('click', () => {
            suggestionsBox.innerHTML = '';
            suggestionsBox.style.display = 'none';
        });
        suggestionsBox.appendChild(noResultItem);
        suggestionsBox.style.display = 'block';
    }
}
function hideSuggestions(event, suggestionsBox) {
    if (!event.target.closest('.search-div')) {
        suggestionsBox.innerHTML = '';
        suggestionsBox.style.display = 'none';
    }
}

function toggleMenu() {
    toggler.classList.toggle('collapsed');
}
function navigateToLink(suggestion) {
    const routes = {
        "CommuniTrade": "/communitrade",
        "UnityGains": "/unitygains",
        "Dispute Resolution": "/dispute-resolution",
        "TradeGeek": "/tradegeek/Forex",
        "About TRU": "/about",
        "Terms of Use": "/terms-of-use",
        "Legal Documents": "/documents",
        "Cookie Policy": "/cookie-policy",
        "Privacy Policy": "/privacy-policy",
        "Disclaimer": "/disclaimer",
        "Blog": "https://blog.tradersunited.org/",
        "Offers": "#"
    };
    if (routes[suggestion]) {
        window.location.href = routes[suggestion];
    }
}