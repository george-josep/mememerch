// Main JavaScript for Meme Merchandise Website

// Mobile Menu Toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.querySelector('.main-nav');
    
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('mobile-active');
        });
    }
});

// Add to Cart Animation
function addToCartAnimation(button) {
    button.style.transform = 'scale(0.9)';
    setTimeout(() => {
        button.style.transform = 'scale(1)';
    }, 200);
}

// Smooth Scroll
function smoothScrollTo(target) {
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

// Form Validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[\d\s\-\+\(\)]+$/;
    return re.test(phone);
}

// Show/Hide Password
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

// Cart Count Update
function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(element => {
        element.textContent = `(${count})`;
    });
}

// Format Currency
function formatCurrency(amount) {
    return '$' + parseFloat(amount).toFixed(2);
}

// Debounce Function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Lazy Loading Images
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// Search Functionality
const searchInput = document.querySelector('.search-form input');
if (searchInput) {
    const debouncedSearch = debounce(function(e) {
        const searchTerm = e.target.value;
        // Implement search functionality here
        console.log('Searching for:', searchTerm);
    }, 500);

    searchInput.addEventListener('input', debouncedSearch);
}

// Newsletter Form
const newsletterForm = document.querySelector('.newsletter-form');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        
        if (!validateEmail(email)) {
            alert('Please enter a valid email address');
            return;
        }
        
        // Implement newsletter subscription here
        alert('Thank you for subscribing to our newsletter!');
        this.reset();
    });
}

// Quantity Controls - Removed to avoid conflicts with page-specific handlers
// Individual pages (cart.php, product-details.php) handle their own quantity controls

// Image Error Handler
document.querySelectorAll('img').forEach(img => {
    img.addEventListener('error', function() {
        this.src = 'assets/images/placeholder.jpg';
    });
});

// Console Welcome Message
console.log('%c🎉 Welcome to Meme Merchandise!', 'font-size: 20px; color: #6366f1; font-weight: bold;');
console.log('%cBuilt with ❤️ using PHP, MySQL, and modern web technologies', 'font-size: 14px; color: #6b7280;');

