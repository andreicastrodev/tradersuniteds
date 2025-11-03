<script>
    (function () {
        const EXPIRATION_HOURS = 1;
        const AUTO_SAVE_INTERVAL_MS = 10000;
    const urlParts = window.location.pathname.split('/');
    const companySlug = urlParts[urlParts.length - 1] || 'unknown';
    // Company name from server-side data (falls back to slug when not present)
    const companyName = @json($company['details']['name'] ?? $company['company_name'] ?? null) || companySlug;
    // Company directory used for navigating back to the company page
    const companyDirectory = @json($company['company_directory'] ?? $company['companyDirectory'] ?? null) || companySlug;
        const LS_KEY = `reviewFormData_${companySlug}`;
        const qs = id => document.getElementById(id);
        const now = () => Date.now();
        const form = qs('reviewForm');
        const stars = document.querySelectorAll('.star-rating svg');
        const ratingInput = qs('rating');
        const isOngoing = qs('isOngoing');
        const startDate = qs('startDate');
        const endDate = qs('endDate');
        const reviewText = qs('reviewText');
        const reviewTitle = qs('reviewTitle');
        const fileDispute = qs('fileDispute');
        const anonymous = qs('anonymous');
        const agreeTerms = qs('agreeTerms');
        if (!form) {
            console.warn('reviewForm not found — script aborted.');
            return;
        }
        const colorMap = { 0:'#CCCCCC', 1:'#d34343', 2:'#ef8a00', 3:'#e6d12a', 4:'#7fcf3f', 5:'#008f4c' };
        let selectedRating = 0;
        const safeGet = key => { try { return localStorage.getItem(key); } catch { return null; } };
        const safeSet = (key, val) => { try { localStorage.setItem(key, val); } catch {} };
        const safeRemove = key => { try { localStorage.removeItem(key); } catch {} };
        function updateStars(rating) {
            stars.forEach(star => {
                const n = parseInt(star.dataset.star || star.getAttribute('data-star'), 10);
                const path = star.querySelector('path');
                if (path) path.setAttribute('fill', n <= rating ? colorMap[rating] : colorMap[0]);
            });
        }
        function saveFormData() {
            const data = {
                rating: ratingInput?.value || '',
                reviewText: reviewText?.value || '',
                reviewTitle: reviewTitle?.value || '',
                isOngoing: !!isOngoing?.checked,
                startDate: startDate?.value || '',
                endDate: endDate?.value || '',
                fileDispute: !!fileDispute?.checked,
                anonymous: !!anonymous?.checked,
                agreeTerms: !!agreeTerms?.checked,
                timestamp: now(),
                companySlug
            };
            safeSet(LS_KEY, JSON.stringify(data));
        }
        function restoreFormData() {
            const raw = safeGet(LS_KEY);
            if (!raw) return;
            let data;
            try { data = JSON.parse(raw); } catch { safeRemove(LS_KEY); return; }
            if (!data?.timestamp || data.companySlug !== companySlug) {
                safeRemove(LS_KEY);
                return;
            }
            if (now() - data.timestamp > EXPIRATION_HOURS * 3600000) {
                safeRemove(LS_KEY);
                return;
            }

            // Restore values
            if (reviewText) {
                reviewText.value = data.reviewText || '';
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        if (typeof autoResizeAndCount === 'function') {
                            autoResizeAndCount(reviewText);
                        } else {
                            reviewText.style.height = 'auto';
                            reviewText.style.height = reviewText.scrollHeight + 'px';
                        }
                    });
                });
            }
            if (reviewTitle) reviewTitle.value = data.reviewTitle || '';
            if (isOngoing) isOngoing.checked = !!data.isOngoing;
            if (startDate) startDate.value = data.startDate || '';
            if (endDate) endDate.value = data.endDate || '';
            if (fileDispute) fileDispute.checked = !!data.fileDispute;
            if (anonymous) anonymous.checked = !!data.anonymous;
            if (agreeTerms) agreeTerms.checked = !!data.agreeTerms;

            // ✅ Restore star rating properly
            if (data.rating && ratingInput) {
                ratingInput.value = data.rating;
                selectedRating = parseInt(data.rating, 10);
                updateStars(selectedRating);
            }

            // Disable endDate if ongoing
            if (isOngoing?.checked && endDate) {
                endDate.value = ''; 
                endDate.disabled = true;
                endDate.required = false;
            }
        }
        if (stars && ratingInput) {
            stars.forEach(star => {
                const val = parseInt(star.dataset.star || star.getAttribute('data-star'), 10);
                star.addEventListener('mouseenter', () => updateStars(val));
                star.addEventListener('mouseleave', () => updateStars(selectedRating));
                star.addEventListener('click', () => {
                    selectedRating = val;
                    ratingInput.value = val;
                    updateStars(selectedRating);
                    // persist rating immediately
                    saveFormData();
                });
            });
        }
        if (isOngoing && endDate) {
            isOngoing.addEventListener('change', () => {
                if (isOngoing.checked) {
                    endDate.value = '';
                    endDate.disabled = true;
                    endDate.required = false;
                } else {
                    endDate.disabled = false;
                    endDate.required = true;
                }
                // persist ongoing flag and end date change
                saveFormData();
            });
        }
        // Persist start/end dates and text inputs when changed
        if (startDate) startDate.addEventListener('change', saveFormData);
        if (endDate) endDate.addEventListener('change', saveFormData);
        if (reviewText) reviewText.addEventListener('input', saveFormData);
        if (reviewTitle) reviewTitle.addEventListener('input', saveFormData);
        if (fileDispute) fileDispute.addEventListener('change', saveFormData);
        if (anonymous) anonymous.addEventListener('change', saveFormData);
        if (agreeTerms) agreeTerms.addEventListener('change', saveFormData);

        // Auto-save periodically as a fallback
        try {
            setInterval(() => {
                saveFormData();
            }, AUTO_SAVE_INTERVAL_MS);
        } catch (e) { /* ignore if interval can't be set */ }
        restoreFormData();
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!ratingInput?.value) return alert('Please select a star rating.');
            if (reviewText && reviewText.value.trim().length < 10) {
                reviewText.focus();
                return alert('Please enter at least 10 characters in your review.');
            }
            if (agreeTerms && !agreeTerms.checked) return alert('Please accept the Privacy Policy and Terms of Use.');
            if (!startDate?.value) return alert('Please provide a start date.');
            if (!isOngoing?.checked) {
                if (!endDate?.value) return alert('Please provide an end date.');
                if (startDate.value > endDate.value) return alert('Start date must be before end date.');
            }
            const formData = {
                rating: ratingInput.value,
                reviewText: reviewText.value,
                reviewTitle: reviewTitle.value,
                isOngoing: isOngoing.checked ? 1 : 0,
                experience_start: startDate.value,
                experience_end: isOngoing.checked ? null : endDate.value,
                fileDispute: fileDispute.checked ? 1 : 0,
                isAnonymous: anonymous.checked ? 1 : 0,
                companySlug: companySlug,
                company_id: @json($company)['id'],
                timestamp: Date.now(),
            };
            // Persist current form state using the unified saver (keeps keys consistent)
            saveFormData();
            try {
                const res = await fetch('/submit-review', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify(formData),
                });
                const data = await res.json().catch(() => ({}));
                if (res.status === 401) {
                    // If user is not authenticated, show the login section (if rendered) so they can sign in
                    const loginSection = document.getElementById('login-section');
                    const loginFormEl = document.getElementById('loginForm');
                    const submitDiv = document.querySelector('.rating-board-submit-review-div');
                    // Hide submit area so user can't try again while not authenticated
                    if (submitDiv) {
                        submitDiv.style.display = 'none';
                    }
                    if (loginSection) {
                        loginSection.style.display = 'block';
                        // Bring the login form into view and focus the email input for convenience
                        loginSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (loginFormEl) {
                            const emailInput = loginFormEl.querySelector('input[name="email"]');
                            if (emailInput) emailInput.focus();
                        }
                    } else {
                        // Fallback alert if the login section isn't available in the DOM
                        alert('⚠️ You must log in before submitting a review.');
                    }
                    return;
                } 
                if (data.alreadyReviewed) {
                    // Update the submit button to show the already-reviewed state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        // Make it look and act like a link back to the company page
                        submitBtn.disabled = false; // enable click
                        submitBtn.style.cursor = 'pointer';
                        const textSpan = submitBtn.querySelector('span');
                        if (textSpan) textSpan.textContent = `You already reviewed ${companyName}`;

                        // Replace the default submit behavior: navigate back to the company directory when clicked
                        submitBtn.addEventListener('click', function onAlreadyReviewedClick(e) {
                            e.preventDefault();
                            window.location.href = `/rating-board/companies/${companyDirectory}`;
                        }, { once: true });
                    }
                    // Optionally focus the button so user sees the change
                    if (submitBtn) submitBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
                if (res.ok && data.success) {
                    safeRemove(LS_KEY);
                    showSuccess(`✅ Review successfully submitted for "${companySlug}"`);
                    console.log('Server Response:', data);

                    // Make the submit button act as a link back to the company directory
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        // Re-enable the button so it can be clicked
                        submitBtn.disabled = false;
                        submitBtn.style.cursor = 'pointer';
                        // Optional: change appearance to primary
                        submitBtn.style.background = '#1681C2';
                        const textSpan = submitBtn.querySelector('span');
                        if (textSpan) textSpan.textContent = 'View Company';

                        submitBtn.addEventListener('click', function onSuccessClick(e) {
                            e.preventDefault();
                            window.location.href = `/rating-board/companies/${companyDirectory}`;
                        }, { once: true });
                    }
                } else {
                    alert(`❌ Failed to submit review: ${data.message || res.statusText}`);
                }
            } catch (error) {
                console.error('Error submitting review:', error);
                alert('Something went wrong while submitting the review.');
            }
        });

        function showSuccess(msg) {
            const successDiv = document.querySelector('.review-submit-result');
            if (successDiv) {
                successDiv.style.display = 'block';
            }
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.style.background = '#A5A5A5';
                const textSpan = submitBtn.querySelector('span');
                if (textSpan) textSpan.textContent = 'Submitted';
            }
        }
    })();
