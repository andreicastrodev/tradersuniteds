

<?php $__env->startSection('content'); ?>

<div class="alert-pop-up d-flex">
    <div class="d-flex alert-pop-up-btn">
        <span class="my-auto">
            <svg id="loading-circle" width="18" height="18" viewBox="0 0 18 18">
                <circle class="text-lightest" opacity="0.5" stroke-width="1.75" stroke="currentColor" fill="transparent" r="8.125" cx="9" cy="9"></circle>
                <circle class="text-light !text-circle-button" stroke-width="1.75" stroke-dasharray="51.050880620834135" stroke-dashoffset="51.050880620834135" stroke-linecap="round" transform="rotate(-90 9 9)" stroke="currentColor" fill="transparent" r="8.125" cx="9" cy="9"></circle>
            </svg>
            <svg fill="#000000" width="20" height="20" viewBox="0 0 24 24" id="check-mark-circle" data-name="Flat Color" xmlns="http://www.w3.org/2000/svg" class="icon flat-color">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <circle id="primary" cx="12" cy="12" r="10" style="fill: #ffffff;"></circle>
                    <path id="secondary" d="M11,15.5a1,1,0,0,1-.71-.29l-3-3a1,1,0,1,1,1.42-1.42L11,13.09l4.29-4.3a1,1,0,0,1,1.42,1.42l-5,5A1,1,0,0,1,11,15.5Z" style="fill: #2B2E33;"></path>
                </g>
            </svg>
        </span>
        <span class="my-auto ms-2 alert-pop-up-txt"></span>
    </div>
</div>

