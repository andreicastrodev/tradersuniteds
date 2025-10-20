@extends('header.subpage')

@section('content')
<div class="main">
    <section class="payment-success-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <div class="payment-success-content">
                        <div class="success-icon mb-4">
                            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" fill="#10B981"/>
                                <path d="M8 12L11 15L16 9" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        
                        <h1 class="success-title mb-3">Payment Successful!</h1>
                        <p class="success-message mb-4">
                            Thank you for your subscription to the {{ ucfirst($plan ?? '') }} Plan. 
                            Your membership is now active and you can enjoy all the premium features.
                        </p>
                        
                        <div class="success-details mb-4">
                            <div class="detail-item">
                                <strong>Plan:</strong> {{ ucfirst($plan ?? '') }} Plan
                            </div>
                            <div class="detail-item">
                                <strong>Duration:</strong> {{ $duration === 'two_year' ? 'Two Years' : 'Annual' }}
                            </div>
                            <div class="detail-item">
                                <strong>Status:</strong> Active
                            </div>
                        </div>
                        
                        <div class="success-actions">
                            <a href="/user/dashboard" class="btn btn-primary me-3">Go to Dashboard</a>
                            <a href="/user/tradegeek" class="btn btn-outline-primary">Start Learning</a>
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
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    min-height: 70vh;
}

.payment-success-content {
    background: white;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.success-icon {
    animation: bounce 1s ease-in-out;
}

@keyframes bounce {
    0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
    }
    40% {
        transform: translateY(-10px);
    }
    60% {
        transform: translateY(-5px);
    }
}

.success-title {
    color: #1f2937;
    font-size: 2.5rem;
    font-weight: 700;
}

.success-message {
    color: #6b7280;
    font-size: 1.1rem;
    line-height: 1.6;
}

.success-details {
    background: #f9fafb;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #10B981;
}

.detail-item {
    margin-bottom: 8px;
    color: #374151;
}

.success-actions {
    margin-top: 30px;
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
</style>
@endsection
