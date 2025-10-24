@extends('header.subpage')

@section('content')
<div class="main">
    <section class="payment-cancel-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="payment-cancel-content">
                        <div class="cancel-icon mb-4">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" fill="#EF4444"/>
                                <path d="M15 9L9 15M9 9L15 15" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        
                        <h1 class="cancel-title mb-3">Payment Cancelled</h1>
                        <p class="cancel-message mb-4">
                            Your payment was cancelled. No charges have been made to your account.
                            You can try again anytime or explore our free membership options.
                        </p>
                        
                        <div class="cancel-actions">
                            <a href="/membership-plans" class="btn btn-primary me-3">Try Again</a>
                            <a href="/user/dashboard" class="btn btn-outline-primary">Go to Dashboard</a>
                        </div>
                        
                        <div class="help-section mt-5">
                            <h3 class="help-title mb-3">Need Help?</h3>
                            <p class="help-text mb-3">
                                If you're experiencing issues with the payment process, please contact our support team.
                            </p>
                            <a href="/contact-us" class="btn btn-outline-secondary">Contact Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.payment-cancel-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    min-height: 70vh;
}

.payment-cancel-content {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.cancel-icon {
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.cancel-title {
    color: #1f2937;
    font-size: 2.5rem;
    font-weight: 700;
}

.cancel-message {
    color: #6b7280;
    font-size: 1.1rem;
    line-height: 1.6;
}

.cancel-actions {
    margin-top: 30px;
}

.help-section {
    background: #f9fafb;
    padding: 30px;
    border-radius: 8px;
    border-left: 4px solid #6b7280;
}

.help-title {
    color: #374151;
    font-size: 1.5rem;
    font-weight: 600;
}

.help-text {
    color: #6b7280;
    font-size: 1rem;
    line-height: 1.6;
}

.btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #3b82f6;
    color: white;
    border: none;
}

.btn-primary:hover {
    background-color: #2563eb;
    color: white;
}

.btn-outline-primary {
    background-color: transparent;
    color: #3b82f6;
    border: 2px solid #3b82f6;
}

.btn-outline-primary:hover {
    background-color: #3b82f6;
    color: white;
}

.btn-outline-secondary {
    background-color: transparent;
    color: #6b7280;
    border: 2px solid #6b7280;
}

.btn-outline-secondary:hover {
    background-color: #6b7280;
    color: white;
}
</style>
@endsection
