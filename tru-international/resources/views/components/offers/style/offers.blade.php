<style>
/* OLD DESIGN CARD STYLES - Complete replacement */
.offers-second-section-card-free {
    border-radius: 16px 16px 0 0;
    background: #eee;
    padding: 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border: 2px solid #c2c2c2;
    border-bottom: none !important;
    min-height: 350px;
}

.offers-second-section-card-standard {
    border-radius: 16px 16px 0 0;
    background: #ffe2a6;
    padding: 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border: 2px solid #dab05d;
    border-bottom: none !important;
    min-height: 350px;
}

.offers-second-section-card-prime {
    border-radius: 16px 16px 0 0;
    background: #a2deff;
    padding: 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border: 2px solid #3b89b5;
    border-bottom: none !important;
    min-height: 350px;
}

.offers-second-section-card-pro {
    border-radius: 16px 16px 0 0;
    background: #acf7a1;
    padding: 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border: 2px solid #3ec32b;
    border-bottom: none !important;
    min-height: 350px;
}

/* Card title colors */
.offers-second-section-card-free .offers-second-section-card-title {
    color: #131313;
}
.offers-second-section-card-standard .offers-second-section-card-title {
    color: #9b721d;
}
.offers-second-section-card-prime .offers-second-section-card-title {
    color: #0a72ad;
}
.offers-second-section-card-pro .offers-second-section-card-title {
    color: #2a981a;
}

.offers-second-section-card-title {
    font-size: 28px;
    font-style: normal;
    font-weight: 600;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.offers-second-section-card-description {
    font-size: 15px;
    font-style: normal;
    font-weight: 400;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.offers-second-section-card-price {
    padding: 24px 0;
    font-size: 62px;
    font-style: normal;
    font-weight: 700;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.offers-second-section-card-price span {
    font-size: 18px;
    font-style: normal;
    font-weight: 600;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

/* Button styles from old design */
.offers-second-section-card-btn-free {
    border-radius: 12px;
    background: #b8b8b8;
    padding: 12px;
}

.offers-second-section-card-btn-standard {
    border-radius: 12px;
    background: #edb137;
    padding: 12px;
}

.offers-second-section-card-btn-prime {
    border-radius: 12px;
    background: #2da9ed;
    padding: 12px;
}

.offers-second-section-card-btn-pro {
    border-radius: 12px;
    background: #3ad024;
    padding: 12px;
}

.offers-second-section-card-btn-txt {
    color: #fff;
    font-size: 18px;
    font-style: normal;
    font-weight: 700;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

/* Benefits section styles from old design */
.offers-second-section-card-second-div-free {
    min-height: 470px;
    border: 2px solid #c2c2c2;
    border-radius: 0 0 16px 16px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border-top: none !important;
    background: #fff;
}

.offers-second-section-card-second-div-standard {
    min-height: 470px;
    border-radius: 0 0 16px 16px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border-top: none !important;
    border: 2px solid #dab05d;
    background: #fff;
}

.offers-second-section-card-second-div-prime {
    min-height: 470px;
    border-radius: 0 0 16px 16px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border-top: none !important;
    border: 2px solid #3b89b5;
    background: #fff;
}

.offers-second-section-card-second-div-pro {
    min-height: 470px;
    border-radius: 0 0 16px 16px;
    padding: 24px;
    display: flex;
    flex-direction: column;
    cursor: pointer;
    border-top: none !important;
    border: 2px solid #3ec32b;
    background: #fff;
}

/* Benefits text styles from old design */
.offers-second-section-card-second-div-first-txt {
    font-size: 14px;
    font-style: normal;
    font-weight: 700;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
}

.offers-second-section-card-second-div-txt {
    font-size: 14px;
    font-style: normal;
    font-weight: 400;
    line-height: normal;
    font-family: "Schibsted Grotesk", sans-serif;
    font-optical-sizing: auto;
    margin-left: 20px;
}

.check {
    display: flex;
}

.check svg {
    margin-top: 5px;
}

/* Responsive adjustments for cards */
@media (max-width: 1200px) {
    .offers-second-section-card-second-div-free,
    .offers-second-section-card-second-div-standard,
    .offers-second-section-card-second-div-prime,
    .offers-second-section-card-second-div-pro {
        min-height: 356px !important;
    }
}

/* Modal styles removed - using existing payment modal instead */
.spinner-border-sm {
    width: 16px;
    height: 16px;
    margin-right: 8px;
}

/* Form styles - scoped to offers page only */
.offers-second-section .form-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-family: "Schibsted Grotesk", sans-serif;
}

.offers-second-section .form-control {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 16px;
    transition: border-color 0.2s ease;
}

.offers-second-section .form-control:focus {
    border-color: #0a6ca0;
    box-shadow: 0 0 0 3px rgba(10, 108, 160, 0.1);
}

/* Alert styles */
.alert {
    border-radius: 8px;
    border: none;
    padding: 16px;
    margin-bottom: 20px;
}

.alert-danger {
    background: #fef2f2;
    color: #dc2626;
}

.alert-success {
    background: #f0fdf4;
    color: #16a34a;
}

/* Modal backdrop */
.modal-backdrop {
    background-color: rgba(0, 0, 0, 0.5);
}

/* Responsive modal */
@media (max-width: 768px) {
    .modal-dialog {
        margin: 16px;
    }
    
    .modal-body {
        padding: 24px;
    }
    
    .modal-header {
        padding: 20px;
    }
    
    .modal-footer {
        padding: 16px 24px;
    }
}
</style>