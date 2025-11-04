<style>
    #toggleMyModal .modal-dialog{--bs-modal-width:1000px}
    .modal-form-div{margin:auto}
    .modal-content{padding:24px!important}
    .exit-modal{cursor:pointer;transition:scale 0.5s ease-in-out}
    .back-modal:hover{scale:1.1}
    .exit-modal:hover{scale:1.1}
    .back-modal{display:none;cursor:pointer;transition:scale 0.5s ease-in-out}
    .Purchase-modal-text-title{font-size:40px;font-style:normal;font-weight:700;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .Purchase-modal-text-paragraph{font-size:14px;font-style:normal;font-weight:300;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;margin-bottom:12px}
    .Payment-Selected{display:block}
    .Payment-Selected-badge{background:#1681C2}
    .Payment-Selected{padding:24px}
    .form-check-label{font-size:15px;font-style:normal;font-weight:400;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#414141;cursor:pointer}
    .two-year-price,.annual-price{font-size:15px;font-style:normal;font-weight:400;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#414141}
    .selection-item{padding:12px;cursor:pointer}
    .selection-item:hover{background:#fff!important;box-shadow:rgb(100 100 111 / .2) 0 7px 29px 0}
    .Payment-summary{background-color:#E6E7E7;padding:24px}
    .Payment-summary-title{font-size:18px;font-style:normal;font-weight:600;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#414141}
    .Payment-summary-txt{font-size:15px;font-style:normal;font-weight:700;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#414141}
    .Payment-summary-sub-txt{font-size:12px;font-style:normal;font-weight:400;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#414141}
    .Payment-summary-btn,.Payment-submit-btn{font-size:15px;font-style:normal;font-weight:700;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#fff;background-color:#131313;padding:10px;margin-top:20px;cursor:pointer}
    .Payment-submit-btn:disabled{background-color:#414141}
    .verify-terms-check-label{font-size:13px;font-style:normal;font-weight:400;line-height:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;color:#414141}
    .Authorize_checkbox{height:13px!important;width:13px!important;margin-top:1px!important}
    .Payment-authorization-checkbox{display:none}
    .Payment-submit-btn{display:none}
    .Payment-method{padding:24px;display:none}
    .Payment-method-title{color:#414141;font-size:18px;font-style:normal;font-weight:600;line-height:24px;letter-spacing:.4px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .Payment-method-label{color:#414141;font-size:15px;font-style:normal;font-weight:600;line-height:24px;letter-spacing:.32px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .form-control{border-radius:10px;background:#E6E7E7;color:#131313;font-size:14px;font-style:normal;font-weight:400;line-height:24px;letter-spacing:.32px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .form-label{color:#131313;font-size:16px;font-style:normal;font-weight:400;line-height:24px;letter-spacing:.32px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .card-method,.local-payment{color:#131313;font-size:14px;font-style:normal;font-weight:400;line-height:24px;letter-spacing:.32px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto;padding:6px 16px;border-radius:16px;cursor:pointer;background-color:#E6E7E7}
    .card-method:hover{background-color:#F4F4F4}
    .local-payment:hover{background-color:#F4F4F4}
    .active-method{background-color:#131313!important;color:#fff}
    .form-select{border-radius:10px;background-color:#E6E7E7;color:#131313;font-size:14px;font-style:normal;font-weight:400;line-height:24px;letter-spacing:.32px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .iti{display:none!important}
    .swal2-title{color:#414141;font-size:16px!important;font-style:normal;font-weight:600;line-height:24px;letter-spacing:.4px;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .swal2-html-container{color:#414141;font-size:14px!important;font-style:normal;font-weight:400;line-height:24px;letter-spacing:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .swal2-confirm{background-color:#1681C2!important;border-color:#007bff;color:#fff;padding:10px 20px;font-size:16px;border-radius:9999px!important;font-size:14px;font-style:normal;font-weight:400;line-height:24px;letter-spacing:normal;font-family:"Schibsted Grotesk",sans-serif;font-optical-sizing:auto}
    .swal2-confirm:hover{background-color:#0056b3;border-color:#004085}

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        #toggleMyModal .modal-dialog{--bs-modal-width:90vw}
    }
    @media (max-width: 768px) {
        #toggleMyModal .modal-dialog{--bs-modal-width:95vw}
        /* Stack columns on small screens */
        #toggleMyModal .col-8, #toggleMyModal .col-4{flex:0 0 100%;max-width:100%}
        .Payment-summary{margin-top:12px}
        .Purchase-modal-text-title{font-size:28px}
        .Purchase-modal-text-paragraph{font-size:13px}
        .form-check-label,.two-year-price,.annual-price{font-size:14px}
        .Payment-summary-title{font-size:16px}
        .Payment-summary-txt{font-size:14px}
        .Payment-summary-btn{width:100%}
    }
    @media (max-width: 420px) {
        .Purchase-modal-text-title{font-size:24px}
        .selection-item{padding:10px}
        .Payment-Selected{padding:16px}
        .modal-content{padding:16px!important}
    }

/* Plan-specific modal styling to match card colors */
/* Standard Plan Colors */
.modal-standard .Purchase-modal-text-title {
    color: #9b721d !important;
}
.modal-standard .Payment-Selected-badge {
    background: #dab05d !important;
    color: #fff !important;
}
.modal-standard .Payment-summary-btn {
    background-color: #edb137 !important;
    color: #fff !important;
}

/* Prime Plan Colors */
.modal-prime .Purchase-modal-text-title {
    color: #0a72ad !important;
}
.modal-prime .Payment-Selected-badge {
    background: #3b89b5 !important;
    color: #fff !important;
}
.modal-prime .Payment-summary-btn {
    background-color: #2da9ed !important;
    color: #fff !important;
}

/* Pro Plan Colors */
.modal-pro .Purchase-modal-text-title {
    color: #2a981a !important;
}
.modal-pro .Payment-Selected-badge {
    background: #3ec32b !important;
    color: #fff !important;
}
.modal-pro .Payment-summary-btn {
    background-color: #3ad024 !important;
    color: #fff !important;
}
</style>