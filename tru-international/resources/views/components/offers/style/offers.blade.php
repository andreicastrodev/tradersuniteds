<style>
    /* Fix modal positioning */
    /* Center the modal vertically and horizontally */
    /* Disable Bootstrap modal transitions to prevent jumping */
    #planConfirmationModal {
        transition: none !important;
    }
    
    #planConfirmationModal .modal-dialog {
        transition: none !important;
        transform: none !important;
    }
    
    /* Center when visible; avoid forcing display during hidden state */
    #planConfirmationModal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }
    
    /* Override Bootstrap's fade animation */
    #planConfirmationModal.fade .modal-dialog {
        transform: none !important;
    }
    
    #planConfirmationModal.show .modal-dialog {
        transform: none !important;
    }
    #planConfirmationModal .modal-dialog {
        margin: 0;                  /* Let flex centering handle spacing */
        max-width: 1000px;          /* Increased width for better spacing */
        width: 95%;                  /* Responsive width */
    }
    
    #planConfirmationModal .modal-content {
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        border: none;
        overflow: hidden;
    }
    
    #planConfirmationModal .modal-header {
        border-bottom: 1px solid #e9ecef;
        padding: 24px 32px;
    }
    
    #planConfirmationModal .modal-title {
        font-size: 24px;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }
    
    #planConfirmationModal .modal-body {
        padding: 32px;
    }
    
    #planConfirmationModal .modal-footer {
        border-top: 1px solid #e9ecef;
        padding: 24px 32px;
        gap: 12px;
    }
    
    .plan-selection-card {
        border: none;
        background: #ffffff;
        border-radius: 12px;
        padding: 0;
    }
    
    .plan-selection-card h4 {
        font-size: 20px;
        font-weight: 600;
        color: #1a1a1a;
        margin-bottom: 24px;
    }
    
    .plan-option {
        border: 2px solid #e1e5e9;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 16px;
        transition: all 0.2s ease;
        background: #ffffff;
        cursor: pointer;
    }
    
    .plan-option:hover {
        border-color: #0d6efd;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.12);
    }
    
    .plan-option:has(input[type="radio"]:checked) {
        border-color: #0d6efd;
        background: linear-gradient(135deg, #f0f6ff 0%, #e6f0ff 100%);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.18);
    }
    
    .plan-header {
        display: flex;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .plan-header input[type="radio"] {
        margin-right: 12px;
        width: 18px;
        height: 18px;
        accent-color: #0d6efd;
    }
    
    .plan-header label {
        display: flex;
        align-items: center;
        margin: 0;
        cursor: pointer;
        flex: 1;
        font-size: 16px;
        font-weight: 500;
        color: #1a1a1a;
    }
    
    .discount-badge {
        background: linear-gradient(135deg, #00d4aa 0%, #00b894 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .plan-price {
        margin-bottom: 12px;
    }
    
    .price-amount {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1;
    }
    
    .price-period {
        font-size: 18px;
        color: #6b7280;
        font-weight: 400;
    }
    
    .original-price {
        text-decoration: line-through;
        color: #9ca3af;
        margin-left: 12px;
        font-size: 16px;
    }
    
    .plan-description {
        font-size: 14px;
        color: #6b7280;
        line-height: 1.5;
    }
    
    .plan-benefits {
        background: #ffffff;           /* Remove greenish tint */
        border: 1px solid #e9ecef;    /* Subtle divider like Stripe */
        border-radius: 12px;
        padding: 28px;
        height: fit-content;
    }
    
    .plan-benefits h5 {
        color: #1a1a1a;
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    .plan-benefits ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .plan-benefits li {
        padding: 8px 0;
        position: relative;
        padding-left: 28px;
        font-size: 14px;
        color: #374151;
        line-height: 1.5;
    }
    
    .plan-benefits li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #00d4aa;
        font-weight: bold;
        font-size: 16px;
    }
    
    /* Stripe-like button styling */
    #planConfirmationModal .btn-secondary {
        background: #ffffff;
        border: 2px solid #e1e5e9;
        color: #6b7280;
        font-weight: 500;
        padding: 12px 24px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    
    #planConfirmationModal .btn-secondary:hover {
        border-color: #d1d5db;
        color: #374151;
    }
    
    #planConfirmationModal .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(13, 110, 253, 0.35);
    }
    
    #planConfirmationModal .btn-primary:hover {
        background: linear-gradient(135deg, #0b5ed7 0%, #0a53be 100%);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.45);
        transform: translateY(-1px);
    }
    
    #planConfirmationModal .btn-primary:active {
        transform: translateY(0);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        #planConfirmationModal .modal-dialog {
            width: 98%;
            max-width: none;
            margin: 16px;
        }
        
        #planConfirmationModal .modal-body {
            padding: 24px 20px;
        }
        
        #planConfirmationModal .modal-header,
        #planConfirmationModal .modal-footer {
            padding: 20px;
        }
    }

    /* Clean Professional Plan Cards */
    .offers-second-section-cards-div {
        gap: 32px;                     /* More space between cards */
        margin-top: 40px;
        padding: 0;                    /* Let cards use full container width */
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-between; /* Spread evenly across row */
        align-items: stretch;
        width: 100%;
        max-width: 80%;                /* Constrain row to 80% of container */
        margin-left: auto;              /* Center the row */
        margin-right: auto;
    }

    .offers-second-section-card-content {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #9ca3af !important;   /* lighter neutral border */
        overflow: hidden;
        transition: all 0.3s ease;
        height: auto;                   /* allow natural height */
        min-height: 380px;              /* reduced height for a tighter layout */
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        position: relative;
        flex: 1 1 0;                   /* Grow to fill available width evenly */
        max-width: none;               /* Remove hard cap so it can expand */
    }

    .offers-second-section-card-content:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

