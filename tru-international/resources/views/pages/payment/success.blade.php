<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - Traders United</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body>
    <section class="payment-success-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="payment-success-card">
                        <!-- Logo -->
                        <div class="logo-container">
                            <div class="logo">
                                <span class="logo-tru">tru.</span>
                                <span class="logo-text">Traders United</span>
                            </div>
                        </div>
                        
                        <!-- Success Icon -->
                        <div class="success-icon-container">
                            <div class="success-icon">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" fill="#10B981"/>
                                    <path d="M8 12L11 15L16 9" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Success Content -->
                        <div class="success-content">
                            <h1 class="success-title">Payment Successful!</h1>
                            <p class="success-message">
                                Thank you for your subscription to the <strong>{{ ucfirst($plan ?? '') }} Plan</strong>. 
                                Your membership is now active and you can enjoy all the premium features.
                            </p>
                            
                            <!-- Plan Details Card -->
                            <div class="plan-details-card">
                                <div class="plan-details-header">
                                    <h3>Subscription Details</h3>
                                </div>
                                <div class="plan-details-content">
                                    <div class="detail-row">
                                        <span class="detail-label">Plan</span>
                                        <span class="detail-value">{{ ucfirst($plan ?? '') }} Plan</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Duration</span>
                                        <span class="detail-value">{{ $duration === 'two_year' ? 'Two Years' : 'Annual' }}</span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Status</span>
                                        <span class="detail-value status-active">Active</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="success-actions">
                                <a href="/user/dashboard" class="btn btn-primary">Go to Dashboard</a>
                                <a href="/user/tradegeek" class="btn btn-secondary">Start Learning</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.payment-success-section {
    padding: 80px 0;
    background: #f8fafc;
    min-height: 80vh;
    display: flex;
    align-items: center;
}

.payment-success-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.logo-container {
    background: #1a1a1a;
    padding: 24px 0;
    border-bottom: 1px solid #e5e7eb;
}

.logo {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.logo-tru {
    font-size: 24px;
    font-weight: 800;
    color: #f0c040;
    letter-spacing: -0.5px;
}

.logo-text {
    font-size: 20px;
    font-weight: 600;
    color: #ffffff;
    letter-spacing: -0.3px;
}

.success-icon-container {
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    padding: 40px 0;
    border-bottom: 1px solid #e5e7eb;
}

.success-icon {
    display: inline-block;
    animation: successPulse 2s ease-in-out infinite;
}

@keyframes successPulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.success-content {
    padding: 40px 32px;
}

.success-title {
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 16px;
    line-height: 1.2;
}

.success-message {
    font-size: 18px;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 32px;
}

.plan-details-card {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-bottom: 32px;
    overflow: hidden;
}

.plan-details-header {
    background: #ffffff;
    padding: 20px 24px;
    border-bottom: 1px solid #e5e7eb;
}

.plan-details-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
}

.plan-details-content {
    padding: 20px 24px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e5e7eb;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    font-size: 16px;
    font-weight: 600;
    color: #374151;
}

.detail-value {
    font-size: 16px;
    font-weight: 500;
    color: #0f172a;
}

.status-active {
    color: #10B981 !important;
    font-weight: 700;
}

.success-actions {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 14px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 16px;
    text-decoration: none;
    display: inline-block;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    min-width: 160px;
}

.btn-primary {
    background: #0a6ca0;
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(10, 108, 160, 0.25);
}

.btn-primary:hover {
    background: #085a8a;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(10, 108, 160, 0.35);
    color: #ffffff;
}

.btn-secondary {
    background: #ffffff;
    color: #0a6ca0;
    border: 2px solid #0a6ca0;
}

.btn-secondary:hover {
    background: #0a6ca0;
    color: #ffffff;
    transform: translateY(-1px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .payment-success-section {
        padding: 40px 0;
    }
    
    .success-content {
        padding: 32px 24px;
    }
    
    .success-title {
        font-size: 28px;
    }
    
    .success-message {
        font-size: 16px;
    }
    
    .success-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: 100%;
        max-width: 280px;
    }
    
    .detail-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
    }
    
    .detail-value {
        font-weight: 600;
    }
}
</style>
    </section>
</body>
</html>
