<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circle iFrame Authentication</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
<iframe style="border: 0; box-shadow: none; width: 100%; height: 100vh;display:none;" 
        src="https://communitrade.tradersunited.org/c/beginner-63d48b?iframe=true&hide_nav=true">
</iframe>

<button id="fetchDataBtn">Fetch Data</button>

<script>
    document.getElementById('fetchDataBtn').addEventListener('click', function() {
        fetch('/api/circle/user')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log(data); // Log the response data to the console
            })
            .catch(error => {
                console.error('There was a problem with the fetch operation:', error);
            });
    });
</script>


<style> .view-login.community__logo img, .center-layout .center-container .community__brand .logo {
    max-height: 50px!important;
}
.h-6 {
 height: auto !important;
width: 100%;
}
</style>


<style>
/* make logo bigger */
div[data-testid='top_section_container'] img,  .center-layout .center-container .community__brand .logo
{ max-height: 50px; }
{ width: auto; }
</style>


<style>
.center-layout .center-container h1 {
    padding-top: 1rem!important;
}
</style>

<!-- <script>
    // Function to get query parameters from URL
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    // Get the current URL
    const currentURL = window.location.href;

    // Function to check if the current domain matches the target domain
    function isValidDomain() {
        const targetDomain = "login.circle.so";
        const currentDomain = new URL(currentURL).hostname;
        return currentDomain === targetDomain;
    }

    // Function to validate the JWT token
    function isValidJwtToken(token) {
        // Add your JWT validation logic here (e.g., check if it is a valid format)
        // For simplicity, we are only checking if the token exists in this case
        return token !== null && token.length > 0;
    }

    // Get the 'token' from the URL
    const jwtToken = getQueryParam('token');

    // Perform domain validation
    if (!isValidDomain()) {
        console.log('Invalid domain. This script only runs on login.circle.so');
    } else if (!isValidJwtToken(jwtToken)) {
        // Perform JWT token validation
        console.log('Invalid or missing JWT token.');
        // Redirect to login page if the token is invalid or missing
        window.location.href = "https://test.tradersunited.org/user/logout";
    } else {
        // If both validations pass, proceed with the cookie injection
        const apiURL = '/api/headless/v1/cookies';

        // Function to inject cookies
        function injectCookies(jwtToken) {
            fetch(apiURL, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Content-Type': 'application/json'
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    console.error('Failed to inject cookies', response.status);
                    return Promise.reject('Failed request');
                }
                return response.json();  // Parse the JSON from the response
            })
            .then(function(data) {
                console.log(data.message);  // "Cookies generated"
                refreshWebsite();
            })
            .catch(function(error) {
                console.error('Error during cookie injection', error);
            });
        }

        function refreshWebsite() {
            window.location.reload();
        }

        // Call the function to inject cookies after validation
        injectCookies(jwtToken);
    }
</script> -->


<!-- <script type="text/javascript">
  let redirectTriggered = false; // Variable to track if the redirect has occurred

  function checkRedirect() {
    if (!redirectTriggered && window.location.href === 'https://communitrade.tradersunited.org/account/authentication') {
      redirectTriggered = true; // Set flag to true to prevent further redirects
      window.location.href = 'https://test.tradersunited.org/user/account-settings';
    }
  }

  // Initial check when the script runs
  checkRedirect();

  // Periodically check the URL (every 100ms)
  setInterval(checkRedirect, 100);
</script> -->






