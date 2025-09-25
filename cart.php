<?php
require_once 'common/config.php';
$pageTitle = 'Shopping Cart';
require_once 'common/header.php';
?>

<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-6 drop-shadow-lg">Shopping Cart</h1>
    
    <div id="cartContainer">
        <div id="emptyCart" class="text-center py-12">
            <i class="fas fa-shopping-cart text-6xl text-purple-300 mb-4"></i>
            <h2 class="text-xl font-semibold text-white mb-2">Your cart is empty</h2>
            <p class="text-purple-200 mb-6">Add some courses to get started!</p>
            <a href="course.php" class="btn-purple text-white px-6 py-3 rounded-xl font-semibold">
                Browse Courses
            </a>
        </div>
        
        <div id="cartItems" class="hidden">
            <div id="itemsList" class="space-y-4 mb-6"></div>
            
            <div class="card-3d rounded-2xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-semibold text-white">Total:</span>
                    <span id="cartTotal" class="text-2xl font-bold text-purple-300">₹0</span>
                </div>
                
                <div class="flex space-x-4">
                    <button onclick="clearCart()" class="flex-1 bg-red-600/80 hover:bg-red-600 text-white py-3 px-6 rounded-xl font-semibold transition-all duration-300">
                        Clear Cart
                    </button>
                    <button onclick="proceedToCheckout()" class="flex-1 btn-purple text-white py-3 px-6 rounded-xl font-semibold">
                        Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadCart() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const emptyCart = document.getElementById('emptyCart');
    const cartItems = document.getElementById('cartItems');
    const itemsList = document.getElementById('itemsList');
    const cartTotal = document.getElementById('cartTotal');
    
    if (cart.length === 0) {
        emptyCart.classList.remove('hidden');
        cartItems.classList.add('hidden');
        return;
    }
    
    emptyCart.classList.add('hidden');
    cartItems.classList.remove('hidden');
    
    let total = 0;
    itemsList.innerHTML = '';
    
    cart.forEach((item, index) => {
        total += item.price * item.quantity;
        
        const itemElement = document.createElement('div');
        itemElement.className = 'card-3d rounded-2xl p-4 flex items-center space-x-4';
        itemElement.innerHTML = `
            <img src="uploads/courses/${item.image}" alt="${item.title}" class="w-16 h-16 rounded-lg object-cover">
            <div class="flex-1">
                <h3 class="font-semibold text-white">${item.title}</h3>
                <p class="text-purple-300">₹${item.price}</p>
            </div>
            <div class="flex items-center space-x-2">
                <button onclick="updateQuantity(${index}, ${item.quantity - 1})" class="w-8 h-8 bg-purple-600/80 hover:bg-purple-600 text-white rounded-full flex items-center justify-center transition-colors">
                    <i class="fas fa-minus text-xs"></i>
                </button>
                <span class="text-white font-semibold w-8 text-center">${item.quantity}</span>
                <button onclick="updateQuantity(${index}, ${item.quantity + 1})" class="w-8 h-8 bg-purple-600/80 hover:bg-purple-600 text-white rounded-full flex items-center justify-center transition-colors">
                    <i class="fas fa-plus text-xs"></i>
                </button>
            </div>
            <button onclick="removeFromCart(${index})" class="text-red-400 hover:text-red-300 transition-colors">
                <i class="fas fa-trash"></i>
            </button>
        `;
        itemsList.appendChild(itemElement);
    });
    
    cartTotal.textContent = `₹${total}`;
}

function updateQuantity(index, newQuantity) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    if (newQuantity <= 0) {
        cart.splice(index, 1);
    } else {
        cart[index].quantity = newQuantity;
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartBadge();
}

function removeFromCart(index) {
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    loadCart();
    updateCartBadge();
    showToast('Item removed from cart', 'info');
}

function clearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
        localStorage.removeItem('cart');
        loadCart();
        updateCartBadge();
        showToast('Cart cleared', 'info');
    }
}

function proceedToCheckout() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (cart.length === 0) return;
    
    // Convert cart to URL parameters for checkout
    const courseIds = cart.map(item => `${item.id}:${item.quantity}`).join(',');
    window.location.href = `checkout.php?items=${encodeURIComponent(courseIds)}`;
}

// Load cart on page load
document.addEventListener('DOMContentLoaded', loadCart);
</script>

<?php require_once 'common/bottom.php'; ?>
