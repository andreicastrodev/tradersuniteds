<script defer>
  document.addEventListener("DOMContentLoaded", function() {
    // Authorities list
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

    // Country list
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

    // Populate Regulatory Body dropdown
    const regulatorySelect = document.getElementById("regulatoryBodyFilter");
    regulatorySelect.innerHTML = '<option selected value="">Regulatory Body</option>';
    authorities.sort((a, b) => a.name.localeCompare(b.name)).forEach(authority => {
      const option = document.createElement("option");
      option.value = authority.acronym;
      option.textContent = authority.name;
      regulatorySelect.appendChild(option);
    });

    // Populate Country dropdown
    const countrySelect = document.getElementById("countryFilter");
    countrySelect.innerHTML = '<option selected value="">Country Registered</option>';
    countries.sort((a, b) => a.name.localeCompare(b.name)).forEach(country => {
      const option = document.createElement("option");
      option.value = country.code;
      option.textContent = country.name;
      countrySelect.appendChild(option);
    });

    // Apply filter button click
    document.getElementById("applyFilterBtn").addEventListener("click", function() {
      const claimed = document.getElementById("claimedFilter").value;
      const regulatoryBody = document.getElementById("regulatoryBodyFilter").value;
      const country = document.getElementById("countryFilter").value;

      let queryParams = [];

      if (claimed) queryParams.push(`claimed=${claimed}`);
       if (regulatoryBody) queryParams.push(`regulatory_body=${regulatoryBody}`);
      if (country) queryParams.push(`country=${country}`);

      const queryString = queryParams.length > 0 ? `?${queryParams.join('&')}` : '';

      // Fetch filtered companies from your API
      fetch(`/get-all-company${queryString}`)
        .then(response => response.json())
        .then(data => {
          // Handle the response data here (e.g., update the DOM)
          console.log("Filtered Companies:", data);
          // Example: you might want to call a function like updateCompanyList(data);
        })
        .catch(error => {
          console.error("Error fetching companies:", error);
        });
    });

    // OPTIONAL: intl-tel-input phone input setup (if needed)
    const phoneInput = document.createElement('input');
    phoneInput.type = 'tel';
    phoneInput.id = 'phoneInput';
    phoneInput.style.display = 'none'; // Hide from view if not needed on UI
    document.body.appendChild(phoneInput);

    const iti = window.intlTelInput(phoneInput, {
      initialCountry: 'auto',
      geoIpLookup: callback => {
        fetch("https://ipapi.co/json")
          .then(res => res.json())
          .then(data => callback(data.country_code))
          .catch(() => callback("us"));
      },
      loadUtils: () =>
        import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.10.12/build/js/utils.js"),
    });
  });
</script>