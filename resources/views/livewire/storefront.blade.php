<div class="storefront-container">
    <style>
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; margin-top: 2rem; }
        .product-card { background: #fff; border-radius: 24px; padding: 1.5rem; border: 1px solid #e2e8f0; transition: transform 0.2s; position: relative; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); }
        .product-image { width: 100%; height: 200px; background: #f8fafc; border-radius: 16px; margin-bottom: 1rem; object-fit: cover; }
        .product-card-link { display: block; color: inherit; text-decoration: none; }
        .price-tag { font-size: 1.5rem; font-weight: 900; color: var(--brand-dark); }
        .wishlist-position { position: absolute; top: 1.5rem; right: 1.5rem; z-index: 10; }
        .search-bar { width: 100%; padding: 1rem 1.5rem; border-radius: 15px; border: 1px solid #e2e8f0; font-size: 1rem; }
    </style>

    {{-- Header & Search --}}
    <div class="header-section" style="display: flex; justify-content: space-between; align-items: center; gap: 2rem;">
        <h1 style="font-weight: 900; margin: 0;">SMART MARKET CATALOG</h1>
        <div style="flex: 1; max-width: 500px;">
            <div style="display:flex; gap:12px; align-items:center;">
                <select wire:model.live="catalogBranchId" class="search-bar" style="padding: 0.9rem 1rem;">
                    <option value="">Global (All Branches)</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>

                <div style="flex:1;">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search security equipment..." class="search-bar">
                </div>
            </div>
        </div>
    </div>

    {{-- Product Grid --}}
    <div class="product-grid">
        @forelse($products as $product)
            <div class="product-card" wire:key="prod-{{ $product->id }}">
                
                {{-- WISHLIST BUTTON INTEGRATION --}}
                <div class="wishlist-position">
                    @livewire('wishlist-button', ['productId' => $product->id], key('wish-'.$product->id))
                </div>

                <a href="{{ route('products.show', $product->id) }}" class="product-card-link">
                    <img src="{{ optional($product->primaryImage)->path ? '/storage/' . ltrim($product->primaryImage->path, '/') : ($product->image_url ?? 'https://via.placeholder.com/300x200') }}" class="product-image" alt="{{ $product->name }}">

                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                        <div>
                            <h3 style="margin: 0; font-weight: 800; font-size: 1.1rem;">{{ $product->name }}</h3>
                            <span style="font-size: 0.75rem; color: #64748b; text-transform: uppercase; font-weight: 700;">{{ $product->category->name }}</span>
                        </div>
                    </div>
                </a>


                <p style="color: #64748b; font-size: 0.85rem; line-height: 1.4; height: 2.8rem; overflow: hidden;">
                    {{ Str::limit($product->description, 60) }}
                </p>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
                    <div>
                        @if($product->on_flash_sale)
                            <div style="font-size: 0.7rem; color: #ef4444; font-weight: 900; text-transform: uppercase; margin-bottom: 0.2rem;">
                                ⚡ Flash Sale
                            </div>
                            <span class="price-tag" style="color: #ef4444;">${{ number_format($product->current_price, 2) }}</span>
                            <span style="font-size: 0.9rem; color: #64748b; text-decoration: line-through; margin-left: 0.5rem;">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        @else
                            <span class="price-tag">${{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>
                    
                    <button wire:click="addToCart({{ $product->id }})" 
                            wire:loading.attr="disabled"
                            wire:loading.class.remove="!opacity-100"
                            class="btn btn-yellow"
                            style="padding: 0.6rem 1.2rem; font-weight: 700;">
                        + Add
                    </button>
                    @if($addedProductId === $product->id)
                        <div style="position:absolute; bottom:1rem; left:1.5rem; right:1.5rem; font-size:0.8rem; color:#16a34a; font-weight:800; background:rgba(240,253,244,0.95); border:1px solid #bbf7d0; padding:0.5rem 0.75rem; border-radius:12px; pointer-events:none;">
                            Added to cart
                        </div>
                    @endif

                </div>

                {{-- Stock Level Indicator (Criteria Requirement) --}}
                <div style="margin-top: 1rem; font-size: 0.7rem; font-weight: 700;">
                    @if($product->stock > 10)
                        <span style="color: #22c55e;">● IN STOCK</span>
                    @elseif($product->stock > 0)
                        <span style="color: #f59e0b;">● LOW STOCK ({{ $product->stock }})</span>
                    @else
                        <span style="color: #ef4444;">● OUT OF STOCK</span>
                    @endif
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem;">
                <p style="color: #64748b;">No products found in this branch.</p>
            </div>
        @endforelse
    </div>
</div>