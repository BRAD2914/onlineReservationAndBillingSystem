/**
 * Mobile Enhancements for Casa Rafael Booking System
 * Provides interactive mobile features and touch optimizations
 */

(function() {
    'use strict';
    
    // Check if already initialized
    if (window.mobileEnhancementsLoaded) {
        return;
    }
    window.mobileEnhancementsLoaded = true;

// Sidebar Toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    sidebar.classList.toggle('active');
    overlay.classList.toggle('active');
    
    // Prevent body scroll when sidebar is open
    if (sidebar.classList.contains('active')) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
}

// Close sidebar when clicking a link (mobile)
document.addEventListener('DOMContentLoaded', function() {
    if (window.innerWidth <= 768) {
        const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                setTimeout(() => {
                    toggleSidebar();
                }, 200);
            });
        });
    }
});

// Swipe to close sidebar
let swipeTouchStartX = 0;
let swipeTouchEndX = 0;

document.addEventListener('touchstart', function(e) {
    swipeTouchStartX = e.changedTouches[0].screenX;
}, { passive: true });

document.addEventListener('touchend', function(e) {
    swipeTouchEndX = e.changedTouches[0].screenX;
    handleSwipeGesture();
}, { passive: true });

function handleSwipeGesture() {
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;
    
    const swipeDistance = swipeTouchEndX - swipeTouchStartX;
    
    // Swipe left to close sidebar (when open)
    if (swipeDistance < -50 && sidebar.classList.contains('active')) {
        toggleSidebar();
    }
    
    // Swipe right to open sidebar (when closed and starting from left edge)
    if (swipeDistance > 50 && swipeTouchStartX < 50 && !sidebar.classList.contains('active')) {
        toggleSidebar();
    }
}

// Toast Notification System
function showToast(message, type = 'info', duration = 3000) {
    // Remove existing toast
    const existingToast = document.querySelector('.toast');
    if (existingToast) {
        existingToast.remove();
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icon = document.createElement('div');
    icon.className = 'toast-icon';
    icon.innerHTML = type === 'success' ? '<i class="fas fa-check"></i>' : 
                     type === 'error' ? '<i class="fas fa-times"></i>' : 
                     '<i class="fas fa-info"></i>';
    
    const messageEl = document.createElement('div');
    messageEl.className = 'toast-message';
    messageEl.textContent = message;
    
    toast.appendChild(icon);
    toast.appendChild(messageEl);
    document.body.appendChild(toast);
    
    // Show toast
    setTimeout(() => toast.classList.add('show'), 100);
    
    // Hide and remove toast
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

// Pull to Refresh
let refreshPullStartY = 0;
let refreshPullMoveY = 0;
let isRefreshPulling = false;
const refreshPullThreshold = 80;

document.addEventListener('touchstart', function(e) {
    if (window.scrollY === 0) {
        refreshPullStartY = e.touches[0].clientY;
        isRefreshPulling = true;
    }
}, { passive: true });

document.addEventListener('touchmove', function(e) {
    if (!isRefreshPulling) return;
    
    refreshPullMoveY = e.touches[0].clientY - refreshPullStartY;
    
    if (refreshPullMoveY > 0 && refreshPullMoveY < refreshPullThreshold * 2) {
        // Visual feedback could be added here
    }
}, { passive: true });

document.addEventListener('touchend', function() {
    if (isRefreshPulling && refreshPullMoveY > refreshPullThreshold) {
        // Reload page
        location.reload();
    }
    isRefreshPulling = false;
    refreshPullMoveY = 0;
});

// Haptic Feedback (for supported devices)
function hapticFeedback(type = 'light') {
    if ('vibrate' in navigator) {
        switch(type) {
            case 'light':
                navigator.vibrate(10);
                break;
            case 'medium':
                navigator.vibrate(20);
                break;
            case 'heavy':
                navigator.vibrate(30);
                break;
            case 'success':
                navigator.vibrate([10, 50, 10]);
                break;
            case 'error':
                navigator.vibrate([20, 100, 20]);
                break;
        }
    }
}

// Add haptic feedback to buttons
document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn, .nav-link');
    buttons.forEach(button => {
        button.addEventListener('touchstart', function() {
            hapticFeedback('light');
        }, { passive: true });
    });
});

// Long Press Detection
function addLongPressListener(element, callback) {
    let pressTimer;
    
    element.addEventListener('touchstart', function(e) {
        pressTimer = setTimeout(() => {
            hapticFeedback('medium');
            callback(e);
        }, 500);
    });
    
    element.addEventListener('touchend', function() {
        clearTimeout(pressTimer);
    });
    
    element.addEventListener('touchmove', function() {
        clearTimeout(pressTimer);
    });
}

// Double Tap to Scroll to Top
let lastDoubleTapTime = 0;
document.addEventListener('touchend', function(e) {
    const currentTime = new Date().getTime();
    const tapLength = currentTime - lastDoubleTapTime;
    
    if (tapLength < 300 && tapLength > 0) {
        // Double tap detected
        if (window.scrollY > 100) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            hapticFeedback('light');
        }
    }
    lastDoubleTapTime = currentTime;
});

