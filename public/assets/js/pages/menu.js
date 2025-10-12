let orderItems = [];
let products = window.products || [];
let tambahanProducts = window.tambahanProducts || [];

// Debug function to check products data
function debugProducts() {
    console.log('=== PRODUCTS DEBUG ===');
    console.log('Products array:', products);
    console.log('Products length:', products ? products.length : 'undefined');
    if (products && products.length > 0) {
        console.log('First product:', products[0]);
        console.log('Product IDs and types:', products.map(p => ({id: p.id, type: typeof p.id, name: p.name})));
    }
    console.log('=== END DEBUG ===');
}

function showProductDetail(productId) {
    const numericProductId = parseInt(productId);
    const product = products.find(p => parseInt(p.id) === numericProductId);
    
    if (!product) {
        showToast('❌ Produk tidak ditemukan', 'error');
        return;
    }
    
    const modalContent = document.getElementById('modal-content');
    modalContent.innerHTML = `
        <div class="grid ${window.innerWidth <= 768 ? 'grid-cols-1' : 'md:grid-cols-2'} gap-6">
            <div class="h-64 bg-gray-100 rounded-xl overflow-hidden">
                ${product.image ? 
                    (product.image.startsWith('assets/') ? 
                        `<img src="/${product.image}" alt="${product.name}" class="w-full h-full object-cover">` :
                        `<img src="/storage/${product.image}" alt="${product.name}" class="w-full h-full object-cover">`) :
                    `<div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-utensils text-6xl text-gray-400"></i>
                    </div>`
                }
            </div>
            
            <div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">${product.name}</h3>
                <p class="text-gray-600 mb-4 leading-relaxed">${product.description || 'Deskripsi tidak tersedia'}</p>
                
                <div class="mb-6">
                    <div class="text-3xl font-bold text-primary mb-2">Rp ${new Intl.NumberFormat('id-ID').format(product.price)}</div>
                    <div class="text-sm text-gray-500">Stok tersedia: ${product.stock}</div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah</label>
                    <div class="flex items-center gap-3">
                        <button onclick="changeQuantity(-1)" class="bg-gray-200 text-gray-700 w-10 h-10 rounded-lg hover:bg-gray-300 transition">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="quantity" value="1" min="1" max="${product.stock}" 
                               class="w-20 text-center border border-gray-300 rounded-lg py-2">
                        <button onclick="changeQuantity(1)" class="bg-gray-200 text-gray-700 w-10 h-10 rounded-lg hover:bg-gray-300 transition">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                
                ${tambahanProducts.length > 0 ? `
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Tambahan (Opsional)</label>
                    <div class="space-y-2 max-h-32 overflow-y-auto">
                        ${tambahanProducts.map(tambahan => `
                            <label class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <div class="flex items-center">
                                    <input type="checkbox" name="tambahan" value="${tambahan.id}" 
                                           data-price="${tambahan.price}" data-name="${tambahan.name}"
                                           class="mr-3 text-primary focus:ring-primary">
                                    <span class="font-medium">${tambahan.name}</span>
                                </div>
                                <span class="text-primary font-semibold">+Rp ${new Intl.NumberFormat('id-ID').format(tambahan.price)}</span>
                            </label>
                        `).join('')}
                    </div>
                </div>
                ` : ''}
                
                <div class="mb-6 p-4 bg-gray-50 rounded-xl">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-900">Total Harga:</span>
                        <span id="total-price" class="text-2xl font-bold text-primary">Rp ${new Intl.NumberFormat('id-ID').format(product.price)}</span>
                    </div>
                </div>
                
                ${product.is_available && product.stock > 0 ? `
                    <button onclick="addToCartFromModal(${product.id}, '${product.name}', ${product.price})" 
                            class="w-full bg-primary text-white py-4 rounded-xl hover:bg-secondary transition font-semibold text-lg">
                        <i class="fas fa-shopping-cart mr-2"></i>Tambah ke Keranjang
                    </button>
                ` : `
                    <button disabled class="w-full bg-gray-300 text-gray-500 py-4 rounded-xl cursor-not-allowed font-semibold text-lg">
                        <i class="fas fa-times mr-2"></i>${!product.is_available ? 'Tidak Tersedia' : 'Stok Habis'}
                    </button>
                `}
            </div>
        </div>
    `;
    
    const modal = document.getElementById('product-modal');
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Add mobile-specific styling
        if (window.innerWidth <= 768) {
            modal.style.padding = '1rem';
            const modalContent = modal.querySelector('.bg-white');
            if (modalContent) {
                modalContent.style.maxWidth = '95vw';
                modalContent.style.maxHeight = '90vh';
            }
        }
        
        // Wait for DOM update then setup event listeners
        setTimeout(() => {
            const quantityInput = document.getElementById('quantity');
            if (quantityInput) {
                updateTotalPrice();
                
                document.querySelectorAll('input[name="tambahan"]').forEach(checkbox => {
                    checkbox.addEventListener('change', updateTotalPrice);
                });
            }
        }, 100);
    } else {
        console.error('Modal not found');
    }
}

