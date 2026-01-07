// cart.js - Handles adding items to cart and storing in localStorage

document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.food-items button');

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const foodItem = this.closest('.food-items');
            const name = foodItem.querySelector('.details-sub h5').textContent;
            const priceText = foodItem.querySelector('.price').textContent;
            const price = parseFloat(priceText.replace('$', ''));
            const imgSrc = foodItem.querySelector('img').src;

            addToCart(name, price, imgSrc);
            alert(`${name} added to cart!`);
        });
    });
});

function addToCart(name, price, imgSrc) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existingItem = cart.find(item => item.name === name);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ name, price, imgSrc, quantity: 1 });
    }

    localStorage.setItem('cart', JSON.stringify(cart));
}