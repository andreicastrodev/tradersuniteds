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
    @if($userInfo->verification_status == 0)
        <div class="Page-Membership-email-div col-12">
            <div><span class="fw-bold">Your account is not yet fully verified.</span> Please update your account information to enjoy all TRU membership benefits. <a href="/user/account-settings" onclick="updateCurrentPage()">Click here to proceed to update your information.</a></div>
        </div>
    @endif
    <div class="No-Activity-message text-center">
        No Announcement found.
    </div>
</div>

<script>
    function updateCurrentPage() {
        localStorage.setItem('currentPage', 'Verification');
    }
</script>