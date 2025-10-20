@guest
<!-- Login Required Popup Modal -->
<div id="loginRequiredModal" class="login-required-modal" style="display: none;">
    <!-- Blur backdrop -->
    <div class="login-required-backdrop"></div>
    
    <!-- Modal content -->
    <div class="login-required-modal-content">
        <button class="login-required-close-btn" onclick="closeLoginModal()">&times;</button>
        
        <!-- Left side - Image -->
        <div class="login-required-image-section">
            <div class="login-required-image-placeholder">
                                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 12l2 2 4-4"/>
                    <path d="M21 12c-1 0-3-1-3-3s2-3 3-3 3 1 3 3-2 3-3 3"/>
                    <path d="M3 12c1 0 3-1 3-3s-2-3-3-3-3 1-3 3 2 3 3 3"/>
                    <path d="M12 3c0 1-1 3-3 3s-3-2-3-3 1-3 3-3 3 2 3 3"/>
                    <path d="M12 21c0-1 1-3 3-3s3 2 3 3-1 3-3 3-3-2-3-3"/>
                </svg>
                <p class="login-required-image-text">Access Premium Content</p>
            </div>
        </div>
        
        <!-- Right side - Content -->
        <div class="login-required-content-section">
            <h2 class="login-required-title">Sign In Required</h2>
            <p class="login-required-message">You need to be logged in to read the rest of this lesson.</p>
            <a href="{{ route('login') }}" class="login-required-btn">Sign In</a>
        </div>
    </div>
</div>
@endguest
