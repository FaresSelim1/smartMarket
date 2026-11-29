@extends('layouts.app')

@section('content')
@php
    $steps = ['pending', 'processing', 'shipped', 'delivered'];
    $currentIndex = array_search($order->status, $steps);
    if ($currentIndex === false) $currentIndex = 0;
    $progressPercent = $currentIndex > 0 ? ($currentIndex / (count($steps) - 1)) * 100 : 0;
@endphp

<div style="max-width: 64rem; margin: 3rem auto; padding: 0 1rem;">
    <div style="margin-bottom: 2rem; display: flex; align-items: center; justify-content: space-between;">
        <a href="{{ route('orders.index') }}" style="display: flex; align-items: center; font-size: 0.85rem; font-weight: 700; color: var(--text-muted); text-decoration: none;">
            ← BACK TO ORDERS
        </a>
        <div style="display: flex; gap: 0.75rem;">
            <span style="padding: 0.5rem 1rem; background: var(--brand-dark); color: var(--brand-yellow); border-radius: 999px; font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em;">
                {{ $order->branch->name ?? 'Global Branch' }}
            </span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem;">
        {{-- LEFT: Order Details --}}
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            {{-- Order Header + Progress --}}
            <div style="background: #fff; border-radius: 24px; border: 1px solid #e2e8f0; padding: 2rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;">
                    <div>
                        <h1 style="font-size: 1.5rem; font-weight: 900; color: var(--brand-dark); margin: 0;">{{ $order->order_number }}</h1>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0.25rem 0 0;">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>
                    <div style="text-align: right;">
                        <span style="display: block; font-size: 0.6rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.25rem;">Current Status</span>
                        <span style="padding: 0.4rem 1rem; border-radius: 12px; font-size: 0.7rem; font-weight: 900; text-transform: uppercase;
                            {{ $order->status === 'delivered' ? 'background:#dcfce7;color:#166534;' : ($order->status === 'cancelled' ? 'background:#fef2f2;color:#991b1b;' : 'background:var(--brand-yellow);color:#000;') }}">
                            {{ $order->status }}
                        </span>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div style="position: relative; display: flex; align-items: center; justify-content: space-between;">
                    <div style="position: absolute; left: 0; top: 50%; width: 100%; height: 4px; background: #f1f5f9; transform: translateY(-50%); z-index: 0;"></div>
                    <div style="position: absolute; left: 0; top: 50%; height: 4px; background: var(--brand-yellow); transform: translateY(-50%); z-index: 0; transition: all 0.3s; width: {{ $progressPercent }}%;"></div>

                    @foreach($steps as $index => $step)
                        <div style="position: relative; z-index: 1; display: flex; flex-direction: column; align-items: center;">
                            <div style="width: 1rem; height: 1rem; border-radius: 999px;
                                {{ $index <= $currentIndex ? 'background: var(--brand-yellow); box-shadow: 0 0 0 4px #fef9c3;' : 'background: #e2e8f0;' }}">
                            </div>
                            <span style="margin-top: 0.5rem; font-size: 0.6rem; font-weight: 700; text-transform: uppercase; color: {{ $index <= $currentIndex ? 'var(--brand-dark)' : '#94a3b8' }};">{{ $step }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Order Items --}}
            <div style="background: #fff; border-radius: 24px; border: 1px solid #e2e8f0; overflow: hidden;">
                <div style="background: #f8fafc; padding: 1rem 2rem; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--brand-dark); margin: 0;">Order Items</h3>
                </div>
                @foreach($order->items as $item)
                    <div style="padding: 1.5rem 2rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #f8fafc;">
                        <div style="display: flex; align-items: center; gap: 1.5rem;">
                            <div style="width: 4rem; height: 4rem; background: #f1f5f9; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #94a3b8;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:2rem;height:2rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <div>
                                <h4 style="font-weight: 900; color: var(--brand-dark); text-transform: uppercase; margin: 0;">{{ $item->product->name }}</h4>
                                <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.25rem 0 0;">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                            </div>
                        </div>
                        <span style="font-weight: 900; color: var(--brand-dark); font-size: 1.1rem;">${{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- RIGHT: Financial Summary --}}
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div style="background: var(--brand-dark); border-radius: 24px; padding: 2rem; color: #fff;">
                <h3 style="font-size: 1.25rem; font-weight: 700; margin: 0 0 1.5rem; color: var(--brand-yellow);">Financial Summary</h3>
                <div style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 1.5rem; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; color: #94a3b8; font-size: 0.85rem; margin-bottom: 1rem;">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->items->sum(fn($i) => $i->price * $i->quantity), 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; color: #4ade80; font-size: 0.85rem;">
                        <span>Discount</span>
                        <span>-${{ number_format($order->discount ?? 0, 2) }}</span>
                    </div>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                    <span style="color: #94a3b8; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;">Total Charged</span>
                    <span style="font-size: 1.75rem; font-weight: 900; color: var(--brand-yellow);">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <div style="background: #fff; border-radius: 24px; border: 1px solid #e2e8f0; padding: 2rem;">
                <h3 style="font-size: 0.8rem; font-weight: 700; color: var(--brand-dark); text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 1rem;">Shipping Address</h3>
                <p style="color: var(--text-muted); font-size: 0.85rem; line-height: 1.6; margin: 0;">
                    {{ $order->shipping_address ?? 'Standard (In-Branch Pickup)' }}
                </p>
                <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 1.5rem 0;">
                <h3 style="font-size: 0.8rem; font-weight: 700; color: var(--brand-dark); text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 0.5rem;">Payment Info</h3>
                <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-muted); font-size: 0.85rem;">
                    <span style="width: 0.5rem; height: 0.5rem; border-radius: 999px; background: {{ $order->payment_status === 'paid' ? '#22c55e' : '#f59e0b' }};"></span>
                    {{ ucfirst($order->payment_status ?? 'pending') }}
                </div>

                @if($order->coupon_code)
                    <hr style="border: none; border-top: 1px solid #f1f5f9; margin: 1.5rem 0;">
                    <h3 style="font-size: 0.8rem; font-weight: 700; color: var(--brand-dark); text-transform: uppercase; letter-spacing: 0.1em; margin: 0 0 0.5rem;">Coupon Used</h3>
                    <span style="background: #f0fdf4; color: #166534; padding: 0.25rem 0.75rem; border-radius: 8px; font-size: 0.75rem; font-weight: 700;">{{ $order->coupon_code }}</span>
                @endif
            </div>

            {{-- Invoice Download --}}
            <a href="{{ route('orders.invoice', $order) }}"
               class="btn btn-yellow"
               style="text-decoration: none; display: block; text-align: center; padding: 1rem; font-size: 0.9rem; text-transform: uppercase;">
                📄 Download Invoice PDF
            </a>
        </div>
    </div>
</div>
@endsection