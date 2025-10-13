<?php
$allowed_ipv6 = [
    '2804:71d4:a085:6a40:3ce1:41c8:b48f:14c9', // Eliseu
    'fe80::703:5a31:75de:9d3a%6', // Cogent 
    // Add more IPv6 IPs as needed
    // You can use this https://whatismyipaddress.com/ website to get your IPV6
];

$allowed_ipv4 = [
    '187.121.163.172', // Eliseu  
    '61.245.23.250',
    '136.158.83.139',
    '83.118.90.225',
    '136.158.2.61',
'192.168.100.142'
    // Add more IPv4 IPs as needed
    // You can use this https://whatismyipaddress.com/ website to get your IPV4
];

// Cloudflare acts as a proxy between our visitors and our server.
// This means that the IP addresses our server sees are the IPs of Cloudflare, not the real IPs of our visitors.
// To get the real client IP, we need to use the HTTP headers that Cloudflare provides, such as CF-Connecting-IP.

if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
    $client_ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
} elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    // Sometimes, the real IP might be in the X-Forwarded-For header, especially if there are multiple proxies
    $client_ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
} else {
    // Fallback to REMOTE_ADDR if no proxy headers are set
    $client_ip = $_SERVER['REMOTE_ADDR'];
}

// Ensure we are checking against both IPv6 and IPv4 formats
$allowed_ipv6 = array_map('strtolower', $allowed_ipv6);
$allowed_ipv4 = array_map('strtolower', $allowed_ipv4);
$client_ip = strtolower($client_ip);

// Check if the client IP is IPv6
if (filter_var($client_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
    // Check if the client IP is in the allowed IPv6 list
    if (!in_array($client_ip, $allowed_ipv6)) {
        // Send a 403 Forbidden response and terminate the script
        header('HTTP/1.0 403 Forbidden');
        echo 'You are not allowed to access this page.';
        exit;
    }
} elseif (filter_var($client_ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
    // Check if the client IP is in the allowed IPv4 list
    if (!in_array($client_ip, $allowed_ipv4)) {
        // Send a 403 Forbidden response and terminate the script
        header('HTTP/1.0 403 Forbidden');
        echo 'You are not allowed to access this page.';
        exit;
    }
} else {
    // If the IP is neither IPv6 nor IPv4, send a 403 Forbidden response
    header('HTTP/1.0 403 Forbidden');
    echo 'Invalid IP address format.';
    exit;
}
?>