/* Unified styles for all plan headers (Free, Standard, Prime, Pro) */
#offers-second-section-card-free .offers-second-section-card-free,
#offers-second-section-card-standard .offers-second-section-card-standard,
#offers-second-section-card-prime .offers-second-section-card-prime,
#offers-second-section-card-pro .offers-second-section-card-pro {
    background: #ffffff;
    padding: 24px 20px;
    text-align: left;
    border-radius: 12px 12px 0 0;
    border: 1px solid #9ca3af !important;
    border-bottom: none !important;
}

/* Benefits comparison table - Stripe-like dark UI */
#offers-benefits-section {
    background: #f8fafc; /* light slate */
}
#offers-benefits-section h2 {
    color: #111827;
}
#offers-benefits-section .benefit-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
}
#benefits-table {
    --bs-table-bg: #ffffff;
    color: #111827;
    border-color: #e5e7eb;
}
#benefits-table th {
    color: #6b7280;
    font-weight: 700 !important; /* base weight for all th */
    font-size: 0.95rem;
}
#benefits-table thead th {
    color: #111827 !important;         /* darker, higher-contrast plan names */
    font-weight: 800 !important;       /* extra bold for header row */
    letter-spacing: .2px;
}
#benefits-table td, #benefits-table th {
    border-color: transparent !important; /* remove row borders */
}
#benefits-table td { font-size: 0.95rem; }