<!-- <iframe style="border: 0; box-shadow: none; width: 100%; height: 100vh;" src="https://communitrade.tradersunited.org/c/[SPACE_SLUG_GOES_HERE]?iframe=true"></iframe>
     -->
    <!-- <script>
        const url = 'https://communitrade.tradersunited.org/internal_api/pundit_users';

        const headers = new Headers();
        headers.append('Cookie', '_circle_session=%2B4Emwr%2FP7xzxM2kgmzqMxu61aVSLTROooOda3dLXs5KVe%2BTu%2Fo7YkjxNyoXuSWBL2f4oWq%2BO0u3V1aCT9RvIGscRfo%2B0i2Vn%2F9hX668XCtBtFf0Y78B0WBagyLrGU6RECelwBWOVZoHfb1ibEIQDXpMeua%2BprjbaTcjBMJk3Ne3YgMSe7Dm%2BNP1gsrQ2P9vzsDg4dzfI9e5r9EhT6qai17CEkR8vC3qSjwymuHrwD8Su%2F%2BCPl2d6Zqm%2BaIbtN5t11yYEfyRUIfXsAwhO1MBUUGa8dDYLMA7Js9o9D3CFIA%3D%3D--1Ezhmw0x%2BlD7VlDu--KtMiPpFCdTTWhLhu1fmUxA%3D%3D; ahoy_visitor=e7449705-2054-48b0-adf6-5b6102133c28; cookies_enabled=true; skip_confirmed_password=GQn%2BwdVKmu2ao0LcSgUtaK02%2FKllekAeq4swnHNXeX3I6FUyn3rX%2BTPn8kIInNXFvNGVCjbFqww7V6JHOuSkC4uRO%2F8152zKi8EXfC74GZn7m0k%3D--6ctxtiA4scD0rTHU--t5leKe5vG%2FU%2B2BuNJebxJg%3D%3D; user_session_identifier=Ng8xMm4eYL76DNclXsFAYvJhxQ25pJrmN0mm5S%2F2%2Frhq6OqIasP8xvnhON7XvPurlNfCHQX5pr8hfyli8Ue5e12AR1zT3JzTGsi4e%2B9nffjBxn8uRqwPG7lRvl%2B6lO0VHkHFotT0f%2FRgVqWsTfU4Pb9tdwGMWLx20ckOhpFLST05OxH68h2ukoE36475rkzTbCSXxqC5RzOrSmYxYPJCpcW8GbcG3hZ8%2BS2Xn9oJqsT5warX8rKxY76aS0aJHyC%2BOtNha7mi4XnQMeLNdw%3D%3D--QGam0mjefC5XgyL2--ssn1ebe6sbepIej0XGLF1A%3D%3D');

        fetch(url, {
        method: 'GET',
        headers: headers,
        credentials: 'include' // Ensure cookies are sent with the request
        })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Error:', error));
    </script>
     -->
    <!-- <script>
        // Define your community domain and access token
        const apiURL = '/api/headless/v1/cookies';
        const accessToken = '';

        // Function to inject cookies
        function injectCookies() {
            fetch(apiURL, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + accessToken,
                    'Content-Type': 'application/json'
                }
            })
            .then(function(response) {
                if (!response.ok) {
                    console.error('Failed to inject cookies', response.status);
                    return Promise.reject('Failed request');
                }
                return response.json();  // Parse the JSON from the response
            })
            .then(function(data) {
                console.log(data.message);  // "Cookies generated"
                
                // Try to get Set-Cookie header, but note that access to Set-Cookie headers is restricted in JavaScript
                const setCookieHeader = response.headers ? response.headers.get('Set-Cookie') : null;
                if (setCookieHeader) {
                    // This injects the cookie into the browser
                    document.cookie = setCookieHeader;
                } else {
                    console.warn('No Set-Cookie header found. Inject manually if needed.');
                }
            })
            .catch(function(error) {
                console.error('Error during cookie injection', error);
            });
        }

        // Call the function to inject cookies
        injectCookies();

    </script> -->

    
    <!-- <script> 
        function injectSessionCookies() {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', '/api/pundit-users', true); // Make the request to your Laravel endpoint
            xhr.setRequestHeader('Content-Type', 'application/json');

            // Get CSRF token from meta tag
            var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken); // Set CSRF token header

            xhr.onreadystatechange = function () {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        // Handle success
                        var cookies = JSON.parse(xhr.responseText).cookies;

                        // Set each cookie in document.cookie
                        if (cookies) {
                            var cookieArray = cookies.split(','); // Split cookies into an array
                            cookieArray.forEach(function (cookie) {
                                // Set cookie without options (for simplicity)
                                document.cookie = cookie.split(';')[0]; // Set cookie only
                            });
                        }
                    } else {
                        console.error('Failed to inject cookies:', xhr.statusText);
                    }
                }
            };

            xhr.send(); // Send the request
        }

        // Call the function to inject cookies
        injectSessionCookies();
    </script> -->

    <!-- <script>
        // Your JWT token
        const jwtToken = "eyJhbGciOiJSUzI1NiJ9.eyJjb21tdW5pdHlfaWQiOjEzMzEyNSwiY29tbXVuaXR5X21lbWJlcl9pZCI6MjI4MzE5NzAsImV4cCI6MTcyNzc1OTQyNiwidHlwZSI6ImhlYWRsZXNzX21lbWJlcl90b2tlbiIsImp0aSI6ImM4NGNjY2UyLTkxM2EtNGJjNy1iM2ExLTA3ZmUyNmI5Y2RiNSJ9.f3Ef0DovbBvGEcG9SuDl5NzeGDsP1k85mn98S2FjaBluL9BZBKCrQl9QqNwWCUviXxgNzMLQgXOoJLmDygH8hLSKXGMIfBeSZD-UpxefrvjaLcdjFGE2fX93Bz_atr2uu_BfGQBPcylTudOPmFFDgsDo_ki6V4kaK3W1YgB513XBZwfiHr2fpYiP5XgAF9pLAeQ73xxqk8aLOhN5d7f9u9XGMtLaeeV878MmBJoXvyrTj_nlsHi1fjdTj493CP7dcuILi_63s0mryHLb_S2sHs08d2VxrFi7kgUu7LSX6TD2Ag1jjRV6it1OtQk7OTlAf5z_wGlx4zrmCNENJ3_LbA";

        // Construct the URL with the JWT token as a parameter
        const loginUrl = `https://login.circle.so/sign_in?request_host=communitrade.tradersunited.org&token=${jwtToken}`;

        // Redirect the user to the login page with the JWT token
        window.location.href = loginUrl;
    </script>

    <script>
        // Function to get query parameters from URL
        function getQueryParam(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        // Get the 'token' from the URL
        const jwtToken = getQueryParam('token');

        // Check if the token exists
        if (jwtToken) {
            // console.log("JWT Token: ", jwtToken);
            // You can now use the token for authentication or other purposes
            // Define your community domain and access token
            const apiURL = '/api/headless/v1/cookies';

            // Function to inject cookies
            function injectCookies(jwtToken) {
                fetch(apiURL, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(function(response) {
                    if (!response.ok) {
                        console.error('Failed to inject cookies', response.status);
                        return Promise.reject('Failed request');
                    }
                    return response.json();  // Parse the JSON from the response
                })
                .then(function(data) {
                    console.log(data.message);  // "Cookies generated"

                    refreshWebsite();

                })
                .catch(function(error) {
                    console.error('Error during cookie injection', error);
                });
            }

            function refreshWebsite() {
                window.location.reload();
            }

            // Call the function to inject cookies
            injectCookies(jwtToken);
        } else {
            console.log("No token");
        }
    </script> -->
<!-- 
    <script type="text/javascript" id="zsiqchat">
        var $zoho = $zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            widgetcode: "siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e", 
            values: {}, 
            ready: function() {}
        };
        var d = document;
        var s = d.createElement("script");
        s.type = "text/javascript";
        s.id = "zsiqscript";
        s.defer = true;
        s.src = "https://salesiq.zohopublic.com/widget";
        var t = d.getElementsByTagName("script")[0];
        t.parentNode.insertBefore(s, t);
        </script>

<script>
    $zoho.salesiq.ready = function() {
        // Configure the tracking banner content
        $zoho.salesiq.privacy.trackingbannercontent({
            'description': 'TRU uses cookies to ensure a smooth browsing experience, analyze site traffic, and automate necessary processes.',
            'acceptbutton': 'Accept All',
            'declinebutton': 'Preferences',
            'policytextandlink': {
                'text': 'Check Cookie Policy',
                'link': 'https://tradersunited.org/cookie-policy'
            }
        });

        // Hide the float button on all pages
        $zoho.salesiq.floatbutton.visible("hide");
        // Close the chat window on other pages
        $zoho.salesiq.chatwindow.visible("hide");

        // Show the float button on Dispute Resolution page, any page under /user/,
        // or on the Communitrade subdomain
        if (
            window.location.href === "https://tradersunited.org/dispute-resolution" || 
            window.location.href.startsWith("https://tradersunited.org/user/") || 
            window.location.href.startsWith("https://communitrade.tradersunited.org")
        ) {
            $zoho.salesiq.floatbutton.visible("show");
            $zoho.salesiq.chatwindow.visible("show");
        } 
    };
</script> -->
<!-- 

<script>
    // Create a loader element dynamically
    function createLoader() {
        const loader = document.createElement('div');
        loader.id = 'loader';
        loader.style.position = 'fixed';
        loader.style.top = '0';
        loader.style.left = '0';
        loader.style.width = '100%';
        loader.style.height = '100%';
        loader.style.backgroundColor = '#fff';
        loader.style.zIndex = '9999';
        loader.style.textAlign = 'center';
        loader.innerHTML = '<div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"><p>Loading...</p></div>';
    document.body.appendChild(loader); // Append to head
}

    // Function to get query parameters from URL
    function getQueryParam(param) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(param);
    }

    // Get the current URL
    const currentURL = window.location.href;

    // Function to check if the current domain matches the target domain
    function isValidDomain() {
        const targetDomain = "login.circle.so";
        const currentDomain = new URL(currentURL).hostname;
        return currentDomain === targetDomain;
    }

    // Function to validate the JWT token
    function isValidJwtToken(token) {
        // Add your JWT validation logic here (e.g., check if it is a valid format)
        // For simplicity, we are only checking if the token exists in this case
        return token !== null && token.length > 0;
    }

    // Get the 'token' from the URL
    const jwtToken = getQueryParam('token');

    // Perform domain validation
    if (!isValidDomain()) {
        console.log('Invalid domain. This script only runs on login.circle.so');
    } else if (!isValidJwtToken(jwtToken)) {
        // Check for the specific URL to skip the redirect
        if (currentURL === 'https://login.circle.so/auth/otp_confirmations/new?request_host=communitrade.tradersunited.org') {
            console.log('Staying on the OTP confirmation page, no redirect.');
        } else {
            // Perform JWT token validation
            console.log('Invalid or missing JWT token.');
            // Redirect to login page if the token is invalid or missing
            window.location.href = "https://tradersunited.org/user/logout";
        }
    } else {
document.addEventListener("DOMContentLoaded", function() {
        createLoader();
        
        // If both validations pass, proceed with the cookie injection
        const apiURL = '/api/headless/v1/cookies';

        // Function to inject cookies
        function injectCookies(jwtToken) {
            fetch(apiURL, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Content-Type': 'application/json'
                }
                withCredentials: true
            })
            .then(function(response) {
                const setCookieHeader = response.headers['set-cookie'];
                console.log(setCookieHeader); // Log the Set-Cookie header value
                if (!response.ok) {
                    console.error('Failed to inject cookies', response.status);
                    return Promise.reject('Failed request');
                }
                return response.json();  // Parse the JSON from the response
            })
            .then(function(data) {
                console.log(data.message);  // "Cookies generated"
                refreshWebsite();
            })
            .catch(function(error) {
                console.error('Error during cookie injection', error);
            });
        }

        function refreshWebsite() {
            window.location.reload();
        }

        // Call the function to inject cookies after validation
        injectCookies(jwtToken);
	});
    }

</script> -->

</body>
</html>
