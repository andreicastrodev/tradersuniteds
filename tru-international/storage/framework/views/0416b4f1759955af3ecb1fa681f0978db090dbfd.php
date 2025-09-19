
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('pages.components.pages.document_content_css', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <section id="tc-landing-section" class="tc-landing-section">
        <div class="tc-landing-section-container row mx-auto"></div>
    </section>
    <section id="tc-second-section-container" class="d-flex" style="margin:auto;transition: background-color 0.5s;border-radius: 0 0 48px 48px;margin-bottom: 50px;background: #f7f7f7">
        <div class="d-flex" style="max-width: 1400px;width: 1400px;gap:24px;margin: auto;align-items: start;margin-top: 120px;padding-bottom: 48px;">
            <div class="d-flex document_navigation" style="position: sticky; top: 90px;bottom: 20px;flex-direction: column;">
                <div class="d-flex breadcrumb-div">
                    <a class="breadcrumb-nav-link topic-nav-link" href="/">Home</a>
                    <div class="breadcrumb-nav-divider">
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
                            <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"/>
                        </svg>
                    </div>
                    <a class="breadcrumb-nav-link Course-nav-link" href="/documents">Documents</a>
                    <div class="breadcrumb-nav-divider">
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="16" viewBox="0 0 9 16" fill="none">
                            <path d="M8.70711 7.29289C9.09763 7.68342 9.09763 8.31658 8.70711 8.70711L2.34315 15.0711C1.95262 15.4616 1.31946 15.4616 0.928932 15.0711C0.538408 14.6805 0.538408 14.0474 0.928932 13.6569L6.58579 8L0.928932 2.34315C0.538408 1.95262 0.538408 1.31946 0.928932 0.928932C1.31946 0.538408 1.95262 0.538408 2.34315 0.928932L8.70711 7.29289ZM8 9H7V7H8V9Z" fill="#A7A7A7"/>
                        </svg>
                    </div>
                </div>
                <div class="overview-div-content" id="navigation">
                    <h2 class="overview-div-title-text">Overview<h2>
                    <div class="overview-content-div">
                        <ol type="I" class="overview-div-content-text">
                            <span id="loading-placeholder" class="placeholder col-12 mb-3"></span>
                            <span id="loading-placeholder" class="placeholder col-12 mb-3"></span>
                            <span id="loading-placeholder" class="placeholder col-12 mb-3"></span>
                            <span id="loading-placeholder" class="placeholder col-12 mb-3"></span>
                        </ol>
                    </div>
                    <button onclick="GoBackTODocuments()" class="btn other-documents-btn d-flex mx-auto">
                        <div class="other-documents-btn-txt">Other Documents</div>
                    </button>

                    <style>
                        .other-documents-btn:hover,
                        .other-documents-btn:focus,
                        .other-documents-btn:active {
                            background: #FFF;
                            border: 1px solid #0C81C1;
                        }
                        .other-documents-btn:hover .other-documents-btn-txt,
                        .other-documents-btn:focus .other-documents-btn-txt,
                        .other-documents-btn:active .other-documents-btn-txt {
                            color: #0C81C1 !important;
                        }
                    </style>
                </div>
            </div>
            <div id="content-div" class="content-div">
                <?php echo $document->document_content; ?>

            </div>
        </div>
    </section>
    <script defer>
        document.addEventListener("DOMContentLoaded", () => {
            const document_content = document.getElementById('content-div');
            populateOverviewList(document_content);
        });
        function populateOverviewList(document_content) {
            const h2Elements = document_content.querySelectorAll('h2');
            const olElement = document.querySelector('.overview-div-content-text');
            olElement.innerHTML = '';
            h2Elements.forEach((h2, index) => {
                const liElement = document.createElement('li');
                liElement.textContent = h2.textContent;
                olElement.appendChild(liElement);
                liElement.addEventListener('click', () => {
                    document.querySelectorAll('.overview-div-content-text li').forEach(li => li.classList.remove('fw-bold'));
                    h2.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    liElement.classList.add('fw-bold');
                });
            });
        }
        function GoBackTODocuments() {
            window.location.href = '/documents';
        }
    </script>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('header.subpage', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/document_content.blade.php ENDPATH**/ ?>