</script>

<script>
    function autoResizeAndCount(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = (textarea.scrollHeight) + 'px';
        const minLen = 10;
        const val = textarea.value || '';
        const trimmedLen = val.trim().length;
        const remaining = minLen - trimmedLen;
        const msg = document.getElementById('reviewTextCountdown');
        if (trimmedLen > 0 && remaining > 0) {
            msg.style.display = 'block';
            msg.textContent = `Type ${remaining} more character${remaining === 1 ? '' : 's'}.`;
        } else {
            msg.style.display = 'none';
        }
    }
    // Initialize on page load if textarea exists
    document.addEventListener('DOMContentLoaded', function() {
        var ta = document.getElementById('reviewText');
        if (ta) autoResizeAndCount(ta);
    });
</script>

<script>
let userEditedTitle = false; // Track if user manually edited the title

function autoFillTitle(textarea) {
  const titleInput = document.getElementById('reviewTitle');
  const text = textarea.value.trim();

  // If the user has manually edited the title and it’s not blank, skip auto-fill
  if (userEditedTitle && titleInput.value.trim() !== '') {
    return;
  }

  // If textarea is empty, clear the title
  if (!text) {
    titleInput.value = '';
    return;
  }

  // Generate title from first 3 words or 10 characters
  const words = text.split(/\s+/);
  let title = words.slice(0, 3).join(' ');
  if (title.length < 10) {
    title = text.substring(0, 10);
  }

  titleInput.value = title;
}

// Detect manual user edits to the title
document.addEventListener('DOMContentLoaded', function() {
  const titleInput = document.getElementById('reviewTitle');
  if (!titleInput) return;

  titleInput.addEventListener('input', () => {
    // If user clears the title, reset so auto-fill can work again
    if (titleInput.value.trim() === '') {
      userEditedTitle = false;
    } else {
      userEditedTitle = true;
    }
  });
});
</script>
