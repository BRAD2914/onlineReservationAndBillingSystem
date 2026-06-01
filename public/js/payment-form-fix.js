/**
 * Fix for hidden required fields in payment forms
 * Removes 'required' attribute from hidden fields to prevent validation errors
 */

document.addEventListener('DOMContentLoaded', function() {
    // Find all forms with payment fields
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Before form submission, handle hidden required fields
        form.addEventListener('submit', function(e) {
            // Find all hidden required inputs
            const hiddenRequiredInputs = form.querySelectorAll('input[required]');
            
            hiddenRequiredInputs.forEach(input => {
                // Check if input is hidden
                const isHidden = input.offsetParent === null || 
                               window.getComputedStyle(input).display === 'none' ||
                               window.getComputedStyle(input).visibility === 'hidden';
                
                if (isHidden) {
                    // Remove required temporarily
                    input.removeAttribute('required');
                    input.dataset.wasRequired = 'true';
                }
            });
        });
    });
    
    // Fix for amount_paid field specifically
    const amountPaidInputs = document.querySelectorAll('input[name="amount_paid"]');
    
    amountPaidInputs.forEach(input => {
        // Remove required if hidden
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                    const isHidden = input.offsetParent === null;
                    if (isHidden) {
                        input.removeAttribute('required');
                    }
                }
            });
        });
        
        observer.observe(input, {
            attributes: true,
            attributeFilter: ['style']
        });
        
        // Initial check
        if (input.offsetParent === null) {
            input.removeAttribute('required');
        }
    });
});
