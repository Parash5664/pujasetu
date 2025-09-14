// PujaSetu Booking JavaScript Functions

document.addEventListener('DOMContentLoaded', function() {
    // Set service in booking form if coming from a service page
    const urlParams = new URLSearchParams(window.location.search);
    const service = urlParams.get('service');
    const serviceId = urlParams.get('service_id');
    
    if (service) {
        setFormValue('service', service);
    }
    
    if (serviceId) {
        setFormValue('service_id', serviceId);
    }
    
    // Set referrer
    setFormValue('referrer', document.referrer);
    
    // Prefill date and time if provided in URL
    const date = urlParams.get('date');
    const time = urlParams.get('time');
    
    if (date) {
        setFormValue('preferred_date', date);
    }
    
    if (time) {
        setFormValue('preferred_time', time);
    }
    
    // Handle booking form submission
    const bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            // In a real implementation, this would handle AJAX submission
            // For now, we'll let the form submit normally to the PHP backend
        });
    }
    
    // Booking confirmation display is handled by the PHP backend
});

// Modal functionality has been removed as it's not used in the current implementation