function closeProductModal() {
    const modal = document.getElementById('product-modal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.style.padding = '';
    }
}

function changeQuantity(change) {
    const quantityInput = document.getElementById('quantity');
    if (!quantityInput) {
        return;
    }
    
    const currentValue = parseInt(quantityInput.value) || 1;
    const newValue = currentValue + change;
    const maxValue = parseInt(quantityInput.max) || 999;
    
    if (newValue >= 1 && newValue <= maxValue) {
        quantityInput.value = newValue;
        updateTotalPrice();
    }
}

function updateTotalPrice() {
    const quantityEl = document.getElementById('quantity');
    const totalPriceEl = document.getElementById('total-price');
    const modalContent = document.getElementById('modal-content');
    
    if (!quantityEl || !totalPriceEl || !modalContent) {
        return;
    }
    
    const quantity = parseInt(quantityEl.value) || 1;
    const priceElement = modalContent.querySelector('.text-3xl');
    
    if (!priceElement) {
        return;
    }
    
    const basePrice = parseInt(priceElement.textContent.replace(/[^\d]/g, ''));
    let totalPrice = basePrice * quantity;
    
    document.querySelectorAll('input[name="tambahan"]:checked').forEach(checkbox => {
        const additionalPrice = parseInt(checkbox.dataset.price) || 0;
        totalPrice += additionalPrice * quantity;
    });
    
    totalPriceEl.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
}

function addToCartFromModal(productId, productName, basePrice) {
    const quantity = parseInt(document.getElementById('quantity').value);
    const numericProductId = parseInt(productId);
    const product = products.find(p => parseInt(p.id) === numericProductId);
    
    if (!product) {
        showToast('❌ Produk tidak ditemukan!', 'error');
        return;
    }
    
    if (!product.is_available) {
        showToast('❌ Produk sedang tidak tersedia!', 'error');
        return;
    }
    
    if (product.stock < quantity) {
        showToast('❌ Stok tidak mencukupi! Tersedia: ' + product.stock, 'error');
        return;
    }
    
    const tambahan = [];
    
    document.querySelectorAll('input[name="tambahan"]:checked').forEach(checkbox => {
        tambahan.push({
            id: parseInt(checkbox.value),
            name: checkbox.dataset.name,
            price: parseInt(checkbox.dataset.price)
        });
    });
    
    let totalPrice = basePrice;
    tambahan.forEach(item => {
        totalPrice += item.price;
    });
    
    const existingItem = orderItems.find(item => 
        parseInt(item.product_id) === numericProductId && 
        JSON.stringify(item.tambahan) === JSON.stringify(tambahan)
    );
    
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        // Get image path from product data
        let imagePath = '';
        if (product.image) {
            if (product.image.startsWith('assets/')) {
                imagePath = '/' + product.image;
            } else {
                imagePath = '/storage/' + product.image;
            }
        }
        
        orderItems.push({
            product_id: numericProductId,
            name: productName,
            price: totalPrice,
            quantity: quantity,
            tambahan: tambahan,
            image: imagePath
        });
    }
    
    updateOrderSummary();
    // Save to both keys for compatibility
    localStorage.setItem('orderItems', JSON.stringify(orderItems));
    localStorage.setItem('cart', JSON.stringify(orderItems));
    closeProductModal();
    
    showToast('✅ ' + productName + ' ditambahkan ke keranjang');
}

