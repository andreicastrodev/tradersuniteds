<script>
    (function () {
        const EXPIRATION_HOURS = 1;
        const AUTO_SAVE_INTERVAL_MS = 10000;
        const urlParts = window.location.pathname.split('/');
        const companySlug = urlParts[urlParts.length - 1] || 'unknown';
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
            if (ratingInput) { ratingInput.value = data.rating || ''; selectedRating = parseInt(data.rating || 0, 10) || 0; }
            if (reviewText) reviewText.value = data.reviewText || '';
            if (reviewTitle) reviewTitle.value = data.reviewTitle || '';
            if (isOngoing) isOngoing.checked = !!data.isOngoing;
            if (startDate) startDate.value = data.startDate || '';
            if (endDate) endDate.value = data.endDate || '';
            if (fileDispute) fileDispute.checked = !!data.fileDispute;
            if (anonymous) anonymous.checked = !!data.anonymous;
            if (agreeTerms) agreeTerms.checked = !!data.agreeTerms;
            updateStars(selectedRating);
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
            });
        }
        restoreFormData();
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!ratingInput?.value) return alert('Please select a star rating.');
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
            safeSet(LS_KEY, JSON.stringify(formData));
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
                    alert('⚠️ You must log in before submitting a review.');
                    return;
                }
                if (res.ok && data.success) {
                    safeRemove(LS_KEY);
                    showSuccess(`✅ Review successfully submitted for "${companySlug}"`);
                    console.log('Server Response:', data);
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
