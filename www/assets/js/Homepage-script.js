var countingStarted = false;
const cookies = document.getElementById('cookies');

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
window.addEventListener("load", function() {
  changeBackgroundColor();
  window.addEventListener('scroll', changeBackgroundColor);
  setInterval(shiftToNextImage, 3000);
  typeText(textElements[0], texts[index]);
});
var mainElement = document.querySelector('.main');
var sections = document.querySelectorAll('section');
var movingTexts = document.querySelectorAll('.eigth-moving-text');
var vectorElements = document.querySelectorAll('.eigth-Vector path');
function changeBackgroundColor() {
  var scrollPosition = window.scrollY;
  var windowHeight = window.innerHeight;
  sections.forEach(function(section) {
    var sectionTop = section.offsetTop;
    var sectionHeight = section.offsetHeight;
    var triggerPoint = sectionTop + (sectionHeight * 1.1) - (windowHeight / 2);
    if (scrollPosition >= triggerPoint && scrollPosition < sectionTop + sectionHeight) {
      var sectionId = section.id;
      switch (sectionId) {
        case 'first-section':
          mainElement.style.backgroundColor = "#fff";
          document.querySelectorAll('.second-section-description').forEach(function(description) {
            description.style.color = "#fff"; 
          });
          break;
        case 'landing-section':
          mainElement.style.backgroundColor = "#fff";
          if (!countingStarted) {   
            countingStarted = true; 
          }
          break;
        case 'second-section':
          mainElement.style.backgroundColor = "#9AD9FF";
          break;
        case 'third-section':
          mainElement.style.background = "#FFCA5D";
          break;
        case 'fourth-section':
          mainElement.style.background = "#fff";
          break;
        case 'fifth-section':
          mainElement.style.background = "#8ECB86";
          break;
        case 'sixth-section':
          mainElement.style.background = "#E6E7E7";
          movingTexts.forEach(function(text) {
            text.style.color = "#131313";
          });
          vectorElements.forEach(function(vector) {
            vector.style.fill = "#131313";
          });
          break;
        case 'seventh-section':
          mainElement.style.background = "#131313";
          movingTexts.forEach(function(text) {
            text.style.color = "#fff";
          });
          vectorElements.forEach(function(vector) {
            vector.style.fill = "#fff";
          });
          break;
        case 'eigth-section':
          mainElement.style.background = "#131313";
          movingTexts.forEach(function(text) {
            text.style.color = "#fff";
          });
          vectorElements.forEach(function(vector) {
            vector.style.fill = "#fff";
          });
          break;
      }
    } else {
      if (sectionId === 'first-section' && scrollPosition < sectionTop) {
        mainElement.style.background = "#131313";
      }
    }
  });
}
function counter() {
  const counters = document.querySelectorAll(".second-section-title");
  counters.forEach((counter, index) => {
    counter.innerText = "";  // Set initial display to "-"
    let initial_count = 0;
    const final_count = parseInt(counter.dataset.count);
    const delay = index * 500;
    if (counter.classList.contains("second-section-Worldwide")) {
      initial_count = 1000000;
    }
    if (counter.classList.contains("second-section-Brokers")) {
      initial_count = 1000;
    }
    setTimeout(() => {
      const counting = setInterval(updateCounting, 1);
      function updateCounting() {
        if (initial_count < 500) {
          initial_count += 1;
          counter.innerText = initial_count;
        } else if (initial_count >= 500 && initial_count < 1000) {
          initial_count += 2;
          counter.innerText = initial_count;
        } else if (initial_count >= 1000 && initial_count < 10000) {
          initial_count += 150;
          counter.innerText = (initial_count / 1000).toFixed(0) + 'k+';
        } else if (initial_count >= 10000 && initial_count < 1000000) {
          initial_count += 150;
          counter.innerText = (initial_count / 1000).toFixed(0) + 'k+';
        } else if (initial_count >= 1000000 && initial_count < final_count) {
          initial_count += 150000;
          counter.innerText = (initial_count / 1000000).toFixed(0) + 'M+';
        }
        if (initial_count >= final_count) {
          clearInterval(counting);
        }
      }
    }, delay);
  });
}
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      counter();
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });
const target = document.querySelector('.second-section-div');
observer.observe(target);
const container = document.querySelector('.eigth-section-scroll-section');
const Eigth_button = document.querySelector('.eigth-section-fourth-content-button');
document.addEventListener('mousemove', (e) => {
  let x = e.clientX;
  let y = e.clientY;
  Eigth_button.style.top = y + "px";
  Eigth_button.style.left = x + "px";
});
container.addEventListener('mouseenter', () => {
  Eigth_button.style.display = "block";
});
container.addEventListener('mouseleave', () => {
  Eigth_button.style.display = "none";
});
const textElements = document.getElementsByClassName("second-section-random-text");
const texts = ['smarter', 'safer', 'more decisive', 'undeceivable', 'foolproof'];
let index = 0;
function typeText(element, text, charIndex = 0) {
  if (charIndex < text.length) {
    element.textContent += text.charAt(charIndex);
    requestAnimationFrame(() => {
      setTimeout(() => typeText(element, text, charIndex + 1), 100);
    });
  } else {
    setTimeout(() => eraseText(element, text, text.length), 1000);
  }
}
function eraseText(element, text, charIndex) {
  if (charIndex > 0) {
    element.textContent = text.substring(0, charIndex - 1);
    requestAnimationFrame(() => {
      setTimeout(() => eraseText(element, text, charIndex - 1), 100);
    });
  } else {
    setTimeout(() => typeNextText(element), 500);
  }
}
function typeNextText(element) {
  element.textContent = '';
  index = (index + 1) % texts.length;
  typeText(element, texts[index]);
}
var currentImageIndex = 1;
function shiftToNextImage() {
  var nextImageIndex = currentImageIndex % 6 + 1;
  var nextImageElement = document.querySelector('.image-' + nextImageIndex);
  imageClickHandler(nextImageElement);
  currentImageIndex = nextImageIndex;
}
function imageClickHandler(element) {
  var profileImage = document.getElementById('profile-image');
  profileImage.src = element.src;
  switch (currentImageIndex) {
    case 1:
      document.querySelector('.fifth-section-second-content-username').innerText = "@Bakari Ali";
      document.querySelector('.fifth-section-second-content-platform').innerText = "Comment in Discussion Board";
      document.querySelector('.fifth-section-second-content-comments').innerText = "Locked in some solid gains on my GBP/JPY trade today! 📈💰 The market's movements are keeping me on my toes, but that's where the opportunities lie!";
    break;
    case 2:
      document.querySelector('.fifth-section-second-content-username').innerText = "@Prudencio Villanueva";
      document.querySelector('.fifth-section-second-content-platform').innerText = "Comment in Discussion Board";
      document.querySelector('.fifth-section-second-content-comments').innerText = "Trading in stocks is fairly new to me, but it’s not that far off from crypto trading so I’m not gonna have to make big adjustments.";
    break;
    case 3:
      document.querySelector('.fifth-section-second-content-username').innerText = "@Maya Utami";
      document.querySelector('.fifth-section-second-content-platform').innerText = "Comment in Discussion Board";
      document.querySelector('.fifth-section-second-content-comments').innerText = "I’m trying to diversify my portfolio as suggested by my account manager, so this post is really helpful to me!";
    break;
    case 4:
      document.querySelector('.fifth-section-second-content-username').innerText = "@Cristina Nuñez";
      document.querySelector('.fifth-section-second-content-platform').innerText = "Comment in Community Forum";
      document.querySelector('.fifth-section-second-content-comments').innerText = "Added some SOL on my portfolio today. Might as well jump into the crypto craze.";
    break;
    case 5:
      document.querySelector('.fifth-section-second-content-username').innerText = "@Shahid Patel";
      document.querySelector('.fifth-section-second-content-platform').innerText = "Comment in Community Forum";
      document.querySelector('.fifth-section-second-content-comments').innerText = "I think you set your SL too tight. Try setting them a few more levels below the current position 😊";
    break;
    case 6:
      document.querySelector('.fifth-section-second-content-username').innerText = "@Ranjeet Kapoor";
      document.querySelector('.fifth-section-second-content-platform').innerText = "comment in Forex Space";
      document.querySelector('.fifth-section-second-content-comments').innerText = "Wow, just closed my GBP/USD trade with a killer profit! 💰💹 Loving the volatility today!";
    break;
    default:
    break;
  }
}
window.addEventListener("load", function() {
  var swiper;
  function initializeSwiper() {
      var allowTouchMove = window.innerWidth <= 1100;
      var centeredSlides = window.innerWidth <= 1100;
      swiper = new Swiper(".mySwiper", {
          slidesPerView: 4,
          pagination: {
              el: ".swiper-pagination",
              clickable: true,
          },
          allowTouchMove: allowTouchMove,
          centeredSlides: centeredSlides,
          initialSlide: 1
      });
  }
  function updateSwiper() {
      var allowTouchMove = window.innerWidth <= 1100;
      var centeredSlides = window.innerWidth <= 1100;
      swiper.allowTouchMove = allowTouchMove;
      swiper.params.centeredSlides = centeredSlides;
      swiper.update();
  }
  initializeSwiper();
  window.addEventListener("resize", function() {
      updateSwiper();
  });
});