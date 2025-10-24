<meta name="csrf-token" content="{{ csrf_token() }}">
@include('pages.components.modal.payment_modal_css')
<div class="modal show" id="toggleMyModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel">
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
                            <div class="two-year-price my-auto"></div>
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
                            <div class="annual-price my-auto"></div>
                        </div>
                    </div> 
                </div>

                <!-- Payment method section removed - using Stripe checkout directly -->
                <div class="Payment-summary col-4">
                    <div class="Payment-summary-title">Payment Summary</div>
                    <hr>
                    <div class="d-flex">
                        <div class="Payment-summary-txt">Total:</div>
                        <div class="Payment-summary-txt ms-auto" id="payment-summary-total"></div>
                    </div>
                    <div class="Payment-summary-sub-txt">Billed every year.</div>
                    <div class="Payment-summary-btn text-center" id="Payment-summary-btn" onclick="proceedToStripeCheckout()">Proceed</div>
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
        // Clean up - remove references to deleted elements
        const countryData = window.intlTelInputGlobals.getCountryData();
        const phoneInput = document.querySelector("#phone");
        const addressDropdown = document.querySelector("#address-country");
        
        // Only run if elements exist (they were removed)
        if (phoneInput && addressDropdown) {
        for (let i = 0; i < countryData.length; i++) {
            const country = countryData[i];
            const optionNode = document.createElement("option");
            optionNode.value = country.iso2;
            const textNode = document.createTextNode(country.name);
            optionNode.appendChild(textNode);
            addressDropdown.appendChild(optionNode);
        }
        }
        
        // Pure JavaScript modal close function - no Bootstrap dependency
        function closeModal() {
            console.log('closeModal function called - using pure JavaScript');
            const modalElement = document.getElementById('toggleMyModal');
            
            // Hide the modal
            modalElement.style.display = 'none';
            modalElement.classList.remove('show');
            modalElement.setAttribute('aria-hidden', 'true');
            modalElement.removeAttribute('aria-modal');
            modalElement.removeAttribute('role');
            
            // Clean up body
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
            
            // Remove any backdrop
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
            
            console.log('Modal closed successfully with pure JavaScript');
        }
        
        // Approach 1: Direct event listener on the button
        setTimeout(() => {
            const exitButton = document.getElementById('exit-modal');
            if (exitButton) {
                exitButton.onclick = function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    closeModal();
                    console.log('X button clicked - closing modal');
                };
            }
        }, 100);
        
        // Approach 2: Event delegation
        document.addEventListener('click', function(e) {
            if (e.target.closest('#exit-modal')) {
                e.preventDefault();
                e.stopPropagation();
                closeModal();
                console.log('X button clicked via delegation - closing modal');
            }
        });
    });
</script>

<script defer>
    // Payment form JavaScript removed - using Stripe checkout directly
</script>


