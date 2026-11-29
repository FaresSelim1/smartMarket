<div class="cart-wrapper">
    <style>
        .cart-heading { display: flex; justify-content: space-between; align-items: end; gap: 1rem; margin-bottom: 2rem; }
        .cart-heading h1 { margin: 0; color: var(--brand-dark); font-size: 2rem; font-weight: 900; }
        .cart-heading p { margin: 0.35rem 0 0; color: var(--text-muted); }
        .continue-shopping { color: var(--brand-dark); font-weight: 700; text-decoration: none; }
        .continue-shopping:hover { color: #b45309; }
        .cart-grid { display: grid; grid-template-columns: minmax(0, 1fr) 360px; gap: 2rem; align-items: start; }
        .cart-main { min-width: 0; background: #fff; border-radius: 24px; padding: 2rem; border: 1px solid #e2e8f0; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.04); }
        .cart-section-heading { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid #e2e8f0; }
        .cart-section-heading h2 { margin: 0; font-size: 1.2rem; font-weight: 850; color: var(--brand-dark); }
        .cart-count { color: var(--text-muted); font-size: 0.85rem; font-weight: 700; }
        .item-row { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 1.5rem; padding: 1.5rem 0; border-bottom: 1px solid #eef2f7; }
        .item-name { color: var(--brand-dark); font-weight: 800; font-size: 1rem; }
        .item-unit-price { color: var(--text-muted); font-size: 0.85rem; margin-top: 0.3rem; }
        .item-actions { display: flex; align-items: center; gap: 1rem; }
        .quantity-control { display: inline-flex; align-items: center; border: 1px solid #dbe2ea; border-radius: 10px; overflow: hidden; }
        .quantity-control button { width: 36px; height: 36px; border: 0; background: #f8fafc; color: var(--brand-dark); font-size: 1.1rem; font-weight: 800; cursor: pointer; }
        .quantity-control button:hover:not(:disabled) { background: #fef3c7; }
        .quantity-control button:disabled { color: #cbd5e1; cursor: not-allowed; }
        .quantity-value { min-width: 36px; text-align: center; font-weight: 800; font-size: 0.9rem; }
        .item-line-total { min-width: 90px; text-align: right; color: var(--brand-dark); font-weight: 900; }
        .remove-item { display: block; margin: 0.35rem 0 0 auto; padding: 0; border: 0; background: none; color: #ef4444; cursor: pointer; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.04em; }
        .empty-cart { padding: 3rem 1rem; text-align: center; color: var(--text-muted); }
        .empty-cart strong { display: block; margin-bottom: 0.4rem; color: var(--brand-dark); font-size: 1.1rem; }
        .summary-side { position: sticky; top: 100px; background: var(--brand-dark); color: #fff; border-radius: 24px; padding: 2rem; box-shadow: 0 18px 35px rgba(15, 23, 42, 0.16); }
        .summary-side h2 { margin: 0 0 1.5rem; color: var(--brand-yellow); font-size: 1.05rem; font-weight: 900; letter-spacing: 0.06em; }
        .summary-line { display: flex; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; color: rgba(255,255,255,0.78); }
        .summary-discount { color: #86efac; }
        .summary-total { display: flex; justify-content: space-between; gap: 1rem; border-top: 1px solid rgba(255,255,255,0.14); margin-top: 1.5rem; padding-top: 1.5rem; font-size: 1.25rem; font-weight: 900; }
        .summary-total span:last-child { color: var(--brand-yellow); }
        .coupon-form { display: flex; gap: 0.5rem; margin-top: 1.75rem; }
        .coupon-form input { min-width: 0; flex: 1; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; padding: 0.75rem; color: #fff; }
        .coupon-form input::placeholder { color: rgba(255,255,255,0.55); }
        .coupon-msg { padding: 0.6rem 0.75rem; border-radius: 8px; font-size: 0.8rem; font-weight: 700; margin-top: 0.75rem; }
        .coupon-success { background: rgba(74, 222, 128, 0.15); color: #4ade80; }
        .coupon-error { background: rgba(248, 113, 113, 0.15); color: #f87171; }
        .btn-checkout { width: 100%; margin-top: 1.5rem; padding: 1rem; font-size: 0.95rem; text-transform: uppercase; }
        .btn-checkout:disabled { cursor: not-allowed; opacity: 0.55; }
        @media (max-width: 900px) {
            .cart-grid { grid-template-columns: minmax(0, 1fr) 320px; gap: 1rem; }
            .cart-main, .summary-side { padding: 1.5rem; }
        }
        @media (max-width: 700px) {
            .cart-heading { align-items: start; flex-direction: column; }
            .cart-grid { grid-template-columns: 1fr; }
            .summary-side { position: static; }
            .item-row { grid-template-columns: 1fr; gap: 1rem; }
            .item-actions { justify-content: space-between; }
        }
    </style>

    <div class="cart-heading">
        <div>
            <h1>Shopping Cart</h1>
            <p>Review your items and apply a promo code before checkout.</p>
        </div>
        <a href="{{ route('home') }}" class="continue-shopping">Continue shopping</a>
    </div>

    <div class="cart-grid">
        <section class="cart-main">
            <div class="cart-section-heading">
                <h2>Your items</h2>
                <span class="cart-count">{{ count($items) }} {{ count($items) === 1 ? 'item' : 'items' }}</span>
            </div>

            @forelse($items as $id => $item)
                <div class="item-row" wire:key="item-{{ $id }}">
                    <div>
                        <div class="item-name">{{ $item['name'] }}</div>
                        <div class="item-unit-price">${{ number_format($item['price'], 2) }} each</div>
                    </div>
                    <div class="item-actions">
                        <div class="quantity-control" aria-label="Quantity controls">
                            <button wire:click="decreaseQuantity({{ $id }})"
                                    aria-label="Decrease {{ $item['name'] }} quantity"
                                    {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>−</button>
                            <span class="quantity-value">{{ $item['quantity'] }}</span>
                            <button wire:click="increaseQuantity({{ $id }})"
                                    aria-label="Increase {{ $item['name'] }} quantity">+</button>
                        </div>
                        <div>
                            <div class="item-line-total">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                            <button wire:click="removeItem({{ $id }})" class="remove-item">REMOVE</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-cart">
                    <strong>Your cart is empty</strong>
                    Choose something from the catalog to get started.
                </div>
            @endforelse
        </section>

        <aside class="summary-side">
            <h2>ORDER SUMMARY</h2>
            <div class="summary-line">
                <span>Subtotal</span>
                <span>${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-line summary-discount">
                <span>Discount</span>
                <span>−${{ number_format($discount, 2) }}</span>
            </div>
            <div class="summary-total">
                <span>Total</span>
                <span>${{ number_format($total, 2) }}</span>
            </div>

            <div class="coupon-form">
                <input type="text" wire:model="couponCode" placeholder="Promo code" aria-label="Promo code">
                <button wire:click="applyCoupon" wire:loading.attr="disabled" wire:target="applyCoupon" class="btn btn-yellow">Apply</button>
            </div>

            @if($couponMessage)
                <div class="coupon-msg coupon-success">{{ $couponMessage }}</div>
            @endif
            @if($couponError)
                <div class="coupon-msg coupon-error">{{ $couponError }}</div>
            @endif

            <button wire:click="checkout"
                    wire:loading.attr="disabled"
                    wire:target="checkout"
                    class="btn btn-yellow btn-checkout"
                    {{ count($items) === 0 ? 'disabled' : '' }}>
                <span wire:loading.remove wire:target="checkout">Proceed to Checkout</span>
                <span wire:loading wire:target="checkout">Redirecting...</span>
            </button>
        </aside>
    </div>
</div>