/* TradingView‑like comparison layout (light mode) */
#benefits-table { table-layout: fixed; }
#benefits-table thead th { position: sticky; top: 0; z-index: 2; background: #ffffff; padding-left: 28px !important; padding-right: 28px !important; }
#benefits-table thead th:first-child { left: 0; z-index: 3; position: sticky; }
#benefits-table tbody td:first-child,
#benefits-table thead th:first-child { position: sticky; left: 0; background: #ffffff; padding-left: 28px !important; }
#benefits-table tbody tr:hover td { background: #f3f4f6; }
#benefits-table th, #benefits-table td { padding-top: 22px !important; padding-bottom: 22px !important; padding-left: 24px !important; padding-right: 24px !important; }
#benefits-table th:not(:first-child),
#benefits-table td:not(:first-child) { text-align: center; width: 13%; }
#benefits-table td:first-child { width: 48%; }
#offers-benefits-section .table-responsive { border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; background: #ffffff; }
#benefits-table { background: #ffffff; }

    /* Mobile responsiveness for benefits table */
    @media (max-width: 768px) {
        #offers-benefits-section .table-responsive {
            overflow-x: auto !important;          /* enable horizontal scroll */
            -webkit-overflow-scrolling: touch;     /* momentum scrolling */
            position: relative;
        }
        /* On small screens, hide the separate comparison table */
        #offers-benefits-section { display: none !important; }
        /* And show the per-card benefits again for better usability */
        #offers-second-section [class^="offers-second-section-card-second-div-"] { display: flex !important; }
        #offers-second-section [class^="offers-second-section-card-second-div-"] .d-none { display: block !important; }
        #offers-second-section [class^="offers-second-section-card-second-div-"] p { font-size: 15px !important; line-height: 1.55 !important; }
        /* create subtle edge fade to hint scroll */
        #offers-benefits-section .table-responsive:after {
            content: "";
            position: absolute;
            top: 0; right: 0; width: 24px; height: 100%;
            pointer-events: none;
            background: linear-gradient(270deg, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
        }
        #benefits-table {
            min-width: 720px;                      /* wider than viewport to allow scroll */
        }
        #benefits-table th, #benefits-table td {
            padding-top: 14px !important;
            padding-bottom: 14px !important;
            padding-left: 12px !important;
            padding-right: 12px !important;
            font-size: 14px !important;
        }
        #benefits-table thead th { font-size: 14px !important; }
        /* keep first column sticky on mobile too */
        #benefits-table thead th:first-child,
        #benefits-table tbody td:first-child {
            left: 0;
            position: sticky;
            background: #ffffff;
            z-index: 3;
        }
    }
/* Unified title styles */
#offers-second-section-card-free .offers-second-section-card-title,
#offers-second-section-card-standard .offers-second-section-card-title,
#offers-second-section-card-prime .offers-second-section-card-title,
#offers-second-section-card-pro .offers-second-section-card-title {
    font-size: 24px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 6px;
}

/* Unified price styles */
#offers-second-section-card-free .offers-second-section-card-price,
#offers-second-section-card-standard .offers-second-section-card-price,
#offers-second-section-card-prime .offers-second-section-card-price,
#offers-second-section-card-pro .offers-second-section-card-price {
    font-size: 36px;
    font-weight: 800;
    color: #0f172a; /* deeper heading color to match header contrast */
    margin-bottom: 16px;
    display: flex;                 /* align amount and span in one row */
    align-items: center;           /* vertically center the span */
    gap: 6px;                      /* space between amount and span */
    text-align: left;              /* keep left alignment overall */
}

/* Unified /year span color */
#offers-second-section-card-free .offers-second-section-card-price span,
#offers-second-section-card-standard .offers-second-section-card-price span,
#offers-second-section-card-prime .offers-second-section-card-price span,
#offers-second-section-card-pro .offers-second-section-card-price span {
    font-size: 16px;
    font-weight: 500;
    color: #6b7280;
    line-height: 1;                /* avoid vertical misalignment */
    display: inline-block;         /* allow proper centering with flex */
}

/* Unified button base styles */
#offers-second-section-card-free .offers-second-section-card-btn-free,
#offers-second-section-card-standard .offers-second-section-card-btn-standard,
#offers-second-section-card-prime .offers-second-section-card-btn-prime,
#offers-second-section-card-pro .offers-second-section-card-btn-pro {
    background: #0d6efd; /* primary */
    border-radius: 8px;
    padding: 14px 24px;
    transition: all 0.2s ease;
    width: 100%;
}

/* Unified button hover styles */
#offers-second-section-card-free .offers-second-section-card-btn-free:hover,
#offers-second-section-card-standard .offers-second-section-card-btn-standard:hover,
#offers-second-section-card-prime .offers-second-section-card-btn-prime:hover,
#offers-second-section-card-pro .offers-second-section-card-btn-pro:hover {
    background: #0b5ed7; /* hover */
    transform: translateY(-1px);
}

    /* Free Plan - Clean White */
    #offers-second-section-card-free .offers-second-section-card-free {
        background: #ffffff;
        padding: 24px 20px;
        text-align: left;
        border-radius: 12px 12px 0 0;
        border: 1px solid #9ca3af !important;
        border-bottom: none !important;
        height: auto !important;        /* ensure no fixed height */
        min-height: auto !important;    /* ensure no min-height */
    }
    /* Remove large gap after hiding descriptions */
    #offers-second-section-card-free .offers-second-section-card-free .mt-auto {
        margin-top: 12px !important;
    }

    #offers-second-section-card-free .offers-second-section-card-title {
        font-size: 24px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

