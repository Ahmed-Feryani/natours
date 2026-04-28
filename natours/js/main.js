// Main utility functions for Natours

document.addEventListener('DOMContentLoaded', function() {
    // Initialize any global functionality
    console.log('Natours initialized');
});

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Check if user is authenticated
function checkAuthentication() {
    return fetch('php/auth.php?action=check')
        .then(res => res.json());
}

// Logout user
function logout() {
    window.location.href = 'php/auth.php?action=logout';
}

// Format currency consistently
function toCurrency(amount) {
    return 'TND' + parseFloat(amount).toFixed(2);
}
