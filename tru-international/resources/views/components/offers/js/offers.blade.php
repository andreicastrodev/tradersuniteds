<script async defer>
    document.addEventListener('DOMContentLoaded', function() {
        const individualButton = document.getElementById('individual-button');
        const corporateButton = document.getElementById('corporate-button');
        const secondSection = document.getElementById('offers-second-section');
        const thirdSection = document.getElementById('ct-third-section');
        const TwoYearCheck = document.getElementById('Modal-two-year-check');
        const AnnualCheck = document.getElementById('Modal-annual-check');
        AnnualCheck.checked = true;
        individualButton.classList.add('offer-landing-active-btn');
        secondSection.style.display = 'block';
        thirdSection.style.display = 'none';
        individualButton.addEventListener('click', function() {
            toggleActiveClass(individualButton, corporateButton);
            toggleSections('individual');
        });
        corporateButton.addEventListener('click', function() {
            toggleActiveClass(corporateButton, individualButton);
            toggleSections('corporate');
        });
        function toggleActiveClass(activeButton, inactiveButton) {
            activeButton.classList.add('offer-landing-active-btn');
            inactiveButton.classList.remove('offer-landing-active-btn');
        }
        function toggleSections(membershipType) {
            if (membershipType === 'individual') {
                secondSection.style.display = 'block';
                thirdSection.style.display = 'none';
            } else if (membershipType === 'corporate') {
                secondSection.style.display = 'none';
                thirdSection.style.display = 'block';
            }
        }
        const AnnualButton = document.getElementById('Annual-button');
        const TwoYearButton = document.getElementById('Two-Year-button');
        const Annual_standard_price = document.getElementById('annual-price-standard');
        const Annual_prime_price = document.getElementById('annual-price-prime');
        const Annual_pro_price = document.getElementById('annual-price-pro');
        const Two_year_standard_price = document.getElementById('two-year-price-standard');
        const Two_year_prime_price = document.getElementById('two-year-price-prime');
        const Two_year_pro_price = document.getElementById('two-year-price-pro');
        AnnualButton.classList.add('offers-second-active-btn');
        AnnualButton.addEventListener('click', function() {
            toggleActiveSession(AnnualButton, TwoYearButton);
            togglePrice('Annual');
        });
        TwoYearButton.addEventListener('click', function() {
            toggleActiveSession(TwoYearButton, AnnualButton);
            togglePrice('Two_Years');
        });
        function toggleActiveSession(activeButton, inactiveButton) {
            activeButton.classList.add('offers-second-active-btn');
            inactiveButton.classList.remove('offers-second-active-btn');
        }
        function togglePrice(Price_Session) {
            if (Price_Session === 'Annual') {
                AnnualCheck.checked = true;
                Annual_standard_price.style.display = 'block';
                Annual_prime_price.style.display = 'block';
                Annual_pro_price.style.display = 'block';
                Two_year_standard_price.style.display = 'none';
                Two_year_prime_price.style.display = 'none';
                Two_year_pro_price.style.display = 'none';
            } else if (Price_Session === 'Two_Years') {
                TwoYearCheck.checked = true;
                Two_year_standard_price.style.display = 'block';
                Two_year_prime_price.style.display = 'block';
                Two_year_pro_price.style.display = 'block';
                Annual_standard_price.style.display = 'none';
                Annual_prime_price.style.display = 'none';
                Annual_pro_price.style.display = 'none';
            }
        }
        const FreeButton = document.getElementById('offers-second-section-card-free');
        const StandardButton = document.getElementById('offers-second-section-card-standard');
        const PrimeButton = document.getElementById('offers-second-section-card-prime');
        const ProButton = document.getElementById('offers-second-section-card-pro');
        FreeButton.addEventListener('click', function() {
            @guest
                window.location.href = "/register";
            @else
                window.location.href='/user/dashboard';
            @endguest
        });
        // Plan data
        const planData = {
            standard: {
                name: 'Standard Plan',
                annualPrice: 12,
                twoYearPrice: 10,
                description: 'Enjoy premium services of Trader United to unlock full trading potential.',
                benefits: [
                    'Get a share up to 30% of company profit',
                    'Live agent assistance for Dispute Resolution Service (DSR) with high priority',
                    'Premium TradeGeek courses',
                    'Redeem a full welcome bonus when signed up for TRU broker-members\' service',
                    '20% Discount on all Educational Events and Webinars'
                ]
            },
            prime: {
                name: 'Prime Plan',
                annualPrice: 42,
                twoYearPrice: 39,
                description: 'Confidently enter the market with high-priority trading support.',
                benefits: [
                    'High-priority DRS live agent assistance',
                    'Exclusive access to premium and prime TradeGeek content',
                    'First-in-Line admission to exclusive seminar/webinar and events',
                    '2x TRU Reward points',
                    '35% Discount on all Educational Events and Webinars'
                ]
            },
            pro: {
                name: 'Pro Plan',
                annualPrice: 62,
                twoYearPrice: 55,
                description: 'Maximize premium services of Trader United to unlock full trading potential.',
                benefits: [
                    'Leader Access in CommuniTrade',
                    'Top priority DRS live agent assistance',
                    'Access to all exclusive TradeGeek content',
                    '3x TRU Reward points',
                    '50% Discount on all Educational Events and Webinars'
                ]
            }
        };

        let currentPlan = null;
        const planConfirmationModal = new bootstrap.Modal(document.getElementById('planConfirmationModal'), {
            backdrop: true,
            keyboard: true,
            focus: true,
            show: false
        });

        // Debug button elements
        console.log('StandardButton:', StandardButton);
        console.log('PrimeButton:', PrimeButton);
        console.log('ProButton:', ProButton);

        StandardButton.addEventListener('click', function(e) {
            console.log('Standard button clicked');
            e.preventDefault();
            @guest
                window.location.href = "/register";
            @else
                currentPlan = 'standard';
                showPlanConfirmationModal();
            @endguest
        });
        PrimeButton.addEventListener('click', function(e) {
            console.log('Prime button clicked');
            e.preventDefault();
            @guest
                window.location.href = "/register";
            @else
                currentPlan = 'prime';
                showPlanConfirmationModal();
            @endguest
        });

        ProButton.addEventListener('click', function(e) {
            console.log('Pro button clicked');
            e.preventDefault();
            @guest
                window.location.href = "/register";
            @else
                currentPlan = 'pro';
                showPlanConfirmationModal();
            @endguest
        });

        function showPlanConfirmationModal() {
            console.log('showPlanConfirmationModal called with plan:', currentPlan);
            const plan = planData[currentPlan];
            
            if (!plan) {
                console.error('Plan not found:', currentPlan);
                return;
            }
            
            // Update modal content
            document.getElementById('selectedPlanName').textContent = plan.name;
            document.getElementById('annualPrice').textContent = '$' + plan.annualPrice;
            document.getElementById('twoYearPrice').textContent = '$' + plan.twoYearPrice;
            document.getElementById('originalTwoYearPrice').textContent = '$' + plan.annualPrice;
            // Inject short description above benefits list
            const shortDescEl = document.getElementById('planShortDesc');
            if (shortDescEl) {
                shortDescEl.textContent = plan.description || '';
            }
            
            // Detect which duration tab is currently active on the main page
            const isTwoYearTabActive = TwoYearButton.classList.contains('offers-second-active-btn');
            
            // Pre-select the radio button based on active tab
            const annualRadio = document.getElementById('annualRadio');
            const twoYearRadio = document.getElementById('twoYearRadio');
            
            if (isTwoYearTabActive) {
                twoYearRadio.checked = true;
                annualRadio.checked = false;
            } else {
                annualRadio.checked = true;
                twoYearRadio.checked = false;
            }
            
            // Make entire plan cards clickable to toggle radios
            const annualCard = document.getElementById('annualOption');
            const twoYearCard = document.getElementById('twoYearOption');

            annualCard.onclick = function(e) {
                // Avoid double toggling if radio itself clicked
                if (e.target !== annualRadio) {
                    annualRadio.checked = true;
                    twoYearRadio.checked = false;
                }
            };
            twoYearCard.onclick = function(e) {
                if (e.target !== twoYearRadio) {
                    twoYearRadio.checked = true;
                    annualRadio.checked = false;
                }
            };

            // Update benefits list
            const benefitsList = document.getElementById('planBenefitsList');
            benefitsList.innerHTML = '';
            plan.benefits.forEach(benefit => {
                const li = document.createElement('li');
                li.textContent = benefit;
                benefitsList.appendChild(li);
            });
            
            // Show modal
            console.log('Attempting to show modal');
            planConfirmationModal.show();
            console.log('Modal show() called');
        }

        // Show redirect feedback
        function showRedirectFeedback(planName, duration) {
            // Create overlay
            const overlay = document.createElement('div');
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                backdrop-filter: blur(5px);
            `;
            
            // Create feedback card
            const card = document.createElement('div');
            card.style.cssText = `
                background: white;
                border-radius: 16px;
                padding: 40px;
                text-align: center;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                max-width: 400px;
                width: 90%;
            `;
            
            card.innerHTML = `
                <div style="margin-bottom: 20px;">
                    <div style="width: 60px; height: 60px; border: 4px solid #635bff; border-top: 4px solid transparent; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto;"></div>
                </div>
                <h3 style="color: #1a1a1a; margin-bottom: 12px; font-size: 24px;">Redirecting to Checkout</h3>
                <p style="color: #6b7280; margin-bottom: 8px;">Preparing your ${planName}</p>
                <p style="color: #6b7280; font-size: 14px;">${duration === 'two_year' ? 'Two-Year' : 'Annual'} subscription</p>
            `;
            
            // Add spinner animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
            `;
            document.head.appendChild(style);
            
            overlay.appendChild(card);
            document.body.appendChild(overlay);
            
            // Store reference for cleanup
            window.redirectOverlay = overlay;
        }

        // Handle proceed to checkout
        document.getElementById('proceedToCheckoutBtn').addEventListener('click', function(e) {
            const selectedDuration = document.querySelector('input[name="planDuration"]:checked').value;
            const plan = planData[currentPlan];
            const price = selectedDuration === 'two_year' ? plan.twoYearPrice : plan.annualPrice;
            
            // Show loading state immediately
            const button = e.currentTarget;
            const originalText = button.textContent;
            button.textContent = 'Processing...';
            button.disabled = true;
            button.style.opacity = '0.7';
            
            // Hide modal smoothly without repositioning
            planConfirmationModal.hide();
            
            // Capture currentPlan value to avoid scope issues
            const planName = currentPlan;
            
            // Debug logging
            console.log('Proceeding to checkout with plan:', planName, 'duration:', selectedDuration, 'price:', price);
            
            if (!planName) {
                console.error('currentPlan is not defined!');
                button.textContent = originalText;
                button.disabled = false;
                button.style.opacity = '1';
                return;
            }
            
            // Show redirect feedback
            setTimeout(() => {
                showRedirectFeedback(plan.name, selectedDuration);
                createStripeCheckout(planName, selectedDuration, price, button, originalText);
            }, 300); // Wait for modal to close
        });
        const myModal = new bootstrap.Modal(document.getElementById('toggleMyModal'));
        const CancelButton = document.getElementById('exit-modal');
        const Payment_selection_division = document.querySelector(".Payment-Selected");
        const Payment_method_division = document.querySelector(".Payment-method");
        const Payment_Authorization = document.querySelector(".Payment-authorization-checkbox");
        const paymentSummaryBtn = document.getElementById('Payment-summary-btn');
        const paymentSubmitBtn = document.getElementById('Payment-submit-btn');
        const backBtn = document.getElementById('back-modal');
        CancelButton.addEventListener('click', () => {
            myModal.hide();
            Payment_selection_division.style.display = "block";
            Payment_method_division.style.display = "none";
            Payment_Authorization.style.display = "none";
            paymentSummaryBtn.style.display = "block";
            paymentSubmitBtn.style.display = "none";
            backBtn.style.display = "none";    
        });
        paymentSummaryBtn.addEventListener('click', () => {
            Payment_selection_division.style.display = "none";
            Payment_method_division.style.display = "block";
            Payment_Authorization.style.display = "block";
            paymentSummaryBtn.style.display = "none";
            paymentSubmitBtn.style.display = "block";
            backBtn.style.display = "block";    
        });
        backBtn.addEventListener('click', () => {
            Payment_selection_division.style.display = "block";
            Payment_method_division.style.display = "none";
            Payment_Authorization.style.display = "none";
            paymentSummaryBtn.style.display = "block";
            paymentSubmitBtn.style.display = "none";
            backBtn.style.display = "none";    
        });
    });
    function toggleFAQ() {
        var hiddenElements = document.querySelectorAll('.faq-hidden');
        var showMoreButton = document.querySelector('.ct-sixth-section-show-more');
        hiddenElements.forEach(function(element) {
            if (element.style.display === 'none' || element.style.display === '') { 
                element.style.display = 'block';
                showMoreButton.textContent = 'Show less';
            } else {
                element.style.display = 'none';
                showMoreButton.textContent = 'Show more';
            }
        });
    }

    // Stripe Checkout Function
    function createStripeCheckout(plan, duration, price, triggerEl, originalText) {
        console.log('createStripeCheckout called with:', { plan, duration, price });
        
        // Loading state is already handled by caller for modal button
        // For card buttons, handle loading state here
        let button = null;
        if (!triggerEl && typeof event !== 'undefined' && event.target) {
            button = event.target.closest('.offers-second-section-card-btn-standard, .offers-second-section-card-btn-prime, .offers-second-section-card-btn-pro');
            if (button) {
                const textEl = button.querySelector('.offers-second-section-card-btn-txt');
                if (textEl) {
                    originalText = textEl.textContent;
                    textEl.textContent = 'Processing...';
                }
                button.style.pointerEvents = 'none';
            }
        }

        // Create checkout session
        fetch('/stripe/create-checkout-session', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                plan: plan,
                duration: duration,
                price: parseFloat(price)
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.checkout_url) {
                // Clean up redirect overlay
                if (window.redirectOverlay) {
                    document.body.removeChild(window.redirectOverlay);
                    window.redirectOverlay = null;
                }
                // Redirect to Stripe Checkout
                window.location.href = data.checkout_url;
            } else {
                throw new Error(data.error || 'Failed to create checkout session');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Clean up redirect overlay
            if (window.redirectOverlay) {
                document.body.removeChild(window.redirectOverlay);
                window.redirectOverlay = null;
            }
            
            alert('Payment processing failed. Please try again.');
            
            // Restore button state
            if (triggerEl) {
                triggerEl.textContent = originalText || 'Proceed to Checkout';
                triggerEl.disabled = false;
                triggerEl.style.opacity = '1';
                triggerEl.style.pointerEvents = 'auto';
            } else if (button) {
                const textEl = button.querySelector('.offers-second-section-card-btn-txt');
                if (textEl) textEl.textContent = originalText;
                button.style.pointerEvents = 'auto';
            }
        });
    }
</script>
