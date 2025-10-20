// ===== Navigation Auto-Hide on Scroll =====
let lastScrollTop = 0;
let scrollTimeout;
const navbar = document.querySelector('.mobile-bottom-nav');
const scrollThreshold = 10;
let isScrolling = false;

function handleNavScroll() {
    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
    
    if (currentScroll < 0) return;
    
    // Always show at top
    if (currentScroll <= 100) {
        navbar.classList.remove('nav-hidden');
        return;
    }
    
    // Scrolling DOWN - Hide (icon-only mode)
    if (currentScroll > lastScrollTop && currentScroll > scrollThreshold) {
        navbar.classList.add('nav-hidden');
    } else if (currentScroll < lastScrollTop) {
        // Scrolling UP - Show full navbar
        navbar.classList.remove('nav-hidden');
    }
    
    lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
}

// Throttle scroll events
let ticking = false;
window.addEventListener('scroll', function() {
    if (!ticking) {
        window.requestAnimationFrame(function() {
            handleNavScroll();
            ticking = false;
        });
        ticking = true;
    }
}, { passive: true });

// Show full navbar after 1.5s of no scrolling
window.addEventListener('scroll', function() {
    isScrolling = true;
    clearTimeout(scrollTimeout);
    
    scrollTimeout = setTimeout(function() {
        isScrolling = false;
        navbar.classList.remove('nav-hidden');
    }, 1500);
}, { passive: true });

// ===== Initialize Application =====
function initApp() {
    initNavigation();
    initHeader();
    initMobileFeatures();
    
    if (navbar) {
        navbar.classList.remove('nav-hidden');
    }
}

// ===== Navigation System =====
function initNavigation() {
    const navLinks = document.querySelectorAll('.nav-link, .nav-item');
    const currentSection = new URLSearchParams(window.location.search).get('section') || 'home';
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.includes(`section=${currentSection}`)) {
            link.classList.add('active');
        }
    });
    
    const mobileNavItems = document.querySelectorAll('.mobile-bottom-nav .nav-item');
    mobileNavItems.forEach(item => {
        item.addEventListener('click', function(e) {
            if (navigator.vibrate) {
                navigator.vibrate(10);
            }
            
            // Show full navbar on click
            navbar.classList.remove('nav-hidden');
            
            createRipple(e, this);
        });
    });
}

// ===== Ripple Effect =====
function createRipple(event, element) {
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.cssText = `
        position: absolute;
        width: ${size}px;
        height: ${size}px;
        left: ${x}px;
        top: ${y}px;
        background: rgba(37, 99, 235, 0.3);
        border-radius: 50%;
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    `;
    
    element.style.position = 'relative';
    element.style.overflow = 'hidden';
    element.appendChild(ripple);
    
    setTimeout(() => ripple.remove(), 600);
}

