export class ShoppingCart {
    constructor() {
        this.items = [];
    }

    addItem(item) {
        if (!item || !item.name || !Number.isSafeInteger(item.price)) {
            throw new Error('Item must have a name and safe integer price');
        }
        if (!Number.isSafeInteger(item.quantity) || item.quantity <= 0) {
            throw new Error('Quantity must be a positive safe integer');
        }
        if (item.price < 0) {
            throw new Error('Price cannot be negative');
        }
        const existing = this.items.find((entry) => entry.name === item.name);
        if (existing && existing.price !== item.price) {
            throw new Error('Item price conflict');
        }
        if (existing) {
            const quantity = existing.quantity + item.quantity;
            if (!Number.isSafeInteger(quantity)) {
                throw new Error('Quantity exceeds safe integer limit');
            }
            existing.quantity = quantity;
            return;
        }
        this.items.push({ ...item });
    }

    removeItem(name) {
        const index = this.items.findIndex((item) => item.name === name);
        if (index === -1) return false;
        this.items.splice(index, 1);
        return true;
    }

    subtotal() {
        return this.items.reduce((sum, item) => sum + item.price * item.quantity, 0);
    }

    total(discountPercent = 0) {
        if (
            !Number.isFinite(discountPercent) ||
            discountPercent < 0 ||
            discountPercent > 100
        ) {
            throw new Error('Discount must be between 0 and 100');
        }
        return Math.round(this.subtotal() * (1 - discountPercent / 100));
    }
}
