<div class="Page-transaction-notification-div col-12">
    <div>
        <span class="fw-bold">Your transaction history is currently empty.</span> Once you complete a transaction, it will appear here for your reference.
    </div>
</div>


<!-- <div class="row">
    <?php if($userInfo->verification_status == 0): ?>
        <div class="Page-Membership-email-div col-12">
            <div><span class="fw-bold">Your account is not yet fully verified.</span> Please update your account information to enjoy all TRU membership benefits. <a href="/user/account-settings" onclick="updateCurrentPage()">Click here to proceed to update your information.</a></div>
        </div>
    <?php endif; ?>
    <div class="Page-affliate-div-img col-12 d-flex">
        <div class="Page-affliate-body-img-container m-auto">
            <object data="<?php echo e(asset ('assets/images/user/Dashboard-affiliate/affiliate-lock.webp')); ?>" width="200" height="200"> </object>
        </div>
    </div>

    <div class="Page-affliate-div-img col-12 d-flex">
        <div class="Page-affliate-body-txt-container m-auto">
            <div class="Page-affliate-body-txt text-center">
                Your account is not signed up in the <br> <span class="fw-bold">TRU Affiliate Program</span>
            </div>
        </div>
    </div>

    <button class="btn affiliate-login-btn d-flex mx-auto">
        <svg class="spinner m-auto" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M13.2264 2.71304C13.2264 2.09644 12.7997 1.65601 12.2024 1.65601C11.6051 1.65601 11.1357 2.09644 11.1357 2.71304V6.85308C11.1357 7.46968 11.6051 7.95416 12.2024 7.95416C12.7997 7.95416 13.2264 7.46968 13.2264 6.85308V2.71304ZM9.72785 7.33758L7.38119 3.99031C7.03985 3.50584 6.39985 3.41776 5.93052 3.7701C5.46119 4.12244 5.37585 4.78309 5.71719 5.26756L8.06385 8.61483C8.27718 8.92313 8.53318 9.05526 8.87452 9.05526C9.72785 9.05526 10.2399 8.04227 9.72785 7.33758ZM2.73058 10.6407C2.17591 10.4646 1.87725 9.84796 2.04791 9.2754C2.21858 8.70284 2.81592 8.39454 3.37058 8.57071L7.16792 9.84796C7.72259 10.0241 8.02125 10.6407 7.85059 11.2133C7.72259 11.6537 7.25325 11.962 6.82659 11.962C6.73876 11.962 6.69111 11.9413 6.6285 11.914C6.59986 11.9016 6.56809 11.8878 6.52792 11.8739L2.73058 10.6407ZM7.16792 15.4855C7.72259 15.3093 8.02125 14.6927 7.85059 14.1202C7.67992 13.5476 7.08259 13.2393 6.52792 13.4155L2.73058 14.6927C2.17591 14.8689 1.87725 15.4855 2.04791 16.058C2.17591 16.4985 2.60258 16.8068 3.02925 16.8068C3.15725 16.8068 3.24258 16.8068 3.37058 16.7627L7.16792 15.4855ZM9.51448 16.4985C9.98381 16.8508 10.0691 17.5115 9.72781 17.996L7.38115 21.3432C7.16781 21.6515 6.86915 21.7837 6.52782 21.7837C5.67448 21.7837 5.20515 20.7707 5.71715 20.066L8.06381 16.7187C8.40515 16.2342 9.04514 16.1461 9.51448 16.4985ZM13.2264 18.4804C13.2264 17.8638 12.7997 17.3794 12.2024 17.3794C11.6051 17.3794 11.1357 17.8638 11.1357 18.4804V22.5764C11.1357 23.193 11.6051 23.6775 12.2024 23.6775C12.7997 23.6775 13.2264 23.193 13.2264 22.5764V18.4804ZM16.3411 16.7187L18.6878 20.066C19.1998 20.7707 18.6878 21.7837 17.8345 21.7837C17.4931 21.7837 17.2371 21.6515 17.0238 21.3432L14.6771 17.996C14.3358 17.5115 14.4211 16.8508 14.8905 16.4985C15.3598 16.1461 15.9998 16.2342 16.3411 16.7187ZM22.3572 16.0581C22.5279 15.4855 22.2292 14.8689 21.6746 14.6927L17.8772 13.4155C17.3226 13.2393 16.7252 13.5476 16.5546 14.1202C16.3839 14.6927 16.6826 15.3093 17.2372 15.4855L21.0346 16.7627C21.1626 16.8068 21.2052 16.8068 21.3332 16.8068C21.7599 16.8068 22.2292 16.4985 22.3572 16.0581ZM16.5546 11.2133C16.3839 10.6407 16.6826 10.0241 17.2372 9.84797L21.0346 8.57072C21.5892 8.39455 22.1866 8.70285 22.3572 9.27541C22.5279 9.84797 22.2292 10.4646 21.6746 10.6407L17.8772 11.8739C17.8505 11.8831 17.8257 11.8923 17.8019 11.9011L17.8019 11.9011C17.7117 11.9345 17.6372 11.962 17.5359 11.962C17.1092 11.962 16.6826 11.6537 16.5546 11.2133ZM14.6773 7.33758C14.1653 8.04227 14.6346 9.05526 15.488 9.05526C15.8293 9.05526 16.128 8.92313 16.3413 8.61483L18.688 5.26756C19.0293 4.78309 18.944 4.12244 18.4746 3.7701C18.0053 3.41776 17.3653 3.50584 17.024 3.99031L14.6773 7.33758Z" fill="white"/>
        </svg>
        <div class="affiliate-login-btn-txt m-auto">Sign-In</div>
    </button>

</div>

<script>
    function updateCurrentPage() {
        localStorage.setItem('currentPage', 'Verification');
    }
</script> --><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\tru-international\resources\views/pages/user/components/dashboard/affiliate.blade.php ENDPATH**/ ?>