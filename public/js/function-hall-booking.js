// Function Hall Single Date Booking Logic

document.addEventListener('DOMContentLoaded', function() {
    const roomSelect = document.getElementById('roomSelect');
    const checkIn = document.getElementById('checkIn');
    const checkOut = document.getElementById('checkOut');
    const totalCost = document.getElementById('totalCost');
    const nightsDisplay = document.getElementById('nightsDisplay');
    
    // Store original calculateCost function
    const originalCalculateCost = window.calculateCost;
    
    // Override calculateCost to handle Function Hall
    window.calculateCost = function() {
        if (roomSelect.value && checkIn.value) {
            const rate = parseFloat(roomSelect.options[roomSelect.selectedIndex].dataset.rate);
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const roomType = selectedOption.text;
            const isFunctionHall = roomType.toLowerCase().includes('function hall');
            
            if (isFunctionHall) {
                // Function Hall: Single day rate
                const total = rate;
                totalCost.textContent = '₱' + total.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                nightsDisplay.textContent = '1 day event × ₱' + rate.toFixed(2);
            } else if (checkOut.value) {
                // Regular rooms: Calculate nights
                const start = new Date(checkIn.value);
                const end = new Date(checkOut.value);
                const nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                
                if (nights > 0) {
                    const total = nights * rate;
                    totalCost.textContent = '₱' + total.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
                    nightsDisplay.textContent = nights + ' night' + (nights > 1 ? 's' : '') + ' × ₱' + rate.toFixed(2);
                } else {
                    totalCost.textContent = '₱0.00';
                    nightsDisplay.textContent = 'Invalid date range';
                }
            } else {
                totalCost.textContent = '₱0.00';
                nightsDisplay.textContent = 'Select check-out date';
            }
        }
    };
    
    // Handle room type change
    if (roomSelect) {
        const originalChangeHandler = roomSelect.onchange;
        
        roomSelect.addEventListener('change', function() {
            handleRoomTypeChange();
        });
    }
    
    function handleRoomTypeChange() {
        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) return;
        
        const roomType = selectedOption.text;
        const isFunctionHall = roomType.toLowerCase().includes('function hall');
        
        const checkOutGroup = document.getElementById('checkOutGroup');
        const checkInLabel = document.getElementById('checkInLabel');
        const dateRow = document.getElementById('dateRow');
        
        if (isFunctionHall) {
            // Function Hall: Single date only
            checkOutGroup.style.display = 'none';
            checkInLabel.textContent = 'Event Date';
            checkIn.placeholder = 'Select event date';
            dateRow.classList.add('full');
            
            // Clear check-out and set it same as check-in
            checkOut.value = '';
            checkOut.removeAttribute('required');
            
            // Update check-in picker for single date
            if (window.checkInPicker) {
                window.checkInPicker.set('onChange', function(selectedDates, dateStr) {
                    // Auto-set check-out to same date for Function Hall
                    checkOut.value = dateStr;
                    window.calculateCost();
                    if (window.updateProgress) window.updateProgress();
                    if (window.checkAvailability) window.checkAvailability();
                });
            }
        } else {
            // Regular rooms: Date range
            checkOutGroup.style.display = 'block';
            checkInLabel.textContent = 'Check-in Date';
            checkIn.placeholder = 'Select check-in date';
            dateRow.classList.remove('full');
            checkOut.setAttribute('required', 'required');
            
            // Restore normal check-in picker behavior
            if (window.checkInPicker && window.checkOutPicker) {
                window.checkInPicker.set('onChange', function(selectedDates, dateStr) {
                    window.checkOutPicker.set('minDate', new Date(dateStr).fp_incr(1));
                    
                    if (checkOut.value && checkOut.value <= dateStr) {
                        window.checkOutPicker.clear();
                    }
                    
                    window.calculateCost();
                    if (window.updateProgress) window.updateProgress();
                    if (window.checkAvailability) window.checkAvailability();
                });
            }
        }
    }
});
