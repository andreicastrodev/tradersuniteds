{{-- Education Lesson CSS Styles --}}
<style>
/* Education Lesson Styles */

.user-overlay {
    position: fixed;
    top: 95px;
    right: 31px;
    z-index: 999;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    padding: 1.5rem;
    width: 280px;
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.user-overlay.hidden {
    transform: translateX(100%);
    opacity: 0;
    pointer-events: none;
}

.minimize-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    background: #6c757d;
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.minimize-btn:hover {
    background: #5a6268;
    transform: scale(1.1);
}

.expand-btn {
    position: fixed;
    top: 95px;
    right: 31px;
    z-index: 1001;
    width: 50px;
    height: 50px;
    background: #007bff;
    border: none;
    border-radius: 50%;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
    transition: all 0.3s ease;
    display: none;
    align-items: center;
    justify-content: center;
}

.expand-btn:hover {
    background: #0056b3;
    transform: scale(1.1);
}

.user-profile-section {
    text-align: center;
    margin-bottom: 1.5rem;
}

.user-profile-image {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto;
    border: 3px solid #e9ecef;
}

.progress-section {
    margin-bottom: 1.5rem;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    color: #666;
}

.progress-bar-container {
    width: 100%;
    height: 8px;
    background-color: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #007bff, #0056b3);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.lessons-completed {
    text-align: center;
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 1.5rem;
    padding: 0.75rem;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.navigation-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.nav-btn {
    padding: 0.75rem 1rem;
    border: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.nav-btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
}

.nav-btn-primary:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
    color: white;
    transform: translateY(-1px);
}

.nav-btn-secondary {
    background-color: #f8f9fa;
    color: #495057;
    border: 1px solid #dee2e6;
}

.nav-btn-secondary:hover {
    background-color: #e9ecef;
    color: #495057;
    transform: translateY(-1px);
}

.nav-btn:disabled,
.nav-btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none !important;
}

.nav-btn.scroll-disabled {
    opacity: 0.5 !important;
    cursor: not-allowed !important;
    transform: none !important;
    pointer-events: none;
}

.nav-btn.scroll-disabled:hover {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
    transform: none !important;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .user-overlay {
        position: fixed;
        top: 80px;
        right: 15px;
        width: 250px;
        padding: 1rem;
    }
    
    .expand-btn {
        top: 80px;
        right: 15px;
        width: 45px;
        height: 45px;
        font-size: 1.2rem;
    }
    
    .user-profile-image {
        width: 60px;
        height: 60px;
    }
    
    .nav-btn {
        padding: 0.6rem 0.8rem;
        font-size: 0.85rem;
    }
}
</style>
