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
        TwoYearButton.classList.add('offers-second-active-btn');
        togglePrice('Two_Years');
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
                description: '30% profit share, priority DRS agent help, premium courses, full welcome bonus.',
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
                description: 'High‑priority DRS, premium & prime content, first‑in‑line events, 2x TRU points.',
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
                description: 'Leader access, top priority DRS, all exclusive content, 3x TRU points, 50% discount.',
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
        const paymentModal = new bootstrap.Modal(document.getElementById('toggleMyModal'), {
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
            
            // Update modal content for the existing payment modal
            document.querySelector('.Purchase-modal-text-title').textContent = plan.name;
            document.querySelector('.Purchase-modal-text-paragraph').textContent = plan.description;
            
            // Set the hidden price inputs
            document.getElementById('annual-price-modal').value = plan.annualPrice;
            document.getElementById('two-year-price-modal').value = plan.twoYearPrice;
            
            // Update the price display elements
            document.querySelector('.annual-price').textContent = `US $${plan.annualPrice}/year`;
            document.querySelector('.two-year-price').textContent = `US $${plan.twoYearPrice}/year`;
            
            // Detect which duration tab is currently active on the main page
            const isTwoYearTabActive = TwoYearButton.classList.contains('offers-second-active-btn');
            
            // Pre-select the radio button based on active tab
            const annualCheck = document.getElementById('Modal-annual-check');
            const twoYearCheck = document.getElementById('Modal-two-year-check');
            
            if (isTwoYearTabActive) {
                twoYearCheck.checked = true;
                annualCheck.checked = false;
                // Update payment summary
                document.getElementById('payment-summary-total').innerHTML = `US $${plan.twoYearPrice}/year`;
            } else {
                annualCheck.checked = true;
                twoYearCheck.checked = false;
                // Update payment summary
                document.getElementById('payment-summary-total').innerHTML = `US $${plan.annualPrice}/year`;
            }
            
            // Also call the selectMembership function to ensure proper state
            if (isTwoYearTabActive) {
                window.selectMembership('Modal-two-year-check');
            } else {
                window.selectMembership('Modal-annual-check');
            }
            
            // Show modal using pure JavaScript with plan-specific styling
            console.log('Attempting to show payment modal');
            openModal(currentPlan);
            console.log('Payment modal opened with pure JavaScript');
        }

        // Stripe checkout function for the payment modal
        window.proceedToStripeCheckout = function() {
            const twoYearCheck = document.getElementById('Modal-two-year-check');
            const annualCheck = document.getElementById('Modal-annual-check');
            
            // Determine plan and duration
            let plan = '';
            let duration = '';
            
            // Get plan from modal title
            const planTitle = document.querySelector('.Purchase-modal-text-title').innerHTML.toLowerCase();
            if (planTitle.includes('standard')) {
                plan = 'standard';
            } else if (planTitle.includes('prime')) {
                plan = 'prime';
            } else if (planTitle.includes('professional') || planTitle.includes('pro')) {
                plan = 'pro';
            }
            
            // Determine duration
            if (twoYearCheck.checked) {
                duration = 'two_year';
            } else if (annualCheck.checked) {
                duration = 'annual';
            }
            
            // Get price
            const twoYearValue = document.getElementById('two-year-price-modal').value;
            const annualValue = document.getElementById('annual-price-modal').value;
            const price = twoYearCheck.checked ? twoYearValue : annualValue;
            
            // Show loading spinner instead of payment form
            showStripeLoadingSpinner();
            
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
                    // Redirect to Stripe Checkout
                    window.location.href = data.checkout_url;
                } else {
                    throw new Error(data.error || 'Failed to create checkout session');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                hideStripeLoadingSpinner();
                alert('Payment processing failed. Please try again.');
            });
            
            return false; // Prevent default behavior
        };

        // Show loading spinner for Stripe checkout
        function showStripeLoadingSpinner() {
            // Create full-screen loading spinner overlay
            const spinnerOverlay = document.createElement('div');
            spinnerOverlay.id = 'stripe-loading-overlay';
            spinnerOverlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.8);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                backdrop-filter: blur(5px);
            `;
            
            spinnerOverlay.innerHTML = `
                <div style="background: white; border-radius: 20px; padding: 60px 80px; text-align: center; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); max-width: 500px; width: 90%;">
                    <div style="margin-bottom: 32px;">
                        <div style="width: 80px; height: 80px; border: 6px solid #0a6ca0; border-top: 6px solid transparent; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto;"></div>
                    </div>
                    <h2 style="color: #1f2937; margin-bottom: 16px; font-size: 28px; font-family: 'Schibsted Grotesk', sans-serif; font-weight: 700;">Processing Payment</h2>
                    <p style="color: #6b7280; margin-bottom: 12px; font-size: 18px; font-family: 'Schibsted Grotesk', sans-serif;">Redirecting to secure checkout...</p>
                    <p style="color: #6b7280; font-size: 16px; font-family: 'Schibsted Grotesk', sans-serif;">Please wait while we prepare your subscription</p>
                </div>
            `;
            
            // Add spinner animation CSS
            if (!document.getElementById('stripe-spinner-styles')) {
                const style = document.createElement('style');
                style.id = 'stripe-spinner-styles';
                style.textContent = `
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                `;
                document.head.appendChild(style);
            }
            
            // Insert spinner into body
            document.body.appendChild(spinnerOverlay);
        }

        // Hide loading spinner
        function hideStripeLoadingSpinner() {
            const spinnerOverlay = document.getElementById('stripe-loading-overlay');
            if (spinnerOverlay) {
                spinnerOverlay.remove();
            }
        }

        // Pure JavaScript modal functions - no Bootstrap dependency
        function openModal(planType = null) {
            console.log('Opening modal with pure JavaScript for plan:', planType);
            const modalElement = document.getElementById('toggleMyModal');
            
            // Remove any existing plan classes
            modalElement.classList.remove('modal-standard', 'modal-prime', 'modal-pro');
            
            // Add plan-specific class if provided
            if (planType) {
                modalElement.classList.add(`modal-${planType}`);
                console.log(`Added modal-${planType} class to modal`);
            }
            
            // Show the modal
            modalElement.style.display = 'block';
            modalElement.classList.add('show');
            modalElement.setAttribute('aria-modal', 'true');
            modalElement.setAttribute('role', 'dialog');
            modalElement.removeAttribute('aria-hidden');
            
            // Add body classes
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            
            // Add backdrop
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.style.cssText = 'position: fixed; top: 0; left: 0; z-index: 1040; width: 100vw; height: 100vh; background-color: rgba(0,0,0,0.5);';
            document.body.appendChild(backdrop);
            
            console.log('Modal opened successfully with pure JavaScript');
        }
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

    // Stripe Checkout Function - REMOVED: Using existing payment modal instead
</script>