function updateOrderSummary() {
    const totalItems = orderItems.reduce((sum, item) => sum + item.quantity, 0);
    const totalPrice = orderItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    document.getElementById('order-count').textContent = totalItems + ' item';
    document.getElementById('order-total').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
    
    const cartCountEl = document.getElementById('cart-count');
    if (cartCountEl) {
        if (totalItems > 0) {
            cartCountEl.textContent = totalItems > 99 ? '99+' : totalItems;
            cartCountEl.classList.remove('hidden');
            cartCountEl.classList.add('animate-pulse');
            // Remove pulse after 2 seconds
            setTimeout(() => {
                cartCountEl.classList.remove('animate-pulse');
            }, 2000);
        } else {
            cartCountEl.classList.add('hidden');
            cartCountEl.classList.remove('animate-pulse');
        }
    }
    
    // Update mobile cart counter
    const mobileCartCountEl = document.getElementById('mobile-cart-count');
    if (mobileCartCountEl) {
        if (totalItems > 0) {
            mobileCartCountEl.textContent = totalItems > 99 ? '99+' : totalItems;
            mobileCartCountEl.classList.remove('hidden');
        } else {
            mobileCartCountEl.classList.add('hidden');
        }
    }
    
    const orderSummary = document.getElementById('order-summary');
    if (totalItems > 0) {
        orderSummary.classList.remove('hidden');
    } else {
        orderSummary.classList.add('hidden');
    }
}

function filterMenu(categoryId) {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const categorySections = document.querySelectorAll('.category-section');
    
    filterBtns.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    if (categoryId === 'all') {
        categorySections.forEach(section => section.style.display = 'block');
    } else {
        categorySections.forEach(section => {
            section.style.display = section.dataset.category === categoryId ? 'block' : 'none';
        });
    }
    
    updateMenuCount();
}

function searchMenu() {
    const searchTerm = document.getElementById('search-menu').value.toLowerCase();
    const menuItems = document.querySelectorAll('.menu-item');
    
    menuItems.forEach(item => {
        const itemName = item.dataset.name;
        item.style.display = itemName.includes(searchTerm) ? 'block' : 'none';
    });
    
    updateMenuCount();
}

function sortMenu() {
    const sortValue = document.getElementById('sort-menu').value;
    const categorySections = document.querySelectorAll('.category-section');
    
    categorySections.forEach(section => {
        const menuItems = Array.from(section.querySelectorAll('.menu-item'));
        const container = section.querySelector('.grid');
        
        if (!container || menuItems.length === 0) return;
        
        menuItems.sort((a, b) => {
            switch(sortValue) {
                case 'name':
                    return a.dataset.name.localeCompare(b.dataset.name);
                case 'price-low':
                    return parseInt(a.dataset.price) - parseInt(b.dataset.price);
                case 'price-high':
                    return parseInt(b.dataset.price) - parseInt(a.dataset.price);
                case 'popular':
                    // Sort by name as fallback for popular (you can implement actual popularity logic)
                    return a.dataset.name.localeCompare(b.dataset.name);
                default:
                    return 0;
            }
        });
        
        // Clear container and re-append sorted items
        container.innerHTML = '';
        menuItems.forEach(item => container.appendChild(item));
    });
}

function updateMenuCount() {
    const visibleItems = document.querySelectorAll('.menu-item[style*="block"], .menu-item:not([style*="none"])');
    document.getElementById('menu-count').textContent = visibleItems.length + ' menu';
    
    const emptyState = document.getElementById('empty-state');
    if (visibleItems.length === 0) {
        emptyState.classList.remove('hidden');
    } else {
        emptyState.classList.add('hidden');
    }
}

function resetFilters() {
    document.getElementById('search-menu').value = '';
    
    const filterBtns = document.querySelectorAll('.filter-btn');
    filterBtns.forEach(btn => btn.classList.remove('active'));
    filterBtns[0].classList.add('active');
    
    document.querySelectorAll('.category-section').forEach(section => section.style.display = 'block');
    document.querySelectorAll('.menu-item').forEach(item => item.style.display = 'block');
    
    updateMenuCount();
}

// Toast function is now handled by toast.js

function addToCartQuick(productId) {
    showProductDetail(productId);
}