/* Show brief highlight descriptions on cards */
#offers-second-section-card-free .offers-second-section-card-description,
#offers-second-section-card-standard .offers-second-section-card-description,
#offers-second-section-card-prime .offers-second-section-card-description,
#offers-second-section-card-pro .offers-second-section-card-description {
    display: block !important;
    margin: 8px 0 12px 0;
    font-weight: 400 !important;
    color: #6b7280;
    font-size: 14px;
    line-height: 1.6 !important;       /* consistent line height */
    min-height: 90px !important;       /* 4 lines x 1.6 x 14px ≈ 89.6px */
    max-height: 90px !important;       /* fixed height so buttons align */
    overflow: hidden;                  /* hide overflow text */
    display: -webkit-box !important;   /* enable multiline clamp */
    -webkit-line-clamp: 4;             /* show up to 4 lines */
    -webkit-box-orient: vertical;      
}

    #offers-second-section-card-free .offers-second-section-card-price {
        font-size: 36px;
        font-weight: 800;
        color: #374151;
        margin-bottom: 16px;
    }

    #offers-second-section-card-free .offers-second-section-card-btn-free {
        background: #0d6efd;
        border-radius: 8px;
        padding: 14px 24px;
        transition: all 0.2s ease;
        width: 100%;
    }

    #offers-second-section-card-free .offers-second-section-card-btn-free:hover {
        background: #0b5ed7;
        transform: translateY(-1px);
    }

    /* Standard Plan - Clean White */
    #offers-second-section-card-standard .offers-second-section-card-standard {
        background: #ffffff;
        padding: 24px 20px;
        text-align: left;
        border-radius: 12px 12px 0 0;
        border: 1px solid #9ca3af !important;   /* lighter neutral border */
        border-bottom: none !important;
        height: auto !important;
        min-height: auto !important;
    }
    #offers-second-section-card-standard .offers-second-section-card-standard .mt-auto {
        margin-top: 12px !important;
    }

    #offers-second-section-card-standard .offers-second-section-card-title {
        font-size: 24px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

    /* (Descriptions moved to modal) */

    #offers-second-section-card-standard .offers-second-section-card-price {
        font-size: 36px;
        font-weight: 800;
        color: #374151;
        margin-bottom: 16px;
    }

    #offers-second-section-card-standard .offers-second-section-card-price span {
        font-size: 16px;
        font-weight: 500;
        color: #6b7280;
    }

    #offers-second-section-card-standard .offers-second-section-card-btn-standard {
        background: #0d6efd;
        border-radius: 8px;
        padding: 14px 24px;
        transition: all 0.2s ease;
        width: 100%;
    }

    #offers-second-section-card-standard .offers-second-section-card-btn-standard:hover {
        background: #0b5ed7;
        transform: translateY(-1px);
    }

    /* Prime Plan - Clean White */
    #offers-second-section-card-prime .offers-second-section-card-prime {
        background: #ffffff;
        padding: 24px 20px;
        text-align: left;
        border-radius: 12px 12px 0 0;
        border: 1px solid #9ca3af !important;
        border-bottom: none !important;
        height: auto !important;
        min-height: auto !important;
    }
    #offers-second-section-card-prime .offers-second-section-card-prime .mt-auto {
        margin-top: 12px !important;
    }

    #offers-second-section-card-prime .offers-second-section-card-title {
        font-size: 24px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

    /* (Descriptions moved to modal) */

    #offers-second-section-card-prime .offers-second-section-card-price {
        font-size: 36px;
        font-weight: 800;
        color: #374151;
        margin-bottom: 16px;
    }

    #offers-second-section-card-prime .offers-second-section-card-price span {
        font-size: 16px;
        font-weight: 500;
        color: #6b7280;
    }

    #offers-second-section-card-prime .offers-second-section-card-btn-prime {
        background: #0d6efd;
        border-radius: 8px;
        padding: 14px 24px;
        transition: all 0.2s ease;
        width: 100%;
    }

    #offers-second-section-card-prime .offers-second-section-card-btn-prime:hover {
        background: #0b5ed7;
        transform: translateY(-1px);
    }

    /* Pro Plan - Clean White (no highlight) */
    #offers-second-section-card-pro .offers-second-section-card-content {
        background: #ffffff;
        border: 1px solid #9ca3af !important;   /* lighter neutral border */
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    #offers-second-section-card-pro .offers-second-section-card-content:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    #offers-second-section-card-pro .offers-second-section-card-pro {
        background: #ffffff;
        padding: 24px 20px;
        text-align: left;
        border-radius: 12px 12px 0 0;
        border: 1px solid #9ca3af !important;
        border-bottom: none !important;
        height: auto !important;
        min-height: auto !important;
    }
    #offers-second-section-card-pro .offers-second-section-card-pro .mt-auto {
        margin-top: 12px !important;
    }

    #offers-second-section-card-pro .offers-second-section-card-title {
        font-size: 24px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
    }

    /* (Descriptions moved to modal) */

    #offers-second-section-card-pro .offers-second-section-card-price {
        font-size: 36px;
        font-weight: 800;
        color: #374151;
        margin-bottom: 16px;
    }
    #offers-second-section-card-pro .offers-second-section-card-price span {
        font-size: 16px;
        font-weight: 500;
        color: #6b7280;
    }

    /* Ensure Pro '/year' matches others */
    #offers-second-section-card-pro .offers-second-section-card-price span {
        font-size: 16px;
        font-weight: 500;
        color: #6b7280;
    }

    #offers-second-section-card-pro .offers-second-section-card-btn-pro {
        background: #0d6efd;
        color: #ffffff;
        border-radius: 8px;
        padding: 14px 24px;
        transition: all 0.2s ease;
        width: 100%;
    }

    #offers-second-section-card-pro .offers-second-section-card-btn-pro:hover {
        background: #0b5ed7;
        transform: translateY(-1px);
    }

    /* Ensure Pro button text is white */
    #offers-second-section-card-pro .offers-second-section-card-btn-txt {
        color: #ffffff;
    }

    /* Benefits Section */
    .offers-second-section-card-second-div-free,
    .offers-second-section-card-second-div-standard,
    .offers-second-section-card-second-div-prime,
    .offers-second-section-card-second-div-pro {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        border: 1px solid #9ca3af !important;   /* lighter neutral border */
        border-top: none !important;         /* connect with header panel */
        border-radius: 0 0 12px 12px;
        margin-top: 8px !important;          /* tighten gap from button */
    }

    .offers-second-section-card-second-div-first-txt {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    /* Increase card title and description sizes (force override) */
    #offers-second-section .offers-second-section-card-title,
    .offers-second-section-card-title {
        font-size: 30px !important;
        line-height: 1.25 !important;
    }
    #offers-second-section .offers-second-section-card-description,
    .offers-second-section-card-description,
    .offers-second-section-card-description i {
        font-size: 18px !important;
        line-height: 1.6 !important;
    }

    /* Ensure text visibility */
    .offers-second-section-card-second-div-txt {
        font-size: 14px !important;
        line-height: 1.5 !important;
        margin: 0 !important;
        flex: 1;
        color: inherit !important;
        font-weight: 600 !important;   /* Bold benefits text across all plans */
    }

    /* Normalize boldness across all plan benefit items */
    #offers-second-section [class^="offers-second-section-card-second-div-"] p {
        font-weight: 600 !important;
    }
    #offers-second-section [class^="offers-second-section-card-second-div-"] strong,
    #offers-second-section [class^="offers-second-section-card-second-div-"] b {
        font-weight: inherit !important;
    }

    /* Force text colors and visibility for each plan */
    #offers-second-section-card-free .offers-second-section-card-second-div-txt,
    #offers-second-section-card-free p.offers-second-section-card-second-div-txt {
        color: #374151 !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }

    #offers-second-section-card-standard .offers-second-section-card-second-div-txt,
    #offers-second-section-card-standard p.offers-second-section-card-second-div-txt {
        color: #374151 !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }

    #offers-second-section-card-prime .offers-second-section-card-second-div-txt,
    #offers-second-section-card-prime p.offers-second-section-card-second-div-txt {
        color: #374151 !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }

    #offers-second-section-card-pro .offers-second-section-card-second-div-txt,
    #offers-second-section-card-pro p.offers-second-section-card-second-div-txt {
        color: #ffffff !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
    }

    /* Additional specificity for paragraph elements */
    #offers-second-section-card-standard p,
    #offers-second-section-card-pro p {
        color: inherit !important;
        opacity: 1 !important;
        visibility: visible !important;
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Override any Bootstrap or other CSS that might be hiding text */
    .offers-second-section-card-content p {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        color: inherit !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Specific targeting for the problematic cards */
    #offers-second-section-card-standard .offers-second-section-card-second-div-standard p,
    #offers-second-section-card-pro .offers-second-section-card-second-div-pro p {
        display: block !important;
        opacity: 1 !important;
        visibility: visible !important;
        color: inherit !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        height: auto !important;
    }

    .check {
        margin-right: 12px;
        margin-top: 2px;
        flex-shrink: 0;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Checkmark styling for each plan - no circular backgrounds */
    #offers-second-section-card-free .check {
        background: none;
    }

    #offers-second-section-card-free .check svg {
        width: 16px;
        height: 16px;
    }

    #offers-second-section-card-free .check svg path {
        fill: #374151;
    }

    #offers-second-section-card-standard .check {
        background: none;
    }

    #offers-second-section-card-standard .check svg {
        width: 16px;
        height: 16px;
    }

    #offers-second-section-card-standard .check svg path {
        fill: #374151;
    }

    #offers-second-section-card-prime .check {
        background: none;
    }

    #offers-second-section-card-prime .check svg {
        width: 16px;
        height: 16px;
    }

    #offers-second-section-card-prime .check svg path {
        fill: #374151;
    }

    #offers-second-section-card-pro .check {
        background: none;
    }

    #offers-second-section-card-pro .check svg {
        width: 16px;
        height: 16px;
    }

    #offers-second-section-card-pro .check svg path {
        fill: #374151;
    }

    /* Text color rules for each plan */
    #offers-second-section-card-free .offers-second-section-card-second-div-first-txt,
    #offers-second-section-card-free .offers-second-section-card-second-div-txt,
    #offers-second-section-card-free p {
        color: #374151 !important;
    }

    #offers-second-section-card-standard .offers-second-section-card-second-div-first-txt,
    #offers-second-section-card-standard .offers-second-section-card-second-div-txt,
    #offers-second-section-card-standard p {
        color: #374151 !important;
    }

    #offers-second-section-card-prime .offers-second-section-card-second-div-first-txt,
    #offers-second-section-card-prime .offers-second-section-card-second-div-txt,
    #offers-second-section-card-prime p {
        color: #374151 !important;
    }

    /* Pro benefits text colors on white section */
    #offers-second-section-card-pro .offers-second-section-card-second-div-pro,
    #offers-second-section-card-pro .offers-second-section-card-second-div-pro p,
    #offers-second-section-card-pro .offers-second-section-card-second-div-pro .offers-second-section-card-second-div-first-txt {
        color: #374151 !important;
    }

    /* Button text styling */
    .offers-second-section-card-btn-txt {
        font-size: 16px;
        font-weight: 600;
    }

    #offers-second-section-card-pro .offers-second-section-card-btn-txt {
        color: #ffffff;
    }

    /* Responsive adjustments for cards */
    @media (max-width: 1200px) {
        .offers-second-section-cards-div {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .offers-second-section-card-content {
            min-width: 250px;
            max-width: 280px;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 768px) {
        .offers-second-section-cards-div {
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }
        
        .offers-second-section-card-content {
            min-width: 100%;
            max-width: 100%;
            margin-bottom: 0;
        }
        
        .offers-second-section-card-title {
            font-size: 22px !important;
        }
        
        .offers-second-section-card-price {
            margin: none !important;
            font-size: 32px !important;
        }
        
        .offers-second-section-card-free,
        .offers-second-section-card-standard,
        .offers-second-section-card-prime,
        .offers-second-section-card-pro {
            padding: 24px 20px !important;
        }
        
        .offers-second-section-card-second-div-free,
        .offers-second-section-card-second-div-standard,
        .offers-second-section-card-second-div-prime,
        .offers-second-section-card-second-div-pro {
            padding: 24px 20px !important;
        }
    }
</style>
