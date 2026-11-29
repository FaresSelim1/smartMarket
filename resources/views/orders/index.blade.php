@extends('layouts.app')

@section('content')
<div style="max-width: 72rem; margin: 3rem auto; padding: 0 1rem;">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; gap: 1rem;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 900; color: var(--brand-dark); text-transform: uppercase; margin: 0;">Order History</h1>
            <p style="color: var(--text-muted); margin-top: 0.5rem;">Track your equipment orders and fulfillment status.</p>
        </div>
        <div style="background: #f1f5f9; padding: 0.5rem 1rem; border-radius: 999px; border: 1px solid #e2e8f0;">
            <span style="font-size: 0.65rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Active Branch:</span>
            <span style="font-size: 0.65rem; font-weight: 900; color: var(--brand-dark);">{{ session('active_branch_name', 'Global') }}</span>
        </div>
    </div>

    @forelse($orders as $order)
        <div style="background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 1.5rem; margin-bottom: 1rem; transition: all 0.2s;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 3.5rem; height: 3.5rem; background: var(--brand-dark); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--brand-yellow);">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:1.75rem;height:1.75rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <h3 style="font-weight: 900; color: var(--brand-dark); font-size: 1.1rem; margin: 0;">{{ $order->order_number }}</h3>
                            <span style="padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.6rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;
                                {{ $order->status === 'delivered' ? 'background: #dcfce7; color: #166534;' : ($order->status === 'cancelled' ? 'background: #fef2f2; color: #991b1b;' : 'background: #fef9c3; color: #854d0e;') }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0.25rem 0 0;">Placed on: {{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 2.5rem;">
                    <div style="text-align: right;">
                        <p style="font-size: 0.6rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; margin: 0;">Total Amount</p>
                        <p style="font-size: 1.25rem; font-weight: 900; color: var(--brand-dark); margin: 0;">${{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <a href="{{ route('orders.show', $order) }}"
                       style="background: var(--brand-dark); color: #fff; padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s;">
                        View Details
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:1rem;height:1rem;" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div style="background: #fff; border: 2px dashed #e2e8f0; border-radius: 24px; padding: 5rem; text-align: center;">
            <div style="background: #f8fafc; width: 5rem; height: 5rem; border-radius: 999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:2.5rem;height:2.5rem;color:#cbd5e1;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 700; color: var(--brand-dark); margin: 0 0 0.5rem;">No Orders Found</h2>
            <p style="color: var(--text-muted); margin: 0 0 2rem; max-width: 20rem; margin-left: auto; margin-right: auto;">You haven't placed any orders yet.</p>
            <a href="{{ route('home') }}" class="btn btn-yellow" style="text-decoration:none; display:inline-block;">
                START SHOPPING
            </a>
        </div>
    @endforelse

    @if($orders->hasPages())
        <div style="margin-top: 2rem;">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection