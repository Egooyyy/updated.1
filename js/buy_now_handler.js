// Move showBuyNowModal outside to make it globally accessible
window.showBuyNowModal = function(product, callback) {
    // Ensure colors is an array and handle both string and object formats
    const colors = Array.isArray(product.colors) 
        ? product.colors.map(color => typeof color === 'string' ? color : color.name || 'Black')
        : ['Black'];

    // Create radio buttons from the colors array
    const colorRadios = colors.map(color => {
        const colorValue = typeof color === 'string' ? color : color.name || 'Black';
        const checkedAttr = colorValue === product.selectedColor ? 'checked' : '';
        return `
            <div class="form-check text-left mb-2">
                <input class="form-check-input" type="radio" name="colorRadio" id="buy-now-color-${colorValue.replace(/\s+/g, '-').toLowerCase()}" value="${colorValue}" ${checkedAttr}>
                <label class="form-check-label" for="buy-now-color-${colorValue.replace(/\s+/g, '-').toLowerCase()}">
                    ${colorValue}
                </label>
            </div>`;
    }).join('');

    // Create modal HTML with radio buttons
    const modalHtml = `
    <div class="modal" id="buy-now-modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog" role="document" style="margin-top: 10%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Buy Now</h5>
                    <button type="button" class="close" onclick="document.getElementById('buy-now-modal').remove()">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-5 text-center">
                            <img src="${product.img}" alt="${product.name}" class="img-fluid" style="max-height: 200px;">
                            <h6 class="mt-2">${product.name}</h6>
                            <p class="text-muted">₱${product.price.toLocaleString()} ${product.gb ? '| ' + product.gb : ''}</p>
                        </div>
                        <div class="col-md-7">
                            <p class="font-weight-bold mb-3">Available Colors:</p>
                            ${colorRadios}
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('buy-now-modal').remove()">Cancel</button>
                    <button type="button" class="btn btn-dark" id="confirmBuyNow">
                        <i class="fa fa-shopping-bag me-2"></i>Buy Now
                    </button>
                </div>
            </div>
        </div>
    </div>`;

    // Remove any existing modal
    const existingModal = document.getElementById('buy-now-modal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add new modal to the body
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Add event listener for the confirm button
    document.getElementById('confirmBuyNow').addEventListener('click', function() {
        const selectedRadio = document.querySelector('input[name="colorRadio"]:checked');
        if (!selectedRadio) {
            alert('Please select a color');
            return;
        }
        
        const selectedColor = selectedRadio.value;
        const selectedProduct = { ...product, selectedColor: selectedColor };
        
        // Run the callback with selected product
        callback(selectedProduct);
        
        // Clean up modal
        const modal = document.getElementById('buy-now-modal');
        if (modal) modal.remove();
    });
};

// Make handleBuyNowClick globally accessible
window.handleBuyNowClick = function(event, productName, price, gb, img) {
    event.preventDefault();

    // Ensure cartData exists and is an array
    if (!window.cartData || !Array.isArray(window.cartData)) {
        console.error('Cart data is missing or invalid.');
        alert('Unable to process request. Please refresh the page and try again.');
        return;
    }

    // Find the product in cartData by name
    const productData = window.cartData.find(item => item.name === productName);

    if (!productData) {
        console.error(`Product "${productName}" not found in cart data.`);
        alert('Product not found. Please try again.');
        return;
    }

    // Safely parse the price
    const parsedPrice = parseFloat(price);
    if (isNaN(parsedPrice)) {
        console.error(`Invalid price for product "${productName}":`, price);
        alert('Invalid product price. Please try again.');
        return;
    }

    // Build the product object with colors and defaults
    const product = {
        name: productName,
        price: parsedPrice,
        gb: gb || '',
        img: img || 'images/default-product.jpg',
        colors: Array.isArray(productData.colors) && productData.colors.length > 0
            ? productData.colors
            : ['Default'],
        selectedColor: productData.selectedColor || productData.colors?.[0] || 'Default'
    };

    // Show the color selection modal
    showBuyNowModal(product, (selectedProduct) => {
        // Prepare a temporary cart with selected product and color
        const tempCart = [{
            product_name: selectedProduct.name,
            price: selectedProduct.price,
            gb: selectedProduct.gb,
            img: selectedProduct.img,
            qty: 1,
            color: selectedProduct.selectedColor || 'Default'
        }];

        // Store temporary cart in sessionStorage
        sessionStorage.setItem('directCheckout', JSON.stringify(tempCart));

        // Redirect to checkout page
        window.location.href = 'checkout.php?direct=1';
    });
};


document.addEventListener('DOMContentLoaded', function() {
    // Get product colors based on product name
    function getProductColors(productName) {
        const colorMap = {
            'Iphone 16 (512 GB)': ['Black', 'White', 'Blue', 'Pink', 'Natural Titanium', 'Yellow'],
            'Iphone 15 (128GB)': ['Black', 'Blue', 'Green', 'Yellow', 'Pink'],
            'Iphone 15 Pro Max (1TB)': ['Black', 'White', 'Blue', 'Natural'],
            'Iphone 16 Pro (128 GB)': ['Black Titanium', 'White Titanium', 'Blue Titanium', 'Natural Titanium'],
            'Iphone 16e (128 GB)': ['Blue', 'White', 'Green', 'Yellow', 'Red'],
            'Iphone 15 Pro (256 GB)': ['Black', 'White', 'Blue', 'Natural'],
            'Iphone 15 Plus (256GB)': ['Black', 'Blue', 'Green', 'Yellow', 'Pink'],
            'Iphone 12 Pro Max (128GB)': ['Graphite', 'Silver', 'Gold', 'Pacific Blue'],
            'Iphone 11 (64GB)': ['Black', 'Green', 'Yellow', 'Purple', 'Red', 'White']
        };
        
        return colorMap[productName] || ['Default'];
    }

    // Add event listener to Buy Now buttons
    document.addEventListener('click', function(event) {
        const buyNowBtn = event.target.closest('.buy-now-btn');
        if (buyNowBtn) {
            event.preventDefault();
            const product = {
                name: buyNowBtn.getAttribute('data-product'),
                price: parseFloat(buyNowBtn.getAttribute('data-price')),
                gb: buyNowBtn.getAttribute('data-gb') || '',
                img: buyNowBtn.getAttribute('data-img') || 'images/default-product.jpg'
            };
            handleBuyNowClick(event, product.name, product.price, product.gb, product.img);
        }
    });
});

// CSS for modal
const style = document.createElement('style');
style.textContent = `
    #color-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
    }
    
    #color-modal .modal-content {
        background: white;
        padding: 30px;
        border-radius: 8px;
        max-width: 500px;
        width: 90%;
    }
    
    #color-modal h3 {
        margin-top: 0;
        color: #333;
    }
    
    #color-modal label {
        display: block;
        margin: 10px 0;
        padding: 8px;
        border-radius: 4px;
        cursor: pointer;
    }
    
    #color-modal label:hover {
        background-color: #f5f5f5;
    }
    
    #color-modal input[type="radio"] {
        margin-right: 10px;
    }
    
    #color-modal .modal-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
        gap: 10px;
    }
`;


document.head.appendChild(style);
