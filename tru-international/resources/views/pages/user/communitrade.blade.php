<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Sharing via iframe</title>
</head>
<body>
    <!-- Hidden iframe to load the subdomain -->
    <iframe id="communitrade-iframe" style="display:none; border: 0; width: 100%; height: 100vh;" src="https://communitrade.tradersunited.org/c/?iframe=true"></iframe>

    <script>
        // Listen for messages from the iframe
        window.addEventListener("message", function(event) {
            // Ensure the message comes from the trusted domain
            if (event.origin === "https://communitrade.tradersunited.org") {
                // Log the cookies or any data sent by the iframe
                console.log("Cookies received:", event.data);
                
                // You can also store or manipulate the cookies as needed
                document.getElementById('cookie-display').innerText = event.data;
            }
        }, false);
    </script>

    <!-- Area to display cookies -->
    <h1>Received Cookies:</h1>
    <p id="cookie-display">No cookies received yet.</p>
</body>
</html>
