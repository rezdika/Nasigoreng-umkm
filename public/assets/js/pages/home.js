let currentActive = 2;

function moveToCenter(imageNumber) {
    const images = {
        1: document.getElementById('image1'),
        2: document.getElementById('image2'),
        3: document.getElementById('image3')
    };
    
    // Check if mobile view
    const isMobile = window.innerWidth <= 768;
    
    if (isMobile) {
        // Simple mobile behavior - just show the selected image
        Object.values(images).forEach(img => {
            img.classList.remove('active');
            img.style.opacity = '0.3';
        });
        images[imageNumber].classList.add('active');
        images[imageNumber].style.opacity = '1';
    } else {
        // Desktop rotation behavior
        const rotationOffset = (imageNumber - 2) * 120;
        
        images[1].style.transform = `rotate(${0 - rotationOffset}deg)`;
        images[2].style.transform = `translateY(-50%) rotate(${120 - rotationOffset}deg)`;
        images[3].style.transform = `rotate(${240 - rotationOffset}deg)`;
        
        Object.values(images).forEach(img => img.classList.remove('active'));
        images[imageNumber].classList.add('active');
    }
    
    currentActive = imageNumber;
}

function navigateToMenu() {
    window.location.href = '/menu';
}

function addToCart(productId) {
    alert('Produk ditambahkan ke keranjang!');
}

function toggleFavorite(productId) {
    if (!isLoggedIn()) {
        alert('Silakan login terlebih dahulu untuk menambah favorit');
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
    return document.querySelector('meta[name="user-id"]') !== null;
}

function loadUserFavorites() {
    fetch('/api/favorites')
    .then(response => response.json())
    .then(favorites => {
        favorites.forEach(productId => {
            const icon = document.querySelector(`[onclick="toggleFavorite(${productId})"] i`);
            if (icon) {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-red-500');
            }
        });
    });
}

function viewProduct(productId) {
    window.location.href = '/menu';
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    const bgColor = type === 'error' ? 'bg-red-600' : 'bg-green-600';
    toast.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => toast.classList.remove('translate-x-full'), 100);
    setTimeout(() => {
        toast.classList.add('translate-x-full');
        setTimeout(() => document.body.removeChild(toast), 300);
    }, 3000);
}

document.addEventListener('DOMContentLoaded', function() {
    loadUserFavorites();
    
    document.getElementById('image1').classList.add('top-pos');
    document.getElementById('image2').classList.add('center-pos', 'active');
    document.getElementById('image3').classList.add('bottom-pos');
    
    document.getElementById('image1').addEventListener('click', function(e) {
        e.preventDefault();
        moveToCenter(1);
    });
    
    document.getElementById('image2').addEventListener('click', function(e) {
        e.preventDefault();
        moveToCenter(2);
    });
    
    document.getElementById('image3').addEventListener('click', function(e) {
        e.preventDefault();
        moveToCenter(3);
    });
    
    const swiper = new Swiper('.featured-products-slider', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },
        navigation: {
            nextEl: '.swiper-button-next-custom',
            prevEl: '.swiper-button-prev-custom',
        },
    });
});