function toggleFavorite(productId) {
    if (!isLoggedIn()) {
        showToast('🔒 Silakan login terlebih dahulu untuk menambah favorit', 'error');
        return;
    }
    
    fetch('/favorites/toggle', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const icon = document.querySelector(`[onclick="toggleFavorite(${productId})"] i`);
            if (data.action === 'added') {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-red-500');
                showToast('❤️ Ditambahkan ke menu favorit!');
            } else {
                icon.classList.remove('fas', 'text-red-500');
                icon.classList.add('far');
                showToast('💔 Dihapus dari menu favorit!');
            }
        }
    });
}

function isLoggedIn() {
    const userMeta = document.querySelector('meta[name="user-id"]');
    const adminMeta = document.querySelector('meta[name="admin-id"]');
    
    const isUserAuthenticated = userMeta !== null && userMeta.getAttribute('content') !== '' && userMeta.getAttribute('content') !== 'null';
    const isAdminAuthenticated = adminMeta !== null && adminMeta.getAttribute('content') !== '' && adminMeta.getAttribute('content') !== 'null';
    
    return isUserAuthenticated || isAdminAuthenticated;
}

function checkLoginAndOrder() {
    if (isLoggedIn()) {
        window.location.href = '/order';
    } else {
        showLoginModal();
    }
}

function showLoginModal() {
    const modal = document.getElementById('login-modal');
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeLoginModal() {
    const modal = document.getElementById('login-modal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function loadUserFavorites() {
    if (!isLoggedIn()) return;
    
    fetch('/api/favorites')
    .then(response => {
        if (!response.ok) {
            console.log('User not authenticated for favorites');
            return [];
        }
        return response.json();
    })
    .then(favorites => {
        if (Array.isArray(favorites)) {
            favorites.forEach(productId => {
                const icon = document.querySelector(`[onclick="toggleFavorite(${productId})"] i`);
                if (icon) {
                    icon.classList.remove('far');
                    icon.classList.add('fas', 'text-red-500');
                }
            });
        }
    })
    .catch(error => {
        console.log('Error loading favorites:', error);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // Update products from window object
    products = window.products || [];
    tambahanProducts = window.tambahanProducts || [];
    
    if (isLoggedIn()) {
        loadUserFavorites();
    }
    
    // Load from either key
    const savedItems = localStorage.getItem('orderItems') || localStorage.getItem('cart');
    if (savedItems) {
        orderItems = JSON.parse(savedItems);
        updateOrderSummary();
        // Sync both keys
        localStorage.setItem('orderItems', JSON.stringify(orderItems));
        localStorage.setItem('cart', JSON.stringify(orderItems));
    }
    
    document.getElementById('search-menu').addEventListener('input', searchMenu);
    document.getElementById('sort-menu').addEventListener('change', sortMenu);
    
    const modal = document.getElementById('product-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeProductModal();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeProductModal();
            }
        });
    }
    
    const loginModal = document.getElementById('login-modal');
    if (loginModal) {
        loginModal.addEventListener('click', function(e) {
            if (e.target === loginModal) {
                closeLoginModal();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !loginModal.classList.contains('hidden')) {
                closeLoginModal();
            }
        });
    }
    
    window.addEventListener('resize', function() {
        updateGlobalCartCounter();
    });
    
    if ('ontouchstart' in window) {
        document.body.classList.add('touch-device');
    }
});

// Global cart counter update function
function updateGlobalCartCounter() {
    const totalItems = orderItems.reduce((sum, item) => sum + item.quantity, 0);
    
    // Update desktop cart counter
    const cartCountEl = document.getElementById('cart-count');
    if (cartCountEl) {
        if (totalItems > 0) {
            cartCountEl.textContent = totalItems > 99 ? '99+' : totalItems;
            cartCountEl.classList.remove('hidden');
        } else {
            cartCountEl.classList.add('hidden');
            cartCountEl.classList.remove('animate-pulse');
        }
    }
    
    // Update mobile cart counter
    const mobileCartCountEl = document.getElementById('mobile-cart-count');
    if (mobileCartCountEl) {
        if (totalItems > 0) {
            mobileCartCountEl.textContent = totalItems > 99 ? '99+' : totalItems;
            mobileCartCountEl.classList.remove('hidden');
        } else {
            mobileCartCountEl.classList.add('hidden');
        }
    }
}