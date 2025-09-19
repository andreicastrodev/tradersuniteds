<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, maximum-scale=1, minimum-scale=1"> -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

        <title><?php echo e($title); ?></title>
        <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>" type="image/x-icon"/>
        <link rel="preload" href="https://tradersunited.org/assets/font/Jqz55SSPQuCQF3t8uOwiUL-taUTtap9Gayo.woff2" as="font" type="font/woff2" crossorigin="anonymous">
        <?php echo $__env->yieldContent('additional-head-content'); ?>
        <?php if(!empty($meta_description)): ?>
            <meta name="description" content="<?php echo e($meta_description); ?>">
        <?php endif; ?>
        <meta name="ahrefs-site-verification" content="04f3582c57c22b284322904004fefed6215b71a67fa5469227af19845036263c">
        <?php echo $__env->make('pages.components.bootstrap', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages.components.pages.auth.auth_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <style>
            body {
                touch-action: manipulation;
                overflow-x: hidden;
            }
        </style>

        <script>    
            if (window.location.href.endsWith('#')) {       
                window.location.href = window.location.href.slice(0, -1);
            }
        </script>
    </head>
    <body>
        <?php echo $__env->yieldContent('content'); ?>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

    <script>
        // Function to get the value of a query parameter by name
        function getQueryParam(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
        }

        // Get the value of 'afsrc' from the URL
        const afsrcValue = getQueryParam('afsrc');

        // Save the value in a cookie if it exists
        if (afsrcValue) {
            document.cookie = `afsrc=${afsrcValue}; path=/; max-age=86400`; // Cookie lasts for 1 day (86400 seconds)
            // console.log(`Cookie set: afsrc=${afsrcValue}`);
        } else {
            // console.log('afsrc parameter not found in the URL.');
        }
    </script>
    <script>
        // Use DOMContentLoaded to ensure the DOM is fully loaded before running the script
        document.addEventListener("DOMContentLoaded", function() {
            const currentDomain = window.location.hostname;
            const previousPage = document.referrer;
            const goBackButton = document.getElementById('go-back-button');

            if (!previousPage || new URL(previousPage).hostname !== currentDomain) {
                // If there's no referrer or it's from a different domain, change the button text
                goBackButton.textContent = "Explore TRU Members Benefits";
                goBackButton.setAttribute('href', '/');
                goBackButton.onclick = function() {
                    window.location.href = '/';
                };

                // Change the background if the text is "Explore TRU Members Benefits"
                goBackButton.style.background = 'linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%)';
            }
        });

        function goBack() {
            const previousPage = document.referrer;
            if (previousPage && new URL(previousPage).hostname === window.location.hostname) {
                // If the referrer is from the same domain, go back to the previous page
                window.history.back();
            } else {
                // Otherwise, go to the homepage
                window.location.href = "/";
            }
        }
    </script>

    <script>
        document.addEventListener('gesturestart', function (e) {
        e.preventDefault();
        });
        document.addEventListener('gesturechange', function (e) {
        e.preventDefault();
        });
        document.addEventListener('gestureend', function (e) {
        e.preventDefault();
        });
    </script>

    <!-- <script>
        window.$zoho = window.$zoho || {};
        $zoho.salesiq = $zoho.salesiq || {
            ready: function () {
                $zoho.salesiq.chatwindow.visible("hide");
                $zoho.salesiq.floatbutton.visible("hide");   
                $zoho.salesiq.chat.logo("https://css.zohocdn.com/salesiq/RESOURCE_BUNDLES/embedcw/ASSETS_V6/images/svg/siq_bot_DDiWYKIS3DYGjSxjjm3NMlCun86jdk9o992-hdDGGonDGcZv6z0-4DW-8-Gk57FG_.svg");
            }
        };
    </script>
    <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siqf582a778b58cb4b073625c4258b58c3dacbcf64db7c4207130c3746ad1aa3d1e" defer></script>

    <script>
        window.addEventListener('load', function() {
            (function(c,l,a,r,i,t,y){
                c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
                t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
                y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
            })(window, document, "clarity", "script", "mywl6r6dwz");

            (function(w,d,s,l,i){
                w[l]=w[l]||[];
                w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});
                var f=d.getElementsByTagName(s)[0], j=d.createElement(s), dl=l!='dataLayer'?'&l='+l:'';
                j.async=true;
                j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
                f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-5LRR3TGP');
        });
    </script>

    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '953003186568550');
        fbq('track', 'PageView');
    </script>

    <noscript>
        <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=953003186568550&ev=PageView&noscript=1"/>
    </noscript>

    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5LRR3TGP" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript> -->
</html><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/header/auth.blade.php ENDPATH**/ ?>