<script defer>
    function AddaCompany() {
        const AddCompanyModal = new bootstrap.Modal(document.getElementById('AddCompany_modal'));
        AddCompanyModal.show();
    }
    async function submit_company() {
        const input = document.getElementById('company_website');
        const errorDiv = document.getElementById('company_website_error');
        const url = input.value.trim();
        const urlRegex = /^(https?:\/\/)?([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(\/.*)?$/;
        if (!urlRegex.test(url)) {
            input.classList.add('is-invalid');
            errorDiv.textContent = 'Please enter a valid URL (e.g. https://example.com)';
            return;
        }
        input.classList.remove('is-invalid');
        const normalizedUrl = url.startsWith('http') ? url : `https://${url}`;
        const formData = new FormData();
        formData.append('company_website', normalizedUrl);
        try {
            const response = await fetch('/submit-company', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) {
                const errorData = await response.json().catch(() => null);
                throw errorData || { message: `Request failed with status ${response.status}` };
            }
            const data = await response.json();
            const companyDirectory = data?.data?.company_directory;
            if (companyDirectory) {
                window.location.href = `/rating-board/companies/${companyDirectory}`;
            } else {
                alert(data.message || 'Company added, but no redirect info.');
            }
        } catch (error) {
            console.error("Error adding company:", error);

            if (error?.errors) {
                input.classList.add('is-invalid');
                errorDiv.textContent = error.errors.company_website?.[0] || 'Validation failed.';
            } else if (error?.message?.includes('already listed')) {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'This company is already listed.';
            } else {
                input.classList.add('is-invalid');
                errorDiv.textContent = 'An unexpected error occurred.';
            }
        }
    }
</script>