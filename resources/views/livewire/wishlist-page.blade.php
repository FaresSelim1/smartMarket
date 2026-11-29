<div class="wishlist-container">
    <style>
        .wishlist-heading { margin: 0 0 0.5rem; color: var(--brand-dark); font-size: 2rem; font-weight: 900; }
        .wishlist-subheading { margin: 0 0 2rem; color: var(--text-muted); }
        .wishlist-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }
        .wishlist-card { position: relative; display: flex; flex-direction: column; background: #fff; border: 1px solid #e2e8f0; border-radius: 24px; padding: 1.5rem; transition: transform 0.2s, box-shadow 0.2s; }
        .wishlist-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .wishlist-image { width: 100%; height: 200px; margin-bottom: 1rem; border-radius: 16px; background: #f8fafc; object-fit: cover; }
        .wishlist-remove { position: absolute; top: 2rem; right: 2rem; z-index: 1; display: grid; place-items: center; width: 40px; height: 40px; border: 1px solid #fee2e2; border-radius: 50%; background: rgba(255,255,255,0.95); color: #ef4444; cursor: pointer; font-size: 1.2rem; }
        .wishlist-remove:hover { background: #fef2f2; }
        .wishlist-product-link { color: inherit; text-decoration: none; }
        .wishlist-product-name { margin: 0; color: var(--brand-dark); font-size: 1.1rem; font-weight: 800; }
        .wishlist-category { color: #64748b; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .wishlist-description { height: 2.8rem; overflow: hidden; color: #64748b; font-size: 0.85rem; line-height: 1.4; }
        .wishlist-footer { display: flex; justify-content: space-between; align-items: center; gap: 0.75rem; margin-top: auto; padding-top: 1rem; }
        .wishlist-price { color: var(--brand-dark); font-size: 1.4rem; font-weight: 900; }
        .wishlist-stock { margin-top: 1rem; font-size: 0.7rem; font-weight: 800; }
        .wishlist-added { margin-top: 0.75rem; color: #16a34a; font-size: 0.8rem; font-weight: 800; }
        .wishlist-empty { grid-column: 1 / -1; padding: 5rem 1rem; text-align: center; }
        @media (max-width: 640px) {
            .wishlist-grid { grid-template-columns: 1fr; }
        }
    </style>

    <h1 class="wishlist-heading">Your Wishlist</h1>
    <p class="wishlist-subheading">Keep your favorite products close and ready for later.</p>

    <div class="wishlist-grid">
        @forelse($wishlist as $product)
            @php($stock = $product->branches->sum(fn ($branch) => (int) $branch->pivot->stock_level))
            <article class="wishlist-card" wire:key="wishlist-product-{{ $product->id }}">
                <button wire:click="removeFromWishlist({{ $product->id }})"
                        class="wishlist-remove"
                        aria-label="Remove {{ $product->name }} from wishlist"
                        title="Remove from wishlist">♥</button>

                <a href="{{ route('products.show', $product->id) }}" class="wishlist-product-link">
                    <img src="{{ optional($product->primaryImage)->path ? '/storage/' . ltrim($product->primaryImage->path, '/') : ($product->image_url ?? 'https://via.placeholder.com/300x200') }}"
                         class="wishlist-image"
                         alt="{{ $product->name }}">
                    <h2 class="wishlist-product-name">{{ $product->name }}</h2>
                    <span class="wishlist-category">{{ $product->category?->name ?? 'General' }}</span>
                </a>

                <p class="wishlist-description">{{ Str::limit($product->description, 60) }}</p>

                <div class="wishlist-footer">
                    <div>
                        @if($product->on_flash_sale)
                            <div style="margin-bottom:0.2rem; color:#ef4444; font-size:0.7rem; font-weight:900; text-transform:uppercase;">⚡ Flash Sale</div>
                            <span class="wishlist-price" style="color:#ef4444;">${{ number_format($product->current_price, 2) }}</span>
                            <span style="margin-left:0.3rem; color:#64748b; font-size:0.8rem; text-decoration:line-through;">${{ number_format($product->price, 2) }}</span>
                        @else
                            <span class="wishlist-price">${{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>
                    <button wire:click="addToCart({{ $product->id }})"
                            wire:loading.attr="disabled"
                            wire:target="addToCart"
                            class="btn btn-yellow"
                            style="padding:0.6rem 1rem; font-weight:800;">
                        + Add
                    </button>
                </div>

                @if($addedProductId === $product->id)
                    <div class="wishlist-added">Added to cart</div>
                @endif

                <div class="wishlist-stock">
                    @if($stock > 10)
                        <span style="color:#22c55e;">● IN STOCK</span>
                    @elseif($stock > 0)
                        <span style="color:#f59e0b;">● LOW STOCK ({{ $stock }})</span>
                    @else
                        <span style="color:#ef4444;">● OUT OF STOCK</span>
                    @endif
                </div>
            </article>
        @empty
            <div class="wishlist-empty">
                <p style="color:var(--text-muted);">Your wishlist is empty.</p>
                <a href="{{ route('home') }}" class="btn btn-yellow" style="text-decoration:none; display:inline-block; margin-top:1rem;">Browse the catalog</a>
            </div>
        @endforelse
    </div>
</div>