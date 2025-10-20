@guest
<style>
    /* Login Required Modal Styles */
    .login-required-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Blur backdrop that covers the entire page */
    .login-required-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        opacity: 0;
    }

    /* Prevent body scroll when modal is open */
    body.modal-open {
        overflow: hidden;
    }

    .login-required-modal-content {
        background: white;
        border-radius: 8px;
        max-width: 600px;
        width: 90%;
        position: relative;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        display: flex;
        overflow: hidden;
        min-height: 400px;
        opacity: 0;
        transform: scale(0.8);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .login-required-close-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-required-close-btn:hover {
        color: #333;
    }

    /* Image Section (Left Side) */
    .login-required-image-section {
        flex: 1;
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        position: relative;
    }

    .login-required-image-placeholder {
        text-align: center;
        color: white;
    }

    .login-required-image-placeholder svg {
        margin-bottom: 15px;
    }

    .login-required-image-text {
        font-size: 16px;
        font-weight: 500;
        margin: 0;
        opacity: 0.9;
    }

    /* Content Section (Right Side) */
    .login-required-content-section {
        flex: 1;
        padding: 40px 30px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-required-title {
        font-size: 28px;
        font-weight: 600;
        color: #333;
        margin: 0 0 20px 0;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .login-required-message {
        font-size: 16px;
        color: #666;
        margin: 0 0 30px 0;
        line-height: 1.6;
    }

    .login-required-btn {
        display: inline-block;
        background-color: #007bff;
        color: white;
        padding: 14px 30px;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 16px;
        text-align: center;
        width: 100%;
        box-sizing: border-box;
        transition: background-color 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .login-required-btn:hover {
        background-color: #0056b3;
        color: white;
        text-decoration: none;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .login-required-modal-content {
            flex-direction: column;
            max-width: 400px;
            min-height: auto;
        }
        
        .login-required-image-section {
            padding: 30px 20px;
        }
        
        .login-required-content-section {
            padding: 30px 25px;
        }
        
        .login-required-title {
            font-size: 24px;
        }
        
        .login-required-image-placeholder svg {
            width: 60px;
            height: 60px;
        }
    }

    @media (max-width: 480px) {
        .login-required-modal-content {
            margin: 10px;
            width: calc(100% - 20px);
        }
        
        .login-required-title {
            font-size: 22px;
        }
    }
</style>
@endguest
