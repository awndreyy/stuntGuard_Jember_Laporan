import test from 'node:test';
import assert from 'node:assert/strict';
import { ShoppingCart } from '../src/ShoppingCart.js';

test('starts empty', () => assert.equal(new ShoppingCart().subtotal(), 0));
test('adds one item', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 1 });
    assert.equal(c.subtotal(), 1000);
});
test('merges same item quantity', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 2 });
    c.addItem({ name: 'Buku', price: 1000, quantity: 3 });
    assert.equal(c.subtotal(), 5000);
});
test('supports multiple items', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 2 });
    c.addItem({ name: 'Pensil', price: 500, quantity: 2 });
    assert.equal(c.subtotal(), 3000);
});
test('removes existing item', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 1 });
    assert.equal(c.removeItem('Buku'), true);
    assert.equal(c.subtotal(), 0);
});
test('returns false for missing item', () =>
    assert.equal(new ShoppingCart().removeItem('X'), false));
test('applies discount', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 2 });
    assert.equal(c.total(25), 1500);
});
test('supports full discount', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 1 });
    assert.equal(c.total(100), 0);
});
test('rejects missing name', () =>
    assert.throws(() => new ShoppingCart().addItem({ price: 1000, quantity: 1 })));
test('rejects negative price', () =>
    assert.throws(() =>
        new ShoppingCart().addItem({ name: 'Buku', price: -1, quantity: 1 }),
    ));
test('rejects fractional price', () =>
    assert.throws(() =>
        new ShoppingCart().addItem({ name: 'Buku', price: 1.5, quantity: 1 }),
    ));
test('rejects zero quantity', () =>
    assert.throws(() =>
        new ShoppingCart().addItem({ name: 'Buku', price: 1000, quantity: 0 }),
    ));
test('rejects fractional quantity', () =>
    assert.throws(() =>
        new ShoppingCart().addItem({ name: 'Buku', price: 1000, quantity: 1.5 }),
    ));
test('rejects price conflict', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: 1 });
    assert.throws(() => c.addItem({ name: 'Buku', price: 2000, quantity: 1 }));
    assert.equal(c.subtotal(), 1000);
});
test('rejects invalid discount', () =>
    assert.throws(() => new ShoppingCart().total(101)));
test('rejects unsafe quantity', () =>
    assert.throws(() =>
        new ShoppingCart().addItem({
            name: 'Buku',
            price: 1000,
            quantity: Number.MAX_SAFE_INTEGER + 1,
        }),
    ));
test('rejects overflow when merging', () => {
    const c = new ShoppingCart();
    c.addItem({ name: 'Buku', price: 1000, quantity: Number.MAX_SAFE_INTEGER });
    assert.throws(() => c.addItem({ name: 'Buku', price: 1000, quantity: 1 }));
});
