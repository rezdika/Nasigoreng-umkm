function updateGlobalCartCounter() {
    const savedItems = localStorage.getItem('orderItems');
    let totalItems = 0;
    
    if (savedItems) {
        try {
            const orderItems = JSON.parse(savedItems);
            totalItems = orderItems.reduce((sum, item) => sum + item.quantity, 0);
        } catch (e) {
            console.error('Error parsing cart items:', e);
        }
    }
    
    // Update desktop cart counter
    const cartCountEl = document.getElementById('cart-count');
    if (cartCountEl) {
        if (totalItems > 0) {
            cartCountEl.textContent = totalItems;
            cartCountEl.classList.remove('hidden');
        } else {
            cartCountEl.classList.add('hidden');
        }
    }
    
    // Update mobile cart counter
    const mobileCartCountEl = document.getElementById('mobile-cart-count');
    if (mobileCartCountEl) {
        if (totalItems > 0) {
            mobileCartCountEl.textContent = totalItems;
            mobileCartCountEl.classList.remove('hidden');
        } else {
            mobileCartCountEl.classList.add('hidden');
        }
    }
}

// Mobile menu functionality
function initializeMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuBtn && mobileMenu) {
        // Remove any existing event listeners
        mobileMenuBtn.replaceWith(mobileMenuBtn.cloneNode(true));
        const newMobileMenuBtn = document.getElementById('mobile-menu-btn');
        
        newMobileMenuBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('Mobile menu button clicked'); // Debug log
            
            const isHidden = mobileMenu.classList.contains('hidden');
            
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                mobileMenu.style.display = 'block';
            } else {
                mobileMenu.classList.add('hidden');
                mobileMenu.style.display = 'none';
            }
            
            // Toggle icon
            const icon = this.querySelector('i');
            if (icon) {
                if (isHidden) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }
        });
        
        // Close mobile menu when clicking on menu links
        const menuLinks = mobileMenu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.add('hidden');
                mobileMenu.style.display = 'none';
                const icon = newMobileMenuBtn.querySelector('i');
                if (icon) {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });
        });
    }
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    initializeMobileMenu();
    updateGlobalCartCounter();
    
    // Update cart counter periodically
    setInterval(updateGlobalCartCounter, 1000);
});

// Update cart counter when storage changes
window.addEventListener('storage', function(e) {
    if (e.key === 'orderItems') {
        updateGlobalCartCounter();
    }
});