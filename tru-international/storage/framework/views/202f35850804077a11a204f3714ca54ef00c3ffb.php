<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<?php echo $__env->make('pages.components.modal.payment_modal_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="modal show" id="toggleMyModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <div class="modal-body" style="display: flex;flex-direction: column;">
            <input hidden id="annual-price-modal" class="form-control" type="number" aria-label="readonly input example" readonly>
            <input hidden id="two-year-price-modal" class="form-control" type="number" aria-label="readonly input example" readonly>

            <div class="d-flex">

                <div class="me-auto back-modal" id="back-modal">
                    <svg width="40" height="40" fill="#000000" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 100 100" enable-background="new 0 0 100 100" xml:space="preserve" stroke="#000000" stroke-width="0.6"><g id="SVGRepo_bgCarrier-1" stroke-width="0"></g><g id="SVGRepo_tracerCarrier-1" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier-1"> <g> <path d="M74.656,56.818c3.895,3.729,5.788,8.795,5.788,15.491c0,1.104,0.896,2,2,2s2-0.885,2-1.989 c0-7.736-2.362-13.91-7.022-18.369C66.646,43.639,46.325,44.551,30,45.269c-2.28,0.101-4.461,0.211-6.499,0.28L38.428,30.62 c0.781-0.781,0.781-2.047,0-2.828s-2.048-0.781-2.828,0L17.479,45.915c-0.375,0.375-0.586,0.884-0.586,1.414 s0.211,1.039,0.586,1.414l18.123,18.12c0.391,0.391,0.902,0.586,1.414,0.586s1.024-0.195,1.415-0.586 c0.781-0.781,0.781-2.048,0-2.828L24.142,49.75c1.915-0.11,3.932-0.261,6.033-0.354C44.919,48.748,65.114,47.688,74.656,56.818z"></path> </g> </g></svg>
                </div>

                <div class="ms-auto exit-modal" id="exit-modal">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier-2" stroke-width="0"></g><g id="SVGRepo_tracerCarrier-2" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier-2"> <path d="M6.75827 17.2426L12.0009 12M17.2435 6.75736L12.0009 12M12.0009 12L6.75827 6.75736M12.0009 12L17.2435 17.2426" stroke="#131313" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
                </div>
            </div>
            
            <div class="Purchase-modal-text-title"></div>
            <div class="Purchase-modal-text-paragraph"></div>
            <div class="row">
                <div class="Payment-Selected col-8">
                    <div class="selection-item d-flex" onclick="selectMembership('Modal-two-year-check')">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="Modal-two-year-check">
                            <label class="form-check-label" for="Modal-two-year-check">
                                Two Years Membership <span class="badge Payment-Selected-badge">SAVE 17%</span>
                            </label>
                        </div>
                        <div class="ms-auto d-flex">
                            <div class="annual-price my-auto"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="selection-item d-flex" onclick="selectMembership('Modal-annual-check')">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="flexRadioDefault" id="Modal-annual-check">
                            <label class="form-check-label" for="Modal-annual-check">
                                Annual Membership
                            </label>
                        </div>
                        <div class="ms-auto d-flex">
                            <div class="two-year-price my-auto"></div>
                        </div>
                    </div> 
                </div>

                <div class="Payment-method col-8">
                    <div class="Payment-method-title mb-2">Payment Method</div>
                        <div class="d-flex mb-2">
                            <div class="card-method mx-2 active-method">
                                Card
                            </div>

                            <div class="local-payment mx-2">
                                Local Payment
                            </div>      
                        </div>
                    <div class="Payment-method-title my-2">Details</div>

                    <div class="row"> 
                        <div class="mb-2 col-7"> 
                            <label for="card_number" class="form-label">Card Number*</label> 
                            <input type="text" class="form-control" id="card_number" placeholder="0000-0000-0000-0000" maxlength="19" oninput="formatCardNumber(this)"> 
                        </div> 
                        <div class="mb-2 col-5"> 
                            <label for="expiration_Date" class="form-label">Expiration Date*</label> 
                            <input type="text" class="form-control" id="expiration_Date" placeholder="MM/YYYY" maxlength="7" oninput="formatExpirationDate(this)"> 
                        </div>
                        <div class="mb-2 col-7"> 
                            <label for="card_holder_name" class="form-label">Cardholder Name*</label> 
                            <input type="text" class="form-control" id="card_holder_name" placeholder="Cardholder's Name"> 
                        </div> 
                        <div class="mb-2 col-5"> 
                            <label for="cvv" class="form-label">Security*</label> 
                            <input type="text" class="form-control" id="cvv" placeholder="CVV" maxlength="4" oninput="formatCVV(this)"> 
                        </div> 
                    </div>

                    <div class="Payment-method-title my-2">Billing Address</div>

                    
                    <?php if(auth()->guard()->guest()): ?>
                    <div class="row">
                        <input hidden type="tel" class="form-control" id="phone" name="phone" disabled>
                        <div class="mb-2 form-check col-12">
                            <input type="checkbox" class="form-check-input" id="default_address">
                            <label class="form-check-label form-label" for="default_address">Use Default Address</label>
                        </div>
                        <div class="mb-2 col-12">
                            <label for="address_line_1" class="form-label">Address Line 1</label>
                            <input type="text" class="form-control" id="address_line_1" placeholder="House name / Number">
                        </div>
                        <div class="mb-2 col-6">
                            <label for="state" class="form-label">State/Region</label>
                            <input type="text" class="form-control" id="state" placeholder="State">
                        </div>
                        <div class="mb-2 col-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city"  placeholder="City">
                        </div>
                        <div class="mb-2 col-6">
                            <label for="address-country" class="form-label">Country</label>
                            <select class="form-select" id="address-country" name="address-country"></select>
                        </div>
                        <div class="mb-2 col-6">
                            <label for="zip_code" class="form-label">Zip/ Postal Code</label>
                            <input type="text" class="form-control" id="zip_code" placeholder="Zip Code">
                        </div>
                    </div>

                    <?php else: ?>
                    <div class="row">
                        <input hidden type="tel" class="form-control" id="phone" name="phone" disabled>
                        <div class="mb-2 form-check col-12">
                            <input type="checkbox" class="form-check-input" id="default_address">
                            <label class="form-check-label form-label" for="default_address">Use Default Address</label>
                        </div>
                        <div class="mb-2 col-12">
                            <label for="address_line_1" class="form-label">Address Line 1</label>
                            <input type="text" class="form-control" id="address_line_1" value="<?php echo e($userInfo-> address_line_1); ?>" placeholder="House name / Number">
                        </div>
                        <div class="mb-2 col-6">
                            <label for="state" class="form-label">State/Region</label>
                            <input type="text" class="form-control" id="state" value="<?php echo e($userInfo-> state); ?>" placeholder="State">
                        </div>
                        <div class="mb-2 col-6">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" value="<?php echo e($userInfo-> city); ?>" placeholder="City">
                        </div>
                        <div class="mb-2 col-6">
                            <label for="address-country" class="form-label">Country</label>
                            <select class="form-select" id="address-country" name="address-country"></select>
                        </div>
                        <div class="mb-2 col-6">
                            <label for="zip_code" class="form-label">Zip/ Postal Code</label>
                            <input type="text" class="form-control" id="zip_code" value="<?php echo e($userInfo-> zip_code); ?>" placeholder="Zip Code">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="Payment-summary col-4">
                    <div class="Payment-summary-title">Payment Summary</div>
                    <hr>
                    <div class="d-flex">
                        <div class="Payment-summary-txt">Total:</div>
                        <div class="Payment-summary-txt ms-auto" id="payment-summary-total"></div>
                    </div>
                    <div class="Payment-summary-sub-txt">Billed every year.</div>
                    <div class="Payment-summary-btn text-center" id="Payment-summary-btn">Proceed</div>
                    <div class="my-2 form-check col-12 Payment-authorization-checkbox">
                        <input type="checkbox" class="form-check-input Authorize_checkbox" id="Authorize_checkbox">
                        <label class="verify-terms-check-label" for="Authorize_checkbox">I give permission for TradersUnited to charge my account automatically until I decide to cancel my subscription. I confirm that I have read and agree to the TradersUnited <a href="/terms-of-use">Terms of Use</a> and <a href="/privacy-policy">Privacy Policy.</a></label>
                    </div>
                    <div>
                        <button class="Payment-submit-btn text-center w-100" onclick="validateForm()" id="Payment-submit-btn" disabled>Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</div>

<script async src="https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/intlTelInput.min.js" defer></script>

<script defer>
    document.addEventListener('DOMContentLoaded', function() {
        const twoYearCheck = document.getElementById('Modal-two-year-check');
        const annualCheck = document.getElementById('Modal-annual-check');
        const paymentSummaryTotal = document.getElementById('payment-summary-total');
        window.selectMembership = function(id) {
            document.getElementById(id).checked = true;
            const twoYearValue = document.getElementById('two-year-price-modal').value;
            const annualValue = document.getElementById('annual-price-modal').value;
            if (twoYearCheck.checked) {
                paymentSummaryTotal.innerHTML = `US $${twoYearValue}/year`;
            } else if (annualCheck.checked) {
                paymentSummaryTotal.innerHTML = `US $${annualValue}/year`;
            }
        };
        const countryData = window.intlTelInputGlobals.getCountryData();
        const phoneInput = document.querySelector("#phone");
        const addressDropdown = document.querySelector("#address-country");
        for (let i = 0; i < countryData.length; i++) {
            const country = countryData[i];
            const optionNode = document.createElement("option");
            optionNode.value = country.iso2;
            const textNode = document.createTextNode(country.name);
            optionNode.appendChild(textNode);
            addressDropdown.appendChild(optionNode);
        }
        const defaultAddressCheckbox = document.getElementById('default_address');
        const inputs = [
            document.getElementById('address_line_1'),
            document.getElementById('state'),
            document.getElementById('city'),
            document.getElementById('zip_code')
        ];
        function updateInputs() {
            if (defaultAddressCheckbox.checked) {
                inputs.forEach(input => {
                    if (input.tagName === 'SELECT') {
                    } else {
                        input.value = input.getAttribute('data-default');
                        input.disabled = true;
                        addressDropdown.disabled = true;
                        <?php if(auth()->guard()->guest()): ?>
                            addressDropdown.value = iti.getSelectedCountryData().iso2;
                        <?php else: ?> 
                            addressDropdown.value = `<?php echo e($userInfo-> country_code); ?>`
                        <?php endif; ?>
                    }
                });
            } else {
                inputs.forEach(input => {
                    input.value = '';
                    input.disabled = false;
                    addressDropdown.disabled = false;
                    addressDropdown.value = iti.getSelectedCountryData().iso2;

                });
            }
        }
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "auto",
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@20.0.5/build/js/utils.js"
        });
        phoneInput.addEventListener('countrychange', () => {
            addressDropdown.value = iti.getSelectedCountryData().iso2;
        });
        addressDropdown.addEventListener('change', () => {
            iti.setCountry(addressDropdown.value);
        });
        inputs.forEach(input => {
            input.setAttribute('data-default', input.value);
        });
        defaultAddressCheckbox.addEventListener('change', updateInputs);
        updateInputs();
        document.getElementById('Authorize_checkbox').addEventListener('change', function() {
            const submitButton = document.getElementById('Payment-submit-btn');
            submitButton.disabled = !this.checked;
        });
    });
