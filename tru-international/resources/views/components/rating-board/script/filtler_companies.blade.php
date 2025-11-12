<script defer>
document.addEventListener("DOMContentLoaded", function () {

  const authorities = [
    { acronym: "ASIC", name: "Australian Securities & Investments Commission (ASIC)" },
    { acronym: "CIRO", name: "Canadian Investment Regulatory Organization (CIRO) (formerly IIROC)" },
    { acronym: "CySEC", name: "Cyprus Securities and Exchange Commission (CySEC)" },
    { acronym: "AMF", name: "Autorité des Marchés Financiers (AMF)" },
    { acronym: "BaFin", name: "Federal Financial Supervisory Authority (BaFin)" },
    { acronym: "SFC", name: "Securities and Futures Commission (SFC)" },
    { acronym: "CONSOB", name: "Commissione Nazionale per le Società e la Borsa (CONSOB)" },
    { acronym: "JFSA", name: "Japan Financial Services Agency (JFSA)" },
    { acronym: "AFM", name: "Netherlands Authority for the Financial Markets (AFM)" },
    { acronym: "FMA", name: "Financial Markets Authority (FMA)" },
    { acronym: "MAS", name: "Monetary Authority of Singapore (MAS)" },
    { acronym: "CNMV", name: "Comisión Nacional del Mercado de Valores (CNMV)" },
    { acronym: "FINMA", name: "Swiss Financial Market Supervisory Authority (FINMA)" },
    { acronym: "FCA", name: "Financial Conduct Authority (FCA)" },
    { acronym: "CFTC", name: "Commodity Futures Trading Commission (CFTC)" },
    { acronym: "SEC", name: "Securities and Exchange Commission (SEC)" },
    { acronym: "CVM", name: "Brazilian Securities Commission (CVM)" },
    { acronym: "CSRC", name: "China Securities Regulatory Commission (CSRC)" },
    { acronym: "SEBI", name: "Securities and Exchange Board of India (SEBI)" },
    { acronym: "OJK", name: "Financial Services Authority (OJK)" },
    { acronym: "ISA", name: "Israel Securities Authority (ISA)" },
    { acronym: "JSC", name: "Jordan Securities Commission (JSC)" },
    { acronym: "CMA", name: "Capital Markets Authority (CMA)" },
    { acronym: "SC", name: "Securities Commission Malaysia (SC)" },
    { acronym: "CNBV", name: "National Banking and Securities Commission (CNBV)" },
    { acronym: "SEC-PH", name: "Securities and Exchange Commission (SEC Philippines)" },
    { acronym: "FSCA", name: "Financial Sector Conduct Authority (FSCA)" },
    { acronym: "FSC", name: "Financial Services Commission (FSC)" },
    { acronym: "SEC-TH", name: "Securities and Exchange Commission (SEC Thailand)" },
    { acronym: "CMB", name: "Capital Markets Board (CMB)" },
    { acronym: "DFSA", name: "Dubai Financial Services Authority (DFSA)" },
    { acronym: "FSRA", name: "Financial Services Regulatory Authority (FSRA)" },
    { acronym: "SCA", name: "Securities and Commodities Authority (SCA)" },
    { acronym: "FSC-ANG", name: "Anguilla Financial Services Commission (FSC)" },
    { acronym: "FSRC", name: "Financial Services Regulatory Commission (FSRC)" },
    { acronym: "CBA", name: "Central Bank of Armenia (CBA)" },
    { acronym: "SCB", name: "Securities Commission of The Bahamas (SCB)" },
    { acronym: "NBRB", name: "National Bank of Belarus (NBRB)" },
    { acronym: "FSC-BEL", name: "Financial Services Commission (FSC – Belize)" },
    { acronym: "BMA", name: "Bermuda Monetary Authority (BMA)" },
    { acronym: "ASFI", name: "Financial System Supervision Authority (ASFI)" },
    { acronym: "BVI", name: "British Virgin Islands Financial Services Commission (BVI FSC)" },
    { acronym: "SERC", name: "Securities and Exchange Regulator of Cambodia (SERC)" },
    { acronym: "CIMA", name: "Cayman Islands Monetary Authority (CIMA)" },
    { acronym: "SUGEVAL", name: "Superintendencia General de Valores (SUGEVAL)" },
    { acronym: "CBCS", name: "Central Bank of Curaçao and Sint Maarten (CBCS)" },
    { acronym: "FSU", name: "Financial Services Unit (FSU)" },
    { acronym: "BCR", name: "Central Reserve Bank of El Salvador (BCR)" },
    { acronym: "NBG", name: "National Bank of Georgia (NBG)" },
    { acronym: "GFSC", name: "Gibraltar Financial Services Commission (GFSC)" },
    { acronym: "GARFIN", name: "Grenada Authority for Regulation of Financial Institutions (GARFIN)" },
    { acronym: "LabuanFSA", name: "Labuan Financial Services Authority (Labuan FSA)" },
    { acronym: "FSC-Mauritius", name: "Financial Services Commission (FSC – Mauritius)" },
    { acronym: "GLOFSA", name: "Global Financial Services Authority (GLOFSA)" },
    { acronym: "FSC-Jamaica", name: "Financial Services Commission (FSC – Jamaica)" },
    { acronym: "SECP", name: "Securities and Exchange Commission of Pakistan (SECP)" },
    { acronym: "SMV", name: "Superintendence of the Securities Market (SMV)" },
    { acronym: "CBR", name: "Central Bank of Russia (Bank of Russia, CBR)" },
    { acronym: "FSA-Seychelles", name: "Financial Services Authority (FSA – Seychelles)" },
    { acronym: "NSSMC", name: "National Securities and Stock Market Commission (NSSMC)" },
    { acronym: "CBU", name: "Central Bank of Uzbekistan (CBU)" },
    { acronym: "VFSC", name: "Vanuatu Financial Services Commission (VFSC)" },
    { acronym: "SBV", name: "State Bank of Vietnam (SBV)" }
  ];

  const countries = [
    { code: "AE", name: "United Arab Emirates" },
    { code: "AF", name: "Afghanistan" },
    { code: "AL", name: "Albania" },
    { code: "AM", name: "Armenia" },
    { code: "AR", name: "Argentina" },
    { code: "AT", name: "Austria" },
    { code: "AU", name: "Australia" },
    { code: "BE", name: "Belgium" },
    { code: "BG", name: "Bulgaria" },
    { code: "BR", name: "Brazil" },
    { code: "CA", name: "Canada" },
    { code: "CH", name: "Switzerland" },
    { code: "CN", name: "China" },
    { code: "DE", name: "Germany" },
    { code: "DK", name: "Denmark" },
    { code: "EG", name: "Egypt" },
    { code: "ES", name: "Spain" },
    { code: "FI", name: "Finland" },
    { code: "FR", name: "France" },
    { code: "GB", name: "United Kingdom" },
    { code: "GR", name: "Greece" },
    { code: "HK", name: "Hong Kong" },
    { code: "HR", name: "Croatia" },
    { code: "HU", name: "Hungary" },
    { code: "ID", name: "Indonesia" },
    { code: "IE", name: "Ireland" },
    { code: "IL", name: "Israel" },
    { code: "IN", name: "India" },
    { code: "IT", name: "Italy" },
    { code: "JP", name: "Japan" },
    { code: "KR", name: "South Korea" },
    { code: "KW", name: "Kuwait" },
    { code: "LU", name: "Luxembourg" },
    { code: "MX", name: "Mexico" },
    { code: "MY", name: "Malaysia" },
    { code: "NL", name: "Netherlands" },
    { code: "NO", name: "Norway" },
    { code: "NZ", name: "New Zealand" },
    { code: "PH", name: "Philippines" },
    { code: "PL", name: "Poland" },
    { code: "PT", name: "Portugal" },
    { code: "RO", name: "Romania" },
    { code: "RU", name: "Russia" },
    { code: "SA", name: "Saudi Arabia" },
    { code: "SE", name: "Sweden" },
    { code: "SG", name: "Singapore" },
    { code: "TH", name: "Thailand" },
    { code: "TR", name: "Turkey" },
    { code: "US", name: "United States" },
    { code: "ZA", name: "South Africa" }
  ];

  // --- Selected sets ---
  const selectedRegulatory = new Set();
  const selectedCountries = new Set();
  let selectedSort = ""; // store selected sort value

  // --- DOM elements ---
  const regulatorySelect = document.getElementById("regulatoryBodyFilter");
  const countrySelect = document.getElementById("countryFilter");
  const regulatoryChips = document.getElementById("regulatoryChips");
  const countryChips = document.getElementById("countryChips");
  const claimedSelect = document.getElementById("claimedFilter");
  const applyBtn = document.getElementById("applyFilterBtn");
  const clearBtn = document.getElementById("clearAllBtn");
  const summary = document.getElementById("filterSummary");

  // --- Sort dropdown ---
  const sortBtn = document.getElementById("sortDropdownBtn");
  const sortDropdown = document.getElementById("sortDropdown");

  // populate select helper
  function populateSelect(select, items, key) {
    select.innerHTML = '<option selected value="">-- Select --</option>';
    items.forEach(item => {
      const opt = document.createElement("option");
      opt.value = item[key];
      opt.textContent = item.name;
      select.appendChild(opt);
    });
  }

  populateSelect(regulatorySelect, authorities, "acronym");
  populateSelect(countrySelect, countries, "code");

  // --- Chips helpers ---
  function createChip(label, id, container, removeFn) {
    const chip = document.createElement("div");
    chip.className = "border rounded-pill px-3 py-1 d-flex align-items-center";
    chip.style.gap = "8px";
    chip.style.background = "#f8f9fa";

    const text = document.createElement("span");
    text.textContent = label;
    text.className = "small text-dark";

    const close = document.createElement("button");
    close.type = "button";
    close.innerHTML = "&times;";
    close.className = "btn btn-sm p-0 border-0 text-muted";
    close.style.fontSize = "14px";
    close.addEventListener("click", () => removeFn(id));

    chip.appendChild(text);
    chip.appendChild(close);
    container.appendChild(chip);
  }

  function renderChips(set, list, key, labelKey, container, removeFn) {
    container.innerHTML = "";
    set.forEach(id => {
      const item = list.find(i => i[key] === id);
      if (item) createChip(item.name, id, container, removeFn);
    });
    updateSummary();
  }

  function addRegulatory(value) {
    if (!value) return;
    selectedRegulatory.add(value);
    renderChips(selectedRegulatory, authorities, "acronym", "name", regulatoryChips, removeRegulatory);
    regulatorySelect.value = "";
  }

  function removeRegulatory(value) {
    selectedRegulatory.delete(value);
    renderChips(selectedRegulatory, authorities, "acronym", "name", regulatoryChips, removeRegulatory);
  }

  function addCountry(value) {
    if (!value) return;
    selectedCountries.add(value);
    renderChips(selectedCountries, countries, "code", "name", countryChips, removeCountry);
    countrySelect.value = "";
  }

  function removeCountry(value) {
    selectedCountries.delete(value);
    renderChips(selectedCountries, countries, "code", "name", countryChips, removeCountry);
  }

  // --- Event listeners ---
  regulatorySelect.addEventListener("change", e => addRegulatory(e.target.value));
  countrySelect.addEventListener("change", e => addCountry(e.target.value));
  claimedSelect.addEventListener("change", updateSummary);

  clearBtn.addEventListener("click", () => {
    selectedCountries.clear();
    selectedRegulatory.clear();
    selectedSort = "";
    claimedSelect.value = "";
    sortBtn.textContent = "-- Select --";
    renderChips(selectedRegulatory, authorities, "acronym", "name", regulatoryChips, removeRegulatory);
    renderChips(selectedCountries, countries, "code", "name", countryChips, removeCountry);
    updateSummary();
  });

  // --- Update summary ---
  function updateSummary() {
    const filters = [];
    if (claimedSelect.value) filters.push(claimedSelect.value === "true" ? "Claimed" : "Unclaimed");
    if (selectedRegulatory.size) filters.push(`Regulatory (${selectedRegulatory.size})`);
    if (selectedCountries.size) filters.push(`Country (${selectedCountries.size})`);
    if (selectedSort) filters.push(`Sort: ${sortBtn.textContent}`);
    summary.textContent = filters.length ? `Selected: ${filters.join(" • ")}` : "No filters selected";
  }

  // --- Sort dropdown logic ---
const sortFilter = document.getElementById("sortFilter");
sortFilter.addEventListener("change", () => {
  selectedSort = sortFilter.value;
  updateSummary();
});


  // --- Apply button ---
  applyBtn.addEventListener("click", () => {
    const params = new URLSearchParams();
    if (claimedSelect.value) params.set("claimed", claimedSelect.value);
    if (selectedRegulatory.size) params.set("regulatory_body", Array.from(selectedRegulatory).join(","));
    if (selectedCountries.size) params.set("country", Array.from(selectedCountries).join(","));
    if (selectedSort) params.set("sort", selectedSort);
    const qs = params.toString() ? `?${params.toString()}` : "";
    window.location.href = `/rating-board/companies${qs}`;
  });

});
</script>