const style = document.createElement('style');
style.textContent = `
    @keyframes ripple-animation {
        to {
            transform: scale(2);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ===== Header System =====
function initHeader() {
    const mobileNotificationBtn = document.getElementById('mobileNotificationBtn');
    if (mobileNotificationBtn) {
        mobileNotificationBtn.addEventListener('click', () => {
            openNotifications();
            if (navigator.vibrate) {
                navigator.vibrate(10);
            }
        });
    }
}

// ===== Mobile Features =====
function initMobileFeatures() {
    const notificationOffcanvas = document.getElementById('notificationOffcanvas');
    if (notificationOffcanvas) {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === 'class') {
                    if (notificationOffcanvas.classList.contains('active')) {
                        document.body.style.overflow = 'hidden';
                        navbar.classList.remove('nav-hidden');
                    } else {
                        document.body.style.overflow = '';
                    }
                }
            });
        });
        
        observer.observe(notificationOffcanvas, {
            attributes: true
        });
    }
}

// ===== Notification Functions =====
window.openNotifications = function() {
    const offcanvas = document.getElementById('notificationOffcanvas');
    if (offcanvas) {
        offcanvas.classList.add('active');
    }
}

window.closeNotifications = function() {
    const offcanvas = document.getElementById('notificationOffcanvas');
    if (offcanvas) {
        offcanvas.classList.remove('active');
    }
}

document.addEventListener('click', function(e) {
    const offcanvas = document.getElementById('notificationOffcanvas');
    if (offcanvas && offcanvas.classList.contains('active')) {
        if (!offcanvas.contains(e.target) && !e.target.closest('#mobileNotificationBtn')) {
            closeNotifications();
        }
    }
});

// ===== Resource Functions =====
window.viewResourceDetails = function(resourceId) {
    window.location.href = `?section=resources&action=view&id=${resourceId}`;
}

window.requestResource = function(resourceId) {
    if (confirm('Send resource request?')) {
        console.log('Requesting resource:', resourceId);
        alert('Resource request sent successfully!');
    }
}

// ===== Profile Functions =====
window.editProfile = function() {
    window.location.href = '?section=profile&action=edit';
}

window.uploadProfilePhoto = function() {
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/*';
    fileInput.onchange = function(e) {
        const file = e.target.files[0];
        if (file) {
            console.log('Uploading profile photo:', file.name);
            alert('Profile photo uploaded successfully!');
        }
    };
    fileInput.click();
}

// ===== Alert Functions =====
window.sendEmergencyAlert = function(alertType) {
    if (confirm(`Send ${alertType} emergency alert?`)) {
        console.log('Sending emergency alert:', alertType);
        navbar.classList.remove('nav-hidden');
        alert('Emergency alert sent! Help is on the way.');
    }
}

// ===== Smooth Scroll =====
function smoothScrollTo(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// ===== Initialize when DOM is ready =====
document.addEventListener('DOMContentLoaded', () => {
    initApp();
});

// ===== Handle Back Button =====
window.addEventListener('popstate', function(event) {
    location.reload();
});

// ===== Pull to Refresh =====
let touchStartY = 0;
let touchEndY = 0;

document.addEventListener('touchstart', e => {
    touchStartY = e.changedTouches[0].screenY;
}, { passive: true });

document.addEventListener('touchend', e => {
    touchEndY = e.changedTouches[0].screenY;
    handlePullToRefresh();
}, { passive: true });

function handlePullToRefresh() {
    if (touchEndY - touchStartY > 100 && window.scrollY === 0) {
        location.reload();
    }
}

// ===== Online/Offline Detection =====
window.addEventListener('online', () => {
    console.log('Back online');
    navbar.classList.remove('nav-hidden');
});

window.addEventListener('offline', () => {
    console.log('Connection lost');
    alert('You are currently offline. Some features may not be available.');
    navbar.classList.remove('nav-hidden');
});

// ===== Prevent Double Tap Zoom =====
let lastTouchEnd = 0;
document.addEventListener('touchend', function(event) {
    const now = Date.now();
    if (now - lastTouchEnd <= 300) {
        event.preventDefault();
    }
    lastTouchEnd = now;
}, false);

// ===== Touch Feedback =====
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('button, .btn');
    
    buttons.forEach(button => {
        button.addEventListener('touchstart', function() {
            this.style.opacity = '0.7';
        }, { passive: true });
        
        button.addEventListener('touchend', function() {
            this.style.opacity = '1';
        }, { passive: true });
    });
});

// ===== Show navbar on visibility change =====
document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'visible') {
        navbar.classList.remove('nav-hidden');
    }
});

// ===== Notification Functions =====
window.markAsRead = function(notificationId) {
    console.log('Marking notification as read:', notificationId);
    const notificationItem = document.querySelector(`[data-notification-id="${notificationId}"]`);
    if (notificationItem) {
        notificationItem.classList.remove('unread');
    }
}

window.markAllAsRead = function() {
    console.log('Marking all notifications as read');
    const unreadNotifications = document.querySelectorAll('.notification-item.unread');
    unreadNotifications.forEach(item => {
        item.classList.remove('unread');
    });
    alert('All notifications marked as read!');
}