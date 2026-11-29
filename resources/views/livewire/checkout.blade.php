<div class="checkout-container">
    <style>
        .checkout-grid { display: grid; grid-template-columns: 1fr 400px; gap: 3rem; align-items: start; }
        .checkout-card { background: #fff; border-radius: 24px; padding: 2.5rem; border: 1px solid #e2e8f0; }
        .summary-card { background: var(--brand-dark); color: #fff; border-radius: 24px; padding: 2.5rem; position: sticky; top: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; font-weight: 800; color: var(--brand-dark); margin-bottom: 0.75rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .form-control { width: 100%; padding: 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-family: inherit; font-size: 1rem; box-sizing: border-box; transition: border-color 0.2s; }
        .form-control:focus { outline: none; border-color: var(--brand-yellow); box-shadow: 0 0 0 4px rgba(250, 204, 21, 0.1); }
        .order-item { display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid rgba(255,255,255,0.1); }
    </style>

    <div style="margin-bottom: 3rem;">
        <h1 style="font-weight: 900; color: var(--brand-dark); margin: 0 0 0.5rem;">Secure Checkout</h1>
        <p style="color: var(--text-muted); margin: 0;">Complete your order to get your security equipment delivered.</p>
    </div>

    <div class="checkout-grid">
        <div class="checkout-card">
            <h2 style="margin: 0 0 2rem; font-weight: 900; font-size: 1.5rem;">Shipping Details</h2>
            
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" value="{{ Auth::user()->name }}" disabled class="form-control" style="background: #f8fafc; color: #64748b;">
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" value="{{ Auth::user()->email }}" disabled class="form-control" style="background: #f8fafc; color: #64748b;">
            </div>

            <div class="form-group">
                <label class="form-label">Delivery Address</label>
                <textarea wire:model="shippingAddress" 
                          placeholder="Street address, city, apartment number..."
                          class="form-control @error('shippingAddress') is-invalid @enderror" 
                          style="min-height: 120px;"></textarea>
                @error('shippingAddress')
                    <span style="color: #ef4444; font-size: 0.8rem; font-weight: 700; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e2e8f0;">
                <h2 style="margin: 0 0 1.5rem; font-weight: 900; font-size: 1.5rem;">Payment Method</h2>
                <div style="padding: 1.5rem; border: 2px solid var(--brand-yellow); background: rgba(250, 204, 21, 0.05); border-radius: 16px; display: flex; align-items: center; gap: 1rem;">
                    <div style="background: var(--brand-yellow); color: var(--brand-dark); padding: 0.5rem; border-radius: 8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.5rem; height: 1.5rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-weight: 800; color: var(--brand-dark);">Stripe Secure Checkout</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted);">Credit card, Apple Pay, Google Pay</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="summary-card">
            <h3 style="margin: 0 0 1.5rem; font-weight: 900; color: var(--brand-yellow); font-size: 1.1rem; text-transform: uppercase;">Order Summary</h3>
            
            <div style="margin-bottom: 2rem;">
                @foreach($items as $item)
                    <div class="order-item">
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 0.9rem;">{{ $item['name'] }}</div>
                            <div style="font-size: 0.75rem; opacity: 0.6;">Qty: {{ $item['quantity'] }}</div>
                        </div>
                        <div style="font-weight: 800;">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                    </div>
                @endforeach
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; opacity: 0.7; font-size: 0.9rem;">
                <span>Subtotal</span>
                <span>${{ number_format($subtotal, 2) }}</span>
            </div>

            @if($discount > 0)
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; color: var(--brand-yellow); font-size: 0.9rem; font-weight: 700;">
                    <span>Discount</span>
                    <span>-${{ number_format($discount, 2) }}</span>
                </div>
            @endif

            <div style="display: flex; justify-content: space-between; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; margin-top: 1.5rem; font-size: 1.5rem; font-weight: 900;">
                <span>Total</span>
                <span style="color: var(--brand-yellow);">${{ number_format($total, 2) }}</span>
            </div>

            <div style="margin-top: 2.5rem;">
                <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                    <input type="text" wire:model="couponCode" placeholder="Promo Code" style="flex: 1; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; padding: 0.8rem; color: #fff; font-size: 0.85rem;">
                    <button wire:click="applyCoupon" class="btn btn-yellow" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Apply</button>
                </div>
                @if($couponMessage)
                    <div style="font-size: 0.75rem; color: #4ade80; font-weight: 700; margin-bottom: 1rem;">{{ $couponMessage }}</div>
                @endif
                @if($couponError)
                    <div style="font-size: 0.75rem; color: #f87171; font-weight: 700; margin-bottom: 1rem;">{{ $couponError }}</div>
                @endif
            </div>

            <button wire:click="processOrder" 
                    wire:loading.attr="disabled"
                    class="btn btn-yellow" 
                    style="width: 100%; margin-top: 1.5rem; padding: 1.2rem; font-size: 1.1rem; text-transform: uppercase; font-weight: 900;">
                <span wire:loading.remove>Pay Now</span>
                <span wire:loading>Securing Payment...</span>
            </button>

            @if(session()->has('error'))
                <div style="margin-top: 1rem; font-size: 0.8rem; color: #f87171; font-weight: 700; text-align: center;">
                    {{ session('error') }}
                </div>
            @endif
        </div>
    </div>
</div>