<div class="Page-header">
    <style>
        .main {
            /* height: 100vh; */
            position: relative;
        }
        .Page-header {
        min-height: 252.4px;
        width: 100%;
        background-color: #fff;
        display: flex;
        flex-direction: column;
        border-radius: 5px 5px 0px 0px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
        }
        .Page-Nav {
            height: 40px;
            padding-left: 5px;
            padding-right: 5px;
        }
        .Page-Membership,
        .Page-Activity,
        .Page-Affiliate {
            padding: 10px 0px;
            text-align: center;
            color: #414141;
            font-size: 14px;
            font-style: normal;
            font-weight: 600;
            line-height: normal; 
            letter-spacing: 0.4px;
            cursor: pointer;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .Page-link:hover {
            background-color: rgba(15, 20, 25, 0.1);
        }
        .active-page-link {
            transition: 0.3s ease-in-out;
            border-bottom: 5px solid #1681C2;
        }
        .Page-loader-body {
            padding: 20px 24px ;
            height: calc(100vh - 268.4px);
            overflow-y: auto;
            background: #fff;
            border-radius: 0px 0px 5px 5px;
            box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
        }
        .Page-Membership-body,
        .Page-Activity-body,
        .Page-Affiliate-body {
            padding: 16px 12px ;
            height: calc(100vh - 268.4px);
            overflow-y: auto;
            display: none;
            background: #fff;
            border-radius: 0px 0px 5px 5px;
            box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;

        }
        .user-name-profile {
            color: #414141;
            font-size: 18px;
            font-style: normal;
            font-weight: 600;
            line-height: 24px; 
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .user-id-profile {
            color: #19283a;
            font-size: 14px;
            font-style: normal;
            font-weight: 400;
            line-height: 24px; 
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;  
        }
        .user-info-title {
            color: #19283a;
            font-size: 14px;
            font-style: normal;
            font-weight: 700;
            line-height: 24px; 
            letter-spacing: 0.28px;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .user-info-description {
            color: #19283a;
            font-size: 12px;
            font-style: normal;
            font-weight: 400;
            line-height: 20px; 
            letter-spacing: normal;

            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .dashboard_header {
            display: flex;
            flex-direction: column;
            margin-top: 12px;
        }
        .communitrade_img {
            width: 96px;
            height: 96px;
            overflow: hidden;
            border-radius: 50%;
            box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;
            margin-bottom: 12px;
        }
        .tag-name {
            width: auto;
            height: 22.4px;
            color: #131313;
            padding: 2.7px 10px;
            border-radius: 10px;
            text-align: center;
            font-size: 12px;
            font-style: normal;
            font-weight: 600;
            line-height: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        @media (max-width: 992px) {
            .Page-Membership-body, .Page-Activity-body, .Page-Affiliate-body {
                height: calc(100vh - 325px);
                max-height: 100vh;
                
            }
            .main {
                height: 100%;

            }
        }
        @media (max-width: 500px) {
            .Page-Membership, .Page-Activity, .Page-Affiliate {
                font-size: 10px;
            }
            
            /* .Page-Membership-body, .Page-Activity-body, .Page-Affiliate-body {
                padding: 16px 12px 72px;
            } */
        }
        .swal2-footer {
            color: #414141;
            font-size: 14px !important;
            font-style: normal;
            font-weight: 400;
            line-height: 24px;
            letter-spacing: normal;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
        .Page-transaction-notification-div {
            border-radius: 12px;
            background: #F3F3F3;
            width: 100%;
            padding: 12px 12px;
            margin-bottom: 16px;
            font-size: 12px;
            font-style: normal;
            font-weight: 400;
            line-height: normal;
            letter-spacing: 0.28px;
            font-family: "Schibsted Grotesk", sans-serif;
            font-optical-sizing: auto;
        }
    </style>
    <div class="dashboard_header">
        <div class="communitrade_img mx-auto">
            <?php if(!empty($communityInfo['avatar_url'])): ?>
                <img class="w-100" src="<?php echo e(!empty($communityInfo['avatar_url']) ? 'https://communitrade.tradersunited.org/' . $communityInfo['avatar_url'] : asset('assets/images/user/user/default_person.webp')); ?>" alt="">
            <?php else: ?>
                <img class="w-100" src="<?php echo e(asset('assets/images/user/user/default_person.webp')); ?>" alt="Default Avatar">
            <?php endif; ?>
        </div>

        <div>
            <div class="user-name-profile text-center"><?php echo e($communityInfo['first_name']); ?> <?php echo e($communityInfo['last_name']); ?></div>
            <div class="user-id-profile text-center">TRU ID: <?php echo e($user_id); ?></div>
        </div>
        <div class="container-communitrade-member-tags d-flex justify-content-center" style="flex-wrap: wrap;">
        <?php $__currentLoopData = $communityInfo['member_tags']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                // Determine text color based on background color
                $textColor = $tag['color'] === '#ffffff' ? '#414141' : '#ffffff'; // Assuming you want white text for any color other than white
            ?>

            <div id="<?php echo e($tag['id']); ?>" class="m-2 communitrade-member-tag d-flex" style="background: <?php echo e($tag['color']); ?>; padding: 3px 10px; border-radius: 999px; box-shadow: rgba(0, 0, 0, 0.05) 0px 0px 0px 1px;">
                <div class="tag-image d-flex">
                    <?php if($tag['custom_emoji_url']): ?>
                        <img class="my-auto" src="<?php echo e($tag['custom_emoji_url']); ?>" alt="" width="14">
                    <?php else: ?>
                        <img class="my-auto" src="default-image-url.png" alt="" width="14">
                    <?php endif; ?>
                </div>
                <!-- <div class="tag-name my-auto" style="color: <?php echo e($textColor); ?>;">
                    <?php echo e($tag['name']); ?>

                </div> -->
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

    <div class="Page-Nav row mt-auto">

        <div class="col-4">
                <div class="Page-link Page-Membership" onclick="togglePage('Membership')">Membership</div>
        </div>

        <div class="col-4">
                <div class="Page-link Page-Activity" onclick="togglePage('Activity')">Verification</div>
        </div>
        <div class="col-4">
                <div class="Page-link Page-Affiliate" onclick="togglePage('Affiliate')">Transaction</div>
        </div>
    </div>
</div>

<div class="Page-Body m-auto">
    <div class="Page-loader-body">
        <?php echo $__env->make('pages.user.components.loader', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>  
    <div class="Page-Membership-body">
        <?php echo $__env->make('pages.user.components.dashboard.membership', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>  

    <div class="Page-Activity-body">
        <?php echo $__env->make('pages.user.components.dashboard.activity', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="Page-Affiliate-body">
        <?php echo $__env->make('pages.user.components.dashboard.affiliate', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>


<script>

    window.onload = function() {
        const currentPage = localStorage.getItem('currentPage');
        if (currentPage && isValidPage(currentPage)) {
            togglePage(currentPage);
        } else {
            togglePage('Membership');
        }
    };

    function isValidPage(pageName) {
        const validPages = ['Membership', 'Activity', 'Affiliate'];
        return validPages.includes(pageName);
    }

    function togglePage(pageName) {
        const pageLinks = document.querySelectorAll('.Page-link');
        pageLinks.forEach(link => {
            link.classList.remove('active-page-link');
        });
        document.querySelector('.Page-' + pageName).classList.add('active-page-link');
        const pageBodies = document.querySelectorAll('.Page-Body > div');
        pageBodies.forEach(body => {
            body.style.display = 'none';
        });
        document.querySelector('.Page-' + pageName + '-body').style.display = 'block';
        localStorage.setItem('currentPage', pageName);
    }

</script>


<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.user_header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/user/dashboard.blade.php ENDPATH**/ ?>