// Color options for different iPhone models
const iPhoneColors = {
    'default': [
        { name: 'Black', value: '#000000' },
        { name: 'White', value: '#ffffff' },
        { name: 'Blue', value: '#1e90ff' },
        { name: 'Red', value: '#ff3b30' },
        { name: 'Gold', value: '#ffd700' },
        { name: 'Graphite', value: '#383838' },
        { name: 'Silver', value: '#c0c0c0' },
        { name: 'Rose Gold', value: '#b76e79' },
        { name: 'Midnight Green', value: '#004953' },
        { name: 'Pacific Blue', value: '#1ca3ec' },
        { name: 'Purple', value: '#800080' },
        { name: 'Green', value: '#008000' },
        { name: 'Alpine Green', value: '#5f8d4e' },
        { name: 'Sierra Blue', value: '#69abce' },
        { name: 'Deep Purple', value: '#472183' }
    ],
    'pro': [
        { name: 'Graphite', value: '#383838' },
        { name: 'Gold', value: '#ffd700' },
        { name: 'Silver', value: '#c0c0c0' },
        { name: 'Sierra Blue', value: '#69abce' },
        { name: 'Alpine Green', value: '#5f8d4e' },
        { name: 'Deep Purple', value: '#472183' }
    ],
    'standard': [
        { name: 'Black', value: '#000000' },
        { name: 'White', value: '#ffffff' },
        { name: 'Blue', value: '#1e90ff' },
        { name: 'Red', value: '#ff3b30' },
        { name: 'Purple', value: '#800080' },
        { name: 'Green', value: '#008000' }
    ]
};

let currentProduct = null;
let selectedColor = '';
let callbackFunction = null;

// Show color selection modal
function showColorModal(product, callback) {
    // Set product details in the modal
    document.getElementById('modalProductImage').src = product.img || 'images/default-product.jpg';
    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductPrice').textContent = `₱${product.price.toLocaleString()}`;
    
    // Set storage if available
    const storageElement = document.getElementById('modalProductStorage');
    if (product.gb) {
        storageElement.textContent = product.gb;
        storageElement.style.display = 'block';
    } else {
        storageElement.style.display = 'none';
    }
    
    // Clear previous color options
    const colorOptions = document.getElementById('colorOptions');
    colorOptions.innerHTML = '';
    
    // Add color options as radio buttons
    if (product.colors && product.colors.length > 0) {
        product.colors.forEach((color, index) => {
            const colorId = `color-${color.replace(/\s+/g, '-').toLowerCase()}`;
            const isChecked = index === 0 ? 'checked' : '';
            
            const colorOption = document.createElement('div');
            colorOption.className = 'form-check d-flex align-items-center';
            colorOption.innerHTML = `
                <input class="form-check-input me-2" type="radio" 
                       name="colorRadio" id="${colorId}" 
                       value="${color}" ${isChecked}>
                <label class="form-check-label" for="${colorId}" style="font-size: 16px; font-weight: 500;">
                    ${color}
                </label>
            `;
            colorOptions.appendChild(colorOption);
        });
    } else {
        colorOptions.innerHTML = '<p>No colors available</p>';
    }
    
    // Show the modal
    const modal = document.getElementById('colorModal');
    modal.style.display = 'block';
    
    // Handle confirm button click
    const confirmBtn = document.getElementById('confirmColorSelection');
    const confirmHandler = function() {
        const selectedRadio = document.querySelector('input[name="colorRadio"]:checked');
        if (!selectedRadio) {
            alert('Please select a color');
            return;
        }
        
        const selectedColor = selectedRadio.value;
        const selectedProduct = { ...product, selectedColor: selectedColor };
        
        // Clean up
        modal.style.display = 'none';
        confirmBtn.removeEventListener('click', confirmHandler);
        
        // Execute callback with selected product
        callback(selectedProduct);
    };
    
    confirmBtn.addEventListener('click', confirmHandler);
}

// Close color modal
function closeColorModal() {
    const modal = document.getElementById('colorModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Handle Buy Now button click
function handleBuyNowClick(event, productName, price, gb, img) {
    event.preventDefault();
    
    // Find the product in cartData
    const productData = window.cartData.find(item => item.name === productName);
    
    if (!productData) {
        console.error('Product not found in cart data');
        return;
    }
    
    // Create product object with available colors from cartData
    const product = {
        name: productName,
        price: price,
        gb: gb || '',
        img: img || 'images/default-product.jpg',
        colors: productData.colors || [],
        selectedColor: productData.selectedColor || ''
    };
    
    // Show color selection modal
    showColorModal(product, (selectedProduct) => {
        // Add to cart via AJAX
        addToCart(selectedProduct, (response) => {
            // Redirect to cart page after adding to cart
            window.location.href = 'cart.php';
        });
    });
}

// Handle Add to Cart button click
function handleAddToCart(event, productName, price, gb, img) {
    event.preventDefault();
    
    // Find the product in cartData
    const productData = window.cartData.find(item => item.name === productName);
    
    if (!productData) {
        console.error('Product not found in cart data');
        return;
    }
    
    // Create product object with available colors from cartData
    const product = {
        name: productName,
        price: price,
        gb: gb || '',
        img: img || 'images/default-product.jpg',
        colors: productData.colors || [],
        selectedColor: productData.selectedColor || ''
    };
    
    // Show color selection modal
    showColorModal(product, (selectedProduct) => {
        // Add to cart via AJAX
        addToCart(selectedProduct, (response) => {
            // Show success message
            showSuccessMessage(selectedProduct.name);
            // Update cart count
            updateCartCount();
        });
    });
}

// Function to add item to cart via AJAX
function addToCart(product, callback) {
    const formData = new FormData();
    formData.append('name', product.name);
    formData.append('price', product.price);
    formData.append('gb', product.gb || '');
    formData.append('color', product.selectedColor || '');
    formData.append('qty', '1');
    formData.append('img', product.img || '');
    
    fetch('add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && typeof callback === 'function') {
            callback(data);
        } else {
            throw new Error(data.message || 'Failed to add item to cart');
        }
    })
    .catch(error => {
        console.error('Error adding to cart:', error);
        alert('There was an error adding the item to your cart. Please try again.');
    });
}

// Show success message
function showSuccessMessage(productName) {
    const toastElement = document.getElementById('addToCartToast');
    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement);
        const toastBody = toastElement.querySelector('.toast-body');
        if (toastBody) {
            toastBody.textContent = `${productName} has been added to your cart!`;
        }
        toast.show();
    }
}

// Update cart count
function updateCartCount() {
    fetch('get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            if (data.count !== undefined) {
                const cartBadge = document.querySelector('.cart-badge');
                if (cartBadge) {
                    cartBadge.textContent = data.count;
                    cartBadge.style.display = data.count > 0 ? 'inline-block' : 'none';
                }
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('colorModal');
    if (event.target === modal) {
        closeColorModal();
    }
};