// Smooth Scroll for Anchor Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Form Input Focus Enhancement
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('.form-control');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('input-focused');
            
            // Scroll input into view on mobile
            if (window.innerWidth <= 768) {
                setTimeout(() => {
                    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);
            }
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('input-focused');
        });
    });
});

// Prevent Zoom on Double Tap for Specific Elements
document.addEventListener('DOMContentLoaded', function() {
    const preventZoomElements = document.querySelectorAll('.btn, .badge, .nav-link');
    
    preventZoomElements.forEach(element => {
        element.addEventListener('touchend', function(e) {
            e.preventDefault();
            this.click();
        });
    });
});

// Loading Button State
function setButtonLoading(button, loading = true) {
    if (loading) {
        button.classList.add('loading');
        button.disabled = true;
        button.dataset.originalText = button.innerHTML;
    } else {
        button.classList.remove('loading');
        button.disabled = false;
        if (button.dataset.originalText) {
            button.innerHTML = button.dataset.originalText;
        }
    }
}

// Confirm Dialog (iOS-style)
function confirmAction(title, message, confirmText = 'Confirm', cancelText = 'Cancel') {
    return new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.className = 'modal-ios show';
        modal.innerHTML = `
            <div class="modal-ios-content">
                <div class="modal-ios-header">
                    <h5 class="modal-ios-title">${title}</h5>
                </div>
                <div class="modal-ios-body">
                    ${message}
                </div>
                <div class="modal-ios-footer">
                    <button class="btn btn-secondary" onclick="this.closest('.modal-ios').remove(); window.confirmResolve(false);">
                        ${cancelText}
                    </button>
                    <button class="btn btn-primary" onclick="this.closest('.modal-ios').remove(); window.confirmResolve(true);">
                        ${confirmText}
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        window.confirmResolve = resolve;
        
        // Close on overlay click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.remove();
                resolve(false);
            }
        });
    });
}

// Action Sheet
function showActionSheet(title, actions) {
    const sheet = document.createElement('div');
    sheet.className = 'action-sheet';
    
    let actionsHTML = '';
    actions.forEach(action => {
        actionsHTML += `
            <button class="action-sheet-item ${action.danger ? 'danger' : ''}" 
                    onclick="this.closest('.action-sheet').remove(); (${action.handler})();">
                <i class="${action.icon}"></i>
                <span>${action.label}</span>
            </button>
        `;
    });
    
    sheet.innerHTML = `
        <div class="action-sheet-header">
            <div class="action-sheet-title">${title}</div>
            <button class="action-sheet-close" onclick="this.closest('.action-sheet').remove();">
                <i class="fas fa-times"></i>
            </button>
        </div>
        ${actionsHTML}
    `;
    
    document.body.appendChild(sheet);
    setTimeout(() => sheet.classList.add('show'), 100);
    
    // Close on overlay click
    sheet.addEventListener('click', function(e) {
        if (e.target === sheet) {
            sheet.classList.remove('show');
            setTimeout(() => sheet.remove(), 300);
        }
    });
}

// Network Status Indicator
window.addEventListener('online', function() {
    showToast('Connection restored', 'success', 2000);
});

window.addEventListener('offline', function() {
    showToast('No internet connection', 'error', 3000);
});

// Orientation Change Handler
window.addEventListener('orientationchange', function() {
    // Close sidebar on orientation change
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    
    if (sidebar && sidebar.classList.contains('active')) {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// Resize Handler with Debounce
let resizeTimer;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        // Close sidebar if window is resized to desktop
        if (window.innerWidth > 768) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (sidebar && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    }, 250);
});

// Copy to Clipboard with Feedback
function copyToClipboard(text, successMessage = 'Copied to clipboard') {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(() => {
            showToast(successMessage, 'success', 2000);
            hapticFeedback('success');
        }).catch(() => {
            showToast('Failed to copy', 'error', 2000);
        });
    } else {
        // Fallback for older browsers
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        
        try {
            document.execCommand('copy');
            showToast(successMessage, 'success', 2000);
            hapticFeedback('success');
        } catch (err) {
            showToast('Failed to copy', 'error', 2000);
        }
        
        document.body.removeChild(textarea);
    }
}

// Share API (for supported devices)
function shareContent(title, text, url) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: text,
            url: url
        }).then(() => {
            hapticFeedback('success');
        }).catch((error) => {
            console.log('Error sharing:', error);
        });
    } else {
        // Fallback: copy URL to clipboard
        copyToClipboard(url, 'Link copied to clipboard');
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Mobile enhancements loaded');
    
    // Add touch class to body for CSS targeting
    if ('ontouchstart' in window) {
        document.body.classList.add('touch-device');
    }
    
    // Detect iOS
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    if (isIOS) {
        document.body.classList.add('ios-device');
    }
    
    // Detect Android
    const isAndroid = /Android/.test(navigator.userAgent);
    if (isAndroid) {
        document.body.classList.add('android-device');
    }
});

// Export functions for global use
window.toggleSidebar = toggleSidebar;
window.showToast = showToast;
window.hapticFeedback = hapticFeedback;
window.confirmAction = confirmAction;
window.showActionSheet = showActionSheet;
window.setButtonLoading = setButtonLoading;
window.copyToClipboard = copyToClipboard;
window.shareContent = shareContent;

})(); // End of IIFE
