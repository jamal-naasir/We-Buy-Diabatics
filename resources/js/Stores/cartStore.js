import { reactive } from "vue";

// Initialize the cart store
export const cartStore = reactive({
  items: [], // Holds all cart items
  grandTotal: 0, // Holds the grand total price

  /**
   * Add items to the cart
   */
  addToCart(newItems) {
    newItems.forEach((newItem) => {
      const existingItem = this.items.find(
        (item) =>
          item.variantId === newItem.variantId &&
          item.expiryDuration === newItem.expiryDuration
      );

      if (existingItem) {
        // Update quantity and subtotal
        existingItem.quantity += newItem.quantity;
        existingItem.subtotal = existingItem.quantity * existingItem.price;
      } else {
        // Add new item
        this.items.push(newItem);
      }
    });

    // Update the grand total
    this.updateGrandTotal();

    // Save the updated cart to Local Storage
    this.saveCartToLocalStorage();
  },

  /**
   * Update subtotal for a specific item
   */
  updateSubtotal(item) {
    if (item.quantity < 1) {
      item.quantity = 1; // Ensure quantity is at least 1
    }
    item.subtotal = item.quantity * item.price; // Recalculate subtotal
    this.updateGrandTotal(); // Recalculate grand total
    this.saveCartToLocalStorage(); // Save updated cart to Local Storage
  },

  /**
   * Update the grand total
   */
  updateGrandTotal() {
    this.grandTotal = this.items.reduce((total, item) => total + item.subtotal, 0);
  },

  /**
   * Save cart data to Local Storage
   */
  saveCartToLocalStorage() {
    const cartData = {
      items: this.items,
      grandTotal: this.grandTotal,
    };
    localStorage.setItem("cart", JSON.stringify(cartData));
  },

  /**
   * Load cart data from Local Storage
   */
  loadCartFromLocalStorage() {
    const cartData = localStorage.getItem("cart");
    if (cartData) {
      const parsedData = JSON.parse(cartData);
      this.items = parsedData.items || [];
      this.grandTotal = parsedData.grandTotal || 0;
    }
  },

  /**
   * Clear the cart
   */
  clearCart() {
    this.items = [];
    this.grandTotal = 0;
    this.saveCartToLocalStorage();
  },

  /**
   * Remove a single item from the cart
   */
  removeItem(itemToRemove) {
    // Filter out the item to remove
    this.items = this.items.filter(
      (item) =>
        item.variantId !== itemToRemove.variantId ||
        item.expiryDuration !== itemToRemove.expiryDuration
    );

    // Update the grand total and save to Local Storage
    this.updateGrandTotal();
    this.saveCartToLocalStorage();
  },
});

// Load cart data from Local Storage on app startup
cartStore.loadCartFromLocalStorage();