
<style>
    .No-Activity-message {
        color: #414141;
        font-size: 15px;
        font-style: normal;
        font-weight: 400;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Page-Activity-row-text-date {
        font-size: 12px;
        font-style: normal;
        font-weight: 300;
        line-height: 24px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
        color: #414141;
    }
    .Page-Activity-row-text {
        margin-left: 23px;
    }
    .Page-Activity-row-text-title {
        color: #414141;
        font-size: 16px;
        font-style: normal;
        font-weight: 700;
        line-height: 24px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Page-Activity-row-text-body {
        color: #414141;
        font-size: 14px;
        font-style: normal;
        font-weight: 300;
        line-height: 24px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Page-Activity-row-text-footer {
        font-size: 16px;
        font-style: normal;
        font-weight: 600;
        line-height: 24px;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }
    .Page-Activity-row-text-footer .pending {
        color: #E7AA2E;
    }
    .Page-Activity-row-text-footer .review {
        color: #68D25A;
    }
    .Page-Activity-row {
        padding: 10px;
        text-decoration: none;
        border-bottom: 1px solid rgb(239, 243, 244);
        transition: 0.1s ease-in-out;
    }
    .Page-Activity-row:hover{
        background-color: #F4F4F4;
    }
</style>


<div class="row">
    <?php if($userInfo->verification_status == 0): ?>
        <div class="Page-Membership-email-div col-12">
            <div><span class="fw-bold">Your account is not yet fully verified.</span> Please update your account information to enjoy all TRU membership benefits. <a href="/user/account-settings" onclick="updateCurrentPage()">Click here to proceed to update your information.</a></div>
        </div>
    <?php endif; ?>

    <?php if($userActivity->count() > 0): ?>
        <?php $__currentLoopData = $userActivity->sortByDesc('created_date'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activityLog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="Page-Activity-row col-12">
            <div class="w-100">
                <div class="Page-Activity-content d-flex">
                    <div class="Page-Activity-row-img">
                        <svg  width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="33.5" cy="33.5" r="33.5" fill="#D9D9D9"/>
                            <path d="M20.736 39.92H22.024V43.112C21.492 43.168 20.736 43.196 19.728 43.196C16.704 43.196 14.94 41.768 14.94 38.632V31.576H12.476V28.44H14.94V24.688H19.028V28.44H21.912V31.576H19.028V38.044C19.028 39.304 19.588 39.92 20.736 39.92ZM31.6527 28.328C32.0447 28.328 32.4087 28.384 32.7727 28.468V31.912C32.3247 31.856 31.9327 31.828 31.6247 31.828C29.1607 31.828 27.3407 33.284 27.3407 36.56V43H23.2527V28.44H27.3407V31.968H27.4527C27.9847 29.728 29.4127 28.328 31.6527 28.328Z" fill="#414141"/>
                            <path d="M34.5192 43.28C33.1752 43.28 32.0552 42.188 32.0552 40.844C32.0552 39.5 33.1752 38.408 34.5192 38.408C35.8912 38.408 37.0112 39.5 37.0112 40.844C37.0112 42.216 35.8912 43.28 34.5192 43.28Z" fill="#E7AA2E"/>
                            <path d="M48.4906 28.44H52.5786V43H48.4906V39.948H48.3226C48.0426 41.46 46.5306 43.28 43.6746 43.28C40.7346 43.28 38.6626 41.292 38.6626 37.68V28.44H42.7506V36.7C42.7506 38.828 43.6466 39.892 45.4386 39.892C47.2586 39.892 48.4906 38.828 48.4906 36.7V28.44Z" fill="#1681C2"/>
                        </svg>
                    </div>
                    <div class="Page-Activity-row-text">
                        <div class="Page-Activity-row-text-title"><?php echo e($activityLog->title); ?></div>
                        <div class="Page-Activity-row-text-body">
                            <?php echo e($activityLog->message); ?>

                        </div>
                        <div class="Page-Activity-row-text-footer">
                            <span class="review">Review</span>
                        </div>
                        <span class="Page-Activity-row-text-date"><?php echo e($activityLog->created_date); ?></span>
                    </div>
                </div>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
        <div class="No-Activity-message text-center">
            No Notification found.
        </div>
    <?php endif; ?>
</div>

<script>
    function updateCurrentPage() {
        localStorage.setItem('currentPage', 'Verification');
    }
</script><?php /**PATH C:\Users\IT-PC\Desktop\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/user/components/notification/all.blade.php ENDPATH**/ ?>