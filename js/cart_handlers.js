// Update cart count function
function updateCartCount() {
    fetch('get_cart_count.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text().then(text => {
                try {
                    return text ? JSON.parse(text) : {};
                } catch (e) {
                    console.error('Error parsing JSON:', text);
                    return { count: 0 };
                }
            });
        })
        .then(data => {
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                const count = data.count || 0;
                cartBadge.textContent = count;
                cartBadge.style.display = count > 0 ? 'inline-block' : 'none';
            }
        })
        .catch(error => {
            console.error('Error updating cart count:', error);
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = '0';
                cartBadge.style.display = 'none';
            }
        });
}

// Initialize color modal when document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart count on page load
    updateCartCount();
    
    // Initialize Bootstrap modal
    const modalElement = document.getElementById('colorModal');
    if (modalElement) {
        // Store the modal instance in a global variable
        window.colorModal = new bootstrap.Modal(modalElement);
        
        // Add event listener for hidden event to clean up
        modalElement.addEventListener('hidden.bs.modal', function () {
            // Reset modal content when hidden
            const img = modalElement.querySelector('#modalProductImage');
            if (img) img.src = '';
            const name = modalElement.querySelector('#modalProductName');
            if (name) name.textContent = '';
            const price = modalElement.querySelector('#modalProductPrice');
            if (price) price.textContent = '';
            const storage = modalElement.querySelector('#modalProductStorage');
            if (storage) storage.style.display = 'none';
            const colorOptions = modalElement.querySelector('#colorOptions');
            if (colorOptions) colorOptions.innerHTML = '';
        });
    } else {
        console.error('Color modal element not found in DOM');
    }
});
