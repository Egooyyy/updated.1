// Cart Handler for Add to Cart and Buy Now functionality

// Initialize cart data if it doesn't exist
if (typeof window.cartData === 'undefined') {
    window.cartData = [
        {
            name: "Iphone 16 (512 GB)",
            price: 63990,
            qty: 0,
            colors: ['Black', 'White', 'Blue', 'Pink', 'Natural Titanium', 'Yellow'],
            selectedColor: 'Black'
        },
        {
            name: "Iphone 15 (128 GB)",
            price: 47990,
            qty: 0,
            colors: ['Black', 'Blue', 'Green', 'Yellow', 'Pink'],
            selectedColor: 'Black'
        },
        {
            name: "Iphone 15 Pro Max (1 TB)",
            price: 108990,
            qty: 0,
            colors: ['Black', 'White', 'Blue', 'Natural Titanium'],
            selectedColor: 'Black'
        },
        {
            name: "Iphone 13 (128 GB)",
            price: 37990,
            qty: 0,
            colors: ['Black', 'White', 'Blue', 'Pink', 'Red'],
            selectedColor: 'Black'
        },
        {
            name: "Iphone 11 (128 GB)",
            price: 24990,
            qty: 0,
            colors: ['Black', 'White', 'Purple', 'Yellow', 'Green', 'Red'],
            selectedColor: 'Black'
        }
    ];
}

// Show color selection modal
function showColorModal(product, callback) {
    // Create radio buttons from the colors array
    const colorRadios = product.colors.map(color => {
        const checkedAttr = color === product.selectedColor ? 'checked' : '';
        return `
            <div class="form-check text-left mb-2">
                <input class="form-check-input" type="radio" name="colorRadio" id="buy-now-color-${color.replace(/\s+/g, '-').toLowerCase()}" value="${color}" ${checkedAttr}>
                <label class="form-check-label" for="buy-now-color-${color.replace(/\s+/g, '-').toLowerCase()}">
                    ${color}
                </label>
            </div>`;
    }).join('');

    // Create modal HTML
    const modalHtml = `
    <div class="modal" id="color-selection-modal" tabindex="-1" role="dialog" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog" role="document" style="margin-top: 10%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Select Color</h5>
                    <button type="button" class="close" onclick="document.getElementById('color-selection-modal').remove()">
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
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('color-selection-modal').remove()">Cancel</button>
                    <button type="button" class="btn btn-dark" id="confirm-selection">
                        Continue
                    </button>
                </div>
            </div>
        </div>
    </div>`;

    // Remove any existing modal
    const existingModal = document.getElementById('color-selection-modal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add new modal to the body
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    // Add event listener for the confirm button
    document.getElementById('confirm-selection').addEventListener('click', function() {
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
        const modal = document.getElementById('color-selection-modal');
        if (modal) modal.remove();
    });
}

// Handle Add to Cart button click
document.addEventListener('click', function(event) {
    const addToCartBtn = event.target.closest('.add-to-cart-btn');
    if (addToCartBtn) {
        event.preventDefault();
        event.stopPropagation();
        
        const product = {
            name: addToCartBtn.getAttribute('data-product'),
            price: parseFloat(addToCartBtn.getAttribute('data-price')),
            gb: addToCartBtn.getAttribute('data-gb') || '',
            img: addToCartBtn.getAttribute('data-img') || 'images/default-product.jpg'
        };

        // Find the product in cartData
        const productData = window.cartData?.find(item => 
            item.name.toLowerCase() === product.name.toLowerCase()
        );

        if (!productData) {
            console.error('Product not found in cart data:', product.name);
            return;
        }

        // Add colors to product
        product.colors = productData.colors || ['Default'];
        product.selectedColor = productData.selectedColor || product.colors[0];

        // Show color selection modal
        showColorModal(product, (selectedProduct) => {
            // Add to cart logic here
            console.log('Adding to cart:', selectedProduct);
            // You can add AJAX call here to add to cart
            alert(`${selectedProduct.name} (${selectedProduct.selectedColor}) added to cart!`);
        });
    }
});

// Handle Buy Now button click
document.addEventListener('click', function(event) {
    const buyNowBtn = event.target.closest('.buy-now-btn');
    if (buyNowBtn) {
        event.preventDefault();
        event.stopPropagation();
        
        const product = {
            name: buyNowBtn.getAttribute('data-product'),
            price: parseFloat(buyNowBtn.getAttribute('data-price')),
            gb: buyNowBtn.getAttribute('data-gb') || '',
            img: buyNowBtn.getAttribute('data-img') || 'images/default-product.jpg'
        };

        // Find the product in cartData
        const productData = window.cartData?.find(item => 
            item.name.toLowerCase() === product.name.toLowerCase()
        );

        if (!productData) {
            console.error('Product not found in cart data:', product.name);
            return;
        }

        // Add colors to product
        product.colors = productData.colors || ['Default'];
        product.selectedColor = productData.selectedColor || product.colors[0];

        // Show color selection modal
        showColorModal(product, (selectedProduct) => {
            // Create a temporary cart with just this item and selected color
            const tempCart = [{
                product_name: selectedProduct.name,
                price: selectedProduct.price,
                gb: selectedProduct.gb,
                img: selectedProduct.img,
                qty: 1,
                color: selectedProduct.selectedColor || 'Default'
            }];
            
            // Store in sessionStorage for checkout page to access
            sessionStorage.setItem('directCheckout', JSON.stringify(tempCart));
            
            // Redirect to checkout with direct parameter
            window.location.href = 'checkout.php?direct=1';
        });
    }
});
