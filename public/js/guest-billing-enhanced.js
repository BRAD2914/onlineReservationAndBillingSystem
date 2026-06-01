// Guest Billing Enhanced JavaScript

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all features
    initCopyButtons();
    initFileUpload();
    initExpandableSections();
    initPaymentProgress();
    initToastNotifications();
    initImagePreview();
    
    // Copy to Clipboard Functionality
    function initCopyButtons() {
        document.querySelectorAll('.copy-btn').forEach(button => {
            button.addEventListener('click', function() {
                const textToCopy = this.dataset.copy;
                
                navigator.clipboard.writeText(textToCopy).then(() => {
                    // Add copied class for animation
                    this.classList.add('copied');
                    
                    // Show toast notification
                    showToast('Copied to clipboard!', 'success');
                    
                    // Remove class after animation
                    setTimeout(() => {
                        this.classList.remove('copied');
                    }, 2000);
                }).catch(err => {
                    showToast('Failed to copy', 'error');
                });
            });
        });
    }
    
    // Enhanced File Upload with Drag & Drop
    function initFileUpload() {
        const uploadZones = document.querySelectorAll('.upload-zone');
        
        uploadZones.forEach(zone => {
            const fileInput = zone.querySelector('input[type="file"]');
            
            // Click to upload
            zone.addEventListener('click', () => {
                if (fileInput) fileInput.click();
            });
            
            // Drag and drop
            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                zone.classList.add('dragover');
            });
            
            zone.addEventListener('dragleave', () => {
                zone.classList.remove('dragover');
            });
            
            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                zone.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0 && fileInput) {
                    fileInput.files = files;
                    handleFileSelect(files[0], zone);
                }
            });
            
            // File input change
            if (fileInput) {
                fileInput.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        handleFileSelect(e.target.files[0], zone);
                    }
                });
            }
        });
    }
    
    // Handle file selection
    function handleFileSelect(file, zone) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        if (!validTypes.includes(file.type)) {
            showToast('Please upload an image file (JPG, PNG, GIF)', 'error');
            return;
        }
        
        // Validate file size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            showToast('File size must be less than 5MB', 'error');
            return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = zone.querySelector('.file-preview');
            if (preview) {
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" style="max-width: 200px; border-radius: 0.5rem; margin-top: 1rem;">
                    <p style="margin-top: 0.5rem; color: #2dce89;">✓ ${file.name}</p>
                `;
            }
        };
        reader.readAsDataURL(file);
        
        showToast('File selected successfully!', 'success');
    }
    
    // Expandable Sections
    function initExpandableSections() {
        document.querySelectorAll('[data-toggle="expand"]').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetId = this.dataset.target;
                const target = document.querySelector(targetId);
                
                if (target) {
                    target.classList.toggle('expanded');
                    
                    // Rotate icon
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.style.transform = target.classList.contains('expanded') 
                            ? 'rotate(180deg)' 
                            : 'rotate(0deg)';
                    }
                }
            });
        });
    }
    
    // Payment Progress Animation
    function initPaymentProgress() {
        document.querySelectorAll('.payment-progress-bar').forEach(bar => {
            const targetWidth = bar.dataset.progress || '0';
            
            // Animate on load
            setTimeout(() => {
                bar.style.width = targetWidth + '%';
            }, 100);
        });
    }
    
    // Toast Notifications
    function showToast(message, type = 'success') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast-notification ${type}`;
        toast.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}" 
                   style="font-size: 1.5rem; color: ${type === 'success' ? '#2dce89' : '#f5365c'};"></i>
                <div>
                    <strong style="display: block; margin-bottom: 0.25rem;">${type === 'success' ? 'Success!' : 'Error'}</strong>
                    <span style="color: #67748e; font-size: 0.875rem;">${message}</span>
                </div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => {
            toast.classList.add('show');
        }, 100);
        
        // Hide and remove toast
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
    
    // Initialize toast notifications system
    function initToastNotifications() {
        // Check for Laravel flash messages
        const successMessage = document.querySelector('[data-success-message]');
        const errorMessage = document.querySelector('[data-error-message]');
        
        if (successMessage) {
            showToast(successMessage.dataset.successMessage, 'success');
        }
        
        if (errorMessage) {
            showToast(errorMessage.dataset.errorMessage, 'error');
        }
    }
    
    // Image Preview Modal
    function initImagePreview() {
        document.querySelectorAll('.preview-image').forEach(img => {
            img.style.cursor = 'pointer';
            img.addEventListener('click', function() {
                showImageModal(this.src);
            });
        });
    }
    
    function showImageModal(src) {
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            cursor: pointer;
        `;
        
        modal.innerHTML = `
            <img src="${src}" style="max-width: 90%; max-height: 90%; border-radius: 0.5rem;">
            <button style="position: absolute; top: 20px; right: 20px; background: white; border: none; border-radius: 50%; width: 40px; height: 40px; cursor: pointer; font-size: 1.5rem;">×</button>
        `;
        
        modal.addEventListener('click', () => {
            document.body.removeChild(modal);
        });
        
        document.body.appendChild(modal);
    }
    
    // Payment Amount Calculator
    const amountInput = document.querySelector('#payment-amount');
    if (amountInput) {
        amountInput.addEventListener('input', function() {
            const amount = parseFloat(this.value) || 0;
            const total = parseFloat(this.dataset.total) || 0;
            const remaining = total - amount;
            
            const remainingDisplay = document.querySelector('#remaining-amount');
            if (remainingDisplay) {
                remainingDisplay.textContent = '₱' + remaining.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                remainingDisplay.style.color = remaining > 0 ? '#f5365c' : '#2dce89';
            }
        });
    }
    
    // Form Validation
    const paymentForms = document.querySelectorAll('.payment-form');
    paymentForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const fileInput = form.querySelector('input[type="file"]');
            
            if (fileInput && fileInput.required && !fileInput.files.length) {
                e.preventDefault();
                showToast('Please upload a payment proof', 'error');
                return false;
            }
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Uploading...';
            }
        });
    });
    
    // Auto-refresh payment status (every 30 seconds)
    const statusElements = document.querySelectorAll('[data-auto-refresh="true"]');
    if (statusElements.length > 0) {
        setInterval(() => {
            // Refresh page to get latest status
            location.reload();
        }, 30000); // 30 seconds
    }
    
    // Smooth scroll to sections
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Payment method selection
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.addEventListener('click', function() {
            // Remove active class from all cards
            document.querySelectorAll('.payment-method-card').forEach(c => {
                c.classList.remove('active');
                c.style.borderColor = '#e9ecef';
            });
            
            // Add active class to clicked card
            this.classList.add('active');
            this.style.borderColor = '#2dce89';
            
            // Update hidden input if exists
            const methodInput = document.querySelector('#selected-payment-method');
            if (methodInput) {
                methodInput.value = this.dataset.method;
            }
        });
    });
    
    // Print receipt
    const printButtons = document.querySelectorAll('.print-receipt');
    printButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            window.print();
        });
    });
    
    // Download receipt
    const downloadButtons = document.querySelectorAll('.download-receipt');
    downloadButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            showToast('Receipt download started...', 'success');
            // Implement download logic here
        });
    });
});

// Utility Functions
function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

function calculateProgress(paid, total) {
    return Math.min(100, (paid / total) * 100);
}

// Export functions for use in other scripts
window.guestBilling = {
    showToast,
    formatCurrency,
    calculateProgress
};