</script>

<script defer>
    function formatCardNumber(input) {
        const value = input.value.replace(/\D/g, '');
        const formattedValue = value.match(/.{1,4}/g)?.join('-') || '';
        input.value = formattedValue;
    }
    function formatExpirationDate(input) {
        const value = input.value.replace(/\D/g, '');
        const month = value.substring(0, 2);
        const year = value.substring(2, 6);
        input.value = (month ? month : '') + (year ? '/' + year : '');
    }
    function formatCVV(input) {
        input.value = input.value.replace(/\D/g, '');
    }
    function validateForm() {
        const cardNumber = document.getElementById('card_number').value;
        const expirationDate = document.getElementById('expiration_Date').value;
        const cardHolderName = document.getElementById('card_holder_name').value;
        const cvv = document.getElementById('cvv').value;
        const address_line_1 = document.getElementById('address_line_1').value;
        const state = document.getElementById('state').value;
        const city = document.getElementById('city').value;
        const country = document.getElementById('address-country').value;
        const zip_code = document.getElementById('zip_code').value;
        const cardNumberPattern = /^\d{4}-\d{4}-\d{4}-\d{4}$/;
        const expirationDatePattern = /^(0[1-9]|1[0-2])\/\d{4}$/;
        const cvvPattern = /^\d{3,4}$/;
        if (!cardNumberPattern.test(cardNumber)) {
            alert('Please enter a valid card number in the format 0000-0000-0000-0000.');
            return false;
        }
        if (!expirationDatePattern.test(expirationDate)) {
            alert('Please enter a valid expiration date in the format MM/YYYY.');
            return false;
        }
        if (cardHolderName.trim() === '') {
            alert('Please enter the cardholder name.');
            return false;
        }
        if (!cvvPattern.test(cvv)) {
            alert('Please enter a valid CVV (3 or 4 digits).');
            return false;
        }
        if (address_line_1.trim() === '') {
            alert('Please enter the address line 1.');
            return false;
        }
        if (state.trim() === '') {
            alert('Please enter the state.');
            return false;
        }
        if (city.trim() === '') {
            alert('Please enter the city.');
            return false;
        }
        if (country.trim() === '') {
            alert('Please enter the country.');
            return false;
        }
        if (zip_code.trim() === '') {
            alert('Please enter a valid zip code.');
            return false;
        }
        alert('Form submitted successfully!');
        return true;
    }
</script>


<?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/payment/modal-payment.blade.php ENDPATH**/ ?>