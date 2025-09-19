<div class="row">
    @if($userInfo->verification_status == 0)
        <div class="Page-Membership-email-div col-12">
            <div><span class="fw-bold">Your account is not yet fully verified.</span> Please update your account information to enjoy all TRU membership benefits. <a href="/user/account-settings" onclick="updateCurrentPage()">Click here to proceed to update your information.</a></div>
        </div>
    @endif


    <div class="Page-Membership-body-info-div col-12 d-flex">
        <div class="w-100 my-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center fw-bold">ID</th>
                        <th scope="col" class="text-center fw-bold">Date</th>
                        <th scope="col" class="text-center fw-bold">Type</th>
                        <th scope="col" class="text-center fw-bold">Description</th>
                        <th scope="col" class="text-center fw-bold">Amount</th>
                        <th scope="col" class="text-center fw-bold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row" class="fw-bold align-text-center">1854478​</th>
                        <td class="text-align-center">2024-01-01, 15:34</td>
                        <td class="text-align-center">Life-time Subscription</td>
                        <td class="text-align-center">Member Subscription Annual</td>
                        <td class="text-align-center">$1</td>
                        <td class="cancel-transaction text-align-center">Cancelled</td>
                    </tr>
                    <tr>
                        <th scope="row" class="fw-bold">1854478​</th>
                        <td>2024-01-01, 15:34</td>
                        <td>Subscription</td>
                        <td>Member Subscription</td>
                        <td>$489</td>
                        <td class="successful-transaction">Successful</td>
                    </tr>
                    <tr>
                        <th scope="row" class="fw-bold">1854478​</th>
                        <td>2024-01-01, 15:34</td>
                        <td>Subscription</td>
                        <td>Member Subscription</td>
                        <td>$999,999</td>
                        <td class="pending-transaction">pending</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
 
</script>